<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeldBill extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'user_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'invoice_type',
        'discount_type',
        'discount_value',
        'items',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'discount_value' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
