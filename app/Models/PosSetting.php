<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosSetting extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'default_invoice_type',
        'allow_cash',
        'allow_upi',
        'allow_card',
        'allow_split_payment',
        'allow_due_payment',
        'show_customer_details',
        'show_gst_breakdown',
        'receipt_footer',
        'confirm_before_checkout',
        'auto_print_invoice',
        'allow_item_discount',
        'allow_bill_discount',
    ];

    protected function casts(): array
    {
        return [
            'allow_cash' => 'boolean',
            'allow_upi' => 'boolean',
            'allow_card' => 'boolean',
            'allow_split_payment' => 'boolean',
            'allow_due_payment' => 'boolean',
            'show_customer_details' => 'boolean',
            'show_gst_breakdown' => 'boolean',
            'confirm_before_checkout' => 'boolean',
            'auto_print_invoice' => 'boolean',
            'allow_item_discount' => 'boolean',
            'allow_bill_discount' => 'boolean',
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
}
