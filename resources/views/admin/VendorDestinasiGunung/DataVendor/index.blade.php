@extends('admin.layouts.app')

@section('title', 'Data Vendor')
@section('subtitle', 'Kelola mitra penyedia alat outdoor, porter, dan penyelenggara trip.')
@section('icon', 'mountain')

@section('header_title', 'Data Vendor')
@section('header_subtitle', 'Kelola mitra penyedia alat outdoor, porter, dan penyelenggara trip.')
@section('header_icon', 'mountain')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-vendors',
            'label' => 'Total Vendor',
            'value' => '15',
            'unit' => 'Vendor',
            'icon' => 'store',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-active-vendors',
            'label' => 'Aktif',
            'value' => '13',
            'unit' => 'Vendor',
            'icon' => 'check',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
        [
            'id' => 'stat-inactive-vendors',
            'label' => 'Nonaktif',
            'value' => '2',
            'unit' => 'Vendor',
            'icon' => 'pause',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
        [
            'id' => 'stat-total-vendor-items',
            'label' => 'Total Alat Vendor',
            'value' => '126',
            'unit' => 'Item',
            'icon' => 'box',
            'card_bg' => 'bg-purple-50/70 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
            'icon_bg' => 'bg-purple-100 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
        ],
    ];

    $vendors = [
        [
            'id' => 1,
            'name' => 'Basecamp Rinjani Store',
            'short_desc' => 'Penyewaan alat outdoor & logistik.',
            'full_desc' => 'Penyewaan alat outdoor, perlengkapan camping, dan logistik pendakian di kawasan Rinjani.',
            'mountain' => 'Gunung Rinjani',
            'address' => 'Jl. Raya Sembalun, Kec. Sembalun, Kab. Lombok Timur, NTB.',
            'phone' => '0812-3456-7890',
            'pic' => 'Rizal Maulana',
            'status' => 'Aktif',
            'catalog_count' => 12,
            'theme' => 'rinjani_store',
        ],
        [
            'id' => 2,
            'name' => 'Sembalun Hiking Supply',
            'short_desc' => 'Vendor resmi kawasan Sembalun.',
            'full_desc' => 'Penyedia peralatan tenda, carrier, dan kebutuhan pendakian resmi di kawasan Sembalun.',
            'mountain' => 'Gunung Rinjani',
            'address' => 'Jl. Pariwisata Sembalun Lawang, Kab. Lombok Timur, NTB.',
            'phone' => '0813-2222-3344',
            'pic' => 'Hendra Saputra',
            'status' => 'Aktif',
            'catalog_count' => 18,
            'theme' => 'sembalun',
        ],
        [
            'id' => 3,
            'name' => 'Merbabu Outdoor Rental',
            'short_desc' => 'Sewa alat dan perlengkapan pendakian.',
            'full_desc' => 'Layanan sewa perlengkapan gunung, sleeping bag, dan paket logistik pendakian Merbabu.',
            'mountain' => 'Gunung Merbabu',
            'address' => 'Jl. Raya Selo – Boyolali, Kec. Selo, Kab. Boyolali, Jawa Tengah.',
            'phone' => '0821-3333-4455',
            'pic' => 'Agung Wijaya',
            'status' => 'Aktif',
            'catalog_count' => 9,
            'theme' => 'merbabu',
        ],
        [
            'id' => 4,
            'name' => 'Semeru Gear Rental',
            'short_desc' => 'Penyewaan alat lengkap untuk Semeru.',
            'full_desc' => 'Penyewaan alat pendakian lengkap dan perlengkapan cuaca dingin untuk jalur Semeru.',
            'mountain' => 'Gunung Semeru',
            'address' => 'Ds. Ranu Pani, Kec. Senduro, Kab. Lumajang, Jawa Timur.',
            'phone' => '0857-7777-8899',
            'pic' => 'Wahyu Pratama',
            'status' => 'Nonaktif',
            'catalog_count' => 7,
            'theme' => 'semeru',
        ],
        [
            'id' => 5,
            'name' => 'Prahu Adventure Store',
            'short_desc' => 'Perlengkapan pendakian Gunung Prau.',
            'full_desc' => 'Rental alat gunung, tenda dome, matras, dan perlengkapan sunrise trip di Gunung Prau.',
            'mountain' => 'Gunung Prau',
            'address' => 'Jl. Dieng KM 12, Kejajar, Kab. Wonosobo, Jawa Tengah.',
            'phone' => '0819-9999-1122',
            'pic' => 'Bagus Santoso',
            'status' => 'Aktif',
            'catalog_count' => 14,
            'theme' => 'prau',
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 4 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'store')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
                        </svg>
                    @elseif ($card['icon'] === 'check')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8" />
                        </svg>
                    @elseif ($card['icon'] === 'pause')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 9v6M14 9v6" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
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
    <div id="vendor-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="vendor-toast-msg"></span>
        <button type="button" id="vendor-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Vendor) & Kanan (Panel Form Tambah / Edit Vendor Lokal) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Vendor --}}
        <div id="vendor-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter Gunung, Filter Status & + Tambah Vendor --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[180px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="vendor-search-input"
                        placeholder="Cari nama vendor..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="vendor-mountain-filter"
                    aria-label="Filter gunung"
                    class="w-36 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Gunung</option>
                    <option value="Gunung Rinjani">Gunung Rinjani</option>
                    <option value="Gunung Merbabu">Gunung Merbabu</option>
                    <option value="Gunung Semeru">Gunung Semeru</option>
                    <option value="Gunung Prau">Gunung Prau</option>
                </select>

                <select
                    id="vendor-status-filter"
                    aria-label="Filter status vendor"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>

                <button
                    type="button"
                    id="open-add-vendor-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Vendor</span>
                </button>
            </div>

            {{-- Tabel Data Vendor --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-11 px-2.5 py-3 text-center">No.</th>
                            <th class="w-16 px-2 py-3 text-center">Foto</th>
                            <th class="px-2.5 py-3">Nama Vendor</th>
                            <th class="px-2.5 py-3">Gunung</th>
                            <th class="px-2.5 py-3">Kontak</th>
                            <th class="px-2.5 py-3 text-center">Status</th>
                            <th class="px-2.5 py-3 text-center">Katalog Alat</th>
                            <th class="px-2.5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="vendor-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="vendor-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 15 data
                </div>

                <div class="flex items-center gap-1" id="vendor-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="vendor-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="vendor-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="vendor-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Vendor Lokal --}}
        <aside id="vendor-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="vendor-drawer-title" class="text-sm font-extrabold">Tambah / Edit Vendor Lokal</h2>
                <button
                    type="button"
                    id="close-vendor-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="vendor-item-form" class="space-y-3 p-4 text-xs">
                <input type="hidden" id="form-vendor-id" value="">

                {{-- Nama Vendor --}}
                <div>
                    <label for="form-vendor-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Nama Vendor <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-vendor-name"
                        value="Basecamp Rinjani Store"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Gunung --}}
                <div>
                    <label for="form-vendor-mountain" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Gunung <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <select
                            id="form-vendor-mountain"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-8 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Gunung Rinjani" selected>Gunung Rinjani</option>
                            <option value="Gunung Merbabu">Gunung Merbabu</option>
                            <option value="Gunung Semeru">Gunung Semeru</option>
                            <option value="Gunung Prau">Gunung Prau</option>
                        </select>
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="form-vendor-address" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Alamat <span class="text-rose-600">*</span>
                    </label>
                    <textarea
                        id="form-vendor-address"
                        rows="2"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Jl. Raya Sembalun, Kec. Sembalun, Kab. Lombok Timur, NTB.</textarea>
                </div>

                {{-- Kontak (WhatsApp) + Tombol Hubungi --}}
                <div>
                    <label for="form-vendor-phone" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Kontak (WhatsApp) <span class="text-rose-600">*</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <input
                                type="text"
                                id="form-vendor-phone"
                                value="0812-3456-7890"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>

                        <button
                            type="button"
                            id="drawer-contact-whatsapp-btn"
                            class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-lg border border-emerald-600/35 bg-emerald-50/80 px-2.5 py-1.5 text-[11px] font-bold text-[#065f32] transition hover:bg-emerald-100 dark:border-emerald-600/40 dark:bg-emerald-950/70 dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Hubungi</span>
                        </button>
                    </div>
                </div>

                {{-- Penanggung Jawab --}}
                <div>
                    <label for="form-vendor-pic" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Penanggung Jawab
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <input
                            type="text"
                            id="form-vendor-pic"
                            value="Rizal Maulana"
                            class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="form-vendor-desc" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Deskripsi
                    </label>
                    <textarea
                        id="form-vendor-desc"
                        rows="2"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Penyewaan alat outdoor, perlengkapan camping, dan logistik pendakian di kawasan Rinjani.</textarea>
                </div>

                {{-- Foto/Vendor Logo --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">Foto/Vendor Logo</div>
                    <div class="flex items-center gap-3">
                        <div class="relative h-20 w-24 shrink-0 overflow-visible rounded-xl border border-slate-200 bg-amber-950 dark:border-emerald-700/60">
                            <button
                                type="button"
                                id="remove-vendor-photo-btn"
                                title="Hapus foto"
                                aria-label="Hapus foto"
                                class="absolute -top-1.5 -right-1.5 z-10 flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-slate-500 text-[10px] font-bold text-white shadow-2xs hover:bg-rose-600"
                            >
                                ×
                            </button>
                            <div id="vendor-photo-placeholder" class="flex h-full w-full flex-col justify-between overflow-hidden rounded-xl bg-gradient-to-br from-amber-900 via-stone-800 to-emerald-950 p-1.5 text-white">
                                <div class="rounded bg-black/50 px-1 py-0.5 text-[7px] font-extrabold leading-tight tracking-tight uppercase">
                                    BASECAMP RINJANI STORE
                                </div>
                                <div class="flex items-end justify-between gap-1">
                                    <div class="h-5 w-6 rounded-xs bg-amber-500/80"></div>
                                    <div class="h-7 w-7 rounded-xs bg-emerald-600/80"></div>
                                </div>
                            </div>
                            <img id="vendor-photo-img" src="" alt="Preview Foto Vendor" class="hidden h-full w-full rounded-xl object-cover">
                        </div>

                        <label
                            for="form-vendor-photo"
                            class="flex flex-1 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-3 py-2.5 text-center transition hover:border-[#065f32] hover:bg-emerald-50/40 dark:border-emerald-700/60 dark:bg-[#052113] dark:hover:border-emerald-400"
                        >
                            <svg class="mb-1 h-4 w-4 text-slate-500 dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="vendor-photo-label" class="text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                                Pilih atau seret foto (maks. 5 MB)
                            </span>
                            <span class="mt-0.5 text-[10px] text-slate-500 dark:text-emerald-200/70">
                                Format: JPG, JPEG, PNG
                            </span>
                            <input type="file" id="form-vendor-photo" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Status Segmented Toggle --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">
                        Status <span class="text-rose-600">*</span>
                    </div>
                    <input type="hidden" id="form-vendor-status" value="Aktif">
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            data-vendor-status="Aktif"
                            class="vendor-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#065f32] bg-emerald-50/80 px-3 py-2 text-xs font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300"
                        >
                            <span>✓</span>
                            <span>Aktif</span>
                        </button>
                        <button
                            type="button"
                            data-vendor-status="Nonaktif"
                            class="vendor-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>⏸</span>
                            <span>Nonaktif</span>
                        </button>
                    </div>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-vendor-drawer-btn"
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
@endsection

@push('scripts')
<script>
(() => {
    const vendors = @json($vendors);
    const totalDisplay = 15;
    const perPage = 5;
    let currentPage = 1;

    const searchInput = document.getElementById('vendor-search-input');
    const mountainFilter = document.getElementById('vendor-mountain-filter');
    const statusFilter = document.getElementById('vendor-status-filter');
    const tbody = document.getElementById('vendor-table-tbody');
    const paginationInfo = document.getElementById('vendor-pagination-info');
    const drawer = document.getElementById('vendor-form-drawer');
    const tableCard = document.getElementById('vendor-table-card');
    const toastEl = document.getElementById('vendor-toast');
    const toastMsg = document.getElementById('vendor-toast-msg');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('vendor-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const renderVendorThumb = (theme) => {
        const themes = {
            rinjani_store: ['from-amber-950 via-stone-800 to-emerald-950', 'RINJANI'],
            sembalun: ['from-sky-900 via-teal-800 to-emerald-900', 'SEMBALUN'],
            merbabu: ['from-emerald-900 via-lime-900 to-stone-900', 'MERBABU'],
            semeru: ['from-stone-800 via-amber-900 to-slate-900', 'SEMERU'],
            prau: ['from-amber-800 via-orange-950 to-stone-900', 'PRAU'],
        };
        const [grad, tag] = themes[theme] || themes.rinjani_store;
        return `<div class="mx-auto flex h-11 w-14 flex-col justify-between overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br ${grad} p-1 text-white dark:border-emerald-800/60">
            <span class="truncate rounded-xs bg-black/50 px-1 text-[7px] font-extrabold tracking-tight uppercase">${tag}</span>
            <div class="flex items-end justify-between gap-0.5">
                <span class="h-3 w-4 rounded-xs bg-amber-400/75"></span>
                <span class="h-4 w-5 rounded-xs bg-emerald-400/75"></span>
            </div>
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

    const setVendorStatus = (status) => {
        document.getElementById('form-vendor-status').value = status;
        document.querySelectorAll('.vendor-status-btn').forEach((btn) => {
            const active = btn.dataset.vendorStatus === status;
            btn.className = active
                ? 'vendor-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#065f32] bg-emerald-50/80 px-3 py-2 text-xs font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300'
                : 'vendor-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80';
        });
    };

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const mnt = mountainFilter?.value || '';
        const st = statusFilter?.value || '';

        return vendors.filter((v) => {
            const matchQ = !q
                || v.name.toLowerCase().includes(q)
                || v.short_desc.toLowerCase().includes(q)
                || v.phone.toLowerCase().includes(q);
            const matchMnt = !mnt || v.mountain === mnt;
            const matchSt = !st || v.status === st;
            return matchQ && matchMnt && matchSt;
        });
    };

    const renderTable = () => {
        const list = getFiltered();
        const isDefault = list.length === vendors.length && vendors.length === 5;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data vendor yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((v, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-2.5 py-3.5 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-2 py-3.5 text-center">${renderVendorThumb(v.theme)}</td>
                <td class="px-2.5 py-3.5">
                    <div class="font-extrabold text-slate-900 dark:text-white">${v.name}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500 dark:text-emerald-200/70">${v.short_desc}</div>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span>${v.mountain}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>${v.phone}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 text-center whitespace-nowrap">${renderStatusBadge(v.status)}</td>
                <td class="px-2.5 py-3.5 text-center whitespace-nowrap">
                    <span class="inline-flex items-center gap-1 rounded-md bg-purple-50 px-2.5 py-1 text-[11px] font-bold text-purple-700 dark:bg-purple-950/70 dark:text-purple-300">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>${v.catalog_count} Alat</span>
                    </span>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1">
                        <button type="button" data-action="view" data-id="${v.id}" title="Lihat detail" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${v.id}" title="Edit vendor" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button type="button" data-action="delete" data-id="${v.id}" title="Hapus vendor" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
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

    const openDrawer = (vendor = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (vendor) {
            document.getElementById('form-vendor-id').value = String(vendor.id);
            document.getElementById('form-vendor-name').value = vendor.name;
            document.getElementById('form-vendor-mountain').value = vendor.mountain;
            document.getElementById('form-vendor-address').value = vendor.address;
            document.getElementById('form-vendor-phone').value = vendor.phone;
            document.getElementById('form-vendor-pic').value = vendor.pic || '';
            document.getElementById('form-vendor-desc').value = vendor.full_desc || vendor.short_desc;
            setVendorStatus(vendor.status);
        } else {
            document.getElementById('form-vendor-id').value = '';
            document.getElementById('form-vendor-name').value = '';
            document.getElementById('form-vendor-mountain').value = 'Gunung Rinjani';
            document.getElementById('form-vendor-address').value = '';
            document.getElementById('form-vendor-phone').value = '';
            document.getElementById('form-vendor-pic').value = '';
            document.getElementById('form-vendor-desc').value = '';
            setVendorStatus('Aktif');
        }
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-vendor-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-vendor-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-vendor-drawer-btn')?.addEventListener('click', closeDrawer);

    document.querySelectorAll('.vendor-status-btn').forEach((btn) => {
        btn.addEventListener('click', () => setVendorStatus(btn.dataset.vendorStatus));
    });

    document.getElementById('drawer-contact-whatsapp-btn')?.addEventListener('click', () => {
        const name = document.getElementById('form-vendor-name')?.value.trim() || 'Vendor';
        const phone = document.getElementById('form-vendor-phone')?.value.trim() || '-';
        showToast(`Membuka kontak WhatsApp ${name} (${phone})...`);
    });

    document.getElementById('form-vendor-photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
            showToast('Ukuran foto melebihi batas maksimal 5 MB.');
            e.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const img = document.getElementById('vendor-photo-img');
            const placeholder = document.getElementById('vendor-photo-placeholder');
            if (img && placeholder) {
                img.src = String(reader.result);
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            document.getElementById('vendor-photo-label').textContent = file.name;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('remove-vendor-photo-btn')?.addEventListener('click', () => {
        const img = document.getElementById('vendor-photo-img');
        const placeholder = document.getElementById('vendor-photo-placeholder');
        const input = document.getElementById('form-vendor-photo');
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        placeholder?.classList.remove('hidden');
        if (input) input.value = '';
        document.getElementById('vendor-photo-label').textContent = 'Pilih atau seret foto (maks. 5 MB)';
    });

    document.getElementById('vendor-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-vendor-id').value;
        const name = document.getElementById('form-vendor-name').value.trim();
        const mountain = document.getElementById('form-vendor-mountain').value;
        const address = document.getElementById('form-vendor-address').value.trim();
        const phone = document.getElementById('form-vendor-phone').value.trim();
        const pic = document.getElementById('form-vendor-pic').value.trim();
        const fullDesc = document.getElementById('form-vendor-desc').value.trim();
        const status = document.getElementById('form-vendor-status').value;

        if (idVal) {
            const target = vendors.find((v) => v.id === Number(idVal));
            if (target) {
                target.name = name;
                target.mountain = mountain;
                target.address = address;
                target.phone = phone;
                target.pic = pic;
                target.short_desc = fullDesc;
                target.full_desc = fullDesc;
                target.status = status;
                showToast(`Data vendor "${name}" berhasil diperbarui.`);
            }
        } else {
            vendors.unshift({
                id: Date.now(),
                name,
                short_desc: fullDesc || `Vendor kawasan ${mountain}.`,
                full_desc: fullDesc,
                mountain,
                address,
                phone,
                pic,
                status,
                catalog_count: 0,
                theme: 'rinjani_store',
            });
            showToast(`Vendor "${name}" berhasil ditambahkan.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const action = btn.dataset.action;
        const id = Number(btn.dataset.id);
        const item = vendors.find((v) => v.id === id);
        if (!item) return;

        if (action === 'view' || action === 'edit') {
            openDrawer(item);
        } else if (action === 'delete') {
            const idx = vendors.findIndex((v) => v.id === id);
            if (idx !== -1) {
                vendors.splice(idx, 1);
                renderTable();
                showToast(`Vendor "${item.name}" telah dihapus.`);
            }
        }
    });

    [searchInput, mountainFilter, statusFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#vendor-pagination-controls .vendor-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#vendor-pagination-controls .vendor-page-btn').forEach((b) => {
                b.className = 'vendor-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'vendor-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    setVendorStatus('Aktif');
    renderTable();
})();
</script>
@endpush