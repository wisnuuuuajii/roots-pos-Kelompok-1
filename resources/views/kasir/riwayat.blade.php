@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('header', 'Riwayat Transaksi Penjualan')

@section('content')
<div class="bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-[#D8D5CB] flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Daftar Nota Penjualan ({{ $transaksis->total() }})</h2>
            <p class="text-xs text-[#484D48] mt-0.5 tabular-nums">Halaman {{ $transaksis->currentPage() }} dari {{ $transaksis->lastPage() }}</p>
        </div>

        <form method="GET" action="{{ route('kasir.riwayat') }}" class="flex flex-wrap items-end gap-2.5">
            <div>
                <label for="filter_tanggal" class="block text-xs font-medium text-[#484D48] mb-1">Tanggal</label>
                <input id="filter_tanggal" type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-xs text-[#1A1D1B]">
            </div>
            <div>
                <label for="filter_search" class="block text-xs font-medium text-[#484D48] mb-1">Cari No. Nota</label>
                <input id="filter_search" type="text" name="search" value="{{ request('search') }}" placeholder="Nomor nota..."
                    class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-xs text-[#1A1D1B] placeholder-[#606660] w-44">
            </div>
            <button type="submit" class="min-h-[44px] bg-[#1E221F] hover:bg-[#313733] text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#EAE8E1] text-[#484D48] border-b border-[#D8D5CB]">
                <tr>
                    <th class="px-5 py-3 font-semibold">No. Nota</th>
                    <th class="px-5 py-3 font-semibold">Waktu</th>
                    <th class="px-5 py-3 font-semibold">Detail Item</th>
                    <th class="px-5 py-3 font-semibold">Metode</th>
                    <th class="px-5 py-3 font-semibold">Total Bayar</th>
                    <th class="px-5 py-3 font-semibold text-right">Struk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#D8D5CB]">
                @forelse($transaksis as $trx)
                    <tr class="hover:bg-[#F2F1ED]/50">
                        <td class="px-5 py-3.5 font-mono-num font-bold text-[#1A1D1B] whitespace-nowrap">{{ $trx->nomor_nota }}</td>
                        <td class="px-5 py-3.5 text-[#484D48] whitespace-nowrap tabular-nums">{{ $trx->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }}</td>
                        <td class="px-5 py-3.5 text-xs text-[#484D48]">
                            @foreach($trx->detailTransaksi as $d)
                                <div>{{ $d->menu->nama_menu ?? 'Menu' }} ({{ $d->jumlah }}x)</div>
                            @endforeach
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold uppercase {{ $trx->metode_pembayaran === 'qris' ? 'bg-[#FEFCE8] text-[#A16207] border border-[#FDE68A]' : 'bg-[#ECFDF5] text-[#166534] border border-[#A7F3D0]' }}">
                                {{ $trx->metode_pembayaran }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-mono-num font-bold text-[#1A1D1B] whitespace-nowrap">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('kasir.struk', $trx->id_transaksi) }}"
                               class="inline-flex items-center min-h-[44px] px-3 rounded-lg text-xs font-semibold text-[#2D5A3F] hover:bg-[#ECFDF5] transition-colors">
                                Lihat / Cetak
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center">
                            <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada riwayat transaksi yang cocok.</p>
                            <p class="text-xs text-[#484D48] mt-1">Ubah filter tanggal/pencarian atau mulai transaksi baru di terminal kasir.</p>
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
