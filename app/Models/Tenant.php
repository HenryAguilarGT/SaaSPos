<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
        'nit',
        'phone',
        'legal_name',
        'trade_name',
        'address',
        'establishment_code',
        'is_active',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class);
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function presentations(): HasMany
    {
        return $this->hasMany(Presentation::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function restocks(): HasMany
    {
        return $this->hasMany(ProductRestock::class);
    }

    public function felConfig(): HasMany
    {
        return $this->hasMany(TenantFelConfig::class);
    }

    public function activeFelConfig(): HasMany
    {
        return $this->hasMany(TenantFelConfig::class)->where('is_active', true);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved' && $this->is_active;
    }

    public function approve(User $user): void
    {
        $this->update([
            'status' => 'approved',
            'is_active' => true,
            'approved_at' => now(),
            'approved_by' => $user->id,
        ]);
    }

    public function suspend(): void
    {
        $this->update([
            'status' => 'suspended',
            'is_active' => false,
        ]);
    }
}
