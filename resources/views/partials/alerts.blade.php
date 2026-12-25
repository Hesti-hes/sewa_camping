@if (session('success') || session('error'))
    <div class="fixed top-20 right-4 sm:right-6 z-50 flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2.5 pointer-events-none">
        @if (session('success'))
            <div
                data-alert="success"
                class="pointer-events-auto flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-white px-4 py-3.5 text-sm font-medium text-ink shadow-lg shadow-black/10 transition duration-300"
                role="alert"
            >
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    <span class="leading-snug">{{ session('success') }}</span>
                </div>
                <button
                    type="button"
                    data-alert-close
                    aria-label="Tutup notifikasi"
                    class="cursor-pointer rounded-full p-1 text-muted hover:bg-black/5 hover:text-ink transition shrink-0"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div
                data-alert="error"
                class="pointer-events-auto flex items-center justify-between gap-3 rounded-2xl border border-red-200 bg-white px-4 py-3.5 text-sm font-medium text-red-900 shadow-lg shadow-black/10 transition duration-300"
                role="alert"
            >
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-white">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008" />
                        </svg>
                    </span>
                    <span class="leading-snug">{{ session('error') }}</span>
                </div>
                <button
                    type="button"
                    data-alert-close
                    aria-label="Tutup notifikasi"
                    class="cursor-pointer rounded-full p-1 text-red-700 hover:bg-red-50 hover:text-red-950 transition shrink-0"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
    </div>

    <script>
        (function () {
            function dismissAlert(el) {
                if (!el || el.dataset.dismissed) return;
                el.dataset.dismissed = '1';
                el.classList.add('opacity-0', 'translate-x-2');
                setTimeout(() => el.remove(), 300);
            }

            document.querySelectorAll('[data-alert-close]').forEach((btn) => {
                btn.addEventListener('click', () => dismissAlert(btn.closest('[data-alert]')));
            });

            document.querySelectorAll('[data-alert="success"]').forEach((el) => {
                setTimeout(() => dismissAlert(el), 3500);
            });
        })();
    </script>
@endif
