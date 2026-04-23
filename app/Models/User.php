<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'email', 'password', 'role', 'tenant_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function restocks(): HasMany
    {
        return $this->hasMany(ProductRestock::class);
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isTenantAdmin(): bool
    {
        return $this->role === 'tenant_admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function canManageProducts(): bool
    {
        return ! $this->isStaff();
    }

    public function canManageRestocks(): bool
    {
        return ! $this->isStaff();
    }

    public function canManageSuppliers(): bool
    {
        return ! $this->isStaff();
    }

    public function canManageCustomers(): bool
    {
        return true;
    }

    public function canDeleteCustomers(): bool
    {
        return ! $this->isStaff();
    }

    public function canAccessFelConfig(): bool
    {
        return ! $this->isStaff();
    }

    public function canDeleteSales(): bool
    {
        return ! $this->isStaff();
    }

    public function canAccessTenant(int $tenantId): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        return $this->tenant_id === $tenantId;
    }
}
