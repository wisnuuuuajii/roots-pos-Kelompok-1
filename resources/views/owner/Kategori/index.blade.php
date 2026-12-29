@extends('layouts.app')

@section('title', 'Kelola Kategori')
@section('header', 'Manajemen Kategori Menu')

@section('content')
<div class="space-y-6">
    <section aria-label="Tambah Kategori Baru" class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D8D5CB]">
        <h2 class="font-display font-bold text-base text-[#1A1D1B] mb-4">Tambah Kategori Baru</h2>
        <form action="{{ route('owner.kategori.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3 items-end" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            <div class="flex-1 w-full">
                <label for="kat_nama_kategori" class="block text-xs font-semibold text-[#484D48] mb-1">Nama Kategori</label>
                <input id="kat_nama_kategori" type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                    placeholder="Contoh: Signature Coffee, Pastry"
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660]">
            </div>
            <button type="submit"
                class="w-full sm:w-auto min-h-[44px] bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold py-2.5 px-6 rounded-lg text-sm transition-colors">
                Simpan Kategori
            </button>
        </form>
    </section>

    <section aria-label="Daftar Kategori" class="bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#D8D5CB]">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Daftar Kategori</h2>
        </div>
        <div class="overflow-x-auto pb-24 -mb-24">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#EAE8E1] text-[#484D48] border-b border-[#D8D5CB]">
                    <tr>
                        <th class="px-5 py-3 w-16 font-semibold">No</th>
                        <th class="px-5 py-3 font-semibold">Nama Kategori</th>
                        <th class="px-5 py-3 font-semibold">Jumlah Menu</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8D5CB]">
                    @forelse($kategoris as $index => $kategori)
                        <tr class="hover:bg-[#F2F1ED]/50">
                            <td class="px-5 py-3.5 text-[#484D48] font-mono-num">{{ $kategoris->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#1A1D1B]">{{ $kategori->nama_kategori }}</td>
                            <td class="px-5 py-3.5 text-[#484D48] tabular-nums">{{ $kategori->menu_count }} item</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="relative inline-block text-left action-menu-wrapper">
                                    <button type="button" onclick="toggleActionMenu(this)" aria-haspopup="menu" aria-expanded="false" aria-label="Pengaturan aksi {{ $kategori->nama_kategori }}"
                                        class="action-menu-trigger min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/60 hover:bg-[#EAE8E1] text-[#1A1D1B] transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                    <div role="menu" class="action-menu-dropdown hidden absolute right-0 mt-1.5 w-40 rounded-xl bg-white border border-[#D8D5CB] shadow-xl z-30 py-1.5 text-left">
                                        <button type="button" role="menuitem"
                                            onclick="closeAllActionMenus(); openEditKategori({{ $kategori->id_kategori }}, '{{ addslashes($kategori->nama_kategori) }}', this)"
                                            class="w-full text-left px-4 min-h-[40px] text-xs font-semibold text-[#A16207] hover:bg-[#FEFCE8]">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada data kategori.</p>
                                <p class="text-xs text-[#484D48] mt-1">Tambahkan kategori baru melalui formulir di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#D8D5CB] relative z-10 bg-white">
            {{ $kategoris->links() }}
        </div>
    </section>
</div>

<!-- Modal Edit Kategori -->
<div id="editKategoriModal" role="dialog" aria-modal="true" aria-labelledby="editKatTitle"
    onclick="if(event.target===this) closeEditKategori()"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-[#D8D5CB]">
        <h3 id="editKatTitle" class="font-display font-bold text-lg text-[#1A1D1B] mb-4">Edit Kategori</h3>
        <form id="editKategoriForm" method="POST" class="space-y-4" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_kategori" class="block text-sm font-medium text-[#1A1D1B] mb-1">Nama Kategori</label>
                <input type="text" id="edit_nama_kategori" name="nama_kategori" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditKategori()" class="min-h-[44px] px-4 py-2 text-sm text-[#484D48] hover:bg-[#EAE8E1] rounded-lg">Batal</button>
                <button type="submit" class="min-h-[44px] px-4 py-2 text-sm bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let lastKategoriTrigger = null;

    function openEditKategori(id, nama, triggerEl) {
        lastKategoriTrigger = triggerEl || document.activeElement;
        document.getElementById('editKategoriForm').action = `/owner/kategori/${id}`;
        document.getElementById('edit_nama_kategori').value = nama;
        document.getElementById('editKategoriModal').classList.remove('hidden');
        document.getElementById('editKategoriModal').classList.add('flex');
        document.getElementById('edit_nama_kategori').focus();
    }
    function closeEditKategori() {
        document.getElementById('editKategoriModal').classList.add('hidden');
        document.getElementById('editKategoriModal').classList.remove('flex');
        if (lastKategoriTrigger) lastKategoriTrigger.focus();
    }

    window.closeActiveModals = function () {
        if (!document.getElementById('editKategoriModal').classList.contains('hidden')) closeEditKategori();
    };
</script>
@endsection
