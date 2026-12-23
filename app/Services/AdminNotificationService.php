<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AdminNotificationService
{
    public function create(
        int $companyId,
        ?int $branchId,
        string $type,
        string $title,
        string $message,
        array $data = [],
        ?Model $subject = null
    ): AdminNotification {
        return DB::transaction(function () use (
            $companyId,
            $branchId,
            $type,
            $title,
            $message,
            $data,
            $subject
        ) {
            if ($branchId !== null) {
                $branchExists = Branch::query()
                    ->where('id', $branchId)
                    ->where('company_id', $companyId)
                    ->exists();

                if (!$branchExists) {
                    throw new InvalidArgumentException(
                        'The selected branch does not belong to this company.'
                    );
                }
            }

            $notification = AdminNotification::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
            ]);

            $userQuery = User::query()
                ->where('company_id', $companyId)
                ->whereHas('role', function ($query) {
                    $query->where('is_active', true);
                })
                ->where(function ($query) use ($branchId) {
                    $query->whereHas('role', function ($roleQuery) {
                        $roleQuery->where('role_code', 'super_admin');
                    });

                    $query->orWhere(function ($branchQuery) use ($branchId) {
                        $branchQuery->whereHas('role', function ($roleQuery) {
                            $roleQuery
                                ->where('role_code', 'branch_admin')
                                ->where('is_active', true);
                        });

                        if ($branchId !== null) {
                            $branchQuery->where('branch_id', $branchId);
                        }
                    });
                });

            $userIds = $userQuery->pluck('id')->all();

            if (!empty($userIds)) {
                $notification->users()->attach($userIds);
            }

            return $notification;
        });
    }
}