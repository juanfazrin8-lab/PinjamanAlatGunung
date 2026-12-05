@extends('admin.layouts.app')



@section('header_title', 'Data Katalog Alat')
@section('header_subtitle', 'Kelola daftar katalog perlengkapan gunung yang tersedia untuk disewa.')
@section('header_icon', 'inventory')

@section('content')
@php
    $summaryCards = [
        [
            'label' => 'Total Alat',
            'value' => '42',
            'unit' => 'Item',
            'icon' => 'box',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'label' => 'Total Stok',
            'value' => '286',
            'unit' => 'Unit',
            'icon' => 'layers',
            'card_bg' => 'bg-teal-50/60 border-teal-200/80 dark:bg-emerald-950/40 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/80 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'label' => 'Stok Tersedia',
            'value' => '231',
            'unit' => 'Unit',
            'icon' => 'bag',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
        [
            'label' => 'Sedang Disewa',
            'value' => '55',
            'unit' => 'Unit',
            'icon' => 'clock',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-500 dark:bg-amber-900/70 dark:text-amber-300',
        ],
    ];

    $catalogItems = [
        [
            'id' => 1,
            'name' => 'Tenda Dome 4P',
            'description' => 'Tenda kapasitas 4 orang, waterproof.',
            'category' => 'Tent',
            'category_type' => 'tent',
            'price_num' => 75000,
            'price_formatted' => 'Rp 75.000',
            'stock_label' => '10 Unit',
            'stock_count' => 10,
            'status' => 'Tersedia',
            'has_sizes' => false,
            'sizes' => [],
            'visual_type' => 'tent',
        ],
        [
            'id' => 2,
            'name' => 'Carrier 60L',
            'description' => 'Tas carrier untuk pendakian jarak jauh.',
            'category' => 'Bags / Carrier',
            'category_type' => 'bags',
            'price_num' => 35000,
            'price_formatted' => 'Rp 35.000',
            'stock_label' => '15 Unit',
            'stock_count' => 15,
            'status' => 'Tersedia',
            'has_sizes' => false,
            'sizes' => [],
            'visual_type' => 'carrier',
        ],
        [
            'id' => 3,
            'name' => 'Sleeping Bag',
            'description' => 'Sleeping bag hangat dan ringan.',
            'category' => 'Sleeping Equipment',
            'category_type' => 'sleeping',
            'price_num' => 20000,
            'price_formatted' => 'Rp 20.000',
            'stock_label' => '20 Unit',
            'stock_count' => 20,
            'status' => 'Tersedia',
            'has_sizes' => false,
            'sizes' => [],
            'visual_type' => 'sleeping_bag',
        ],
        [
            'id' => 4,
            'name' => 'Jaket Gunung',
            'description' => 'Jaket outdoor tahan angin dan hujan.',
            'category' => 'Hiking Clothing',
            'category_type' => 'clothing',
            'price_num' => 35000,
            'price_formatted' => 'Rp 35.000',
            'stock_label' => '4 Ukuran',
            'stock_count' => 14,
            'status' => 'Tersedia',
            'has_sizes' => true,
            'sizes' => [
                ['size' => 'S', 'stock' => 3],
                ['size' => 'M', 'stock' => 5],
                ['size' => 'L', 'stock' => 4],
                ['size' => 'XL', 'stock' => 2],
            ],
            'visual_type' => 'jacket',
        ],
        [
            'id' => 5,
            'name' => 'Sepatu Hiking',
            'description' => 'Sepatu gunung grip kuat dan nyaman.',
            'category' => 'Hiking Clothing',
            'category_type' => 'clothing',
            'price_num' => 50000,
            'price_formatted' => 'Rp 50.000',
            'stock_label' => '5 Ukuran',
            'stock_count' => 18,
            'status' => 'Sedang Disewa',
            'has_sizes' => true,
            'sizes' => [
                ['size' => '39', 'stock' => 3],
                ['size' => '40', 'stock' => 4],
                ['size' => '41', 'stock' => 5],
                ['size' => '42', 'stock' => 4],
                ['size' => '43', 'stock' => 2],
            ],
            'visual_type' => 'shoes',
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 4 Kartu Statistik --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'box')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    @elseif ($card['icon'] === 'layers')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L2 8l10 5 10-5-10-5zM2 13l10 5 10-5M2 18l10 5 10-5" />
                        </svg>
                    @elseif ($card['icon'] === 'bag')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                        </svg>
                    @endif
                </div>

                <div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-emerald-200/80">
                        {{ $card['label'] }}
                    </div>
                    <div class="mt-0.5 flex items-baseline gap-1.5">
                        <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            {{ $card['value'] }}
                        </span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-emerald-200/75">
                            {{ $card['unit'] }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Banner Feedback Aksi --}}
    <div id="catalog-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="catalog-toast-msg"></span>
        <button type="button" id="catalog-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Katalog) & Kanan (Drawer/Panel Form Tambah/Edit Alat) --}}
    <div id="catalog-main-grid" class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Katalog --}}
        <div id="catalog-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter & Tombol + Tambah Alat --}}
            <div class="flex flex-wrap items-center gap-2.5 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[200px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="catalog-search-input"
                        placeholder="Cari nama alat..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="catalog-category-filter"
                    aria-label="Filter kategori"
                    class="w-40 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Kategori</option>
                    <option value="Tent">Tent</option>
                    <option value="Bags / Carrier">Bags / Carrier</option>
                    <option value="Sleeping Equipment">Sleeping Equipment</option>
                    <option value="Hiking Clothing">Hiking Clothing</option>
                </select>

                <select
                    id="catalog-status-filter"
                    aria-label="Filter status"
                    class="w-36 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Status</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Sedang Disewa">Sedang Disewa</option>
                </select>

                <button
                    type="button"
                    id="open-add-item-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Alat</span>
                </button>
            </div>

            {{-- Tabel Katalog Alat --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-12 px-3 py-3 text-center">No.</th>
                            <th class="w-16 px-2 py-3 text-center">Foto</th>
                            <th class="px-3 py-3">Nama Alat</th>
                            <th class="px-3 py-3">Kategori</th>
                            <th class="px-3 py-3">Harga Sewa / Hari</th>
                            <th class="px-3 py-3">Stok</th>
                            <th class="px-3 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="catalog-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="catalog-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 42 data
                </div>

                <div class="flex items-center gap-1" id="catalog-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <span class="px-1 text-slate-400">...</span>
                    <button type="button" data-page="9" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">9</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Alat --}}
        <aside id="catalog-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Header Hijau Pekat Seperti di Desain --}}
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="drawer-form-title" class="text-sm font-extrabold">Tambah Alat</h2>
                <button
                    type="button"
                    id="close-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="catalog-item-form" class="space-y-3.5 p-4 text-xs">
                <input type="hidden" id="form-item-id" value="">

                {{-- Nama Alat --}}
                <div>
                    <label for="form-item-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Nama Alat <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-item-name"
                        value="Jaket Gunung"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="form-item-category" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Kategori <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <select
                            id="form-item-category"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-2 pr-8 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Hiking Clothing" selected>Hiking Clothing</option>
                            <option value="Tent">Tent</option>
                            <option value="Bags / Carrier">Bags / Carrier</option>
                            <option value="Sleeping Equipment">Sleeping Equipment</option>
                        </select>
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 3l5 5-3 3-2-2v11H8V9L6 11 3 8l5-5h8z" />
                        </svg>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="form-item-desc" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Deskripsi
                    </label>
                    <textarea
                        id="form-item-desc"
                        rows="2"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Jaket outdoor tahan angin dan hujan.</textarea>
                </div>

                {{-- Harga Sewa / Hari --}}
                <div>
                    <label for="form-item-price" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Harga Sewa / Hari <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-item-price"
                        value="Rp 35.000"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Toggle Memiliki Ukuran? --}}
                <div class="flex items-center justify-between gap-3 pt-0.5">
                    <div>
                        <div class="font-bold text-slate-800 dark:text-white">Memiliki Ukuran?</div>
                        <div class="text-[11px] text-slate-500 dark:text-emerald-200/70">
                            Aktifkan jika alat memiliki variasi ukuran (S, M, L, XL, dll).
                        </div>
                    </div>
                    <button
                        type="button"
                        id="has-sizes-toggle"
                        role="switch"
                        aria-checked="true"
                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full bg-[#065f32] p-0.5 transition-colors duration-200 focus:outline-none"
                    >
                        <span id="has-sizes-knob" class="inline-block h-5 w-5 translate-x-5 rounded-full bg-white shadow-2xs transition-transform duration-200"></span>
                    </button>
                </div>

                {{-- Variasi Ukuran & Stok --}}
                <div id="size-variants-section" class="space-y-2 rounded-xl border border-slate-100 bg-slate-50/60 p-3 dark:border-emerald-800/60 dark:bg-[#052113]">
                    <div class="font-bold text-slate-800 dark:text-white">Variasi Ukuran &amp; Stok</div>

                    <div class="grid grid-cols-12 gap-2 text-[11px] font-bold text-slate-500 dark:text-emerald-200/75">
                        <span class="col-span-5">Ukuran <span class="text-rose-600">*</span></span>
                        <span class="col-span-5">Total Stok <span class="text-rose-600">*</span></span>
                        <span class="col-span-2 text-center">Aksi</span>
                    </div>

                    <div id="size-variants-rows" class="space-y-2">
                        {{-- Dirender oleh JavaScript --}}
                    </div>

                    <button
                        type="button"
                        id="add-size-row-btn"
                        class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-[#065f32] transition hover:bg-emerald-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                    >
                        <span>+ Tambah Ukuran</span>
                    </button>
                </div>

                {{-- Stok Tanpa Ukuran (Muncul jika toggle Memiliki Ukuran OFF) --}}
                <div id="single-stock-section" class="hidden">
                    <label for="form-single-stock" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Total Stok <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="number"
                        id="form-single-stock"
                        min="0"
                        value="10"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Foto Alat --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">Foto Alat</div>
                    <div class="flex items-center gap-3">
                        <div class="relative flex h-16 w-16 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 dark:border-emerald-700/60 dark:bg-emerald-950/60">
                            <button
                                type="button"
                                id="remove-photo-btn"
                                title="Hapus foto"
                                aria-label="Hapus foto"
                                class="absolute -top-1.5 -right-1.5 flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-2xs hover:bg-rose-600"
                            >
                                ×
                            </button>
                            <svg id="photo-preview-svg" class="h-11 w-11 text-rose-600" viewBox="0 0 64 64" fill="none">
                                <path d="M22 12h20l10 10-6 10-4-3v23H24V29l-4 3-6-10 8-10z" fill="currentColor" />
                                <path d="M26 12l6 8 6-8" stroke="#ffffff" stroke-width="2" />
                            </svg>
                            <img id="photo-preview-img" src="" alt="Preview Foto Alat" class="hidden h-full w-full rounded-xl object-cover">
                        </div>

                        <label
                            for="form-item-photo"
                            class="flex flex-1 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-3 py-3 text-center transition hover:border-[#065f32] hover:bg-emerald-50/40 dark:border-emerald-700/60 dark:bg-[#052113] dark:hover:border-emerald-400"
                        >
                            <svg class="mb-1 h-4 w-4 text-slate-500 dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="photo-upload-label" class="text-[11px] font-medium text-slate-600 dark:text-emerald-100">
                                Pilih atau seret foto (maks. 5 MB)
                            </span>
                            <input type="file" id="form-item-photo" accept="image/png,image/jpeg,image/webp" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Footer Tombol Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3.5 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-drawer-btn"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:hover:bg-emerald-950/60"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        id="submit-drawer-btn"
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
    const items = @json($catalogItems);
    const totalDataDisplay = 42;
    const perPage = 5;
    let currentPage = 1;

    let hasSizesEnabled = true;
    let sizeRowsState = [
        { size: 'S', stock: 3 },
        { size: 'M', stock: 5 },
        { size: 'L', stock: 4 },
        { size: 'XL', stock: 2 },
    ];

    const searchInput = document.getElementById('catalog-search-input');
    const categoryFilter = document.getElementById('catalog-category-filter');
    const statusFilter = document.getElementById('catalog-status-filter');
    const tbody = document.getElementById('catalog-table-tbody');
    const paginationInfo = document.getElementById('catalog-pagination-info');
    const drawer = document.getElementById('catalog-form-drawer');
    const tableCard = document.getElementById('catalog-table-card');
    const sizeRowsContainer = document.getElementById('size-variants-rows');
    const toastEl = document.getElementById('catalog-toast');
    const toastMsg = document.getElementById('catalog-toast-msg');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('catalog-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const renderThumb = (visualType) => {
        if (visualType === 'tent') {
            return `<div class="flex h-11 w-12 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 dark:border-emerald-800/60 dark:bg-emerald-950/60">
                <svg class="h-7 w-9" viewBox="0 0 48 36" fill="none">
                    <path d="M6 30L22 7l18 23H6z" fill="#f97316" />
                    <path d="M22 7l18 23H26L22 7z" fill="#334155" />
                    <path d="M14 30l8-11 8 11H14z" fill="#fde68a" />
                </svg>
            </div>`;
        }
        if (visualType === 'carrier') {
            return `<div class="flex h-11 w-12 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 dark:border-emerald-800/60 dark:bg-emerald-950/60">
                <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                    <rect x="9" y="7" width="18" height="24" rx="5" fill="#4b5563" />
                    <rect x="12" y="14" width="12" height="10" rx="2" fill="#374151" />
                    <path d="M13 7V5a5 5 0 0110 0v2" stroke="#1f2937" stroke-width="2" />
                </svg>
            </div>`;
        }
        if (visualType === 'sleeping_bag') {
            return `<div class="flex h-11 w-12 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 dark:border-emerald-800/60 dark:bg-emerald-950/60">
                <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                    <ellipse cx="18" cy="20" rx="11" ry="8" fill="#0284c7" />
                    <ellipse cx="26" cy="20" rx="4" ry="7" fill="#38bdf8" />
                </svg>
            </div>`;
        }
        if (visualType === 'shoes') {
            return `<div class="flex h-11 w-12 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 dark:border-emerald-800/60 dark:bg-emerald-950/60">
                <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                    <path d="M5 24h26v3H5v-3zm3-9l6-5 5 6 10 3v5H8V15z" fill="#78350f" />
                    <path d="M5 25h26v2H5v-2z" fill="#d97706" />
                </svg>
            </div>`;
        }
        return `<div class="flex h-11 w-12 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 dark:border-emerald-800/60 dark:bg-emerald-950/60">
            <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                <path d="M10 7h16l5 5-3 5-2-2v14H10V15l-2 2-3-5 5-5z" fill="#dc2626" />
            </svg>
        </div>`;
    };

    const renderCategoryBadge = (category, categoryType) => {
        if (categoryType === 'tent') {
            return `<span class="inline-flex items-center gap-1.5 rounded-md bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                <span>⚠</span><span>${category}</span>
            </span>`;
        }
        if (categoryType === 'bags') {
            return `<span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                <span>🎒</span><span>${category}</span>
            </span>`;
        }
        if (categoryType === 'sleeping') {
            return `<span class="inline-flex items-center gap-1.5 rounded-md bg-purple-50 px-2.5 py-1 text-[11px] font-bold text-purple-700 dark:bg-purple-950/70 dark:text-purple-300">
                <span>🛏</span><span>${category}</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1.5 rounded-md bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700 dark:bg-sky-950/70 dark:text-sky-300">
            <span>🧥</span><span>${category}</span>
        </span>`;
    };

    const renderStockBadge = (stockLabel) => {
        const isSizes = stockLabel.includes('Ukuran');
        return isSizes
            ? `<span class="inline-block rounded-md bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700 dark:bg-sky-950/70 dark:text-sky-300">${stockLabel}</span>`
            : `<span class="inline-block rounded-md bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">${stockLabel}</span>`;
    };

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const cat = categoryFilter?.value || '';
        const st = statusFilter?.value || '';

        return items.filter((item) => {
            const matchQ = !q || item.name.toLowerCase().includes(q) || item.description.toLowerCase().includes(q);
            const matchCat = !cat || item.category === cat;
            const matchSt = !st || item.status === st;
            return matchQ && matchCat && matchSt;
        });
    };

    const renderTable = () => {
        const filtered = getFiltered();
        const isUnfiltered = filtered.length === items.length && items.length === 5;
        const totalCount = isUnfiltered ? totalDataDisplay : filtered.length;

        const start = (currentPage - 1) * perPage;
        const slice = filtered.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data alat yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((item, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-3 py-3.5 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-2 py-3.5 text-center">${renderThumb(item.visual_type)}</td>
                <td class="px-3 py-3.5">
                    <div class="font-extrabold text-slate-900 dark:text-white">${item.name}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500 dark:text-emerald-200/70">${item.description}</div>
                </td>
                <td class="px-3 py-3.5 whitespace-nowrap">${renderCategoryBadge(item.category, item.category_type)}</td>
                <td class="px-3 py-3.5 font-extrabold text-slate-800 dark:text-white whitespace-nowrap">${item.price_formatted}</td>
                <td class="px-3 py-3.5 whitespace-nowrap">${renderStockBadge(item.stock_label)}</td>
                <td class="px-3 py-3.5 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1.5">
                        <button type="button" data-action="view" data-id="${item.id}" title="Lihat detail" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${item.id}" title="Edit alat" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button type="button" data-action="delete" data-id="${item.id}" title="Hapus alat" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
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

    const renderSizeRows = () => {
        if (!sizeRowsContainer) return;
        sizeRowsContainer.innerHTML = sizeRowsState.map((row, i) => `
            <div class="grid grid-cols-12 items-center gap-2">
                <div class="col-span-5">
                    <select data-size-index="${i}" class="size-select w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        ${['S', 'M', 'L', 'XL', 'XXL', '39', '40', '41', '42', '43'].map((sz) =>
                            `<option value="${sz}" ${row.size === sz ? 'selected' : ''}>${sz}</option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-span-5">
                    <input type="number" min="0" data-stock-index="${i}" value="${row.stock}" class="stock-input w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                </div>
                <div class="col-span-2 flex justify-center">
                    <button type="button" data-remove-size="${i}" title="Hapus ukuran" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
        `).join('');
    };

    const syncHasSizesUI = () => {
        const toggleBtn = document.getElementById('has-sizes-toggle');
        const knob = document.getElementById('has-sizes-knob');
        const variantsSec = document.getElementById('size-variants-section');
        const singleStockSec = document.getElementById('single-stock-section');

        toggleBtn?.setAttribute('aria-checked', String(hasSizesEnabled));
        toggleBtn?.classList.toggle('bg-[#065f32]', hasSizesEnabled);
        toggleBtn?.classList.toggle('bg-slate-300', !hasSizesEnabled);
        knob?.classList.toggle('translate-x-5', hasSizesEnabled);
        knob?.classList.toggle('translate-x-0', !hasSizesEnabled);

        variantsSec?.classList.toggle('hidden', !hasSizesEnabled);
        singleStockSec?.classList.toggle('hidden', hasSizesEnabled);
    };

    const openDrawer = (mode = 'add', item = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        const titleEl = document.getElementById('drawer-form-title');
        if (mode === 'edit' && item) {
            titleEl.textContent = 'Edit Alat';
            document.getElementById('form-item-id').value = String(item.id);
            document.getElementById('form-item-name').value = item.name;
            document.getElementById('form-item-category').value = item.category;
            document.getElementById('form-item-desc').value = item.description;
            document.getElementById('form-item-price').value = item.price_formatted;
            hasSizesEnabled = Boolean(item.has_sizes);
            sizeRowsState = item.sizes && item.sizes.length ? [...item.sizes] : [{ size: 'M', stock: 5 }];
            document.getElementById('form-single-stock').value = String(item.stock_count || 10);
        } else {
            titleEl.textContent = 'Tambah Alat';
            document.getElementById('form-item-id').value = '';
            document.getElementById('form-item-name').value = 'Jaket Gunung';
            document.getElementById('form-item-category').value = 'Hiking Clothing';
            document.getElementById('form-item-desc').value = 'Jaket outdoor tahan angin dan hujan.';
            document.getElementById('form-item-price').value = 'Rp 35.000';
            hasSizesEnabled = true;
            sizeRowsState = [
                { size: 'S', stock: 3 },
                { size: 'M', stock: 5 },
                { size: 'L', stock: 4 },
                { size: 'XL', stock: 2 },
            ];
        }

        syncHasSizesUI();
        renderSizeRows();
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-item-btn')?.addEventListener('click', () => openDrawer('add'));
    document.getElementById('close-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-drawer-btn')?.addEventListener('click', closeDrawer);

    document.getElementById('has-sizes-toggle')?.addEventListener('click', () => {
        hasSizesEnabled = !hasSizesEnabled;
        syncHasSizesUI();
    });

    document.getElementById('add-size-row-btn')?.addEventListener('click', () => {
        sizeRowsState.push({ size: 'M', stock: 1 });
        renderSizeRows();
    });

    sizeRowsContainer?.addEventListener('change', (e) => {
        const szIdx = e.target.dataset.sizeIndex;
        const stIdx = e.target.dataset.stockIndex;
        if (szIdx !== undefined) sizeRowsState[Number(szIdx)].size = e.target.value;
        if (stIdx !== undefined) sizeRowsState[Number(stIdx)].stock = Number(e.target.value) || 0;
    });

    sizeRowsContainer?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-size]');
        if (!btn) return;
        const idx = Number(btn.dataset.removeSize);
        if (sizeRowsState.length > 1) {
            sizeRowsState.splice(idx, 1);
            renderSizeRows();
        }
    });

    document.getElementById('form-item-photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
            showToast('Ukuran foto melebihi batas maksimal 5 MB.');
            e.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const img = document.getElementById('photo-preview-img');
            const svg = document.getElementById('photo-preview-svg');
            if (img && svg) {
                img.src = String(reader.result);
                img.classList.remove('hidden');
                svg.classList.add('hidden');
            }
            document.getElementById('photo-upload-label').textContent = file.name;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('remove-photo-btn')?.addEventListener('click', () => {
        const img = document.getElementById('photo-preview-img');
        const svg = document.getElementById('photo-preview-svg');
        const input = document.getElementById('form-item-photo');
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        svg?.classList.remove('hidden');
        if (input) input.value = '';
        document.getElementById('photo-upload-label').textContent = 'Pilih atau seret foto (maks. 5 MB)';
    });

    document.getElementById('catalog-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-item-id').value;
        const name = document.getElementById('form-item-name').value.trim();
        const category = document.getElementById('form-item-category').value;
        const description = document.getElementById('form-item-desc').value.trim();
        const priceFormatted = document.getElementById('form-item-price').value.trim() || 'Rp 0';

        const categoryTypeMap = {
            'Tent': 'tent',
            'Bags / Carrier': 'bags',
            'Sleeping Equipment': 'sleeping',
            'Hiking Clothing': 'clothing',
        };

        const stockLabel = hasSizesEnabled
            ? `${sizeRowsState.length} Ukuran`
            : `${Number(document.getElementById('form-single-stock').value) || 0} Unit`;

        if (idVal) {
            const target = items.find((i) => i.id === Number(idVal));
            if (target) {
                target.name = name;
                target.category = category;
                target.category_type = categoryTypeMap[category] || 'clothing';
                target.description = description;
                target.price_formatted = priceFormatted;
                target.has_sizes = hasSizesEnabled;
                target.sizes = [...sizeRowsState];
                target.stock_label = stockLabel;
                showToast(`Data alat "${name}" berhasil diperbarui.`);
            }
        } else {
            const newId = Date.now();
            items.unshift({
                id: newId,
                name,
                description,
                category,
                category_type: categoryTypeMap[category] || 'clothing',
                price_num: 0,
                price_formatted: priceFormatted,
                stock_label: stockLabel,
                stock_count: hasSizesEnabled
                    ? sizeRowsState.reduce((acc, r) => acc + (Number(r.stock) || 0), 0)
                    : Number(document.getElementById('form-single-stock').value) || 0,
                status: 'Tersedia',
                has_sizes: hasSizesEnabled,
                sizes: [...sizeRowsState],
                visual_type: categoryTypeMap[category] === 'tent' ? 'tent' : 'jacket',
            });
            showToast(`Alat baru "${name}" berhasil ditambahkan ke katalog.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const action = btn.dataset.action;
        const id = Number(btn.dataset.id);
        const item = items.find((i) => i.id === id);
        if (!item) return;

        if (action === 'view' || action === 'edit') {
            openDrawer('edit', item);
        } else if (action === 'delete') {
            const idx = items.findIndex((i) => i.id === id);
            if (idx !== -1) {
                items.splice(idx, 1);
                renderTable();
                showToast(`Alat "${item.name}" telah dihapus dari daftar katalog.`);
            }
        }
    });

    [searchInput, categoryFilter, statusFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#catalog-pagination-controls .catalog-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#catalog-pagination-controls .catalog-page-btn').forEach((b) => {
                b.className = 'catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    renderSizeRows();
    syncHasSizesUI();
    renderTable();
})();
</script>
@endpush