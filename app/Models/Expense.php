<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'expense_category_id',
        'expense_no',
        'expense_date',
        'description',
        'amount',
        'payment_status',
        'payment_method',
        'payment_reference',
        'paid_at',
        'receipt_path',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function markAsPaid(
        string $paymentMethod,
        ?string $paymentReference = null
    ): bool {
        $this->payment_status = 'paid';
        $this->payment_method = $paymentMethod;
        $this->payment_reference = $paymentReference;
        $this->paid_at = now();

        return $this->save();
    }
}
