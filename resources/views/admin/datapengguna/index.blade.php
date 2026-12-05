@extends('admin.layouts.app')

@section('title', 'Data Pengguna')
@section('subtitle', 'Kelola data pelanggan yang melakukan penyewaan alat, jasa porter, atau open trip.')
@section('icon', 'users')

@section('header_title', 'Data Pengguna')
@section('header_subtitle', 'Kelola data pelanggan yang melakukan penyewaan alat, jasa porter, atau open trip.')
@section('header_icon', 'users')

@section('content')
@php
    $summaryCards = [
        [
            'id' => 'stat-total-users',
            'label' => 'Total Pengguna',
            'value' => '235',
            'unit' => 'Pelanggan',
            'icon' => 'group',
            'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
            'icon_bg' => 'bg-purple-100/90 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
        ],
        [
            'id' => 'stat-total-orders',
            'label' => 'Total Pesanan',
            'value' => '412',
            'unit' => 'Transaksi',
            'icon' => 'calendar_check',
            'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
        ],
        [
            'id' => 'stat-rent-users',
            'label' => 'Pernah Sewa Alat',
            'value' => '186',
            'unit' => 'Pelanggan',
            'icon' => 'trek',
            'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
        ],
        [
            'id' => 'stat-opentrip-users',
            'label' => 'Pernah Ikut Open Trip',
            'value' => '49',
            'unit' => 'Pelanggan',
            'icon' => 'mountain_trek',
            'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
        ],
    ];

    $users = [
        [
            'id' => 1,
            'name' => 'Andi Pratama',
            'phone' => '0812-3456-7890',
            'email' => 'andi.pratama@email.com',
            'address' => 'Jakarta Selatan',
            'full_address' => 'Jl. Kemang Raya No. 24, Jakarta Selatan',
            'transactions' => 6,
            'last_transaction' => '30 Nov 2026',
            'history_type' => 'sewa_alat',
            'notes' => 'Sering menyewa tenda dome dan carrier.',
        ],
        [
            'id' => 2,
            'name' => 'Dewi Lestari',
            'phone' => '0813-9876-5432',
            'email' => 'dewi.lestari@email.com',
            'address' => 'Bekasi',
            'full_address' => 'Jl. Melati No. 12, Bekasi',
            'transactions' => 4,
            'last_transaction' => '25 Nov 2026',
            'history_type' => 'open_trip',
            'notes' => '',
        ],
        [
            'id' => 3,
            'name' => 'Budi Santoso',
            'phone' => '0857-1122-3344',
            'email' => 'budi.santoso@email.com',
            'address' => 'Depok',
            'full_address' => 'Jl. Margonda Raya No. 88, Depok',
            'transactions' => 8,
            'last_transaction' => '20 Nov 2026',
            'history_type' => 'sewa_alat',
            'notes' => 'Pelanggan tetap pendakian akhir pekan.',
        ],
        [
            'id' => 4,
            'name' => 'Rizki Irawan',
            'phone' => '0812-7788-9900',
            'email' => 'rizki.irawan@email.com',
            'address' => 'Tangerang',
            'full_address' => 'Jl. BSD Boulevard No. 15, Tangerang',
            'transactions' => 2,
            'last_transaction' => '18 Nov 2026',
            'history_type' => 'porter',
            'notes' => '',
        ],
        [
            'id' => 5,
            'name' => 'Nabila Sari',
            'phone' => '0858-6677-2211',
            'email' => 'nabila.sari@email.com',
            'address' => 'Jakarta Timur',
            'full_address' => 'Jl. Raya Bogor KM 20, Jakarta Timur',
            'transactions' => 5,
            'last_transaction' => '15 Nov 2026',
            'history_type' => 'open_trip',
            'notes' => 'Bergabung dalam rombongan open trip.',
        ],
        [
            'id' => 6,
            'name' => 'Marvin Gunawan',
            'phone' => '0813-4455-6677',
            'email' => 'marvin.g@email.com',
            'address' => 'Bogor',
            'full_address' => 'Jl. Pajajaran No. 41, Bogor',
            'transactions' => 3,
            'last_transaction' => '12 Nov 2026',
            'history_type' => 'sewa_alat',
            'notes' => '',
        ],
        [
            'id' => 7,
            'name' => 'Rani Tania',
            'phone' => '0821-3344-5566',
            'email' => 'rani.tania@email.com',
            'address' => 'Tangerang',
            'full_address' => 'Jl. Kelapa Dua No. 9, Tangerang',
            'transactions' => 1,
            'last_transaction' => '10 Nov 2026',
            'history_type' => 'open_trip',
            'notes' => '',
        ],
        [
            'id' => 8,
            'name' => 'Wahyu Kurnia',
            'phone' => '0819-2233-4455',
            'email' => 'wahyu.k@email.com',
            'address' => 'Bekasi',
            'full_address' => 'Jl. Ahmad Yani No. 50, Bekasi',
            'transactions' => 7,
            'last_transaction' => '08 Nov 2026',
            'history_type' => 'porter',
            'notes' => 'Sering menggunakan jasa porter dan sewa alat.',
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
                    @elseif ($card['icon'] === 'trek')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="14" cy="5" r="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21l3-7 3 2 2-6 3 2M5 17h4" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                            <circle cx="17.5" cy="6.5" r="2" />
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
    <div id="user-toast" class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
        <span id="user-toast-msg"></span>
        <button type="button" id="user-toast-close" class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
    </div>

    {{-- 2. Grid Utama: Kiri (Tabel Pengguna) & Kanan (Panel Form Tambah / Edit Data Pengguna) --}}
    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
        {{-- Kolom Kiri: Daftar Pengguna --}}
        <div id="user-table-card" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs xl:col-span-8 dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian, Filter Riwayat & + Tambah Pengguna --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[200px] flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="user-search-input"
                        placeholder="Cari nama, nomor WhatsApp, atau email..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="user-history-filter"
                    aria-label="Filter riwayat transaksi"
                    class="w-40 cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Riwayat</option>
                    <option value="sewa_alat">Pernah Sewa Alat</option>
                    <option value="open_trip">Pernah Ikut Open Trip</option>
                    <option value="porter">Jasa Porter</option>
                </select>

                <button
                    type="button"
                    id="open-add-user-btn"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
                >
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah Pengguna</span>
                </button>
            </div>

            {{-- Tabel Data Pengguna --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                            <th class="w-11 px-2.5 py-3 text-center">No.</th>
                            <th class="px-2.5 py-3">Nama Lengkap</th>
                            <th class="px-2.5 py-3">No. WhatsApp</th>
                            <th class="px-2.5 py-3">Email</th>
                            <th class="px-2.5 py-3">Alamat</th>
                            <th class="px-2.5 py-3 text-center">Riwayat Transaksi</th>
                            <th class="px-2.5 py-3">Terakhir Transaksi</th>
                            <th class="px-2.5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="user-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="user-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 8 dari 235 data
                </div>

                <div class="flex items-center gap-1" id="user-pagination-controls">
                    <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1" class="user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2" class="user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3" class="user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-page="4" class="user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">4</button>
                    <button type="button" data-page="5" class="user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">5</button>
                    <span class="px-1.5 text-xs font-semibold text-slate-400 dark:text-emerald-200/60">...</span>
                    <button type="button" data-page="30" class="user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">30</button>
                    <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Form Tambah / Edit Data Pengguna --}}
        <aside id="user-form-drawer" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-sm xl:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
            <div class="flex items-center justify-between bg-[#065f32] px-4 py-3 text-white">
                <h2 id="user-drawer-title" class="text-sm font-extrabold">Tambah / Edit Data Pengguna</h2>
                <button
                    type="button"
                    id="close-user-drawer-btn"
                    aria-label="Tutup panel form"
                    class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="user-item-form" class="space-y-3.5 p-4 text-xs">
                <input type="hidden" id="form-user-id" value="">

                {{-- Nama Lengkap --}}
                <div>
                    <label for="form-user-name" class="mb-1.5 block font-bold text-slate-800 dark:text-white">
                        Nama Lengkap <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="form-user-name"
                        value="Dewi Lestari"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >
                </div>

                {{-- No. WhatsApp --}}
                <div>
                    <label for="form-user-phone" class="mb-1.5 block font-bold text-slate-800 dark:text-white">
                        No. WhatsApp <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <input
                            type="text"
                            id="form-user-phone"
                            value="0813-9876-5432"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label for="form-user-email" class="mb-1.5 block font-bold text-slate-800 dark:text-white">
                        Email
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input
                            type="email"
                            id="form-user-email"
                            value="dewi.lestari@email.com"
                            class="w-full rounded-lg border border-slate-200 bg-white py-2 pr-3 pl-8 text-xs font-medium text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                        >
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="form-user-address" class="mb-1.5 block font-bold text-slate-800 dark:text-white">
                        Alamat
                    </label>
                    <textarea
                        id="form-user-address"
                        rows="3"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white"
                    >Jl. Melati No. 12, Bekasi</textarea>
                </div>

                {{-- Catatan (Opsional) --}}
                <div>
                    <label for="form-user-notes" class="mb-1.5 block font-bold text-slate-800 dark:text-white">
                        Catatan (Opsional)
                    </label>
                    <textarea
                        id="form-user-notes"
                        rows="3"
                        placeholder="Contoh: pelanggan tetap, komunitas, dsb."
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium leading-relaxed text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    ></textarea>
                </div>

                {{-- Footer Batal & Simpan --}}
                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-emerald-800/60">
                    <button
                        type="button"
                        id="cancel-user-drawer-btn"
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
    const users = @json($users);
    const totalDisplay = 235;
    const perPage = 8;
    let currentPage = 1;

    const searchInput = document.getElementById('user-search-input');
    const historyFilter = document.getElementById('user-history-filter');
    const tbody = document.getElementById('user-table-tbody');
    const paginationInfo = document.getElementById('user-pagination-info');
    const drawer = document.getElementById('user-form-drawer');
    const tableCard = document.getElementById('user-table-card');
    const toastEl = document.getElementById('user-toast');
    const toastMsg = document.getElementById('user-toast-msg');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('user-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const hist = historyFilter?.value || '';

        return users.filter((u) => {
            const matchQ = !q
                || u.name.toLowerCase().includes(q)
                || u.phone.toLowerCase().includes(q)
                || (u.email || '').toLowerCase().includes(q)
                || (u.address || '').toLowerCase().includes(q);
            const matchHist = !hist || u.history_type === hist;
            return matchQ && matchHist;
        });
    };

    const renderTable = () => {
        const list = getFiltered();
        const isDefault = list.length === users.length && users.length === 8;
        const totalCount = isDefault ? totalDisplay : list.length;

        const start = (currentPage - 1) * perPage;
        const slice = list.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data pengguna yang sesuai dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 data';
            return;
        }

        tbody.innerHTML = slice.map((u, idx) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-2.5 py-3.5 text-center font-medium text-slate-600 dark:text-emerald-200/75">${start + idx + 1}</td>
                <td class="px-2.5 py-3.5 font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${u.name}</td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>${u.phone}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 font-medium whitespace-nowrap text-slate-600 dark:text-emerald-200/80">${u.email}</td>
                <td class="px-2.5 py-3.5 font-medium whitespace-nowrap text-slate-700 dark:text-emerald-100">${u.address}</td>
                <td class="px-2.5 py-3.5 text-center whitespace-nowrap">
                    <span class="inline-flex items-center rounded-md border border-purple-200/80 bg-purple-50 px-2.5 py-0.5 text-[11px] font-bold text-purple-700 dark:border-purple-800/60 dark:bg-purple-950/60 dark:text-purple-300">
                        ${u.transactions} Transaksi
                    </span>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>${u.last_transaction}</span>
                    </div>
                </td>
                <td class="px-2.5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-1.5">
                        <button type="button" data-action="view" data-id="${u.id}" title="Lihat detail" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <button type="button" data-action="edit" data-id="${u.id}" title="Edit pengguna" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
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

    const openDrawer = (user = null) => {
        drawer?.classList.remove('hidden');
        tableCard?.classList.remove('xl:col-span-12');
        tableCard?.classList.add('xl:col-span-8');

        if (user) {
            document.getElementById('form-user-id').value = String(user.id);
            document.getElementById('form-user-name').value = user.name;
            document.getElementById('form-user-phone').value = user.phone;
            document.getElementById('form-user-email').value = user.email || '';
            document.getElementById('form-user-address').value = user.full_address || user.address || '';
            document.getElementById('form-user-notes').value = user.notes || '';
        } else {
            document.getElementById('form-user-id').value = '';
            document.getElementById('form-user-name').value = '';
            document.getElementById('form-user-phone').value = '';
            document.getElementById('form-user-email').value = '';
            document.getElementById('form-user-address').value = '';
            document.getElementById('form-user-notes').value = '';
        }
    };

    const closeDrawer = () => {
        drawer?.classList.add('hidden');
        tableCard?.classList.remove('xl:col-span-8');
        tableCard?.classList.add('xl:col-span-12');
    };

    document.getElementById('open-add-user-btn')?.addEventListener('click', () => openDrawer(null));
    document.getElementById('close-user-drawer-btn')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-user-drawer-btn')?.addEventListener('click', closeDrawer);

    document.getElementById('user-item-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const idVal = document.getElementById('form-user-id').value;
        const name = document.getElementById('form-user-name').value.trim();
        const phone = document.getElementById('form-user-phone').value.trim();
        const email = document.getElementById('form-user-email').value.trim();
        const fullAddress = document.getElementById('form-user-address').value.trim();
        const notes = document.getElementById('form-user-notes').value.trim();
        const shortCity = fullAddress.includes(',') ? fullAddress.split(',').pop().trim() : (fullAddress || '-');

        if (idVal) {
            const target = users.find((u) => u.id === Number(idVal));
            if (target) {
                target.name = name;
                target.phone = phone;
                target.email = email;
                target.full_address = fullAddress;
                target.address = shortCity;
                target.notes = notes;
                showToast(`Data pengguna "${name}" berhasil diperbarui.`);
            }
        } else {
            users.unshift({
                id: Date.now(),
                name,
                phone,
                email: email || '-',
                address: shortCity,
                full_address: fullAddress,
                transactions: 0,
                last_transaction: '05 Des 2026',
                history_type: 'sewa_alat',
                notes,
            });
            showToast(`Pengguna "${name}" berhasil ditambahkan.`);
        }

        currentPage = 1;
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const user = users.find((u) => u.id === id);
        if (!user) return;

        openDrawer(user);
    });

    [searchInput, historyFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    document.querySelectorAll('#user-pagination-controls .user-page-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            document.querySelectorAll('#user-pagination-controls .user-page-btn').forEach((b) => {
                b.className = 'user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
            });
            btn.className = 'user-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white';
            renderTable();
        });
    });

    renderTable();
})();
</script>
@endpush