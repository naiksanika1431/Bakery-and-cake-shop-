<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function authorizeSuperAdmin(Request $request): User
    {
        $user = $request->user('web');

        abort_unless(
            $user && $user->role?->role_code === 'super_admin',
            403
        );

        return $user;
    }

    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', 1)
            ->firstOrFail();
    }

    private function findCompanyUser(int $id): User
    {
        return User::with(['branch', 'role'])
            ->where('company_id', $this->activeCompany()->id)
            ->findOrFail($id);
    }

    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $company = $this->activeCompany();

        $users = User::with(['branch', 'role'])
            ->where('company_id', $company->id)
            ->latest()
            ->paginate(15);

        return view('super-admin.users.index', compact('users'));
    }

    public function create(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $company = $this->activeCompany();

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', 1)
            ->orderBy('branch_name')
            ->get();

        abort_if($branches->isEmpty(), 403, 'No active branches available.');

        return view('super-admin.users.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $company = $this->activeCompany();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where(function ($query) use ($company) {
                    $query->where('company_id', $company->id)
                        ->where('is_active', 1);
                }),
            ],
        ]);

        User::create([
            'company_id' => $company->id,
            'branch_id' => $validated['branch_id'],
            'role_id' => null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(Request $request, int $id)
    {
        $this->authorizeSuperAdmin($request);

        $user = $this->findCompanyUser($id);

        return view('super-admin.users.show', compact('user'));
    }

    public function edit(Request $request, int $id)
    {
        $this->authorizeSuperAdmin($request);

        $user = $this->findCompanyUser($id);

        abort_if(
            $user->role?->role_code === 'super_admin',
            403,
            'Super Admin accounts are view-only.'
        );

        $company = $this->activeCompany();

        $branches = Branch::where('company_id', $company->id)
            ->where('is_active', 1)
            ->orderBy('branch_name')
            ->get();

        return view('super-admin.users.edit', compact('user', 'branches'));
    }

    public function update(Request $request, int $id)
    {
        $this->authorizeSuperAdmin($request);

        $user = $this->findCompanyUser($id);

        abort_if(
            $user->role?->role_code === 'super_admin',
            403,
            'Super Admin accounts cannot be edited.'
        );

        $company = $this->activeCompany();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where(function ($query) use ($company) {
                    $query->where('company_id', $company->id)
                        ->where('is_active', 1);
                }),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->email = $validated['email'];
        $user->branch_id = $validated['branch_id'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, int $id)
    {
        $currentUser = $this->authorizeSuperAdmin($request);
        $user = $this->findCompanyUser($id);

        abort_if(
            $user->role?->role_code === 'super_admin',
            403,
            'Super Admin accounts cannot be deleted.'
        );

        abort_if(
            $user->id === $currentUser->id,
            403,
            'You cannot delete your own logged-in account.'
        );

        $user->delete();

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
