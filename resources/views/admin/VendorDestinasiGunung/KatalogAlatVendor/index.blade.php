@extends('admin.layouts.app')

{{-- @section('title', 'Katalog Alat Vendor')
@section('subtitle', 'Kelola daftar perlengkapan dan inventaris milik masing-masing vendor.')
@section('icon', 'inventory') --}}

@section('header_title', 'Katalog Alat Vendor')
@section('header_subtitle', 'Kelola daftar perlengkapan dan inventaris milik masing-masing vendor.')
@section('header_icon', 'inventory')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-catalog-items',
            'label' => 'Total Alat Vendor',
            'value' => '126',
            'unit' => 'Item',
            'icon' => 'box',
            'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
            'icon_bg' => 'bg-purple-100/90 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
        ],
        [
            'id' => 'stat-catalog-vendors',
            'label' => 'Total Vendor',
            'value' => '15',
            'unit' => 'Vendor',
            'icon' => 'store',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
        [
            'id' => 'stat-available-items',
            'label' => 'Alat Tersedia',
            'value' => '112',
            'unit' => 'Item',
            'icon' => 'check',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-unavailable-items',
            'label' => 'Tidak Tersedia',
            'value' => '14',
            'unit' => 'Item',
            'icon' => 'pause',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
    ];

    $catalogItems = [
        [
            'id' => 1,
            'name' => 'Tenda Dome 4P',
            'short_desc' => 'Kapasitas 4 orang.',
            'full_desc' => 'Tenda dome double layer kapasitas 4 orang, tahan angin dan hujan untuk pendakian gunung.',
            'vendor' => 'Basecamp Rinjani Store',
            'mountain' => 'Gunung Rinjani',
            'category' => 'Tenda',
            'sizes' => [],
            'price_per_day' => 75000,
            'stock' => 6,
            'status' => 'Tersedia',
            'art' => 'tent',
        ],
        [
            'id' => 2,
            'name' => 'Carrier 60L',
            'short_desc' => 'Tas carrier kapasitas 60 liter.',
            'full_desc' => 'Tas carrier kapasitas 60 liter, cocok untuk pendakian 2–4 hari.',
            'vendor' => 'Sembalun Hiking Supply',
            'mountain' => 'Gunung Rinjani',
            'category' => 'Tas Carrier',
            'sizes' => ['S', 'M', 'L'],
            'price_per_day' => 50000,
            'stock' => 8,
            'status' => 'Tersedia',
            'art' => 'carrier',
        ],
        [
            'id' => 3,
            'name' => 'Sleeping Bag',
            'short_desc' => 'Kantong tidur suhu -5°C.',
            'full_desc' => 'Kantong tidur hangat untuk suhu dingin pegunungan hingga -5°C.',
            'vendor' => 'Merbabu Outdoor Rental',
            'mountain' => 'Gunung Merbabu',
            'category' => 'Sleeping Bag',
            'sizes' => [],
            'price_per_day' => 30000,
            'stock' => 10,
            'status' => 'Tersedia',
            'art' => 'sleeping_bag',
        ],
        [
            'id' => 4,
            'name' => 'Trekking Pole',
            'short_desc' => 'Tongkat pendakian aluminium.',
            'full_desc' => 'Tongkat pendakian ringan berbahan aluminium alloy anti-slip.',
            'vendor' => 'Semeru Gear Rental',
            'mountain' => 'Gunung Semeru',
            'category' => 'Aksesoris',
            'sizes' => [],
            'price_per_day' => 20000,
            'stock' => 12,
            'status' => 'Tersedia',
            'art' => 'pole',
        ],
        [
            'id' => 5,
            'name' => 'Headlamp LED',
            'short_desc' => 'Senter kepala LED rechargeable.',
            'full_desc' => 'Senter kepala LED terang dengan baterai isi ulang untuk summit attack malam hari.',
            'vendor' => 'Prahu Adventure Store',
            'mountain' => 'Gunung Prau',
            'category' => 'Aksesoris',
            'sizes' => ['S', 'M'],
            'price_per_day' => 25000,
            'stock' => 9,
            'status' => 'Tersedia',
            'art' => 'headlamp',
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 4 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'box')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    @elseif ($card['icon'] === 'store')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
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
    <div id="catalog-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="catalog-toast-msg"></span>
        <button type="button" id="catalog-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Katalog Alat) & Kanan (Panel Form Tambah / Edit Alat Vendor) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Katalog Alat Vendor --}}
        <div id="catalog-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter Vendor, Filter Gunung, Filter Kategori & + Tambah Alat --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[155px] flex-1">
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
                    id="catalog-vendor-filter"
                    aria-label="Pilih vendor"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Pilih Vendor</option>
                    <option value="Basecamp Rinjani Store">Basecamp Rinjani Store</option>
                    <option value="Sembalun Hiking Supply">Sembalun Hiking Supply</option>
                    <option value="Merbabu Outdoor Rental">Merbabu Outdoor Rental</option>
                    <option value="Semeru Gear Rental">Semeru Gear Rental</option>
                    <option value="Prahu Adventure Store">Prahu Adventure Store</option>
                </select>

                <select
                    id="catalog-mountain-filter"
                    aria-label="Pilih gunung"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Pilih Gunung</option>
                    <option value="Gunung Rinjani">Gunung Rinjani</option>
                    <option value="Gunung Merbabu">Gunung Merbabu</option>
                    <option value="Gunung Semeru">Gunung Semeru</option>
                    <option value="Gunung Prau">Gunung Prau</option>
                </select>

                <select
                    id="catalog-category-filter"
                    aria-label="Pilih kategori"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Pilih Kategori</option>
                    <option value="Tenda">Tenda</option>
                    <option value="Tas Carrier">Tas Carrier</option>
                    <option value="Sleeping Bag">Sleeping Bag</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>

                <button
                    type="button"
                    id="open-add-catalog-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Alat</span>
                </button>
            </div>

            {{-- Tabel Katalog Alat Vendor --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-10 px-2 py-3 text-center">No.</th>
                            <th class="w-14 px-2 py-3 text-center">Foto</th>
                            <th class="px-2.5 py-3">Nama Alat</th>
                            <th class="px-2.5 py-3">Vendor</th>
                            <th class="px-2.5 py-3">Gunung</th>
                            <th class="px-2.5 py-3">Kategori</th>
                            <th class="px-2 py-3 text-center">Ukuran</th>
                            <th class="px-2.5 py-3 whitespace-nowrap">Harga Sewa<br><span class="font-semibold text-slate-500 dark:text-emerald-200/70">(per hari)</span></th>
                            <th class="px-2 py-3 text-center whitespace-nowrap">Stok<br><span class="font-semibold text-slate-500 dark:text-emerald-200/70">(Total)</span></th>
                            <th class="px-2.5 py-3 text-center">Status</th>
                            <th class="px-2 py-3 text-center">Aksi</th>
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
                    Menampilkan 1 – 5 dari 126 data
                </div>

                <div class="flex items-center gap-1" id="catalog-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <span class="px-1.5 text-xs font-semibold text-slate-400 dark:text-emerald-200/60">...</span>
                    <button type="button" data-page="26" class="catalog-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">26</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Alat Vendor --}}
        <aside id="catalog-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="catalog-drawer-title" class="text-sm font-extrabold">Tambah / Edit Alat Vendor</h2>
                <button
                    type="button"
                    id="close-catalog-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="catalog-item-form" class="space-y-3 p-4 text-xs">
                <input type="hidden" id="form-catalog-id" value="">

                {{-- Vendor --}}
                <div>
                    <label for="form-catalog-vendor" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Vendor <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                        </svg>
                        <select
                            id="form-catalog-vendor"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-8 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Basecamp Rinjani Store" selected>Basecamp Rinjani Store</option>
                            <option value="Sembalun Hiking Supply">Sembalun Hiking Supply</option>
                            <option value="Merbabu Outdoor Rental">Merbabu Outdoor Rental</option>
                            <option value="Semeru Gear Rental">Semeru Gear Rental</option>
                            <option value="Prahu Adventure Store">Prahu Adventure Store</option>
                        </select>
                    </div>
                </div>

                {{-- Gunung --}}
                <div>
                    <label for="form-catalog-mountain" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Gunung <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <select
                            id="form-catalog-mountain"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-8 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Gunung Rinjani" selected>Gunung Rinjani</option>
                            <option value="Gunung Merbabu">Gunung Merbabu</option>
                            <option value="Gunung Semeru">Gunung Semeru</option>
                            <option value="Gunung Prau">Gunung Prau</option>
                        </select>
                    </div>
                </div>

                {{-- Nama Alat --}}
                <div>
                    <label for="form-catalog-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Nama Alat <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-catalog-name"
                        value="Carrier 60L"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="form-catalog-category" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Kategori <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <select
                            id="form-catalog-category"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-8 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Tas Carrier" selected>Tas Carrier</option>
                            <option value="Tenda">Tenda</option>
                            <option value="Sleeping Bag">Sleeping Bag</option>
                            <option value="Aksesoris">Aksesoris</option>
                        </select>
                    </div>
                </div>

                {{-- Pilihan Ukuran + Switch Gunakan Ukuran --}}
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-2.5 dark:border-emerald-800/60 dark:bg-[#052113]">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1 font-bold text-slate-800 dark:text-white">
                            <span>Pilihan Ukuran</span>
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" d="M12 8v4m0 4h.01" />
                            </svg>
                        </span>

                        <label class="inline-flex cursor-pointer items-center gap-1.5 select-none">
                            <input type="checkbox" id="toggle-use-size" checked class="peer sr-only">
                            <span class="relative h-4 w-7 rounded-full bg-slate-300 transition peer-checked:bg-[#065f32] after:absolute after:top-0.5 after:left-0.5 after:h-3 after:w-3 after:rounded-full after:bg-white after:transition peer-checked:after:translate-x-3"></span>
                            <span class="text-[11px] font-bold text-slate-700 dark:text-emerald-100">Gunakan Ukuran</span>
                        </label>
                    </div>

                    <div id="size-selector-body" class="flex flex-wrap items-center gap-1.5">
                        <div id="catalog-size-chips" class="flex flex-wrap items-center gap-1">
                            {{-- Dirender oleh JavaScript --}}
                        </div>
                        <select
                            id="add-size-option-select"
                            aria-label="Tambah pilihan ukuran"
                            class="ml-auto w-14 cursor-pointer rounded-md border border-slate-200 bg-white px-1.5 py-0.5 text-[11px] font-semibold text-slate-600 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200"
                        >
                            <option value="">+ Size</option>
                            <option value="XS">XS</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                        </select>
                    </div>
                </div>

                {{-- Harga Sewa per Hari & Stok (Total) --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="form-catalog-price" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Harga Sewa per Hari <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute top-1/2 left-2.5 -translate-y-1/2 text-[11px] font-bold text-slate-500 dark:text-emerald-300/75">Rp</span>
                            <input
                                type="text"
                                id="form-catalog-price"
                                value="50.000"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-7 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="form-catalog-stock" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Stok (Total) <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <input
                                type="number"
                                id="form-catalog-stock"
                                min="0"
                                value="8"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-7 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="form-catalog-desc" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Deskripsi
                    </label>
                    <textarea
                        id="form-catalog-desc"
                        rows="2"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Tas carrier kapasitas 60 liter, cocok untuk pendakian 2–4 hari.</textarea>
                </div>

                {{-- Foto Alat --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">Foto Alat</div>
                    <div class="flex items-center gap-3">
                        <div class="relative h-20 w-24 shrink-0 overflow-visible rounded-xl border border-slate-200 bg-sky-50 dark:border-emerald-700/60 dark:bg-emerald-950/60">
                            <button
                                type="button"
                                id="remove-catalog-photo-btn"
                                title="Hapus foto"
                                aria-label="Hapus foto"
                                class="absolute -top-1.5 -right-1.5 z-10 flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-slate-500 text-[10px] font-bold text-white shadow-2xs hover:bg-rose-600"
                            >
                                ×
                            </button>
                            <div id="catalog-photo-placeholder" class="flex h-full w-full items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100 p-1">
                                <svg class="h-14 w-14" viewBox="0 0 64 64" fill="none">
                                    <rect x="18" y="14" width="28" height="38" rx="8" fill="#1d4ed8" />
                                    <rect x="22" y="24" width="20" height="16" rx="4" fill="#3b82f6" />
                                    <path d="M24 14v-4h16v4" stroke="#1e3a8a" stroke-width="3" />
                                </svg>
                            </div>
                            <img id="catalog-photo-img" src="" alt="Preview Foto Alat" class="hidden h-full w-full rounded-xl object-cover">
                        </div>

                        <label
                            for="form-catalog-photo"
                            class="flex flex-1 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-3 py-2.5 text-center transition hover:border-[#065f32] hover:bg-emerald-50/40 dark:border-emerald-700/60 dark:bg-[#052113] dark:hover:border-emerald-400"
                        >
                            <svg class="mb-1 h-4 w-4 text-slate-500 dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="catalog-photo-label" class="text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                                Pilih atau seret foto (maks. 5 MB)
                            </span>
                            <span class="mt-0.5 text-[10px] text-slate-500 dark:text-emerald-200/70">
                                Format: JPG, JPEG, PNG
                            </span>
                            <input type="file" id="form-catalog-photo" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Status Segmented Toggle (Tersedia / Tidak Tersedia) --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">
                        Status <span class="text-rose-600">*</span>
                    </div>
                    <input type="hidden" id="form-catalog-status" value="Tersedia">
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            data-catalog-status="Tersedia"
                            class="catalog-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#065f32] bg-emerald-50/80 px-3 py-2 text-xs font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300"
                        >
                            <span>✓</span>
                            <span>Tersedia</span>
                        </button>
                        <button
                            type="button"
                            data-catalog-status="Tidak Tersedia"
                            class="catalog-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>⏸</span>
                            <span>Tidak Tersedia</span>
                        </button>
                    </div>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-catalog-drawer-btn"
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
    const items = @json($catalogItems);
    const totalDisplay = 126;
    const perPage = 5;
    let currentPage = 1;
    let activeSizes = ['S', 'M', 'L', 'XL'];

    const searchInput = document.getElementById('catalog-search-input');
    const vendorFilter = document.getElementById('catalog-vendor-filter');
    const mountainFilter = document.getElementById('catalog-mountain-filter');
    const categoryFilter = document.getElementById('catalog-category-filter');
    const tbody = document.getElementById('catalog-table-tbody');
    const paginationInfo = document.getElementById('catalog-pagination-info');
    const drawer = document.getElementById('catalog-form-drawer');
    const tableCard = document.getElementById('catalog-table-card');
    const sizeChipsEl = document.getElementById('catalog-size-chips');
    const useSizeCheckbox = document.getElementById('toggle-use-size');
    const sizeBodyEl = document.getElementById('size-selector-body');
    const toastEl = document.getElementById('catalog-toast');
    const toastMsg = document.getElementById('catalog-toast-msg');

    const formatRupiah = (num) => `Rp ${Number(num || 0).toLocaleString('id-ID')}`;
    const formatNumber = (num) => Number(num || 0).toLocaleString('id-ID');
    const parseDigits = (str) => Number(String(str || '').replace(/[^\d]/g, '')) || 0;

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

    const renderGearThumb = (art) => {
        const backgrounds = {
            tent: 'from-amber-100 via-orange-50 to-amber-200',
            carrier: 'from-sky-100 via-blue-50 to-indigo-100',
            sleeping_bag: 'from-indigo-100 via-sky-50 to-slate-200',
            pole: 'from-slate-100 via-zinc-50 to-slate-200',
            headlamp: 'from-amber-100 via-yellow-50 to-orange-100',
        };
        const bg = backgrounds[art] || backgrounds.carrier;
        return `<div class="mx-auto flex h-11 w-11 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br ${bg} dark:border-emerald-800/60">
            <svg class="h-8 w-8 text-slate-700" viewBox="0 0 36 36" fill="none">
                <path d="M6 27L18 10l12 17H6z" fill="#ea580c" opacity="0.85" />
                <path d="M15 27l3-6 3 6h-6z" fill="#fff7ed" />
            </svg>
        </div>`;
    };

    const renderCategoryBadge = (category) => {
        const iconMap = {
            'Tenda': '⛺',
            'Tas Carrier': '🎒',
            'Sleeping Bag': '🛌',
            'Aksesoris': '🔦',
        };
        const ico = iconMap[category] || '📦';
        return `<span class="inline-flex items-center gap-1 rounded-md border border-slate-200/80 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-100">
            <span>${ico}</span><span>${category}</span>
        </span>`;
    };

    const renderSizesCell = (sizes) => {
        if (!Array.isArray(sizes) || !sizes.length) {
            return `<span class="font-bold text-slate-400 dark:text-emerald-200/50">-</span>`;
        }
        return `<div class="inline-flex items-center justify-center gap-1">
            ${sizes.map((s) => `<span class="rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[10px] font-bold text-slate-700 dark:border-emerald-700/60 dark:bg-emerald-950/60 dark:text-emerald-200">${s}</span>`).join('')}
        </div>`;
    };

    const renderStatusBadge = (status) => {
        if (status === 'Tidak Tersedia') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                <span>⏸</span><span>Tidak Tersedia</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
            <span>✓</span><span>Tersedia</span>
        </span>`;
    };

    const setCatalogStatus = (status) => {
        document.getElementById('form-catalog-status').value = status;
        document.querySelectorAll('.catalog-status-btn').forEach((btn) => {
            const active = btn.dataset.catalogStatus === status;
            btn.className = active
                ? 'catalog-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-[#065f32] bg-emerald-50/80 px-3 py-2 text-xs font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300'
                : 'catalog-status-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80';
        });
    };

    const renderSizeChips = () => {
        if (!sizeChipsEl) return;
        sizeChipsEl.innerHTML = activeSizes.map((sz, idx) => `
            <span class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-white px-1.5 py-0.5 text-[11px] font-bold text-slate-700 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100">
                <span>${sz}</span>
                <button type="button" data-remove-size="${idx}" aria-label="Hapus ukuran ${sz}" class="cursor-pointer text-slate-400 hover:text-rose-600">×</button>
            </span>
        `).join('');
    };

    const syncSizeBodyState = () => {
        const enabled = Boolean(useSizeCheckbox?.checked);
        if (!sizeBodyEl) return;
        sizeBodyEl.classList.toggle('opacity-40', !enabled);
        sizeBodyEl.classList.toggle('pointer-events-none', !enabled);
    };

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const vnd = vendorFilter?.value || '';
        const mnt = mountainFilter?.value || '';
        const cat = categoryFilter?.value || '';

        return items.filter((item) => {
            const matchQ = !q
                || item.name.toLowerCase().includes(q)
                || item.short_desc.toLowerCase().includes(q)
                || item.vendor.toLowerCase().includes(q);
            const matchVnd = !vnd || item.vendor === vnd;
            const matchMnt = !mnt || item.mountain === mnt;
            const matchCat = !cat || item.category === cat;
            return matchQ && matchVnd && matchMnt && matchCat;
        });
    };

    const renderTable = () => {
        const list = getFiltered();
        const isDefault = list.length === items.length && items.length === 5;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="11" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada alat vendor yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((item, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-2 py-3 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-1.5 py-3 text-center">${renderGearThumb(item.art)}</td>
                <td class="px-2.5 py-3">
                    <div class="font-extrabold text-slate-900 dark:text-white">${item.name}</div>
                    <div class="mt-0.5 text-[11px] leading-snug text-slate-500 dark:text-emerald-200/70">${item.short_desc}</div>
                </td>
                <td class="px-2.5 py-3">
                    <div class="flex items-start gap-1 text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                        </svg>
                        <span class="leading-tight">${item.vendor}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3">
                    <div class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span>${item.mountain}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3 whitespace-nowrap">${renderCategoryBadge(item.category)}</td>
                <td class="px-2 py-3 text-center whitespace-nowrap">${renderSizesCell(item.sizes)}</td>
                <td class="px-2.5 py-3 font-bold whitespace-nowrap text-slate-800 dark:text-white">${formatRupiah(item.price_per_day)}</td>
                <td class="px-2 py-3 text-center font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.stock}</td>
                <td class="px-2 py-3 text-center whitespace-nowrap">${renderStatusBadge(item.status)}</td>
                <td class="px-2 py-3 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1">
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

    const openDrawer = (item = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (item) {
            document.getElementById('form-catalog-id').value = String(item.id);
            document.getElementById('form-catalog-vendor').value = item.vendor;
            document.getElementById('form-catalog-mountain').value = item.mountain;
            document.getElementById('form-catalog-name').value = item.name;
            document.getElementById('form-catalog-category').value = item.category;
            document.getElementById('form-catalog-price').value = formatNumber(item.price_per_day);
            document.getElementById('form-catalog-stock').value = String(item.stock);
            document.getElementById('form-catalog-desc').value = item.full_desc || item.short_desc;
            const hasSizes = Array.isArray(item.sizes) && item.sizes.length > 0;
            if (useSizeCheckbox) useSizeCheckbox.checked = hasSizes;
            activeSizes = hasSizes ? [...item.sizes] : ['S', 'M', 'L', 'XL'];
            setCatalogStatus(item.status);
        } else {
            document.getElementById('form-catalog-id').value = '';
            document.getElementById('form-catalog-vendor').value = 'Basecamp Rinjani Store';
            document.getElementById('form-catalog-mountain').value = 'Gunung Rinjani';
            document.getElementById('form-catalog-name').value = '';
            document.getElementById('form-catalog-category').value = 'Tas Carrier';
            document.getElementById('form-catalog-price').value = '50.000';
            document.getElementById('form-catalog-stock').value = '5';
            document.getElementById('form-catalog-desc').value = '';
            if (useSizeCheckbox) useSizeCheckbox.checked = true;
            activeSizes = ['S', 'M', 'L', 'XL'];
            setCatalogStatus('Tersedia');
        }
        renderSizeChips();
        syncSizeBodyState();
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-catalog-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-catalog-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-catalog-drawer-btn')?.addEventListener('click', closeDrawer);

    document.querySelectorAll('.catalog-status-btn').forEach((btn) => {
        btn.addEventListener('click', () => setCatalogStatus(btn.dataset.catalogStatus));
    });

    useSizeCheckbox?.addEventListener('change', syncSizeBodyState);

    document.getElementById('add-size-option-select')?.addEventListener('change', (e) => {
        const val = e.target.value;
        if (val && !activeSizes.includes(val)) {
            activeSizes.push(val);
            renderSizeChips();
        }
        e.target.value = '';
    });

    sizeChipsEl?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-size]');
        if (!btn) return;
        const idx = Number(btn.dataset.removeSize);
        activeSizes.splice(idx, 1);
        renderSizeChips();
    });

    document.getElementById('form-catalog-photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
            showToast('Ukuran foto melebihi batas maksimal 5 MB.');
            e.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const img = document.getElementById('catalog-photo-img');
            const placeholder = document.getElementById('catalog-photo-placeholder');
            if (img && placeholder) {
                img.src = String(reader.result);
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            document.getElementById('catalog-photo-label').textContent = file.name;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('remove-catalog-photo-btn')?.addEventListener('click', () => {
        const img = document.getElementById('catalog-photo-img');
        const placeholder = document.getElementById('catalog-photo-placeholder');
        const input = document.getElementById('form-catalog-photo');
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        placeholder?.classList.remove('hidden');
        if (input) input.value = '';
        document.getElementById('catalog-photo-label').textContent = 'Pilih atau seret foto (maks. 5 MB)';
    });

    document.getElementById('catalog-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-catalog-id').value;
        const vendor = document.getElementById('form-catalog-vendor').value;
        const mountain = document.getElementById('form-catalog-mountain').value;
        const name = document.getElementById('form-catalog-name').value.trim();
        const category = document.getElementById('form-catalog-category').value;
        const pricePerDay = parseDigits(document.getElementById('form-catalog-price').value);
        const stock = Number(document.getElementById('form-catalog-stock').value) || 0;
        const fullDesc = document.getElementById('form-catalog-desc').value.trim();
        const status = document.getElementById('form-catalog-status').value;
        const sizes = useSizeCheckbox?.checked ? [...activeSizes] : [];

        if (idVal) {
            const target = items.find((i) => i.id === Number(idVal));
            if (target) {
                target.vendor = vendor;
                target.mountain = mountain;
                target.name = name;
                target.category = category;
                target.price_per_day = pricePerDay;
                target.stock = stock;
                target.short_desc = fullDesc;
                target.full_desc = fullDesc;
                target.status = status;
                target.sizes = sizes;
                showToast(`Alat "${name}" pada ${vendor} berhasil diperbarui.`);
            }
        } else {
            items.unshift({
                id: Date.now(),
                name,
                short_desc: fullDesc || `Perlengkapan ${category.toLowerCase()}.`,
                full_desc: fullDesc,
                vendor,
                mountain,
                category,
                sizes,
                price_per_day: pricePerDay,
                stock,
                status,
                art: 'carrier',
            });
            showToast(`Alat "${name}" berhasil ditambahkan ke katalog ${vendor}.`);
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
            openDrawer(item);
        } else if (action === 'delete') {
            const idx = items.findIndex((i) => i.id === id);
            if (idx !== -1) {
                items.splice(idx, 1);
                renderTable();
                showToast(`Alat "${item.name}" telah dihapus.`);
            }
        }
    });

    [searchInput, vendorFilter, mountainFilter, categoryFilter].forEach((el) => {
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

    setCatalogStatus('Tersedia');
    renderSizeChips();
    syncSizeBodyState();
    renderTable();
})();
</script>
@endpush