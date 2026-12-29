@extends('layouts.app')

@section('title', 'Dashboard Owner')
@section('header', 'Ringkasan Operasional Kafe')

@section('content')
<!-- Ringkasan Keuangan (Basalt Hero + 3 Kartu Metrik) -->
<section aria-label="Ringkasan Keuangan" class="bg-[#1E221F] text-white rounded-2xl p-6 sm:p-7 mb-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
    <div class="lg:col-span-5 lg:border-r lg:border-white/15 lg:pr-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#CFD4CE]">Estimasi Laba Bersih Bulan Ini</p>
        <p class="font-mono-num text-3xl sm:text-4xl font-bold mt-2">Rp {{ number_format($labaBersihBulanIni, 0, ',', '.') }}</p>
        <p class="text-xs text-[#CFD4CE] mt-2">Selisih pemasukan &amp; pengeluaran {{ now()->translatedFormat('F Y') }}</p>
    </div>

    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
            <p class="text-xs font-medium text-[#CFD4CE]">Omzet Hari Ini</p>
            <p class="font-mono-num text-xl font-bold text-white mt-1.5">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</p>
            <p class="text-xs text-[#CFD4CE] mt-1 tabular-nums">{{ $transaksiHariIni }} transaksi</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
            <p class="text-xs font-medium text-[#CFD4CE]">Pemasukan Bulan Ini</p>
            <p class="font-mono-num text-xl font-bold text-[#86EFAC] mt-1.5">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</p>
            <p class="text-xs text-[#CFD4CE] mt-1">{{ now()->translatedFormat('F Y') }}</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
            <p class="text-xs font-medium text-[#CFD4CE]">Pengeluaran Bulan Ini</p>
            <p class="font-mono-num text-xl font-bold text-[#FCA5A5] mt-1.5">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</p>
            <p class="text-xs text-[#CFD4CE] mt-1 tabular-nums">Hari ini: Rp {{ number_format($pengeluaranHariIni, 0, ',', '.') }}</p>
        </div>
    </div>
</section>

<!-- Grafik Chart.js -->
<section aria-label="Grafik Kinerja Kafe" class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-[#D8D5CB] p-5 sm:p-6">
        <div class="mb-4">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Arus Keuangan Bulan {{ now()->translatedFormat('F Y') }}</h2>
            <p class="text-xs text-[#484D48]">Perbandingan total pemasukan, pengeluaran, dan laba bersih bulan berjalan.</p>
        </div>
        <div class="relative h-64">
            <canvas id="arusKeuanganChart" aria-label="Grafik Arus Keuangan Bulan Ini" role="img"></canvas>
        </div>
    </div>

    <div class="lg:col-span-5 bg-white rounded-2xl border border-[#D8D5CB] p-5 sm:p-6">
        <div class="mb-4">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Porsi Penjualan 5 Menu Terlaris</h2>
            <p class="text-xs text-[#484D48]">Jumlah porsi terjual per menu teratas bulan ini.</p>
        </div>
        @if($menuTerlaris->count() > 0)
            <div class="relative h-64">
                <canvas id="menuTerlarisChart" aria-label="Grafik 5 Menu Terlaris" role="img"></canvas>
            </div>
        @else
            <div class="h-64 flex flex-col items-center justify-center text-center bg-[#F2F1ED]/50 rounded-xl border border-dashed border-[#D8D5CB] p-4">
                <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada data grafik menu.</p>
                <p class="text-xs text-[#484D48] mt-1">Grafik akan muncul setelah transaksi penjualan tercatat.</p>
            </div>
        @endif
    </div>
</section>

<!-- Daftar Menu Terlaris & Transaksi Terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <section aria-label="Menu Terlaris" class="lg:col-span-5 bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
        <div class="p-5 border-b border-[#D8D5CB] flex items-center justify-between">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">5 Menu Terlaris Bulan Ini</h2>
            <a href="{{ route('owner.menu.index') }}" class="min-h-[44px] inline-flex items-center px-2 text-xs font-semibold text-[#2D5A3F] hover:underline">
                Kelola Menu
            </a>
        </div>
        <div class="divide-y divide-[#D8D5CB]">
            @forelse($menuTerlaris as $idx => $item)
                <div class="px-5 py-3.5 flex items-center justify-between gap-3 text-sm">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-8 h-8 rounded-lg bg-[#EAE8E1] font-mono-num text-xs font-bold text-[#1A1D1B] flex items-center justify-center shrink-0">
                            0{{ $idx + 1 }}
                        </span>
                        <div class="min-w-0">
                            <p class="font-semibold text-[#1A1D1B] truncate">{{ $item->menu->nama_menu ?? 'Menu Dihapus' }}</p>
                            <p class="text-xs text-[#484D48] tabular-nums">{{ $item->total_terjual }} porsi terjual</p>
                        </div>
                    </div>
                    <span class="font-mono-num font-bold text-[#1A1D1B] shrink-0">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</span>
                </div>
            @empty
                <div class="px-5 py-10 text-center space-y-1">
                    <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada data penjualan bulan ini.</p>
                    <p class="text-xs text-[#484D48]">Daftar menu terlaris akan muncul setelah kasir mencatat transaksi.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section aria-label="Transaksi Terbaru" class="lg:col-span-7 bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
        <div class="p-5 border-b border-[#D8D5CB] flex items-center justify-between">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Transaksi Terbaru</h2>
            <a href="{{ route('owner.laporan.index') }}" class="min-h-[44px] inline-flex items-center px-2 text-xs font-semibold text-[#2D5A3F] hover:underline">
                Lihat Semua
            </a>
        </div>
        <div class="divide-y divide-[#D8D5CB]">
            @forelse($transaksiTerbaru as $trx)
                <div class="px-5 py-3.5 flex items-center justify-between gap-3 text-sm hover:bg-[#F2F1ED]/50">
                    <div class="min-w-0">
                        <p class="font-mono-num font-bold text-[#1A1D1B]">{{ $trx->nomor_nota }}</p>
                        <p class="text-xs text-[#484D48] truncate">Kasir: {{ $trx->pengguna->nama ?? '-' }} • {{ $trx->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-mono-num font-bold text-[#1A1D1B]">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</p>
                        <span class="inline-block mt-0.5 text-[11px] font-semibold uppercase px-2 py-0.5 rounded-lg {{ $trx->metode_pembayaran === 'qris' ? 'bg-[#FEFCE8] text-[#A16207] border border-[#FDE68A]' : 'bg-[#ECFDF5] text-[#166534] border border-[#A7F3D0]' }}">
                            {{ $trx->metode_pembayaran }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center space-y-1">
                    <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada transaksi tercatat.</p>
                    <p class="text-xs text-[#484D48]">Nota penjualan terbaru dari kasir akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        const arusCtx = document.getElementById('arusKeuanganChart');
        if (arusCtx) {
            new Chart(arusCtx, {
                type: 'bar',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran', 'Laba Bersih'],
                    datasets: [{
                        label: 'Nominal (Rp)',
                        data: [{{ (int) $omzetBulanIni }}, {{ (int) $pengeluaranBulanIni }}, {{ (int) $labaBersihBulanIni }}],
                        backgroundColor: ['#2D5A3F', '#B91C1C', '#1E221F'],
                        borderRadius: 8,
                        maxBarThickness: 56
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    return 'Rp ' + Number(ctx.raw).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#484D48',
                                callback: function (val) {
                                    return 'Rp ' + Number(val).toLocaleString('id-ID');
                                }
                            },
                            grid: { color: '#EAE8E1' }
                        },
                        x: {
                            ticks: { color: '#1A1D1B', font: { weight: '600' } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const menuCtx = document.getElementById('menuTerlarisChart');
        if (menuCtx) {
            const menuLabels = @json($menuTerlaris->map(fn($m) => $m->menu->nama_menu ?? 'Menu Dihapus')->values());
            const menuQty = @json($menuTerlaris->pluck('total_terjual')->map(fn($v) => (int) $v)->values());

            new Chart(menuCtx, {
                type: 'bar',
                data: {
                    labels: menuLabels,
                    datasets: [{
                        label: 'Porsi Terjual',
                        data: menuQty,
                        backgroundColor: ['#2D5A3F', '#3E7353', '#528A68', '#6B7268', '#1E221F'],
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0, color: '#484D48' },
                            grid: { color: '#EAE8E1' }
                        },
                        y: {
                            ticks: { color: '#1A1D1B', font: { weight: '600' } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
