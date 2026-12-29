@extends('layouts.app')

@section('title', 'Laporan & Riwayat Transaksi')
@section('header', 'Laporan Keuangan & Riwayat Transaksi')

@section('content')
<!-- Filter Rentang Tanggal & Tombol Export PDF -->
<div class="bg-white p-5 rounded-2xl border border-[#D8D5CB] mb-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <form method="GET" action="{{ route('owner.laporan.index') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label for="laporan_dari" class="block text-xs font-medium text-[#484D48] mb-1">Dari Tanggal</label>
            <input id="laporan_dari" type="date" name="dari" value="{{ $dari }}"
                class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
        </div>
        <div>
            <label for="laporan_sampai" class="block text-xs font-medium text-[#484D48] mb-1">Sampai Tanggal</label>
            <input id="laporan_sampai" type="date" name="sampai" value="{{ $sampai }}"
                class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
        </div>
        <button type="submit" class="min-h-[44px] bg-[#1E221F] hover:bg-[#313733] text-white text-sm font-semibold px-5 py-2 rounded-lg transition-colors">
            Tampilkan
        </button>
    </form>

    <a href="{{ route('owner.laporan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}"
       class="min-h-[44px] inline-flex items-center justify-center gap-2 bg-[#2D5A3F] hover:bg-[#21442F] text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
        </svg>
        <span>Unduh Laporan PDF</span>
    </a>
</div>

<!-- Ringkasan Periode -->
<section aria-label="Ringkasan Periode" class="bg-[#1E221F] text-white rounded-2xl grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/15 mb-6">
    <div class="p-5 sm:p-6">
        <p class="text-xs font-semibold text-[#CFD4CE]">Total Pemasukan</p>
        <p class="font-mono-num text-2xl font-bold text-[#86EFAC] mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
    </div>
    <div class="p-5 sm:p-6">
        <p class="text-xs font-semibold text-[#CFD4CE]">Total Pengeluaran</p>
        <p class="font-mono-num text-2xl font-bold text-[#FCA5A5] mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
    </div>
    <div class="p-5 sm:p-6">
        <p class="text-xs font-semibold text-[#CFD4CE]">Laba Bersih Periode Ini</p>
        <p class="font-mono-num text-2xl font-bold text-white mt-1">Rp {{ number_format($labaBersih, 0, ',', '.') }}</p>
    </div>
</section>

<!-- Tabel Riwayat Transaksi -->
<div class="bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-[#D8D5CB] flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-display font-bold text-base text-[#1A1D1B]">Riwayat Transaksi ({{ $transaksis->total() }} Transaksi)</h2>
        <span class="text-xs text-[#484D48] tabular-nums">Halaman {{ $transaksis->currentPage() }} dari {{ $transaksis->lastPage() }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#EAE8E1] text-[#484D48] border-b border-[#D8D5CB]">
                <tr>
                    <th class="px-5 py-3 font-semibold">No. Nota</th>
                    <th class="px-5 py-3 font-semibold">Waktu</th>
                    <th class="px-5 py-3 font-semibold">Kasir</th>
                    <th class="px-5 py-3 font-semibold">Item Pesanan</th>
                    <th class="px-5 py-3 font-semibold">Metode</th>
                    <th class="px-5 py-3 font-semibold text-right">Total Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#D8D5CB]">
                @forelse($transaksis as $trx)
                    <tr class="hover:bg-[#F2F1ED]/50">
                        <td class="px-5 py-3.5 font-mono-num font-bold text-[#1A1D1B] whitespace-nowrap">{{ $trx->nomor_nota }}</td>
                        <td class="px-5 py-3.5 text-[#484D48] whitespace-nowrap tabular-nums">{{ $trx->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }}</td>
                        <td class="px-5 py-3.5 text-[#1A1D1B]">{{ $trx->pengguna->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-xs text-[#484D48]">
                            @foreach($trx->detailTransaksi as $detail)
                                <div>{{ $detail->menu->nama_menu ?? 'Menu' }} ({{ $detail->jumlah }}x)</div>
                            @endforeach
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold uppercase {{ $trx->metode_pembayaran === 'qris' ? 'bg-[#FEFCE8] text-[#A16207] border border-[#FDE68A]' : 'bg-[#ECFDF5] text-[#166534] border border-[#A7F3D0]' }}">
                                {{ $trx->metode_pembayaran }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-mono-num font-bold text-[#1A1D1B] text-right whitespace-nowrap">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center">
                            <p class="text-sm font-semibold text-[#1A1D1B]">Tidak ada transaksi pada rentang tanggal ini.</p>
                            <p class="text-xs text-[#484D48] mt-1">Pilih rentang tanggal lain lalu tekan Tampilkan untuk melihat riwayat transaksi.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-[#D8D5CB]">
        {{ $transaksis->links() }}
    </div>
</div>
@endsection
