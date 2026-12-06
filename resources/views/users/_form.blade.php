<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
@csrf @if($user->exists) @method('PUT') @endif
<section class="panel form-panel"><div class="panel-head"><div><h2>Profil & Hak Akses</h2><p>Pengguna hanya dapat mengakses fitur sesuai perannya.</p></div></div>
<div class="form-grid">
<div class="field"><label for="name">Nama Lengkap *</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
<div class="field"><label for="email">Alamat Email *</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
<div class="field"><label for="role">Role *</label><select id="role" name="role" required>@foreach(\App\Models\User::ROLES as $role)<option value="{{ $role }}" @selected(old('role', $user->role ?? 'viewer') === $role)>{{ ucfirst($role) }}</option>@endforeach</select></div>
<div class="field"><label for="password">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '*' }}</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}></div>
<div class="field"><label for="password_confirmation">Konfirmasi Password</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}></div>
</div></section>
<div class="form-actions"><a class="btn btn-secondary" href="{{ route('users.index') }}">Batal</a><button type="submit" class="btn btn-primary">{{ $user->exists ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</button></div>
</form>
