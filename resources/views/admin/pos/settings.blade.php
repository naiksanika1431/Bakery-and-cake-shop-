@extends('layouts.admin.app')

@section('title', 'POS Settings')
@section('page-heading', 'POS Billing Settings')

@section('content')
<div class="container-fluid pos-settings-page">

    <style>
        .pos-settings-page {
            color: #4A2616;
        }
        .pos-settings-header {
            background: linear-gradient(135deg, #4A2616, #70452e);
            color: #fff;
            padding: 24px;
            border-radius: 14px;
            margin-bottom: 22px;
        }
        .pos-settings-header h3 {
            margin: 0 0 6px;
            font-weight: 700;
        }
        .pos-settings-header p {
            margin: 0;
            color: #f5dfce;
        }
        .pos-settings-card {
            background: #fff;
            border: 1px solid #eadfd5;
            border-radius: 13px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .pos-settings-card-header {
            padding: 16px 20px;
            background: #f9efe3;
            border-bottom: 1px solid #eadfd5;
        }
        .pos-settings-card-header h5 {
            margin: 0;
            font-weight: 700;
            color: #4A2616;
        }
        .pos-settings-card-body {
            padding: 20px;
        }
        .pos-setting-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f0e9e3;
        }
        .pos-setting-row:last-child {
            border-bottom: 0;
        }
        .pos-setting-label {
            font-weight: 600;
            color: #4A2616;
            margin-bottom: 3px;
        }
        .pos-setting-description {
            color: #89786d;
            font-size: 13px;
        }
        .pos-settings-page .form-check-input {
            cursor: pointer;
            width: 2.5em;
            height: 1.3em;
        }
        .pos-settings-page .form-check-input:checked {
            background-color: #70452e;
            border-color: #70452e;
        }
        .pos-settings-page .form-select,
        .pos-settings-page .form-control {
            border-color: #dfd1c5;
            border-radius: 8px;
        }
        .pos-settings-page .form-select:focus,
        .pos-settings-page .form-control:focus {
            border-color: #9b7259;
            box-shadow: 0 0 0 0.15rem rgba(74,38,22,.12);
        }
        .pos-settings-save {
            background: #4A2616;
            color: #fff;
            border: 0;
            border-radius: 9px;
            padding: 11px 24px;
            font-weight: 600;
        }
        .pos-settings-save:hover {
            background: #70452e;
            color: #fff;
        }
        .pos-settings-back {
            color: #4A2616;
            border: 1px solid #d9c7b8;
            border-radius: 9px;
            padding: 10px 18px;
            text-decoration: none;
            font-weight: 600;
        }
        .pos-settings-back:hover {
            background: #f9efe3;
            color: #4A2616;
        }
        @media(max-width: 576px) {
            .pos-setting-row {
                align-items: flex-start;
            }
            .pos-settings-card-body {
                padding: 15px;
            }
        }
    </style>

    <div class="pos-settings-header">
        <h3><i class="bi bi-gear-fill"></i> POS Billing Settings</h3>
        <p>Configure billing, payment methods, receipts and checkout preferences.</p>
        <div class="mt-2">
            <i class="bi bi-shop"></i>
            {{ $branch->branch_name ?? 'Selected Branch' }}
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pos.settings.update') }}">
        @csrf

        {{-- DEFAULT BILLING --}}
        <div class="pos-settings-card">
            <div class="pos-settings-card-header">
                <h5><i class="bi bi-receipt"></i> Default Billing</h5>
            </div>
            <div class="pos-settings-card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="pos-setting-label">Default Invoice Type</div>
                        <div class="pos-setting-description">Select the invoice type when opening POS Billing.</div>
                    </div>
                    <div class="col-md-6 mt-2 mt-md-0">
                        <select name="default_invoice_type" class="form-select" required>
                            <option value="non_gst" {{ old('default_invoice_type', $settings->default_invoice_type) === 'non_gst' ? 'selected' : '' }}>Non-GST Invoice</option>
                            <option value="gst" {{ old('default_invoice_type', $settings->default_invoice_type) === 'gst' ? 'selected' : '' }}>GST Invoice</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- PAYMENT METHODS --}}
        <div class="pos-settings-card">
            <div class="pos-settings-card-header">
                <h5><i class="bi bi-wallet2"></i> Payment Methods</h5>
            </div>
            <div class="pos-settings-card-body">
                @foreach([
                    'allow_cash' => ['Cash Payment', 'Allow customers to pay using cash.'],
                    'allow_upi' => ['UPI Payment', 'Allow UPI and QR-based payments.'],
                    'allow_card' => ['Card Payment', 'Allow debit and credit card payments.'],
                    'allow_split_payment' => ['Split Payment', 'Allow payments using multiple methods.'],
                    'allow_due_payment' => ['Due / Credit Payment', 'Allow customers to pay the bill later.'],
                ] as $field => $details)
                    <div class="pos-setting-row">
                        <div>
                            <div class="pos-setting-label">{{ $details[0] }}</div>
                            <div class="pos-setting-description">{{ $details[1] }}</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input class="form-check-input" type="checkbox"
                                   name="{{ $field }}" value="1"
                                   {{ old($field, $settings->$field) ? 'checked' : '' }}>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RECEIPT SETTINGS --}}
        <div class="pos-settings-card">
            <div class="pos-settings-card-header">
                <h5><i class="bi bi-printer"></i> Receipt Settings</h5>
            </div>
            <div class="pos-settings-card-body">
                @foreach([
                    'show_customer_details' => ['Show Customer Details', 'Display customer information on the invoice.'],
                    'show_gst_breakdown' => ['Show GST Breakdown', 'Display GST details separately on the invoice.'],
                ] as $field => $details)
                    <div class="pos-setting-row">
                        <div>
                            <div class="pos-setting-label">{{ $details[0] }}</div>
                            <div class="pos-setting-description">{{ $details[1] }}</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input class="form-check-input" type="checkbox"
                                   name="{{ $field }}" value="1"
                                   {{ old($field, $settings->$field) ? 'checked' : '' }}>
                        </div>
                    </div>
                @endforeach

                <div class="mt-3">
                    <label class="form-label fw-semibold">Receipt Footer Message</label>
                    <textarea name="receipt_footer" class="form-control" rows="3"
                              maxlength="1000"
                              placeholder="Thank you for shopping with us!">{{ old('receipt_footer', $settings->receipt_footer) }}</textarea>
                    <small class="text-muted">Optional message printed at the bottom of the receipt.</small>
                </div>
            </div>
        </div>

        {{-- CHECKOUT SETTINGS --}}
        <div class="pos-settings-card">
            <div class="pos-settings-card-header">
                <h5><i class="bi bi-cart-check"></i> Checkout Settings</h5>
            </div>
            <div class="pos-settings-card-body">
                @foreach([
                    'confirm_before_checkout' => ['Confirm Before Checkout', 'Ask for confirmation before completing a bill.'],
                    'auto_print_invoice' => ['Auto Print Invoice', 'Automatically open the invoice print dialog after checkout.'],
                ] as $field => $details)
                    <div class="pos-setting-row">
                        <div>
                            <div class="pos-setting-label">{{ $details[0] }}</div>
                            <div class="pos-setting-description">{{ $details[1] }}</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input class="form-check-input" type="checkbox"
                                   name="{{ $field }}" value="1"
                                   {{ old($field, $settings->$field) ? 'checked' : '' }}>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- DISCOUNT SETTINGS --}}
        <div class="pos-settings-card">
            <div class="pos-settings-card-header">
                <h5><i class="bi bi-percent"></i> Discount Settings</h5>
            </div>
            <div class="pos-settings-card-body">
                @foreach([
                    'allow_item_discount' => ['Item Discount', 'Allow discounts on individual products.'],
                    'allow_bill_discount' => ['Bill Discount', 'Allow discounts on the complete bill.'],
                ] as $field => $details)
                    <div class="pos-setting-row">
                        <div>
                            <div class="pos-setting-label">{{ $details[0] }}</div>
                            <div class="pos-setting-description">{{ $details[1] }}</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input class="form-check-input" type="checkbox"
                                   name="{{ $field }}" value="1"
                                   {{ old($field, $settings->$field) ? 'checked' : '' }}>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <a href="{{ route('admin.pos.index', ['branch_id' => $branch->id]) }}"
               class="pos-settings-back">
                <i class="bi bi-arrow-left"></i> Back to POS Billing
            </a>

            <button type="submit" class="pos-settings-save">
                <i class="bi bi-check-circle"></i> Save Settings
            </button>
        </div>
    </form>
</div>
@endsection