@extends('layouts.app')

@section('title', 'Keranjang Sewa — Camp Rent')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-black/[0.08] pb-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-forest">Langkah 1 dari 2</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink">Keranjang Sewa</h1>
            </div>
            <a
                href="{{ route('home') }}#katalog"
                class="inline-flex items-center gap-1.5 self-start sm:self-auto rounded-full border border-black/10 bg-white px-4 py-2 text-xs font-semibold text-ink hover:border-forest hover:text-forest transition"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Lanjut Pilih Barang</span>
            </a>
        </div>

        @if (empty($cartItems))
            <div class="rounded-2xl border border-warm-border bg-cream/55 px-6 py-16 text-center">
                <p class="text-lg font-bold text-ink">Keranjang sewa masih kosong</p>
                <p class="mt-1.5 text-sm text-muted">Pilih minimal satu perlengkapan dari katalog untuk memulai booking.</p>
                <a
                    href="{{ route('home') }}#katalog"
                    class="mt-6 inline-flex rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white hover:bg-forest-dark transition"
                >
                    Jelajahi Katalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Daftar Item --}}
                <div class="lg:col-span-8 divide-y divide-black/[0.08] border-t border-b border-black/[0.08]">
                    @foreach ($cartItems as $entry)
                        @php($item = $entry['item'])
                        <div
                            class="py-5 flex flex-col sm:flex-row items-start sm:items-center gap-5"
                            data-cart-row
                            data-update-url="{{ route('cart.update', $item) }}"
                            data-qty="{{ $entry['jumlah'] }}"
                            data-stok="{{ $item->stok }}"
                        >
                            {{-- Foto --}}
                            <a href="{{ route('items.show', $item) }}" class="h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-sand">
                                @if ($item->foto)
                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->nama }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[#A3A198]">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20Zm9-7v7" />
                                        </svg>
                                    </div>
                                @endif
                            </a>

                            {{-- Detail & Stepper Instan Tanpa Reload --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                    {{ $item->category?->nama ?? '-' }}
                                </p>
                                <a href="{{ route('items.show', $item) }}" class="mt-0.5 block text-base font-bold text-ink hover:text-forest transition">
                                    {{ $item->nama }}
                                </a>
                                <p class="mt-1 text-xs text-muted tabular-nums">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }} / hari &bull; Tersedia {{ $item->stok }} unit
                                </p>

                                <div class="mt-3.5 flex items-center gap-3">
                                    <div class="inline-flex items-center rounded-full border border-black/15 bg-white p-0.5">
                                        <button
                                            type="button"
                                            data-step-dec
                                            aria-label="Kurangi jumlah"
                                            class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-sm font-bold text-ink hover:bg-[#F4F3EE] transition"
                                        >
                                            &minus;
                                        </button>

                                        <span data-qty-display class="min-w-8 text-center text-xs font-bold text-ink tabular-nums">
                                            {{ $entry['jumlah'] }}
                                        </span>

                                        <button
                                            type="button"
                                            data-step-inc
                                            @disabled($entry['jumlah'] >= $item->stok)
                                            aria-label="Tambah jumlah"
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full text-sm font-bold transition {{ $entry['jumlah'] >= $item->stok ? 'cursor-not-allowed text-black/25' : 'cursor-pointer text-ink hover:bg-[#F4F3EE]' }}"
                                        >
                                            +
                                        </button>
                                    </div>

                                    {{-- Form hapus tersembunyi untuk dipakai modal konfirmasi --}}
                                    <form
                                        action="{{ route('cart.remove', $item) }}"
                                        method="POST"
                                        class="hidden"
                                        data-remove-form
                                        data-item-name="{{ $item->nama }}"
                                    >
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </div>

                            {{-- Subtotal --}}
                            <div class="sm:text-right shrink-0">
                                <p class="text-[11px] font-medium text-muted">Subtotal / hari</p>
                                <p data-item-subtotal class="mt-0.5 text-base font-extrabold text-ink tabular-nums">
                                    Rp{{ number_format($entry['subtotal_per_hari'], 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Ringkasan Editorial --}}
                <aside class="lg:col-span-4 rounded-2xl border border-warm-border bg-cream/70 p-6">
                    <h2 class="text-base font-extrabold text-ink">Ringkasan Sewa</h2>

                    <div class="mt-5 space-y-2.5 border-b border-warm-border pb-4 text-sm">
                        <div class="flex justify-between text-muted">
                            <span>Jenis perlengkapan</span>
                            <span class="font-semibold text-ink tabular-nums">{{ count($cartItems) }} item</span>
                        </div>
                        <div class="flex justify-between text-muted">
                            <span>Total unit</span>
                            <span id="summary-total-unit" class="font-semibold text-ink tabular-nums">{{ collect($cartItems)->sum('jumlah') }} unit</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-baseline justify-between">
                        <span class="text-sm font-bold text-ink">Estimasi / hari</span>
                        <span id="summary-total-harga" class="text-2xl font-extrabold text-forest tabular-nums">
                            Rp{{ number_format($totalPerHari, 0, ',', '.') }}
                        </span>
                    </div>

                    <p class="mt-2.5 text-xs leading-relaxed text-muted">
                        Total akhir akan dihitung otomatis sesuai tanggal ambil &amp; tanggal kembali pada tahap booking.
                    </p>

                    <a
                        href="{{ route('booking.create') }}"
                        class="mt-6 block w-full rounded-full bg-forest px-5 py-3.5 text-center text-sm font-bold text-white hover:bg-forest-dark transition"
                    >
                        Lanjut ke Form Booking &rarr;
                    </a>
                </aside>
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus Custom --}}
    <div
        id="remove-confirm-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 px-4 backdrop-blur-[2px]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="remove-modal-title"
    >
        <div class="w-full max-w-sm rounded-2xl border border-warm-border bg-white p-6 shadow-xl">
            <h3 id="remove-modal-title" class="text-base font-extrabold text-ink">
                Hapus dari Keranjang?
            </h3>
            <p class="mt-2 text-sm leading-relaxed text-muted">
                Yakin ingin menghapus <strong id="remove-modal-item-name" class="font-semibold text-ink"></strong> dari keranjang sewa Anda?
            </p>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    id="remove-modal-cancel"
                    class="cursor-pointer rounded-full border border-black/15 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-[#F4F3EE] transition"
                >
                    Batal
                </button>
                <button
                    type="button"
                    id="remove-modal-confirm"
                    class="cursor-pointer rounded-full bg-red-600 px-5 py-2 text-xs font-bold text-white hover:bg-red-700 transition"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const csrfToken = @json(csrf_token());
            const modal = document.getElementById('remove-confirm-modal');
            const itemNameEl = document.getElementById('remove-modal-item-name');
            const btnCancel = document.getElementById('remove-modal-cancel');
            const btnConfirm = document.getElementById('remove-modal-confirm');
            const summaryUnitEl = document.getElementById('summary-total-unit');
            const summaryHargaEl = document.getElementById('summary-total-harga');
            const navbarBadge = document.getElementById('navbar-cart-badge');
            let pendingRemoveForm = null;

            function formatRp(num) {
                return 'Rp' + Number(num).toLocaleString('id-ID');
            }

            function openModal(form) {
                pendingRemoveForm = form;
                itemNameEl.textContent = form.dataset.itemName || 'barang ini';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                pendingRemoveForm = null;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            btnCancel.addEventListener('click', closeModal);
            btnConfirm.addEventListener('click', () => {
                if (pendingRemoveForm) pendingRemoveForm.submit();
            });
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });

            document.querySelectorAll('[data-cart-row]').forEach((row) => {
                const decBtn = row.querySelector('[data-step-dec]');
                const incBtn = row.querySelector('[data-step-inc]');
                const qtyEl = row.querySelector('[data-qty-display]');
                const subtotalEl = row.querySelector('[data-item-subtotal]');
                const removeForm = row.querySelector('[data-remove-form]');
                const updateUrl = row.dataset.updateUrl;
                let busy = false;

                function syncButtons(qty, stok) {
                    row.dataset.qty = String(qty);
                    row.dataset.stok = String(stok);
                    qtyEl.textContent = String(qty);

                    if (qty >= stok) {
                        incBtn.disabled = true;
                        incBtn.classList.remove('cursor-pointer', 'text-ink', 'hover:bg-[#F4F3EE]');
                        incBtn.classList.add('cursor-not-allowed', 'text-black/25');
                    } else {
                        incBtn.disabled = false;
                        incBtn.classList.remove('cursor-not-allowed', 'text-black/25');
                        incBtn.classList.add('cursor-pointer', 'text-ink', 'hover:bg-[#F4F3EE]');
                    }
                }

                async function updateQuantity(targetQty) {
                    if (busy) return;
                    busy = true;
                    decBtn.disabled = true;
                    incBtn.disabled = true;

                    try {
                        const body = new FormData();
                        body.append('_token', csrfToken);
                        body.append('_method', 'PATCH');
                        body.append('jumlah', String(targetQty));

                        const res = await fetch(updateUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body,
                        });
                        const data = await res.json();

                        if (res.ok) {
                            syncButtons(data.jumlah, data.stok);
                            if (subtotalEl) subtotalEl.textContent = formatRp(data.subtotal_per_hari);
                            if (summaryUnitEl) summaryUnitEl.textContent = data.total_unit + ' unit';
                            if (summaryHargaEl) summaryHargaEl.textContent = formatRp(data.total_per_hari);
                            if (navbarBadge) {
                                navbarBadge.textContent = data.total_unit;
                                navbarBadge.classList.toggle('hidden', data.total_unit <= 0);
                                navbarBadge.classList.toggle('inline-flex', data.total_unit > 0);
                            }
                        } else {
                            if (window.showCampToast) {
                                window.showCampToast(data.message || 'Gagal memperbarui jumlah.', 'error');
                            }
                            if (data.removed) {
                                window.location.reload();
                            }
                        }
                    } catch (err) {
                        window.location.reload();
                    } finally {
                        busy = false;
                        decBtn.disabled = false;
                        syncButtons(parseInt(row.dataset.qty, 10), parseInt(row.dataset.stok, 10));
                    }
                }

                decBtn.addEventListener('click', () => {
                    const currentQty = parseInt(row.dataset.qty, 10);
                    if (currentQty <= 1) {
                        if (removeForm) openModal(removeForm);
                    } else {
                        updateQuantity(currentQty - 1);
                    }
                });

                incBtn.addEventListener('click', () => {
                    const currentQty = parseInt(row.dataset.qty, 10);
                    const stok = parseInt(row.dataset.stok, 10);
                    if (currentQty < stok) {
                        updateQuantity(currentQty + 1);
                    }
                });
            });
        })();
    </script>
@endsection
