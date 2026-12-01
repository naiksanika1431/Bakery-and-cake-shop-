<?php

namespace App\Services;

use App\Models\BranchProduct;
use App\Models\LowStockAlert;
use Illuminate\Support\Facades\DB;

class LowStockAlertService
{
    public function sync(BranchProduct $branchProduct): void
    {
        DB::transaction(function () use ($branchProduct) {
            $lockedProduct = BranchProduct::query()
                ->lockForUpdate()
                ->find($branchProduct->id);

            if (!$lockedProduct) {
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
                $activeAlert->update([
                    'alert_type' => $alertType,
                    'current_stock' => $stock,
                    'minimum_stock' => $minimum,
                    'resolved_at' => null,
                ]);

                return;
            }

            LowStockAlert::create([
                'branch_product_id' => $lockedProduct->id,
                'alert_type' => $alertType,
                'current_stock' => $stock,
                'minimum_stock' => $minimum,
                'status' => 'active',
            ]);
        });
    }
}
