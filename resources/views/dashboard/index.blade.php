@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">DASHBOARD OVERVIEW</div><h1>Ringkasan Aset IT</h1><p>Pantau inventaris, garansi perangkat, dan masa aktif subscription.</p></div>
    @if(auth()->user()->canManageAssets()) <a class="btn btn-primary" href="{{ route('assets.create') }}">＋ Tambah Aset</a> @endif
</div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-top"><span>Total Aset</span><span class="stat-icon blue">▣</span></div><div class="stat-value">{{ number_format($totalAssets, 0, ',', '.') }}</div><div class="stat-foot">Semua aset terdaftar</div></div>
    <div class="stat-card"><div class="stat-top"><span>Aset Aktif</span><span class="stat-icon green">✓</span></div><div class="stat-value">{{ number_format($activeAssets, 0, ',', '.') }}</div><div class="stat-foot">Selain aset pensiun</div></div>
    <div class="stat-card warning-card"><div class="stat-top"><span>Akan Berakhir</span><span class="stat-icon amber">◷</span></div><div class="stat-value">{{ number_format($expiringCount, 0, ',', '.') }}</div><div class="stat-foot">Peristiwa masa berlaku ≤ {{ $days }} hari</div></div>
    <div class="stat-card danger-card"><div class="stat-top"><span>Sudah Expired</span><span class="stat-icon red">!</span></div><div class="stat-value">{{ number_format($expiredCount, 0, ',', '.') }}</div><div class="stat-foot">Perlu diperiksa / diperpanjang</div></div>
</div>
<div class="dash-main-grid">
    <section class="panel main-alerts">
        <div class="panel-head alert-head">
            <div><h2>⏳ Mendekati Masa Berakhir</h2><p>Warranty dan subscription yang perlu ditindaklanjuti</p></div>
            <form method="GET" action="{{ route('dashboard') }}" class="period-filter">
                <label for="days">Periode</label>
                <select id="days" name="days" onchange="this.form.submit()">
                    <option value="30" @selected($days===30)>30 hari</option>
                    <option value="60" @selected($days===60)>60 hari</option>
                    <option value="90" @selected($days===90)>90 hari</option>
                </select>
            </form>
        </div>
        <div class="table-scroll"><table class="data-table">
            <thead><tr><th>ASET</th><th>JENIS PENGINGAT</th><th>BERAKHIR</th><th>SISA WAKTU</th><th></th></tr></thead>
            <tbody>
            @forelse($upcoming as $item)
                <tr>
                    <td><strong>{{ $item['asset']->name }}</strong><small>{{ $item['asset']->asset_code }}</small></td>
                    <td><span class="type-pill {{ $item['type'] === 'Warranty' ? 'type-blue' : 'type-violet' }}">{{ $item['type'] }}</span></td>
                    <td>{{ $item['date']->format('d M Y') }}</td>
                    <td><span class="expiry-pill {{ $item['days'] <= 7 ? 'expiry-red' : ($item['days'] <= 30 ? 'expiry-amber' : 'expiry-blue') }}">{{ $item['days'] === 0 ? 'Hari ini' : $item['days'].' hari lagi' }}</span></td>
                    <td><a class="table-link" href="{{ route('assets.show', $item['asset']) }}">Detail →</a></td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty-state">✓ Tidak ada masa berlaku yang akan berakhir dalam {{ $days }} hari.</div></td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="panel-foot"><span>Menampilkan hingga 12 pengingat terdekat</span><a href="{{ route('assets.index', ['expiry' => 'soon']) }}">Lihat daftar aset →</a></div>
    </section>
    <div class="dash-side">
        <section class="panel">
            <div class="panel-head"><div><h2>Distribusi Aset</h2><p>Berdasarkan kategori tipe aset</p></div></div>
            <div class="distribution-list">
            @foreach(\App\Models\Asset::TYPES as $key => $label)
                @php $count = (int) ($typeCounts[$key] ?? 0); $percent = $totalAssets > 0 ? round($count / $totalAssets * 100) : 0; @endphp
                <div class="bar-item"><div class="bar-label"><span>{{ $label }}</span><strong>{{ $count }}</strong></div><div class="bar-track"><div class="bar-fill fill-{{ $key }}" style="width:{{ $percent }}%"></div></div></div>
            @endforeach
            </div>
        </section>
        <section class="panel">
            <div class="panel-head"><div><h2>Status Aset</h2><p>Ringkasan kondisi inventaris</p></div></div>
            <div class="status-summary">
                @foreach(\App\Models\Asset::STATUSES as $key => $label)
                <div><span><i class="small-dot dot-{{ $key }}"></i>{{ $label }}</span><strong>{{ $statusCounts[$key] ?? 0 }}</strong></div>
                @endforeach
            </div>
        </section>
    </div>
</div>
<section class="panel expired-panel">
    <div class="panel-head"><div><h2>! Masa Berlaku Terlewat</h2><p>Pengingat yang sudah expired (paling baru terlebih dahulu)</p></div><span class="hint-red">Perlu ditinjau</span></div>
    <div class="table-scroll"><table class="data-table">
        <thead><tr><th>ASET</th><th>JENIS</th><th>TANGGAL EXPIRED</th><th>KETERLAMBATAN</th><th></th></tr></thead>
        <tbody>
        @forelse($expired as $item)
        <tr>
            <td><strong>{{ $item['asset']->name }}</strong><small>{{ $item['asset']->asset_code }}</small></td>
            <td><span class="type-pill {{ $item['type'] === 'Warranty' ? 'type-blue' : 'type-violet' }}">{{ $item['type'] }}</span></td>
            <td>{{ $item['date']->format('d M Y') }}</td>
            <td><span class="expiry-pill expiry-red">Lewat {{ abs($item['days']) }} hari</span></td>
            <td><a class="table-link" href="{{ route('assets.show', $item['asset']) }}">Detail →</a></td>
        </tr>
        @empty <tr><td colspan="5"><div class="empty-state">Tidak ada masa berlaku yang terlewat.</div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="panel-foot"><span>Aset berstatus pensiun tidak dihitung pada pengingat.</span><a href="{{ route('assets.index', ['expiry' => 'expired']) }}">Semua yang expired →</a></div>
</section>
@endsection
