<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();
        $menus = Menu::with('kategori')
            ->where('status_aktif', true)
            ->orderBy('nama_menu', 'asc')
            ->get();

        return view('kasir.pos', compact('kategoris', 'menus'));
    }

    public function store(Request $request)
    {
        $uangClean = preg_replace('/\D/', '', (string) $request->input('uang_diterima', ''));
        $request->merge([
            'uang_diterima' => $uangClean === '' ? null : (int) $uangClean,
        ]);

        $validated = $request->validate([
            'metode_pembayaran' => ['required', Rule::in(['tunai', 'qris'])],
            'uang_diterima' => ['nullable', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'exists:menu,id_menu'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        // Gabungkan item duplikat jika ada dan hitung ulang total dari harga asli di database
        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $idMenu = (int) $item['id_menu'];
            $groupedItems[$idMenu] = ($groupedItems[$idMenu] ?? 0) + (int) $item['jumlah'];
        }

        $totalBayar = 0;
        $detailItems = [];

        foreach ($groupedItems as $idMenu => $jumlah) {
            $menu = Menu::where('id_menu', $idMenu)
                ->where('status_aktif', true)
                ->firstOrFail();

            $subtotal = $menu->harga * $jumlah;
            $totalBayar += $subtotal;

            $detailItems[] = [
                'id_menu' => $menu->id_menu,
                'jumlah' => $jumlah,
                'harga_satuan' => $menu->harga,
                'subtotal' => $subtotal,
            ];
        }

        // Validasi uang tunai sebelum masuk database
        if ($validated['metode_pembayaran'] === 'tunai') {
            $uangDiterima = (int) ($validated['uang_diterima'] ?? 0);
            if ($uangDiterima < $totalBayar) {
                return back()->withErrors([
                    'uang_diterima' => 'Nominal uang tunai yang diterima kurang dari total pembayaran.',
                ])->withInput();
            }
        } else {
            $uangDiterima = null;
        }

        // Simpan Transaksi & Detail secara atomik
        $transaksi = DB::transaction(function () use ($totalBayar, $validated, $uangDiterima, $detailItems) {
            $nomorNota = 'TRX-' . now()->format('Ymd-His') . '-' . strtoupper(Str::random(3));

            $trx = Transaksi::create([
                'nomor_nota' => $nomorNota,
                'id_pengguna' => Auth::id(),
                'total_bayar' => $totalBayar,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'uang_diterima' => $uangDiterima,
            ]);

            foreach ($detailItems as $detail) {
                DetailTransaksi::create([
                    'id_transaksi' => $trx->id_transaksi,
                    'id_menu' => $detail['id_menu'],
                    'jumlah' => $detail['jumlah'],
                    'harga_satuan' => $detail['harga_satuan'],
                    'subtotal' => $detail['subtotal'],
                ]);
            }

            return $trx;
        });

        return redirect()->route('kasir.struk', $transaksi->id_transaksi)
            ->with('success', 'Transaksi berhasil diproses!');
    }

    public function struk(int|string $id)
    {
        $transaksi = Transaksi::with(['pengguna', 'detailTransaksi.menu'])->findOrFail($id);
        return view('kasir.struk', compact('transaksi'));
    }

    public function riwayat(Request $request)
    {
        $transaksis = Transaksi::with(['pengguna', 'detailTransaksi.menu'])
            ->when($request->search, fn($q) => $q->where('nomor_nota', 'like', "%{$request->search}%"))
            ->when($request->tanggal, fn($q) => $q->whereDate('created_at', $request->tanggal))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.riwayat', compact('transaksis'));
    }
}
