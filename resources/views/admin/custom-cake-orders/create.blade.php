@extends('layouts.admin.app')

@section('title', $order ? 'Edit Custom Cake Order' : 'New Custom Cake Order')

@section('content')
@php
    $cake = $order?->customCakeDetail;
    $accountId = old('customer_account_id', $order?->customer_account_id);
    $customerName = old('customer_name', $order?->customer_name);
    $customerPhone = old('customer_phone', $order?->customer_phone);
    $customerEmail = old('customer_email', $order?->customer_email);
    $requiredDate = old('required_date', $cake?->required_date?->format('Y-m-d'));
    $requiredTime = old('required_time', $cake?->required_time ? \Illuminate\Support\Carbon::parse($cake->required_time)->format('H:i') : '');
    $fulfilment = old('fulfilment_type', $cake?->fulfilment_type ?? 'pickup');
    $isEdit = (bool) $order;
@endphp

<div class="cco-page">

    {{-- Page Header --}}
    <div class="cco-header">
        <div class="cco-header-content">
            <a href="{{ route('admin.custom-cake-orders.index') }}" class="cco-back">
                <i class="bi bi-arrow-left"></i>
                Back to Custom Cake Orders
            </a>

            <div class="cco-title-row">
                <div class="cco-title-icon">
                    <i class="bi bi-cake2"></i>
                </div>
                <div>
                    <h2>{{ $isEdit ? 'Edit Custom Cake Order' : 'Create Custom Cake Order' }}</h2>
                    <p>
                        {{ $isEdit
                            ? 'Update customer requirements while the quotation is still a draft.'
                            : 'Enter customer information and cake requirements to create a draft order.' }}
                    </p>
                </div>
            </div>
        </div>

        @if($isEdit)
            <span class="cco-order-number">
                <i class="bi bi-receipt me-1"></i>
                {{ $order->order_number }}
            </span>
        @endif
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger cco-error">
            <strong><i class="bi bi-exclamation-circle me-1"></i> Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.custom-cake-orders.update', $order->id) : route('admin.custom-cake-orders.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        {{-- CUSTOMER INFORMATION --}}
        <section class="cco-card">
            <div class="cco-section-heading">
                <span class="cco-section-icon">
                    <i class="bi bi-person"></i>
                </span>
                <div>
                    <h5>Customer Information</h5>
                    <p>Select an existing customer account or enter customer details manually.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">
                        Existing Customer Account
                        <span class="cco-muted">(Optional)</span>
                    </label>

                    <select name="customer_account_id" id="customer_account_id" class="form-select">
                        <option value="">Manual customer entry / No login account</option>

                        @foreach($customerAccounts as $account)
                            <option
                                value="{{ $account->id }}"
                                data-name="{{ $account->name }}"
                                data-phone="{{ $account->phone }}"
                                data-email="{{ $account->email }}"
                                @selected((string) $accountId === (string) $account->id)
                            >
                                {{ $account->name }} — {{ $account->phone }} ({{ $account->email }})
                            </option>
                        @endforeach
                    </select>

                    <small class="cco-help">
                        <i class="bi bi-info-circle"></i>
                        Selecting an account links this order to the customer's login.
                    </small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="customer_name"
                        id="customer_name"
                        class="form-control"
                        value="{{ $customerName }}"
                        maxlength="255"
                        placeholder="Enter customer name"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="customer_phone"
                        id="customer_phone"
                        class="form-control"
                        value="{{ $customerPhone }}"
                        maxlength="20"
                        placeholder="Enter phone number"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="customer_email"
                        id="customer_email"
                        class="form-control"
                        value="{{ $customerEmail }}"
                        maxlength="255"
                        placeholder="Enter email address"
                    >
                </div>
            </div>
        </section>

        {{-- CAKE REQUIREMENTS --}}
        <section class="cco-card">
            <div class="cco-section-heading">
                <span class="cco-section-icon">
                    <i class="bi bi-cake2"></i>
                </span>
                <div>
                    <h5>Cake Requirements</h5>
                    <p>Capture the customer's requested cake specifications.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Occasion <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="occasion"
                        class="form-control"
                        value="{{ old('occasion', $cake?->occasion) }}"
                        placeholder="Birthday, Wedding, Anniversary..."
                        required
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Required Date <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        name="required_date"
                        class="form-control"
                        value="{{ $requiredDate }}"
                        min="{{ now()->toDateString() }}"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Required Time <span class="text-danger">*</span></label>
                    <input
                        type="time"
                        name="required_time"
                        class="form-control"
                        value="{{ $requiredTime }}"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Number of Servings <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        name="servings"
                        class="form-control"
                        value="{{ old('servings', $cake?->servings) }}"
                        min="1"
                        max="10000"
                        placeholder="Example: 20"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Flavour <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="flavour"
                        class="form-control"
                        value="{{ old('flavour', $cake?->flavour) }}"
                        placeholder="Chocolate, Vanilla, Butterscotch..."
                        required
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Weight (kg) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        name="weight"
                        class="form-control"
                        value="{{ old('weight', $cake?->weight_kg) }}"
                        min="0.5"
                        max="100"
                        step="0.01"
                        placeholder="Example: 2.5"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cake Size</label>
                    <input
                        type="text"
                        name="cake_size"
                        class="form-control"
                        value="{{ old('cake_size', $cake?->cake_size) }}"
                        placeholder="Small, Medium, Large or custom size"
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cake Shape <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="shape"
                        class="form-control"
                        value="{{ old('shape', $cake?->shape) }}"
                        placeholder="Round, Heart, Number, Custom..."
                        required
                        maxlength="255"
                    >
                    <small class="cco-help">Any custom shape is allowed.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Dimensions</label>
                    <input
                        type="text"
                        name="dimensions"
                        class="form-control"
                        value="{{ old('dimensions', $cake?->dimensions) }}"
                        placeholder="Example: 12 × 10 × 8 inches"
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Shape Complexity</label>
                    <select name="shape_complexity" class="form-select">
                        <option value="">Not specified</option>

                        @foreach([
                            'simple' => 'Simple',
                            'medium' => 'Medium',
                            'complex' => 'Complex',
                            'very_complex' => 'Very Complex'
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(old('shape_complexity', $cake?->shape_complexity) === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- DESIGN & DECORATION --}}
        <section class="cco-card">
            <div class="cco-section-heading">
                <span class="cco-section-icon">
                    <i class="bi bi-palette"></i>
                </span>
                <div>
                    <h5>Design & Decoration</h5>
                    <p>Record the requested theme, colours, cream and decoration details.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Theme</label>
                    <input
                        type="text"
                        name="theme"
                        class="form-control"
                        value="{{ old('theme', $cake?->theme) }}"
                        placeholder="Floral, Cartoon, Minimal..."
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Colour</label>
                    <input
                        type="text"
                        name="colour"
                        class="form-control"
                        value="{{ old('colour', $cake?->colour) }}"
                        placeholder="Pink, Blue, White..."
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cream Type</label>
                    <input
                        type="text"
                        name="cream_type"
                        class="form-control"
                        value="{{ old('cream_type', $cake?->cream_type) }}"
                        placeholder="Whipped cream, Buttercream..."
                        maxlength="255"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Decorations</label>
                    <textarea
                        name="decorations"
                        class="form-control"
                        rows="3"
                        maxlength="2000"
                        placeholder="Describe decoration requirements..."
                    >{{ old('decorations', $cake?->decorations) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Cake Message</label>
                    <textarea
                        name="cake_message"
                        class="form-control"
                        rows="3"
                        maxlength="500"
                        placeholder="Message to be written on the cake..."
                    >{{ old('cake_message', $cake?->cake_message) }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Reference Image</label>
                    <input
                        type="file"
                        name="reference_image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small class="cco-help">
                        <i class="bi bi-image"></i>
                        JPG, JPEG, PNG or WEBP. Maximum file size: 5 MB.
                    </small>

                    @if($cake?->reference_image_path)
                        <div class="cco-existing-image mt-3">
                            <span><i class="bi bi-paperclip"></i> Current reference image:</span>
                            <a
                                href="{{ asset('storage/' . $cake->reference_image_path) }}"
                                target="_blank"
                                rel="noopener"
                            >
                                View uploaded image
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- FULFILMENT DETAILS --}}
        <section class="cco-card">
            <div class="cco-section-heading">
                <span class="cco-section-icon">
                    <i class="bi bi-truck"></i>
                </span>
                <div>
                    <h5>Fulfilment Details</h5>
                    <p>Choose customer pickup or delivery.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Fulfilment Type <span class="text-danger">*</span></label>
                    <select name="fulfilment_type" id="fulfilment_type" class="form-select" required>
                        <option value="pickup" @selected($fulfilment === 'pickup')>Store Pickup</option>
                        <option value="delivery" @selected($fulfilment === 'delivery')>Home Delivery</option>
                    </select>
                </div>
            </div>

            <div
                id="delivery_fields"
                class="row g-3 mt-1"
                style="{{ $fulfilment === 'delivery' ? '' : 'display:none;' }}"
            >
                <div class="col-12">
                    <label class="form-label">Delivery Address <span class="text-danger">*</span></label>
                    <textarea
                        name="delivery_address"
                        id="delivery_address"
                        class="form-control"
                        rows="2"
                        maxlength="1000"
                    >{{ old('delivery_address', $order?->delivery_address) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">City <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="delivery_city"
                        id="delivery_city"
                        class="form-control"
                        value="{{ old('delivery_city', $order?->delivery_city) }}"
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">State <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="delivery_state"
                        id="delivery_state"
                        class="form-control"
                        value="{{ old('delivery_state', $order?->delivery_state) }}"
                        maxlength="255"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Pincode <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="delivery_pincode"
                        id="delivery_pincode"
                        class="form-control"
                        value="{{ old('delivery_pincode', $order?->delivery_pincode) }}"
                        maxlength="20"
                    >
                </div>
            </div>
        </section>

        {{-- SPECIAL INSTRUCTIONS --}}
        <section class="cco-card">
            <div class="cco-section-heading">
                <span class="cco-section-icon">
                    <i class="bi bi-chat-left-text"></i>
                </span>
                <div>
                    <h5>Special Instructions</h5>
                    <p>Any additional customer requirements or instructions.</p>
                </div>
            </div>

            <textarea
                name="special_instructions"
                class="form-control"
                rows="4"
                maxlength="5000"
                placeholder="Enter special instructions..."
            >{{ old('special_instructions', $cake?->special_instructions) }}</textarea>
        </section>

        {{-- QUOTATION NOTE --}}
        <div class="cco-note">
            <div class="cco-note-icon">
                <i class="bi bi-info-circle"></i>
            </div>
            <div>
                <strong>Quotation and pricing</strong>
                <p class="mb-0">
                    This order will be saved as a draft with zero pricing.
                    You can enter the final price and requested advance separately
                    from the order details page. No quotation will be sent automatically.
                </p>
            </div>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="cco-actions">
            <a href="{{ route('admin.custom-cake-orders.index') }}" class="btn cco-cancel">
                <i class="bi bi-x-lg me-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn cco-submit">
                <i class="bi bi-check-lg me-1"></i>
                {{ $isEdit ? 'Save Changes' : 'Create Draft Order' }}
            </button>
        </div>
    </form>
</div>

<style>
    /* ==========================================
       CUSTOM CAKE ORDER FORM
       RECIPE MANAGEMENT COLOUR PALETTE
    ========================================== */

    .cco-page {
        --brown: #4A2616;
        --brown-light: #75452f;
        --cream: #f9efe3;
        --paper: #fffaf4;
        --text: #4a2f26;
        --muted: #8d7468;
        --line: #ead8c8;
        --caramel: #d9a066;
        --caramel-light: #f4e3d0;

        color: var(--text);
        padding: 5px 0 40px;
    }

    /* HEADER */

    .cco-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        padding: 25px 28px;
        margin-bottom: 24px;
        border-radius: 17px;
        background: linear-gradient(130deg, #4A2616 0%, #75452f 100%);
        box-shadow: 0 7px 20px rgba(74, 38, 22, .13);
    }

    .cco-header-content {
        min-width: 0;
    }

    .cco-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #f4dfca;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 17px;
        transition: .2s ease;
    }

    .cco-back:hover {
        color: #fff;
        transform: translateX(-3px);
    }

    .cco-title-row {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .cco-title-icon {
        width: 53px;
        height: 53px;
        border-radius: 15px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        color: #fff4e8;
        background: rgba(255, 250, 244, .15);
        border: 1px solid rgba(255, 250, 244, .2);
        font-size: 25px;
    }

    .cco-header h2 {
        color: #fffaf4;
        font-size: 26px;
        font-weight: 750;
        margin: 0 0 6px;
        letter-spacing: -.4px;
    }

    .cco-header p {
        color: #ead4c1;
        font-size: 13px;
        margin: 0;
    }

    .cco-order-number {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 10px 15px;
        border-radius: 10px;
        color: var(--brown);
        background: #fffaf4;
        font-size: 13px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* ERROR MESSAGE */

    .cco-error {
        border-radius: 12px;
        margin-bottom: 20px;
    }

    /* FORM CARDS */

    .cco-card {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 19px;
        box-shadow: 0 4px 16px rgba(74, 38, 22, .045);
        transition: box-shadow .2s ease, border-color .2s ease;
    }

    .cco-card:hover {
        border-color: #dfc5ad;
        box-shadow: 0 6px 20px rgba(74, 38, 22, .065);
    }

    /* SECTION HEADING */

    .cco-section-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 23px;
        padding-bottom: 17px;
        border-bottom: 1px solid var(--line);
    }

    .cco-section-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        color: var(--brown);
        background: var(--caramel-light);
        border: 1px solid #ecd3b7;
        font-size: 20px;
    }

    .cco-section-heading h5 {
        color: var(--brown);
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .cco-section-heading p {
        color: var(--muted);
        font-size: 12.5px;
        margin: 0;
    }

    /* LABELS */

    .cco-page .form-label {
        color: var(--brown-light);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .cco-muted {
        color: var(--muted);
        font-size: 12px;
        font-weight: 500;
    }

    /* INPUTS */

    .cco-page .form-control,
    .cco-page .form-select {
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid var(--line);
        border-radius: 9px;
        color: var(--text);
        background-color: #fff;
        font-size: 13px;
        box-shadow: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .cco-page .form-control::placeholder {
        color: #b09a8d;
        opacity: 1;
    }

    .cco-page textarea.form-control {
        min-height: 95px;
        resize: vertical;
        line-height: 1.6;
    }

    .cco-page .form-control:focus,
    .cco-page .form-select:focus {
        border-color: var(--caramel);
        box-shadow: 0 0 0 3px rgba(217, 160, 102, .17);
        background-color: #fff;
    }

    .cco-page input[type="file"].form-control {
        padding: 8px 10px;
    }

    .cco-page input[type="file"]::file-selector-button {
        background: var(--caramel-light);
        color: var(--brown);
        border: 0;
        border-radius: 6px;
        padding: 7px 12px;
        margin-right: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    /* HELP TEXT */

    .cco-help {
        display: inline-block;
        color: var(--muted);
        font-size: 11.5px;
        margin-top: 7px;
    }

    .cco-help i {
        color: var(--caramel);
        margin-right: 3px;
    }

    /* EXISTING IMAGE */

    .cco-existing-image {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 11px 13px;
        border: 1px dashed #dfc5ad;
        border-radius: 9px;
        background: #fff7ed;
        font-size: 12px;
        color: var(--muted);
    }

    .cco-existing-image a {
        color: var(--brown-light);
        font-weight: 750;
        text-decoration: none;
    }

    .cco-existing-image a:hover {
        color: var(--brown);
        text-decoration: underline;
    }

    /* QUOTATION NOTE */

    .cco-note {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid #ead2b8;
        border-radius: 12px;
        background: #fff3e4;
        color: var(--brown);
        margin-bottom: 21px;
    }

    .cco-note-icon {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        color: var(--brown);
        background: #f2dfc8;
        font-size: 18px;
    }

    .cco-note strong {
        display: block;
        font-size: 13px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .cco-note p {
        color: #80604c;
        font-size: 12.5px;
        line-height: 1.6;
    }

    /* ACTION BUTTONS */

    .cco-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 11px;
    }

    .cco-cancel,
    .cco-submit {
        min-height: 44px;
        padding: 11px 21px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        transition: all .2s ease;
    }

    .cco-cancel {
        color: var(--brown-light);
        background: var(--paper);
        border: 1px solid var(--line);
    }

    .cco-cancel:hover {
        color: var(--brown);
        background: var(--cream);
        border-color: #d8b99d;
    }

    .cco-submit {
        color: #fffaf4;
        background: linear-gradient(130deg, #4A2616, #75452f);
        border: 1px solid var(--brown);
        box-shadow: 0 4px 10px rgba(74, 38, 22, .13);
    }

    .cco-submit:hover {
        color: #fff;
        background: linear-gradient(130deg, #60351f, #875438);
        border-color: #60351f;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(74, 38, 22, .18);
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {
        .cco-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 21px;
        }

        .cco-header h2 {
            font-size: 21px;
        }

        .cco-title-icon {
            width: 45px;
            height: 45px;
            font-size: 21px;
        }

        .cco-card {
            padding: 18px;
        }

        .cco-section-heading {
            gap: 11px;
        }

        .cco-section-heading p {
            line-height: 1.5;
        }

        .cco-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .cco-actions .btn {
            width: 100%;
        }

        .cco-order-number {
            align-self: flex-start;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Existing customer account autofill
    const accountSelect = document.getElementById('customer_account_id');
    const nameInput = document.getElementById('customer_name');
    const phoneInput = document.getElementById('customer_phone');
    const emailInput = document.getElementById('customer_email');

    if (accountSelect) {
        accountSelect.addEventListener('change', function () {
            const option = this.options[this.selectedIndex];

            if (!this.value) {
                return;
            }

            nameInput.value = option.dataset.name || '';
            phoneInput.value = option.dataset.phone || '';
            emailInput.value = option.dataset.email || '';
        });
    }

    // Delivery fields visibility and validation
    const fulfilmentSelect = document.getElementById('fulfilment_type');
    const deliveryFields = document.getElementById('delivery_fields');

    const deliveryInputs = [
        document.getElementById('delivery_address'),
        document.getElementById('delivery_city'),
        document.getElementById('delivery_state'),
        document.getElementById('delivery_pincode')
    ];

    function updateDeliveryFields() {
        const isDelivery = fulfilmentSelect.value === 'delivery';

        deliveryFields.style.display = isDelivery ? '' : 'none';

        deliveryInputs.forEach(function (input) {
            if (input) {
                input.required = isDelivery;
            }
        });
    }

    if (fulfilmentSelect && deliveryFields) {
        fulfilmentSelect.addEventListener('change', updateDeliveryFields);
        updateDeliveryFields();
    }
});
</script>
@endsection
