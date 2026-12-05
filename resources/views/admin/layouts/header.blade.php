@php
    $headerConfig = match (true) {
        request()->is('dashboard*') => [
            'title' => 'Dashboard',
            'subtitle' => 'Ringkasan aktivitas penyewaan alat, vendor, dan operasional HikeMate.',
            'icon' => 'home',
        ],
        request()->is('rentals/requests*') => [
            'title' => 'Pengajuan Pesanan',
            'subtitle' => 'Verifikasi dan kelola pengajuan penyewaan alat pendakian baru.',
            'icon' => 'rental',
        ],
        request()->is('rentals/active*') => [
            'title' => 'Penyewaan Aktif',
            'subtitle' => 'Pantau alat yang sedang disewa pelanggan beserta tanggal pengembaliannya.',
            'icon' => 'rental',
        ],
        request()->is('rentals/returns*') => [
            'title' => 'Pengembalian Alat',
            'subtitle' => 'Proses pengecekan kondisi alat dan penyelesaian transaksi pengembalian.',
            'icon' => 'rental',
        ],
        request()->is('inventory/catalog*') => [
            'title' => 'Data Katalog Alat',
            'subtitle' => 'Kelola daftar katalog perlengkapan gunung yang tersedia untuk disewa.',
            'icon' => 'inventory',
        ],
        request()->is('inventory/categories*') => [
            'title' => 'Kategori Alat',
            'subtitle' => 'Atur pengelompokan kategori perlengkapan pendakian.',
            'icon' => 'inventory',
        ],
        request()->is('inventory/sizes*') => [
            'title' => 'Ukuran Alat',
            'subtitle' => 'Kelola variasi ukuran tenda, carrier, sepatu, dan perlengkapan lainnya.',
            'icon' => 'inventory',
        ],
        request()->is('inventory/stock*') => [
            'title' => 'Inventaris & Stok',
            'subtitle' => 'Pantau ketersediaan stok, kondisi barang, dan perawatan inventaris.',
            'icon' => 'inventory',
        ],
        request()->is('vendors/destinations*') => [
            'title' => 'Destinasi Gunung',
            'subtitle' => 'Kelola informasi gunung, jalur pendakian, dan titik basecamp.',
            'icon' => 'mountain',
        ],
        request()->is('vendors/list*') => [
            'title' => 'Data Vendor',
            'subtitle' => 'Kelola mitra penyedia alat outdoor, porter, dan penyelenggara trip.',
            'icon' => 'mountain',
        ],
        request()->is('vendors/porters*') => [
            'title' => 'Data Porter',
            'subtitle' => 'Kelola data porter aktif, tarif jasa, dan ketersediaan jadwal.',
            'icon' => 'mountain',
        ],
        request()->is('vendors/groups*') => [
            'title' => 'Data Rombongan',
            'subtitle' => 'Kelola data rombongan pendaki dan kebutuhan logistik kelompok.',
            'icon' => 'mountain',
        ],
        request()->is('vendors/catalog*') => [
            'title' => 'Katalog Alat Vendor',
            'subtitle' => 'Kelola daftar perlengkapan dan inventaris milik masing-masing vendor.',
            'icon' => 'inventory',
        ],
        request()->is('vendors/open-trips*') => [
            'title' => 'Data Open Trip',
            'subtitle' => 'Atur jadwal keberangkatan, kuota peserta, dan paket open trip.',
            'icon' => 'mountain',
        ],
        request()->is('users*') => [
            'title' => 'Data Pengguna',
            'subtitle' => 'Kelola data pelanggan yang melakukan penyewaan alat, jasa porter, atau open trip.',
            'icon' => 'users',
        ],
        request()->is('reports/hikemate*') => [
            'title' => 'Laporan HikeMate',
            'subtitle' => 'Rekapitulasi transaksi, pendapatan, dan performa penyewaan internal.',
            'icon' => 'report',
        ],
        request()->is('reports/vendor-destination*') => [
            'title' => 'Laporan Vendor & Destinasi',
            'subtitle' => 'Analisis performa mitra vendor, porter, dan destinasi pendakian.',
            'icon' => 'report',
        ],
        request()->is('settings/store*') => [
            'title' => 'Pengaturan Toko',
            'subtitle' => 'Atur informasi toko, jam operasional, kebijakan sewa, dan kontak.',
            'icon' => 'settings',
        ],
        default => [
            'title' => 'HikeMate',
            'subtitle' => 'Sistem manajemen penyewaan alat gunung, porter, dan direktori vendor.',
            'icon' => 'mountain',
        ],
    };

    $sections = app('view')->getSections();
    $sectionTitle = trim((string) ($sections['header_title'] ?? ''));
    $sectionSubtitle = trim((string) ($sections['header_subtitle'] ?? ''));
    $sectionIcon = trim((string) ($sections['header_icon'] ?? ''));

    $pageTitle = $sectionTitle !== '' ? $sectionTitle : ($headerTitle ?? $headerConfig['title']);
    $pageSubtitle = $sectionSubtitle !== '' ? $sectionSubtitle : ($headerSubtitle ?? $headerConfig['subtitle']);
    $pageIcon = $sectionIcon !== '' ? $sectionIcon : ($headerIcon ?? $headerConfig['icon']);

    $roleName = $userRoleName ?? 'Pengelola Toko';
    $userName = $userFullName ?? 'Admin HikeMate';
    $hasNotification = $hasUnreadNotif ?? true;
    $notificationCount = $unreadNotifCount ?? 3;
@endphp

<header id="hikemate-top-header" class="relative z-30 overflow-visible border-b border-emerald-900/10 bg-white text-slate-900 shadow-sm transition-colors duration-200 dark:border-emerald-500/20 dark:bg-[#062414] dark:text-emerald-50">
    {{-- Siluet Pegunungan Samar di Latar Belakang --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <svg class="h-full w-full" viewBox="0 0 1200 110" preserveAspectRatio="none">
            <polygon points="360,110 470,58 555,84 655,14 765,76 850,48 960,110" class="fill-emerald-500/10 dark:fill-emerald-400/10" />
            <polygon points="440,110 535,72 620,92 710,36 815,88 910,66 1010,110" class="fill-emerald-600/10 dark:fill-emerald-300/10" />
        </svg>
    </div>

    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 px-5 py-3">
        {{-- Bagian Kiri: Tombol Menu + Ikon Halaman + Judul & Subjudul --}}
        <div class="flex items-center gap-3.5">
            <button
                type="button"
                data-sidebar-toggle
                aria-label="Munculkan atau Sembunyikan Sidebar"
                class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 dark:bg-emerald-600 dark:hover:bg-emerald-500"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
                <span>Menu</span>
            </button>

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100/80 text-[#15803d] ring-1 ring-emerald-500/20 dark:bg-emerald-900/60 dark:text-emerald-300 dark:ring-emerald-400/20">
                @if ($pageIcon === 'home')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                @elseif ($pageIcon === 'rental')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 11l8-6 8 6v9a1 1 0 01-1 1H5a1 1 0 01-1-1v-9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-6h6v6" />
                    </svg>
                @elseif ($pageIcon === 'inventory')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
                    </svg>
                @elseif ($pageIcon === 'mountain')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-10 4.5 6.5 2.5-3.5L21 19H3z" />
                    </svg>
                @elseif ($pageIcon === 'report')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                @elseif ($pageIcon === 'settings')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                @else
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-1a4 4 0 00-5-3.87M9 20H4v-1a4 4 0 015-3.87m8-7.13a3 3 0 11-6 0 3 3 0 016 0zm-6 1a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                @endif
            </div>

            <div class="min-w-0">
                <h1 class="truncate text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl dark:text-white">
                    {{ $pageTitle }}
                </h1>
                <p class="truncate text-xs font-medium text-slate-600 sm:text-[13px] dark:text-emerald-200/75">
                    {{ $pageSubtitle }}
                </p>
            </div>
        </div>

        {{-- Bagian Kanan: Toggle Terang/Gelap + Notifikasi + Profil --}}
        <div class="flex items-center gap-2.5 sm:gap-3">
            <button
                type="button"
                id="theme-toggle-btn"
                aria-label="Ganti mode terang dan gelap"
                class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-emerald-700/60 dark:bg-emerald-950/80 dark:text-amber-300 dark:hover:bg-emerald-900"
            >
                <svg id="theme-icon-sun" class="hidden h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg id="theme-icon-moon" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            {{-- Notifikasi --}}
            <div class="relative">
                <button
                    type="button"
                    id="notif-menu-btn"
                    aria-expanded="false"
                    aria-label="Notifikasi"
                    class="relative flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-emerald-700/60 dark:bg-emerald-950/80 dark:text-emerald-100 dark:hover:bg-emerald-900"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    @if ($hasNotification)
                        <span class="pointer-events-none absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-red-600 ring-2 ring-white dark:ring-[#062414]"></span>
                    @endif
                </button>

                <div
                    id="notif-menu-panel"
                    class="absolute right-0 z-50 mt-2 hidden w-72 rounded-xl border border-slate-200 bg-white p-3 text-left shadow-lg dark:border-emerald-700/60 dark:bg-[#072b18]"
                >
                    <div class="mb-2 flex items-center justify-between border-b border-slate-100 pb-2 dark:border-emerald-800/70">
                        <span class="text-xs font-bold text-slate-800 dark:text-white">Notifikasi</span>
                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-semibold text-red-600 dark:bg-red-950 dark:text-red-300">
                            {{ $notificationCount }} Baru
                        </span>
                    </div>
                    <div class="space-y-1 text-xs">
                        <a href="{{ url('/rentals/requests') }}" class="block rounded-lg p-2 text-slate-700 transition hover:bg-slate-50 dark:text-emerald-100 dark:hover:bg-emerald-900/50">
                            Ada pengajuan penyewaan alat baru menunggu verifikasi.
                        </a>
                        <a href="{{ url('/rentals/returns') }}" class="block rounded-lg p-2 text-slate-700 transition hover:bg-slate-50 dark:text-emerald-100 dark:hover:bg-emerald-900/50">
                            Cek jadwal pengembalian alat open trip hari ini.
                        </a>
                    </div>
                </div>
            </div>

            {{-- Profil --}}
            <div class="relative">
                <button
                    type="button"
                    id="profile-menu-btn"
                    aria-expanded="false"
                    class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200/80 bg-white/90 py-1 pr-2.5 pl-1.5 text-left shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50/70 dark:border-emerald-700/60 dark:bg-emerald-950/70 dark:hover:bg-emerald-900/70"
                >
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#16a34a] text-white shadow-xs">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.761 0 5-2.239 5-5s-2.239-5-5-5-5 2.239-5 5 2.239 5 5 5zm0 2c-3.866 0-7 2.239-7 5v1h14v-1c0-2.761-3.134-5-7-5z" />
                        </svg>
                    </div>
                    <span class="text-sm font-bold text-slate-900 dark:text-white">
                        {{ $roleName }}
                    </span>
                    <svg
                        id="profile-menu-arrow"
                        class="h-4 w-4 text-slate-600 transition-transform duration-200 dark:text-emerald-200"
                        fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div
                    id="profile-menu-panel"
                    class="absolute right-0 z-50 mt-2 hidden w-52 rounded-xl border border-slate-200 bg-white p-1.5 text-left shadow-lg dark:border-emerald-700/60 dark:bg-[#072b18]"
                >
                    <div class="border-b border-slate-100 px-3 py-2 dark:border-emerald-800/70">
                        <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $userName }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-emerald-300/75">{{ $roleName }}</div>
                    </div>
                    <a
                        href="{{ url('/settings/store') }}"
                        class="mt-1 block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:text-emerald-100 dark:hover:bg-emerald-900/50"
                    >
                        Pengaturan Toko
                    </a>
                    <form method="POST" action="{{ url('/logout') }}" class="mt-0.5">
                        @csrf
                        <button
                            type="submit"
                            class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-xs font-semibold text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/50"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
(() => {
    const htmlEl = document.documentElement;
    const themeBtn = document.getElementById('theme-toggle-btn');
    const sunIcon = document.getElementById('theme-icon-sun');
    const moonIcon = document.getElementById('theme-icon-moon');
    const themeKey = 'hikemate_theme';

    const applyTheme = (isDark) => {
        htmlEl.classList.toggle('dark', isDark);
        sunIcon?.classList.toggle('hidden', !isDark);
        moonIcon?.classList.toggle('hidden', isDark);
    };

    const savedTheme = localStorage.getItem(themeKey);
    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(savedTheme ? savedTheme === 'dark' : systemDark);

    themeBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const nextDark = !htmlEl.classList.contains('dark');
        localStorage.setItem(themeKey, nextDark ? 'dark' : 'light');
        applyTheme(nextDark);
    });

    const notifBtn = document.getElementById('notif-menu-btn');
    const notifPanel = document.getElementById('notif-menu-panel');
    const profileBtn = document.getElementById('profile-menu-btn');
    const profilePanel = document.getElementById('profile-menu-panel');
    const profileArrow = document.getElementById('profile-menu-arrow');

    const closeAllMenus = () => {
        notifPanel?.classList.add('hidden');
        notifBtn?.setAttribute('aria-expanded', 'false');
        profilePanel?.classList.add('hidden');
        profileBtn?.setAttribute('aria-expanded', 'false');
        profileArrow?.classList.remove('rotate-180');
    };

    notifBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const willOpen = notifPanel?.classList.contains('hidden');
        closeAllMenus();
        if (willOpen && notifPanel) {
            notifPanel.classList.remove('hidden');
            notifBtn.setAttribute('aria-expanded', 'true');
        }
    });

    profileBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const willOpen = profilePanel?.classList.contains('hidden');
        closeAllMenus();
        if (willOpen && profilePanel) {
            profilePanel.classList.remove('hidden');
            profileBtn.setAttribute('aria-expanded', 'true');
            profileArrow?.classList.add('rotate-180');
        }
    });

    document.addEventListener('click', (e) => {
        const clickedInsideNotif = e.target.closest('#notif-menu-panel') || e.target.closest('#notif-menu-btn');
        const clickedInsideProfile = e.target.closest('#profile-menu-panel') || e.target.closest('#profile-menu-btn');
        if (!clickedInsideNotif && !clickedInsideProfile) {
            closeAllMenus();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllMenus();
        }
    });
})();
</script>