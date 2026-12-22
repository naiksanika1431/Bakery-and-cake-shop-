@extends('layouts.admin.app')

@section('title', 'Held Bills')
@section('page-heading', 'Held Bills')

@section('content')

<div class="pos-screen">

    <div class="pos-topbar">
        <div>
            <h3><i class="bi bi-pause-circle"></i> Held Bills</h3>
            <p>Saved POS transactions &middot; Resume billing anytime</p>
        </div>

        <div class="pos-top-actions">
            <a href="{{ route('admin.pos.index', ['branch_id' => $branch->id]) }}"
               class="pos-top-btn">
                <i class="bi bi-arrow-left"></i> Back to POS
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1">Your Held Bills</h5>
                    <p class="text-muted mb-0">
                        Branch: {{ $branch->branch_name ?? 'Current Branch' }}
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#f9efe3;color:#4A2616;">
                    {{ $heldBills->count() }} Saved
                </span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    @if($heldBills->isEmpty())
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body text-center py-5">
                <i class="bi bi-receipt-cutoff"
                   style="font-size:48px;color:#b99b83;"></i>

                <h5 class="mt-3">No Held Bills Found</h5>

                <p class="text-muted mb-3">
                    Bills you hold during POS billing will appear here.
                </p>

                <a href="{{ route('admin.pos.index', ['branch_id' => $branch->id]) }}"
                   class="btn"
                   style="background:#4A2616;color:white;">
                    <i class="bi bi-shop"></i> Go to POS
                </a>
            </div>
        </div>
    @else
        <div class="row g-3 mt-1">
            @foreach($heldBills as $heldBill)
                <div class="col-12 col-xl-6" id="held-bill-{{ $heldBill->id }}">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h6 class="mb-1">
                                        Bill #{{ $heldBill->id }}
                                    </h6>

                                    <small class="text-muted">
                                        {{ $heldBill->created_at->format('d M Y, h:i A') }}
                                    </small>
                                </div>

                                <span class="badge"
                                      style="background:#f9efe3;color:#4A2616;">
                                    {{ strtoupper(str_replace('_', ' ', $heldBill->invoice_type)) }}
                                </span>
                            </div>

                            <hr>

                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Customer</small>
                                    <strong>
                                        {{ $heldBill->customer_name ?: 'Walk-in Customer' }}
                                    </strong>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted d-block">Items</small>
                                    <strong>
                                        {{ count($heldBill->items ?? []) }} products
                                    </strong>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted d-block">Discount</small>
                                    <strong>
                                        {{ ucfirst($heldBill->discount_type) }}:
                                        {{ number_format((float) $heldBill->discount_value, 2) }}
                                        {{ $heldBill->discount_type === 'percentage' ? '%' : '₹' }}
                                    </strong>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted d-block">Created By</small>
                                    <strong>
                                        {{ $heldBill->user->name ?? 'Staff' }}
                                    </strong>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="button"
                                        class="btn flex-fill"
                                        style="background:#4A2616;color:white;"
                                        onclick="resumeHeldBill({{ $heldBill->id }})">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Resume Bill
                                </button>

                                <button type="button"
                                        class="btn btn-outline-danger"
                                        onclick="deleteHeldBill({{ $heldBill->id }})">
                                    <i class="bi bi-trash"></i>
                                    Delete
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

<script>
    const heldBillCsrfToken =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    async function resumeHeldBill(id) {
        try {
            const response = await fetch(
                @json(route('admin.pos.held-bills.resume', ['heldBill' => '__ID__', 'branch_id' => $branch->id])).replace('__ID__', id),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to resume this bill.');
            }

            sessionStorage.setItem(
                'zapcodex_pos_resume_bill',
                JSON.stringify(data.held_bill)
            );

            window.location.href =
                @json(route('admin.pos.index', ['branch_id' => $branch->id]));
        } catch (error) {
            alert(error.message || 'Something went wrong while resuming the bill.');
        }
    }

    async function deleteHeldBill(id) {
        if (!confirm('Are you sure you want to delete this held bill?')) {
            return;
        }

        try {
            const response = await fetch(
                @json(route('admin.pos.held-bills.delete', ['heldBill' => '__ID__', 'branch_id' => $branch->id])).replace('__ID__', id),
                {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': heldBillCsrfToken
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to delete this bill.');
            }

            document.getElementById('held-bill-' + id)?.remove();

            alert(data.message || 'Held bill deleted successfully.');

            if (!document.querySelector('[id^="held-bill-"]')) {
                window.location.reload();
            }
        } catch (error) {
            alert(error.message || 'Something went wrong while deleting the bill.');
        }
    }
</script>

@endsection