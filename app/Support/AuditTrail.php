<?php

namespace App\Support;

use App\Models\Asset;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Snapshot hanya memuat kolom yang diizinkan. Password dan token tidak dicatat.
 * Dipanggil oleh controller setelah operasi CRUD tervalidasi.
 */
class AuditTrail
{
    public static function assetSnapshot(Asset $asset): array
    {
        $result = [];
        foreach (array_diff($asset->getFillable(), ['created_by']) as $column) {
            $result[$column] = $asset->getRawOriginal($column);
        }

        return $result;
    }

    public static function userSnapshot(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];
    }

    /**
     * Mengembalikan null jika update tidak mengubah nilai data.
     * Untuk update, hanya field yang berbeda dicatat.
     */
    public static function record(
        Request $request,
        string $event,
        string $subjectType,
        int $subjectId,
        string $subjectLabel,
        array $before = [],
        array $after = []
    ): ?AuditLog {
        $oldValues = [];
        $newValues = [];

        foreach (array_unique(array_merge(array_keys($before), array_keys($after))) as $field) {
            $old = $before[$field] ?? null;
            $new = $after[$field] ?? null;

            if ($event === 'updated' && $old === $new) {
                continue;
            }

            if ($event !== 'created') {
                $oldValues[$field] = $old;
            }
            if ($event !== 'deleted') {
                $newValues[$field] = $new;
            }
        }

        if ($event === 'updated' && $oldValues === [] && $newValues === []) {
            return null;
        }

        $actor = $request->user();

        return AuditLog::create([
            'user_id' => $actor?->getKey(),
            'actor_name' => $actor?->name ?? 'Sistem',
            'actor_email' => $actor?->email ?? 'system@local',
            'event' => $event,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'subject_label' => $subjectLabel,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 512),
        ]);
    }
}
