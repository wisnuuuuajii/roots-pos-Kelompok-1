@extends('layouts.app')

@section('title', 'Kelola Menu & Kategori')
@section('header', 'Katalog Menu & Kategori')

@section('content')
<!-- Navigasi Tab Segmented -->
<div class="inline-flex p-1 rounded-xl bg-[#EAE8E1] mb-6" role="tablist" aria-label="Pengaturan Menu dan Kategori">
    <button type="button" role="tab" aria-selected="{{ $activeTab === 'menu' ? 'true' : 'false' }}" onclick="switchTab('menu')" id="tab-btn-menu"
        class="min-h-[44px] px-5 py-2 rounded-lg text-sm font-semibold transition-colors {{ $activeTab === 'menu' ? 'bg-[#1E221F] text-white' : 'text-[#484D48] hover:text-[#1A1D1B]' }}">
        Daftar Menu ({{ $menus->total() }})
    </button>
    <button type="button" role="tab" aria-selected="{{ $activeTab === 'kategori' ? 'true' : 'false' }}" onclick="switchTab('kategori')" id="tab-btn-kategori"
        class="min-h-[44px] px-5 py-2 rounded-lg text-sm font-semibold transition-colors {{ $activeTab === 'kategori' ? 'bg-[#1E221F] text-white' : 'text-[#484D48] hover:text-[#1A1D1B]' }}">
        Kelola Kategori ({{ $kategoris->count() }})
    </button>
</div>

<!-- ================= TAB 1: MENU ================= -->
<div id="tab-content-menu" class="{{ $activeTab === 'menu' ? '' : 'hidden' }} space-y-6">
    <section aria-label="Tambah Menu Baru" class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D8D5CB]">
        <h2 class="font-display font-bold text-base text-[#1A1D1B] mb-4">Tambah Menu Baru</h2>
        <form action="{{ route('owner.menu.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            <div class="lg:col-span-3">
                <label for="menu_id_kategori" class="block text-xs font-semibold text-[#484D48] mb-1">Kategori</label>
                <select id="menu_id_kategori" name="id_kategori" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-4">
                <label for="menu_nama" class="block text-xs font-semibold text-[#484D48] mb-1">Nama Menu</label>
                <input id="menu_nama" type="text" name="nama_menu" value="{{ old('nama_menu') }}" required
                    placeholder="Contoh: Americano Iced"
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660]">
            </div>
            <div class="lg:col-span-3">
                <label for="menu_harga" class="block text-xs font-semibold text-[#484D48] mb-1">Harga (Rp)</label>
                <input id="menu_harga" type="text" inputmode="numeric" name="harga" value="{{ old('harga') ? number_format((int) preg_replace('/\D/', '', old('harga')), 0, ',', '.') : '' }}" required
                    placeholder="18.000"
                    class="nominal-input w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660] font-mono-num">
            </div>
            <div class="lg:col-span-2">
                <button type="submit"
                    class="w-full min-h-[44px] bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors">
                    Simpan Menu
                </button>
            </div>
        </form>
    </section>

    <section aria-label="Daftar Menu Kafe" class="bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#D8D5CB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Daftar Menu Kafe</h2>
            <form method="GET" action="{{ route('owner.menu.index') }}" class="flex flex-wrap gap-2">
                <input type="hidden" name="tab" value="menu">
                <label for="filter_menu_kat" class="sr-only">Filter kategori</label>
                <select id="filter_menu_kat" name="kategori" onchange="this.form.submit()"
                    class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-xs text-[#1A1D1B]">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <label for="filter_menu_search" class="sr-only">Cari menu</label>
                <input id="filter_menu_search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu..."
                    class="min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-xs text-[#1A1D1B] placeholder-[#606660] w-44">
            </form>
        </div>

        <div class="overflow-x-auto pb-28 -mb-28">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#EAE8E1] text-[#484D48] border-b border-[#D8D5CB]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Menu</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Harga</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8D5CB]">
                    @forelse($menus as $menu)
                        <tr class="hover:bg-[#F2F1ED]/50">
                            <td class="px-5 py-3.5 font-semibold text-[#1A1D1B]">{{ $menu->nama_menu }}</td>
                            <td class="px-5 py-3.5 text-[#484D48]">{{ $menu->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-5 py-3.5 font-mono-num font-bold text-[#1A1D1B] whitespace-nowrap">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold {{ $menu->status_aktif ? 'bg-[#ECFDF5] text-[#166534] border border-[#A7F3D0]' : 'bg-[#EAE8E1] text-[#484D48] border border-[#D8D5CB]' }}">
                                    {{ $menu->status_aktif ? 'Tersedia' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="relative inline-block text-left action-menu-wrapper">
                                    <button type="button" onclick="toggleActionMenu(this)" aria-haspopup="menu" aria-expanded="false" aria-label="Pengaturan aksi {{ $menu->nama_menu }}"
                                        class="action-menu-trigger min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/60 hover:bg-[#EAE8E1] text-[#1A1D1B] transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                    <div role="menu" class="action-menu-dropdown hidden absolute right-0 mt-1.5 w-44 rounded-xl bg-white border border-[#D8D5CB] shadow-xl z-30 py-1.5 text-left">
                                        <button type="button" role="menuitem"
                                            onclick="closeAllActionMenus(); openEditMenu({{ $menu->id_menu }}, {{ $menu->id_kategori }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }}, this)"
                                            class="w-full text-left px-4 min-h-[40px] text-xs font-semibold text-[#A16207] hover:bg-[#FEFCE8]">
                                            Edit
                                        </button>
                                        <form action="{{ route('owner.menu.toggle', $menu->id_menu) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" role="menuitem"
                                                class="w-full text-left px-4 min-h-[40px] text-xs font-semibold {{ $menu->status_aktif ? 'text-[#484D48] hover:bg-[#F2F1ED]' : 'text-[#166534] hover:bg-[#ECFDF5]' }}">
                                                {{ $menu->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada data menu yang cocok.</p>
                                <p class="text-xs text-[#484D48] mt-1">Tambahkan menu baru lewat formulir di atas atau ubah filter kategori.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#D8D5CB] relative z-10 bg-white">
            {{ $menus->links() }}
        </div>
    </section>
</div>

<!-- ================= TAB 2: KATEGORI ================= -->
<div id="tab-content-kategori" class="{{ $activeTab === 'kategori' ? '' : 'hidden' }} space-y-6">
    <section aria-label="Tambah Kategori Baru" class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D8D5CB]">
        <h2 class="font-display font-bold text-base text-[#1A1D1B] mb-4">Tambah Kategori Baru</h2>
        <form action="{{ route('owner.kategori.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3 items-end" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            <div class="flex-1 w-full">
                <label for="kat_nama_baru" class="block text-xs font-semibold text-[#484D48] mb-1">Nama Kategori</label>
                <input id="kat_nama_baru" type="text" name="nama_kategori" required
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
                            <td class="px-5 py-3.5 text-[#484D48] font-mono-num">{{ $index + 1 }}</td>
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
                                <p class="text-xs text-[#484D48] mt-1">Tambahkan kategori pertama melalui formulir di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Modal Edit Menu -->
<div id="editMenuModal" role="dialog" aria-modal="true" aria-labelledby="editMenuModalTitle"
    onclick="if(event.target===this) closeEditMenu()"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-[#D8D5CB]">
        <h3 id="editMenuModalTitle" class="font-display font-bold text-lg text-[#1A1D1B] mb-4">Edit Data Menu</h3>
        <form id="editMenuForm" method="POST" class="space-y-4" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_id_kategori" class="block text-sm font-medium text-[#1A1D1B] mb-1">Kategori</label>
                <select id="edit_id_kategori" name="id_kategori" required class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="edit_nama_menu" class="block text-sm font-medium text-[#1A1D1B] mb-1">Nama Menu</label>
                <input type="text" id="edit_nama_menu" name="nama_menu" required class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div>
                <label for="edit_harga" class="block text-sm font-medium text-[#1A1D1B] mb-1">Harga (Rp)</label>
                <input type="text" inputmode="numeric" id="edit_harga" name="harga" required class="nominal-input w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] font-mono-num">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditMenu()" class="min-h-[44px] px-4 py-2 text-sm text-[#484D48] hover:bg-[#EAE8E1] rounded-lg">Batal</button>
                <button type="submit" class="min-h-[44px] px-4 py-2 text-sm bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold rounded-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="editKategoriModal" role="dialog" aria-modal="true" aria-labelledby="editKatModalTitle"
    onclick="if(event.target===this) closeEditKategori()"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-[#D8D5CB]">
        <h3 id="editKatModalTitle" class="font-display font-bold text-lg text-[#1A1D1B] mb-4">Edit Kategori</h3>
        <form id="editKategoriForm" method="POST" class="space-y-4" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_kategori" class="block text-sm font-medium text-[#1A1D1B] mb-1">Nama Kategori</label>
                <input type="text" id="edit_nama_kategori" name="nama_kategori" required class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditKategori()" class="min-h-[44px] px-4 py-2 text-sm text-[#484D48] hover:bg-[#EAE8E1] rounded-lg">Batal</button>
                <button type="submit" class="min-h-[44px] px-4 py-2 text-sm bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let lastModalTrigger = null;

    function switchTab(tab) {
        const menuTab = document.getElementById('tab-content-menu');
        const katTab = document.getElementById('tab-content-kategori');
        const menuBtn = document.getElementById('tab-btn-menu');
        const katBtn = document.getElementById('tab-btn-kategori');

        if (tab === 'menu') {
            menuTab.classList.remove('hidden');
            katTab.classList.add('hidden');
            menuBtn.setAttribute('aria-selected', 'true');
            katBtn.setAttribute('aria-selected', 'false');
            menuBtn.className = 'min-h-[44px] px-5 py-2 rounded-lg text-sm font-semibold transition-colors bg-[#1E221F] text-white';
            katBtn.className = 'min-h-[44px] px-5 py-2 rounded-lg text-sm font-semibold transition-colors text-[#484D48] hover:text-[#1A1D1B]';
        } else {
            menuTab.classList.add('hidden');
            katTab.classList.remove('hidden');
            katBtn.setAttribute('aria-selected', 'true');
            menuBtn.setAttribute('aria-selected', 'false');
            katBtn.className = 'min-h-[44px] px-5 py-2 rounded-lg text-sm font-semibold transition-colors bg-[#1E221F] text-white';
            menuBtn.className = 'min-h-[44px] px-5 py-2 rounded-lg text-sm font-semibold transition-colors text-[#484D48] hover:text-[#1A1D1B]';
        }
    }

    function openEditMenu(id, kategoriId, nama, harga, triggerEl) {
        lastModalTrigger = triggerEl || document.activeElement;
        document.getElementById('editMenuForm').action = `/owner/menu/${id}`;
        document.getElementById('edit_id_kategori').value = kategoriId;
        document.getElementById('edit_nama_menu').value = nama;
        document.getElementById('edit_harga').value = formatNominalValue(harga);
        document.getElementById('editMenuModal').classList.remove('hidden');
        document.getElementById('editMenuModal').classList.add('flex');
        document.getElementById('edit_nama_menu').focus();
    }
    function closeEditMenu() {
        document.getElementById('editMenuModal').classList.add('hidden');
        document.getElementById('editMenuModal').classList.remove('flex');
        if (lastModalTrigger) lastModalTrigger.focus();
    }

    function openEditKategori(id, nama, triggerEl) {
        lastModalTrigger = triggerEl || document.activeElement;
        document.getElementById('editKategoriForm').action = `/owner/kategori/${id}`;
        document.getElementById('edit_nama_kategori').value = nama;
        document.getElementById('editKategoriModal').classList.remove('hidden');
        document.getElementById('editKategoriModal').classList.add('flex');
        document.getElementById('edit_nama_kategori').focus();
    }
    function closeEditKategori() {
        document.getElementById('editKategoriModal').classList.add('hidden');
        document.getElementById('editKategoriModal').classList.remove('flex');
        if (lastModalTrigger) lastModalTrigger.focus();
    }

    window.closeActiveModals = function () {
        if (!document.getElementById('editMenuModal').classList.contains('hidden')) closeEditMenu();
        if (!document.getElementById('editKategoriModal').classList.contains('hidden')) closeEditKategori();
    };
</script>
@endsection
