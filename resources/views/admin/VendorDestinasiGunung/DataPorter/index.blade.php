@extends('admin.layouts.app')

{{-- @section('title', 'Data Porter')
@section('subtitle', 'Kelola data porter aktif, tarif jasa, dan ketersediaan jadwal.')
@section('icon', 'mountain') --}}

@section('header_title', 'Data Porter')
@section('header_subtitle', 'Kelola data porter aktif, tarif jasa, dan ketersediaan jadwal.')
@section('header_icon', 'mountain')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-porters',
            'label' => 'Total Porter',
            'value' => '18',
            'unit' => 'Orang',
            'icon' => 'group',
            'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
            'icon_bg' => 'bg-purple-100/90 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
        ],
        [
            'id' => 'stat-active-porters',
            'label' => 'Porter Aktif',
            'value' => '15',
            'unit' => 'Orang',
            'icon' => 'check',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-inactive-porters',
            'label' => 'Tidak Aktif',
            'value' => '2',
            'unit' => 'Orang',
            'icon' => 'pause',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
        [
            'id' => 'stat-onduty-porters',
            'label' => 'Sedang Bertugas',
            'value' => '1',
            'unit' => 'Orang',
            'icon' => 'trek',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
    ];

    $porters = [
        [
            'id' => 1,
            'name' => 'Pa Wowo',
            'code' => 'PWL001',
            'phone' => '0812-3456-7890',
            'mountains' => ['Rinjani', 'Semeru', 'Merbabu'],
            'experience_years' => 5,
            'total_trips' => 20,
            'bio' => 'Sudah menjelajah 20 gunung di Indonesia dan menjadi porter selama 5 tahun. Berpengalaman dalam pendakian Rinjani, Semeru, dan Merbabu.',
            'status' => 'Aktif',
            'avatar_theme' => 'wowo',
        ],
        [
            'id' => 2,
            'name' => 'Mas Dedi',
            'code' => 'PWL002',
            'phone' => '0813-9876-5432',
            'mountains' => ['Rinjani', 'Gede Pangrango'],
            'experience_years' => 4,
            'total_trips' => 17,
            'bio' => 'Berpengalaman memandu dan membawa logistik pendaki di jalur Rinjani serta Gede Pangrango.',
            'status' => 'Aktif',
            'avatar_theme' => 'dedi',
        ],
        [
            'id' => 3,
            'name' => 'Mas Bagas',
            'code' => 'PWL003',
            'phone' => '0857-1122-3344',
            'mountains' => ['Merbabu', 'Sumbing'],
            'experience_years' => 3,
            'total_trips' => 12,
            'bio' => 'Porter berpengalaman di kawasan Merbabu dan Sumbing dengan pemahaman jalur serta cuaca yang baik.',
            'status' => 'Aktif',
            'avatar_theme' => 'bagas',
        ],
        [
            'id' => 4,
            'name' => 'Mas Guntur',
            'code' => 'PWL004',
            'phone' => '0812-7788-9900',
            'mountains' => ['Semeru', 'Arjuno'],
            'experience_years' => 6,
            'total_trips' => 25,
            'bio' => 'Porter senior dengan jam terbang tinggi pada rute Semeru dan Arjuno Welirang.',
            'status' => 'Sedang Bertugas',
            'avatar_theme' => 'guntur',
        ],
        [
            'id' => 5,
            'name' => 'Mas Rizal',
            'code' => 'PWL005',
            'phone' => '0858-6677-2211',
            'mountains' => ['Rinjani', 'Prau'],
            'experience_years' => 2,
            'total_trips' => 8,
            'bio' => 'Siap membantu persiapan basecamp dan perjalanan pendakian di Rinjani maupun Gunung Prau.',
            'status' => 'Tidak Aktif',
            'avatar_theme' => 'rizal',
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 4 Kartu Statistik --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'group')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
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
                            <circle cx="14" cy="5" r="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21l3-7 3 2 2-6 3 2M5 17h4" />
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
    <div id="porter-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="porter-toast-msg"></span>
        <button type="button" id="porter-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Porter) & Kanan (Panel Form Tambah / Edit Porter) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Porter --}}
        <div id="porter-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter Status, Filter Gunung Keahlian & + Tambah Porter --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[175px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="porter-search-input"
                        placeholder="Cari nama porter..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="porter-status-filter"
                    aria-label="Pilih status porter"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Pilih Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Sedang Bertugas">Sedang Bertugas</option>
                </select>

                <select
                    id="porter-mountain-filter"
                    aria-label="Pilih gunung keahlian"
                    class="w-40 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Pilih Gunung Keahlian</option>
                    <option value="Rinjani">Rinjani</option>
                    <option value="Semeru">Semeru</option>
                    <option value="Merbabu">Merbabu</option>
                    <option value="Gede Pangrango">Gede Pangrango</option>
                    <option value="Sumbing">Sumbing</option>
                    <option value="Arjuno">Arjuno</option>
                    <option value="Prau">Prau</option>
                </select>

                <button
                    type="button"
                    id="open-add-porter-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Porter</span>
                </button>
            </div>

            {{-- Tabel Data Porter --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-11 px-2.5 py-3 text-center">No.</th>
                            <th class="w-16 px-2 py-3 text-center">Foto</th>
                            <th class="px-2.5 py-3">Nama Porter</th>
                            <th class="px-2.5 py-3">Kontak</th>
                            <th class="px-2.5 py-3">Gunung Keahlian</th>
                            <th class="px-2.5 py-3">Pengalaman</th>
                            <th class="px-2.5 py-3 text-center">Status</th>
                            <th class="px-2.5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="porter-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="porter-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 18 data
                </div>

                <div class="flex items-center gap-1" id="porter-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="porter-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="porter-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="porter-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-page="4" class="porter-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">4</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Porter --}}
        <aside id="porter-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="porter-drawer-title" class="text-sm font-extrabold">Tambah / Edit Porter</h2>
                <button
                    type="button"
                    id="close-porter-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="porter-item-form" class="space-y-3 p-4 text-xs">
                <input type="hidden" id="form-porter-id" value="">

                {{-- Foto Porter --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">Foto Porter</div>
                    <div class="flex items-center gap-3">
                        <div class="relative h-20 w-20 shrink-0 overflow-visible rounded-xl border border-slate-200 bg-slate-100 dark:border-emerald-700/60 dark:bg-emerald-950/60">
                            <button
                                type="button"
                                id="remove-porter-photo-btn"
                                title="Hapus foto"
                                aria-label="Hapus foto"
                                class="absolute -top-1.5 -right-1.5 z-10 flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-slate-500 text-[10px] font-bold text-white shadow-2xs hover:bg-rose-600"
                            >
                                ×
                            </button>
                            <div id="porter-photo-placeholder" class="flex h-full w-full flex-col items-center justify-center overflow-hidden rounded-xl bg-gradient-to-b from-sky-200 via-emerald-100 to-emerald-800 text-slate-800">
                                <svg class="h-14 w-14" viewBox="0 0 64 64" fill="none">
                                    <circle cx="32" cy="22" r="10" fill="#7c2d12" />
                                    <path d="M16 54c0-9 7-16 16-16s16 7 16 16H16z" fill="#1e3a8a" />
                                    <path d="M22 15h20l-4-6H26l-4 6z" fill="#334155" />
                                </svg>
                            </div>
                            <img id="porter-photo-img" src="" alt="Preview Foto Porter" class="hidden h-full w-full rounded-xl object-cover">
                        </div>

                        <label
                            for="form-porter-photo"
                            class="flex flex-1 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-3 py-2.5 text-center transition hover:border-[#065f32] hover:bg-emerald-50/40 dark:border-emerald-700/60 dark:bg-[#052113] dark:hover:border-emerald-400"
                        >
                            <svg class="mb-1 h-4 w-4 text-slate-500 dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="porter-photo-label" class="text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                                Pilih atau seret foto (maks. 5 MB)
                            </span>
                            <span class="mt-0.5 text-[10px] text-slate-500 dark:text-emerald-200/70">
                                Format: JPG, JPEG, PNG
                            </span>
                            <input type="file" id="form-porter-photo" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Nama Porter --}}
                <div>
                    <label for="form-porter-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Nama Porter <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-porter-name"
                        value="Pa Wowo"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Kode Porter & No. WhatsApp --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="form-porter-code" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Kode Porter <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="form-porter-code"
                            value="PWL001"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="form-porter-phone" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            No. WhatsApp <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <input
                                type="text"
                                id="form-porter-phone"
                                value="0812-3456-7890"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-7 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>
                </div>

                {{-- Gunung Keahlian (Chips + Dropdown Tambah) --}}
                <div>
                    <label for="add-mountain-skill-select" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Gunung Keahlian <span class="text-rose-600">*</span>
                    </label>
                    <div class="flex flex-wrap items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 focus-within:border-[#065f32] dark:border-emerald-700/60 dark:bg-[#041d11]">
                        <div id="porter-skill-chips" class="flex flex-wrap items-center gap-1.5">
                            {{-- Dirender oleh JavaScript --}}
                        </div>
                        <select
                            id="add-mountain-skill-select"
                            aria-label="Tambah gunung keahlian"
                            class="ml-auto w-16 cursor-pointer bg-transparent text-xs font-medium text-slate-500 focus:outline-none dark:text-emerald-200"
                        >
                            <option value="">+ Pilih</option>
                            <option value="Rinjani">Rinjani</option>
                            <option value="Semeru">Semeru</option>
                            <option value="Merbabu">Merbabu</option>
                            <option value="Gede Pangrango">Gede Pangrango</option>
                            <option value="Sumbing">Sumbing</option>
                            <option value="Arjuno">Arjuno</option>
                            <option value="Prau">Prau</option>
                        </select>
                    </div>
                </div>

                {{-- Pengalaman (Tahun) & Total Pendakian (±) --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="form-porter-exp" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Pengalaman (Tahun) <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="number"
                            id="form-porter-exp"
                            min="0"
                            value="5"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="form-porter-trips" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Total Pendakian (±) <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="number"
                            id="form-porter-trips"
                            min="0"
                            value="20"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Biografi Singkat --}}
                <div>
                    <label for="form-porter-bio" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Biografi Singkat
                    </label>
                    <textarea
                        id="form-porter-bio"
                        rows="3"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Sudah menjelajah 20 gunung di Indonesia dan menjadi porter selama 5 tahun. Berpengalaman dalam pendakian Rinjani, Semeru, dan Merbabu.</textarea>
                </div>

                {{-- Status Segmented Toggle (Aktif / Tidak Aktif / Sedang Bertugas) --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">
                        Status <span class="text-rose-600">*</span>
                    </div>
                    <input type="hidden" id="form-porter-status" value="Aktif">
                    <div class="grid grid-cols-3 gap-1.5">
                        <button
                            type="button"
                            data-porter-status="Aktif"
                            class="porter-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-[#065f32] bg-emerald-50/80 px-2 py-2 text-[11px] font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300"
                        >
                            <span>✓</span>
                            <span>Aktif</span>
                        </button>
                        <button
                            type="button"
                            data-porter-status="Tidak Aktif"
                            class="porter-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>⏸</span>
                            <span>Tidak Aktif</span>
                        </button>
                        <button
                            type="button"
                            data-porter-status="Sedang Bertugas"
                            class="porter-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>🧗</span>
                            <span class="truncate">Sedang Bertugas</span>
                        </button>
                    </div>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-porter-drawer-btn"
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
    const porters = @json($porters);
    const totalDisplay = 18;
    const perPage = 5;
    let currentPage = 1;
    let skillChipsState = ['Rinjani', 'Semeru', 'Merbabu'];

    const searchInput = document.getElementById('porter-search-input');
    const statusFilter = document.getElementById('porter-status-filter');
    const mountainFilter = document.getElementById('porter-mountain-filter');
    const tbody = document.getElementById('porter-table-tbody');
    const paginationInfo = document.getElementById('porter-pagination-info');
    const drawer = document.getElementById('porter-form-drawer');
    const tableCard = document.getElementById('porter-table-card');
    const chipsContainer = document.getElementById('porter-skill-chips');
    const toastEl = document.getElementById('porter-toast');
    const toastMsg = document.getElementById('porter-toast-msg');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('porter-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const renderAvatar = (theme) => {
        const backgrounds = {
            wowo: 'from-sky-200 via-emerald-100 to-emerald-800',
            dedi: 'from-amber-100 via-stone-200 to-amber-800',
            bagas: 'from-teal-100 via-slate-200 to-teal-800',
            guntur: 'from-emerald-100 via-lime-100 to-emerald-900',
            rizal: 'from-sky-100 via-slate-200 to-slate-700',
        };
        const bg = backgrounds[theme] || backgrounds.wowo;
        return `<div class="mx-auto flex h-11 w-11 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-b ${bg} dark:border-emerald-800/60">
            <svg class="h-9 w-9" viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="17" r="7.5" fill="#7c2d12" />
                <path d="M11 42c0-7 5.8-12 13-12s13 5 13 12H11z" fill="#1e3a8a" />
                <path d="M17 12h14l-3-4.5h-8L17 12z" fill="#334155" />
            </svg>
        </div>`;
    };

    const renderStatusBadge = (status) => {
        if (status === 'Sedang Bertugas') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2.5 py-0.5 text-[10px] font-bold leading-tight text-sky-700 dark:bg-sky-950/70 dark:text-sky-300">
                <span>🧗</span><span>Sedang<br>Bertugas</span>
            </span>`;
        }
        if (status === 'Tidak Aktif') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                <span>⏸</span><span>Tidak Aktif</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
            <span>✓</span><span>Aktif</span>
        </span>`;
    };

    const setPorterStatus = (status) => {
        document.getElementById('form-porter-status').value = status;
        document.querySelectorAll('.porter-status-btn').forEach((btn) => {
            const active = btn.dataset.porterStatus === status;
            btn.className = active
                ? 'porter-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-[#065f32] bg-emerald-50/80 px-2 py-2 text-[11px] font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300'
                : 'porter-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80';
        });
    };

    const renderSkillChips = () => {
        if (!chipsContainer) return;
        chipsContainer.innerHTML = skillChipsState.map((mnt, idx) => `
            <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:bg-emerald-900/70 dark:text-emerald-100">
                <span>${mnt}</span>
                <button type="button" data-remove-skill="${idx}" aria-label="Hapus ${mnt}" class="cursor-pointer text-slate-400 hover:text-rose-600 dark:text-emerald-300">×</button>
            </span>
        `).join('');
    };

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const st = statusFilter?.value || '';
        const mnt = mountainFilter?.value || '';

        return porters.filter((p) => {
            const matchQ = !q
                || p.name.toLowerCase().includes(q)
                || p.code.toLowerCase().includes(q)
                || p.phone.toLowerCase().includes(q);
            const matchSt = !st || p.status === st;
            const matchMnt = !mnt || (p.mountains || []).includes(mnt);
            return matchQ && matchSt && matchMnt;
        });
    };

    const renderTable = () => {
        const list = getFiltered();
        const isDefault = list.length === porters.length && porters.length === 5;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data porter yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((p, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-2.5 py-3.5 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-2 py-3.5 text-center">${renderAvatar(p.avatar_theme)}</td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="font-extrabold text-slate-900 dark:text-white">${p.name}</div>
                    <div class="mt-0.5 text-[11px] font-medium text-slate-500 dark:text-emerald-200/70">${p.code}</div>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>${p.phone}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5">
                    <div class="flex items-start gap-1.5 text-slate-700 dark:text-emerald-100">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span class="max-w-[140px] leading-snug font-semibold">${(p.mountains || []).join(', ')}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="flex items-start gap-1.5">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 13L7 21l5-3 5 3-1.5-8" />
                        </svg>
                        <div>
                            <div class="font-bold text-slate-800 dark:text-white">${p.experience_years} Tahun</div>
                            <div class="text-[11px] text-slate-500 dark:text-emerald-200/75">± ${p.total_trips} Pendakian</div>
                        </div>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 text-center whitespace-nowrap">${renderStatusBadge(p.status)}</td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1">
                        <button type="button" data-action="view" data-id="${p.id}" title="Lihat detail" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${p.id}" title="Edit porter" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button type="button" data-action="delete" data-id="${p.id}" title="Hapus porter" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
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

    const openDrawer = (porter = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (porter) {
            document.getElementById('form-porter-id').value = String(porter.id);
            document.getElementById('form-porter-name').value = porter.name;
            document.getElementById('form-porter-code').value = porter.code;
            document.getElementById('form-porter-phone').value = porter.phone;
            document.getElementById('form-porter-exp').value = String(porter.experience_years);
            document.getElementById('form-porter-trips').value = String(porter.total_trips);
            document.getElementById('form-porter-bio').value = porter.bio || '';
            skillChipsState = [...(porter.mountains || [])];
            setPorterStatus(porter.status);
        } else {
            document.getElementById('form-porter-id').value = '';
            document.getElementById('form-porter-name').value = '';
            document.getElementById('form-porter-code').value = `PWL00${porters.length + 1}`;
            document.getElementById('form-porter-phone').value = '';
            document.getElementById('form-porter-exp').value = '1';
            document.getElementById('form-porter-trips').value = '0';
            document.getElementById('form-porter-bio').value = '';
            skillChipsState = ['Rinjani'];
            setPorterStatus('Aktif');
        }
        renderSkillChips();
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-porter-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-porter-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-porter-drawer-btn')?.addEventListener('click', closeDrawer);

    document.querySelectorAll('.porter-status-btn').forEach((btn) => {
        btn.addEventListener('click', () => setPorterStatus(btn.dataset.porterStatus));
    });

    document.getElementById('add-mountain-skill-select')?.addEventListener('change', (e) => {
        const val = e.target.value;
        if (val && !skillChipsState.includes(val)) {
            skillChipsState.push(val);
            renderSkillChips();
        }
        e.target.value = '';
    });

    chipsContainer?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-skill]');
        if (!btn) return;
        const idx = Number(btn.dataset.removeSkill);
        if (skillChipsState.length > 1) {
            skillChipsState.splice(idx, 1);
            renderSkillChips();
        }
    });

    document.getElementById('form-porter-photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
            showToast('Ukuran foto melebihi batas maksimal 5 MB.');
            e.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const img = document.getElementById('porter-photo-img');
            const placeholder = document.getElementById('porter-photo-placeholder');
            if (img && placeholder) {
                img.src = String(reader.result);
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            document.getElementById('porter-photo-label').textContent = file.name;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('remove-porter-photo-btn')?.addEventListener('click', () => {
        const img = document.getElementById('porter-photo-img');
        const placeholder = document.getElementById('porter-photo-placeholder');
        const input = document.getElementById('form-porter-photo');
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        placeholder?.classList.remove('hidden');
        if (input) input.value = '';
        document.getElementById('porter-photo-label').textContent = 'Pilih atau seret foto (maks. 5 MB)';
    });

    document.getElementById('porter-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-porter-id').value;
        const name = document.getElementById('form-porter-name').value.trim();
        const code = document.getElementById('form-porter-code').value.trim();
        const phone = document.getElementById('form-porter-phone').value.trim();
        const expYears = Number(document.getElementById('form-porter-exp').value) || 0;
        const totalTrips = Number(document.getElementById('form-porter-trips').value) || 0;
        const bio = document.getElementById('form-porter-bio').value.trim();
        const status = document.getElementById('form-porter-status').value;

        if (idVal) {
            const target = porters.find((p) => p.id === Number(idVal));
            if (target) {
                target.name = name;
                target.code = code;
                target.phone = phone;
                target.mountains = [...skillChipsState];
                target.experience_years = expYears;
                target.total_trips = totalTrips;
                target.bio = bio;
                target.status = status;
                showToast(`Data porter "${name}" (${code}) berhasil diperbarui.`);
            }
        } else {
            porters.unshift({
                id: Date.now(),
                name,
                code,
                phone,
                mountains: [...skillChipsState],
                experience_years: expYears,
                total_trips: totalTrips,
                bio,
                status,
                avatar_theme: 'wowo',
            });
            showToast(`Porter "${name}" (${code}) berhasil ditambahkan.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const action = btn.dataset.action;
        const id = Number(btn.dataset.id);
        const item = porters.find((p) => p.id === id);
        if (!item) return;

        if (action === 'view' || action === 'edit') {
            openDrawer(item);
        } else if (action === 'delete') {
            const idx = porters.findIndex((p) => p.id === id);
            if (idx !== -1) {
                porters.splice(idx, 1);
                renderTable();
                showToast(`Porter "${item.name}" telah dihapus.`);
            }
        }
    });

    [searchInput, statusFilter, mountainFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#porter-pagination-controls .porter-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#porter-pagination-controls .porter-page-btn').forEach((b) => {
                b.className = 'porter-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'porter-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    setPorterStatus('Aktif');
    renderSkillChips();
    renderTable();
})();
</script>
@endpush