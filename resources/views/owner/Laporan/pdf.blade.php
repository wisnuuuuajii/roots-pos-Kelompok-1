<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Roots Coffee & Space</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #5C1922; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0; color: #5C1922; font-size: 18px; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #555; }
        .summary { width: 100%; margin-bottom: 18px; border-collapse: collapse; }
        .summary td { border: 1px solid #ddd; padding: 8px 10px; }
        .summary .label { font-size: 10px; color: #666; text-transform: uppercase; }
        .summary .val { font-size: 14px; font-weight: bold; margin-top: 3px; }
        h4 { margin: 16px 0 6px; color: #5C1922; font-size: 13px; }
        table.data { width: 100%; border-collapse: collapse; font-size: 11px; }
        table.data th { background-color: #5C1922; color: #fff; text-align: left; padding: 6px 8px; }
        table.data td { border-bottom: 1px solid #ddd; padding: 6px 8px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>ROOTS COFFEE & SPACE</h2>
        <p>Laporan Keuangan &amp; Rekap Transaksi | Periode: {{ \Carbon\Carbon::parse($dari)->locale('id')->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->locale('id')->translatedFormat('d F Y') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Pemasukan</div>
                <div class="val">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Pengeluaran</div>
                <div class="val">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Laba Bersih</div>
                <div class="val">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <h4>Rincian Transaksi Penjualan ({{ $transaksis->count() }} Nota)</h4>
    <table class="data">
        <thead>
            <tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $trx)
                <tr>
                    <td>{{ $trx->nomor_nota }}</td>
                    <td>{{ $trx->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y H:i') }}</td>
                    <td>{{ $trx->pengguna->nama ?? '-' }}</td>
                    <td>{{ strtoupper($trx->metode_pembayaran) }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4>Rincian Pengeluaran Operasional ({{ $pengeluarans->count() }} Item)</h4>
    <table class="data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengeluarans as $p)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->translatedFormat('d F Y') }}</td>
                    <td>{{ $p->nama_pengeluaran }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td class="text-right">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Tidak ada pengeluaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>