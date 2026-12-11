@props([
    'pendingOrdersCount' => 3,
])

@php
    $pengajuanOpen = request()->routeIs('admin.pengajuan.*');
    $vendorGunungOpen = request()->routeIs('admin.gunung.*');
    $laporanOpen = request()->routeIs('admin.laporan.*');

    $topLinkClass = fn(bool $active) => $active
        ? 'flex w-full items-center gap-3 rounded-xl bg-[#0b8f3c] px-3.5 py-2.5 text-left text-sm font-semibold text-white shadow-sm transition'
        : 'flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-50/90 transition hover:bg-white/10 hover:text-white';

    $subLinkClass = fn(bool $active) => $active
        ? 'flex w-full items-center justify-between gap-2 rounded-xl bg-[#0b8f3c] px-3 py-2 text-left text-[13px] font-semibold text-white shadow-sm transition'
        : 'flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[13px] font-medium text-emerald-50/85 transition hover:bg-white/10 hover:text-white';
@endphp

{{-- Backdrop gelap saat sidebar terbuka di layar mobile/tablet --}}
<div id="hikemate-sidebar-backdrop"
    class="fixed inset-0 z-30 hidden bg-black/50 backdrop-blur-[1px] transition-opacity lg:hidden" aria-hidden="true">
</div>

<aside id="hikemate-sidebar" data-open="true"
    class="fixed inset-y-0 left-0 z-40 flex w-72 shrink-0 flex-col justify-between overflow-y-auto bg-gradient-to-b from-[#042f1a] via-[#052a18] to-[#031f12] text-white transition-all duration-300 ease-in-out select-none lg:static lg:min-h-screen">


    <div class="relative z-10 flex flex-col px-4 py-5">
        {{-- Brand --}}
        <div class="mb-6 flex items-center justify-between gap-2 px-1">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#facc15] text-[#052a18] shadow-md">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 17 5-8 4 6 3-4 6 6" />
                        <path d="M3 20h18" />
                    </svg>
                </div>
                <div class="truncate leading-tight">
                    <div class="text-xl font-extrabold tracking-tight">
                        <span class="text-white">Hike</span><span class="text-[#facc15]">Mate</span>
                    </div>
                    <div class="text-[10px] font-semibold tracking-[0.14em] text-emerald-100/75 uppercase">
                        Store &amp; Directory
                    </div>
                </div>
            </a>
        </div>

        <nav class="space-y-1" aria-label="Navigasi Admin">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}" class="{{ $topLinkClass(request()->routeIs('admin.dashboard')) }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3 3 10.5h2.5V20h5v-5.5h3V20h5v-9.5H21L12 3Z" />
                </svg>
                <span class="flex-1">Dashboard</span>
            </a>

            {{-- Pengajuan & Penyewaan --}}
            <div data-accordion-group>
                <button type="button" data-accordion-trigger aria-expanded="{{ $pengajuanOpen ? 'true' : 'false' }}"
                    class="{{ $topLinkClass(false) }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10 12 3l9 7" />
                        <path d="M5 10v10h14V10" />
                        <path d="M9 20v-6h6v6" />
                    </svg>
                    <span class="flex-1 leading-snug">Pengajuan &amp; Penyewaan</span>
                    <svg data-accordion-chevron
                        class="h-4 w-4 shrink-0 transition-transform duration-200 {{ $pengajuanOpen ? 'rotate-180' : '' }}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div data-accordion-panel
                    class="mt-1 ml-3.5 space-y-1 border-l border-white/15 pl-3 {{ $pengajuanOpen ? '' : 'hidden' }}">
                    <a href="{{ route('admin.pengajuanpesanan') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.pengajuan.pesanan')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Pengajuan Pesanan</span>
                        </span>
                        @if ($pendingOrdersCount > 0)
                            <span
                                class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">
                                {{ $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.penyewaanaktif') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.pengajuan.aktif')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Penyewaan Aktif</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.pengembalian') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.pengajuan.pengembalian')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Pengembalian</span>
                        </span>
                    </a>
                </div>
            </div>

            {{-- Katalog & Inventaris --}}
            <a href="{{ route('admin.katalog.inventaris') }}"
                class="{{ $topLinkClass(request()->routeIs('admin.katalog.inventaris')) }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 7h16l-1.5 13h-13L4 7Z" />
                    <path d="M9 7V5a3 3 0 0 1 6 0v2" />
                </svg>
                <span class="flex-1">Katalog &amp; Inventaris</span>
            </a>

            {{-- Vendor & Destinasi Gunung --}}
            <div data-accordion-group>
                <button type="button" data-accordion-trigger
                    aria-expanded="{{ $vendorGunungOpen ? 'true' : 'false' }}" class="{{ $topLinkClass(false) }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 19 7-13 4 7 2-3 5 9H3Z" />
                    </svg>
                    <span class="flex-1 leading-snug">Vendor &amp; Destinasi Gunung</span>
                    <svg data-accordion-chevron
                        class="h-4 w-4 shrink-0 transition-transform duration-200 {{ $vendorGunungOpen ? 'rotate-180' : '' }}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div data-accordion-panel
                    class="mt-1 ml-3.5 space-y-1 border-l border-white/15 pl-3 {{ $vendorGunungOpen ? '' : 'hidden' }}">
                    <a href="{{ route('admin.destinasigunung.index') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.destinasigunung.index')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Destinasi Gunung</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.datavendor.index') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.datavendor.index')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Data Vendor</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.dataporter.index') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.dataporter.index')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Data Porter</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.datarombongan.index') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.datarombongan.index')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Data Rombongan</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.katalogalatvendor.index') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.katalogalatvendor.index')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Katalog Alat Vendor</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.opentrip.index') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.opentrip.index')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Data Open Trip</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="my-2.5 border-t border-white/10"></div>

            {{-- Data Pengguna --}}
            <a href="{{ route('admin.datapengguna') }}"
                class="{{ $topLinkClass(request()->routeIs('admin.datapengguna')) }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span class="flex-1">Data Pengguna</span>
            </a>

            {{-- Laporan --}}
            <div data-accordion-group>
                <button type="button" data-accordion-trigger aria-expanded="{{ $laporanOpen ? 'true' : 'false' }}"
                    class="{{ $topLinkClass($laporanOpen) }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8" />
                        <path d="M8 17h5" />
                    </svg>
                    <span class="flex-1 leading-snug">Laporan</span>
                    <svg data-accordion-chevron
                        class="h-4 w-4 shrink-0 transition-transform duration-200 {{ $laporanOpen ? 'rotate-180' : '' }}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div data-accordion-panel
                    class="mt-1 ml-3.5 space-y-1 border-l border-white/15 pl-3 {{ $laporanOpen ? '' : 'hidden' }}">
                    <a href="{{ route('admin.laporan.hikemate') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.laporan.hikemate')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Laporan HikeMate</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.laporan.vendor-destinasi') }}"
                        class="{{ $subLinkClass(request()->routeIs('admin.laporan.vendor-destinasi')) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                            <span>Laporan Vendor &amp; Destinasi</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="my-2.5 border-t border-white/10"></div>

            {{-- Pengaturan Toko --}}
            <a href="{{ route('admin.pengaturan.toko') }}"
                class="{{ $topLinkClass(request()->routeIs('admin.pengaturan.*')) }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path
                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.01a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.01a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.01a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                </svg>
                <span class="flex-1">Pengaturan Toko</span>
            </a>
        </nav>





    </div>

    <div class="flex flex-col gap-2 px-4 py-5">

        <a href="{{ route('home') }}" class="{{ $topLinkClass(request()->routeIs('home')) }}">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <path d="M16 17l5-5-5-5" />
                <path d="M21 12H9" />
            </svg> 
            <span class="flex-1">Keluar</span>
        </a>
    </div>
</aside>

@once
    @push('scripts')
        <script>
            (() => {
                const sidebar = document.getElementById('hikemate-sidebar');
                const backdrop = document.getElementById('hikemate-sidebar-backdrop');
                if (!sidebar) return;

                const storageKey = 'hikemate_sidebar_open';
                const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

                const applySidebarState = (open) => {
                    sidebar.dataset.open = String(open);

                    if (isDesktop()) {
                        sidebar.classList.toggle('hidden', !open);
                        sidebar.classList.toggle('lg:flex', open);
                        backdrop?.classList.add('hidden');
                    } else {
                        sidebar.classList.remove('hidden');
                        sidebar.classList.toggle('-translate-x-full', !open);
                        sidebar.classList.toggle('translate-x-0', open);
                        backdrop?.classList.toggle('hidden', !open);
                    }
                };

                const savedState = localStorage.getItem(storageKey);
                const initialOpen = savedState === null ?
                    isDesktop() :
                    savedState === 'true';

                applySidebarState(initialOpen);

                document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const nextOpen = sidebar.dataset.open !== 'true';
                        localStorage.setItem(storageKey, String(nextOpen));
                        applySidebarState(nextOpen);
                    });
                });

                backdrop?.addEventListener('click', () => {
                    localStorage.setItem(storageKey, 'false');
                    applySidebarState(false);
                });

                window.addEventListener('resize', () => {
                    const currentSaved = localStorage.getItem(storageKey);
                    const stateToApply = currentSaved === null ? isDesktop() : currentSaved === 'true';
                    applySidebarState(stateToApply);
                });

                sidebar.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
                    trigger.addEventListener('click', () => {
                        const group = trigger.closest('[data-accordion-group]');
                        const panel = group?.querySelector('[data-accordion-panel]');
                        const chevron = trigger.querySelector('[data-accordion-chevron]');
                        const isOpen = trigger.getAttribute('aria-expanded') === 'true';

                        trigger.setAttribute('aria-expanded', String(!isOpen));
                        panel?.classList.toggle('hidden', isOpen);
                        chevron?.classList.toggle('rotate-180', !isOpen);
                    });
                });
            })
            ();
        </script>
    @endpush
@endonce
