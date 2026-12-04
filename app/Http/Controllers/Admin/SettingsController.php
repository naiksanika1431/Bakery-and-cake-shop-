<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
            'pincode' => [
                'nullable',
                'regex:/^[0-9]{6}$/',
            ],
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

            $validated['logo'] = $newLogo;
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

    public function delivery()
    {
        $this->authorizeSettingsAccess(['super_admin', 'branch_admin']);

        $company = $this->activeCompany();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        return view('admin.settings.delivery', compact(
            'company',
            'branches'
        ));
    }

    public function securityAccess()
    {
        $this->authorizeSettingsAccess(['super_admin']);

        return view('admin.settings.security-access');
    }

    public function backupRecovery()
    {
        $this->authorizeSettingsAccess(['super_admin']);

        return view('admin.settings.backup-recovery');
    }

    public function activityLogs()
    {
        $this->authorizeSettingsAccess(['super_admin', 'branch_admin']);

        $company = $this->activeCompany();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        return view('admin.settings.activity-logs', compact(
            'company',
            'branches'
        ));
    }
}