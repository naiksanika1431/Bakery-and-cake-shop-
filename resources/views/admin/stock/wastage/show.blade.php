@extends('layouts.admin.app')

@section('title', 'Wastage Details')
@section('page-heading', 'Wastage Details')

@section('content')

<style>
    .waste-detail {
        --brown: #4A2616;
        --brown-light: #75452f;
        --cream: #f9efe3;
        --paper: #fffaf4;
        --text: #4a2f26;
        --muted: #8d7468;
        --line: #ead9ca;
        color: var(--text);
    }

    .waste-detail .hero {
        background: linear-gradient(120deg, #75452f, #3b2015);
        color: #fffaf4;
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
    }

    .waste-detail .hero h2 {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .waste-detail .hero p {
        color: #f0ded0;
        margin: 0;
        font-size: 13px;
    }

    .waste-detail .panel {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .waste-detail .panel-header {
        background: #fdf8f3;
        border-bottom: 1px solid var(--line);
        padding: 17px 22px;
    }

    .waste-detail .panel-header h5 {
        color: var(--brown);
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .waste-detail .panel-body {
        padding: 22px;
    }

    .waste-detail .detail-label {
        color: var(--muted);
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .waste-detail .detail-value {
        color: var(--brown);
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .waste-detail .detail-item {
        padding: 13px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
        height: 100%;
    }

    .waste-detail .cost-box {
        background: var(--cream);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 18px;
    }

    .waste-detail .total-cost {
        color: var(--brown);
        font-size: 27px;
        font-weight: 800;
    }

    .waste-detail .photo {
        max-width: 100%;
        max-height: 380px;
        object-fit: contain;
        border-radius: 12px;
        border: 1px solid var(--line);
    }

    .waste-detail .notes {
        background: #fff;
        border: 1px solid var(--line);
        padding: 15px;
        border-radius: 10px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        min-height: 65px;
    }

    .waste-detail .btn-back {
        background: var(--brown);
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 9px 16px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .waste-detail .btn-back:hover {
        background: var(--brown-light);
        color: #fff;
    }
</style>

<div class="waste-detail">

    @php
        $product = $wastage->productVariant?->product;
        $variant = $wastage->productVariant;

        $reasonLabel = match($wastage->reason) {
            'expired' => 'Expired',
            'damaged' => 'Damaged',
            'spoiled' => 'Spoiled',
            'production_waste' => 'Production Waste',
            'unsold' => 'Unsold',
            default => 'Other',
        };
    @endphp

    {{-- HERO --}}
    <div class="hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2><i class="bi bi-receipt me-2"></i>Wastage Record #{{ $wastage->id }}</h2>
                <p>Complete information about this stock wastage entry</p>
            </div>

            <a href="{{ route('admin.stock.wastage') }}" class="btn-back">
                <i class="bi bi-arrow-left me-1"></i> Back to Wastage
            </a>
        </div>
    </div>

    {{-- PRODUCT DETAILS --}}
    <div class="panel">
        <div class="panel-header">
            <h5><i class="bi bi-box-seam me-2"></i>Product Information</h5>
        </div>

        <div class="panel-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Product Name</div>
                        <div class="detail-value">{{ $product?->name ?? 'Unknown Product' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Variant</div>
                        <div class="detail-value">{{ $variant?->variant_name ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">SKU</div>
                        <div class="detail-value">{{ $variant?->sku ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Product Type</div>
                        <div class="detail-value">
                            {{ $wastage->product_type === 'raw_material' ? 'Raw Material' : 'Finished Good' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Branch</div>
                        <div class="detail-value">{{ $wastage->branch?->branch_name ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Unit</div>
                        <div class="detail-value">{{ $variant?->unit?->abbreviation ?? 'N/A' }}</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- WASTAGE DETAILS --}}
    <div class="panel">
        <div class="panel-header">
            <h5><i class="bi bi-clipboard-data me-2"></i>Wastage Information</h5>
        </div>

        <div class="panel-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Wasted Quantity</div>
                        <div class="detail-value">
                            {{ number_format((float)$wastage->quantity, 3) }}
                            {{ $variant?->unit?->abbreviation }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Reason</div>
                        <div class="detail-value">{{ $reasonLabel }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-item">
                        <div class="detail-label">Wastage Date</div>
                        <div class="detail-value">
                            {{ $wastage->wastage_date?->format('d M Y') ?? 'N/A' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Recorded By</div>
                        <div class="detail-value">{{ $wastage->recordedBy?->name ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Record Created At</div>
                        <div class="detail-value">
                            {{ $wastage->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- COST DETAILS --}}
    <div class="panel">
        <div class="panel-header">
            <h5><i class="bi bi-currency-rupee me-2"></i>Wastage Cost Details</h5>
        </div>

        <div class="panel-body">
            <div class="cost-box">
                <div class="row align-items-center g-3">

                    <div class="col-md-4">
                        <div class="detail-label">Wasted Quantity</div>
                        <div class="detail-value">
                            {{ number_format((float)$wastage->quantity, 3) }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Unit Cost</div>
                        <div class="detail-value">
                            ₹{{ number_format((float)$wastage->unit_cost, 2) }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Total Wastage Cost</div>
                        <div class="total-cost">
                            ₹{{ number_format((float)$wastage->total_cost, 2) }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- NOTES --}}
    <div class="panel">
        <div class="panel-header">
            <h5><i class="bi bi-chat-left-text me-2"></i>Additional Notes</h5>
        </div>

        <div class="panel-body">
            <div class="notes">{{ $wastage->notes ?: 'No additional notes provided.' }}</div>
        </div>
    </div>

    {{-- PHOTO --}}
    @if($wastage->photo_path)
        <div class="panel">
            <div class="panel-header">
                <h5><i class="bi bi-image me-2"></i>Wastage Photo</h5>
            </div>

            <div class="panel-body">
                <a href="{{ asset('storage/' . $wastage->photo_path) }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/' . $wastage->photo_path) }}"
                         alt="Wastage evidence"
                         class="photo">
                </a>
            </div>
        </div>
    @endif

    {{-- FOOTER --}}
    <div class="mb-4">
        <a href="{{ route('admin.stock.wastage') }}" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i> Back to Wastage History
        </a>
    </div>

</div>

@endsection