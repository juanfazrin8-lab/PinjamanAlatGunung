@extends('admin.layouts.app')

{{-- @section('title', 'Pengaturan Toko')
@section('subtitle', 'Atur informasi toko, jam operasional, kebijakan sewa, dan kontak.')
@section('icon', 'settings') --}}

@section('header_title', 'Pengaturan Toko')
@section('header_subtitle', 'Atur informasi toko, jam operasional, kebijakan sewa, dan kontak.')
@section('header_icon', 'settings')

@section('content')
@php
    $navItems = [
        [
            'key' => 'profil_toko',
            'title' => 'Profil Toko',
            'desc' => 'Informasi dan identitas toko',
            'icon' => 'store',
        ],
        [
            'key' => 'akun_pengelola',
            'title' => 'Akun Pengelola',
            'desc' => 'Kelola akun Pengelola Toko',
            'icon' => 'users',
        ],
        [
            'key' => 'preferensi_sistem',
            'title' => 'Preferensi Sistem',
            'desc' => 'Pengaturan umum aplikasi',
            'icon' => 'sliders',
        ],
        [
            'key' => 'manajemen_layanan',
            'title' => 'Manajemen Layanan',
            'desc' => 'Aktifkan, nonaktifkan, dan atur layanan',
            'icon' => 'layers',
        ],
        [
            'key' => 'notifikasi',
            'title' => 'Notifikasi',
            'desc' => 'Pengaturan pemberitahuan',
            'icon' => 'bell',
        ],
        [
            'key' => 'backup_data',
            'title' => 'Backup & Data',
            'desc' => 'Cadangkan dan pulihkan data',
            'icon' => 'database',
        ],
    ];

    $daysOfWeek = [
        ['key' => 'Sen', 'label' => 'Sen', 'checked' => true],
        ['key' => 'Sel', 'label' => 'Sel', 'checked' => true],
        ['key' => 'Rab', 'label' => 'Rab', 'checked' => true],
        ['key' => 'Kam', 'label' => 'Kam', 'checked' => true],
        ['key' => 'Jum', 'label' => 'Jum', 'checked' => false],
        ['key' => 'Sab', 'label' => 'Sab', 'checked' => true],
        ['key' => 'Min', 'label' => 'Min', 'checked' => false],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- Banner Feedback --}}
    <div id="settings-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="settings-toast-msg"></span>
        <button type="button" id="settings-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- Grid Utama: Sidebar Navigasi Pengaturan (Kiri) & Form Pengaturan (Kanan) --}}
    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-12">
        {{-- Kolom Kiri: Navigasi Pengaturan --}}
        <aside class="overflow-hidden rounded-xl border border-slate-200/90 bg-white p-2.5 shadow-2xs lg:col-span-3 dark:border-emerald-700/40 dark:bg-[#062717]">
            <nav aria-label="Menu Pengaturan Toko" class="space-y-1">
                @foreach ($navItems as $nav)
                    @php $isActive = $nav['key'] === 'profil_toko'; @endphp
                    <button
                        type="button"
                        data-settings-tab="{{ $nav['key'] }}"
                        class="settings-nav-btn flex w-full cursor-pointer items-start gap-2.5 rounded-xl px-3 py-2.5 text-left transition {{ $isActive ? 'border-l-4 border-[#065f32] bg-emerald-50/85 text-slate-900 dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-white' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 dark:text-emerald-100/85 dark:hover:bg-emerald-950/40' }}"
                    >
                        <div class="mt-0.5 shrink-0 {{ $isActive ? 'text-[#065f32] dark:text-emerald-300' : 'text-slate-500 dark:text-emerald-300/70' }}">
                            @if ($nav['icon'] === 'store')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                                </svg>
                            @elseif ($nav['icon'] === 'users')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            @elseif ($nav['icon'] === 'sliders')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                </svg>
                            @elseif ($nav['icon'] === 'layers')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                </svg>
                            @elseif ($nav['icon'] === 'bell')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            @else
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <ellipse cx="12" cy="5" rx="8" ry="3" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3" />
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="text-xs font-extrabold leading-snug {{ $isActive ? 'text-[#065f32] dark:text-emerald-300' : 'text-slate-800 dark:text-white' }}">
                                {{ $nav['title'] }}
                            </div>
                            <div class="mt-0.5 text-[11px] leading-snug text-slate-500 dark:text-emerald-200/70">
                                {{ $nav['desc'] }}
                            </div>
                        </div>
                    </button>
                @endforeach
            </nav>
        </aside>

        {{-- Kolom Kanan: Panel Konten Pengaturan --}}
        <section class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs lg:col-span-9 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Header Panel --}}
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-3.5 dark:border-emerald-800/50">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50/80 text-[#065f32] dark:border-emerald-700/60 dark:bg-emerald-950/70 dark:text-emerald-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                    </svg>
                </div>
                <div>
                    <h2 id="settings-panel-title" class="text-sm font-extrabold text-slate-900 dark:text-white">Profil Toko</h2>
                    <p id="settings-panel-subtitle" class="text-xs text-slate-500 dark:text-emerald-200/75">
                        Atur informasi utama toko yang ditampilkan pada sistem.
                    </p>
                </div>
            </div>

            {{-- Form Profil Toko --}}
            <form id="store-profile-form" class="space-y-4 p-5 text-xs">
                {{-- Bagian Atas: Logo Toko (Kiri) + Informasi Toko (Kanan) --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-12">
                    {{-- Upload Logo Toko --}}
                    <div class="flex flex-col items-center md:col-span-4">
                        <div class="group relative flex h-40 w-40 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs dark:border-emerald-700/60 dark:bg-[#041d11]">
                            <div id="store-logo-default" class="flex h-full w-full flex-col items-center justify-center p-3 text-center">
                                <svg class="h-20 w-24" viewBox="0 0 120 84" fill="none">
                                    <path d="M18 66L46 24l17 25 14-19 25 36H18z" fill="#065f32" />
                                    <path d="M32 66L49 41l10 14 11-13 16 24H32z" fill="#10b981" opacity="0.85" />
                                    <path d="M14 68c18-6 74-6 92 0" stroke="#065f32" stroke-width="2.5" stroke-linecap="round" />
                                </svg>
                                <span class="-mt-1 text-base font-extrabold tracking-tight text-slate-900 dark:text-white">
                                    Hike<span class="text-[#065f32] dark:text-emerald-400">Mate</span>
                                </span>
                            </div>

                            <img id="store-logo-preview" src="" alt="Logo Toko" class="hidden h-full w-full object-cover">

                            <label
                                for="store-logo-input"
                                title="Ubah Logo Toko"
                                class="absolute right-2 bottom-2 flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-[#065f32] text-white shadow-sm transition hover:bg-[#054c28]"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                <input type="file" id="store-logo-input" accept="image/jpeg,image/png" class="hidden">
                            </label>
                        </div>

                        <div class="mt-2.5 text-center">
                            <div class="text-xs font-extrabold text-slate-900 dark:text-white">Logo Toko</div>
                            <div class="mt-0.5 text-[11px] font-medium text-slate-500 dark:text-emerald-200/75">
                                Format: JPG, JPEG, PNG
                            </div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-emerald-200/75">
                                Maksimal: 2 MB
                            </div>
                        </div>
                    </div>

                    {{-- Informasi Toko --}}
                    <div class="space-y-3 md:col-span-8">
                        <div class="flex items-center gap-1.5 rounded-lg bg-emerald-50/75 px-3 py-1.5 text-xs font-extrabold text-[#065f32] dark:bg-emerald-950/60 dark:text-emerald-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                            </svg>
                            <span>Informasi Toko</span>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="store-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                    Nama Toko <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="store-name"
                                    value="HikeMate Outdoor Store"
                                    required
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                >
                            </div>

                            <div>
                                <label for="store-business-type" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                    Jenis Usaha
                                </label>
                                <select
                                    id="store-business-type"
                                    class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                >
                                    <option value="Rental Peralatan Outdoor" selected>Rental Peralatan Outdoor</option>
                                    <option value="Open Trip & Jasa Porter">Open Trip &amp; Jasa Porter</option>
                                    <option value="Rental & Open Trip Lengkap">Rental &amp; Open Trip Lengkap</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="store-description" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                Deskripsi Toko
                            </label>
                            <textarea
                                id="store-description"
                                rows="3"
                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >Penyewaan alat outdoor dan perlengkapan pendakian dengan layanan lengkap, terpercaya, dan siap mendukung setiap perjalanan ke gunung.</textarea>
                        </div>
                    </div>
                </div>

                {{-- Bagian Kontak & Alamat --}}
                <div class="space-y-3 pt-1">
                    <div class="flex items-center gap-1.5 rounded-lg bg-emerald-50/75 px-3 py-1.5 text-xs font-extrabold text-[#065f32] dark:bg-emerald-950/60 dark:text-emerald-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>Kontak &amp; Alamat</span>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="store-whatsapp" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                No. WhatsApp <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <input
                                    type="text"
                                    id="store-whatsapp"
                                    value="0812-3456-7890"
                                    required
                                    class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="store-email" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                Email
                            </label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <input
                                    type="email"
                                    id="store-email"
                                    value="hikemate@outdoor.id"
                                    class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                >
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="store-address" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Alamat Toko <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                <circle cx="12" cy="11" r="3" />
                            </svg>
                            <input
                                type="text"
                                id="store-address"
                                value="Jl. Melati No. 12, Bekasi, Jawa Barat 17144"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>
                </div>

                {{-- Bagian Bawah: Jam Operasional (Kiri) + Media Sosial (Kanan) --}}
                <div class="grid grid-cols-1 gap-4 pt-1 md:grid-cols-12">
                    {{-- Jam Operasional --}}
                    <div class="space-y-3 md:col-span-6">
                        <div class="flex items-center gap-1.5 rounded-lg bg-emerald-50/75 px-3 py-1.5 text-xs font-extrabold text-[#065f32] dark:bg-emerald-950/60 dark:text-emerald-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                            </svg>
                            <span>Jam Operasional</span>
                        </div>

                        <div>
                            <div class="mb-1.5 font-bold text-slate-800 dark:text-white">Hari Operasional</div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                @foreach ($daysOfWeek as $day)
                                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-slate-700 dark:text-emerald-100">
                                        <input
                                            type="checkbox"
                                            name="operating_days[]"
                                            value="{{ $day['key'] }}"
                                            @checked($day['checked'])
                                            class="h-3.5 w-3.5 cursor-pointer rounded border-slate-300 accent-[#065f32]"
                                        >
                                        <span>{{ $day['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="store-open-time" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                    Jam Buka <span class="text-rose-600">*</span>
                                </label>
                                <div class="relative">
                                    <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                    </svg>
                                    <input
                                        type="text"
                                        id="store-open-time"
                                        value="08:00"
                                        required
                                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="store-close-time" class="mb-1 block font-bold text-slate-800 dark:text-white">
                                    Jam Tutup <span class="text-rose-600">*</span>
                                </label>
                                <div class="relative">
                                    <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                    </svg>
                                    <input
                                        type="text"
                                        id="store-close-time"
                                        value="21:00"
                                        required
                                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Media Sosial (Opsional) --}}
                    <div class="space-y-2.5 md:col-span-6">
                        <div class="flex items-center gap-1.5 rounded-lg bg-emerald-50/75 px-3 py-1.5 text-xs font-extrabold text-[#065f32] dark:bg-emerald-950/60 dark:text-emerald-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="18" cy="5" r="3" />
                                <circle cx="6" cy="12" r="3" />
                                <circle cx="18" cy="19" r="3" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98" />
                            </svg>
                            <span>Media Sosial (Opsional)</span>
                        </div>

                        <div class="relative">
                            <span class="pointer-events-none absolute top-1/2 left-2.5 flex h-4 w-4 -translate-y-1/2 items-center justify-center rounded-sm bg-gradient-to-tr from-amber-500 via-pink-600 to-purple-600 text-[9px] font-bold text-white">
                                IG
                            </span>
                            <input
                                type="url"
                                id="store-instagram"
                                value="https://instagram.com/hikemate"
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>

                        <div class="relative">
                            <span class="pointer-events-none absolute top-1/2 left-2.5 flex h-4 w-4 -translate-y-1/2 items-center justify-center rounded-sm bg-slate-900 text-[9px] font-bold text-white dark:bg-black">
                                ♪
                            </span>
                            <input
                                type="url"
                                id="store-tiktok"
                                value="https://tiktok.com/@hikemate"
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>

                        <div class="relative">
                            <span class="pointer-events-none absolute top-1/2 left-2.5 flex h-4 w-4 -translate-y-1/2 items-center justify-center rounded-sm bg-rose-600 text-[9px] font-bold text-white">
                                ▶
                            </span>
                            <input
                                type="url"
                                id="store-youtube"
                                value="https://youtube.com/@hikemate"
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>
                </div>

                {{-- Footer Batal & Simpan Perubahan --}}
                <div class="flex items-center justify-end gap-2.5 border-t border-slate-100 pt-4 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-settings-btn"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:hover:bg-emerald-950/60"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                        </svg>
                        <span>Batal</span>
                    </button>

                    <button
                        type="submit"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-4 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const tabMeta = {
        profil_toko: {
            title: 'Profil Toko',
            subtitle: 'Atur informasi utama toko yang ditampilkan pada sistem.',
        },
        akun_pengelola: {
            title: 'Akun Pengelola',
            subtitle: 'Kelola akun Pengelola Toko, peran akses, dan keamanan kata sandi.',
        },
        preferensi_sistem: {
            title: 'Preferensi Sistem',
            subtitle: 'Pengaturan umum aplikasi, format tanggal, mata uang, dan tema.',
        },
        manajemen_layanan: {
            title: 'Manajemen Layanan',
            subtitle: 'Aktifkan, nonaktifkan, dan atur layanan penyewaan alat, porter, dan open trip.',
        },
        notifikasi: {
            title: 'Notifikasi',
            subtitle: 'Pengaturan pemberitahuan pesanan masuk, pembayaran, dan pengingat jadwal.',
        },
        backup_data: {
            title: 'Backup & Data',
            subtitle: 'Cadangkan dan pulihkan data transaksi, katalog, serta pengaturan sistem.',
        },
    };

    const toastEl = document.getElementById('settings-toast');
    const toastMsg = document.getElementById('settings-toast-msg');
    const panelTitle = document.getElementById('settings-panel-title');
    const panelSubtitle = document.getElementById('settings-panel-subtitle');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('settings-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    document.querySelectorAll('.settings-nav-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.settingsTab;
            document.querySelectorAll('.settings-nav-btn').forEach((b) => {
                b.className = 'settings-nav-btn flex w-full cursor-pointer items-start gap-2.5 rounded-xl border-l-4 border-transparent px-3 py-2.5 text-left text-slate-700 transition hover:bg-slate-50 dark:text-emerald-100/85 dark:hover:bg-emerald-950/40';
            });
            btn.className = 'settings-nav-btn flex w-full cursor-pointer items-start gap-2.5 rounded-xl border-l-4 border-[#065f32] bg-emerald-50/85 px-3 py-2.5 text-left text-slate-900 transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-white';

            if (key && tabMeta[key]) {
                panelTitle.textContent = tabMeta[key].title;
                panelSubtitle.textContent = tabMeta[key].subtitle;
                showToast(`Membuka bagian "${tabMeta[key].title}".`);
            }
        });
    });

    const logoInput = document.getElementById('store-logo-input');
    const logoPreview = document.getElementById('store-logo-preview');
    const logoDefault = document.getElementById('store-logo-default');

    logoInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            showToast('Format logo toko harus JPG, JPEG, atau PNG.');
            logoInput.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            showToast('Ukuran logo toko maksimal 2 MB.');
            logoInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = () => {
            if (logoPreview && logoDefault) {
                logoPreview.src = String(reader.result);
                logoPreview.classList.remove('hidden');
                logoDefault.classList.add('hidden');
            }
            showToast(`Logo "${file.name}" siap disimpan.`);
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('store-profile-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('store-name')?.value.trim() || 'HikeMate Outdoor Store';
        showToast(`Perubahan profil toko "${name}" berhasil disimpan.`);
    });

    document.getElementById('cancel-settings-btn')?.addEventListener('click', () => {
        showToast('Perubahan dibatalkan, nilai dikembalikan ke kondisi terakhir.');
    });
})();
</script>
@endpush