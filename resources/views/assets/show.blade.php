@extends('layouts.app')
@section('title', 'Detail Aset')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">ASSET INVENTORY / DETAILS</div><h1>{{ $asset->name }}</h1><p>{{ $asset->asset_code }} · {{ $asset->type_label }} · {{ $asset->category ?: 'Tanpa kategori' }}</p></div>
    <div class="heading-actions">
    <a href="{{ route('assets.index') }}" class="btn btn-secondary">
        ← Kembali
    </a>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('audit-logs.index', [
            'subject_type' => 'asset',
            'subject_id' => $asset->id
        ]) }}" class="btn btn-secondary">
            Riwayat Perubahan
        </a>
    @endif

    @if(auth()->user()->canManageAssets())
        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary">
            Edit Aset
        </a>
    @endif
</div>
</div>
<div class="detail-grid">
<section class="panel detail-panel">
    <div class="panel-head"><div><h2>Informasi Inventaris</h2><p>Identitas dan penempatan aset</p></div><span class="status-pill status-{{ $asset->status }}">{{ $asset->status_label }}</span></div>
    <dl class="details-list">
        <div><dt>Kode Aset</dt><dd>{{ $asset->asset_code }}</dd></div>
        <div><dt>Nama Aset</dt><dd>{{ $asset->name }}</dd></div>
        <div><dt>Tipe / Kategori</dt><dd>{{ $asset->type_label }} / {{ $asset->category ?: '—' }}</dd></div>
        <div><dt>Brand / Model</dt><dd>{{ $asset->brand ?: '—' }} / {{ $asset->model ?: '—' }}</dd></div>
        <div><dt>Serial / Referensi Lisensi</dt><dd>{{ $asset->serial_number ?: '—' }}</dd></div>
        <div><dt>Supplier</dt><dd>{{ $asset->vendor ?: '—' }}</dd></div>
        <div><dt>Lokasi / Departemen</dt><dd>{{ $asset->location ?: '—' }} / {{ $asset->department ?: '—' }}</dd></div>
        <div><dt>Assigned To / PIC</dt><dd>{{ $asset->assigned_to ?: '—' }}</dd></div>
        <div><dt>Tanggal Pembelian</dt><dd>{{ $asset->purchase_date?->format('d M Y') ?? '—' }}</dd></div>
        <div><dt>Nilai Pembelian</dt><dd>{{ $asset->purchase_cost !== null ? 'Rp '.number_format((float) $asset->purchase_cost, 0, ',', '.') : '—' }}</dd></div>
    </dl>
</section>
<div class="detail-side">
    <section class="panel detail-panel"><div class="panel-head"><div><h2>Warranty</h2><p>Masa garansi perangkat</p></div></div>
        <dl class="details-list"><div><dt>Mulai</dt><dd>{{ $asset->warranty_start?->format('d M Y') ?? '—' }}</dd></div><div><dt>Berakhir</dt><dd>{{ $asset->warranty_end?->format('d M Y') ?? '—' }}</dd></div></dl>
        @if($asset->warranty_end)
            @php $days = (int) \Illuminate\Support\Carbon::today()->diffInDays($asset->warranty_end->copy()->startOfDay(), false); @endphp
            <div class="detail-callout {{ $days < 0 ? 'callout-red' : ($days <= 30 ? 'callout-yellow' : 'callout-green') }}">{{ $days < 0 ? 'Expired '.abs($days).' hari lalu' : ($days === 0 ? 'Berakhir hari ini' : 'Tersisa '.$days.' hari') }}</div>
        @endif
    </section>
    <section class="panel detail-panel"><div class="panel-head"><div><h2>Subscription</h2><p>Masa lisensi / langganan</p></div></div>
        <dl class="details-list"><div><dt>Mulai</dt><dd>{{ $asset->subscription_start?->format('d M Y') ?? '—' }}</dd></div><div><dt>Berakhir</dt><dd>{{ $asset->subscription_end?->format('d M Y') ?? '—' }}</dd></div><div><dt>Nilai Subscription</dt><dd>{{ $asset->subscription_cost !== null ? 'Rp '.number_format((float) $asset->subscription_cost, 0, ',', '.') : '—' }}</dd></div></dl>
        @if($asset->subscription_end)
            @php $days = (int) \Illuminate\Support\Carbon::today()->diffInDays($asset->subscription_end->copy()->startOfDay(), false); @endphp
            <div class="detail-callout {{ $days < 0 ? 'callout-red' : ($days <= 30 ? 'callout-yellow' : 'callout-green') }}">{{ $days < 0 ? 'Expired '.abs($days).' hari lalu' : ($days === 0 ? 'Berakhir hari ini' : 'Tersisa '.$days.' hari') }}</div>
        @endif
    </section>
</div>
</div>
<section class="panel note-panel"><div class="panel-head"><div><h2>Catatan</h2></div></div><p class="note-copy">{{ $asset->notes ?: 'Belum ada catatan untuk aset ini.' }}</p></section>
@if(auth()->user()->canManageAssets())
<div class="danger-zone"><div><strong>Hapus aset</strong><p>Tindakan ini akan menghapus data aset secara permanen.</p></div><form method="POST" action="{{ route('assets.destroy', $asset) }}" onsubmit="return confirm('Hapus aset {{ $asset->asset_code }}? Tindakan ini tidak dapat dibatalkan.')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus Aset</button></form></div>
@endif
@endsection
