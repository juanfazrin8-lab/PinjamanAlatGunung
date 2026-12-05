@extends('admin.layouts.app')

@section('title', 'Data Rombongan')
@section('subtitle', 'Kelola data rombongan pendaki dan kebutuhan logistik kelompok.')
@section('icon', 'mountain')

@section('header_title', 'Data Rombongan')
@section('header_subtitle', 'Kelola data rombongan pendaki dan kebutuhan logistik kelompok.')
@section('header_icon', 'mountain')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-groups',
            'label' => 'Total Rombongan',
            'value' => '18',
            'unit' => 'Rombongan',
            'icon' => 'group',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-active-groups',
            'label' => 'Rombongan Aktif',
            'value' => '6',
            'unit' => 'Sedang Berjalan',
            'icon' => 'calendar_check',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
        [
            'id' => 'stat-planned-groups',
            'label' => 'Rencana Pendakian',
            'value' => '8',
            'unit' => 'Mendatang',
            'icon' => 'clock_circle',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
        [
            'id' => 'stat-completed-groups',
            'label' => 'Selesai',
            'value' => '4',
            'unit' => 'Rombongan',
            'icon' => 'check_circle',
            'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
            'icon_bg' => 'bg-purple-100 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
        ],
    ];

    $groups = [
        [
            'id' => 1,
            'name' => 'Rombongan Garuda',
            'leader' => 'Ardi Pratama',
            'leader_phone' => '0812-3456-7890',
            'mountain' => 'Gunung Semeru',
            'date_range_label' => '10–13 Des 2026',
            'duration_days' => 4,
            'start_date_form' => '10-12-2026',
            'end_date_form' => '13-12-2026',
            'period_month' => '2026-12',
            'member_count' => 12,
            'status' => 'Berjalan',
            'notes' => 'Rombongan pendakian jalur Ranu Kumbolo.',
            'banner_theme' => 'sunset',
            'members' => [
                ['name' => 'Fajar Maulana', 'phone' => '0812-1111-2233'],
                ['name' => 'Siti Aisyah', 'phone' => '0813-2222-3344'],
                ['name' => 'Rafi Aditya', 'phone' => '0821-3333-4455'],
            ],
        ],
        [
            'id' => 2,
            'name' => 'Pendaki Santai',
            'leader' => 'Dewi Lestari',
            'leader_phone' => '0813-4455-6677',
            'mountain' => 'Gunung Rinjani',
            'date_range_label' => '20–24 Des 2026',
            'duration_days' => 5,
            'start_date_form' => '20-12-2026',
            'end_date_form' => '24-12-2026',
            'period_month' => '2026-12',
            'member_count' => 8,
            'status' => 'Terjadwal',
            'notes' => 'Pendakian via jalur Sembalun menuju Danau Segara Anak.',
            'banner_theme' => 'amber',
            'members' => [
                ['name' => 'Dimas Saputra', 'phone' => '0812-5566-7788'],
                ['name' => 'Nadia Putri', 'phone' => '0857-6677-8899'],
            ],
        ],
        [
            'id' => 3,
            'name' => 'Tim HikeMate',
            'leader' => 'Rizwan Hadi',
            'leader_phone' => '0821-8899-0011',
            'mountain' => 'Gunung Prau',
            'date_range_label' => '28–30 Nov 2026',
            'duration_days' => 3,
            'start_date_form' => '28-11-2026',
            'end_date_form' => '30-11-2026',
            'period_month' => '2026-11',
            'member_count' => 15,
            'status' => 'Selesai',
            'notes' => 'Trip sunrise Prau bersama komunitas kampus.',
            'banner_theme' => 'ridge',
            'members' => [
                ['name' => 'Kevin Pratama', 'phone' => '0819-2233-4455'],
                ['name' => 'Aulia Rahman', 'phone' => '0813-9900-1122'],
            ],
        ],
        [
            'id' => 4,
            'name' => 'Rombongan Semester 4',
            'leader' => 'Nabila Putri',
            'leader_phone' => '0856-1234-5678',
            'mountain' => 'Gunung Merbabu',
            'date_range_label' => '5–7 Des 2026',
            'duration_days' => 3,
            'start_date_form' => '05-12-2026',
            'end_date_form' => '07-12-2026',
            'period_month' => '2026-12',
            'member_count' => 10,
            'status' => 'Berjalan',
            'notes' => 'Jalur pendakian Selo dengan tenda kelompok.',
            'banner_theme' => 'sunset',
            'members' => [
                ['name' => 'Yoga Firmansyah', 'phone' => '0812-7788-3344'],
                ['name' => 'Tari Wulandari', 'phone' => '0822-4455-6677'],
            ],
        ],
        [
            'id' => 5,
            'name' => 'Keluarga Pendaki',
            'leader' => 'Budi Santoso',
            'leader_phone' => '0811-2233-4455',
            'mountain' => 'Gunung Gede Pangrango',
            'date_range_label' => '12–14 Jan 2027',
            'duration_days' => 3,
            'start_date_form' => '12-01-2027',
            'end_date_form' => '14-01-2027',
            'period_month' => '2027-01',
            'member_count' => 6,
            'status' => 'Pending',
            'notes' => 'Menunggu konfirmasi simaksi dan perlengkapan camping.',
            'banner_theme' => 'amber',
            'members' => [
                ['name' => 'Rina Santoso', 'phone' => '0813-5544-3322'],
                ['name' => 'Aldi Santoso', 'phone' => '0858-9988-7766'],
            ],
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Baris 4 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <div class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                    @if ($card['icon'] === 'group')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    @elseif ($card['icon'] === 'calendar_check')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18M9 15l2 2 4-4" />
                        </svg>
                    @elseif ($card['icon'] === 'clock_circle')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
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
    <div id="group-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="group-toast-msg"></span>
        <button type="button" id="group-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Rombongan) & Kanan (Panel Form Tambah / Edit Rombongan) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Rombongan --}}
        <div id="group-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter Gunung, Filter Status, Periode Pendakian & + Tambah Rombongan --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[165px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="group-search-input"
                        placeholder="Cari nama rombongan..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="group-mountain-filter"
                    aria-label="Filter gunung"
                    class="w-32 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Gunung</option>
                    <option value="Gunung Semeru">Gunung Semeru</option>
                    <option value="Gunung Rinjani">Gunung Rinjani</option>
                    <option value="Gunung Prau">Gunung Prau</option>
                    <option value="Gunung Merbabu">Gunung Merbabu</option>
                    <option value="Gunung Gede Pangrango">Gunung Gede Pangrango</option>
                </select>

                <select
                    id="group-status-filter"
                    aria-label="Filter status rombongan"
                    class="w-28 cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Status</option>
                    <option value="Berjalan">Berjalan</option>
                    <option value="Terjadwal">Terjadwal</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Pending">Pending</option>
                </select>

                <div class="relative">
                    <select
                        id="group-period-filter"
                        aria-label="Periode Pendakian"
                        class="w-36 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                    >
                        <option value="">Periode Pendakian</option>
                        <option value="2026-11">Nov 2026</option>
                        <option value="2026-12">Des 2026</option>
                        <option value="2027-01">Jan 2027</option>
                    </select>
                </div>

                <button
                    type="button"
                    id="open-add-group-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Rombongan</span>
                </button>
            </div>

            {{-- Tabel Data Rombongan --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-11 px-2.5 py-3 text-center">No.</th>
                            <th class="px-2.5 py-3">Nama Rombongan</th>
                            <th class="px-2.5 py-3">Gunung</th>
                            <th class="px-2.5 py-3">Jadwal Pendakian</th>
                            <th class="px-2.5 py-3 text-center">Jumlah</th>
                            <th class="px-2.5 py-3 text-center">Status</th>
                            <th class="px-2.5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="group-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="group-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 18 data
                </div>

                <div class="flex items-center gap-1" id="group-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="group-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="group-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="group-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-page="4" class="group-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">4</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Rombongan --}}
        <aside id="group-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="group-drawer-title" class="text-sm font-extrabold">Tambah / Edit Rombongan</h2>
                <button
                    type="button"
                    id="close-group-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="group-item-form" class="space-y-3 p-4 text-xs">
                <input type="hidden" id="form-group-id" value="">
                <input type="hidden" id="form-group-status" value="Berjalan">

                {{-- Nama Rombongan --}}
                <div>
                    <label for="form-group-name" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Nama Rombongan <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-group-name"
                        value="Rombongan Garuda"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- Gunung --}}
                <div>
                    <label for="form-group-mountain" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Gunung <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <select
                            id="form-group-mountain"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-8 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                            <option value="Gunung Semeru" selected>Gunung Semeru</option>
                            <option value="Gunung Rinjani">Gunung Rinjani</option>
                            <option value="Gunung Prau">Gunung Prau</option>
                            <option value="Gunung Merbabu">Gunung Merbabu</option>
                            <option value="Gunung Gede Pangrango">Gunung Gede Pangrango</option>
                        </select>
                    </div>
                </div>

                {{-- Jadwal Pendakian --}}
                <div>
                    <div class="mb-1 font-bold text-slate-800 dark:text-white">
                        Jadwal Pendakian <span class="text-rose-600">*</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute top-1/2 left-2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <input
                                type="text"
                                id="form-group-start-date"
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
                                id="form-group-end-date"
                                value="13-12-2026"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2 pl-7 text-[11px] font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                            >
                        </div>
                    </div>
                </div>

                {{-- Seksi Leader Rombongan --}}
                <div class="rounded-xl border border-emerald-200/70 bg-emerald-50/45 p-3 dark:border-emerald-800/60 dark:bg-[#052113]">
                    <div class="mb-2 text-xs font-extrabold text-slate-900 dark:text-white">Leader Rombongan</div>
                    <div class="flex items-start gap-2.5">
                        <div class="mt-4 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>

                        <div class="flex-1 space-y-2">
                            <div>
                                <label for="form-group-leader" class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-100">
                                    Nama Leader <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="form-group-leader"
                                    value="Ardi Pratama"
                                    required
                                    class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                >
                            </div>

                            <div>
                                <label for="form-group-leader-phone" class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-100">
                                    No. WhatsApp <span class="text-rose-600">*</span>
                                </label>
                                <div class="flex items-center gap-1.5">
                                    <div class="relative flex-1">
                                        <svg class="pointer-events-none absolute top-1/2 left-2 h-3.5 w-3.5 -translate-y-1/2 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <input
                                            type="text"
                                            id="form-group-leader-phone"
                                            value="0812-3456-7890"
                                            required
                                            class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-2 pl-7 text-[11px] font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                                        >
                                    </div>

                                    <button
                                        type="button"
                                        id="group-contact-leader-btn"
                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-lg border border-emerald-600/35 bg-white px-2.5 py-1.5 text-[11px] font-bold text-[#065f32] transition hover:bg-emerald-50 dark:border-emerald-600/40 dark:bg-[#041d11] dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        <span>Hubungi</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Seksi Data Anggota Rombongan --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-800 dark:text-white">Data Anggota Rombongan</span>
                        <span id="form-group-total-label" class="text-[11px] font-bold text-emerald-700 dark:text-emerald-300">Jumlah: 12 Orang</span>
                    </div>

                    <div class="overflow-hidden rounded-lg border border-slate-200/80 dark:border-emerald-800/60">
                        <table class="w-full border-collapse text-left text-[11px]">
                            <thead>
                                <tr class="border-b border-slate-200/70 bg-slate-50 font-bold text-slate-600 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/80">
                                    <th class="w-8 px-2 py-1.5 text-center">No.</th>
                                    <th class="px-2 py-1.5">Nama Anggota</th>
                                    <th class="px-2 py-1.5">No. WhatsApp</th>
                                    <th class="w-10 px-2 py-1.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="group-members-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                                {{-- Dirender oleh JavaScript --}}
                            </tbody>
                        </table>
                    </div>

                    {{-- Input Tambah Anggota Inline --}}
                    <div id="add-member-inline-row" class="hidden items-center gap-1.5 pt-1">
                        <input
                            type="text"
                            id="new-member-name"
                            placeholder="Nama anggota..."
                            class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-800 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                        <input
                            type="text"
                            id="new-member-phone"
                            placeholder="0812-..."
                            class="w-28 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-800 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                        <button
                            type="button"
                            id="confirm-add-member-btn"
                            class="cursor-pointer rounded-lg bg-[#065f32] px-2.5 py-1 text-[11px] font-bold text-white hover:bg-[#054c28]"
                        >
                            OK
                        </button>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-0.5">
                        <button
                            type="button"
                            id="toggle-add-member-btn"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-emerald-600/35 bg-emerald-50/70 px-2.5 py-1.5 text-[11px] font-bold text-[#065f32] transition hover:bg-emerald-100 dark:border-emerald-600/40 dark:bg-emerald-950/70 dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                        >
                            <span>+ Tambah Anggota</span>
                        </button>

                        <button
                            type="button"
                            id="export-members-excel-btn"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:hover:bg-emerald-950/60"
                        >
                            <svg class="h-3.5 w-3.5 text-emerald-700 dark:text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Export Excel</span>
                        </button>
                    </div>
                </div>

                {{-- Catatan --}}
                <div>
                    <label for="form-group-notes" class="mb-1 block font-bold text-slate-800 dark:text-white">
                        Catatan
                    </label>
                    <textarea
                        id="form-group-notes"
                        rows="2"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Rombongan pendakian jalur Ranu Kumbolo.</textarea>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-group-drawer-btn"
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
    const groups = @json($groups);
    const totalDisplay = 18;
    const perPage = 5;
    let currentPage = 1;
    let draftMembers = [...(groups[0]?.members || [])];
    let draftTotalOverride = groups[0]?.member_count ?? 12;

    const searchInput = document.getElementById('group-search-input');
    const mountainFilter = document.getElementById('group-mountain-filter');
    const statusFilter = document.getElementById('group-status-filter');
    const periodFilter = document.getElementById('group-period-filter');
    const tbody = document.getElementById('group-table-tbody');
    const membersTbody = document.getElementById('group-members-tbody');
    const totalLabel = document.getElementById('form-group-total-label');
    const paginationInfo = document.getElementById('group-pagination-info');
    const drawer = document.getElementById('group-form-drawer');
    const tableCard = document.getElementById('group-table-card');
    const toastEl = document.getElementById('group-toast');
    const toastMsg = document.getElementById('group-toast-msg');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('group-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const renderGroupThumb = (theme) => {
        const backgrounds = {
            sunset: 'from-amber-200 via-orange-300 to-amber-700',
            amber: 'from-yellow-100 via-amber-200 to-stone-700',
            ridge: 'from-sky-200 via-amber-100 to-emerald-800',
        };
        const bg = backgrounds[theme] || backgrounds.sunset;
        return `<div class="h-11 w-14 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-b ${bg} dark:border-emerald-800/60">
            <svg class="h-full w-full" viewBox="0 0 64 48" fill="none">
                <circle cx="32" cy="20" r="10" fill="#fef08a" opacity="0.85" />
                <path d="M0 36L20 22l14 9 12-7 18 12v12H0V36z" fill="#1e293b" />
                <circle cx="24" cy="31" r="2" fill="#0f172a" />
                <circle cx="30" cy="30" r="2" fill="#0f172a" />
                <circle cx="36" cy="31" r="2" fill="#0f172a" />
                <circle cx="42" cy="32" r="2" fill="#0f172a" />
            </svg>
        </div>`;
    };

    const renderGroupStatusBadge = (status) => {
        if (status === 'Terjadwal') {
            return `<span class="inline-flex items-center gap-1 rounded-md border border-sky-200 bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-sky-700 dark:border-sky-800/60 dark:bg-sky-950/70 dark:text-sky-300">
                <span>📅</span><span>Terjadwal</span>
            </span>`;
        }
        if (status === 'Selesai') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-purple-50 px-2.5 py-0.5 text-[11px] font-bold text-purple-700 dark:bg-purple-950/70 dark:text-purple-300">
                <span>✓</span><span>Selesai</span>
            </span>`;
        }
        if (status === 'Pending') {
            return `<span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                <span>🕒</span><span>Pending</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
            <span>✓</span><span>Berjalan</span>
        </span>`;
    };

    const renderMembersTable = () => {
        if (!membersTbody) return;
        const displayedTotal = draftTotalOverride ?? draftMembers.length;
        if (totalLabel) totalLabel.textContent = `Jumlah: ${displayedTotal} Orang`;

        if (!draftMembers.length) {
            membersTbody.innerHTML = `
                <tr>
                    <td colspan="4" class="px-2 py-3 text-center text-[11px] text-slate-400">Belum ada anggota terdaftar.</td>
                </tr>
            `;
            return;
        }

        membersTbody.innerHTML = draftMembers.map((m, idx) => `
            <tr class="text-slate-700 dark:text-emerald-100">
                <td class="px-2 py-1.5 text-center font-medium text-slate-500 dark:text-emerald-200/70">${idx + 1}</td>
                <td class="px-2 py-1.5 font-semibold">${m.name}</td>
                <td class="px-2 py-1.5 font-medium text-slate-600 dark:text-emerald-200/80">${m.phone}</td>
                <td class="px-2 py-1.5 text-center">
                    <button type="button" data-remove-member="${idx}" title="Hapus anggota" class="inline-flex h-5 w-5 cursor-pointer items-center justify-center rounded text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/60">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </td>
            </tr>
        `).join('');
    };

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const mnt = mountainFilter?.value || '';
        const st = statusFilter?.value || '';
        const prd = periodFilter?.value || '';

        return groups.filter((g) => {
            const matchQ = !q
                || g.name.toLowerCase().includes(q)
                || g.leader.toLowerCase().includes(q)
                || g.mountain.toLowerCase().includes(q);
            const matchMnt = !mnt || g.mountain === mnt;
            const matchSt = !st || g.status === st;
            const matchPrd = !prd || g.period_month === prd;
            return matchQ && matchMnt && matchSt && matchPrd;
        });
    };

    const renderTable = () => {
        const list = getFiltered();
        const isDefault = list.length === groups.length && groups.length === 5;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data rombongan yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((g, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-2.5 py-3.5 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-2.5 py-3.5">
                    <div class="flex items-center gap-2.5">
                        ${renderGroupThumb(g.banner_theme)}
                        <div>
                            <div class="font-extrabold text-slate-900 dark:text-white">${g.name}</div>
                            <div class="mt-0.5 text-[11px] text-slate-500 dark:text-emerald-200/70">Leader: ${g.leader}</div>
                        </div>
                    </div>
                </td>
                <td class="px-2.5 py-3.5">
                    <div class="inline-flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span>${g.mountain}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="flex items-start gap-1.5">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <div>
                            <div class="font-bold text-slate-800 dark:text-white">${g.date_range_label}</div>
                            <div class="text-[11px] text-slate-500 dark:text-emerald-200/75">(${g.duration_days} Hari)</div>
                        </div>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 text-center whitespace-nowrap">
                    <div class="inline-flex items-center gap-1 font-bold text-slate-800 dark:text-white">
                        <svg class="h-3.5 w-3.5 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>${g.member_count} Orang</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 text-center whitespace-nowrap">${renderGroupStatusBadge(g.status)}</td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1">
                        <button type="button" data-action="view" data-id="${g.id}" title="Lihat detail" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${g.id}" title="Edit rombongan" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                        <button type="button" data-action="delete" data-id="${g.id}" title="Hapus rombongan" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/60">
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

    const openDrawer = (group = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (group) {
            document.getElementById('form-group-id').value = String(group.id);
            document.getElementById('form-group-name').value = group.name;
            document.getElementById('form-group-mountain').value = group.mountain;
            document.getElementById('form-group-start-date').value = group.start_date_form || '10-12-2026';
            document.getElementById('form-group-end-date').value = group.end_date_form || '13-12-2026';
            document.getElementById('form-group-leader').value = group.leader;
            document.getElementById('form-group-leader-phone').value = group.leader_phone || '0812-3456-7890';
            document.getElementById('form-group-notes').value = group.notes || '';
            document.getElementById('form-group-status').value = group.status || 'Berjalan';
            draftMembers = [...(group.members || [])];
            draftTotalOverride = group.member_count ?? draftMembers.length;
        } else {
            document.getElementById('form-group-id').value = '';
            document.getElementById('form-group-name').value = '';
            document.getElementById('form-group-mountain').value = 'Gunung Semeru';
            document.getElementById('form-group-start-date').value = '15-12-2026';
            document.getElementById('form-group-end-date').value = '17-12-2026';
            document.getElementById('form-group-leader').value = '';
            document.getElementById('form-group-leader-phone').value = '';
            document.getElementById('form-group-notes').value = '';
            document.getElementById('form-group-status').value = 'Terjadwal';
            draftMembers = [];
            draftTotalOverride = 0;
        }
        renderMembersTable();
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-group-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-group-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-group-drawer-btn')?.addEventListener('click', closeDrawer);

    document.getElementById('group-contact-leader-btn')?.addEventListener('click', () => {
        const leader = document.getElementById('form-group-leader')?.value.trim() || 'Leader';
        const phone = document.getElementById('form-group-leader-phone')?.value.trim() || '-';
        showToast(`Menghubungi Leader ${leader} (${phone}) via WhatsApp...`);
    });

    document.getElementById('toggle-add-member-btn')?.addEventListener('click', () => {
        const row = document.getElementById('add-member-inline-row');
        row?.classList.toggle('hidden');
        row?.classList.toggle('flex');
        document.getElementById('new-member-name')?.focus();
    });

    document.getElementById('confirm-add-member-btn')?.addEventListener('click', () => {
        const nameInput = document.getElementById('new-member-name');
        const phoneInput = document.getElementById('new-member-phone');
        const name = nameInput?.value.trim() || '';
        const phone = phoneInput?.value.trim() || '';
        if (!name) return;

        draftMembers.push({ name, phone: phone || '-' });
        draftTotalOverride = Math.max(draftTotalOverride || 0, draftMembers.length);
        if (nameInput) nameInput.value = '';
        if (phoneInput) phoneInput.value = '';
        renderMembersTable();
    });

    membersTbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-remove-member]');
        if (!btn) return;
        const idx = Number(btn.dataset.removeMember);
        draftMembers.splice(idx, 1);
        draftTotalOverride = Math.max(0, (draftTotalOverride ?? draftMembers.length) - 1);
        renderMembersTable();
    });

    document.getElementById('export-members-excel-btn')?.addEventListener('click', () => {
        const groupName = document.getElementById('form-group-name')?.value.trim() || 'Rombongan';
        const rows = [['No', 'Nama Anggota', 'No. WhatsApp'], ...draftMembers.map((m, i) => [i + 1, m.name, m.phone])];
        const csvContent = rows.map((r) => r.map((cell) => `"${String(cell).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `${groupName.toLowerCase().replace(/\s+/g, '-')}-anggota.csv`;
        link.click();
        URL.revokeObjectURL(url);
        showToast(`Daftar anggota "${groupName}" berhasil diunduh.`);
    });

    document.getElementById('group-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-group-id').value;
        const name = document.getElementById('form-group-name').value.trim();
        const mountain = document.getElementById('form-group-mountain').value;
        const startDate = document.getElementById('form-group-start-date').value.trim();
        const endDate = document.getElementById('form-group-end-date').value.trim();
        const leader = document.getElementById('form-group-leader').value.trim();
        const leaderPhone = document.getElementById('form-group-leader-phone').value.trim();
        const notes = document.getElementById('form-group-notes').value.trim();
        const status = document.getElementById('form-group-status').value || 'Berjalan';
        const finalCount = draftTotalOverride || draftMembers.length || 1;

        if (idVal) {
            const target = groups.find((g) => g.id === Number(idVal));
            if (target) {
                target.name = name;
                target.mountain = mountain;
                target.start_date_form = startDate;
                target.end_date_form = endDate;
                target.date_range_label = `${startDate} – ${endDate}`;
                target.leader = leader;
                target.leader_phone = leaderPhone;
                target.member_count = finalCount;
                target.notes = notes;
                target.status = status;
                target.members = [...draftMembers];
                showToast(`Data rombongan "${name}" berhasil diperbarui.`);
            }
        } else {
            groups.unshift({
                id: Date.now(),
                name,
                leader,
                leader_phone: leaderPhone,
                mountain,
                date_range_label: `${startDate} – ${endDate}`,
                duration_days: 3,
                start_date_form: startDate,
                end_date_form: endDate,
                period_month: '2026-12',
                member_count: finalCount,
                status,
                notes,
                banner_theme: 'sunset',
                members: [...draftMembers],
            });
            showToast(`Rombongan "${name}" berhasil ditambahkan.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const action = btn.dataset.action;
        const id = Number(btn.dataset.id);
        const item = groups.find((g) => g.id === id);
        if (!item) return;

        if (action === 'view' || action === 'edit') {
            openDrawer(item);
        } else if (action === 'delete') {
            const idx = groups.findIndex((g) => g.id === id);
            if (idx !== -1) {
                groups.splice(idx, 1);
                renderTable();
                showToast(`Rombongan "${item.name}" telah dihapus.`);
            }
        }
    });

    [searchInput, mountainFilter, statusFilter, periodFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#group-pagination-controls .group-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#group-pagination-controls .group-page-btn').forEach((b) => {
                b.className = 'group-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'group-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    renderMembersTable();
    renderTable();
})();
</script>
@endpush