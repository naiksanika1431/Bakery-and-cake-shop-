<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    private function company(): Company
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role?->role_code === 'super_admin',
            403,
            'Only Super Admin can access Branch Management.'
        );

        return Company::findOrFail($user->company_id);
    }

    private function findBranch(int $id): Branch
    {
        return Branch::where('company_id', $this->company()->id)
            ->findOrFail($id);
    }

    public function index(Request $request)
    {
        $company = $this->company();

        $query = Branch::where('company_id', $company->id);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('branch_name', 'like', "%{$search}%")
                    ->orWhere('branch_code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $branches = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalBranches = Branch::where('company_id', $company->id)->count();

        $activeBranches = Branch::where('company_id', $company->id)
            ->where('is_active', true)->count();

        $inactiveBranches = Branch::where('company_id', $company->id)
            ->where('is_active', false)->count();

        return view('super-admin.branches.index', compact(
            'company',
            'branches',
            'totalBranches',
            'activeBranches',
            'inactiveBranches'
        ));
    }

    public function create()
    {
        $this->company();

        $branch = new Branch();
        $isEdit = false;

        return view('super-admin.branches.form', compact('branch', 'isEdit'));
    }

    public function store(Request $request)
    {
        $company = $this->company();

        $data = $request->validate([
            'branch_name' => ['required', 'string', 'max:255'],
            'branch_code' => ['required', 'string', 'max:255', 'unique:branches,branch_code'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['company_id'] = $company->id;

        Branch::create($data);

        return redirect()->route('super-admin.branches.index')
            ->with('success', 'Branch created successfully.');
    }

    public function edit(int $id)
    {
        $branch = $this->findBranch($id);
        $isEdit = true;

        return view('super-admin.branches.form', compact('branch', 'isEdit'));
    }

    public function update(Request $request, int $id)
    {
        $branch = $this->findBranch($id);

        $data = $request->validate([
            'branch_name' => ['required', 'string', 'max:255'],
            'branch_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches', 'branch_code')->ignore($branch->id),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'is_active' => ['required', 'boolean'],
        ]);

        $branch->update($data);

        return redirect()->route('super-admin.branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    public function destroy(int $id)
    {
        $branch = $this->findBranch($id);

        try {
            $branch->delete();
        } catch (QueryException $e) {
            return redirect()->route('super-admin.branches.index')
                ->with('error', 'This branch cannot be deleted because it is linked to existing records. Deactivate it instead.');
        }

        return redirect()->route('super-admin.branches.index')
            ->with('success', 'Branch deleted successfully.');
    }
}
