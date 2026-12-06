<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const EVENTS = [
        'created' => 'Ditambahkan',
        'updated' => 'Diubah',
        'deleted' => 'Dihapus',
    ];

    public const SUBJECTS = [
        'asset' => 'Aset IT',
        'user' => 'Pengguna',
    ];

    public const FIELDS = [
        'asset_code' => 'Kode Aset',
        'name' => 'Nama',
        'type' => 'Jenis Aset',
        'category' => 'Kategori',
        'brand' => 'Merek',
        'model' => 'Model',
        'serial_number' => 'Serial Number',
        'vendor' => 'Vendor',
        'location' => 'Lokasi',
        'department' => 'Departemen',
        'assigned_to' => 'PIC / Pengguna',
        'purchase_date' => 'Tanggal Pembelian',
        'purchase_cost' => 'Nilai Pembelian',
        'status' => 'Status',
        'warranty_start' => 'Awal Warranty',
        'warranty_end' => 'Akhir Warranty',
        'subscription_start' => 'Awal Subscription',
        'subscription_end' => 'Akhir Subscription',
        'subscription_cost' => 'Biaya Subscription',
        'notes' => 'Catatan',
        'email' => 'Email',
        'role' => 'Role',
        'password_changed' => 'Password',
    ];

    protected $fillable = [
        'user_id', 'actor_name', 'actor_email', 'event', 'subject_type',
        'subject_id', 'subject_label', 'old_values', 'new_values',
        'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
