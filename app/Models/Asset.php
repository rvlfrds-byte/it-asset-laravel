<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    public const TYPES = [
        'hardware' => 'Hardware',
        'software' => 'Software',
        'service' => 'Layanan / Subscription',
    ];

    public const STATUSES = [
        'in_use' => 'Digunakan',
        'in_stock' => 'Tersedia',
        'in_repair' => 'Dalam perbaikan',
        'retired' => 'Pensiun / Nonaktif',
    ];

    protected $fillable = [
        'asset_code', 'name', 'type', 'category', 'brand', 'model',
        'serial_number', 'vendor', 'location', 'department', 'assigned_to',
        'purchase_date', 'purchase_cost', 'status', 'warranty_start',
        'warranty_end', 'subscription_start', 'subscription_end',
        'subscription_cost', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_start' => 'date',
            'warranty_end' => 'date',
            'subscription_start' => 'date',
            'subscription_end' => 'date',
            'purchase_cost' => 'decimal:2',
            'subscription_cost' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
