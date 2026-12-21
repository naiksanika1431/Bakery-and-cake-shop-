<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    private function activeCompany(): Company
    {
        return Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function currentUser()
    {
        return auth('web')->user();
    }

    private function isSuperAdmin(): bool
    {
        return $this->currentUser()?->role?->role_code === 'super_admin';
    }

    private function accessibleExpenses(Company $company)
    {
        $query = Expense::where('company_id', $company->id);

        if (! $this->isSuperAdmin()) {
            $branchId = $this->currentUser()?->branch_id;

            abort_unless($branchId, 403, 'You are not assigned to a branch.');

            $query->where('branch_id', $branchId);
        }

        return $query;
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

    private function filteredExpenses(Request $request, Company $company)
    {
        return $this->accessibleExpenses($company)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('expenses.expense_no', 'like', "%{$search}%")
                        ->orWhere('expenses.description', 'like', "%{$search}%")
                        ->orWhere('expenses.payment_reference', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('branch_id') && $this->isSuperAdmin(), function ($query) use ($request) {
                $query->where('expenses.branch_id', $request->branch_id);
            })
            ->when($request->filled('expense_category_id'), function ($query) use ($request) {
                $query->where('expenses.expense_category_id', $request->expense_category_id);
            })
            ->when($request->filled('payment_status'), function ($query) use ($request) {
                $query->where('expenses.payment_status', $request->payment_status);
            })
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->whereDate('expenses.expense_date', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->whereDate('expenses.expense_date', '<=', $request->end_date);
            });
    }

    private function safeCsvValue($value): string
    {
        $value = (string) ($value ?? '');

        if (preg_match('/^[\t\r\n ]*[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    public function create()
    {
        $company = $this->activeCompany();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $categories = ExpenseCategory::where('company_id', $company->id)
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view('admin.expenses.create', compact(
            'branches',
            'categories'
        ));
    }

    public function createCategory()
    {
        return view('admin.expenses.create-category');
    }

    public function edit(string $id)
    {
        $company = $this->activeCompany();

        $expense = $this->accessibleExpenses($company)
            ->with(['branch', 'category', 'creator'])
            ->findOrFail($id);

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $categories = ExpenseCategory::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        return view('admin.expenses.edit', compact(
            'expense',
            'branches',
            'categories'
        ));
    }

    public function show(string $id)
    {
        $company = $this->activeCompany();

        $expense = $this->accessibleExpenses($company)
            ->with(['branch', 'category', 'creator', 'company'])
            ->findOrFail($id);

        return view('admin.expenses.show', compact('expense'));
    }
    public function index(Request $request)
    {
        $company = $this->activeCompany();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        $categories = ExpenseCategory::where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        $summaryQuery = $this->filteredExpenses($request, $company);

        $expenses = (clone $summaryQuery)
            ->with(['branch', 'category', 'creator'])
            ->latest('expense_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalExpenses = (clone $summaryQuery)->sum('expenses.amount');

        $paidExpenses = (clone $summaryQuery)
            ->where('expenses.payment_status', 'paid')
            ->sum('expenses.amount');

        $unpaidExpenses = (clone $summaryQuery)
            ->where('expenses.payment_status', 'unpaid')
            ->sum('expenses.amount');

        $expenseCount = (clone $summaryQuery)->count('expenses.id');

        $thisMonthExpenses = $this->accessibleExpenses($company)
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $categoryReport = (clone $summaryQuery)
            ->select('expenses.expense_category_id')
            ->selectRaw('SUM(expenses.amount) as total_amount')
            ->selectRaw('COUNT(expenses.id) as total_entries')
            ->groupBy('expenses.expense_category_id')
            ->with('category:id,name')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'category_name' => $item->category?->name ?? 'Uncategorized',
                    'total_amount' => $item->total_amount,
                    'total_entries' => $item->total_entries,
                ];
            })
            ->sortByDesc('total_amount')
            ->values();

        return view('admin.expenses.index', compact(
            'branches',
            'categories',
            'expenses',
            'totalExpenses',
            'paidExpenses',
            'unpaidExpenses',
            'expenseCount',
            'thisMonthExpenses',
            'categoryReport'
        ));
    }

    public function export(Request $request)
    {
        $company = $this->activeCompany();

        $expenses = $this->filteredExpenses($request, $company)
            ->with(['branch', 'category'])
            ->orderByDesc('expenses.expense_date')
            ->orderByDesc('expenses.id')
            ->get();

        $filename = 'expenses-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($expenses) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Expense No.',
                'Date',
                'Description',
                'Category',
                'Branch',
                'Amount',
                'Payment Status',
                'Payment Method',
                'Payment Reference',
                'Notes',
            ]);

            foreach ($expenses as $expense) {
                fputcsv($handle, [
                    $this->safeCsvValue($expense->expense_no),
                    $expense->expense_date?->format('Y-m-d'),
                    $this->safeCsvValue($expense->description),
                    $this->safeCsvValue($expense->category?->name),
                    $this->safeCsvValue($expense->branch?->branch_name),
                    number_format((float) $expense->amount, 2, '.', ''),
                    ucfirst($expense->payment_status),
                    $this->safeCsvValue($expense->payment_method),
                    $this->safeCsvValue($expense->payment_reference),
                    $this->safeCsvValue($expense->notes),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function store(Request $request)
    {
        $company = $this->activeCompany();
        $user = $this->currentUser();

        $branchRules = [
            'required',
            'integer',
            Rule::exists('branches', 'id')
                ->where('company_id', $company->id),
        ];

        if (! $this->isSuperAdmin()) {
            $userBranchId = $user?->branch_id;

            abort_unless($userBranchId, 403, 'You are not assigned to a branch.');

            $branchRules[] = Rule::in([$userBranchId]);
        }

        $validated = $request->validate([
            'branch_id' => $branchRules,
            'expense_category_id' => [
                'required',
                'integer',
                Rule::exists('expense_categories', 'id')
                    ->where('company_id', $company->id)
                    ->where('status', true),
            ],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'payment_status' => ['required', Rule::in(['paid', 'unpaid'])],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string'],
        ]);

        do {
            $expenseNo = 'EXP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (Expense::where('company_id', $company->id)
            ->where('expense_no', $expenseNo)
            ->exists());

        $validated['company_id'] = $company->id;
        $validated['expense_no'] = $expenseNo;
        $validated['created_by'] = $user->id;
        $validated['paid_at'] = $validated['payment_status'] === 'paid'
            ? now()
            : null;

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')
                ->store('expenses/receipts', 'public');
        }

        unset($validated['receipt']);

        $expense = Expense::create($validated);

        app(ActivityLogService::class)->log(
            'created',
            'Expenses',
            "Expense '{$expense->expense_no}' was created.",
            $expense,
            [
                'expense_no' => $expense->expense_no,
                'category_id' => $expense->expense_category_id,
                'expense_date' => $expense->expense_date?->format('Y-m-d'),
                'payment_status' => $expense->payment_status,
            ],
            (int) $expense->branch_id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense added successfully.');
    }

    public function update(Request $request, string $id)
    {
        $company = $this->activeCompany();
        $user = $this->currentUser();

        $expense = $this->accessibleExpenses($company)->findOrFail($id);

        $branchRules = [
            'required',
            'integer',
            Rule::exists('branches', 'id')
                ->where('company_id', $company->id),
        ];

        if (! $this->isSuperAdmin()) {
            $userBranchId = $user?->branch_id;

            abort_unless($userBranchId, 403, 'You are not assigned to a branch.');

            $branchRules[] = Rule::in([$userBranchId]);
        }

        $validated = $request->validate([
            'branch_id' => $branchRules,
            'expense_category_id' => [
                'required',
                'integer',
                Rule::exists('expense_categories', 'id')
                    ->where('company_id', $company->id),
            ],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path) {
                Storage::disk('public')->delete($expense->receipt_path);
            }

            $validated['receipt_path'] = $request->file('receipt')
                ->store('expenses/receipts', 'public');
        }

        unset($validated['receipt']);

        $expense->update($validated);

        app(ActivityLogService::class)->log(
            'updated',
            'Expenses',
            "Expense '{$expense->expense_no}' was updated.",
            $expense,
            [
                'expense_no' => $expense->expense_no,
                'category_id' => $expense->expense_category_id,
                'expense_date' => $expense->expense_date?->format('Y-m-d'),
                'payment_status' => $expense->payment_status,
            ],
            (int) $expense->branch_id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    public function updateStatus(Request $request, string $id)
    {
        $company = $this->activeCompany();

        $expense = $this->accessibleExpenses($company)->findOrFail($id);

        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['paid', 'unpaid'])],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $expense->payment_status = $validated['payment_status'];

        if ($validated['payment_status'] === 'paid') {
            $expense->payment_method = $validated['payment_method'] ?? $expense->payment_method;
            $expense->payment_reference = $validated['payment_reference'] ?? $expense->payment_reference;
            $expense->paid_at = $expense->paid_at ?? now();
        } else {
            $expense->paid_at = null;
        }

        $expense->save();

        app(ActivityLogService::class)->log(
            'status_changed',
            'Expenses',
            "Payment status for expense '{$expense->expense_no}' changed to '{$expense->payment_status}'.",
            $expense,
            [
                'expense_no' => $expense->expense_no,
                'payment_status' => $expense->payment_status,
            ],
            (int) $expense->branch_id,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense payment status updated successfully.');
    }

    public function destroy(string $id)
    {
        $company = $this->activeCompany();

        $expense = $this->accessibleExpenses($company)->findOrFail($id);

        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }

        $expenseNo = $expense->expense_no;
        $expenseBranchId = $expense->branch_id;

        $expense->delete();

        app(ActivityLogService::class)->log(
            'deleted',
            'Expenses',
            "Expense '{$expenseNo}' was deleted.",
            null,
            [
                'expense_no' => $expenseNo,
            ],
            (int) $expenseBranchId,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }

    public function storeCategory(Request $request)
    {
        $company = $this->activeCompany();
        $user = $this->currentUser();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expense_categories', 'name')
                    ->where('company_id', $company->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $category = ExpenseCategory::create([
            'company_id' => $company->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => true,
            'created_by' => $user->id,
        ]);

        app(ActivityLogService::class)->log(
            'created',
            'Expense Categories',
            "Expense category '{$category->name}' was created.",
            $category,
            [
                'category_name' => $category->name,
                'status' => $category->status,
            ],
            null,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense category added successfully.');
    }

    public function updateCategory(Request $request, string $id)
    {
        $company = $this->activeCompany();

        $category = ExpenseCategory::where('company_id', $company->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expense_categories', 'name')
                    ->where('company_id', $company->id)
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        $category->update($validated);

        app(ActivityLogService::class)->log(
            'updated',
            'Expense Categories',
            "Expense category '{$category->name}' was updated.",
            $category,
            [
                'category_name' => $category->name,
                'status' => $category->status,
            ],
            null,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense category updated successfully.');
    }

    public function destroyCategory(string $id)
    {
        $company = $this->activeCompany();

        $category = ExpenseCategory::where('company_id', $company->id)
            ->findOrFail($id);

        if ($category->expenses()->exists()) {
            return redirect()
                ->route('admin.expenses.index')
                ->with('error', 'This category cannot be deleted because expenses are linked to it. You can deactivate it instead.');
        }

        $categoryName = $category->name;
        $categoryId = $category->id;

        $category->delete();

        app(ActivityLogService::class)->log(
            'deleted',
            'Expense Categories',
            "Expense category '{$categoryName}' was deleted.",
            null,
            [
                'category_name' => $categoryName,
                'category_id' => $categoryId,
            ],
            null,
            (int) $company->id
        );

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense category deleted successfully.');
    }
}
