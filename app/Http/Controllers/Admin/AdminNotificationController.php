<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminNotificationController extends Controller
{
    private function adminUser(): User
    {
        $user = auth('web')->user();

        abort_unless($user, 401);

        abort_unless(
            in_array($user->role?->role_code, ['super_admin', 'branch_admin']),
            403,
            'You are not authorized to access admin notifications.'
        );

        abort_unless($user->company_id, 403);

        if ($user->role->role_code === 'branch_admin') {
            abort_unless($user->branch_id, 403);
        }

        return $user;
    }

    private function notificationQuery(User $user)
    {
        $query = $user->adminNotifications()
            ->where('admin_notifications.company_id', $user->company_id)
            ->wherePivotNull('deleted_at');

        if ($user->role->role_code === 'branch_admin') {
            $query->where(function ($branchQuery) use ($user) {
                $branchQuery->where(
                    'admin_notifications.branch_id',
                    $user->branch_id
                )->orWhere(function ($registrationQuery) {
                    $registrationQuery
                        ->whereNull('admin_notifications.branch_id')
                        ->where(
                            'admin_notifications.type',
                            'new_customer_registration'
                        );
                });
            });
        }

        return $query;
    }

    public function index()
    {
        $user = $this->adminUser();

        $notifications = $this->notificationQuery($user)
            ->with('branch')
            ->orderByDesc('admin_notifications.created_at')
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function dropdown()
    {
        $user = $this->adminUser();

        $notifications = $this->notificationQuery($user)
            ->orderByDesc('admin_notifications.created_at')
            ->limit(8)
            ->get()
            ->map(function ($notification) {
                $url = route('admin.notifications.index');

                if (in_array($notification->type, ['low_stock', 'out_of_stock'])) {
                    $branchProductId = $notification->data['branch_product_id'] ?? null;

                    if ($branchProductId) {
                        $url = route('admin.stock.finished-goods', [
                            'branch_product_id' => $branchProductId,
                        ]);
                    }
                }

                if ($notification->type === 'new_order') {
                    $orderId = $notification->data['order_id'] ?? null;

                    if ($orderId) {
                        $url = route('admin.orders.show', [
                            'order' => $orderId,
                        ]);
                    }
                }

                if ($notification->type === 'new_customer_registration') {
                    $url = route('admin.customers.index');
                }

                if ($notification->type === 'new_custom_cake_order') {
                    $orderId = $notification->data['order_id'] ?? null;

                    if ($orderId) {
                        $url = route('admin.custom-cake-orders.show', [
                            'id' => $orderId,
                        ]);
                    }
                }

                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'url' => $url,
                    'created_at' => $notification->created_at->format('d M Y, h:i A'),
                    'read_at' => $notification->pivot->read_at,
                ];
            });

        return response()->json([
            'notifications' => $notifications,
        ]);
    }

    public function unreadCount()
    {
        $user = $this->adminUser();

        $count = $this->notificationQuery($user)
            ->wherePivotNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }

    public function markRead(int $notification)
    {
        $user = $this->adminUser();

        $record = $this->notificationQuery($user)
            ->where('admin_notifications.id', $notification)
            ->firstOrFail();

        if (!$record->pivot->read_at) {
            $user->adminNotifications()->updateExistingPivot(
                $record->id,
                ['read_at' => now()]
            );
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        $user = $this->adminUser();

        $ids = $this->notificationQuery($user)
            ->wherePivotNull('read_at')
            ->pluck('admin_notifications.id');

        if ($ids->isNotEmpty()) {
            DB::table('admin_notification_user')
                ->where('user_id', $user->id)
                ->whereIn('admin_notification_id', $ids)
                ->whereNull('deleted_at')
                ->whereNull('read_at')
                ->update([
                    'read_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'All notifications marked as read.');
    }

    public function destroy(int $notification)
    {
        $user = $this->adminUser();

        $record = $this->notificationQuery($user)
            ->where('admin_notifications.id', $notification)
            ->firstOrFail();

        $user->adminNotifications()->updateExistingPivot(
            $record->id,
            ['deleted_at' => now()]
        );

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Notification deleted.');
    }
}

