<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AuditTrail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::orderBy('name')->paginate(10)]);
    }

    public function create(): View
    {
        return view('users.create', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $data): void {
            $user = User::create($data);
            AuditTrail::record($request, 'created', 'user', $user->id, $user->email, [], AuditTrail::userSnapshot($user));
        });

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            throw ValidationException::withMessages(['role' => 'Anda tidak dapat menurunkan role akun sendiri.']);
        }

        if ($user->role === 'admin' && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            throw ValidationException::withMessages(['role' => 'Minimal harus ada satu Admin.']);
        }

        $passwordChanged = ! empty($data['password']);
        if (! $passwordChanged) {
            unset($data['password']);
        }

        DB::transaction(function () use ($request, $user, $data, $passwordChanged): void {
            $before = AuditTrail::userSnapshot($user);
            $user->update($data);
            $after = AuditTrail::userSnapshot($user);

            // Hanya simpan status penggantian password, BUKAN password/hash-nya.
            if ($passwordChanged) {
                $before['password_changed'] = null;
                $after['password_changed'] = 'Diubah (nilai dirahasiakan)';
            }

            AuditTrail::record($request, 'updated', 'user', $user->id, $user->email, $before, $after);
        });

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Admin terakhir tidak dapat dihapus.');
        }
        DB::transaction(function () use ($request, $user): void {
            AuditTrail::record($request, 'deleted', 'user', $user->id, $user->email, AuditTrail::userSnapshot($user));
            $user->delete();
        });

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
