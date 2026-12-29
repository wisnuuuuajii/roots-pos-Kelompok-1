<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $transaksis = Transaksi::with(['pengguna', 'detailTransaksi.menu'])
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalPemasukan = Transaksi::whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->sum('total_bayar');

        $totalPengeluaran = Pengeluaran::whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->sum('nominal');

        $labaBersih = $totalPemasukan - $totalPengeluaran;

        return view('owner.laporan.index', compact(
            'transaksis',
            'dari',
            'sampai',
            'totalPemasukan',
            'totalPengeluaran',
            'labaBersih'
        ));
    }

    public function exportPdf(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $transaksis = Transaksi::with(['pengguna', 'detailTransaksi.menu'])
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->latest('created_at')
            ->get();

        $pengeluarans = Pengeluaran::with('pengguna')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalPemasukan = $transaksis->sum('total_bayar');
        $totalPengeluaran = $pengeluarans->sum('nominal');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $pdf = Pdf::loadView('owner.laporan.pdf', compact(
            'transaksis',
            'pengeluarans',
            'dari',
            'sampai',
            'totalPemasukan',
            'totalPengeluaran',
            'labaBersih'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan-Keuangan-Roots-{$dari}-sd-{$sampai}.pdf");
    }
}