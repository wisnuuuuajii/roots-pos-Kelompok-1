<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PengeluaranController extends Controller
{
    private const ALLOWED_KATEGORI = [
        'Bahan Baku',
        'Operasional',
        'Utilitas & Listrik',
        'Gaji & Staf',
        'Lainnya',
    ];

    public function index(Request $request)
    {
        $pengeluarans = Pengeluaran::with('pengguna')
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when($request->tanggal, fn($q) => $q->whereDate('tanggal', $request->tanggal))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pengeluaran')
            ->paginate(10)
            ->withQueryString();

        $totalBulanIni = Pengeluaran::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('nominal');

        return view('owner.pengeluaran.index', compact('pengeluarans', 'totalBulanIni'));
    }

    public function store(Request $request)
    {
        $nama = preg_replace('/\s+/', ' ', trim((string) $request->input('nama_pengeluaran', '')));
        $nominalClean = preg_replace('/\D/', '', (string) $request->input('nominal', ''));

        $request->merge([
            'nama_pengeluaran' => $nama,
            'nominal' => $nominalClean === '' ? null : (int) $nominalClean,
        ]);

        $validated = $request->validate([
            'nama_pengeluaran' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(self::ALLOWED_KATEGORI)],
            'nominal' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
        ], [
            'nominal.min' => 'Nominal pengeluaran minimal Rp 1.',
        ]);

        Pengeluaran::create([
            'id_pengguna' => Auth::id(),
            'nama_pengeluaran' => $validated['nama_pengeluaran'],
            'kategori' => $validated['kategori'],
            'nominal' => $validated['nominal'],
            'tanggal' => $validated['tanggal'],
        ]);

        return redirect()->route('owner.pengeluaran.index')->with('success', 'Data pengeluaran berhasil dicatat.');
    }

    public function update(Request $request, int|string $id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        $nama = preg_replace('/\s+/', ' ', trim((string) $request->input('nama_pengeluaran', '')));
        $nominalClean = preg_replace('/\D/', '', (string) $request->input('nominal', ''));

        $request->merge([
            'nama_pengeluaran' => $nama,
            'nominal' => $nominalClean === '' ? null : (int) $nominalClean,
        ]);

        $validated = $request->validate([
            'nama_pengeluaran' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(self::ALLOWED_KATEGORI)],
            'nominal' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
        ], [
            'nominal.min' => 'Nominal pengeluaran minimal Rp 1.',
        ]);

        $pengeluaran->update($validated);

        return redirect()->route('owner.pengeluaran.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }
}
