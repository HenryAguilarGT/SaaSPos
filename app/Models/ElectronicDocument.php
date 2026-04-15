<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectronicDocument extends Model
{
    protected $fillable = [
        'tenant_id',
        'sale_id',
        'provider',
        'document_type',
        'request_xml',
        'response_raw',
        'uuid',
        'series',
        'number',
        'certified_at',
        'status',
        'error_code',
        'error_message',
    ];

    protected $casts = [
        'certified_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function isCertified(): bool
    {
        return $this->status === 'certified';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
