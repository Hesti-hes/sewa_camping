<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Camp Rent')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F7F4] text-ink antialiased">
    @php
        $navLinks = [
            [
                'label' => 'Dashboard',
                'route' => route('admin.dashboard'),
                'active' => request()->routeIs('admin.dashboard'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />',
            ],
            [
                'label' => 'Booking',
                'route' => route('admin.bookings.index'),
                'active' => request()->routeIs('admin.bookings.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />',
            ],
            [
                'label' => 'Barang',
                'route' => route('admin.items.index'),
                'active' => request()->routeIs('admin.items.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />',
            ],
            [
                'label' => 'Kategori',
                'route' => route('admin.categories.index'),
                'active' => request()->routeIs('admin.categories.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />',
            ],
        ];
    @endphp

    <div class="min-h-screen flex">
        {{-- Sidebar Kiri Tetap (Desktop) --}}
        <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 border-r border-black/[0.08] bg-white z-30">
            {{-- Brand --}}
            <div class="flex items-center gap-2.5 px-5 py-5 border-b border-black/[0.06]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-forest text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                        </svg>
                    </span>
                    <div class="leading-none">
                        <span class="block text-sm font-extrabold tracking-[-0.02em] text-ink">CAMP RENT</span>
                        <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">Admin Panel</span>
                    </div>
                </a>
            </div>

            {{-- Navigasi Utama --}}
            <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-[#8A918C]">Menu Utama</p>
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['route'] }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $link['active'] ? 'bg-forest text-white shadow-xs' : 'text-muted hover:bg-[#F4F3EE] hover:text-ink' }}"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            {!! $link['icon'] !!}
                        </svg>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Footer Sidebar: Profil, Lihat Katalog, Logout --}}
            <div class="border-t border-black/[0.06] p-3 space-y-2.5">
                <div class="rounded-xl bg-[#F7F7F4] px-3 py-2.5">
                    <p class="text-xs font-bold text-ink truncate">{{ auth()->user()?->name ?? 'Admin' }}</p>
                    <p class="text-[11px] text-muted truncate">{{ auth()->user()?->email ?? '' }}</p>
                </div>

                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener"
                    class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-black/10 bg-white px-3 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
                >
                    <span>Lihat Katalog</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-xl bg-ink px-3 py-2 text-xs font-semibold text-white hover:bg-black transition"
                    >
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            {{-- Header Mobile (hanya tampil < lg) --}}
            <header class="sticky top-0 z-30 lg:hidden bg-white border-b border-black/[0.08]">
                <div class="flex items-center justify-between px-4 py-3.5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-forest text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                            </svg>
                        </span>
                        <div class="leading-none">
                            <span class="block text-sm font-extrabold tracking-[-0.02em] text-ink">CAMP RENT</span>
                            <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">Admin Panel</span>
                        </div>
                    </a>

                    <button
                        type="button"
                        id="admin-mobile-menu-btn"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-black/10 bg-white p-2 text-ink hover:bg-[#F7F7F4] transition"
                    >
                        <svg id="admin-menu-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg id="admin-menu-icon-close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Dropdown Menu Mobile --}}
                <div id="admin-mobile-menu" class="hidden border-t border-black/[0.06] bg-white px-4 py-3 space-y-1">
                    @foreach ($navLinks as $link)
                        <a
                            href="{{ $link['route'] }}"
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ $link['active'] ? 'bg-forest text-white' : 'text-ink hover:bg-[#F4F3EE]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                {!! $link['icon'] !!}
                            </svg>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    @endforeach

                    <div class="pt-2.5 mt-2.5 border-t border-black/[0.06] flex items-center gap-2">
                        <a
                            href="{{ route('home') }}"
                            target="_blank"
                            rel="noopener"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl border border-black/10 bg-white px-3.5 py-2.5 text-xs font-semibold text-ink"
                        >
                            <span>Lihat Katalog</span>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="flex-1">
                            @csrf
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-xl bg-ink px-4 py-2.5 text-xs font-semibold text-white"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Konten Halaman Admin --}}
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                <div class="max-w-6xl mx-auto">
                    @include('partials.alerts')
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Modal Konfirmasi Custom Reusable untuk Seluruh Panel Admin --}}
    <div
        id="admin-confirm-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 px-4 backdrop-blur-[2px]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="admin-confirm-title"
    >
        <div class="w-full max-w-sm rounded-2xl border border-black/10 bg-white p-6 shadow-xl">
            <h3 id="admin-confirm-title" class="text-base font-extrabold text-ink">Konfirmasi</h3>
            <p id="admin-confirm-message" class="mt-2 text-sm leading-relaxed text-muted"></p>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    id="admin-confirm-cancel"
                    class="cursor-pointer rounded-full border border-black/15 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-[#F4F3EE] transition"
                >
                    Batal
                </button>
                <button
                    type="button"
                    id="admin-confirm-ok"
                    class="cursor-pointer rounded-full bg-forest px-5 py-2 text-xs font-bold text-white hover:bg-forest-dark transition"
                >
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('admin-confirm-modal');
            const titleEl = document.getElementById('admin-confirm-title');
            const msgEl = document.getElementById('admin-confirm-message');
            const cancelBtn = document.getElementById('admin-confirm-cancel');
            const okBtn = document.getElementById('admin-confirm-ok');
            let pendingForm = null;

            function closeModal() {
                pendingForm = null;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            function openModal(form) {
                pendingForm = form;
                titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi';
                msgEl.textContent = form.dataset.confirmMessage || 'Yakin ingin melanjutkan aksi ini?';
                okBtn.textContent = form.dataset.confirmButton || 'Ya, Lanjutkan';

                if (form.dataset.confirmVariant === 'danger') {
                    okBtn.className = 'cursor-pointer rounded-full bg-red-600 px-5 py-2 text-xs font-bold text-white hover:bg-red-700 transition';
                } else {
                    okBtn.className = 'cursor-pointer rounded-full bg-forest px-5 py-2 text-xs font-bold text-white hover:bg-forest-dark transition';
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            document.querySelectorAll('form[data-confirm-message]').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    if (form.dataset.confirmed === '1') return;
                    e.preventDefault();
                    openModal(form);
                });
            });

            cancelBtn.addEventListener('click', closeModal);
            okBtn.addEventListener('click', () => {
                if (!pendingForm) return;
                pendingForm.dataset.confirmed = '1';
                pendingForm.submit();
            });
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });

            // Toggle Hamburger Menu Mobile
            const menuBtn = document.getElementById('admin-mobile-menu-btn');
            const mobileMenu = document.getElementById('admin-mobile-menu');
            const iconOpen = document.getElementById('admin-menu-icon-open');
            const iconClose = document.getElementById('admin-menu-icon-close');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', String(!isHidden));
                    iconOpen.classList.toggle('hidden', !isHidden);
                    iconClose.classList.toggle('hidden', isHidden);
                });
            }
        })();
    </script>
</body>
</html>
