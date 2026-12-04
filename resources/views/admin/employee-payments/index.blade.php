@extends('layouts.admin.app')

@section('title', 'Employee Payments')
@section('page-heading', 'Employee Payments')

@section('content')

<style>
.payment-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
}
.payment-page * { box-sizing: border-box; }

.payment-hero {
    background: linear-gradient(130deg, #4A2616, #75452f);
    color: #fffaf4;
    padding: 27px 30px;
    border-radius: 18px;
    margin-bottom: 22px;
}
.payment-hero h2 {
    color: #fffaf4;
    font-size: 1.8rem;
    margin: 0 0 7px;
}
.payment-hero p {
    margin: 0;
    color: #f3dfd0;
}

.payment-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 22px;
}
.payment-stat {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 19px;
}
.payment-stat span {
    color: var(--muted);
    font-size: .84rem;
    font-weight: 600;
}
.payment-stat h3 {
    color: var(--brown);
    font-size: 1.8rem;
    margin: 9px 0 0;
}
.payment-stat small {
    display: block;
    color: var(--muted);
    margin-top: 5px;
}

.payment-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 22px;
}
.payment-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 18px;
}
.payment-panel-header h3 {
    color: var(--brown);
    margin: 0 0 4px;
    font-size: 1.3rem;
}
.payment-panel-header p {
    color: var(--muted);
    margin: 0;
    font-size: .84rem;
}
.payment-add-btn {
    background: linear-gradient(135deg, #75452f, #4A2616);
    color: white;
    padding: 10px 17px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 700;
    font-size: .88rem;
    white-space: nowrap;
}
.payment-add-btn:hover {
    color: white;
    opacity: .9;
}

.payment-alert {
    padding: 12px 15px;
    border-radius: 9px;
    margin-bottom: 17px;
}
.payment-alert.success {
    background: #e3f3e8;
    color: #287348;
}
.payment-alert.error {
    background: #f8e5e1;
    color: #995044;
}

.payment-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}
.payment-filters input,
.payment-filters select {
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 10px 12px;
    color: var(--text);
    min-width: 130px;
}
.payment-search-btn {
    border: 0;
    border-radius: 8px;
    padding: 10px 18px;
    background: var(--brown);
    color: white;
    font-weight: 600;
    cursor: pointer;
}
.payment-reset-btn {
    padding: 10px 14px;
    border: 1px solid var(--line);
    border-radius: 8px;
    color: var(--brown);
    text-decoration: none;
    background: white;
    font-size: .88rem;
}

.payment-table-wrap { overflow-x: auto; }
.payment-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}
.payment-table th {
    background: var(--cream);
    color: var(--brown);
    padding: 13px 12px;
    text-align: left;
    font-size: .79rem;
    text-transform: uppercase;
    white-space: nowrap;
}
.payment-table td {
    padding: 13px 12px;
    border-bottom: 1px solid var(--line);
    font-size: .87rem;
    vertical-align: middle;
}
.payment-table tbody tr:hover { background: #fff5eb; }

.payment-number {
    color: var(--brown);
    font-weight: 700;
}
.payment-muted {
    display: block;
    color: var(--muted);
    font-size: .77rem;
    margin-top: 4px;
}
.payment-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}
.payment-status.paid {
    color: #287348;
    background: #e3f3e8;
}
.payment-status.pending {
    color: #986316;
    background: #fff0cf;
}
.payment-view-btn {
    display: inline-block;
    padding: 7px 12px;
    border: 1px solid var(--line);
    border-radius: 7px;
    color: var(--brown);
    text-decoration: none;
    font-weight: 700;
    font-size: .8rem;
}
.payment-view-btn:hover {
    background: var(--cream);
    color: var(--brown);
}
.payment-empty {
    text-align: center;
    padding: 35px 15px !important;
    color: var(--muted);
}

.payment-pagination {
    margin-top: 18px;
}

@media (max-width: 768px) {
    .payment-stats { grid-template-columns: 1fr; }
    .payment-panel { padding: 15px; }
    .payment-panel-header {
        align-items: flex-start;
        flex-direction: column;
    }
    .payment-filters { flex-direction: column; }
    .payment-filters input,
    .payment-filters select { width: 100%; }
}
</style>

<div class="payment-page">

    <div class="payment-hero">
        <h2>Employee Payments</h2>
        <p>Manage employee salaries, record payments and track outstanding balances.</p>
    </div>

    @if(session('success'))
        <div class="payment-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="payment-alert error">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="payment-stats">
        <div class="payment-stat">
            <span>Total Salary Paid</span>
            <h3>₹{{ number_format($totalPaid, 2) }}</h3>
            <small>Total of recorded paid transactions</small>
        </div>

        <div class="payment-stat">
            <span>Pending Salary Balance</span>
            <h3>₹{{ number_format($pendingAmount, 2) }}</h3>
            <small>Outstanding amount across recorded salary periods</small>
        </div>

        <div class="payment-stat">
            <span>Pending Salary Periods</span>
            <h3>{{ number_format($pendingPeriods) }}</h3>
            <small>Periods with an outstanding balance</small>
        </div>
    </div>

    <div class="payment-panel">
        <div class="payment-panel-header">
            <div>
                <h3>Payment History</h3>
                <p>View and manage recorded employee salary transactions.</p>
            </div>

            <a href="{{ route('admin.employee-payments.create') }}" class="payment-add-btn">
                + Record Payment
            </a>
        </div>

        <form method="GET" action="{{ route('admin.employee-payments.index') }}" class="payment-filters">

            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->employee_code }})
                    </option>
                @endforeach
            </select>

            <select name="payment_status">
                <option value="">All Payment Statuses</option>
                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>
                    Paid
                </option>
                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
            </select>

            @if(auth('web')->user()?->role?->role_code === 'super_admin')
                <select name="branch_id">
                    <option value="">All Active Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}"
                            {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->branch_name }}
                        </option>
                    @endforeach
                </select>
            @endif

            <input type="date" name="date_from" value="{{ request('date_from') }}" title="Payment date from">
            <input type="date" name="date_to" value="{{ request('date_to') }}" title="Payment date to">

            <button type="submit" class="payment-search-btn">Apply Filters</button>
            <a href="{{ route('admin.employee-payments.index') }}" class="payment-reset-btn">Reset</a>
        </form>

        <div class="payment-table-wrap">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Payment Number</th>
                        <th>Employee</th>
                        @if(auth('web')->user()?->role?->role_code === 'super_admin')
                            <th>Branch</th>
                        @endif
                        <th>Salary Period</th>
                        <th>Salary Amount</th>
                        <th>Paid Amount</th>
                        <th>Payment Date</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>
                                <span class="payment-number">{{ $payment->payment_number }}</span>
                                <span class="payment-muted">
                                    Recorded {{ $payment->created_at?->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $payment->employee?->name ?? 'Employee unavailable' }}</strong>
                                <span class="payment-muted">
                                    {{ $payment->employee?->employee_code ?? '-' }}
                                </span>
                            </td>

                            @if(auth('web')->user()?->role?->role_code === 'super_admin')
                                <td>{{ $payment->branch?->branch_name ?? 'No branch' }}</td>
                            @endif

                            <td>
                                {{ $payment->period_start->format('d M Y') }}
                                <span class="payment-muted">to {{ $payment->period_end->format('d M Y') }}</span>
                            </td>

                            <td>₹{{ number_format((float) $payment->salary_amount, 2) }}</td>

                            <td>
                                <strong>₹{{ number_format((float) $payment->paid_amount, 2) }}</strong>
                            </td>

                            <td>{{ $payment->payment_date?->format('d M Y') ?? '-' }}</td>

                            <td>
                                {{ $payment->payment_method
                                    ? ucwords(str_replace('_', ' ', $payment->payment_method))
                                    : '-' }}
                            </td>

                            <td>
                                <span class="payment-status {{ $payment->payment_status }}">
                                    {{ ucfirst($payment->payment_status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.employee-payments.show', $payment->id) }}"
                                   class="payment-view-btn">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth('web')->user()?->role?->role_code === 'super_admin' ? 10 : 9 }}"
                                class="payment-empty">
                                No employee payment records found.
                                <br>
                                <a href="{{ route('admin.employee-payments.create') }}"
                                   class="payment-view-btn mt-3">
                                    Record First Payment
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="payment-pagination">
            {{ $payments->links() }}
        </div>
    </div>
</div>

@endsection