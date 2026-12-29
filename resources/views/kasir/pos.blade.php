@extends('layouts.app')

@section('title', 'Terminal POS')
@section('header', 'Kasir & Pemesanan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Katalog Menu (8 Kolom) -->
    <section aria-label="Katalog Menu" class="lg:col-span-8 space-y-4">
        <!-- Search & Category Bar -->
        <div class="bg-white p-4 rounded-2xl border border-[#D8D5CB] space-y-3">
            <div>
                <label for="searchMenu" class="sr-only">Cari nama menu</label>
                <input type="text" id="searchMenu" placeholder="Cari menu kopi, non-kopi, atau makanan..."
                    class="w-full min-h-[44px] px-4 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660] focus:bg-white">
            </div>

            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori menu">
                <button type="button" onclick="filterKategori('all', this)"
                    class="kategori-btn active min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold bg-[#1E221F] text-white transition-colors">
                    Semua
                </button>
                @foreach($kategoris as $kat)
                    <button type="button" onclick="filterKategori('{{ $kat->id_kategori }}', this)"
                        class="kategori-btn min-h-[44px] px-4 py-2 rounded-lg text-xs font-medium bg-[#EAE8E1] text-[#1A1D1B] hover:bg-[#D8D5CB] transition-colors">
                        {{ $kat->nama_kategori }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grid Kartu Menu -->
        <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5">
            @forelse($menus as $menu)
                <button type="button"
                    onclick="addToCart({{ $menu->id_menu }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }})"
                    data-kategori="{{ $menu->id_kategori }}"
                    data-nama="{{ strtolower($menu->nama_menu) }}"
                    class="menu-card group text-left bg-white p-4 rounded-2xl border border-[#D8D5CB] hover:border-[#2D5A3F] hover:bg-[#F2F1ED]/60 active:bg-[#EAE8E1] transition-colors flex flex-col justify-between min-h-[120px]">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-block text-[11px] font-semibold text-[#606660]">{{ $menu->kategori->nama_kategori ?? 'Umum' }}</span>
                            <h2 class="font-display font-semibold text-base text-[#1A1D1B] line-clamp-2 mt-1 leading-snug">{{ $menu->nama_menu }}</h2>
                        </div>
                        <span aria-hidden="true" class="w-8 h-8 rounded-lg bg-[#EAE8E1] group-hover:bg-[#2D5A3F] group-hover:text-white flex items-center justify-center text-sm font-bold text-[#1A1D1B] shrink-0 transition-colors">+</span>
                    </div>
                    <p class="font-mono-num font-bold text-sm text-[#2D5A3F] mt-3 pt-2.5 border-t border-[#EAE8E1]">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </p>
                </button>
            @empty
                <div class="col-span-full bg-white p-10 rounded-2xl border border-[#D8D5CB] text-center space-y-1.5">
                    <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada menu aktif yang tersedia.</p>
                    <p class="text-xs text-[#484D48]">Minta Owner untuk menambahkan atau mengaktifkan menu terlebih dahulu.</p>
                </div>
            @endforelse
        </div>

        <!-- Empty state hasil filter -->
        <div id="noMenuMatch" class="hidden bg-white p-10 rounded-2xl border border-[#D8D5CB] text-center space-y-2.5">
            <p class="text-sm font-semibold text-[#1A1D1B]">Menu tidak ditemukan.</p>
            <p class="text-xs text-[#484D48]">Tidak ada menu yang cocok dengan kata kunci atau kategori yang dipilih.</p>
            <button type="button" onclick="resetMenuFilter()"
                class="min-h-[44px] px-4 py-2 rounded-lg border border-[#D8D5CB] text-xs font-semibold text-[#1A1D1B] hover:bg-[#EAE8E1]">
                Reset Pencarian
            </button>
        </div>
    </section>

    <!-- Panel Pesanan & Pembayaran POS (4 Kolom) -->
    <aside aria-label="Pesanan Saat Ini" class="lg:col-span-4 bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden lg:sticky lg:top-20">
        <div class="bg-[#1E221F] text-white px-5 py-4 flex items-center justify-between">
            <div>
                <h2 class="font-display font-bold text-base">Pesanan Saat Ini</h2>
                <p class="text-xs text-[#CFD4CE]">Ketuk menu untuk menambah item</p>
            </div>
            <button type="button" onclick="clearCart()"
                class="min-h-[44px] px-3 rounded-lg text-xs font-semibold text-[#FECACA] hover:bg-white/10 transition-colors">
                Kosongkan
            </button>
        </div>

        <form id="checkoutForm" action="{{ route('kasir.pos.store') }}" method="POST" class="p-5 space-y-4" onsubmit="setSubmittingState(this, 'Memproses...')">
            @csrf

            <!-- Daftar Item Keranjang -->
            <div id="cartItems" class="space-y-2.5 max-h-60 overflow-y-auto pr-1">
                <p id="emptyCartMsg" class="text-center text-sm text-[#484D48] py-8">Belum ada menu dipilih.</p>
            </div>
            <div id="hiddenInputs"></div>

            <!-- Total Tagihan -->
            <div class="pt-3 border-t border-dashed border-[#D8D5CB] flex items-center justify-between">
                <span class="text-sm font-semibold text-[#484D48]">Total Bayar</span>
                <span id="totalDisplay" class="font-mono-num text-xl font-bold text-[#1A1D1B]">Rp 0</span>
            </div>

            <!-- Pilihan Metode Pembayaran -->
            <fieldset>
                <legend class="block text-xs font-semibold text-[#484D48] mb-2">Metode Pembayaran</legend>
                <div class="grid grid-cols-2 gap-2.5">
                    <label for="pay_tunai" class="cursor-pointer">
                        <input id="pay_tunai" type="radio" name="metode_pembayaran" value="tunai" checked onchange="togglePaymentMethod()" class="peer sr-only">
                        <div class="min-h-[44px] flex items-center justify-center py-2.5 px-3 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED] text-sm font-semibold text-[#1A1D1B] peer-checked:bg-[#1E221F] peer-checked:text-white peer-checked:border-[#1E221F] transition-colors">
                            Tunai
                        </div>
                    </label>
                    <label for="pay_qris" class="cursor-pointer">
                        <input id="pay_qris" type="radio" name="metode_pembayaran" value="qris" onchange="togglePaymentMethod()" class="peer sr-only">
                        <div class="min-h-[44px] flex items-center justify-center py-2.5 px-3 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED] text-sm font-semibold text-[#1A1D1B] peer-checked:bg-[#1E221F] peer-checked:text-white peer-checked:border-[#1E221F] transition-colors">
                            QRIS
                        </div>
                    </label>
                </div>
            </fieldset>

            <!-- Panel Pembayaran Tunai + Nominal Cepat POS -->
            <div id="tunaiPanel" class="space-y-3 bg-[#F2F1ED] p-3.5 rounded-xl border border-[#D8D5CB]">
                <div>
                    <label for="uangDiterima" class="block text-xs font-semibold text-[#484D48] mb-1">Uang Diterima (Rp)</label>
                    <input type="text" inputmode="numeric" id="uangDiterima" name="uang_diterima" oninput="calculateChange()"
                        placeholder="Masukkan nominal uang"
                        class="nominal-input w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] text-sm bg-white text-[#1A1D1B] placeholder-[#606660] font-mono-num">
                </div>
                <div class="grid grid-cols-4 gap-1.5">
                    <button type="button" onclick="setQuickCash('exact')" class="min-h-[36px] px-2 py-1 rounded-md bg-white border border-[#D8D5CB] hover:border-[#2D5A3F] text-[11px] font-semibold text-[#1A1D1B]">Uang Pas</button>
                    <button type="button" onclick="setQuickCash(20000)" class="min-h-[36px] px-2 py-1 rounded-md bg-white border border-[#D8D5CB] hover:border-[#2D5A3F] text-[11px] font-semibold text-[#1A1D1B] font-mono-num">20rb</button>
                    <button type="button" onclick="setQuickCash(50000)" class="min-h-[36px] px-2 py-1 rounded-md bg-white border border-[#D8D5CB] hover:border-[#2D5A3F] text-[11px] font-semibold text-[#1A1D1B] font-mono-num">50rb</button>
                    <button type="button" onclick="setQuickCash(100000)" class="min-h-[36px] px-2 py-1 rounded-md bg-white border border-[#D8D5CB] hover:border-[#2D5A3F] text-[11px] font-semibold text-[#1A1D1B] font-mono-num">100rb</button>
                </div>
                <div class="flex justify-between text-sm pt-1 border-t border-[#D8D5CB]">
                    <span class="text-[#484D48]">Kembalian</span>
                    <span id="kembalianDisplay" class="font-mono-num font-bold text-[#166534]">Rp 0</span>
                </div>
            </div>

            <!-- Panel QRIS Statis -->
            <div id="qrisPanel" class="hidden bg-[#F2F1ED] p-4 rounded-xl border border-[#D8D5CB] text-center space-y-2">
                <p class="text-xs font-semibold text-[#1A1D1B]">Scan QRIS Roots Coffee &amp; Space</p>
                <div class="w-44 h-44 mx-auto bg-white p-2 rounded-xl border border-[#D8D5CB] flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/qris-roots.jpg') }}" alt="QRIS Roots Coffee" width="160" height="160"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        class="w-full h-full object-contain">
                    <div class="hidden flex-col items-center justify-center text-xs text-[#484D48] p-2">
                        <span class="font-bold text-[#1A1D1B] mb-1">[QRIS STATIS]</span>
                        <span>Simpan gambar di public/images/qris-roots.jpg</span>
                    </div>
                </div>
                <p class="text-xs text-[#484D48]">Pastikan nominal transfer sesuai total tagihan sebelum menyelesaikan pembayaran.</p>
            </div>

            <button type="submit" id="btnSubmitOrder" disabled
                class="w-full min-h-[44px] bg-[#2D5A3F] disabled:bg-[#D8D5CB] disabled:text-[#484D48] hover:bg-[#21442F] text-white font-semibold py-3 rounded-lg text-sm transition-colors">
                Proses Pembayaran
            </button>
        </form>
    </aside>
</div>

<script>
    let cart = [];
    let selectedKategori = 'all';

    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function addToCart(id, nama, harga) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.jumlah += 1;
        } else {
            cart.push({ id, nama, harga, jumlah: 1 });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const index = cart.findIndex(item => item.id === id);
        if (index !== -1) {
            cart[index].jumlah += delta;
            if (cart[index].jumlah <= 0) {
                cart.splice(index, 1);
            }
        }
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cartItems');
        const hiddenInputs = document.getElementById('hiddenInputs');
        const btnSubmit = document.getElementById('btnSubmitOrder');

        container.innerHTML = '';
        hiddenInputs.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = '<p class="text-center text-sm text-[#484D48] py-8">Belum ada menu dipilih.</p>';
            document.getElementById('totalDisplay').textContent = 'Rp 0';
            btnSubmit.disabled = true;
            calculateChange();
            return;
        }

        let total = 0;

        cart.forEach((item, idx) => {
            const subtotal = item.harga * item.jumlah;
            total += subtotal;

            container.innerHTML += `
                <div class="flex items-center justify-between bg-[#F2F1ED] p-2.5 rounded-xl border border-[#D8D5CB] text-sm gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold text-[#1A1D1B] truncate">${item.nama}</p>
                        <p class="text-xs text-[#484D48] font-mono-num">${formatRupiah(item.harga)} x ${item.jumlah}</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" onclick="updateQty(${item.id}, -1)" aria-label="Kurangi jumlah ${item.nama}"
                            class="w-11 h-11 rounded-lg bg-[#EAE8E1] hover:bg-[#D8D5CB] text-[#1A1D1B] font-bold text-sm transition-colors">-</button>
                        <span class="w-6 text-center font-mono-num font-bold text-xs text-[#1A1D1B]">${item.jumlah}</span>
                        <button type="button" onclick="updateQty(${item.id}, 1)" aria-label="Tambah jumlah ${item.nama}"
                            class="w-11 h-11 rounded-lg bg-[#1E221F] hover:bg-[#313733] text-white font-bold text-sm transition-colors">+</button>
                    </div>
                </div>
            `;

            hiddenInputs.innerHTML += `
                <input type="hidden" name="items[${idx}][id_menu]" value="${item.id}">
                <input type="hidden" name="items[${idx}][jumlah]" value="${item.jumlah}">
            `;
        });

        document.getElementById('totalDisplay').textContent = formatRupiah(total);
        btnSubmit.disabled = false;
        calculateChange();
    }

    function getTotal() {
        return cart.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
    }

    function setQuickCash(amount) {
        const input = document.getElementById('uangDiterima');
        const numericVal = amount === 'exact' ? getTotal() : amount;
        input.value = formatNominalValue(numericVal);
        calculateChange();
    }

    function togglePaymentMethod() {
        const method = document.querySelector('input[name="metode_pembayaran"]:checked').value;
        const tunaiPanel = document.getElementById('tunaiPanel');
        const qrisPanel = document.getElementById('qrisPanel');

        if (method === 'tunai') {
            tunaiPanel.classList.remove('hidden');
            qrisPanel.classList.add('hidden');
        } else {
            tunaiPanel.classList.add('hidden');
            qrisPanel.classList.remove('hidden');
        }
    }

    function calculateChange() {
        const total = getTotal();
        const uang = parseNominalValue(document.getElementById('uangDiterima').value);
        const kembalian = uang - total;
        const display = document.getElementById('kembalianDisplay');

        if (uang === 0) {
            display.textContent = 'Rp 0';
            display.className = 'font-mono-num font-bold text-[#484D48]';
        } else if (kembalian < 0) {
            display.textContent = 'Kurang ' + formatRupiah(Math.abs(kembalian));
            display.className = 'font-mono-num font-bold text-[#B91C1C]';
        } else {
            display.textContent = formatRupiah(kembalian);
            display.className = 'font-mono-num font-bold text-[#166534]';
        }
    }

    function filterKategori(katId, btn) {
        selectedKategori = katId;
        document.querySelectorAll('.kategori-btn').forEach(b => {
            b.className = 'kategori-btn min-h-[44px] px-4 py-2 rounded-lg text-xs font-medium bg-[#EAE8E1] text-[#1A1D1B] hover:bg-[#D8D5CB] transition-colors';
        });
        btn.className = 'kategori-btn active min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold bg-[#1E221F] text-white transition-colors';
        applyMenuFilter();
    }

    document.getElementById('searchMenu').addEventListener('input', applyMenuFilter);

    function applyMenuFilter() {
        const query = document.getElementById('searchMenu').value.toLowerCase();
        const cards = document.querySelectorAll('.menu-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const matchKat = (selectedKategori === 'all' || card.dataset.kategori === selectedKategori);
            const matchName = card.dataset.nama.includes(query);
            const show = matchKat && matchName;
            card.style.display = show ? 'flex' : 'none';
            if (show) visibleCount++;
        });

        const noMatchEl = document.getElementById('noMenuMatch');
        if (noMatchEl && cards.length > 0) {
            noMatchEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function resetMenuFilter() {
        document.getElementById('searchMenu').value = '';
        const allBtn = document.querySelector('.kategori-btn');
        if (allBtn) filterKategori('all', allBtn);
    }
</script>
@endsection
