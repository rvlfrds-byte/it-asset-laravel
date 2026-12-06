@extends('layouts.app')
@section('title', 'Detail Log History')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">SECURITY / AUDIT TRAIL</div><h1>Detail Perubahan #{{ $auditLog->id }}</h1><p>Rincian aktivitas {{ $auditLog->created_at->format('d M Y, H:i:s') }}</p></div>
    <a class="btn btn-secondary" href="{{ url()->previous() === url()->current() ? route('audit-logs.index') : url()->previous() }}">← Kembali</a>
</div>
<section class="panel audit-metadata">
    <div class="panel-head"><div><h2>Informasi Aktivitas</h2><p>Informasi ini tersimpan sebagai jejak audit, termasuk jika data asal sudah dihapus.</p></div></div>
    <dl class="details-list">
        <div><dt>Pengguna</dt><dd>{{ $auditLog->actor_name }} ({{ $auditLog->actor_email }})</dd></div>
        <div><dt>Tindakan</dt><dd><span class="audit-event audit-event-{{ $auditLog->event }}">{{ \App\Models\AuditLog::EVENTS[$auditLog->event] ?? $auditLog->event }}</span></dd></div>
        <div><dt>Objek</dt><dd>{{ \App\Models\AuditLog::SUBJECTS[$auditLog->subject_type] ?? $auditLog->subject_type }} / {{ $auditLog->subject_label }} (ID #{{ $auditLog->subject_id }})</dd></div>
        <div><dt>Waktu</dt><dd>{{ $auditLog->created_at->format('d/m/Y H:i:s') }}</dd></div>
        <div><dt>Alamat IP</dt><dd>{{ $auditLog->ip_address ?? '—' }}</dd></div>
    </dl>
</section>
<section class="panel">
    <div class="panel-head"><div><h2>Data Sebelum & Sesudah</h2><p>Nilai yang berubah pada tindakan ini. Password dan token tidak direkam.</p></div></div>
    <div class="table-scroll"><table class="data-table audit-diff-table">
        <thead><tr><th>FIELD</th><th>SEBELUM</th><th>SESUDAH</th></tr></thead>
        <tbody>
        @forelse($fields as $field)
            <tr>
                <td><strong>{{ \App\Models\AuditLog::FIELDS[$field] ?? $field }}</strong></td>
                <td class="audit-value">{{ ($auditLog->old_values ?? [])[$field] ?? '—' }}</td>
                <td class="audit-value">{{ ($auditLog->new_values ?? [])[$field] ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="3"><div class="empty-state">Tidak ada detail nilai perubahan.</div></td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
