<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return redirect()->route('owner.menu.index', ['tab' => 'kategori']);
    }

    public function store(Request $request)
    {
        $nama = preg_replace('/\s+/', ' ', trim((string) $request->input('nama_kategori', '')));
        $request->merge(['nama_kategori' => $nama]);

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50'],
        ]);

        // Cek ulang duplikasi case-insensitive sebelum masuk database
        $exists = Kategori::whereRaw('LOWER(nama_kategori) = ?', [mb_strtolower($validated['nama_kategori'])])->exists();
        if ($exists) {
            return back()->withErrors([
                'nama_kategori' => "Kategori \"{$validated['nama_kategori']}\" sudah terdaftar di database.",
            ])->withInput();
        }

        Kategori::create($validated);

        return redirect()->route('owner.menu.index', ['tab' => 'kategori'])
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, int|string $id)
    {
        $kategori = Kategori::findOrFail($id);

        $nama = preg_replace('/\s+/', ' ', trim((string) $request->input('nama_kategori', '')));
        $request->merge(['nama_kategori' => $nama]);

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50'],
        ]);

        // Cek ulang duplikasi case-insensitive sebelum update database
        $exists = Kategori::whereRaw('LOWER(nama_kategori) = ?', [mb_strtolower($validated['nama_kategori'])])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'nama_kategori' => "Kategori \"{$validated['nama_kategori']}\" sudah terdaftar di database.",
            ])->withInput();
        }

        $kategori->update($validated);

        return redirect()->route('owner.menu.index', ['tab' => 'kategori'])
            ->with('success', 'Kategori berhasil diperbarui.');
    }
}
