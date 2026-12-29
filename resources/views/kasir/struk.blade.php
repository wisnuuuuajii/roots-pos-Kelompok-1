<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaksi->nomor_nota }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/roots-ui.css') }}">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .receipt-box { box-shadow: none !important; border: none !important; width: 100% !important; max-width: 80mm !important; margin: 0 !important; padding: 8px !important; }
        }
    </style>
</head>
<body class="bg-[#F2F1ED] text-[#1A1D1B] min-h-screen flex flex-col items-center justify-center p-4">

    <main class="receipt-box bg-white w-full max-w-xs p-6 rounded-2xl border border-[#D8D5CB] font-mono-num text-xs text-[#1A1D1B]">
        <div class="text-center border-b border-dashed border-[#606660] pb-3 mb-3">
            <h1 class="font-bold text-base tracking-wide">ROOTS COFFEE &amp; SPACE</h1>
            <p class="text-xs text-[#484D48] mt-0.5">Terima kasih atas kunjungan Anda</p>
        </div>

        <div class="space-y-1 border-b border-dashed border-[#606660] pb-3 mb-3 text-xs">
            <div class="flex justify-between">
                <span>No. Nota:</span>
                <span class="font-bold">{{ $transaksi->nomor_nota }}</span>
            </div>
            <div class="flex justify-between">
                <span>Waktu:</span>
                <span>{{ $transaksi->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
            </div>
            <div class="flex justify-between">
                <span>Kasir:</span>
                <span>{{ $transaksi->pengguna->nama ?? '-' }}</span>
            </div>
        </div>

        <div class="space-y-2 border-b border-dashed border-[#606660] pb-3 mb-3">
            @foreach($transaksi->detailTransaksi as $item)
                <div>
                    <p class="font-semibold">{{ $item->menu->nama_menu ?? 'Menu' }}</p>
                    <div class="flex justify-between text-xs text-[#484D48]">
                        <span>{{ $item->jumlah }} x Rp {{ number_format($item->subtotal / max($item->jumlah, 1), 0, ',', '.') }}</span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-1 text-xs">
            <div class="flex justify-between font-bold text-sm">
                <span>TOTAL</span>
                <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Metode</span>
                <span class="uppercase">{{ $transaksi->metode_pembayaran }}</span>
            </div>
            @if($transaksi->metode_pembayaran === 'tunai')
                <div class="flex justify-between">
                    <span>Tunai</span>
                    <span>Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-semibold">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($transaksi->uang_diterima - $transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="text-center border-t border-dashed border-[#606660] pt-3 mt-4 text-xs text-[#484D48]">
            <p>--- Sekian, Terimakasih sampai jumpa di Roots and space lagi.. ---</p>
        </div>
    </main>

    <!-- Tombol Aksi (Tersembunyi saat dicetak) -->
    <div class="no-print mt-5 flex gap-3 w-full max-w-xs">
        <button type="button" onclick="window.print()"
            class="flex-1 min-h-[44px] bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
            Cetak Struk
        </button>
        <a href="{{ route('kasir.pos') }}"
            class="flex-1 min-h-[44px] inline-flex items-center justify-center bg-white hover:bg-[#EAE8E1] text-[#1A1D1B] border border-[#D8D5CB] font-semibold py-2.5 rounded-lg text-sm transition-colors">
            Transaksi Baru
        </a>
    </div>

</body>
</html>
