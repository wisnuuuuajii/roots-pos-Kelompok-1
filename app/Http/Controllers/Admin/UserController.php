<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = Pengguna::orderBy('id_pengguna', 'asc')->paginate(10);
        $isSuperAdmin = Auth::user()->role === 'super_admin';

        return view('admin.users.index', compact('users', 'isSuperAdmin'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nama' => preg_replace('/\s+/', ' ', trim((string) $request->input('nama', ''))),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $isSuperAdmin = Auth::user()->role === 'super_admin';
        $allowedRoles = $isSuperAdmin ? ['admin', 'owner', 'kasir'] : ['owner', 'kasir'];

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in($allowedRoles)],
        ], [
            'role.in' => 'Role yang dipilih tidak diizinkan untuk akun Anda.',
        ]);

        Pengguna::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_aktif' => true,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, int|string $id)
    {
        $user = Pengguna::findOrFail($id);
        $isSuperAdmin = Auth::user()->role === 'super_admin';

        $request->merge([
            'nama' => preg_replace('/\s+/', ' ', trim((string) $request->input('nama', ''))),
        ]);

        if ($isSuperAdmin) {
            $request->merge([
                'email' => mb_strtolower(trim((string) $request->input('email', ''))),
            ]);

            $allowedRoles = $user->role === 'super_admin'
                ? ['super_admin']
                : ['admin', 'owner', 'kasir'];

            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email')->ignore($user->id_pengguna, 'id_pengguna')],
                'role' => ['required', Rule::in($allowedRoles)],
                'password' => ['nullable', 'string', 'min:6'],
            ]);

            $user->nama = $validated['nama'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];
            if ($user->role === 'super_admin') {
                $user->status_aktif = true;
            }
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            $user->save();

            return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
        }

        // Role Admin biasa: tidak dapat mengubah akun Super Admin
        if ($user->role === 'super_admin') {
            return back()->withErrors(['error' => 'Admin tidak memiliki izin mengubah akun Super Admin.']);
        }

        // Role Admin biasa: hanya boleh mengubah nama & mengganti password (wajib cocokkan password lama)
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'password_lama' => ['nullable', 'string', 'required_with:password'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'password_lama.required_with' => 'Password lama wajib diisi untuk mengganti password baru.',
        ]);

        if (!empty($validated['password'])) {
            if (!Hash::check((string) $validated['password_lama'], $user->password)) {
                return back()->withErrors(['password_lama' => 'Password lama tidak sesuai dengan data di database.']);
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->nama = $validated['nama'];
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Nama / password pengguna berhasil diperbarui.');
    }

    public function toggleStatus(int|string $id)
    {
        if (Auth::user()->role !== 'super_admin') {
            return back()->withErrors(['error' => 'Hanya Super Admin yang dapat mengaktifkan atau menonaktifkan akun.']);
        }

        $user = Pengguna::findOrFail($id);

        if ($user->role === 'super_admin') {
            return back()->withErrors(['error' => 'Akun Super Admin tidak dapat dinonaktifkan.']);
        }

        if ($user->id_pengguna === Auth::id()) {
            return back()->withErrors(['error' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->status_aktif = !$user->status_aktif;
        $user->save();

        $statusText = $user->status_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.users.index')->with('success', "Akun {$user->nama} berhasil {$statusText}.");
    }

    public function destroy(int|string $id)
    {
        $user = Pengguna::findOrFail($id);
        $isSuperAdmin = Auth::user()->role === 'super_admin';

        if ($user->id_pengguna === Auth::id()) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($user->role === 'super_admin') {
            return back()->withErrors(['error' => 'Akun Super Admin tidak dapat dihapus.']);
        }

        if (!$isSuperAdmin && $user->role === 'admin') {
            return back()->withErrors(['error' => 'Hanya Super Admin yang dapat menghapus akun Admin.']);
        }

        if ($user->transaksi()->exists() || $user->pengeluaran()->exists()) {
            return back()->withErrors([
                'error' => "Akun {$user->nama} tidak dapat dihapus permanen karena sudah memiliki riwayat transaksi atau pengeluaran.",
            ]);
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Akun {$nama} berhasil dihapus.");
    }
}
