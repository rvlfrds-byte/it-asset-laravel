@extends('layouts.app')
@section('title', 'Manajemen User')
@section('content')
<div class="page-heading"><div><div class="eyebrow">ACCESS CONTROL / RBAC</div><h1>Manajemen Pengguna</h1><p>Kelola akun dan hak akses aplikasi.</p></div><a href="{{ route('users.create') }}" class="btn btn-primary">＋ Tambah User</a></div>
<section class="panel"><div class="panel-head"><div><h2>Daftar Pengguna</h2><p>Role: Admin, Staff IT, Viewer</p></div></div>
<div class="table-scroll"><table class="data-table"><thead><tr><th>PENGGUNA</th><th>EMAIL</th><th>ROLE</th><th>DIBUAT</th><th>AKSI</th></tr></thead><tbody>
@forelse($users as $user)
<tr><td><strong>{{ $user->name }}</strong>@if($user->id === auth()->id())<small>Akun Anda</small>@endif</td><td>{{ $user->email }}</td><td><span class="type-pill {{ $user->role === 'admin' ? 'type-blue' : 'type-violet' }}">{{ ucfirst($user->role) }}</span></td><td>{{ $user->created_at?->format('d M Y') }}</td><td class="action-cell"><a class="table-link" href="{{ route('users.edit', $user) }}">Edit</a><a class="table-link" href="{{ route('audit-logs.index', ['subject_type' => 'user', 'subject_id' => $user->id]) }}">History</a>@if($user->id !== auth()->id())<form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Yakin hapus user ini?')">@csrf @method('DELETE')<button class="table-link danger-link" type="submit">Hapus</button></form>@endif</td></tr>
@empty <tr><td colspan="5"><div class="empty-state">Belum ada pengguna.</div></td></tr>
@endforelse
</tbody></table></div>
@include('pagination.custom', ['paginator' => $users])
</section>
<section class="panel role-panel"><div class="panel-head"><div><h2>Matriks Hak Akses (RBAC)</h2></div></div><div class="table-scroll"><table class="data-table"><thead><tr><th>AKSI</th><th>ADMIN</th><th>STAFF IT</th><th>VIEWER</th></tr></thead><tbody>
<tr><td>Melihat dashboard & daftar aset</td><td>✓</td><td>✓</td><td>✓</td></tr>
<tr><td>Menambah, mengubah, menghapus aset</td><td>✓</td><td>✓</td><td>—</td></tr>
<tr><td>Mengelola akun dan role</td><td>✓</td><td>—</td><td>—</td></tr>
<tr><td>Melihat Log History / Audit Trail</td><td>✓</td><td>—</td><td>—</td></tr>
</tbody></table></div></section>
@endsection
