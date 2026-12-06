<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'event' => ['nullable', Rule::in(array_keys(AuditLog::EVENTS))],
            'subject_type' => ['nullable', Rule::in(array_keys(AuditLog::SUBJECTS))],
            'subject_id' => ['nullable', 'integer', 'min:1'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $logs = AuditLog::query()
            ->when($filters['q'] ?? null, fn ($q, $search) => $q->where(function ($query) use ($search): void {
                $query->where('actor_name', 'like', '%'.$search.'%')
                    ->orWhere('actor_email', 'like', '%'.$search.'%')
                    ->orWhere('subject_label', 'like', '%'.$search.'%');
            }))
            ->when($filters['event'] ?? null, fn ($q, $event) => $q->where('event', $event))
            ->when($filters['subject_type'] ?? null, fn ($q, $type) => $q->where('subject_type', $type))
            ->when($filters['subject_id'] ?? null, fn ($q, $id) => $q->where('subject_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($filters['to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('audit-logs.index', compact('logs', 'filters'));
    }

    public function show(AuditLog $auditLog): View
    {
        $fields = array_unique(array_merge(
            array_keys($auditLog->old_values ?? []),
            array_keys($auditLog->new_values ?? [])
        ));

        return view('audit-logs.show', compact('auditLog', 'fields'));
    }
}
