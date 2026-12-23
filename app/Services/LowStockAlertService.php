<?php

namespace App\Services;

use App\Models\BranchProduct;
use App\Models\LowStockAlert;
use Illuminate\Support\Facades\DB;

class LowStockAlertService
{
    public function __construct(
        private AdminNotificationService $adminNotificationService
    ) {}

    public function sync(BranchProduct $branchProduct): void
    {
        $notificationPayload = null;

        DB::transaction(function () use (
            $branchProduct,
            &$notificationPayload
        ) {
            $lockedProduct = BranchProduct::query()
                ->lockForUpdate()
                ->find($branchProduct->id);

            if (!$lockedProduct) {
                return;
            }

            $lockedProduct->loadMissing([
                'branch',
                'productVariant.product',
            ]);

            $branch = $lockedProduct->branch;

            if (!$branch) {
                return;
            }

            $stock = (float) $lockedProduct->stock_quantity;
            $minimum = (float) $lockedProduct->min_stock;

            $alertType = null;

            if ($stock <= 0) {
                $alertType = 'out_of_stock';
            } elseif ($stock <= $minimum) {
                $alertType = 'low_stock';
            }

            $activeAlert = LowStockAlert::query()
                ->where('branch_product_id', $lockedProduct->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if ($alertType === null) {
                if ($activeAlert) {
                    $activeAlert->update([
                        'status' => 'resolved',
                        'resolved_at' => now(),
                        'current_stock' => $stock,
                        'minimum_stock' => $minimum,
                    ]);
                }

                return;
            }

            if ($activeAlert) {
                $typeChanged = $activeAlert->alert_type !== $alertType;

                $activeAlert->update([
                    'alert_type' => $alertType,
                    'current_stock' => $stock,
                    'minimum_stock' => $minimum,
                    'resolved_at' => null,
                ]);

                if ($typeChanged) {
                    $notificationPayload = [
                        'company_id' => $branch->company_id,
                        'branch_id' => $branch->id,
                        'type' => $alertType,
                        'alert' => $activeAlert,
                        'product' => $lockedProduct,
                    ];
                }

                return;
            }

            $newAlert = LowStockAlert::create([
                'branch_product_id' => $lockedProduct->id,
                'alert_type' => $alertType,
                'current_stock' => $stock,
                'minimum_stock' => $minimum,
                'status' => 'active',
            ]);

            $notificationPayload = [
                'company_id' => $branch->company_id,
                'branch_id' => $branch->id,
                'type' => $alertType,
                'alert' => $newAlert,
                'product' => $lockedProduct,
            ];
        });

        if ($notificationPayload === null) {
            return;
        }

        $alert = $notificationPayload['alert'];
        $product = $notificationPayload['product'];

        $variant = $product->productVariant;
        $productName = $variant?->product?->name ?? 'Unknown Product';
        $variantName = $variant?->variant_name;

        $displayName = $variantName
            ? $productName . ' - ' . $variantName
            : $productName;

        $type = $notificationPayload['type'];

        $this->adminNotificationService->create(
            companyId: (int) $notificationPayload['company_id'],
            branchId: (int) $notificationPayload['branch_id'],
            type: $type,
            title: $type === 'out_of_stock'
                ? 'Product Out of Stock'
                : 'Low Stock Alert',
            message: $displayName
                . ' | Current stock: ' . $alert->current_stock
                . ' | Minimum stock: ' . $alert->minimum_stock,
            data: [
                'branch_product_id' => $alert->branch_product_id,
                'low_stock_alert_id' => $alert->id,
            ],
            subject: $alert
        );
    }
}
