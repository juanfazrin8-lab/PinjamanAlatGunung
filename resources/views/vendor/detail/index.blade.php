@extends('layouts.app')

@section('content')
@php
    $isLight = session('theme', 'dark') === 'light';

    $mountain = [
        'name' => 'Gunung Rinjani',
        'elevation' => '3.726 mdpl',
        'location' => 'Lombok Utara & Lombok Timur, Nusa Tenggara Barat',
        'region' => 'Nusa Tenggara Barat',
        'park' => 'Taman Nasional Gunung Rinjani (TNGR)',
        'vendors_count' => '3 Vendor Aktif',
        'status' => 'Buka (Sembalun & Senaru)',
        'quota' => '145 Slot Tersedia',
        'weather' => '12°C Cerah Berawan',
        'image' => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=1000&q=80',
        'description' => 'Terkenal dengan keindahan Danau Segara Anak dan Puncak Anjani. Merupakan destinasi favorit pendaki domestik dan mancanegara.',
        'basecamp_status' => 'Posko Pelayanan Sembalun & Senaru Siap Layani',
        'basecamp_note' => 'Pemeriksaan simaksi, timbangan sampah, & serah terima peralatan standby 24 jam.',
    ];

    $rombonganList = [
        [
            'title' => 'Tim Jelajah Anjani 2026',
            'type' => 'publik',
            'type_label' => 'Publik / Open Trip',
            'slots_left' => 'Sisa 2 Slot',
            'leader' => 'Dimas S. (Mapala UI)',
            'date' => '15 Nov 2026',
            'route' => 'Sembalun ➔ Torean',
            'quota' => '6/8 Terisi',
        ],
        [
            'title' => 'Ekspedisi Mahasiswa Pecinta Alam',
            'type' => 'privat',
            'type_label' => 'Privat (Terbuka Terbatas)',
            'slots_left' => 'Sisa 3 Slot',
            'leader' => 'Sarah K. (Aranyacala)',
            'date' => '20 Nov 2026',
            'route' => 'Senaru PP (Summit Attack)',
            'quota' => '9/12 Terisi',
        ],
        [
            'title' => 'Rinjani Sunrise Squad (Privat Open Slot)',
            'type' => 'privat',
            'type_label' => 'Privat (Slot Tambahan Porter)',
            'slots_left' => 'Sisa 1 Slot',
            'leader' => 'Bima Arya & Porter Pak Ketut',
            'date' => '27 Nov 2026',
            'route' => 'Sembalun ➔ Segara Anak ➔ Senaru',
            'quota' => '5/6 Terisi',
        ],
    ];

    $porters = [
        [
            'name' => 'Ahmad Supardi (Pak Pardi)',
            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
            'status' => 'Tersedia',
            'substatus' => 'Siap Berangkat',
            'rating' => '4.9',
            'reviews' => '134 ulasan',
            'badges' => ['Porter Senior (15 Thn Pengalaman)', 'Sertifikasi TNGR', 'Beban max 20 kg'],
            'specialty' => 'Jalur Sembalun, Senaru & Torean. Menguasai titik sumber mata air, manajemen tenda badai, dan memasak nasi hangat di Pos 3.',
            'price' => 'Rp 250.000',
            'unit' => '/hari',
            'cta' => 'Booking Porter',
        ],
        [
            'name' => 'Junaedi Saputra',
            'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
            'status' => 'Tersedia',
            'substatus' => 'Siap Berangkat',
            'rating' => '5.0',
            'reviews' => '112 ulasan',
            'badges' => ['Mountain Guide (APGI Level 2)', 'Wilderness First Aid', 'Bilingual (ID/EN)'],
            'specialty' => 'Summit attack 3726 mdpl, navigasi cuaca ekstrem, manajemen ritme pendaki pemula, dan edukasi konservasi Rinjani.',
            'price' => 'Rp 350.000',
            'unit' => '/hari',
            'cta' => 'Booking Guide',
        ],
        [
            'name' => 'Tim Porter Guyub Senaru (Grup 2 Orang)',
            'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&q=80',
            'status' => 'Tersedia 2 Slot',
            'substatus' => 'Paket Tim',
            'rating' => '4.9',
            'reviews' => '67 ulasan',
            'badges' => ['Porter Angkut & Camp Cook', 'Kapasitas Kolektif 40 kg', 'Paguyuban Senaru'],
            'specialty' => 'Pasang-bongkar tenda instan, masak air hangat & hidangan makan 3x sehari untuk rombongan keluarga atau open trip.',
            'price' => 'Rp 450.000',
            'unit' => '/hari (2 orang porter)',
            'cta' => 'Booking Tim',
        ],
    ];

    $sewaItems = [
        [
            'name' => 'Tenda Geodesic 4-Season (4P)',
            'category' => 'tenda',
            'stock' => 'Tersedia 8 Unit di Pos Sembalun',
            'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Double Layer 3000mm', 'Frame Alloy', 'Vestibule Luas'],
            'price' => 'Rp 85.000',
            'unit' => '/hari',
        ],
        [
            'name' => 'Sleeping Bag Polar Extreme (0°C)',
            'category' => 'sleeping-bag',
            'stock' => 'Tersedia 15 Unit',
            'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Thermal Insulation', 'Water Repellent', '1.2 kg Ringan'],
            'price' => 'Rp 35.000',
            'unit' => '/hari',
        ],
        [
            'name' => 'Carrier 60L-75L + Raincover',
            'category' => 'carrier',
            'stock' => 'Tersedia 12 Unit',
            'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Aircomfort Mesh', 'Padded Waist', 'Torso M/L'],
            'price' => 'Rp 55.000',
            'unit' => '/hari',
        ],
        [
            'name' => 'Nesting Set & Kompor Anti-Angin',
            'category' => 'carrier',
            'stock' => 'Tersedia 10 Unit',
            'image' => 'https://images.unsplash.com/photo-1510312305653-8ed4962ae754?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Hard-Anodized Alu', 'Anti-Wind Head', 'Ringan Praktis'],
            'price' => 'Rp 30.000',
            'unit' => '/hari',
        ],
    ];

    $storeItems = [
        [
            'name' => 'Gas Canister Camping 230g',
            'category' => 'gas',
            'stock' => 'Tersedia 45 Pcs di Toko',
            'image' => 'https://images.unsplash.com/photo-1525811902-f2342640856e?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Ultralight', 'Anti-Bocor', 'Suhu Dingin'],
            'price' => 'Rp 25.000',
            'unit' => '/pcs',
            'cta' => '+ Beli',
        ],
        [
            'name' => 'Medical First Aid Kit Gunung',
            'category' => 'p3k',
            'stock' => 'Tersedia 15 Paket',
            'image' => 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Standar TNGR', 'Thermal Blanket', 'P3K Lengkap'],
            'price' => 'Rp 45.000',
            'unit' => '/paket',
            'cta' => '+ Beli',
        ],
        [
            'name' => 'Jas Hujan Ponco Ultralight',
            'category' => 'p3k',
            'stock' => 'Tersedia 20 Unit',
            'image' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=300&q=80',
            'tags' => ['Ripstop', 'Tahan Badai', 'Ringan'],
            'price' => 'Rp 35.000',
            'unit' => '/3 hari',
            'cta' => '+ Sewa',
        ],
        [
            'name' => 'Paket Makanan & Kalori Summit',
            'category' => 'logistik',
            'stock' => 'Siap Santap (30 Paket)',
            'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=300&q=80',
            'tags' => ['High Calorie', 'Praktis', 'Energi Cepat'],
            'price' => 'Rp 30.000',
            'unit' => '/paket',
            'cta' => '+ Beli',
        ],
    ];

    $paketList = [
        [
            'title' => 'Paket Open Trip Rinjani 3H2M (Via Sembalun - Torean)',
            'category' => 'open-trip',
            'badge_top' => 'Best Seller • Kuota Tersedia',
            'duration' => '3H2M',
            'rating' => '4.9',
            'trips' => '86 Trip Selesai',
            'note' => 'Minimal 4 Pax',
            'image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=700&q=80',
            'features' => ['Tiket Simaksi TNGR', 'Guide APGI & Porter', 'Tenda & Matras', 'Makan 3x + Snack'],
            'price' => 'Rp 1.450.000',
            'unit' => '/orang',
        ],
        [
            'title' => 'Paket Private Trip 4H3M Segara Anak & Hot Spring',
            'category' => 'private-trip',
            'badge_top' => 'Eksklusif • Jadwal Fleksibel',
            'duration' => '4H3M',
            'rating' => '5.0',
            'trips' => '42 Trip',
            'note' => 'Privat (1-6 Orang)',
            'image' => 'https://images.unsplash.com/photo-1517824806704-9040b037703b?auto=format&fit=crop&w=700&q=80',
            'features' => ['Private Porter Pribadi', 'Tenda Dome 4P/2 Org', 'Menu Barbeque & Buah', 'Antar-Jemput Bandara'],
            'price' => 'Rp 2.850.000',
            'unit' => '/orang',
        ],
        [
            'title' => 'Paket Summit Express 2H1M Puncak Anjani',
            'category' => 'open-trip',
            'badge_top' => 'Favorit Solo & Duo',
            'duration' => '2H1M',
            'rating' => '4.8',
            'trips' => '58 Trip',
            'note' => 'Tingkat Sulit',
            'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=700&q=80',
            'features' => ['Ultralight Support', 'Porter Drop Pelawangan', 'Energy Pack Summit', 'First Aid Lengkap'],
            'price' => 'Rp 950.000',
            'unit' => '/orang',
        ],
        [
            'title' => 'Paket Glamping & Family Mountain Camp',
            'category' => 'family-vip',
            'badge_top' => 'Comfort VIP',
            'duration' => '3H2M Family',
            'rating' => '5.0',
            'trips' => '19 Trip',
            'note' => 'Ramah Pemula',
            'image' => 'https://images.unsplash.com/photo-1537905569824-f89f14cceb68?auto=format&fit=crop&w=700&q=80',
            'features' => ['Tenda Safari Berdiri', 'Kasur Tiup & Bantal', 'Toilet Tent Pribadi', 'Chef Camp Khusus'],
            'price' => 'Rp 3.500.000',
            'unit' => '/orang',
        ],
    ];
@endphp

<div
    id="mountain-detail-app"
    data-theme="{{ $isLight ? 'light' : 'dark' }}"
    class="min-h-screen transition-colors duration-300 {{ $isLight ? 'bg-[#f4f7f5] text-slate-900' : 'bg-[#07130f] text-slate-100' }}"
>
    {{-- TOP MINI HERO BAR HIJAU PEGUNUNGAN (SESUAI HEADER GAMBAR) --}}
    <header class="relative overflow-hidden bg-[#08241b] text-white">
        <img
            src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80"
            alt="Header Gunung"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-45"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#062118]/90 via-[#0a3225]/80 to-[#062118]/90"></div>

        <div class="relative mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <div class="hidden sm:block text-xs font-semibold tracking-wider text-emerald-200/80 uppercase">
                HikeMate Mountain Portal
            </div>

            {{-- Pill Switcher Katalog / Direktori (Tengah) --}}
            <div class="mx-auto flex items-center gap-1.5 rounded-xl border border-white/15 bg-black/35 p-1 backdrop-blur-md">
                <a
                    href="{{ route('home') }}"
                    onclick="switchMainTab('sewa')"
                    class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-semibold text-emerald-100 transition hover:bg-white/10"
                >
                    <span>Katalog Alat Pendakian</span>
                    <span class="rounded bg-white/15 px-1.5 py-0.5 text-[10px] font-bold uppercase">SEWA</span>
                </a>
                <a
                    href="{{ route('vendor.home') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-slate-900 shadow-xs"
                >
                    <span>Vendor &amp; Destinasi Gunung</span>
                    <span class="rounded bg-[#0f5c41] px-1.5 py-0.5 text-[10px] font-bold text-white uppercase">DIREKTORI</span>
                </a>
            </div>

            {{-- Toggle Mode Terang / Gelap --}}
           
        </div>
    </header>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        

        {{-- HEADER DAFTAR DESTINASI GUNUNG --}}
        <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold tracking-wider text-[#0f5c41] dark:text-emerald-400 uppercase">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    <span>DESTINASI PENDAKIAN</span>
                </div>
                <h1 class="t-heading mt-0.5 text-2xl font-extrabold tracking-tight {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                    Daftar Destinasi Gunung
                </h1>
                <p class="t-muted mt-0.5 text-xs sm:text-sm {{ $isLight ? 'text-slate-600' : 'text-emerald-100/70' }}">
                    Pilih destinasi untuk melihat informasi jalur dan vendor pendukung terkait.
                </p>
            </div>

            <a
                href="{{ route('vendor.home') }}"
                class="t-btn-outline inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $isLight ? 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'border-emerald-800/70 bg-[#0d211a] text-emerald-100 hover:bg-[#132d24]' }}"
            >
                <span>Lihat Semua Gunung</span>
                <span>&rarr;</span>
            </a>
        </div>

        {{-- SPLIT LAYOUT: KIRI KARTU GUNUNG (4 KOLOM) + KANAN PANEL DETAIL & VENDOR (8 KOLOM) --}}
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
            {{-- KOLOM KIRI: KARTU GUNUNG TERPILIH --}}
            <aside class="lg:col-span-4">
                <div class="t-card overflow-hidden rounded-2xl border shadow-sm {{ $isLight ? 'border-slate-200/90 bg-white' : 'border-emerald-900/60 bg-[#0d211a]' }}">
                    <div class="relative h-64 w-full overflow-hidden">
                        <img
                            src="{{ $mountain['image'] }}"
                            alt="{{ $mountain['name'] }}"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-black/65 px-3 py-1 text-xs font-medium text-white backdrop-blur-xs">
                            <svg class="h-3.5 w-3.5 text-rose-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            {{ $mountain['region'] }}
                        </span>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="t-badge-green rounded-md px-2.5 py-1 text-xs font-bold {{ $isLight ? 'bg-emerald-50 text-emerald-800' : 'bg-emerald-950 text-emerald-300 border border-emerald-800/60' }}">
                                {{ $mountain['elevation'] }}
                            </span>
                            <span class="t-badge-amber rounded-md px-2.5 py-1 text-xs font-semibold {{ $isLight ? 'bg-amber-50 text-amber-700' : 'bg-amber-950/70 text-amber-300 border border-amber-800/50' }}">
                                {{ $mountain['vendors_count'] }}
                            </span>
                        </div>

                        <h2 class="t-heading mt-3 text-xl font-extrabold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                            {{ $mountain['name'] }}
                        </h2>

                        <p class="t-muted mt-2 text-xs leading-relaxed sm:text-sm {{ $isLight ? 'text-slate-600' : 'text-emerald-100/70' }}">
                            {{ $mountain['description'] }}
                        </p>

                        <button
                            type="button"
                            onclick="switchMainTab('rombongan')"
                            class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-[#0f5c41] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#147251] sm:text-sm cursor-pointer"
                        >
                            Lihat Detail &amp; Vendor Terkait
                        </button>
                    </div>
                </div>
            </aside>

            {{-- KOLOM KANAN: PANEL DETAIL GUNUNG & 5 TAB VENDOR --}}
            <section class="lg:col-span-8">
                <div class="t-card rounded-2xl border p-5 shadow-sm sm:p-6 {{ $isLight ? 'border-slate-200/90 bg-white' : 'border-emerald-900/60 bg-[#0d211a]' }}">
                    {{-- Header Detail Gunung --}}
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="t-badge-green inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                    ✓ {{ $mountain['park'] }}
                                </span>
                                <span class="t-badge-amber inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isLight ? 'bg-amber-50 text-amber-700' : 'bg-amber-950/70 text-amber-300' }}">
                                    ★ Terfavorit
                                </span>
                            </div>

                            <div class="mt-2 flex flex-wrap items-baseline gap-2">
                                <h2 class="t-heading text-xl font-extrabold sm:text-2xl {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                    {{ $mountain['name'] }}
                                </h2>
                                <span class="text-sm font-bold text-[#0f5c41] dark:text-emerald-400">
                                    {{ $mountain['elevation'] }}
                                </span>
                            </div>

                            <p class="t-muted mt-0.5 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                📍 {{ $mountain['location'] }}
                            </p>
                        </div>

                        <a
                            href="{{ url()->previous() }}"
                            title="Tutup Detail"
                            class="t-btn-outline flex h-8 w-8 items-center justify-center rounded-full border text-xs font-bold transition {{ $isLight ? 'border-slate-200 bg-slate-50 text-slate-500 hover:bg-slate-100' : 'border-emerald-800 bg-[#091913] text-emerald-200 hover:bg-emerald-950' }}"
                        >
                            ✕
                        </a>
                    </div>

                    {{-- 3 Status Box (Status Jalur, Sisa Kuota, Cuaca) --}}
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="t-subbox rounded-xl border p-3 {{ $isLight ? 'border-slate-200/80 bg-slate-50/70' : 'border-emerald-900/60 bg-[#091913]' }}">
                            <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Status Jalur</div>
                            <div class="t-heading mt-1 flex items-center gap-1.5 text-xs font-bold {{ $isLight ? 'text-slate-800' : 'text-white' }}">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                {{ $mountain['status'] }}
                            </div>
                        </div>

                        <div class="t-subbox rounded-xl border p-3 {{ $isLight ? 'border-slate-200/80 bg-slate-50/70' : 'border-emerald-900/60 bg-[#091913]' }}">
                            <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Sisa Kuota Hari Ini</div>
                            <div class="t-heading mt-1 flex items-center gap-1.5 text-xs font-bold {{ $isLight ? 'text-slate-800' : 'text-white' }}">
                                <span class="text-amber-500">🎫</span>
                                {{ $mountain['quota'] }}
                            </div>
                        </div>

                        <div class="t-subbox rounded-xl border p-3 {{ $isLight ? 'border-slate-200/80 bg-slate-50/70' : 'border-emerald-900/60 bg-[#091913]' }}">
                            <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Cuaca Pelawangan</div>
                            <div class="t-heading mt-1 flex items-center gap-1.5 text-xs font-bold {{ $isLight ? 'text-slate-800' : 'text-white' }}">
                                <span class="text-amber-400">☀️</span>
                                {{ $mountain['weather'] }}
                            </div>
                        </div>
                    </div>

                    {{-- 5 TAB NAVIGASI UTAMA --}}
                    <div class="t-divider mt-5 flex flex-wrap items-center gap-2 border-b pb-4 {{ $isLight ? 'border-slate-200/80' : 'border-emerald-900/60' }}">
                        <button type="button" data-main-tab="rombongan" onclick="switchMainTab('rombongan')" class="main-tab-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                            <span>👥 Rombongan</span>
                            <span class="rounded-full bg-amber-400/20 px-1.5 py-0.2 text-[10px] font-bold">3</span>
                        </button>

                        <button type="button" data-main-tab="porter" onclick="switchMainTab('porter')" class="main-tab-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                            <span>🧭 List Porter &amp; Guide</span>
                            <span class="rounded-full bg-amber-400/20 px-1.5 py-0.2 text-[10px] font-bold">18</span>
                        </button>

                        <button type="button" data-main-tab="sewa" onclick="switchMainTab('sewa')" class="main-tab-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                            <span>⛺ Katalog Sewa</span>
                            <span class="rounded-full bg-amber-400/20 px-1.5 py-0.2 text-[10px] font-bold">24</span>
                        </button>

                        <button type="button" data-main-tab="store" onclick="switchMainTab('store')" class="main-tab-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                            <span>🏪 Store</span>
                        </button>

                        <button type="button" data-main-tab="paket" onclick="switchMainTab('paket')" class="main-tab-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                            <span>🎒 Paket All-In</span>
                        </button>
                    </div>

                    {{-- =========================================================
                         TAB 1: ROMBONGAN SIAP BERANGKAT (Gambar 5)
                    ========================================================= --}}
                    <div id="tab-panel-rombongan" class="main-tab-panel mt-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="t-heading text-sm font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                    Rombongan Siap Berangkat
                                </h3>
                                <p class="t-muted mt-0.5 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                    Gabung dengan tim terverifikasi yang kekurangan kuota logistik atau open trip resmi.
                                </p>
                            </div>

                            {{-- Sub-Filter Rombongan --}}
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" onclick="filterSub('rombongan', 'all', this)" class="sub-pill active-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Semua</button>
                                <button type="button" onclick="filterSub('rombongan', 'publik', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Publik (Open Trip)</button>
                                <button type="button" onclick="filterSub('rombongan', 'privat', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Privat / Komunitas</button>
                            </div>
                        </div>

                        <div class="mt-4 space-y-3">
                            @foreach($rombonganList as $item)
                                <div
                                    data-group="rombongan"
                                    data-cat="{{ $item['type'] }}"
                                    class="t-subbox flex flex-col justify-between gap-3 rounded-xl border p-4 sm:flex-row sm:items-center {{ $isLight ? 'border-slate-200/80 bg-slate-50/50' : 'border-emerald-900/60 bg-[#091913]' }}"
                                >
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="t-heading text-xs font-bold sm:text-sm {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                                {{ $item['title'] }}
                                            </h4>
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $item['type'] === 'publik' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300' }}">
                                                {{ $item['type_label'] }}
                                            </span>
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:bg-amber-950/80 dark:text-amber-300">
                                                {{ $item['slots_left'] }}
                                            </span>
                                        </div>

                                        <div class="t-muted mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-[11px] {{ $isLight ? 'text-slate-600' : 'text-emerald-100/70' }}">
                                            <span>Leader: <strong>{{ $item['leader'] }}</strong></span>
                                            <span>Berangkat: <strong>{{ $item['date'] }}</strong></span>
                                            <span>Rute: <strong>{{ $item['route'] }}</strong></span>
                                            <span>Kuota: <strong>{{ $item['quota'] }}</strong></span>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        class="shrink-0 rounded-lg bg-[#0f5c41] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#147251] cursor-pointer"
                                    >
                                        + Gabung Rombongan
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- =========================================================
                         TAB 2: LIST PORTER & GUIDE (Gambar 4)
                    ========================================================= --}}
                    <div id="tab-panel-porter" class="main-tab-panel mt-5 hidden">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="t-heading text-sm font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                        Daftar Porter &amp; Pemandu Resmi TNGR
                                    </h3>
                                    <span class="t-badge-green rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                        Terverifikasi Asosiasi
                                    </span>
                                </div>
                                <p class="t-muted mt-0.5 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                    Mitra warga lokal terverifikasi APGI &amp; TNGR dengan standar muatan manusiawi dan tarif resmi paguyuban.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 space-y-3">
                            @foreach($porters as $porter)
                                <div class="t-subbox flex flex-col justify-between gap-4 rounded-xl border p-4 sm:flex-row sm:items-center {{ $isLight ? 'border-slate-200/80 bg-white' : 'border-emerald-900/60 bg-[#091913]' }}">
                                    <div class="flex items-start gap-3.5">
                                        <div class="shrink-0 text-center">
                                            <img src="{{ $porter['avatar'] }}" alt="{{ $porter['name'] }}" class="h-12 w-12 rounded-xl object-cover">
                                            <span class="mt-1 block rounded bg-emerald-100 px-1.5 py-0.5 text-[9px] font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                                {{ $porter['status'] }}
                                            </span>
                                            <span class="block text-[9px] text-slate-400">{{ $porter['substatus'] }}</span>
                                        </div>

                                        <div>
                                            <h4 class="t-heading text-xs font-bold sm:text-sm {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                                {{ $porter['name'] }} <span class="text-emerald-500">✔</span>
                                            </h4>

                                            <div class="mt-1 flex flex-wrap gap-1.5">
                                                @foreach($porter['badges'] as $badge)
                                                    <span class="t-chip rounded border px-2 py-0.5 text-[10px] font-medium {{ $isLight ? 'border-slate-200 bg-slate-50 text-slate-600' : 'border-emerald-900 bg-[#0d211a] text-emerald-200/80' }}">
                                                        {{ $badge }}
                                                    </span>
                                                @endforeach
                                            </div>

                                            <p class="t-muted mt-1.5 text-[11px] leading-relaxed {{ $isLight ? 'text-slate-600' : 'text-emerald-100/70' }}">
                                                <strong>Spesialisasi:</strong> {{ $porter['specialty'] }}
                                            </p>

                                            <div class="mt-2 text-xs font-extrabold text-[#0f5c41] dark:text-emerald-400">
                                                {{ $porter['price'] }} <span class="font-normal text-slate-400">{{ $porter['unit'] }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex shrink-0 flex-row items-center justify-between gap-2 sm:flex-col sm:items-end">
                                        <div class="text-xs font-bold text-amber-500">
                                            ★ {{ $porter['rating'] }} <span class="font-normal text-slate-400">({{ $porter['reviews'] }})</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <a href="#wa" class="t-btn-outline rounded-lg border px-2.5 py-1.5 text-[11px] font-semibold {{ $isLight ? 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'border-emerald-800 bg-[#0d211a] text-emerald-100' }}">
                                                💬 WhatsApp
                                            </a>
                                            <button type="button" class="rounded-lg bg-[#0f5c41] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#147251] cursor-pointer">
                                                {{ $porter['cta'] }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- =========================================================
                         TAB 3: KATALOG SEWA ALAT (Gambar 3)
                    ========================================================= --}}
                    <div id="tab-panel-sewa" class="main-tab-panel mt-5 hidden">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="t-heading text-sm font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                        Katalog Sewa Alat Siap di Basecamp Rinjani
                                    </h3>
                                    <span class="t-badge-green rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                        Terverifikasi TNGR &amp; APGI
                                    </span>
                                </div>
                                <p class="t-muted mt-0.5 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                    Peralatan sewa rekomendasi resmi TNGR &amp; APGI untuk menghadapi cuaca ekstrem punggungan Rinjani &amp; Danau Segara Anak.
                                </p>
                            </div>
                            <a href="#sop-sewa" class="text-[11px] font-semibold text-[#0f5c41] dark:text-emerald-400 hover:underline">
                                SOP &amp; Jaminan Unit &rarr;
                            </a>
                        </div>

                        {{-- Sub-Filter Sewa --}}
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <button type="button" onclick="filterSub('sewa', 'all', this)" class="sub-pill active-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Semua (24)</button>
                            <button type="button" onclick="filterSub('sewa', 'tenda', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Tenda Badai / 4 Season</button>
                            <button type="button" onclick="filterSub('sewa', 'sleeping-bag', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Sleeping Bag Extreme (0°C)</button>
                            <button type="button" onclick="filterSub('sewa', 'carrier', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Carrier &amp; Raincover</button>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            @foreach($sewaItems as $item)
                                <div
                                    data-group="sewa"
                                    data-cat="{{ $item['category'] }}"
                                    class="t-subbox flex flex-col justify-between rounded-xl border p-3.5 {{ $isLight ? 'border-slate-200/80 bg-white' : 'border-emerald-900/60 bg-[#091913]' }}"
                                >
                                    <div class="flex gap-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                        <div>
                                            <span class="t-badge-green inline-block rounded px-1.5 py-0.5 text-[9px] font-bold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                                {{ $item['stock'] }}
                                            </span>
                                            <h4 class="t-heading mt-1 text-xs font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                                {{ $item['name'] }}
                                            </h4>
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @foreach($item['tags'] as $tag)
                                                    <span class="t-chip rounded border px-1.5 py-0.5 text-[9px] {{ $isLight ? 'border-slate-200 bg-slate-50 text-slate-500' : 'border-emerald-900 bg-[#0d211a] text-emerald-200/70' }}">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="t-divider mt-3 flex items-center justify-between border-t pt-2.5 {{ $isLight ? 'border-slate-100' : 'border-emerald-900/50' }}">
                                        <div class="text-xs font-extrabold text-[#0f5c41] dark:text-emerald-400">
                                            {{ $item['price'] }} <span class="font-normal text-slate-400">{{ $item['unit'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" class="t-btn-outline rounded-lg border px-2.5 py-1 text-[11px] font-semibold {{ $isLight ? 'border-slate-200 text-slate-600' : 'border-emerald-800 text-emerald-200' }}">Detail</button>
                                            <button type="button" class="rounded-lg bg-[#0f5c41] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#147251] cursor-pointer">+ Sewa</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- =========================================================
                         TAB 4: STORE (Gambar 2)
                    ========================================================= --}}
                    <div id="tab-panel-store" class="main-tab-panel mt-5 hidden">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="t-heading text-sm font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                        Store ABC Outdoor &amp; Camp Supplies
                                    </h3>
                                    <span class="t-badge-green rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                        Mitra Resmi TNGR &amp; APGI
                                    </span>
                                </div>
                                <p class="t-muted mt-0.5 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                    Kebutuhan logistik, bahan bakar, P3K, dan perlengkapan siap angkut di Jl. Pariwisata Sembalun Lawang (50m dari Pos Registrasi TNGR).
                                </p>
                            </div>
                            <a href="#lokasi-store" class="text-[11px] font-semibold text-[#0f5c41] dark:text-emerald-400 hover:underline">
                                Info Lokasi Basecamp &rarr;
                            </a>
                        </div>

                        {{-- Sub-Filter Store --}}
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <button type="button" onclick="filterSub('store', 'all', this)" class="sub-pill active-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Semua (28)</button>
                            <button type="button" onclick="filterSub('store', 'gas', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Gas &amp; Bahan Bakar</button>
                            <button type="button" onclick="filterSub('store', 'p3k', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">P3K &amp; Emergency</button>
                            <button type="button" onclick="filterSub('store', 'logistik', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Logistik &amp; Makanan</button>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            @foreach($storeItems as $item)
                                <div
                                    data-group="store"
                                    data-cat="{{ $item['category'] }}"
                                    class="t-subbox flex flex-col justify-between rounded-xl border p-3.5 {{ $isLight ? 'border-slate-200/80 bg-white' : 'border-emerald-900/60 bg-[#091913]' }}"
                                >
                                    <div class="flex gap-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                        <div>
                                            <span class="t-badge-green inline-block rounded px-1.5 py-0.5 text-[9px] font-bold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                                {{ $item['stock'] }}
                                            </span>
                                            <h4 class="t-heading mt-1 text-xs font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                                {{ $item['name'] }}
                                            </h4>
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @foreach($item['tags'] as $tag)
                                                    <span class="t-chip rounded border px-1.5 py-0.5 text-[9px] {{ $isLight ? 'border-slate-200 bg-slate-50 text-slate-500' : 'border-emerald-900 bg-[#0d211a] text-emerald-200/70' }}">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="t-divider mt-3 flex items-center justify-between border-t pt-2.5 {{ $isLight ? 'border-slate-100' : 'border-emerald-900/50' }}">
                                        <div class="text-xs font-extrabold text-[#0f5c41] dark:text-emerald-400">
                                            {{ $item['price'] }} <span class="font-normal text-slate-400">{{ $item['unit'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" class="t-btn-outline rounded-lg border px-2.5 py-1 text-[11px] font-semibold {{ $isLight ? 'border-slate-200 text-slate-600' : 'border-emerald-800 text-emerald-200' }}">Detail</button>
                                            <button type="button" class="rounded-lg bg-[#0f5c41] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#147251] cursor-pointer">{{ $item['cta'] }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- =========================================================
                         TAB 5: PAKET ALL-IN RINJANI (Gambar 1)
                    ========================================================= --}}
                    <div id="tab-panel-paket" class="main-tab-panel mt-5 hidden">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="t-heading text-sm font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                        Paket Pendakian All-In Rinjani
                                    </h3>
                                    <span class="t-badge-green rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isLight ? 'bg-emerald-50 text-emerald-700' : 'bg-emerald-950 text-emerald-300' }}">
                                        Mitra Resmi TNGR &amp; APGI
                                    </span>
                                </div>
                                <p class="t-muted mt-0.5 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                    Paket ekspedisi bebas ribet: sudah termasuk tiket simaksi, guide berlisensi APGI, porter logistik, tenda dome premium, dan makan 3x sehari.
                                </p>
                            </div>
                            <a href="#sop-paket" class="text-[11px] font-semibold text-[#0f5c41] dark:text-emerald-400 hover:underline">
                                SOP &amp; Fasilitas Paket &rarr;
                            </a>
                        </div>

                        {{-- Sub-Filter Paket --}}
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <button type="button" onclick="filterSub('paket', 'all', this)" class="sub-pill active-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Semua Paket (5)</button>
                            <button type="button" onclick="filterSub('paket', 'open-trip', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Open Trip (Hemat)</button>
                            <button type="button" onclick="filterSub('paket', 'private-trip', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Private Trip (Eksklusif)</button>
                            <button type="button" onclick="filterSub('paket', 'family-vip', this)" class="sub-pill rounded-full px-3 py-1 text-[11px] font-semibold cursor-pointer">Family &amp; VIP Camp</button>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach($paketList as $paket)
                                <div
                                    data-group="paket"
                                    data-cat="{{ $paket['category'] }}"
                                    class="t-subbox flex flex-col overflow-hidden rounded-xl border {{ $isLight ? 'border-slate-200/80 bg-white' : 'border-emerald-900/60 bg-[#091913]' }}"
                                >
                                    <div class="relative h-36 w-full overflow-hidden">
                                        <img src="{{ $paket['image'] }}" alt="{{ $paket['title'] }}" class="h-full w-full object-cover">
                                        <span class="absolute top-2.5 left-2.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold text-slate-900 shadow-xs">
                                            {{ $paket['badge_top'] }}
                                        </span>
                                        <span class="absolute right-2.5 bottom-2.5 rounded bg-black/75 px-2 py-0.5 text-[10px] font-bold text-white">
                                            {{ $paket['duration'] }}
                                        </span>
                                    </div>

                                    <div class="flex flex-1 flex-col p-3.5">
                                        <h4 class="t-heading text-xs font-bold leading-snug sm:text-sm {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                            {{ $paket['title'] }}
                                        </h4>

                                        <div class="mt-1 text-[11px] text-slate-400">
                                            <span class="font-bold text-amber-500">★ {{ $paket['rating'] }}</span> ({{ $paket['trips'] }}) • {{ $paket['note'] }}
                                        </div>

                                        <div class="mt-2.5 flex flex-wrap gap-1">
                                            @foreach($paket['features'] as $feat)
                                                <span class="t-chip rounded border px-2 py-0.5 text-[10px] {{ $isLight ? 'border-slate-200 bg-slate-50 text-slate-600' : 'border-emerald-900 bg-[#0d211a] text-emerald-200/75' }}">
                                                    {{ $feat }}
                                                </span>
                                            @endforeach
                                        </div>

                                        <div class="t-divider mt-4 flex items-center justify-between border-t pt-3 {{ $isLight ? 'border-slate-100' : 'border-emerald-900/50' }}">
                                            <div>
                                                <span class="block text-[9px] font-bold tracking-wider text-slate-400 uppercase">Harga Per Orang</span>
                                                <span class="text-sm font-extrabold text-[#0f5c41] dark:text-emerald-400">
                                                    {{ $paket['price'] }} <span class="text-[11px] font-normal text-slate-400">{{ $paket['unit'] }}</span>
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <button type="button" class="t-btn-outline rounded-lg border px-2.5 py-1.5 text-[11px] font-semibold {{ $isLight ? 'border-slate-200 text-slate-600' : 'border-emerald-800 text-emerald-200' }}">Detail</button>
                                                <button type="button" class="rounded-lg bg-[#0f5c41] px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-[#147251] cursor-pointer">+ Booking</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- FOOTER POSKO BASECAMP DI BAWAH PANEL --}}
                    <div class="t-subbox mt-6 flex flex-col justify-between gap-3 rounded-xl border p-3.5 sm:flex-row sm:items-center {{ $isLight ? 'border-slate-200/80 bg-slate-50/70' : 'border-emerald-900/60 bg-[#091913]' }}">
                        <div class="flex items-start gap-2.5">
                            <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-500"></span>
                            <div>
                                <div class="t-heading text-xs font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                    {{ $mountain['basecamp_status'] }}
                                </div>
                                <div class="t-muted text-[11px] {{ $isLight ? 'text-slate-500' : 'text-emerald-100/60' }}">
                                    {{ $mountain['basecamp_note'] }}
                                </div>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="shrink-0 rounded-lg bg-[#0f5c41] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#147251] cursor-pointer"
                        >
                            📅 Konsultasi &amp; Reservasi Paket
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    let activeMainTab = 'rombongan';

    function isLightMode() {
        return document.getElementById('mountain-detail-app').dataset.theme === 'light';
    }

    function styleTabsAndPills() {
        const light = isLightMode();

        // Main Tabs
        document.querySelectorAll('.main-tab-btn').forEach((btn) => {
            const isActive = btn.dataset.mainTab === activeMainTab;
            btn.classList.remove('bg-[#0f5c41]', 'text-white', 'text-slate-600', 'text-emerald-200/80', 'hover:bg-slate-100', 'hover:bg-emerald-950');

            if (isActive) {
                btn.classList.add('bg-[#0f5c41]', 'text-white');
            } else if (light) {
                btn.classList.add('text-slate-600', 'hover:bg-slate-100');
            } else {
                btn.classList.add('text-emerald-200/80', 'hover:bg-emerald-950');
            }
        });

        // Sub Pills
        document.querySelectorAll('.sub-pill').forEach((pill) => {
            const isActive = pill.classList.contains('active-pill');
            pill.classList.remove('bg-[#0f5c41]', 'text-white', 'bg-slate-100', 'text-slate-600', 'bg-[#091913]', 'text-emerald-200/80');

            if (isActive) {
                pill.classList.add('bg-[#0f5c41]', 'text-white');
            } else if (light) {
                pill.classList.add('bg-slate-100', 'text-slate-600');
            } else {
                pill.classList.add('bg-[#091913]', 'text-emerald-200/80');
            }
        });
    }

    function switchMainTab(tabName) {
        activeMainTab = tabName;
        document.querySelectorAll('.main-tab-panel').forEach((panel) => {
            panel.classList.toggle('hidden', panel.id !== 'tab-panel-' + tabName);
        });
        styleTabsAndPills();
    }

    function filterSub(group, category, clickedBtn) {
        const parent = clickedBtn.parentElement;
        parent.querySelectorAll('.sub-pill').forEach((btn) => btn.classList.remove('active-pill'));
        clickedBtn.classList.add('active-pill');

        document.querySelectorAll(`[data-group="${group}"]`).forEach((card) => {
            const show = category === 'all' || card.dataset.cat === category;
            card.classList.toggle('hidden', !show);
        });

        styleTabsAndPills();
    }

    function applyPageTheme(theme) {
        const light = theme === 'light';
        const app = document.getElementById('mountain-detail-app');
        app.dataset.theme = theme;

        app.classList.toggle('bg-[#f4f7f5]', light);
        app.classList.toggle('text-slate-900', light);
        app.classList.toggle('bg-[#07130f]', !light);
        app.classList.toggle('text-slate-100', !light);

        document.getElementById('icon-sun').classList.toggle('hidden', light);
        document.getElementById('icon-moon').classList.toggle('hidden', !light);
        document.getElementById('theme-label').textContent = light ? 'Mode Gelap' : 'Mode Terang';

        document.querySelectorAll('.t-card').forEach((el) => {
            el.classList.toggle('border-slate-200/90', light);
            el.classList.toggle('bg-white', light);
            el.classList.toggle('border-emerald-900/60', !light);
            el.classList.toggle('bg-[#0d211a]', !light);
        });

        document.querySelectorAll('.t-subbox').forEach((el) => {
            el.classList.toggle('border-slate-200/80', light);
            el.classList.toggle('border-emerald-900/60', !light);
            if (!light) {
                el.classList.remove('bg-white', 'bg-slate-50/70', 'bg-slate-50/50');
                el.classList.add('bg-[#091913]');
            } else {
                el.classList.remove('bg-[#091913]');
                el.classList.add('bg-white');
            }
        });

        document.querySelectorAll('.t-heading').forEach((el) => {
            el.classList.toggle('text-slate-900', light);
            el.classList.toggle('text-white', !light);
        });

        document.querySelectorAll('.t-muted').forEach((el) => {
            el.classList.toggle('text-slate-600', light);
            el.classList.toggle('text-emerald-100/70', !light);
        });

        document.querySelectorAll('.t-chip').forEach((el) => {
            el.classList.toggle('border-slate-200', light);
            el.classList.toggle('bg-slate-50', light);
            el.classList.toggle('text-slate-600', light);
            el.classList.toggle('border-emerald-900', !light);
            el.classList.toggle('bg-[#0d211a]', !light);
            el.classList.toggle('text-emerald-200/80', !light);
        });

        document.querySelectorAll('.t-btn-outline').forEach((el) => {
            el.classList.toggle('border-slate-200', light);
            el.classList.toggle('bg-white', light);
            el.classList.toggle('text-slate-700', light);
            el.classList.toggle('border-emerald-800', !light);
            el.classList.toggle('bg-[#0d211a]', !light);
            el.classList.toggle('text-emerald-100', !light);
        });

        document.querySelectorAll('.t-select').forEach((el) => {
            el.classList.toggle('border-slate-200', light);
            el.classList.toggle('bg-white', light);
            el.classList.toggle('text-slate-700', light);
            el.classList.toggle('border-emerald-800/80', !light);
            el.classList.toggle('bg-[#091913]', !light);
            el.classList.toggle('text-emerald-100', !light);
        });

        styleTabsAndPills();
    }

    function togglePageTheme() {
        const next = isLightMode() ? 'dark' : 'light';
        applyPageTheme(next);

        fetch('/theme/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ theme: next })
        }).catch(() => {});
    }

    // Inisialisasi awal
    switchMainTab('rombongan');
</script>
@endsection