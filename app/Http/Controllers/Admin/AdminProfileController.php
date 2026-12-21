<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $user = auth('web')->user()->fresh([
            'branch',
            'company',
            'role',
        ]);

        abort_unless($user->branch, 403, 'No branch is assigned to this account.');

        return view('admin.profile.edit', [
            'user' => $user,
            'branch' => $user->branch,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth('web')->user();
        $branch = $user->branch;

        abort_unless($branch, 403, 'No branch is assigned to this account.');

        $validated = $request->validate([
            'owner_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => [
                'required',
                'string',
                'regex:/^(?:\+91[\s-]?)?[6-9]\d{9}$/',
            ],
            'whatsapp_number' => [
                'nullable',
                'string',
                'regex:/^(?:\+91[\s-]?)?[6-9]\d{9}$/',
            ],
        ], [
            'owner_name.required' => 'Owner name is required.',
            'phone.required' => 'Owner phone number is required.',
            'phone.regex' => 'Enter a valid Indian mobile number.',
            'whatsapp_number.regex' => 'Enter a valid Indian WhatsApp number.',
        ]);

        $normalizePhone = function ($number) {
            if (!$number) {
                return null;
            }

            $number = preg_replace('/[\s-]/', '', $number);

            if (str_starts_with($number, '+91')) {
                $number = substr($number, 3);
            }

            return $number;
        };

        \Illuminate\Support\Facades\DB::transaction(function () use (
            $user,
            $branch,
            $validated,
            $normalizePhone
        ) {
            $branch->owner_name = $validated['owner_name'];
            $branch->email = $validated['email'] ?? null;
            $branch->phone = $normalizePhone($validated['phone']);
            $branch->whatsapp_number = $normalizePhone(
                $validated['whatsapp_number'] ?? null
            );

            $branch->save();

            // Update the Branch Admin assigned to this branch.
            $branchAdmin = \App\Models\User::where('company_id', $user->company_id)
                ->where('branch_id', $branch->id)
                ->whereHas('role', function ($query) {
                    $query->where('role_code', 'branch_admin');
                })
                ->first();

            if ($branchAdmin) {
                $branchAdmin->name = $validated['owner_name'];
                $branchAdmin->save();
            }
        });

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Branch owner profile updated successfully.');
    }
}