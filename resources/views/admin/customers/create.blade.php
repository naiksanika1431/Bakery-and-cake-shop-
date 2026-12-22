@extends('layouts.admin.app')

@section('title', 'Add Customer')
@section('page-heading', 'Add Customer')

@section('content')

<style>
.customer-form-page {
    --brown: #4A2616;
    --brown-light: #75452f;
    --cream: #f9efe3;
    --paper: #fffaf4;
    --text: #4a2f26;
    --muted: #8d7468;
    --line: #ead8c8;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    padding-bottom: 30px;
}
.customer-form-hero {
    background: linear-gradient(130deg, #4A2616, #75452f);
    color: #fffaf4;
    padding: 25px 28px;
    border-radius: 18px;
    margin-bottom: 22px;
}
.customer-form-hero h2 {
    color: #fffaf4;
    margin: 0 0 7px;
    font-size: 1.65rem;
}
.customer-form-hero p {
    color: #f3dfd0;
    margin: 0;
}
.customer-form-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 25px;
}
.customer-form-panel h3 {
    color: var(--brown);
    font-size: 1.15rem;
    margin: 0 0 5px;
}
.customer-form-subtitle {
    color: var(--muted);
    font-size: .85rem;
    margin-bottom: 22px;
}
.customer-form-page .form-label {
    color: var(--text);
    font-weight: 600;
    font-size: .9rem;
    margin-bottom: 7px;
}
.customer-form-page .form-control {
    border: 1px solid var(--line);
    border-radius: 9px;
    padding: 11px 13px;
    background: #fff;
    color: var(--text);
}
.customer-form-page .form-control:focus {
    border-color: var(--brown-light);
    box-shadow: 0 0 0 .2rem rgba(117,69,47,.12);
}
.customer-form-page .form-control.is-invalid {
    border-color: #dc3545;
}
.customer-form-section {
    border-bottom: 1px solid var(--line);
    padding-bottom: 22px;
    margin-bottom: 22px;
}
.customer-form-section:last-of-type {
    border-bottom: 0;
}
.customer-form-section-title {
    color: var(--brown);
    font-weight: 700;
    margin-bottom: 17px;
}
.customer-save-btn {
    background: linear-gradient(135deg, #75452f, #4A2616);
    color: #fff;
    border: 0;
    border-radius: 9px;
    padding: 11px 22px;
    font-weight: 600;
}
.customer-save-btn:hover {
    color: #fff;
    opacity: .92;
}
.customer-cancel-btn {
    background: var(--cream);
    color: var(--brown);
    border: 1px solid var(--line);
    border-radius: 9px;
    padding: 10px 20px;
    font-weight: 600;
    text-decoration: none;
}
.customer-cancel-btn:hover {
    background: #f1dfce;
    color: var(--brown);
}
.customer-form-page .form-check-input:checked {
    background-color: var(--brown-light);
    border-color: var(--brown-light);
}
@media(max-width:767px) {
    .customer-form-panel { padding: 17px; }
    .customer-form-hero { padding: 21px; }
}
</style>

<div class="customer-form-page">

    <div class="customer-form-hero">
        <h2><i class="fas fa-user-plus me-2"></i>Add New Customer</h2>
        <p>Create a customer profile and maintain their contact details.</p>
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

    <div class="customer-form-panel">
        <form action="{{ route('admin.customers.store') }}" method="POST">
            @csrf

            <div class="customer-form-section">
                <h3 class="customer-form-section-title">
                    <i class="fas fa-user me-2"></i>Basic Information
                </h3>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required maxlength="255"
                               placeholder="Enter customer name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" required maxlength="20"
                               placeholder="Enter phone number">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" maxlength="255"
                               placeholder="customer@example.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="customer-form-section">
                <h3 class="customer-form-section-title">
                    <i class="fas fa-map-marker-alt me-2"></i>Address Information
                </h3>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="address" class="form-label">Address</label>
                        <textarea name="address" id="address" rows="2"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Enter full address">{{ old('address') }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" id="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}" maxlength="100" placeholder="City">
                        @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="state" class="form-label">State</label>
                        <input type="text" name="state" id="state"
                               class="form-control @error('state') is-invalid @enderror"
                               value="{{ old('state') }}" maxlength="100" placeholder="State">
                        @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="pincode" class="form-label">Pincode</label>
                        <input type="text" name="pincode" id="pincode"
                               class="form-control @error('pincode') is-invalid @enderror"
                               value="{{ old('pincode') }}" maxlength="10" placeholder="Pincode">
                        @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="customer-form-section">
                <h3 class="customer-form-section-title">
                    <i class="fas fa-file-invoice me-2"></i>Business Information
                </h3>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="gst_number" class="form-label">GST Number</label>
                        <input type="text" name="gst_number" id="gst_number"
                               class="form-control @error('gst_number') is-invalid @enderror"
                               value="{{ old('gst_number') }}" maxlength="50"
                               placeholder="Enter GST number (optional)">
                        @error('gst_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="customer-form-section">
                <h3 class="customer-form-section-title">
                    <i class="fas fa-sticky-note me-2"></i>Additional Information
                </h3>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Enter any additional customer notes">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" id="is_active"
                                   value="1" class="form-check-input"
                                   {{ old('is_active', '1') ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label fw-semibold">
                                Active Customer
                            </label>
                        </div>
                        <small class="text-muted">New customers are active by default.</small>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ route('admin.customers.index') }}" class="customer-cancel-btn">
                    <i class="fas fa-arrow-left me-1"></i> Cancel
                </a>
                <button type="submit" class="customer-save-btn">
                    <i class="fas fa-save me-1"></i> Save Customer
                </button>
            </div>
        </form>
    </div>
</div>

@endsection