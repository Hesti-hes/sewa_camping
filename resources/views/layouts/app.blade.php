<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Camp Rent — Sewa Alat Camping')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-ink antialiased selection:bg-forest selection:text-white">
    @php
        $cart = session('cart', []);
        $cartCount = collect($cart)->sum('jumlah');
    @endphp

    {{-- Navbar Editorial Minimalis --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-black/[0.07]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-[minmax(0,1fr)_auto] sm:flex sm:items-center sm:justify-between gap-x-2 gap-y-2.5 sm:gap-4 py-3 sm:py-4">
                {{-- Brand Wordmark (selalu di kiri atas) --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 min-w-0 group sm:shrink-0">
                    <span class="inline-flex h-8 w-8 sm:h-9 sm:w-9 shrink-0 items-center justify-center rounded-full bg-forest text-white group-hover:bg-forest-dark transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                        </svg>
                    </span>
                    <div class="leading-none min-w-0">
                        <span class="block text-[15px] sm:text-[17px] font-extrabold tracking-[-0.03em] text-ink truncate">CAMP RENT</span>
                        <span class="mt-0.5 block text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.16em] text-muted truncate">Outdoor Equipment</span>
                    </div>
                </a>

                {{-- Navigasi & Keranjang (selalu sejajar di kanan atas pada semua HP) --}}
                <div class="flex items-center justify-end gap-2.5 sm:gap-5 shrink-0 sm:order-3">
                    <a
                        href="{{ route('home') }}#katalog"
                        class="hidden md:inline-block text-sm font-medium text-muted hover:text-ink transition"
                    >
                        Katalog
                    </a>

                    @auth
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="text-xs sm:text-sm font-semibold text-forest hover:underline transition whitespace-nowrap"
                        >
                            Admin
                        </a>
                    @endauth

                    <a
                        href="{{ route('cart.index') }}"
                        class="inline-flex items-center gap-1.5 sm:gap-2 rounded-full border border-black/10 bg-white px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold text-ink hover:border-forest hover:text-forest transition whitespace-nowrap"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        <span>Keranjang</span>
                        <span
                            id="navbar-cart-badge"
                            class="{{ $cartCount > 0 ? 'inline-flex' : 'hidden' }} min-w-5 h-5 items-center justify-center rounded-full bg-forest px-1.5 text-[11px] font-bold text-white tabular-nums"
                        >
                            {{ $cartCount }}
                        </span>
                    </a>
                </div>

                {{-- Search Bar (baris 2 full-width di HP, tengah di Desktop) --}}
                <form action="{{ route('home') }}#katalog" method="GET" class="col-span-2 sm:flex-1 sm:max-w-md sm:order-2">
                    <div class="relative flex items-center">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.64 5.64a7.5 7.5 0 0 0 10.61 10.61Z" />
                            </svg>
                        </span>
                        <input
                            type="text"
                            name="cari"
                            value="{{ request('cari') }}"
                            placeholder="Cari tenda, tas, carrier, kompor..."
                            class="w-full rounded-full border border-transparent bg-[#F4F3EE] py-2 sm:py-2.5 pl-10 {{ request('cari') ? 'pr-24' : 'pr-16' }} text-sm text-ink placeholder:text-[#8A918C] focus:border-forest/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/15 transition"
                        >
                        @if (request('cari'))
                            <a
                                href="{{ route('home') }}#katalog"
                                title="Hapus pencarian"
                                class="absolute right-14 inline-flex h-6 w-6 items-center justify-center rounded-full text-muted hover:bg-black/5 hover:text-ink transition"
                            >
                                &times;
                            </a>
                        @endif
                        <button
                            type="submit"
                            class="absolute right-1.5 cursor-pointer rounded-full bg-forest px-3 py-1.5 text-xs font-semibold text-white hover:bg-forest-dark transition"
                        >
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1">
        @include('partials.alerts')
        @yield('content')
    </main>

    {{-- Footer Minimalis 1 Baris --}}
    <footer class="mt-20 border-t border-black/[0.08] bg-[#FAFAF8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 shrink-0">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-forest text-white">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                            </svg>
                        </span>
                        <span class="text-sm font-extrabold tracking-[-0.02em] text-ink">CAMP RENT</span>
                    </a>
                    <span class="hidden sm:inline-block h-4 w-px bg-black/15"></span>
                    <p class="text-xs text-muted">
                        Buka setiap hari <strong class="font-semibold text-ink">08.00 – 21.00</strong> | Pembayaran di toko saat pengambilan
                    </p>
                </div>

                <p class="text-xs text-[#8A918C] shrink-0">
                    &copy; {{ date('Y') }} Camp Rent
                </p>
            </div>
        </div>
    </footer>
    {{-- Wadah Toast Dinamis (untuk aksi tanpa reload seperti + Keranjang) --}}
    <div id="dynamic-toast-root" class="fixed top-20 right-4 sm:right-6 z-50 flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2.5 pointer-events-none"></div>

    <script>
        (function () {
            // 1. Pertahankan posisi scroll untuk form biasa yang butuh reload
            const key = 'camp_rent_scroll_y';
            const saved = sessionStorage.getItem(key);
            if (saved !== null) {
                sessionStorage.removeItem(key);
                const y = parseInt(saved, 10);
                if (!Number.isNaN(y)) {
                    window.scrollTo({ top: y, left: 0, behavior: 'instant' });
                }
            }

            document.querySelectorAll('form[data-preserve-scroll]').forEach((form) => {
                form.addEventListener('submit', () => {
                    sessionStorage.setItem(key, String(window.scrollY));
                });
            });

            // 2. Helper tampilkan toast melayang tanpa reload
            const toastRoot = document.getElementById('dynamic-toast-root');
            function showToast(message, type = 'success') {
                if (!toastRoot) return;
                const isError = type === 'error';
                const el = document.createElement('div');
                el.className = 'pointer-events-auto flex items-center justify-between gap-3 rounded-2xl border bg-white px-4 py-3.5 text-sm font-medium shadow-lg shadow-black/10 transition duration-300 '
                    + (isError ? 'border-red-200 text-red-900' : 'border-emerald-200 text-ink');
                el.setAttribute('role', 'alert');

                const iconBg = isError ? 'bg-red-600' : 'bg-emerald-600';
                const iconPath = isError
                    ? '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008" />'
                    : '<path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />';

                el.innerHTML = `
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full ${iconBg} text-white">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">${iconPath}</svg>
                        </span>
                        <span class="leading-snug"></span>
                    </div>
                    <button type="button" aria-label="Tutup notifikasi" class="cursor-pointer rounded-full p-1 text-muted hover:bg-black/5 hover:text-ink transition shrink-0">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                `;
                el.querySelector('span.leading-snug').textContent = message;

                const dismiss = () => {
                    if (el.dataset.dismissed) return;
                    el.dataset.dismissed = '1';
                    el.classList.add('opacity-0', 'translate-x-2');
                    setTimeout(() => el.remove(), 300);
                };

                el.querySelector('button').addEventListener('click', dismiss);
                toastRoot.appendChild(el);

                if (!isError) {
                    setTimeout(dismiss, 3500);
                }
            }
            window.showCampToast = showToast;

            // 3. Intercept tombol + Keranjang agar tanpa kedipan reload
            const cartBadge = document.getElementById('navbar-cart-badge');
            document.querySelectorAll('form[data-ajax-cart]').forEach((form) => {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.disabled = true;

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: new FormData(form),
                        });
                        const data = await res.json();

                        if (res.ok) {
                            if (cartBadge && typeof data.cart_count === 'number') {
                                cartBadge.textContent = data.cart_count;
                                cartBadge.classList.remove('hidden');
                                cartBadge.classList.add('inline-flex');
                            }
                            showToast(data.message || 'Ditambahkan ke keranjang.', 'success');
                        } else {
                            showToast(data.message || 'Gagal menambahkan ke keranjang.', 'error');
                        }
                    } catch (err) {
                        form.submit();
                    } finally {
                        if (submitBtn) submitBtn.disabled = false;
                    }
                });
            });
        })();
    </script>
</body>
</html>
