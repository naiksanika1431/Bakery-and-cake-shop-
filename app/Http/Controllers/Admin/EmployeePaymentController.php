<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Employee;
use App\Models\EmployeePayment;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeePaymentController extends Controller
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

    private function accessibleEmployees(Company $company)
    {
        $query = Employee::where('company_id', $company->id);

        if (! $this->isSuperAdmin()) {
            $branchId = $this->currentUser()?->branch_id;

            abort_unless($branchId, 403, 'You are not assigned to a branch.');

            $query->where('branch_id', $branchId);
        } else {
            $branchIds = $this->accessibleBranches($company)->pluck('id');

            $query->where(function ($branchQuery) use ($branchIds) {
                $branchQuery->whereNull('branch_id')
                    ->orWhereIn('branch_id', $branchIds);
            });
        }

        return $query;
    }

    private function accessiblePayments(Company $company)
    {
        $query = EmployeePayment::where('company_id', $company->id);

        if (! $this->isSuperAdmin()) {
            $branchId = $this->currentUser()?->branch_id;

            abort_unless($branchId, 403, 'You are not assigned to a branch.');

            $query->where('branch_id', $branchId);
        } else {
            $branchIds = $this->accessibleBranches($company)->pluck('id');

            $query->where(function ($branchQuery) use ($branchIds) {
                $branchQuery->whereNull('branch_id')
                    ->orWhereIn('branch_id', $branchIds);
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $company = $this->activeCompany();

        $paymentsQuery = $this->accessiblePayments($company)
            ->with(['employee', 'branch', 'creator']);

        if ($request->filled('employee_id')) {
            $paymentsQuery->where('employee_id', $request->employee_id);
        }

        if ($request->filled('payment_status')) {
            $paymentsQuery->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $paymentsQuery->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $paymentsQuery->whereDate('payment_date', '<=', $request->date_to);
        }

        if ($this->isSuperAdmin() && $request->filled('branch_id')) {
            $paymentsQuery->where('branch_id', $request->branch_id);
        }

        $payments = $paymentsQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $allPayments = $this->accessiblePayments($company)->get();

        $totalPaid = $allPayments
            ->where('payment_status', 'paid')
            ->sum('paid_amount');

        $periodGroups = $allPayments->groupBy(function ($payment) {
            return $payment->employee_id . '|'
                . $payment->period_start->format('Y-m-d') . '|'
                . $payment->period_end->format('Y-m-d');
        });

        $pendingAmount = 0;
        $pendingPeriods = 0;

        foreach ($periodGroups as $periodPayments) {
            $salaryAmount = (float) $periodPayments->first()->salary_amount;

            $paidAmount = (float) $periodPayments
                ->where('payment_status', 'paid')
                ->sum('paid_amount');

            $balance = max(0, $salaryAmount - $paidAmount);

            if ($balance > 0) {
                $pendingAmount += $balance;
                $pendingPeriods++;
            }
        }

        $employees = $this->accessibleEmployees($company)
            ->orderBy('name')
            ->get();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        return view('admin.employee-payments.index', compact(
            'payments',
            'employees',
            'branches',
            'totalPaid',
            'pendingAmount',
            'pendingPeriods'
        ));
    }

    public function create()
    {
        $company = $this->activeCompany();

        $employees = $this->accessibleEmployees($company)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $branches = $this->accessibleBranches($company)
            ->orderBy('branch_name')
            ->get();

        return view('admin.employee-payments.create', compact(
            'employees',
            'branches'
        ));
    }

    public function store(Request $request)
    {
        $company = $this->activeCompany();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')
                    ->where('company_id', $company->id),
            ],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['required', Rule::in(['paid', 'pending'])],
            'payment_date' => [
                'nullable',
                'required_if:payment_status,paid',
                'date',
            ],
            'payment_method' => [
                'nullable',
                'required_if:payment_status,paid',
                Rule::in(['cash', 'upi', 'bank_transfer']),
            ],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $employee = $this->accessibleEmployees($company)
            ->where('status', 'active')
            ->findOrFail($validated['employee_id']);

        $salaryAmount = (float) $employee->salary;
        $paidAmount = (float) $validated['paid_amount'];

        if ($salaryAmount <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'This employee does not have a valid salary configured.',
                ]);
        }

        if ($validated['payment_status'] === 'paid' && $paidAmount <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'paid_amount' => 'Enter an amount greater than zero for a paid transaction.',
                ]);
        }

        if ($validated['payment_status'] === 'pending' && $paidAmount != 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'paid_amount' => 'A pending payment must have a paid amount of zero.',
                ]);
        }

        $existingPayments = $this->accessiblePayments($company)
            ->where('employee_id', $employee->id)
            ->whereDate('period_start', $validated['period_start'])
            ->whereDate('period_end', $validated['period_end']);

        $alreadyPaid = (float) (clone $existingPayments)
            ->where('payment_status', 'paid')
            ->sum('paid_amount');

        $remainingAmount = max(0, $salaryAmount - $alreadyPaid);

        if ($validated['payment_status'] === 'paid' && $paidAmount > $remainingAmount) {
            return back()
                ->withInput()
                ->withErrors([
                    'paid_amount' => 'The amount exceeds the remaining salary balance of ₹'
                        . number_format($remainingAmount, 2) . '.',
                ]);
        }

        if (
            $validated['payment_status'] === 'pending'
            && (clone $existingPayments)->where('payment_status', 'pending')->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_status' => 'A pending record already exists for this employee and salary period.',
                ]);
        }

        $payment = DB::transaction(function () use (
            $company,
            $employee,
            $validated,
            $salaryAmount,
            $paidAmount
        ) {
            do {
                $paymentNumber = 'EPAY-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6));
            } while (EmployeePayment::where('payment_number', $paymentNumber)->exists());

            return EmployeePayment::create([
                'company_id' => $company->id,
                'branch_id' => $employee->branch_id,
                'employee_id' => $employee->id,
                'created_by' => $this->currentUser()?->id,
                'payment_number' => $paymentNumber,
                'period_start' => $validated['period_start'],
                'period_end' => $validated['period_end'],
                'salary_amount' => $salaryAmount,
                'paid_amount' => $validated['payment_status'] === 'paid'
                    ? $paidAmount
                    : 0,
                'payment_date' => $validated['payment_status'] === 'paid'
                    ? $validated['payment_date']
                    : null,
                'payment_method' => $validated['payment_status'] === 'paid'
                    ? $validated['payment_method']
                    : null,
                'payment_status' => $validated['payment_status'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        app(ActivityLogService::class)->log(
            'created',
            'Employee Payments',
            "Employee payment '{$payment->payment_number}' was recorded for employee '{$employee->employee_code}'.",
            $payment,
            [
                'payment_number' => $payment->payment_number,
                'employee_code' => $employee->employee_code,
                'period_start' => $payment->period_start?->format('Y-m-d'),
                'period_end' => $payment->period_end?->format('Y-m-d'),
                'payment_status' => $payment->payment_status,
                'payment_method' => $payment->payment_method,
            ],
            $payment->branch_id ? (int) $payment->branch_id : null,
            (int) $company->id
        );

        return redirect()
            ->route('admin.employee-payments.show', $payment->id)
            ->with('success', 'Employee payment recorded successfully.');
    }

    public function show($payment)
    {
        $company = $this->activeCompany();

        $payment = $this->accessiblePayments($company)
            ->with(['employee', 'branch', 'creator'])
            ->findOrFail($payment);

        $periodPayments = $this->accessiblePayments($company)
            ->where('employee_id', $payment->employee_id)
            ->whereDate('period_start', $payment->period_start)
            ->whereDate('period_end', $payment->period_end)
            ->get();

        $totalPaidForPeriod = (float) $periodPayments
            ->where('payment_status', 'paid')
            ->sum('paid_amount');

        $remainingAmount = max(
            0,
            (float) $payment->salary_amount - $totalPaidForPeriod
        );

        return view('admin.employee-payments.show', compact(
            'payment',
            'periodPayments',
            'totalPaidForPeriod',
            'remainingAmount'
        ));
    }
}