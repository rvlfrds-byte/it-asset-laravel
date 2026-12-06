@extends('layouts.app')
@section('title', 'Log History')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">SECURITY / AUDIT TRAIL</div>
        <h1>Log History</h1>
        <p>Riwayat aktivitas tambah, ubah, dan hapus data aset maupun pengguna.</p>
    </div>
</div>
<section class="panel filter-panel">
    <div class="panel-head"><div><h2>Filter Aktivitas</h2><p>Telusuri pengguna, aset, tindakan, atau tanggal perubahan.</p></div></div>
    <form action="{{ route('audit-logs.index') }}" method="GET" class="audit-filter-grid">
        @if(!empty($filters['subject_id']))<input type="hidden" name="subject_id" value="{{ $filters['subject_id'] }}">@endif
        <div class="field"><label for="audit-q">Cari User / Aset</label><input id="audit-q" name="q" type="search" placeholder="Nama, email, kode aset..." value="{{ $filters['q'] ?? '' }}"></div>
        <div class="field"><label for="audit-event">Aktivitas</label><select id="audit-event" name="event"><option value="">Semua tindakan</option>@foreach(\App\Models\AuditLog::EVENTS as $value => $label)<option value="{{ $value }}" @selected(($filters['event'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="field"><label for="audit-subject">Objek</label><select id="audit-subject" name="subject_type"><option value="">Semua data</option>@foreach(\App\Models\AuditLog::SUBJECTS as $value => $label)<option value="{{ $value }}" @selected(($filters['subject_type'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="field"><label for="audit-from">Dari Tanggal</label><input id="audit-from" name="from" type="date" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="audit-to">Sampai Tanggal</label><input id="audit-to" name="to" type="date" value="{{ $filters['to'] ?? '' }}"></div>
        <div class="filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-secondary" href="{{ route('audit-logs.index') }}">Reset</a></div>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><div><h2>Riwayat Perubahan</h2><p>{{ $logs->total() }} aktivitas ditemukan · Urutan terbaru</p></div></div>
    <div class="table-scroll"><table class="data-table">
        <thead><tr><th>WAKTU</th><th>PENGGUNA</th><th>AKTIVITAS</th><th>DATA YANG DIUBAH</th><th>DETAIL</th></tr></thead>
        <tbody>
        @forelse($logs as $log)
            <tr>
                <td class="audit-nowrap">{{ $log->created_at->format('d/m/Y') }}<small>{{ $log->created_at->format('H:i:s') }}</small></td>
                <td><strong>{{ $log->actor_name }}</strong><small>{{ $log->actor_email }}</small></td>
                <td><span class="audit-event audit-event-{{ $log->event }}">{{ \App\Models\AuditLog::EVENTS[$log->event] ?? $log->event }}</span></td>
                <td><strong>{{ $log->subject_label }}</strong><small>{{ \App\Models\AuditLog::SUBJECTS[$log->subject_type] ?? $log->subject_type }} · ID #{{ $log->subject_id }}</small></td>
                <td><a class="table-link" href="{{ route('audit-logs.show', $log) }}">Lihat Perubahan</a></td>
            </tr>
        @empty
            <tr><td colspan="5"><div class="empty-state">Belum ada aktivitas pada filter ini. Catatan dimulai setelah fitur Audit Trail diaktifkan.</div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('pagination.custom', ['paginator' => $logs])
</section>
@endsection
