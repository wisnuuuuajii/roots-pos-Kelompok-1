<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS') - Roots Coffee &amp; Space</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/roots-ui.css') }}">
</head>
<body class="bg-[#F2F1ED] text-[#1A1D1B] min-h-screen flex overflow-x-hidden">

    <!-- Backdrop Mobile Sidebar -->
    <div id="sidebarBackdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden" aria-hidden="true"></div>

    <!-- Left Sidebar (Basalt Charcoal — Selaras dengan Logo Roots) -->
    <aside id="appSidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1E221F] text-white flex flex-col justify-between h-screen -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 shrink-0 transition-transform duration-150 border-r border-white/10">
        <div class="flex flex-col flex-1 min-h-0">
            <!-- Brand Logo & Title -->
            <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-lg bg-white p-0.5 shrink-0 overflow-hidden flex items-center justify-center">
                        <img src="{{ asset('images/logo-roots.jpg') }}" alt="Logo Roots Coffee" width="44" height="44" class="w-full h-full object-cover scale-110">
                    </div>
                    <div class="min-w-0">
                        <p class="font-display text-base font-bold tracking-tight leading-tight truncate">Roots Coffee</p>
                        <p class="text-xs text-[#CFD4CE] mt-0.5 truncate">&amp; Space POS</p>
                    </div>
                </div>
                <button type="button" onclick="toggleSidebar(false)" aria-label="Tutup menu navigasi"
                    class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-white hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav aria-label="Navigasi Utama" class="p-3.5 space-y-1 text-sm flex-1 overflow-y-auto">
                @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                    <p class="px-3 pb-1.5 pt-1 text-[11px] font-semibold uppercase tracking-wider text-[#CFD4CE]">
                        {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin Workspace' }}
                    </p>
                    <a href="{{ route('admin.users.index') }}"
                       @if(request()->routeIs('admin.users.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <span>Kelola Pengguna</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'owner')
                    <p class="px-3 pb-1.5 pt-1 text-[11px] font-semibold uppercase tracking-wider text-[#CFD4CE]">
                        Manajemen Kafe
                    </p>
                    <a href="{{ route('owner.dashboard') }}"
                       @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('owner.dashboard') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('owner.menu.index') }}"
                       @if(request()->routeIs('owner.menu.*') || request()->routeIs('owner.kategori.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('owner.menu.*') || request()->routeIs('owner.kategori.*') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                        <span>Menu &amp; Kategori</span>
                    </a>

                    <a href="{{ route('owner.pengeluaran.index') }}"
                       @if(request()->routeIs('owner.pengeluaran.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('owner.pengeluaran.*') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                        <span>Pengeluaran</span>
                    </a>

                    <a href="{{ route('owner.laporan.index') }}"
                       @if(request()->routeIs('owner.laporan.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('owner.laporan.*') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        <span>Laporan &amp; Riwayat</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'kasir')
                    <p class="px-3 pb-1.5 pt-1 text-[11px] font-semibold uppercase tracking-wider text-[#CFD4CE]">
                        Operasional Kasir
                    </p>
                    <a href="{{ route('kasir.pos') }}"
                       @if(request()->routeIs('kasir.pos')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('kasir.pos') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span>Terminal POS</span>
                    </a>

                    <a href="{{ route('kasir.riwayat') }}"
                       @if(request()->routeIs('kasir.riwayat')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg transition-colors {{ request()->routeIs('kasir.riwayat') ? 'bg-[#2D5A3F] text-white font-semibold border-l-4 border-white' : 'text-[#CFD4CE] hover:text-white hover:bg-white/10' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Riwayat Transaksi</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Info Akun & Logout -->
        <div class="p-4 border-t border-white/10 shrink-0">
            <div class="mb-3 px-1.5 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-[#2D5A3F] text-white flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-[#CFD4CE] capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" onsubmit="setSubmittingState(this, 'Keluar...')">
                @csrf
                <button type="submit"
                    class="w-full min-h-[44px] flex items-center justify-center gap-2 bg-white/10 hover:bg-[#B91C1C] text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-colors border border-white/10">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Page Title Bar -->
        <header class="bg-white border-b border-[#D8D5CB] px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-3 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="mobileMenuBtn" onclick="toggleSidebar(true)"
                    aria-expanded="false" aria-controls="appSidebar" aria-label="Buka menu navigasi"
                    class="lg:hidden min-h-[44px] px-3 inline-flex items-center gap-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED] text-[#1A1D1B] text-sm font-semibold hover:bg-[#EAE8E1]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <span>Menu</span>
                </button>
                <h1 class="font-display text-base sm:text-lg font-bold text-[#1A1D1B] truncate">@yield('header')</h1>
            </div>
            <span class="text-xs font-medium text-[#484D48] shrink-0 hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 flex-1">
            @if(session('success'))
                <div role="status" class="mb-5 bg-[#ECFDF5] border border-[#A7F3D0] text-[#166534] px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-5 bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const btn = document.getElementById('mobileMenuBtn');
            if (!sidebar || !backdrop) return;

            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'true');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                if (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                    if (window.innerWidth < 1024) btn.focus();
                }
            }
        }

        function setSubmittingState(form, loadingLabel) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.disabled) return;
            submitBtn.disabled = true;
            if (loadingLabel) {
                submitBtn.dataset.originalText = submitBtn.textContent.trim();
                submitBtn.textContent = loadingLabel;
            }
        }

        function toggleActionMenu(triggerBtn) {
            const wrapper = triggerBtn.closest('.action-menu-wrapper');
            const menu = wrapper.querySelector('.action-menu-dropdown');
            const isOpen = !menu.classList.contains('hidden');

            closeAllActionMenus();

            if (!isOpen) {
                menu.classList.remove('hidden');
                triggerBtn.setAttribute('aria-expanded', 'true');
            }
        }

        function closeAllActionMenus() {
            document.querySelectorAll('.action-menu-dropdown').forEach(m => m.classList.add('hidden'));
            document.querySelectorAll('.action-menu-trigger').forEach(b => b.setAttribute('aria-expanded', 'false'));
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.action-menu-wrapper')) {
                closeAllActionMenus();
            }
        });

        function parseNominalValue(val) {
            const digits = String(val || '').replace(/\D/g, '');
            return digits === '' ? 0 : parseInt(digits, 10);
        }

        function formatNominalValue(val) {
            const digits = String(val || '').replace(/\D/g, '');
            if (digits === '') return '';
            return parseInt(digits, 10).toLocaleString('id-ID');
        }

        document.addEventListener('input', function (e) {
            if (e.target.classList && e.target.classList.contains('nominal-input')) {
                e.target.value = formatNominalValue(e.target.value);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllActionMenus();
                const sidebar = document.getElementById('appSidebar');
                if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                    toggleSidebar(false);
                }
                if (typeof window.closeActiveModals === 'function') {
                    window.closeActiveModals();
                }
            }
        });
    </script>
</body>
</html>
