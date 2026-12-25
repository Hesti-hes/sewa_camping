<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Camp Rent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-ink antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Kolom Kiri: Visual Outdoor --}}
        <div class="relative hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-between overflow-hidden bg-forest-dark p-12 text-white">
            <img
                src="{{ asset('images/hero-camping.jpg') }}"
                alt="Camp Rent Outdoor"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-[#0D1A14]/90 via-[#0D1A14]/45 to-[#0D1A14]/30"></div>

            <a href="{{ route('home') }}" class="relative z-10 inline-flex items-center gap-2.5 self-start">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white text-forest">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                    </svg>
                </span>
                <span class="text-base font-extrabold tracking-[-0.02em] text-white">CAMP RENT</span>
            </a>

            <div class="relative z-10 max-w-md">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/75">Panel Kasir &amp; Inventaris</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.025em] leading-tight">
                    Kelola Katalog, Stok, dan Booking dalam Satu Tempat.
                </h2>
                <p class="mt-3 text-sm text-white/80 leading-relaxed">
                    Verifikasi kode booking pelanggan, perbarui status pengambilan maupun pengembalian barang, dan pantau ketersediaan alat secara akurat.
                </p>
            </div>
        </div>

        {{-- Kolom Kanan: Form Login --}}
        <div class="lg:col-span-6 xl:col-span-5 flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-sm">
                <div class="mb-8">
                    <a href="{{ route('home') }}" class="inline-flex lg:hidden items-center gap-2 mb-6">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-forest text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                            </svg>
                        </span>
                        <span class="text-base font-extrabold tracking-[-0.02em] text-ink">CAMP RENT</span>
                    </a>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-forest">Akses Admin</p>
                    <h1 class="mt-1.5 text-2xl font-extrabold tracking-[-0.025em] text-ink">Masuk ke Panel Admin</h1>
                    <p class="mt-1.5 text-sm text-muted">Gunakan akun admin atau kasir yang terdaftar.</p>
                </div>

                @include('partials.alerts')

                <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-black/15 bg-white px-4 py-3 text-sm text-ink placeholder:text-[#9CA3AF] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Password</label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border border-black/15 bg-white py-3 pl-4 pr-11 text-sm text-ink placeholder:text-[#9CA3AF] focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                            >
                            <button
                                type="button"
                                id="toggle-password"
                                aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-2.5 inline-flex cursor-pointer items-center justify-center rounded-lg px-2 text-muted hover:text-ink transition"
                            >
                                {{-- Ikon Mata Terbuka (tampilkan) --}}
                                <svg id="icon-eye-open" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                {{-- Ikon Mata Tertutup (sembunyikan) --}}
                                <svg id="icon-eye-closed" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-muted">
                        <input type="checkbox" name="remember" class="rounded border-black/20 text-forest focus:ring-forest">
                        <span>Ingat sesi login</span>
                    </label>

                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-full bg-forest px-5 py-3 text-sm font-bold text-white hover:bg-forest-dark transition"
                    >
                        Masuk
                    </button>
                </form>

                <p class="mt-8 text-xs text-muted">
                    <a href="{{ route('home') }}" class="font-semibold text-forest hover:underline">&larr; Kembali ke Katalog Publik</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('icon-eye-open');
            const eyeClosed = document.getElementById('icon-eye-closed');

            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>
</html>
