<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchDeliveryArea extends Model
{
    protected $fillable = [
        'branch_id',
        'pincode',
        'delivery_charge',
        'minimum_order_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'delivery_charge' => 'decimal:2',
            'minimum_order_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
