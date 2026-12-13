@extends('layouts.app')
@section('title', 'Data Aset IT')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">ASSET INVENTORY</div><h1>Daftar Aset IT</h1><p>Kelola seluruh data perangkat, software, dan subscription.</p></div>
    @if(auth()->user()->canManageAssets()) <a class="btn btn-primary" href="{{ route('assets.create') }}">＋ Tambah Aset</a> @endif
</div>
@if(!empty($filters['expiry']))
<div class="active-filter-banner" role="status">
    <div>
        <strong>Daftar aset: {{ ($filters['expiry'] ?? '') === 'expired' ? 'Sudah expired' : 'Akan berakhir dalam '.$days.' hari' }}</strong>
        <span>
            {{ match($filters['expiry_type'] ?? '') { 'warranty' => 'Khusus warranty', 'subscription' => 'Khusus subscription', default => 'Warranty & subscription' } }}
            @if(!empty($filters['asset_id'])) · Menampilkan aset yang dipilih dari Dashboard @endif
        </span>
    </div>
    @if(!empty($filters['asset_id']))
        <a class="btn btn-secondary" href="{{ route('assets.index', array_filter(['expiry' => $filters['expiry'], 'expiry_type' => $filters['expiry_type'] ?? null, 'days' => $days])) }}">Lihat semua aset dalam kategori ↗</a>
    @else
        <a class="btn btn-secondary" href="{{ route('assets.index') }}">Hapus filter</a>
    @endif
</div>
@endif
<section class="panel filter-panel">
    <form action="{{ route('assets.index') }}" method="GET" class="filter-grid">
        @if(!empty($filters['asset_id']))<input type="hidden" name="asset_id" value="{{ $filters['asset_id'] }}">@endif
        <div class="field"><label for="q">Cari aset</label><input id="q" name="q" type="search" placeholder="Nama, kode, serial, pengguna..." value="{{ $filters['q'] ?? '' }}"></div>
        <div class="field"><label for="type">Tipe</label><select id="type" name="type"><option value="">Semua tipe</option>@foreach(\App\Models\Asset::TYPES as $key => $label)<option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>@endforeach</select></div>
        <div class="field"><label for="status">Status</label><select id="status" name="status"><option value="">Semua status</option>@foreach(\App\Models\Asset::STATUSES as $key => $label)<option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>@endforeach</select></div>
        <div class="field"><label for="expiry">Masa berlaku</label><select id="expiry" name="expiry"><option value="">Semua</option><option value="soon" @selected(($filters['expiry'] ?? '') === 'soon')>Akan berakhir</option><option value="expired" @selected(($filters['expiry'] ?? '') === 'expired')>Sudah expired</option></select></div>
        <div class="field"><label for="expiry_type">Jenis masa berlaku</label><select id="expiry_type" name="expiry_type"><option value="">Warranty & subscription</option><option value="warranty" @selected(($filters['expiry_type'] ?? '') === 'warranty')>Warranty</option><option value="subscription" @selected(($filters['expiry_type'] ?? '') === 'subscription')>Subscription</option></select></div>
        <div class="field"><label for="days">Periode akan berakhir</label><select id="days" name="days"><option value="30" @selected($days === 30)>30 hari</option><option value="60" @selected($days === 60)>60 hari</option><option value="90" @selected($days === 90)>90 hari</option></select></div>
        <div class="filter-actions"><button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-secondary" href="{{ route('assets.index') }}">Reset</a></div>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><div><h2>Data Inventaris</h2><p>{{ $assets->total() }} aset ditemukan</p></div></div>
    <div class="table-scroll"><table class="data-table">
        <thead><tr><th>KODE / ASET</th><th>TIPE</th><th>LOKASI / PIC</th><th>STATUS</th><th>WARRANTY</th><th>SUBSCRIPTION</th><th>AKSI</th></tr></thead>
        <tbody>
        @forelse($assets as $asset)
        <tr>
            <td><strong>{{ $asset->name }}</strong><small>{{ $asset->asset_code }} · {{ $asset->brand ?: 'Tanpa merek' }}</small></td>
            <td><span class="type-pill {{ $asset->type === 'hardware' ? 'type-blue' : 'type-violet' }}">{{ $asset->type_label }}</span></td>
            <td>{{ $asset->location ?: '—' }}<small>{{ $asset->assigned_to ?: 'Belum ditugaskan' }}</small></td>
            <td><span class="status-pill status-{{ $asset->status }}">{{ $asset->status_label }}</span></td>
            <td>@if($asset->warranty_end){{ $asset->warranty_end->format('d M Y') }}@else—@endif</td>
            <td>@if($asset->subscription_end){{ $asset->subscription_end->format('d M Y') }}@else—@endif</td>
            <td class="action-cell">
    <a class="table-link" href="{{ route('assets.show', $asset) }}">
        Detail
    </a>

    @if(auth()->user()->isAdmin())
        <a class="table-link"
           href="{{ route('audit-logs.index', [
               'subject_type' => 'asset',
               'subject_id' => $asset->id
           ]) }}">
            History
        </a>
    @endif


@if(auth()->user()->canManageAssets())

    <a class="table-link"
       href="{{ route('assets.edit', $asset) }}">
        Edit
    </a>

    <form action="{{ route('assets.destroy', $asset) }}"
          method="POST"
          style="display: inline;"
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="table-link"
                style="color: #dc2626;
                       background: transparent;
                       border: none;
                       padding: 0;
                       cursor: pointer;">
            Delete
        </button>

    </form>

@endif


</td>
        </tr>
        @empty <tr><td colspan="7"><div class="empty-state">Belum ada aset yang sesuai. Ubah filter atau tambahkan aset baru.</div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('pagination.custom', ['paginator' => $assets])
</section>
@endsection
