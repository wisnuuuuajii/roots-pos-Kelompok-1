<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = now()->toDateString();
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        // Ringkasan Hari Ini
        $omzetHariIni = Transaksi::whereDate('created_at', $hariIni)->sum('total_bayar');
        $transaksiHariIni = Transaksi::whereDate('created_at', $hariIni)->count();
        $pengeluaranHariIni = Pengeluaran::whereDate('tanggal', $hariIni)->sum('nominal');

        // Ringkasan Bulan Ini
        $omzetBulanIni = Transaksi::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('total_bayar');

        $pengeluaranBulanIni = Pengeluaran::whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('nominal');

        $labaBersihBulanIni = $omzetBulanIni - $pengeluaranBulanIni;

        // 5 Menu Terlaris Bulan Ini
        $menuTerlaris = DetailTransaksi::select('id_menu', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(subtotal) as total_pendapatan'))
            ->with('menu')
            ->whereHas('transaksi', function ($q) use ($bulanIni, $tahunIni) {
                $q->whereMonth('created_at', $bulanIni)->whereYear('created_at', $tahunIni);
            })
            ->groupBy('id_menu')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // 5 Transaksi Terbaru
        $transaksiTerbaru = Transaksi::with('pengguna')
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('owner.dashboard', compact(
            'omzetHariIni',
            'transaksiHariIni',
            'pengeluaranHariIni',
            'omzetBulanIni',
            'pengeluaranBulanIni',
            'labaBersihBulanIni',
            'menuTerlaris',
            'transaksiTerbaru'
        ));
    }
}