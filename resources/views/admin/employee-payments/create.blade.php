@extends('layouts.admin.app')

@section('title', 'Record Employee Payment')
@section('page-heading', 'Record Employee Payment')

@section('content')

<style>
.payment-form-page {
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
.payment-form-page * { box-sizing: border-box; }

.payment-form-hero {
    background: linear-gradient(130deg, #4A2616, #75452f);
    color: #fffaf4;
    padding: 25px 28px;
    border-radius: 18px;
    margin-bottom: 22px;
}
.payment-form-hero h2 {
    color: #fffaf4;
    font-size: 1.65rem;
    margin: 0 0 6px;
}
.payment-form-hero p {
    color: #f3dfd0;
    margin: 0;
}
.payment-form-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 22px;
}
.payment-form-panel h3 {
    color: var(--brown);
    font-size: 1.15rem;
    margin: 0 0 18px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--line);
}
.payment-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}
.payment-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.payment-field.full { grid-column: 1 / -1; }
.payment-field label {
    color: var(--brown);
    font-size: .86rem;
    font-weight: 700;
}
.payment-field input,
.payment-field select,
.payment-field textarea {
    width: 100%;
    background: white;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 11px 12px;
    color: var(--text);
    outline: none;
}
.payment-field input:focus,
.payment-field select:focus,
.payment-field textarea:focus {
    border-color: var(--brown-light);
    box-shadow: 0 0 0 3px rgba(117,69,47,.1);
}
.payment-field textarea {
    min-height: 95px;
    resize: vertical;
}
.payment-help {
    color: var(--muted);
    font-size: .77rem;
}
.payment-error {
    color: #b42318;
    font-size: .78rem;
}
.payment-summary {
    background: var(--cream);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 17px;
    margin-top: 17px;
}
.payment-summary strong {
    color: var(--brown);
}
.payment-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}
.payment-summary-item span {
    display: block;
    color: var(--muted);
    font-size: .78rem;
}
.payment-summary-item strong {
    display: block;
    font-size: 1.1rem;
    margin-top: 5px;
}
.payment-form-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 22px;
}
.payment-save-btn {
    border: 0;
    background: linear-gradient(135deg, #75452f, #4A2616);
    color: white;
    padding: 11px 20px;
    border-radius: 9px;
    font-weight: 700;
    cursor: pointer;
}
.payment-cancel-btn {
    display: inline-block;
    background: white;
    border: 1px solid var(--line);
    color: var(--brown);
    padding: 10px 17px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 600;
}
.payment-form-alert {
    background: #f8e5e1;
    color: #995044;
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
}
@media(max-width: 700px) {
    .payment-form-grid,
    .payment-summary-grid { grid-template-columns: 1fr; }
    .payment-form-panel { padding: 17px; }
    .payment-form-actions { flex-direction: column-reverse; }
    .payment-form-actions a,
    .payment-form-actions button { text-align: center; }
}
</style>

<div class="payment-form-page">

    <div class="payment-form-hero">
        <h2>Record Employee Payment</h2>
        <p>Enter salary details and record a full or partial employee payment.</p>
    </div>

    @if($errors->any())
        <div class="payment-form-alert">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($employees->isEmpty())
        <div class="payment-form-panel">
            <h3>No Active Employees Available</h3>
            <p class="mb-3">Add an active employee with a configured salary before recording a payment.</p>
            <a href="{{ route('admin.employees.create') }}" class="payment-save-btn text-decoration-none">
                Add Employee
            </a>
        </div>
    @else

    <form method="POST" action="{{ route('admin.employee-payments.store') }}">
        @csrf

        <div class="payment-form-panel">
            <h3>Employee & Salary Period</h3>

            <div class="payment-form-grid">

                <div class="payment-field full">
                    <label for="employee_id">Select Employee *</label>
                    <select name="employee_id" id="employee_id" required>
                        <option value="">Choose an employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                data-salary="{{ (float) $employee->salary }}"
                                data-code="{{ $employee->employee_code }}"
                                data-type="{{ ucfirst($employee->payment_type ?? 'monthly') }}"
                                {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }} — {{ $employee->employee_code }}
                                (₹{{ number_format((float) $employee->salary, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                    <span class="payment-help">Only active employees from your accessible company/branch are listed.</span>
                </div>

                <div class="payment-field">
                    <label for="period_start">Salary Period Start *</label>
                    <input type="date" name="period_start" id="period_start"
                           value="{{ old('period_start', now()->startOfMonth()->format('Y-m-d')) }}" required>
                    @error('period_start')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="payment-field">
                    <label for="period_end">Salary Period End *</label>
                    <input type="date" name="period_end" id="period_end"
                           value="{{ old('period_end', now()->endOfMonth()->format('Y-m-d')) }}" required>
                    @error('period_end')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="payment-summary">
                <div class="payment-summary-grid">
                    <div class="payment-summary-item">
                        <span>Employee Code</span>
                        <strong id="employee-code">—</strong>
                    </div>
                    <div class="payment-summary-item">
                        <span>Salary Amount</span>
                        <strong id="employee-salary">₹0.00</strong>
                    </div>
                    <div class="payment-summary-item">
                        <span>Salary Type</span>
                        <strong id="employee-salary-type">—</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="payment-form-panel">
            <h3>Payment Details</h3>

            <div class="payment-form-grid">

                <div class="payment-field">
                    <label for="payment_status">Payment Status *</label>
                    <select name="payment_status" id="payment_status" required>
                        <option value="paid" {{ old('payment_status', 'paid') === 'paid' ? 'selected' : '' }}>
                            Paid
                        </option>
                        <option value="pending" {{ old('payment_status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                    </select>
                    @error('payment_status')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="payment-field">
                    <label for="paid_amount">Paid Amount (₹) *</label>
                    <input type="number" name="paid_amount" id="paid_amount"
                           min="0" step="0.01" value="{{ old('paid_amount', '0.00') }}" required>
                    @error('paid_amount')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                    <span class="payment-help">Enter the actual amount paid. Partial payments are supported.</span>
                </div>

                <div class="payment-field">
                    <label for="payment_date">Payment Date</label>
                    <input type="date" name="payment_date" id="payment_date"
                           value="{{ old('payment_date', now()->format('Y-m-d')) }}">
                    @error('payment_date')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="payment-field">
                    <label for="payment_method">Payment Method</label>
                    <select name="payment_method" id="payment_method">
                        <option value="">Select payment method</option>
                        <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="upi" {{ old('payment_method') === 'upi' ? 'selected' : '' }}>UPI</option>
                        <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                    @error('payment_method')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="payment-field full">
                    <label for="reference_number">Transaction / Reference Number</label>
                    <input type="text" name="reference_number" id="reference_number"
                           maxlength="100" value="{{ old('reference_number') }}"
                           placeholder="Enter UPI transaction ID or bank reference">
                    @error('reference_number')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="payment-field full">
                    <label for="notes">Notes</label>
                    <textarea name="notes" id="notes" maxlength="2000"
                              placeholder="Add payment remarks or additional details">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="payment-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        <div class="payment-form-actions">
            <a href="{{ route('admin.employee-payments.index') }}" class="payment-cancel-btn">
                Cancel
            </a>

            <button type="submit" class="payment-save-btn">
                Save Employee Payment
            </button>
        </div>

    </form>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const employeeSelect = document.getElementById('employee_id');
    const statusSelect = document.getElementById('payment_status');
    const paidAmount = document.getElementById('paid_amount');
    const paymentDate = document.getElementById('payment_date');
    const paymentMethod = document.getElementById('payment_method');

    if (employeeSelect) {
        function updateEmployeeSummary() {
            const option = employeeSelect.options[employeeSelect.selectedIndex];

            document.getElementById('employee-code').textContent =
                option?.dataset.code || '—';

            document.getElementById('employee-salary').textContent =
                '₹' + Number(option?.dataset.salary || 0).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            document.getElementById('employee-salary-type').textContent =
                option?.dataset.type || '—';

            if (option?.value && paidAmount && !paidAmount.value) {
                paidAmount.value = Number(option.dataset.salary || 0).toFixed(2);
            }
        }

        employeeSelect.addEventListener('change', updateEmployeeSummary);
        updateEmployeeSummary();
    }

    function updatePaymentFields() {
        if (!statusSelect) return;

        const isPaid = statusSelect.value === 'paid';

        if (paidAmount) {
            paidAmount.readOnly = !isPaid;
            if (!isPaid) paidAmount.value = '0.00';
            else if (Number(paidAmount.value) === 0) {
                paidAmount.value = '';
            }
        }

        if (paymentDate) {
            paymentDate.required = isPaid;
            paymentDate.disabled = !isPaid;
            if (!isPaid) paymentDate.value = '';
            else if (!paymentDate.value) {
                paymentDate.value = new Date().toISOString().slice(0, 10);
            }
        }

        if (paymentMethod) {
            paymentMethod.required = isPaid;
            paymentMethod.disabled = !isPaid;
            if (!isPaid) paymentMethod.value = '';
        }
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', updatePaymentFields);
        updatePaymentFields();
    }
});
</script>

@endsection