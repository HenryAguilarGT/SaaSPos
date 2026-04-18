<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRestock extends Model
{
    protected $fillable = [
        'tenant_id',
        'product_id',
        'supplier_id',
        'user_id',
        'quantity',
        'unit_cost_price',
        'unit_sale_price',
        'stock_before',
        'stock_after',
        'cost_price_before',
        'cost_price_after',
        'sale_price_before',
        'sale_price_after',
        'supplier_before_id',
        'supplier_after_id',
        'updated_cost_price',
        'updated_sale_price',
        'updated_supplier',
        'restocked_at',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_cost_price' => 'decimal:2',
        'unit_sale_price' => 'decimal:2',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'cost_price_before' => 'decimal:2',
        'cost_price_after' => 'decimal:2',
        'sale_price_before' => 'decimal:2',
        'sale_price_after' => 'decimal:2',
        'updated_cost_price' => 'boolean',
        'updated_sale_price' => 'boolean',
        'updated_supplier' => 'boolean',
        'restocked_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supplierBefore(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_before_id');
    }

    public function supplierAfter(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_after_id');
    }
}
