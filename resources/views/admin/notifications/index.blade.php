@extends('layouts.admin.app')

@section('title', 'Notifications')
@section('page-heading', 'Notifications')

@section('content')
<div class="notification-page">

    <style>
        .notification-page {
            --brown: #4a2616;
            --brown-light: #75452f;
            --cream: #f9efe3;
            --paper: #fffaf4;
            --text: #4a2f26;
            --muted: #8d7468;
            --line: #ead8c8;
            color: var(--text);
            padding-bottom: 30px;
        }

        .notification-header {
            background: linear-gradient(130deg, #4a2616, #75452f);
            color: #fffaf4;
            padding: 25px 28px;
            border-radius: 18px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .notification-header h2 {
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .notification-header p {
            margin: 0;
            opacity: .8;
        }

        .notification-card {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 19px;
            margin-bottom: 13px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .notification-card.unread {
            background: var(--cream);
            border-left: 4px solid var(--brown);
        }

        .notification-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #ead8c8;
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .notification-details {
            flex: 1;
            min-width: 0;
        }

        .notification-details h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .notification-details p {
            margin: 0 0 8px;
            color: var(--muted);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .notification-time {
            color: var(--muted);
            font-size: 12px;
        }

        .notification-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .notification-actions form {
            display: inline-block;
        }

        .notification-actions button {
            border: 1px solid var(--line);
            background: white;
            color: var(--brown);
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .notification-actions button:hover {
            background: var(--cream);
        }

        .notification-empty {
            text-align: center;
            padding: 65px 20px;
            background: var(--paper);
            border: 1px dashed var(--line);
            border-radius: 16px;
        }

        .notification-empty i {
            font-size: 42px;
            color: var(--brown-light);
        }

        .notification-empty h4 {
            margin-top: 14px;
            font-weight: 700;
        }

        .notification-empty p {
            color: var(--muted);
            margin-bottom: 0;
        }

        .notification-page .btn-brown {
            background: var(--brown);
            color: white;
            border: 1px solid var(--brown);
            border-radius: 9px;
            padding: 9px 15px;
            font-weight: 600;
        }

        .notification-page .btn-brown:hover {
            background: var(--brown-light);
            color: white;
        }

        .notification-page .pagination {
            margin-top: 20px;
        }

        @media(max-width: 576px) {
            .notification-card {
                padding: 14px;
            }

            .notification-header {
                padding: 20px;
            }
        }
    </style>

    @php
        $unreadCount = $notifications->getCollection()
            ->filter(fn($notification) => !$notification->pivot->read_at)
            ->count();

        $notificationIcons = [
            'low_stock' => 'bi-exclamation-triangle',
            'out_of_stock' => 'bi-box-seam',
            'new_order' => 'bi-receipt',
            'new_custom_cake_order' => 'bi-cake2',
            'new_customer_registration' => 'bi-person-plus',
        ];
    @endphp

    <div class="notification-header">
        <div>
            <h2><i class="bi bi-bell me-2"></i>Notifications</h2>
            <p>Stay updated with your bakery activities.</p>
        </div>

        <form method="POST"
              action="{{ route('admin.notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="btn btn-light rounded-pill px-3">
                <i class="bi bi-check2-all me-1"></i>
                Mark All as Read
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($notifications as $notification)
        @php
            $isUnread = !$notification->pivot->read_at;
            $icon = $notificationIcons[$notification->type]
                ?? 'bi-bell';
        @endphp

        <div class="notification-card {{ $isUnread ? 'unread' : '' }}">

            <div class="notification-icon">
                <i class="bi {{ $icon }}"></i>
            </div>

            <div class="notification-details">
                <h5>
                    {{ $notification->title }}

                    @if($isUnread)
                        <span class="badge bg-danger ms-1">New</span>
                    @endif
                </h5>

                <p>{{ $notification->message }}</p>

                <div class="notification-time">
                    <i class="bi bi-clock me-1"></i>
                    {{ $notification->created_at->format('d M Y, h:i A') }}

                    @if($notification->branch)
                        <span class="ms-2">
                            <i class="bi bi-shop me-1"></i>
                            {{ $notification->branch->branch_name }}
                        </span>
                    @endif
                </div>

                <div class="notification-actions">

                    @if($isUnread)
                        <form method="POST"
                              action="{{ route('admin.notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit">
                                <i class="bi bi-check2 me-1"></i>
                                Mark as Read
                            </button>
                        </form>
                    @endif

                    <form method="POST"
                          action="{{ route('admin.notifications.destroy', $notification->id) }}"
                          onsubmit="return confirm('Delete this notification from your list?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">
                            <i class="bi bi-trash me-1"></i>
                            Delete
                        </button>
                    </form>

                </div>
            </div>
        </div>

    @empty
        <div class="notification-empty">
            <i class="bi bi-bell-slash"></i>
            <h4>No Notifications Yet</h4>
            <p>Your bakery notifications will appear here.</p>
        </div>
    @endforelse

    @if($notifications->hasPages())
        <div class="d-flex justify-content-center">
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection
