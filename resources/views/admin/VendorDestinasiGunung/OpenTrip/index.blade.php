@extends('admin.layouts.app')

@section('title', 'Data Open Trip')
@section('subtitle', 'Atur jadwal keberangkatan, kuota peserta, dan paket open trip.')
@section('icon', 'mountain')

@section('header_title', 'Data Open Trip')
@section('header_subtitle', 'Atur jadwal keberangkatan, kuota peserta, dan paket open trip.')
@section('header_icon', 'mountain')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-opentrips',
            'label' => 'Total Open Trip',
            'value' => '12',
            'unit' => 'Paket',
            'icon' => 'calendar_pin',
            'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
            'icon_bg' => 'bg-purple-100/90 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
        ],
        [
            'id' => 'stat-running-opentrips',
            'label' => 'Sedang Berjalan',
            'value' => '3',
            'unit' => 'Trip',
            'icon' => 'play_circle',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-upcoming-opentrips',
            'label' => 'Akan Berangkat',
            'value' => '5',
            'unit' => 'Trip',
            'icon' => 'calendar_clock',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
        [
            'id' => 'stat-done-opentrips',
            'label' => 'Selesai',
            'value' => '3',
            'unit' => 'Trip',
            'icon' => 'check_circle',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
    ];

    $openTrips = [
        [
            'id' => 1,
            'title' => 'Open Trip Rinjani',
            'subtitle' => 'Summit 3.726 mdpl',
            'mountain' => 'Rinjani',
            'organizer' => 'HikeMate Store',
            'pic' => 'Pa Wowo',
            'pic_phone' => '0812-3456-7890',
            'schedule_top' => '10 – 14',
            'schedule_bottom' => 'Des 2026',
            'start_date_form' => '10-12-2026',
            'end_date_form' => '14-12-2026',
            'period' => '2026-12',
            'quota' => 20,
            'registered' => 18,
            'status' => 'Berjalan',
            'duration' => '5 Hari 4 Malam',
            'price_label' => '2.850.000',
            'description' => 'Open trip pendakian Gunung Rinjani dengan estimasi waktu 5 hari 4 malam via Sembalun. Termasuk porter, tenda, konsumsi, dan perlengkapan grup selama pendakian.',
            'theme' => 'rinjani',
            'photo' => null,
        ],
        [
            'id' => 2,
            'title' => 'Open Trip Semeru',
            'subtitle' => 'Mahameru 3.676 mdpl',
            'mountain' => 'Semeru',
            'organizer' => 'Tim Jalur',
            'pic' => 'Mas Dedi',
            'pic_phone' => '0813-9876-5432',
            'schedule_top' => '20 – 23',
            'schedule_bottom' => 'Des 2026',
            'start_date_form' => '20-12-2026',
            'end_date_form' => '23-12-2026',
            'period' => '2026-12',
            'quota' => 16,
            'registered' => 16,
            'status' => 'Selesai',
            'duration' => '4 Hari 3 Malam',
            'price_label' => '1.950.000',
            'description' => 'Pendakian Gunung Semeru via Ranu Pane dan Ranu Kumbolo dengan pendampingan porter berpengalaman.',
            'theme' => 'semeru',
            'photo' => null,
        ],
        [
            'id' => 3,
            'title' => 'Open Trip Merbabu',
            'subtitle' => 'Via Selo',
            'mountain' => 'Merbabu',
            'organizer' => 'HikeMate Store',
            'pic' => 'Mas Bagas',
            'pic_phone' => '0857-1122-3344',
            'schedule_top' => '05 – 07',
            'schedule_bottom' => 'Jan 2027',
            'start_date_form' => '05-01-2027',
            'end_date_form' => '07-01-2027',
            'period' => '2027-01',
            'quota' => 15,
            'registered' => 12,
            'status' => 'Akan Berangkat',
            'duration' => '3 Hari 2 Malam',
            'price_label' => '1.150.000',
            'description' => 'Paket open trip Gunung Merbabu jalur Selo dengan pemandangan savana dan puncak Kenteng Songo.',
            'theme' => 'merbabu',
            'photo' => null,
        ],
        [
            'id' => 4,
            'title' => 'Open Trip Gede Pangrango',
            'subtitle' => 'Cibodas – Surya Kencana',
            'mountain' => 'Gede Pangrango',
            'organizer' => 'Rinjani Team',
            'pic' => 'Mas Guntur',
            'pic_phone' => '0812-7788-9900',
            'schedule_top' => '12 – 14',
            'schedule_bottom' => 'Jan 2027',
            'start_date_form' => '12-01-2027',
            'end_date_form' => '14-01-2027',
            'period' => '2027-01',
            'quota' => 20,
            'registered' => 0,
            'status' => 'Dibuka',
            'duration' => '3 Hari 2 Malam',
            'price_label' => '950.000',
            'description' => 'Jelajah Alun-Alun Surya Kencana dan Puncak Gunung Gede melalui jalur Cibodas.',
            'theme' => 'gede',
            'photo' => null,
        ],
        [
            'id' => 5,
            'title' => 'Open Trip Prau',
            'subtitle' => 'Golden Sunrise',
            'mountain' => 'Prau',
            'organizer' => 'HikeMate Store',
            'pic' => 'Mas Rizal',
            'pic_phone' => '0858-6677-2211',
            'schedule_top' => '17 – 19',
            'schedule_bottom' => 'Jan 2027',
            'start_date_form' => '17-01-2027',
            'end_date_form' => '19-01-2027',
            'period' => '2027-01',
            'quota' => 15,
            'registered' => 7,
            'status' => 'Dibuka',
            'duration' => '3 Hari 2 Malam',
            'price_label' => '850.000',
            'description' => 'Open trip santai ke Gunung Prau di dataran tinggi Dieng dengan panorama golden sunrise.',
            'theme' => 'prau',
            'photo' => null,
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 4 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'calendar_pin')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18M12 13.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" />
                        </svg>
                    @elseif ($card['icon'] === 'play_circle')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 9l5 3-5 3V9z" />
                        </svg>
                    @elseif ($card['icon'] === 'calendar_clock')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18M12 14v2.5l1.5 1" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8" />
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
    <div id="opentrip-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="opentrip-toast-msg"></span>
        <button type="button" id="opentrip-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Open Trip) & Kanan (Panel Form Tambah / Edit Open Trip) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Open Trip --}}
        <div id="opentrip-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter Pembuka, Filter Status, Filter Periode & + Tambah Open Trip --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[165px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="opentrip-search-input"
                        placeholder="Cari judul trip, gunung, atau pembuka..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="opentrip-organizer-filter"
                    aria-label="Filter pembuka trip"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Pembuka</option>
                    <option value="HikeMate Store">HikeMate Store</option>
                    <option value="Tim Jalur">Tim Jalur</option>
                    <option value="Rinjani Team">Rinjani Team</option>
                </select>

                <select
                    id="opentrip-status-filter"
                    aria-label="Filter status open trip"
                    class="w-28 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Status</option>
                    <option value="Berjalan">Berjalan</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Akan Berangkat">Akan Berangkat</option>
                    <option value="Dibuka">Dibuka</option>
                </select>

                <select
                    id="opentrip-period-filter"
                    aria-label="Filter periode"
                    class="w-30 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Periode</option>
                    <option value="2026-12">Des 2026</option>
                    <option value="2027-01">Jan 2027</option>
                </select>

                <button
                    type="button"
                    id="open-add-opentrip-btn"
                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-[#065f32] px-3 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Open Trip</span>
                </button>
            </div>

            {{-- Tabel Data Open Trip --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-10 px-2 py-3 text-center">No.</th>
                            <th class="w-14 px-1.5 py-3 text-center">Foto</th>
                            <th class="px-2.5 py-3">Judul Open Trip</th>
                            <th class="px-2 py-3">Gunung</th>
                            <th class="px-2 py-3">Pembuka Trip</th>
                            <th class="px-2 py-3">Penanggung Jawab</th>
                            <th class="px-2 py-3">Jadwal</th>
                            <th class="px-1.5 py-3 text-center">Kuota</th>
                            <th class="px-1.5 py-3 text-center">Peserta</th>
                            <th class="px-2 py-3 text-center">Status</th>
                            <th class="px-2 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="opentrip-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="opentrip-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 12 data
                </div>

                <div class="flex items-center gap-1" id="opentrip-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="opentrip-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="opentrip-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="opentrip-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Open Trip --}}
        <aside id="opentrip-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="opentrip-drawer-title" class="text-sm font-extrabold">Tambah / Edit Open Trip</h2>
                <button
                    type="button"
                    id="close-opentrip-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="opentrip-item-form" class="space-y-3 p-4 text-xs">
                <input type="hidden" id="form-opentrip-id" value="">

                {{-- Upload Foto / Banner Trip (Drag & Drop + Pilih File + Preview) --}}
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="form-opentrip-photo" class="font-bold text-slate-800 dark:text-white">
                            Foto / Banner Open Trip
                        </label>
                        <span id="opentrip-photo-meta" class="text-[10px] font-medium text-slate-500 dark:text-emerald-200/70">
                            JPG, JPEG, PNG • Maks. 5 MB
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="relative h-20 w-24 shrink-0 overflow-visible rounded-xl border border-slate-200 bg-teal-50 dark:border-emerald-700/60 dark:bg-emerald-950/60">
                            <button
                                type="button"
                                id="remove-opentrip-photo-btn"
                                title="Hapus gambar"
                                aria-label="Hapus gambar"
                                class="absolute -top-1.5 -right-1.5 z-10 flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-slate-600 text-[10px] font-bold text-white shadow-2xs transition hover:bg-rose-600"
                            >
                                ×
                            </button>

                            <div id="opentrip-photo-placeholder" class="flex h-full w-full flex-col items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-sky-300 via-teal-500 to-emerald-900 text-white">
                                <svg class="h-9 w-9 opacity-90" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[9px] font-bold tracking-wide uppercase opacity-95">Preview</span>
                            </div>

                            <img id="opentrip-photo-img" src="" alt="Preview Foto Open Trip" class="hidden h-full w-full rounded-xl object-cover">
                        </div>

                        <label
                            id="opentrip-photo-dropzone"
                            for="form-opentrip-photo"
                            class="flex flex-1 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/75 px-3 py-2.5 text-center transition hover:border-[#065f32] hover:bg-emerald-50/50 dark:border-emerald-700/60 dark:bg-[#052113] dark:hover:border-emerald-400"
                        >
                            <svg class="mb-1 h-4 w-4 text-[#065f32] dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="opentrip-photo-label" class="line-clamp-1 text-[11px] font-bold text-slate-700 dark:text-emerald-100">
                                Pilih atau seret gambar (maks. 5 MB)
                            </span>
                            <span class="mt-0.5 text-[10px] text-slate-500 dark:text-emerald-200/70">
                                Klik untuk upload • Format: JPG, JPEG, PNG
                            </span>
                            <input type="file" id="form-opentrip-photo" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Judul Open Trip --}}
                <div>
                    <label for="form-opentrip-title" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Judul Open Trip <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-opentrip-title"
                        value="Open Trip Rinjani"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Subjudul / Jalur / Mdpl & Gunung --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="form-opentrip-subtitle" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Subjudul / Jalur <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="form-opentrip-subtitle"
                            value="Summit 3.726 mdpl"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="form-opentrip-mountain" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Gunung <span class="text-rose-600">*</span>
                        </label>
                        <select
                            id="form-opentrip-mountain"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Rinjani" selected>Rinjani</option>
                            <option value="Semeru">Semeru</option>
                            <option value="Merbabu">Merbabu</option>
                            <option value="Gede Pangrango">Gede Pangrango</option>
                            <option value="Prau">Prau</option>
                        </select>
                    </div>
                </div>

                {{-- Pembuka Trip & Penanggung Jawab --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="form-opentrip-organizer" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Pembuka Trip <span class="text-rose-600">*</span>
                        </label>
                        <select
                            id="form-opentrip-organizer"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="HikeMate Store" selected>HikeMate Store</option>
                            <option value="Tim Jalur">Tim Jalur</option>
                            <option value="Rinjani Team">Rinjani Team</option>
                        </select>
                    </div>

                    <div>
                        <label for="form-opentrip-pic" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Penanggung Jawab <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="form-opentrip-pic"
                            value="Pa Wowo"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Kontak PJ & Durasi --}}
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="form-opentrip-pic-phone" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Kontak PJ (WhatsApp) <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <input
                                type="text"
                                id="form-opentrip-pic-phone"
                                value="0812-3456-7890"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-7 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="form-opentrip-duration" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Durasi Trip
                        </label>
                        <input
                            type="text"
                            id="form-opentrip-duration"
                            value="5 Hari 4 Malam"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Jadwal Keberangkatan --}}
                <div>
                    <div class="mb-1 font-bold text-slate-800 dark:text-white">
                        Jadwal Keberangkatan <span class="text-rose-600">*</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute top-1/2 left-2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <input
                                type="text"
                                id="form-opentrip-start-date"
                                value="10-12-2026"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2 pl-7 text-[11px] font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>

                        <span class="text-[11px] font-medium text-slate-500 dark:text-emerald-200/70">s/d</span>

                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute top-1/2 left-2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <input
                                type="text"
                                id="form-opentrip-end-date"
                                value="14-12-2026"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2 pl-7 text-[11px] font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>
                </div>

                {{-- Kuota, Peserta Terdaftar & Harga Paket --}}
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label for="form-opentrip-quota" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Kuota <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="number"
                            id="form-opentrip-quota"
                            min="1"
                            value="20"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="form-opentrip-registered" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Peserta
                        </label>
                        <input
                            type="number"
                            id="form-opentrip-registered"
                            min="0"
                            value="18"
                            class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="form-opentrip-price" class="mb-1 block font-bold text-slate-800 dark:text-white">
                            Harga / Org
                        </label>
                        <input
                            type="text"
                            id="form-opentrip-price"
                            value="2.850.000"
                            class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Status Trip Toggle --}}
                <div>
                    <div class="mb-1.5 font-bold text-slate-800 dark:text-white">
                        Status Trip <span class="text-rose-600">*</span>
                    </div>
                    <input type="hidden" id="form-opentrip-status" value="Berjalan">
                    <div class="grid grid-cols-2 gap-1.5">
                        <button
                            type="button"
                            data-opentrip-status="Berjalan"
                            class="opentrip-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-[#065f32] bg-emerald-50/80 px-2.5 py-1.5 text-[11px] font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300"
                        >
                            <span>▶</span>
                            <span>Berjalan</span>
                        </button>
                        <button
                            type="button"
                            data-opentrip-status="Dibuka"
                            class="opentrip-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>📅</span>
                            <span>Dibuka</span>
                        </button>
                        <button
                            type="button"
                            data-opentrip-status="Akan Berangkat"
                            class="opentrip-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>🕒</span>
                            <span>Akan Berangkat</span>
                        </button>
                        <button
                            type="button"
                            data-opentrip-status="Selesai"
                            class="opentrip-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80"
                        >
                            <span>✓</span>
                            <span>Selesai</span>
                        </button>
                    </div>
                </div>

                {{-- Deskripsi Trip --}}
                <div>
                    <label for="form-opentrip-description" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Deskripsi Trip
                    </label>
                    <textarea
                        id="form-opentrip-description"
                        rows="3"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Open trip pendakian Gunung Rinjani dengan estimasi waktu 5 hari 4 malam via Sembalun. Termasuk porter, tenda, konsumsi, dan perlengkapan grup selama pendakian.</textarea>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-opentrip-drawer-btn"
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
    const trips = @json($openTrips);
    const totalDisplay = 12;
    const perPage = 5;
    let currentPage = 1;
    let currentPhotoDataUrl = null;

    const searchInput = document.getElementById('opentrip-search-input');
    const organizerFilter = document.getElementById('opentrip-organizer-filter');
    const statusFilter = document.getElementById('opentrip-status-filter');
    const periodFilter = document.getElementById('opentrip-period-filter');
    const tbody = document.getElementById('opentrip-table-tbody');
    const paginationInfo = document.getElementById('opentrip-pagination-info');
    const drawer = document.getElementById('opentrip-form-drawer');
    const tableCard = document.getElementById('opentrip-table-card');
    const toastEl = document.getElementById('opentrip-toast');
    const toastMsg = document.getElementById('opentrip-toast-msg');

    const photoInput = document.getElementById('form-opentrip-photo');
    const photoDropzone = document.getElementById('opentrip-photo-dropzone');
    const photoImg = document.getElementById('opentrip-photo-img');
    const photoPlaceholder = document.getElementById('opentrip-photo-placeholder');
    const photoLabel = document.getElementById('opentrip-photo-label');
    const photoMeta = document.getElementById('opentrip-photo-meta');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('opentrip-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const applyPhotoPreview = (dataUrl, fileName = '', fileSizeBytes = 0) => {
        currentPhotoDataUrl = dataUrl || null;
        if (dataUrl && photoImg && photoPlaceholder) {
            photoImg.src = dataUrl;
            photoImg.classList.remove('hidden');
            photoPlaceholder.classList.add('hidden');
            if (photoLabel) photoLabel.textContent = fileName || 'Gambar terpilih';
            if (photoMeta && fileSizeBytes > 0) {
                const kb = (fileSizeBytes / 1024).toFixed(0);
                photoMeta.textContent = `${kb} KB • Siap disimpan`;
            }
        } else {
            if (photoImg) {
                photoImg.src = '';
                photoImg.classList.add('hidden');
            }
            photoPlaceholder?.classList.remove('hidden');
            if (photoInput) photoInput.value = '';
            if (photoLabel) photoLabel.textContent = 'Pilih atau seret gambar (maks. 5 MB)';
            if (photoMeta) photoMeta.textContent = 'JPG, JPEG, PNG • Maks. 5 MB';
        }
    };

    const handleUploadedFile = (file) => {
        if (!file) return;
        const allowedTypes = ['image/jpeg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            showToast('Format gambar harus JPG, JPEG, atau PNG.');
            if (photoInput) photoInput.value = '';
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            showToast('Ukuran gambar melebihi batas maksimal 5 MB.');
            if (photoInput) photoInput.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            applyPhotoPreview(String(reader.result), file.name, file.size);
            showToast(`Gambar "${file.name}" dimuat untuk preview.`);
        };
        reader.readAsDataURL(file);
    };

    photoInput?.addEventListener('change', (e) => {
        handleUploadedFile(e.target.files?.[0]);
    });

    ['dragenter', 'dragover'].forEach((evt) => {
        photoDropzone?.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            photoDropzone.classList.add('border-[#065f32]', 'bg-emerald-50/70');
        });
    });

    ['dragleave', 'drop'].forEach((evt) => {
        photoDropzone?.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            photoDropzone.classList.remove('border-[#065f32]', 'bg-emerald-50/70');
        });
    });

    photoDropzone?.addEventListener('drop', (e) => {
        const droppedFile = e.dataTransfer?.files?.[0];
        handleUploadedFile(droppedFile);
    });

    document.getElementById('remove-opentrip-photo-btn')?.addEventListener('click', () => {
        applyPhotoPreview(null);
    });

    const renderTripThumb = (trip) => {
        if (trip.photo) {
            return `<img src="${trip.photo}" alt="${trip.title}" class="h-10 w-14 shrink-0 rounded-lg border border-slate-200 object-cover dark:border-emerald-800/60">`;
        }
        const palettes = {
            rinjani: 'from-sky-300 via-teal-500 to-emerald-900',
            semeru: 'from-sky-200 via-indigo-400 to-slate-800',
            merbabu: 'from-amber-200 via-emerald-500 to-emerald-950',
            gede: 'from-emerald-200 via-teal-600 to-slate-900',
            prau: 'from-amber-200 via-orange-400 to-emerald-900',
        };
        const pal = palettes[trip.theme] || palettes.rinjani;
        return `<div class="h-10 w-14 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br ${pal} dark:border-emerald-800/60">
            <svg class="h-full w-full" viewBox="0 0 64 44" fill="none">
                <circle cx="46" cy="14" r="6" fill="#fef08a" opacity="0.8" />
                <path d="M0 32L18 16l13 10 14-12 19 18v12H0V32z" fill="#064e3b" />
                <path d="M22 44c8-6 22-8 42-4v4H22z" fill="#0f766e" />
            </svg>
        </div>`;
    };

    const renderTripStatusBadge = (status) => {
        if (status === 'Selesai') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-purple-50 px-2.5 py-0.5 text-[11px] font-bold text-purple-700 dark:bg-purple-950/70 dark:text-purple-300">
                <span>✓</span><span>Selesai</span>
            </span>`;
        }
        if (status === 'Akan Berangkat') {
            return `<span class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-bold leading-tight text-amber-700 dark:border-amber-800/60 dark:bg-amber-950/70 dark:text-amber-300">
                <span>📅</span><span>Akan<br>Berangkat</span>
            </span>`;
        }
        if (status === 'Dibuka') {
            return `<span class="inline-flex items-center gap-1 rounded-md border border-sky-200 bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-sky-700 dark:border-sky-800/60 dark:bg-sky-950/70 dark:text-sky-300">
                <span>📅</span><span>Dibuka</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
            <span>▶</span><span>Berjalan</span>
        </span>`;
    };

    const setOpenTripStatus = (status) => {
        document.getElementById('form-opentrip-status').value = status;
        document.querySelectorAll('.opentrip-status-btn').forEach((btn) => {
            const active = btn.dataset.opentripStatus === status;
            btn.className = active
                ? 'opentrip-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-[#065f32] bg-emerald-50/80 px-2.5 py-1.5 text-[11px] font-bold text-[#065f32] transition dark:border-emerald-400 dark:bg-emerald-950/70 dark:text-emerald-300'
                : 'opentrip-status-btn inline-flex cursor-pointer items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200/80';
        });
    };

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const org = organizerFilter?.value || '';
        const st = statusFilter?.value || '';
        const prd = periodFilter?.value || '';

        return trips.filter((t) => {
            const matchQ = !q
                || t.title.toLowerCase().includes(q)
                || t.subtitle.toLowerCase().includes(q)
                || t.mountain.toLowerCase().includes(q)
                || t.organizer.toLowerCase().includes(q)
                || t.pic.toLowerCase().includes(q);
            const matchOrg = !org || t.organizer === org;
            const matchSt = !st || t.status === st;
            const matchPrd = !prd || t.period === prd;
            return matchQ && matchOrg && matchSt && matchPrd;
        });
    };

    const renderTable = () => {
        const list = getFiltered();
        const isDefault = list.length === trips.length && trips.length === 5;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="11" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data open trip yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((t, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-2 py-3 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-1.5 py-3 text-center">${renderTripThumb(t)}</td>
                <td class="px-2.5 py-3">
                    <div class="font-extrabold text-slate-900 dark:text-white">${t.title}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500 dark:text-emerald-200/70">${t.subtitle}</div>
                </td>
                <td class="px-2 py-3">
                    <div class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span>${t.mountain}</span>
                    </div>
                </td>
                <td class="px-2 py-3">
                    <div class="flex items-start gap-1 text-[11px] font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                        </svg>
                        <span class="leading-tight">${t.organizer}</span>
                    </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                    <div class="flex items-start gap-1">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <div>
                            <div class="font-bold text-slate-800 dark:text-white">${t.pic}</div>
                            <div class="mt-0.5 inline-flex items-center gap-0.5 text-[10px] font-semibold text-emerald-700 dark:text-emerald-300">
                                <span>📞</span><span>${t.pic_phone}</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                    <div class="flex items-start gap-1">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <div>
                            <div class="font-bold text-slate-800 dark:text-white">${t.schedule_top}</div>
                            <div class="text-[11px] font-semibold text-slate-700 dark:text-emerald-200/80">${t.schedule_bottom}</div>
                        </div>
                    </div>
                </td>
                <td class="px-1.5 py-3 text-center whitespace-nowrap">
                    <div class="inline-flex items-center gap-0.5 font-bold text-slate-800 dark:text-white">
                        <span class="text-[11px] text-slate-500">👥</span>
                        <span>${t.quota}</span>
                    </div>
                </td>
                <td class="px-1.5 py-3 text-center whitespace-nowrap">
                    <div class="inline-flex items-center gap-0.5 font-extrabold text-slate-900 dark:text-white">
                        <span class="text-[11px] text-slate-500">👤</span>
                        <span>${t.registered}</span>
                    </div>
                </td>
                <td class="px-2 py-3 text-center whitespace-nowrap">${renderTripStatusBadge(t.status)}</td>
                <td class="px-2 py-3 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1">
                        <button type="button" data-action="view" data-id="${t.id}" title="Lihat / Edit trip" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${t.id}" title="Edit trip" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button type="button" data-action="delete" data-id="${t.id}" title="Hapus trip" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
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

    const openDrawer = (trip = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (trip) {
            document.getElementById('form-opentrip-id').value = String(trip.id);
            document.getElementById('form-opentrip-title').value = trip.title;
            document.getElementById('form-opentrip-subtitle').value = trip.subtitle;
            document.getElementById('form-opentrip-mountain').value = trip.mountain;
            document.getElementById('form-opentrip-organizer').value = trip.organizer;
            document.getElementById('form-opentrip-pic').value = trip.pic;
            document.getElementById('form-opentrip-pic-phone').value = trip.pic_phone;
            document.getElementById('form-opentrip-duration').value = trip.duration || '3 Hari 2 Malam';
            document.getElementById('form-opentrip-start-date').value = trip.start_date_form || '10-12-2026';
            document.getElementById('form-opentrip-end-date').value = trip.end_date_form || '14-12-2026';
            document.getElementById('form-opentrip-quota').value = String(trip.quota);
            document.getElementById('form-opentrip-registered').value = String(trip.registered);
            document.getElementById('form-opentrip-price').value = trip.price_label || '1.250.000';
            document.getElementById('form-opentrip-description').value = trip.description || '';
            setOpenTripStatus(trip.status);
            applyPhotoPreview(trip.photo || null, trip.photo ? 'Foto tersimpan' : '');
        } else {
            document.getElementById('form-opentrip-id').value = '';
            document.getElementById('form-opentrip-title').value = '';
            document.getElementById('form-opentrip-subtitle').value = '';
            document.getElementById('form-opentrip-mountain').value = 'Rinjani';
            document.getElementById('form-opentrip-organizer').value = 'HikeMate Store';
            document.getElementById('form-opentrip-pic').value = '';
            document.getElementById('form-opentrip-pic-phone').value = '';
            document.getElementById('form-opentrip-duration').value = '3 Hari 2 Malam';
            document.getElementById('form-opentrip-start-date').value = '20-01-2027';
            document.getElementById('form-opentrip-end-date').value = '22-01-2027';
            document.getElementById('form-opentrip-quota').value = '15';
            document.getElementById('form-opentrip-registered').value = '0';
            document.getElementById('form-opentrip-price').value = '1.250.000';
            document.getElementById('form-opentrip-description').value = '';
            setOpenTripStatus('Dibuka');
            applyPhotoPreview(null);
        }
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-opentrip-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-opentrip-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-opentrip-drawer-btn')?.addEventListener('click', closeDrawer);

    document.querySelectorAll('.opentrip-status-btn').forEach((btn) => {
        btn.addEventListener('click', () => setOpenTripStatus(btn.dataset.opentripStatus));
    });

    document.getElementById('opentrip-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-opentrip-id').value;
        const title = document.getElementById('form-opentrip-title').value.trim();
        const subtitle = document.getElementById('form-opentrip-subtitle').value.trim();
        const mountain = document.getElementById('form-opentrip-mountain').value;
        const organizer = document.getElementById('form-opentrip-organizer').value;
        const pic = document.getElementById('form-opentrip-pic').value.trim();
        const picPhone = document.getElementById('form-opentrip-pic-phone').value.trim();
        const duration = document.getElementById('form-opentrip-duration').value.trim();
        const startDate = document.getElementById('form-opentrip-start-date').value.trim();
        const endDate = document.getElementById('form-opentrip-end-date').value.trim();
        const quota = Number(document.getElementById('form-opentrip-quota').value) || 1;
        const registered = Number(document.getElementById('form-opentrip-registered').value) || 0;
        const priceLabel = document.getElementById('form-opentrip-price').value.trim();
        const description = document.getElementById('form-opentrip-description').value.trim();
        const status = document.getElementById('form-opentrip-status').value;

        if (idVal) {
            const target = trips.find((t) => t.id === Number(idVal));
            if (target) {
                target.title = title;
                target.subtitle = subtitle;
                target.mountain = mountain;
                target.organizer = organizer;
                target.pic = pic;
                target.pic_phone = picPhone;
                target.duration = duration;
                target.start_date_form = startDate;
                target.end_date_form = endDate;
                target.schedule_top = `${startDate.slice(0, 2)} – ${endDate.slice(0, 2)}`;
                target.schedule_bottom = 'Jan 2027';
                target.quota = quota;
                target.registered = registered;
                target.price_label = priceLabel;
                target.description = description;
                target.status = status;
                if (currentPhotoDataUrl) {
                    target.photo = currentPhotoDataUrl;
                }
                showToast(`Open Trip "${title}" berhasil diperbarui.`);
            }
        } else {
            trips.unshift({
                id: Date.now(),
                title,
                subtitle,
                mountain,
                organizer,
                pic,
                pic_phone: picPhone,
                schedule_top: `${startDate.slice(0, 2)} – ${endDate.slice(0, 2)}`,
                schedule_bottom: 'Jan 2027',
                start_date_form: startDate,
                end_date_form: endDate,
                period: '2027-01',
                quota,
                registered,
                status,
                duration,
                price_label: priceLabel,
                description,
                theme: 'rinjani',
                photo: currentPhotoDataUrl,
            });
            showToast(`Open Trip "${title}" berhasil ditambahkan.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const action = btn.dataset.action;
        const id = Number(btn.dataset.id);
        const trip = trips.find((t) => t.id === id);
        if (!trip) return;

        if (action === 'view' || action === 'edit') {
            openDrawer(trip);
        } else if (action === 'delete') {
            const idx = trips.findIndex((t) => t.id === id);
            if (idx !== -1) {
                trips.splice(idx, 1);
                renderTable();
                showToast(`Open Trip "${trip.title}" telah dihapus.`);
            }
        }
    });

    [searchInput, organizerFilter, statusFilter, periodFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#opentrip-pagination-controls .opentrip-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#opentrip-pagination-controls .opentrip-page-btn').forEach((b) => {
                b.className = 'opentrip-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'opentrip-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    setOpenTripStatus('Berjalan');
    renderTable();
})();
</script>
@endpush