@extends('layouts.app')

@section('title', 'Pengeluaran Operasional')
@section('header', 'Pencatatan Pengeluaran Kafe')

@section('content')
<div class="space-y-6">
    <!-- Form Input Pengeluaran -->
    <section aria-label="Catat Pengeluaran Baru" class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D8D5CB]">
        <h2 class="font-display font-bold text-base text-[#1A1D1B] mb-4">Catat Pengeluaran Baru</h2>
        <form action="{{ route('owner.pengeluaran.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            <div class="lg:col-span-4">
                <label for="pengeluaran_nama" class="block text-xs font-semibold text-[#484D48] mb-1">Keterangan Pengeluaran</label>
                <input id="pengeluaran_nama" type="text" name="nama_pengeluaran" value="{{ old('nama_pengeluaran') }}" required
                    placeholder="Contoh: Biji Kopi Arabika 2kg"
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660]">
            </div>
            <div class="lg:col-span-3">
                <label for="pengeluaran_kategori" class="block text-xs font-semibold text-[#484D48] mb-1">Kategori Biaya</label>
                <select id="pengeluaran_kategori" name="kategori" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                    <option value="Bahan Baku">Bahan Baku</option>
                    <option value="Operasional">Operasional</option>
                    <option value="Utilitas & Listrik">Utilitas &amp; Listrik</option>
                    <option value="Gaji & Staf">Gaji &amp; Staf</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="pengeluaran_nominal" class="block text-xs font-semibold text-[#484D48] mb-1">Nominal (Rp)</label>
                <input id="pengeluaran_nominal" type="text" inputmode="numeric" name="nominal" value="{{ old('nominal') ? number_format((int) preg_replace('/\D/', '', old('nominal')), 0, ',', '.') : '' }}" required
                    placeholder="250.000"
                    class="nominal-input w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660] font-mono-num">
            </div>
            <div class="lg:col-span-2">
                <label for="pengeluaran_tanggal" class="block text-xs font-semibold text-[#484D48] mb-1">Tanggal</label>
                <input id="pengeluaran_tanggal" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="lg:col-span-1">
                <button type="submit"
                    class="w-full min-h-[44px] bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold py-2.5 px-3 rounded-lg text-sm transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </section>

    <!-- Tabel Riwayat Pengeluaran -->
    <section aria-label="Riwayat Pengeluaran" class="bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#D8D5CB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display font-bold text-base text-[#1A1D1B]">Riwayat Pengeluaran</h2>
                <p class="text-xs text-[#484D48] mt-0.5">Total Bulan Ini: <span class="font-mono-num font-bold text-[#B91C1C]">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</span></p>
            </div>
            <form method="GET" action="{{ route('owner.pengeluaran.index') }}" class="flex gap-2">
                <label for="filter_pengeluaran_kat" class="sr-only">Filter kategori pengeluaran</label>
                <select id="filter_pengeluaran_kat" name="kategori" onchange="this.form.submit()" class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-xs text-[#1A1D1B]">
                    <option value="">Semua Kategori</option>
                    @foreach(['Bahan Baku', 'Operasional', 'Utilitas & Listrik', 'Gaji & Staf', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="overflow-x-auto pb-24 -mb-24">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#EAE8E1] text-[#484D48] border-b border-[#D8D5CB]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Keterangan</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Nominal</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8D5CB]">
                    @forelse($pengeluarans as $item)
                        <tr class="hover:bg-[#F2F1ED]/50">
                            <td class="px-5 py-3.5 text-[#484D48] whitespace-nowrap tabular-nums">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#1A1D1B]">{{ $item->nama_pengeluaran }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-medium bg-[#F2F1ED] border border-[#D8D5CB] text-[#1A1D1B]">{{ $item->kategori }}</span>
                            </td>
                            <td class="px-5 py-3.5 font-mono-num font-bold text-[#B91C1C] whitespace-nowrap">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="relative inline-block text-left action-menu-wrapper">
                                    <button type="button" onclick="toggleActionMenu(this)" aria-haspopup="menu" aria-expanded="false" aria-label="Pengaturan aksi {{ $item->nama_pengeluaran }}"
                                        class="action-menu-trigger min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/60 hover:bg-[#EAE8E1] text-[#1A1D1B] transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                    <div role="menu" class="action-menu-dropdown hidden absolute right-0 mt-1.5 w-40 rounded-xl bg-white border border-[#D8D5CB] shadow-xl z-30 py-1.5 text-left">
                                        <button type="button" role="menuitem"
                                            onclick="closeAllActionMenus(); openEditPengeluaran({{ $item->id_pengeluaran }}, '{{ addslashes($item->nama_pengeluaran) }}', '{{ $item->kategori }}', {{ $item->nominal }}, '{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }}', this)"
                                            class="w-full text-left px-4 min-h-[40px] text-xs font-semibold text-[#A16207] hover:bg-[#FEFCE8]">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada data pengeluaran.</p>
                                <p class="text-xs text-[#484D48] mt-1">Catat pengeluaran operasional melalui formulir di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#D8D5CB] relative z-10 bg-white">
            {{ $pengeluarans->links() }}
        </div>
    </section>
</div>

<!-- Modal Edit Pengeluaran -->
<div id="editPengeluaranModal" role="dialog" aria-modal="true" aria-labelledby="editPengeluaranTitle"
    onclick="if(event.target===this) closeEditPengeluaran()"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-[#D8D5CB]">
        <h3 id="editPengeluaranTitle" class="font-display font-bold text-lg text-[#1A1D1B] mb-4">Edit Pengeluaran</h3>
        <form id="editPengeluaranForm" method="POST" class="space-y-4" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_pengeluaran" class="block text-sm font-medium text-[#1A1D1B] mb-1">Keterangan Pengeluaran</label>
                <input type="text" id="edit_nama_pengeluaran" name="nama_pengeluaran" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div>
                <label for="edit_kategori_pengeluaran" class="block text-sm font-medium text-[#1A1D1B] mb-1">Kategori Biaya</label>
                <select id="edit_kategori_pengeluaran" name="kategori" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                    <option value="Bahan Baku">Bahan Baku</option>
                    <option value="Operasional">Operasional</option>
                    <option value="Utilitas & Listrik">Utilitas &amp; Listrik</option>
                    <option value="Gaji & Staf">Gaji &amp; Staf</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label for="edit_nominal" class="block text-sm font-medium text-[#1A1D1B] mb-1">Nominal (Rp)</label>
                <input type="text" inputmode="numeric" id="edit_nominal" name="nominal" required
                    class="nominal-input w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] font-mono-num">
            </div>
            <div>
                <label for="edit_tanggal" class="block text-sm font-medium text-[#1A1D1B] mb-1">Tanggal</label>
                <input type="date" id="edit_tanggal" name="tanggal" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditPengeluaran()" class="min-h-[44px] px-4 py-2 text-sm text-[#484D48] hover:bg-[#EAE8E1] rounded-lg">Batal</button>
                <button type="submit" class="min-h-[44px] px-4 py-2 text-sm bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let lastPengeluaranTrigger = null;

    function openEditPengeluaran(id, nama, kategori, nominal, tanggal, triggerEl) {
        lastPengeluaranTrigger = triggerEl || document.activeElement;
        document.getElementById('editPengeluaranForm').action = `/owner/pengeluaran/${id}`;
        document.getElementById('edit_nama_pengeluaran').value = nama;
        document.getElementById('edit_kategori_pengeluaran').value = kategori;
        document.getElementById('edit_nominal').value = formatNominalValue(nominal);
        document.getElementById('edit_tanggal').value = tanggal;
        document.getElementById('editPengeluaranModal').classList.remove('hidden');
        document.getElementById('editPengeluaranModal').classList.add('flex');
        document.getElementById('edit_nama_pengeluaran').focus();
    }
    function closeEditPengeluaran() {
        document.getElementById('editPengeluaranModal').classList.add('hidden');
        document.getElementById('editPengeluaranModal').classList.remove('flex');
        if (lastPengeluaranTrigger) lastPengeluaranTrigger.focus();
    }

    window.closeActiveModals = function () {
        if (!document.getElementById('editPengeluaranModal').classList.contains('hidden')) closeEditPengeluaran();
    };
</script>
@endsection
