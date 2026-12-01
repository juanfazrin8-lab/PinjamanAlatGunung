@extends('layouts.app')

@section('content')
@php
    $isLight = session('theme', 'dark') === 'light';

    $mountains = [
        [
            'name' => 'Gunung Rinjani',
            'region' => 'Nusa Tenggara Barat',
            'elevation' => '3.726 mdpl',
            'vendors' => '3 Vendor Aktif',
            'image' => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=900&q=80',
            'description' => 'Terkenal dengan keindahan Danau Segara Anak dan Puncak Anjani. Merupakan destinasi favorit pendaki domestik dan mancanegara.',
            'url' => '#rinjani',
        ],
        [
            'name' => 'Gunung Gede Pangrango',
            'region' => 'Jawa Barat',
            'elevation' => '2.958 mdpl',
            'vendors' => '3 Vendor Aktif',
            'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
            'description' => 'Taman Nasional populer dengan padang edelweiss Alun-Alun Surya Kencana dan Air Terjun Cibereum.',
            'url' => '#gede-pangrango',
        ],
        [
            'name' => 'Gunung Prau',
            'region' => 'Jawa Tengah',
            'elevation' => '2.565 mdpl',
            'vendors' => '2 Vendor Aktif',
            'image' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
            'description' => 'Terkenal dengan pemandangan Golden Sunrise terbaik se-Asia Tenggara dan bukit Teletubbies.',
            'url' => '#prau',
        ],
        [
            'name' => 'Gunung Merbabu',
            'region' => 'Jawa Tengah',
            'elevation' => '3.145 mdpl',
            'vendors' => '2 Vendor Aktif',
            'image' => 'https://images.unsplash.com/photo-1454496522488-7a8e88e8606?auto=format&fit=crop&w=900&q=80',
            'description' => 'Jalur savana Selo yang memukau dengan pemandangan langsung ke gagahnya Gunung Merapi.',
            'url' => '#merbabu',
        ],
    ];

    $regions = collect($mountains)->pluck('region')->unique()->values();
@endphp

<div
    id="mountain-directory-page"
    data-theme="{{ $isLight ? 'light' : 'dark' }}"
    class="min-h-screen transition-colors duration-300 {{ $isLight ? 'bg-[#f4f7f5] text-slate-900' : 'bg-[#07130f] text-slate-100' }}"
>
    {{-- HERO SECTION (HIJAU PEKAT PEGUNUNGAN SESUAI GAMBAR) --}}
    <section class="relative overflow-hidden bg-[#0a2b20] text-white">
        {{-- Background Image Pegunungan --}}
        <img
            src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80"
            alt="Eksplorasi Destinasi Gunung Indonesia"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-50 mix-blend-luminosity"
        >
        {{-- Overlay Gradasi Hijau Hutan Pegunungan --}}
        <div
            class="absolute inset-0"
            style="background: linear-gradient(115deg, rgba(6, 36, 26, 0.94) 0%, rgba(11, 53, 39, 0.82) 52%, rgba(8, 38, 28, 0.72) 100%);"
        ></div>

        <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            {{-- Top Bar: Badge & Toggle Terang / Gelap --}}
            <div class="flex flex-wrap items-center justify-between gap-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/50 bg-amber-400/15 px-3.5 py-1 text-[11px] font-bold tracking-wider text-amber-300 uppercase backdrop-blur-sm">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    OFFICIAL MOUNTAIN DIRECTORY
                </span>

                {{-- Tombol Switch Terang / Gelap --}}
                
            </div>

            {{-- Judul & Deskripsi Hero --}}
            <div class="mt-8 max-w-2xl">
                <h1 class="text-3xl font-extrabold tracking-tight text-white uppercase sm:text-4xl lg:text-[42px] lg:leading-tight">
                    EKSPLORASI DESTINASI <br class="hidden sm:inline">&amp; JALUR PENDAKIAN
                </h1>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-emerald-100/90 sm:text-[15px]">
                    Temukan informasi resmi gunung utama Indonesia beserta jaringan vendor porter, guide, dan logistik terpercaya.
                </p>
            </div>

            {{-- Tombol Action Hero (Kanan Bawah) --}}
              <div class="w-full flex justify-end pt-10 font-sans">
                    <div id="nav-tabs"
                        class="bg-[#0B251C] p-1.5 rounded-2xl grid grid-cols-1 sm:grid-cols-2 gap-1.5 shadow-lg">

                        <!-- Katalog Alat Pendakian -->
                        <a href="{{ route('home') }}"
                            class="nav-item flex items-center justify-center gap-2.5 py-3.5 px-5 rounded-xl font-semibold text-sm transition-all duration-200  text-gray-300 shadow-md  hover:text-white hover:bg-white/5">

                            <i data-lucide="tent" class="w-5 h-5"></i>

                            <span>Katalog Alat Pendakian</span>

                            <span
                                class="badge text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#133B2E]  text-emerald-400">
                                  DIREKTORI
                            </span>
                        </a>

                        <!-- Vendor & Destinasi Gunung -->
                        <a href="{{ route('vendor.home') }}"
                            class="nav-item flex items-center justify-center gap-2.5 py-3.5 px-5 rounded-xl font-semibold text-sm transition-all duration-200 text-black bg-[#F5A623]">

                            <i data-lucide="mountain" class="w-5 h-5"></i>

                            <span>Vendor & Destinasi Gunung</span>

                            <span
                                class="badge text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#F5A623] text-black">
                                SEWA
                            </span>
                        </a>

                    </div>
                </div>
        </div>
    </section>

    {{-- SECTION DAFTAR GUNUNG --}}
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        {{-- Header & Search / Filter --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2
                    id="section-heading"
                    class="text-xl font-bold tracking-tight sm:text-2xl {{ $isLight ? 'text-slate-900' : 'text-white' }}"
                >
                    Daftar Destinasi Gunung Indonesia
                </h2>
                <p
                    id="section-subtitle"
                    class="mt-1 text-xs sm:text-sm {{ $isLight ? 'text-slate-600' : 'text-emerald-100/70' }}"
                >
                    Pilih destinasi untuk melihat informasi jalur resmi, kuota simaksi, status vulkanik terkini, serta mitra porter dan guide pendukung.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                {{-- Input Pencarian --}}
                <div class="relative w-full sm:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="search-mountain"
                        placeholder="Cari nama gunung (Rinjani, Semeru, Merbabu...)"
                        class="theme-input w-full rounded-xl border py-2.5 pr-3 pl-9 text-xs shadow-xs transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none sm:text-sm {{ $isLight ? 'border-slate-200 bg-white text-slate-900 placeholder-slate-400' : 'border-emerald-900/70 bg-[#0d211a] text-slate-100 placeholder-emerald-200/40' }}"
                    >
                </div>

                {{-- Select Wilayah --}}
                <select
                    id="filter-region"
                    aria-label="Wilayah"
                    class="theme-input rounded-xl border px-3.5 py-2.5 text-xs font-medium shadow-xs transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none sm:text-sm {{ $isLight ? 'border-slate-200 bg-white text-slate-700' : 'border-emerald-900/70 bg-[#0d211a] text-emerald-100' }}"
                >
                    <option value="">Wilayah</option>
                    @foreach($regions as $region)
                        <option value="{{ strtolower($region) }}">{{ $region }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Grid Kartu Destinasi Gunung --}}
        <div id="mountain-grid" class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($mountains as $mountain)
                <article
                    class="mountain-card group flex flex-col overflow-hidden rounded-2xl border shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl {{ $isLight ? 'border-slate-200/90 bg-white' : 'border-emerald-900/60 bg-[#0d211a] shadow-black/30' }}"
                    data-name="{{ strtolower($mountain['name']) }}"
                    data-region="{{ strtolower($mountain['region']) }}"
                >
                    {{-- Foto Gunung + Badge Wilayah --}}
                    <div class="relative h-52 w-full overflow-hidden bg-emerald-950">
                        <img
                            src="{{ $mountain['image'] }}"
                            alt="{{ $mountain['name'] }}"
                            class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-black/65 px-3 py-1 text-[11px] font-medium text-white backdrop-blur-xs">
                            <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $mountain['region'] }}
                        </span>
                    </div>

                    {{-- Body Kartu --}}
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="badge-elevation inline-flex items-center rounded-md px-2.5 py-1 text-xs font-bold {{ $isLight ? 'bg-emerald-50 text-emerald-800' : 'bg-emerald-950 text-emerald-300 border border-emerald-800/60' }}">
                                {{ $mountain['elevation'] }}
                            </span>
                            <span class="badge-vendor inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold {{ $isLight ? 'bg-amber-50 text-amber-700' : 'bg-amber-950/70 text-amber-300 border border-amber-800/50' }}">
                                {{ $mountain['vendors'] }}
                            </span>
                        </div>

                        <h3 class="card-title mt-3 text-lg font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                            {{ $mountain['name'] }}
                        </h3>

                        <p class="card-desc mt-2 flex-1 text-xs leading-relaxed sm:text-[13px] {{ $isLight ? 'text-slate-600' : 'text-emerald-100/70' }}">
                            {{ $mountain['description'] }}
                        </p>

                        <a
                            href="{{ route('vendor.detail', ['url' => $mountain['url']]) }}"
                            class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-[#0f5c41] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#147251] sm:text-sm"
                        >
                            Lihat Detail &amp; Vendor Terkait
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Empty State --}}
        <div
            id="empty-state"
            class="mt-10 hidden rounded-2xl border border-dashed p-10 text-center {{ $isLight ? 'border-slate-300 bg-white text-slate-700' : 'border-emerald-800 bg-[#0d211a] text-emerald-100' }}"
        >
            <p class="text-sm font-semibold">Destinasi gunung tidak ditemukan.</p>
            <p class="mt-1 text-xs opacity-75">Coba kata kunci lain atau pilih wilayah lainnya.</p>
        </div>
    </main>
</div>

<script>
    function applyDirectoryTheme(theme) {
        const isLight = theme === 'light';
        const page = document.getElementById('mountain-directory-page');
        const sunIcon = document.getElementById('theme-icon-sun');
        const moonIcon = document.getElementById('theme-icon-moon');
        const toggleText = document.getElementById('theme-toggle-text');
        const heading = document.getElementById('section-heading');
        const subtitle = document.getElementById('section-subtitle');

        page.dataset.theme = theme;

        // Background utama halaman
        page.classList.toggle('bg-[#f4f7f5]', isLight);
        page.classList.toggle('text-slate-900', isLight);
        page.classList.toggle('bg-[#07130f]', !isLight);
        page.classList.toggle('text-slate-100', !isLight);

        // Heading & subtitle
        heading.classList.toggle('text-slate-900', isLight);
        heading.classList.toggle('text-white', !isLight);
        subtitle.classList.toggle('text-slate-600', isLight);
        subtitle.classList.toggle('text-emerald-100/70', !isLight);

        // Icon & label tombol
        sunIcon.classList.toggle('hidden', isLight);
        moonIcon.classList.toggle('hidden', !isLight);
        toggleText.textContent = isLight ? 'Mode Gelap' : 'Mode Terang';

        // Input & Select
        document.querySelectorAll('.theme-input').forEach((el) => {
            el.classList.toggle('border-slate-200', isLight);
            el.classList.toggle('bg-white', isLight);
            el.classList.toggle('text-slate-900', isLight);
            el.classList.toggle('border-emerald-900/70', !isLight);
            el.classList.toggle('bg-[#0d211a]', !isLight);
            el.classList.toggle('text-slate-100', !isLight);
        });

        // Kartu Gunung
        document.querySelectorAll('.mountain-card').forEach((card) => {
            card.classList.toggle('border-slate-200/90', isLight);
            card.classList.toggle('bg-white', isLight);
            card.classList.toggle('border-emerald-900/60', !isLight);
            card.classList.toggle('bg-[#0d211a]', !isLight);
        });

        document.querySelectorAll('.card-title').forEach((el) => {
            el.classList.toggle('text-slate-900', isLight);
            el.classList.toggle('text-white', !isLight);
        });

        document.querySelectorAll('.card-desc').forEach((el) => {
            el.classList.toggle('text-slate-600', isLight);
            el.classList.toggle('text-emerald-100/70', !isLight);
        });

        document.querySelectorAll('.badge-elevation').forEach((el) => {
            el.classList.toggle('bg-emerald-50', isLight);
            el.classList.toggle('text-emerald-800', isLight);
            el.classList.toggle('bg-emerald-950', !isLight);
            el.classList.toggle('text-emerald-300', !isLight);
        });

        document.querySelectorAll('.badge-vendor').forEach((el) => {
            el.classList.toggle('bg-amber-50', isLight);
            el.classList.toggle('text-amber-700', isLight);
            el.classList.toggle('bg-amber-950/70', !isLight);
            el.classList.toggle('text-amber-300', !isLight);
        });
    }

    function toggleDirectoryTheme() {
        const page = document.getElementById('mountain-directory-page');
        const nextTheme = page.dataset.theme === 'light' ? 'dark' : 'light';

        applyDirectoryTheme(nextTheme);

        // Simpan ke session Laravel agar $isLight = session('theme', 'dark') === 'light' tetap sinkron saat reload
        fetch('/theme/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ theme: nextTheme })
        }).catch(() => {});
    }

    // Filter Pencarian & Wilayah
    (function () {
        const searchInput = document.getElementById('search-mountain');
        const regionSelect = document.getElementById('filter-region');
        const cards = document.querySelectorAll('.mountain-card');
        const emptyState = document.getElementById('empty-state');

        function filterMountains() {
            const query = searchInput.value.trim().toLowerCase();
            const region = regionSelect.value.toLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                const matchName = (card.dataset.name || '').includes(query);
                const matchRegion = !region || (card.dataset.region || '') === region;
                const show = matchName && matchRegion;

                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            emptyState.classList.toggle('hidden', visible > 0);
        }

        searchInput.addEventListener('input', filterMountains);
        regionSelect.addEventListener('change', filterMountains);
    })();
</script>
@endsection