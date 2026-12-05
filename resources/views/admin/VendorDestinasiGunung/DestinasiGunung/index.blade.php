@extends('admin.layouts.app')

@section('title', 'Destinasi Gunung')
@section('subtitle', 'Kelola informasi gunung, jalur pendakian, dan titik basecamp.')
@section('icon', 'mountain')

@section('header_title', 'Destinasi Gunung')
@section('header_subtitle', 'Kelola informasi gunung, jalur pendakian, dan titik basecamp.')
@section('header_icon', 'mountain')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-mountains',
            'label' => 'Total Gunung',
            'value' => '12',
            'unit' => 'Destinasi',
            'icon' => 'mountain',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-active-mountains',
            'label' => 'Aktif',
            'value' => '11',
            'unit' => 'Destinasi',
            'icon' => 'check',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
        [
            'id' => 'stat-inactive-mountains',
            'label' => 'Nonaktif',
            'value' => '1',
            'unit' => 'Destinasi',
            'icon' => 'pause',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
    ];

    $mountains = [
        [
            'id' => 1,
            'name' => 'Gunung Semeru',
            'regency' => 'Kab. Lumajang',
            'province' => 'Jawa Timur',
            'elevation' => 3676,
            'description' => 'Gunung tertinggi di Pulau Jawa dengan panorama Ranu Kumbolo.',
            'full_description' => 'Gunung tertinggi di Pulau Jawa dengan panorama Ranu Kumbolo, padang edelweiss, dan puncak Mahameru.',
            'status' => 'Aktif',
            'theme' => 'semeru',
        ],
        [
            'id' => 2,
            'name' => 'Gunung Rinjani',
            'regency' => 'Kab. Lombok Utara',
            'province' => 'Nusa Tenggara Barat',
            'elevation' => 3726,
            'description' => 'Salah satu gunung tertinggi di Indonesia dengan Danau Segara Anak.',
            'full_description' => 'Salah satu gunung tertinggi di Indonesia dengan Danau Segara Anak, jalur Sembalun, dan Senaru.',
            'status' => 'Aktif',
            'theme' => 'rinjani',
        ],
        [
            'id' => 3,
            'name' => 'Gunung Gede Pangrango',
            'regency' => 'Kab. Bogor',
            'province' => 'Jawa Barat',
            'elevation' => 2958,
            'description' => 'Destinasi populer dengan jalur pendakian yang beragam.',
            'full_description' => 'Destinasi populer dengan jalur pendakian Cibodas, Gunung Putri, dan Selabintana serta Alun-Alun Suryakencana.',
            'status' => 'Aktif',
            'theme' => 'gede',
        ],
        [
            'id' => 4,
            'name' => 'Gunung Merbabu',
            'regency' => 'Kab. Magelang',
            'province' => 'Jawa Tengah',
            'elevation' => 3145,
            'description' => 'Gunung dengan padang edelweiss yang indah.',
            'full_description' => 'Gunung dengan padang sabana dan edelweiss yang luas melalui jalur Selo, Suwanting, dan Wekas.',
            'status' => 'Nonaktif',
            'theme' => 'merbabu',
        ],
        [
            'id' => 5,
            'name' => 'Gunung Prau',
            'regency' => 'Kab. Wonosobo',
            'province' => 'Jawa Tengah',
            'elevation' => 2565,
            'description' => 'Cocok untuk pendaki pemula dengan pemandangan sunrise yang memukau.',
            'full_description' => 'Cocok untuk pendaki pemula dengan pemandangan sunrise, bukit teletubbies, dan panorama Sindoro–Sumbing.',
            'status' => 'Aktif',
            'theme' => 'prau',
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 3 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'mountain')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                    @elseif ($card['icon'] === 'check')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 9v6M14 9v6" />
                        </svg>
                    @endif
                </div>

                <div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-emerald-200/80">
                        {{ $card['label'] }}
                    </div>
                    <div id="{{ $card['id'] }}" class="mt-0.5 text-2xl font-extrabold leading-tight tracking-tight text-slate-900 dark:text-white">
                        {{ $card['value'] }}
                    </div>
                    <div class="text-xs font-semibold text-slate-500 dark:text-emerald-200/75">
                        {{ $card['unit'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Banner Feedback Aksi --}}
    <div id="mountain-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="mountain-toast-msg"></span>
        <button type="button" id="mountain-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Destinasi) & Kanan (Panel Form Tambah / Edit) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Destinasi Gunung --}}
        <div id="mountain-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter, Urutkan & + Tambah Gunung --}}
            <div class="flex flex-wrap items-center gap-2.5 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[190px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="mountain-search-input"
                        placeholder="Cari nama gunung..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="mountain-status-filter"
                    aria-label="Filter status destinasi"
                    class="w-36 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>

                <select
                    id="mountain-sort-select"
                    aria-label="Urutkan destinasi"
                    class="w-44 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="default">Urutkan: Nama (A - Z)</option>
                    <option value="name_asc">Nama (A - Z)</option>
                    <option value="name_desc">Nama (Z - A)</option>
                    <option value="elev_desc">Ketinggian (Tertinggi)</option>
                    <option value="elev_asc">Ketinggian (Terendah)</option>
                </select>

                <button
                    type="button"
                    id="open-add-mountain-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Gunung</span>
                </button>
            </div>

            {{-- Tabel Destinasi Gunung --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-12 px-3 py-3 text-center">No.</th>
                            <th class="w-20 px-2 py-3 text-center">Foto</th>
                            <th class="px-3 py-3">Nama Gunung</th>
                            <th class="px-3 py-3">Lokasi</th>
                            <th class="px-3 py-3">Ketinggian</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-3 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="mountain-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="mountain-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 12 data
                </div>

                <div class="flex items-center gap-1" id="mountain-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="mountain-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="mountain-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="mountain-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Destinasi Gunung --}}
        <aside id="mountain-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="mountain-drawer-title" class="text-sm font-extrabold">Tambah / Edit Destinasi Gunung</h2>
                <button
                    type="button"
                    id="close-mountain-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="mountain-item-form" class="space-y-3.5 p-4 text-xs">
                <input type="hidden" id="form-mountain-id" value="">

                {{-- Nama Gunung --}}
                <div>
                    <label for="form-mountain-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Nama Gunung <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-mountain-name"
                        value="Gunung Semeru"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Lokasi (Kabupaten/Kota) --}}
                <div>
                    <label for="form-mountain-regency" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Lokasi (Kabupaten/Kota) <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-mountain-regency"
                        value="Kab. Lumajang"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Provinsi --}}
                <div>
                    <label for="form-mountain-province" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Provinsi <span class="text-rose-600">*</span>
                    </label>
                    <select
                        id="form-mountain-province"
                        class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                        <option value="Jawa Timur" selected>Jawa Timur</option>
                        <option value="Jawa Tengah">Jawa Tengah</option>
                        <option value="Jawa Barat">Jawa Barat</option>
                        <option value="Nusa Tenggara Barat">Nusa Tenggara Barat</option>
                        <option value="DI Yogyakarta">DI Yogyakarta</option>
                        <option value="Sumatera Barat">Sumatera Barat</option>
                    </select>
                </div>

                {{-- Ketinggian (mdpl) --}}
                <div>
                    <label for="form-mountain-elevation" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Ketinggian (mdpl) <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <input
                            type="text"
                            id="form-mountain-elevation"
                            value="3.676"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-8 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="form-mountain-desc" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Deskripsi <span class="text-rose-600">*</span>
                    </label>
                    <textarea
                        id="form-mountain-desc"
                        rows="3"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Gunung tertinggi di Pulau Jawa dengan panorama Ranu Kumbolo, padang edelweiss, dan puncak Mahameru.</textarea>
                </div>

                {{-- Foto Gunung --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">Foto Gunung</div>
                    <div class="flex items-center gap-3">
                        <div class="relative h-20 w-28 shrink-0 overflow-visible rounded-xl border border-slate-200 bg-sky-50 dark:border-emerald-700/60 dark:bg-emerald-950/60">
                            <button
                                type="button"
                                id="remove-mountain-photo-btn"
                                title="Hapus foto"
                                aria-label="Hapus foto"
                                class="absolute -top-1.5 -right-1.5 z-10 flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-slate-500 text-[10px] font-bold text-white shadow-2xs hover:bg-rose-600"
                            >
                                ×
                            </button>
                            <svg id="mountain-photo-svg" class="h-full w-full rounded-xl" viewBox="0 0 120 80" fill="none">
                                <rect width="120" height="80" fill="#bae6fd" />
                                <path d="M0 64L42 18l30 34 16-14 32 26v16H0V64z" fill="#475569" />
                                <path d="M42 18l11 13-8 2-6-4-5 4 8-15z" fill="#f8fafc" />
                                <path d="M0 62c28-6 58-2 120 4v14H0V62z" fill="#15803d" />
                            </svg>
                            <img id="mountain-photo-img" src="" alt="Preview Foto Gunung" class="hidden h-full w-full rounded-xl object-cover">
                        </div>

                        <label
                            for="form-mountain-photo"
                            class="flex flex-1 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-3 py-3 text-center transition hover:border-[#065f32] hover:bg-emerald-50/40 dark:border-emerald-700/60 dark:bg-[#052113] dark:hover:border-emerald-400"
                        >
                            <svg class="mb-1 h-4 w-4 text-slate-500 dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="mountain-photo-label" class="text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                                Pilih atau seret foto (maks. 5 MB)
                            </span>
                            <span class="mt-0.5 text-[10px] text-slate-500 dark:text-emerald-200/70">
                                Format: JPG, JPEG, PNG
                            </span>
                            <input type="file" id="form-mountain-photo" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Status Segmented Toggle --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">
                        Status <span class="text-rose-600">*</span>
                    </div>
                    <input type="hidden" id="form-mountain-status" value="Aktif">
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            data-status-choice="Aktif"
                            class="status-choice-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#065f32] bg-emerald-50/80 px-3 py-2 text-xs font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300"
                        >
                            <span>✓</span>
                            <span>Aktif</span>
                        </button>
                        <button
                            type="button"
                            data-status-choice="Nonaktif"
                            class="status-choice-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>⏸</span>
                            <span>Nonaktif</span>
                        </button>
                    </div>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3.5 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-mountain-drawer-btn"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:hover:bg-emerald-950/60"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-4 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        <span>Simpan</span>
                    </button>
                </div>
            </form>
        </aside>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const mountains = @json($mountains);
    const totalDisplay = 12;
    const perPage = 5;
    let currentPage = 1;

    const searchInput = document.getElementById('mountain-search-input');
    const statusFilter = document.getElementById('mountain-status-filter');
    const sortSelect = document.getElementById('mountain-sort-select');
    const tbody = document.getElementById('mountain-table-tbody');
    const paginationInfo = document.getElementById('mountain-pagination-info');
    const drawer = document.getElementById('mountain-form-drawer');
    const tableCard = document.getElementById('mountain-table-card');
    const toastEl = document.getElementById('mountain-toast');
    const toastMsg = document.getElementById('mountain-toast-msg');

    const formatElevation = (num) => Number(num || 0).toLocaleString('id-ID');
    const parseElevation = (str) => Number(String(str || '').replace(/[^\d]/g, '')) || 0;

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('mountain-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const renderMountainThumb = (theme) => {
        const palettes = {
            semeru: ['#bae6fd', '#475569', '#15803d'],
            rinjani: ['#93c5fd', '#334155', '#0284c7'],
            gede: ['#cbd5e1', '#3f6212', '#166534'],
            merbabu: ['#dbeafe', '#52525b', '#4d7c0f'],
            prau: ['#fde68a', '#3b82f6', '#15803d'],
        };
        const [sky, peak, ground] = palettes[theme] || palettes.semeru;
        return `<div class="mx-auto h-11 w-16 overflow-hidden rounded-lg border border-slate-200 dark:border-emerald-800/60">
            <svg class="h-full w-full" viewBox="0 0 80 52" fill="none">
                <rect width="80" height="52" fill="${sky}" />
                <path d="M0 42L28 12l20 22 10-9 22 17v10H0V42z" fill="${peak}" />
                <path d="M0 40c22-4 44-1 80 3v9H0V40z" fill="${ground}" />
            </svg>
        </div>`;
    };

    const renderStatusBadge = (status) => {
        if (status === 'Nonaktif') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                <span>⏸</span><span>Nonaktif</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
            <span>✓</span><span>Aktif</span>
        </span>`;
    };

    const setStatusChoice = (status) => {
        document.getElementById('form-mountain-status').value = status;
        document.querySelectorAll('.status-choice-btn').forEach((btn) => {
            const active = btn.dataset.statusChoice === status;
            btn.className = active
                ? 'status-choice-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#065f32] bg-emerald-50/80 px-3 py-2 text-xs font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300'
                : 'status-choice-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80';
        });
    };

    const getFilteredAndSorted = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const st = statusFilter?.value || '';
        const sort = sortSelect?.value || 'default';

        const list = mountains.filter((m) => {
            const matchQ = !q
                || m.name.toLowerCase().includes(q)
                || m.regency.toLowerCase().includes(q)
                || m.province.toLowerCase().includes(q);
            const matchSt = !st || m.status === st;
            return matchQ && matchSt;
        });

        if (sort === 'name_asc') list.sort((a, b) => a.name.localeCompare(b.name));
        if (sort === 'name_desc') list.sort((a, b) => b.name.localeCompare(a.name));
        if (sort === 'elev_desc') list.sort((a, b) => b.elevation - a.elevation);
        if (sort === 'elev_asc') list.sort((a, b) => a.elevation - b.elevation);
        return list;
    };

    const renderTable = () => {
        const list = getFilteredAndSorted();
        const isDefault = list.length === mountains.length && mountains.length === 5;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada destinasi gunung yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((item, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-3 py-3.5 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-2 py-3.5 text-center">${renderMountainThumb(item.theme)}</td>
                <td class="px-3 py-3.5">
                    <div class="font-extrabold text-slate-900 dark:text-white">${item.name}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500 dark:text-emerald-200/70">${item.description}</div>
                </td>
                <td class="px-3 py-3.5 whitespace-nowrap">
                    <div class="flex items-start gap-1.5 text-slate-700 dark:text-emerald-100">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.2-6-10a6 6 0 1112 0c0 4.8-6 10-6 10z" />
                            <circle cx="12" cy="11" r="2" />
                        </svg>
                        <div>
                            <div class="font-semibold">${item.regency},</div>
                            <div class="text-[11px] text-slate-500 dark:text-emerald-200/75">${item.province}</div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-3.5 whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5 font-bold text-slate-800 dark:text-white">
                        <svg class="h-3.5 w-3.5 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span>${formatElevation(item.elevation)} mdpl</span>
                    </div>
                </td>
                <td class="px-3 py-3.5 whitespace-nowrap">${renderStatusBadge(item.status)}</td>
                <td class="px-3 py-3.5 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1.5">
                        <button type="button" data-action="view" data-id="${item.id}" title="Lihat detail" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${item.id}" title="Edit destinasi" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button type="button" data-action="delete" data-id="${item.id}" title="Hapus destinasi" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');

        const shownStart = start + 1;
        const shownEnd = Math.min(start + slice.length, totalCount);
        paginationInfo.textContent = `Menampilkan ${shownStart} – ${shownEnd} dari ${totalCount} data`;
    };

    const openDrawer = (item = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (item) {
            document.getElementById('form-mountain-id').value = String(item.id);
            document.getElementById('form-mountain-name').value = item.name;
            document.getElementById('form-mountain-regency').value = item.regency;
            document.getElementById('form-mountain-province').value = item.province;
            document.getElementById('form-mountain-elevation').value = formatElevation(item.elevation);
            document.getElementById('form-mountain-desc').value = item.full_description || item.description;
            setStatusChoice(item.status);
        } else {
            document.getElementById('form-mountain-id').value = '';
            document.getElementById('form-mountain-name').value = '';
            document.getElementById('form-mountain-regency').value = '';
            document.getElementById('form-mountain-province').value = 'Jawa Timur';
            document.getElementById('form-mountain-elevation').value = '';
            document.getElementById('form-mountain-desc').value = '';
            setStatusChoice('Aktif');
        }
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-mountain-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-mountain-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-mountain-drawer-btn')?.addEventListener('click', closeDrawer);

    document.querySelectorAll('.status-choice-btn').forEach((btn) => {
        btn.addEventListener('click', () => setStatusChoice(btn.dataset.statusChoice));
    });

    document.getElementById('form-mountain-photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
            showToast('Ukuran foto melebihi batas maksimal 5 MB.');
            e.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const img = document.getElementById('mountain-photo-img');
            const svg = document.getElementById('mountain-photo-svg');
            if (img && svg) {
                img.src = String(reader.result);
                img.classList.remove('hidden');
                svg.classList.add('hidden');
            }
            document.getElementById('mountain-photo-label').textContent = file.name;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('remove-mountain-photo-btn')?.addEventListener('click', () => {
        const img = document.getElementById('mountain-photo-img');
        const svg = document.getElementById('mountain-photo-svg');
        const input = document.getElementById('form-mountain-photo');
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        svg?.classList.remove('hidden');
        if (input) input.value = '';
        document.getElementById('mountain-photo-label').textContent = 'Pilih atau seret foto (maks. 5 MB)';
    });

    document.getElementById('mountain-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-mountain-id').value;
        const name = document.getElementById('form-mountain-name').value.trim();
        const regency = document.getElementById('form-mountain-regency').value.trim();
        const province = document.getElementById('form-mountain-province').value;
        const elevation = parseElevation(document.getElementById('form-mountain-elevation').value);
        const fullDesc = document.getElementById('form-mountain-desc').value.trim();
        const status = document.getElementById('form-mountain-status').value;

        if (idVal) {
            const target = mountains.find((m) => m.id === Number(idVal));
            if (target) {
                target.name = name;
                target.regency = regency;
                target.province = province;
                target.elevation = elevation;
                target.description = fullDesc;
                target.full_description = fullDesc;
                target.status = status;
                showToast(`Destinasi "${name}" berhasil diperbarui.`);
            }
        } else {
            mountains.unshift({
                id: Date.now(),
                name,
                regency,
                province,
                elevation,
                description: fullDesc,
                full_description: fullDesc,
                status,
                theme: 'semeru',
            });
            showToast(`Destinasi "${name}" berhasil ditambahkan.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const action = btn.dataset.action;
        const id = Number(btn.dataset.id);
        const item = mountains.find((m) => m.id === id);
        if (!item) return;

        if (action === 'view' || action === 'edit') {
            openDrawer(item);
        } else if (action === 'delete') {
            const idx = mountains.findIndex((m) => m.id === id);
            if (idx !== -1) {
                mountains.splice(idx, 1);
                renderTable();
                showToast(`Destinasi "${item.name}" telah dihapus.`);
            }
        }
    });

    [searchInput, statusFilter, sortSelect].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#mountain-pagination-controls .mountain-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#mountain-pagination-controls .mountain-page-btn').forEach((b) => {
                b.className = 'mountain-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'mountain-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    setStatusChoice('Aktif');
    renderTable();
})();
</script>
@endpush

@endsection
