<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Roots Coffee &amp; Space POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/roots-ui.css') }}">
</head>
<body class="bg-[#F2F1ED] text-[#1A1D1B] min-h-screen flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-4xl bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Panel Kiri: Identitas Outdoor Stone & Nature -->
        <section aria-label="Identitas Brand" class="md:col-span-5 bg-[#1E221F] text-white p-8 sm:p-10 flex flex-col justify-between gap-8">
            <div>
                <div class="w-16 h-16 rounded-xl bg-white p-1 overflow-hidden flex items-center justify-center mb-6">
                    <img src="{{ asset('images/logo-roots.jpg') }}" alt="Logo Roots Coffee" width="64" height="64" class="w-full h-full object-cover scale-110">
                </div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#CFD4CE]">Point of Sale</p>
                <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight mt-2 leading-tight">
                    Roots Coffee &amp; Space
                </h1>
                <p class="text-sm text-[#CFD4CE] mt-3 leading-relaxed">
                    Sistem kasir, katalog menu, dan pencatatan keuangan operasional kafe.
                </p>
            </div>

            <div class="pt-6 border-t border-white/10 text-xs text-[#CFD4CE]">
                Gunakan akun Kasir, Owner, atau Admin yang telah terdaftar.
            </div>
        </section>

        <!-- Panel Kanan: Form Masuk -->
        <section aria-label="Formulir Masuk" class="md:col-span-7 p-8 sm:p-10 bg-white flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="font-display text-xl font-bold text-[#1A1D1B]">Masuk ke Sistem</h2>
                <p class="text-sm text-[#484D48] mt-1">Masukkan email dan kata sandi akun Anda.</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] px-4 py-3 rounded-lg text-sm mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4" onsubmit="const b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...';">
                @csrf
                <div>
                    <label for="login_email" class="block text-sm font-medium text-[#1A1D1B] mb-1.5">Email</label>
                    <input id="login_email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="nama@rootscoffee.com"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660] focus:bg-white">
                </div>

                <div>
                    <label for="login_password" class="block text-sm font-medium text-[#1A1D1B] mb-1.5">Password</label>
                    <input id="login_password" type="password" name="password" required
                        placeholder="Masukkan password Anda"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B] placeholder-[#606660] focus:bg-white">
                </div>

                <button type="submit"
                    class="w-full min-h-[44px] bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors mt-2">
                    Masuk ke Sistem
                </button>
            </form>
        </section>
    </main>
</body>
</html>
