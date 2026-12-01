@extends('layouts.admin.app')

@section('title', 'Edit Coupon')
@section('page-heading', 'Edit Coupon')

@section('content')

<style>
.coupon-form-page {
    color: #4a2f26;
    font-family: 'DM Sans', sans-serif;
}
.coupon-form-page .form-hero {
    background: linear-gradient(120deg, #4A2616, #79513b);
    color: #fffaf4;
    border-radius: 18px;
    padding: 25px 28px;
    margin-bottom: 22px;
}
.coupon-form-page .form-hero h2 {
    font-family: 'DM Serif Display', serif;
    margin: 0 0 6px;
    font-size: 27px;
}
.coupon-form-page .form-hero p {
    margin: 0;
    color: #f6dfce;
}
.coupon-form-page .form-panel {
    background: #fffaf4;
    border: 1px solid #ead8c8;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
}
.coupon-form-page .section-heading {
    font-family: 'DM Serif Display', serif;
    font-size: 20px;
    color: #4A2616;
    padding-bottom: 12px;
    margin-bottom: 20px;
    border-bottom: 1px solid #ead8c8;
}
.coupon-form-page .form-label {
    font-weight: 600;
    color: #5a3427;
    margin-bottom: 7px;
}
.coupon-form-page .form-control,
.coupon-form-page .form-select {
    border: 1px solid #e4d2c2;
    border-radius: 9px;
    padding: 10px 12px;
    background-color: #fff;
    color: #4a2f26;
}
.coupon-form-page .form-control:focus,
.coupon-form-page .form-select:focus {
    border-color: #d9a066;
    box-shadow: 0 0 0 3px rgba(217,160,102,.16);
}
.coupon-form-page .required { color: #bd554b; }
.coupon-form-page .form-hint {
    color: #8d7468;
    font-size: 12px;
    margin-top: 5px;
}
.coupon-form-page .btn-save {
    background: #4A2616;
    color: #fffaf4;
    border: 0;
    border-radius: 9px;
    padding: 11px 22px;
    font-weight: 600;
}
.coupon-form-page .btn-save:hover {
    background: #6a3b25;
    color: #fff;
}
.coupon-form-page .btn-cancel {
    background: #f6ebdd;
    color: #5a3427;
    border: 1px solid #ead8c8;
    border-radius: 9px;
    padding: 11px 22px;
    font-weight: 600;
    text-decoration: none;
}
.coupon-form-page .invalid-feedback { display: block; }
.coupon-form-page .check-card {
    background: #fff;
    border: 1px solid #ead8c8;
    border-radius: 10px;
    padding: 13px 15px;
    height: 100%;
}
.coupon-form-page .check-card label {
    font-weight: 600;
    color: #5a3427;
    cursor: pointer;
}
.coupon-form-page .selection-box {
    background: #fff;
    border: 1px solid #ead8c8;
    border-radius: 10px;
    padding: 14px;
    max-height: 230px;
    overflow-y: auto;
}
.coupon-form-page .selection-item {
    padding: 7px 4px;
    border-bottom: 1px solid #f1e8df;
}
.coupon-form-page .selection-item:last-child { border-bottom: 0; }
.coupon-form-page .selection-item label {
    cursor: pointer;
    font-size: .9rem;
}
.coupon-form-page .discount-symbol {
    background: #f6ebdd;
    border: 1px solid #e4d2c2;
    color: #4A2616;
    font-weight: 700;
}
@media(max-width: 767px) {
    .coupon-form-page .form-panel { padding: 17px; }
    .coupon-form-page .form-hero { padding: 20px; }
}
</style>

<div class="coupon-form-page">

    <div class="form-hero">
        <h2>Edit Promotional Coupon</h2>
        <p>Update coupon details, discounts, restrictions and sales channels.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- BASIC INFORMATION --}}
        <div class="form-panel">
            <h3 class="section-heading">1. Basic Information</h3>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Coupon Code <span class="required">*</span></label>
                    <input type="text"
                           name="code"
                           id="couponCode"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code', $coupon->code) }}"
                           placeholder="e.g. SWEET20"
                           maxlength="50"
                           style="text-transform: uppercase;"
                           required>
                    <div class="form-hint">Customers will enter this code during checkout.</div>
                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Coupon Name <span class="required">*</span></label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $coupon->name) }}"
                           placeholder="e.g. Weekend Sweet Offer"
                           required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              rows="3"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Describe this promotional offer">{{ old('description', $coupon->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- DISCOUNT CONFIGURATION --}}
        <div class="form-panel">
            <h3 class="section-heading">2. Discount Configuration</h3>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Discount Type <span class="required">*</span></label>
                    <select name="discount_type"
                            id="discountType"
                            class="form-select @error('discount_type') is-invalid @enderror"
                            required>
                        <option value="">Select discount type</option>
                        <option value="percentage" @selected(old('discount_type', $coupon->discount_type) === 'percentage')>
                            Percentage Discount (%)
                        </option>
                        <option value="fixed" @selected(old('discount_type', $coupon->discount_type) === 'fixed')>
                            Fixed Amount Discount (ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¹)
                        </option>
                    </select>
                    @error('discount_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Discount Value <span class="required">*</span></label>
                    <input type="number"
                           name="discount_value"
                           id="discountValue"
                           class="form-control @error('discount_value') is-invalid @enderror"
                           value="{{ old('discount_value', $coupon->discount_value) }}"
                           min="0.01"
                           step="0.01"
                           placeholder="Enter discount value"
                           required>
                    <div class="form-hint" id="discountHint">Select a discount type first.</div>
                    @error('discount_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Minimum Order Amount (ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¹)</label>
                    <input type="number"
                           name="minimum_order_amount"
                           class="form-control @error('minimum_order_amount') is-invalid @enderror"
                           value="{{ old('minimum_order_amount', $coupon->minimum_order_amount) }}"
                           min="0"
                           step="0.01"
                           placeholder="0.00">
                    <div class="form-hint">Minimum cart value required to use this coupon.</div>
                    @error('minimum_order_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Maximum Discount Amount (ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¹)</label>
                    <input type="number"
                           name="maximum_discount_amount"
                           class="form-control @error('maximum_discount_amount') is-invalid @enderror"
                           value="{{ old('maximum_discount_amount', $coupon->maximum_discount_amount) }}"
                           min="0.01"
                           step="0.01"
                           placeholder="Leave blank for no cap">
                    <div class="form-hint">Useful for percentage discounts with a maximum saving.</div>
                    @error('maximum_discount_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- VALIDITY AND USAGE --}}
        <div class="form-panel">
            <h3 class="section-heading">3. Validity & Usage Limits</h3>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Start Date & Time</label>
                    <input type="datetime-local"
                           name="starts_at"
                           class="form-control @error('starts_at') is-invalid @enderror"
                           value="{{ old('starts_at', $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}">
                    <div class="form-hint">Leave blank to allow immediate validity.</div>
                    @error('starts_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Expiry Date & Time</label>
                    <input type="datetime-local"
                           name="expires_at"
                           class="form-control @error('expires_at') is-invalid @enderror"
                           value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}">
                    <div class="form-hint">Leave blank if the coupon has no expiry date.</div>
                    @error('expires_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Total Usage Limit</label>
                    <input type="number"
                           name="usage_limit"
                           class="form-control @error('usage_limit') is-invalid @enderror"
                           value="{{ old('usage_limit', $coupon->usage_limit) }}"
                           min="1"
                           placeholder="Unlimited">
                    <div class="form-hint">Maximum number of successful coupon uses across all customers.</div>
                    @error('usage_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Usage Limit Per Customer</label>
                    <input type="number"
                           name="usage_limit_per_customer"
                           class="form-control @error('usage_limit_per_customer') is-invalid @enderror"
                           value="{{ old('usage_limit_per_customer', $coupon->usage_limit_per_customer) }}"
                           min="1"
                           placeholder="Unlimited">
                    <div class="form-hint">Maximum successful uses by one customer.</div>
                    @error('usage_limit_per_customer') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- RESTRICTIONS --}}
        <div class="form-panel">
            <h3 class="section-heading">4. Coupon Restrictions</h3>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="check-card">
                        <input type="hidden" name="first_order_only" value="0">
                        <div class="form-check">
                            <input type="checkbox"
                                   name="first_order_only"
                                   id="firstOrderOnly"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('first_order_only', $coupon->first_order_only))>
                            <label class="form-check-label" for="firstOrderOnly">
                                First Order Customers Only
                            </label>
                        </div>
                        <div class="form-hint">Restrict this coupon to customers placing their first order.</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Applicable Products</label>
                <div class="form-hint mb-2">Leave all products unselected to allow every product.</div>

                <div class="selection-box">
                    @forelse($products as $product)
                        <div class="selection-item">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="product_ids[]"
                                       value="{{ $product->id }}"
                                       id="product{{ $product->id }}"
                                       class="form-check-input"
                                       @checked(in_array($product->id, old('product_ids', $coupon->products->pluck('id')->all())))>
                                <label class="form-check-label" for="product{{ $product->id }}">
                                    {{ $product->name }}
                                </label>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No products available.</p>
                    @endforelse
                </div>
                @error('product_ids') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                @error('product_ids.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Applicable Categories</label>
                <div class="form-hint mb-2">Leave all categories unselected to allow every category.</div>

                <div class="selection-box">
                    @forelse($categories as $category)
                        <div class="selection-item">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="category_ids[]"
                                       value="{{ $category->id }}"
                                       id="category{{ $category->id }}"
                                       class="form-check-input"
                                       @checked(in_array($category->id, old('category_ids', $coupon->categories->pluck('id')->all())))>
                                <label class="form-check-label" for="category{{ $category->id }}">
                                    {{ $category->name }}
                                </label>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No categories available.</p>
                    @endforelse
                </div>
                @error('category_ids') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                @error('category_ids.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="form-label">Applicable Branches</label>
                <div class="form-hint mb-2">
                    Leave all branches unselected to make this coupon available at every company branch.
                </div>

                <div class="selection-box">
                    @forelse($branches as $branch)
                        <div class="selection-item">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="branch_ids[]"
                                       value="{{ $branch->id }}"
                                       id="branch{{ $branch->id }}"
                                       class="form-check-input"
                                       @checked(in_array($branch->id, old('branch_ids', $coupon->branches->pluck('id')->all())))>
                                <label class="form-check-label" for="branch{{ $branch->id }}">
                                    {{ $branch->branch_name }} ({{ $branch->branch_code }})
                                </label>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No active branches available.</p>
                    @endforelse
                </div>
                @error('branch_ids') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                @error('branch_ids.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- SALES CHANNELS AND STATUS --}}
        <div class="form-panel">
            <h3 class="section-heading">5. Sales Channels & Status</h3>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="check-card">
                        <input type="hidden" name="is_online" value="0">
                        <div class="form-check">
                            <input type="checkbox"
                                   name="is_online"
                                   id="isOnline"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('is_online', $coupon->is_online ? '1' : '0') == '1')>
                            <label class="form-check-label" for="isOnline">
                                Online Store
                            </label>
                        </div>
                        <div class="form-hint">Allow customers to apply this coupon on the online store.</div>
                    </div>
                    @error('is_online') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <div class="check-card">
                        <input type="hidden" name="is_pos" value="0">
                        <div class="form-check">
                            <input type="checkbox"
                                   name="is_pos"
                                   id="isPos"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('is_pos', $coupon->is_pos ? '1' : '0') == '1')>
                            <label class="form-check-label" for="isPos">
                                Point of Sale (POS)
                            </label>
                        </div>
                        <div class="form-hint">Allow cashiers to apply this coupon at the counter.</div>
                    </div>
                    @error('is_pos') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Coupon Status <span class="required">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="draft" @selected(old('status', $coupon->status) === 'draft')>Draft</option>
                        <option value="active" @selected(old('status', $coupon->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $coupon->status) === 'inactive')>Inactive</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-end mb-4">
            <a href="{{ route('admin.coupons.index') }}" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-save">
                <i class="bi bi-ticket-perforated me-1"></i> Edit Coupon
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const codeInput = document.getElementById('couponCode');
    const typeInput = document.getElementById('discountType');
    const valueInput = document.getElementById('discountValue');
    const hint = document.getElementById('discountHint');

    codeInput.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/\s+/g, '');
    });

    function updateDiscountHint() {
        if (typeInput.value === 'percentage') {
            valueInput.max = '100';
            valueInput.placeholder = 'Enter percentage (1ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ100)';
            hint.textContent = 'Enter a percentage between 0 and 100.';
        } else if (typeInput.value === 'fixed') {
            valueInput.removeAttribute('max');
            valueInput.placeholder = 'Enter amount in rupees';
            hint.textContent = 'Enter the fixed discount amount in rupees.';
        } else {
            valueInput.removeAttribute('max');
            valueInput.placeholder = 'Enter discount value';
            hint.textContent = 'Select a discount type first.';
        }
    }

    typeInput.addEventListener('change', updateDiscountHint);
    updateDiscountHint();
});
</script>

@endsection