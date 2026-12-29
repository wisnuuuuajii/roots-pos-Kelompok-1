<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::withCount('menu')
            ->orderBy('nama_kategori', 'asc')
            ->get();

        $menus = Menu::with('kategori')
            ->when($request->kategori, fn($q) => $q->where('id_kategori', $request->kategori))
            ->when($request->search, fn($q) => $q->where('nama_menu', 'like', "%{$request->search}%"))
            ->orderBy('id_menu', 'desc')
            ->paginate(10)
            ->withQueryString();

        $activeTab = $request->input('tab', 'menu');

        return view('owner.menu.index', compact('menus', 'kategoris', 'activeTab'));
    }

    public function store(Request $request)
    {
        $nama = preg_replace('/\s+/', ' ', trim((string) $request->input('nama_menu', '')));
        $hargaClean = preg_replace('/\D/', '', (string) $request->input('harga', ''));
        $request->merge([
            'nama_menu' => $nama,
            'harga' => $hargaClean === '' ? null : (int) $hargaClean,
        ]);

        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_menu' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:1'],
        ], [
            'harga.min' => 'Harga menu harus lebih dari Rp 0.',
        ]);

        // Cek ulang duplikasi nama menu sebelum masuk database
        $exists = Menu::whereRaw('LOWER(nama_menu) = ?', [mb_strtolower($validated['nama_menu'])])->exists();
        if ($exists) {
            return back()->withErrors([
                'nama_menu' => "Menu \"{$validated['nama_menu']}\" sudah terdaftar di database.",
            ])->withInput();
        }

        Menu::create([
            'id_kategori' => $validated['id_kategori'],
            'nama_menu' => $validated['nama_menu'],
            'harga' => $validated['harga'],
            'status_aktif' => true,
        ]);

        return redirect()->route('owner.menu.index')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function update(Request $request, int|string $id)
    {
        $menu = Menu::findOrFail($id);

        $nama = preg_replace('/\s+/', ' ', trim((string) $request->input('nama_menu', '')));
        $hargaClean = preg_replace('/\D/', '', (string) $request->input('harga', ''));
        $request->merge([
            'nama_menu' => $nama,
            'harga' => $hargaClean === '' ? null : (int) $hargaClean,
        ]);

        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_menu' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:1'],
        ], [
            'harga.min' => 'Harga menu harus lebih dari Rp 0.',
        ]);

        // Cek ulang duplikasi nama menu sebelum update database
        $exists = Menu::whereRaw('LOWER(nama_menu) = ?', [mb_strtolower($validated['nama_menu'])])
            ->where('id_menu', '!=', $menu->id_menu)
            ->exists();
        if ($exists) {
            return back()->withErrors([
                'nama_menu' => "Menu \"{$validated['nama_menu']}\" sudah terdaftar di database.",
            ])->withInput();
        }

        $menu->update($validated);

        return redirect()->route('owner.menu.index')->with('success', 'Data menu berhasil diperbarui.');
    }

    public function toggleStatus(int|string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->status_aktif = !$menu->status_aktif;
        $menu->save();

        $status = $menu->status_aktif ? 'Tersedia' : 'Habis / Nonaktif';
        return redirect()->route('owner.menu.index')->with('success', "Status menu \"{$menu->nama_menu}\" diubah menjadi {$status}.");
    }
}
