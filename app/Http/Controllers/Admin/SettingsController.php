<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SettingsController extends Controller
{
    private function currentUser()
    {
        return auth('web')->user();
    }

    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function isSuperAdmin(): bool
    {
        return $this->currentUser()?->role?->role_code === 'super_admin';
    }

    private function authorizeSettingsAccess(array $roles): void
    {
        $user = $this->currentUser();

        abort_unless($user, 403);

        abort_unless(
            in_array($user->role?->role_code, $roles, true),
            403,
            'You are not authorized to access these settings.'
        );
    }

    private function accessibleBranches(Company $company)
    {
        $query = Branch::where('company_id', $company->id)
            ->where('is_active', true);

        if (! $this->isSuperAdmin()) {
            $branchId = $this->currentUser()?->branch_id;

            abort_unless($branchId, 403, 'You are not assigned to a branch.');

            $query->where('id', $branchId);
        }

        return $query;
    }

    public function index()
    {
        return redirect()->route('admin.settings.company-branch');
    }

    public function companyBranch()
    {
        $this->authorizeSettingsAccess(['super_admin', 'branch_admin']);

        $company = $this->activeCompany();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        return view('admin.settings.company-branch', compact(
            'company',
            'branches'
        ));
    }

    public function updateBranch(Request $request, Branch $branch)
    {
        $this->authorizeSettingsAccess(['super_admin', 'branch_admin']);

        $company = $this->activeCompany();

        abort_unless(
            (int) $branch->company_id === (int) $company->id
            && $branch->is_active,
            404
        );

        if (! $this->isSuperAdmin()) {
            abort_unless(
                (int) $branch->id === (int) $this->currentUser()?->branch_id,
                403,
                'You can only update your assigned branch.'
            );
        }

        $validated = $request->validate([
            'branch_name' => ['required', 'string', 'max:150'],
            'owner_name' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'url', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'regex:/^[0-9]{6}$/'],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($validated['logo']);

        $oldLogo = $branch->logo;
        $newLogo = null;

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')
                ->store('branches/logos', 'public');

            if (! $newLogo) {
                return back()
                    ->withInput()
                    ->withErrors(['logo' => 'Unable to upload the branch logo.']);
            }

                        $logoAbsolutePath = Storage::disk('public')->path($newLogo);
            $sourceImage = @imagecreatefromstring(file_get_contents($logoAbsolutePath));

            if ($sourceImage !== false) {
                $sourceWidth = imagesx($sourceImage);
                $sourceHeight = imagesy($sourceImage);
                $cropSize = min($sourceWidth, $sourceHeight);
                $sourceX = (int) (($sourceWidth - $cropSize) / 2);
                $sourceY = (int) (($sourceHeight - $cropSize) / 2);

                $faviconImage = imagecreatetruecolor(64, 64);
                imagealphablending($faviconImage, false);
                imagesavealpha($faviconImage, true);

                $transparent = imagecolorallocatealpha($faviconImage, 0, 0, 0, 127);
                imagefill($faviconImage, 0, 0, $transparent);

                imagecopyresampled(
                    $faviconImage,
                    $sourceImage,
                    0, 0,
                    $sourceX, $sourceY,
                    64, 64,
                    $cropSize, $cropSize
                );

                // Make the four corners transparent to create a circle.
                for ($y = 0; $y < 64; $y++) {
                    for ($x = 0; $x < 64; $x++) {
                        $distance = sqrt(
                            ($x - 31.5) ** 2 + ($y - 31.5) ** 2
                        );

                        if ($distance > 31.5) {
                            imagesetpixel($faviconImage, $x, $y, $transparent);
                        }
                    }
                }

                ob_start();
                imagepng($faviconImage);
                $faviconContents = ob_get_clean();

                if ($faviconContents !== false) {
                    $faviconPath = 'branches/favicons/branch-' . $branch->id;

                    Storage::disk('public')->put(
                        $faviconPath . '.png',
                        $faviconContents
                    );

                    // Create an ICO file containing the same PNG image.
                    $icoContents = pack('vvv', 0, 1, 1)
                        . pack(
                            'CCCCvvVV',
                            64, 64, 0, 0,
                            1, 32,
                            strlen($faviconContents),
                            22
                        )
                        . $faviconContents;

                    Storage::disk('public')->put(
                        $faviconPath . '.ico',
                        $icoContents
                    );

                    // Keep the main Laravel favicon synchronized with the branch logo.
                    file_put_contents(
                        public_path('favicon.ico'),
                        $icoContents
                    );
                }

                imagedestroy($faviconImage);
                imagedestroy($sourceImage);
            }$validated['logo'] = $newLogo;
        }

        try {
            $branch->update($validated);
        } catch (Throwable $exception) {
            if ($newLogo) {
                Storage::disk('public')->delete($newLogo);
            }

            throw $exception;
        }

        if ($newLogo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('admin.settings.company-branch')
            ->with('success', 'Branch details updated successfully.');
    }

    public function securityAccess()
    {
        $this->authorizeSettingsAccess([
            'super_admin',
            'branch_admin',
            'manager',
            'cashier',
            'staff',
        ]);

        $user = $this->currentUser();

        $twoFactorEnabled = (bool) (
            $user->two_factor_enabled_at &&
            $user->two_factor_secret
        );

        $pendingSecret = $twoFactorEnabled
            ? null
            : $user->two_factor_pending_secret;

        $qrCodeDataUri = null;

        if ($pendingSecret) {
            $authenticator = app(\App\Services\GoogleAuthenticatorService::class);

            $qrCodeDataUri = $authenticator->generateQrCodeDataUri(
                $pendingSecret,
                $user->email,
                'ZAPCODEX Bakery'
            );
        }

        $recoveryCodes = session()->pull('two_factor_recovery_codes', []);

        return view('admin.settings.security-access', compact(
            'user',
            'twoFactorEnabled',
            'pendingSecret',
            'qrCodeDataUri',
            'recoveryCodes'
        ));
    }

    public function backupRecovery()
    {
        $this->authorizeSettingsAccess(['super_admin']);

        return view('admin.settings.backup-recovery');
    }

    public function activityLogs(Request $request)
    {
        $this->authorizeSettingsAccess(['branch_admin']);

        $user = $this->currentUser();
        $company = $this->activeCompany();

        abort_unless(
            $user->branch_id,
            403,
            'You are not assigned to a branch.'
        );

        $branch = Branch::where('company_id', $company->id)
            ->where('id', $user->branch_id)
            ->where('is_active', true)
            ->firstOrFail();

        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'user_id' => ['nullable', 'integer'],
            'role_id' => ['nullable', 'integer'],
            'module' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:50'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $baseQuery = ActivityLog::where('company_id', $company->id)
            ->where('branch_id', $branch->id);

        $query = (clone $baseQuery)->with(['user.role']);

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['role_id'])) {
            $query->whereHas('user', function ($userQuery) use ($filters) {
                $userQuery->where('role_id', $filters['role_id']);
            });
        }

        if (!empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery
                    ->where('description', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        $activities = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $branchUserIds = (clone $baseQuery)
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id');

        $users = \App\Models\User::with('role')
            ->whereIn('id', $branchUserIds)
            ->orderBy('name')
            ->get();

        $roles = $users
            ->filter(fn ($branchUser) => $branchUser->role)
            ->pluck('role')
            ->unique('id')
            ->sortBy('role_name')
            ->values();

        $modules = (clone $baseQuery)
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $actions = (clone $baseQuery)
            ->whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.settings.activity-logs', compact(
            'company',
            'branch',
            'activities',
            'filters',
            'users',
            'roles',
            'modules',
            'actions'
        ));
    }

    public function showActivity(int $id)
    {
        $this->authorizeSettingsAccess(['branch_admin']);

        $user = $this->currentUser();
        $company = $this->activeCompany();

        abort_unless(
            $user->branch_id,
            403,
            'You are not assigned to a branch.'
        );

        $branch = Branch::where('company_id', $company->id)
            ->where('id', $user->branch_id)
            ->where('is_active', true)
            ->firstOrFail();

        $activity = ActivityLog::with(['user.role'])
            ->where('company_id', $company->id)
            ->where('branch_id', $branch->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('admin.settings.activity-log-details', compact(
            'company',
            'branch',
            'activity'
        ));
    }
}







