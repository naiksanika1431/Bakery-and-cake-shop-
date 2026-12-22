<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'company_id',
        'branch_name',
        'owner_name',
        'branch_code',
        'logo',
        'email',
        'website',
        'phone',
        'whatsapp_number',
        'address',
        'city',
        'state',
        'pincode',
        'gstin',
        'gst_registration_type',
        'gst_state_code',
        'invoice_prefix',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function branchProducts(): HasMany
    {
        return $this->hasMany(BranchProduct::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function deliveryAreas(): HasMany
    {
        return $this->hasMany(BranchDeliveryArea::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function posSettings(): HasMany
    {
        return $this->hasMany(PosSetting::class);
    }
}
