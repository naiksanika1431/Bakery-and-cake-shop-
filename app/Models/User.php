<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'company_id',
    'branch_id',
    'role_id',
])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_pending_secret'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_pending_secret' => 'encrypted',
            'two_factor_enabled_at' => 'datetime',
            'two_factor_last_used_step' => 'integer',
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

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function adminNotifications(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(AdminNotification::class, 'admin_notification_user')
            ->withPivot(['read_at', 'deleted_at'])
            ->withTimestamps();
    }

    public function recoveryCodes(): HasMany
    {
        return $this->hasMany(TwoFactorRecoveryCode::class);
    }

    public function hasPermission(string $permissionCode): bool
    {
        $this->loadMissing('role');

        if (!$this->role) {
            return false;
        }

        // Super Admin has unrestricted system access.
        if ($this->role->role_code === 'super_admin') {
            return true;
        }

        // Branch Admin has operational access within their assigned branch.
        if ($this->role->role_code === 'branch_admin') {
            if ($permissionCode === 'company.settings.manage') {
                return false;
            }

            if (!$this->company_id || !$this->branch_id) {
                return false;
            }

            return $this->branch()
                ->where('company_id', $this->company_id)
                ->exists();
        }

        return $this->role()
            ->whereHas('permissions', function ($query) use ($permissionCode) {
                $query->where('permission_code', $permissionCode);
            })
            ->exists();
    }
}

