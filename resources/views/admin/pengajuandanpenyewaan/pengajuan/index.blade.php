@extends('admin.layouts.app')

@section('header_title', 'Pengajuan Pesanan')
@section('header_subtitle', 'Verifikasi dan kelola pengajuan penyewaan alat pendakian baru.')
@section('header_icon', 'rental')

@section('content')


    @php
        $summaryCards = [
            [
                'label' => 'Total Pengajuan',
                'value' => 56,
                'icon' => 'clipboard',
                'icon_class' => 'text-[#0b8f3c] dark:text-emerald-300',
                'border_class' => 'border-slate-200/80 dark:border-emerald-700/40',
            ],
            [
                'label' => 'Pesanan Online',
                'value' => 42,
                'icon' => 'desktop',
                'icon_class' => 'text-[#0b8f3c] dark:text-emerald-300',
                'border_class' => 'border-slate-200/80 dark:border-emerald-700/40',
            ],
            [
                'label' => 'Pesanan Offline',
                'value' => 14,
                'icon' => 'store',
                'icon_class' => 'text-amber-500 dark:text-amber-300',
                'border_class' => 'border-slate-200/80 dark:border-emerald-700/40',
            ],
            [
                'label' => 'Menunggu Konfirmasi',
                'value' => 8,
                'icon' => 'hourglass',
                'icon_class' => 'text-amber-500 dark:text-amber-300',
                'border_class' => 'border-slate-200/80 dark:border-emerald-700/40',
            ],
            [
                'label' => 'Diproses',
                'value' => 12,
                'icon' => 'box',
                'icon_class' => 'text-sky-600 dark:text-sky-300',
                'border_class' => 'border-slate-200/80 dark:border-emerald-700/40',
            ],
            [
                'label' => 'Selesai',
                'value' => 32,
                'icon' => 'check_circle',
                'icon_class' => 'text-[#0b8f3c] dark:text-emerald-300',
                'border_class' => 'border-slate-200/80 dark:border-emerald-700/40',
            ],
        ];

        $ordersData = [
            'online' => [
                [
                    'id' => 1,
                    'code' => 'HM-20261130-001',
                    'submitted_at' => '30 Nov 2026, 10:24 WIB',
                    'channel' => 'Pesanan Online',
                    'customer' => 'Andi Pratama',
                    'phone' => '0812 3456 7890',
                    'email' => 'andi.pratama@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Andi Pratama',
                    'service' => 'Penyewaan Alat',
                    'date' => '10 – 12 Des 2026',
                    'total' => 'Rp 450.000',
                    'status' => 'Menunggu Konfirmasi',
                    'status_key' => 'pending',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Tenda Dome 4P',
                            'source' => 'Vendor',
                            'source_type' => 'vendor',
                            'qty' => '1 Unit',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 150.000',
                        ],
                        [
                            'no' => 2,
                            'name' => 'Carrier 60L',
                            'source' => 'Vendor',
                            'source_type' => 'vendor',
                            'qty' => '1 Unit',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 100.000',
                        ],
                        [
                            'no' => 3,
                            'name' => 'Jasa Porter',
                            'source' => 'HikeMate',
                            'source_type' => 'hikemate',
                            'qty' => '1 Porter',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 200.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Basecamp Rinjani Store',
                        'location' => 'Gunung Rinjani',
                        'phone' => '0812-3456-7890',
                        'badge_text' => 'BASECAMP RINJANI STORE',
                    ],
                ],
                [
                    'id' => 2,
                    'code' => 'HM-20261130-002',
                    'submitted_at' => '30 Nov 2026, 11:05 WIB',
                    'channel' => 'Pesanan Online',
                    'customer' => 'Siti Rahma',
                    'phone' => '0813 8890 2211',
                    'email' => 'siti.rahma@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Siti Rahma',
                    'service' => 'Jasa Porter',
                    'date' => '25 Des 2026',
                    'total' => 'Rp 350.000',
                    'status' => 'Diproses',
                    'status_key' => 'processing',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Jasa Porter Jalur Sembalun',
                            'source' => 'HikeMate',
                            'source_type' => 'hikemate',
                            'qty' => '1 Porter',
                            'duration' => '1 Hari',
                            'subtotal' => 'Rp 350.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Sembalun Trekker Hub',
                        'location' => 'Gunung Rinjani',
                        'phone' => '0813-8890-2211',
                        'badge_text' => 'SEMBALUN TREKKER HUB',
                    ],
                ],
                [
                    'id' => 3,
                    'code' => 'HM-20261129-015',
                    'submitted_at' => '29 Nov 2026, 16:40 WIB',
                    'channel' => 'Pesanan Online',
                    'customer' => 'Budi Santoso',
                    'phone' => '0856 7741 9082',
                    'email' => 'budi.santoso@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Budi Santoso',
                    'service' => 'Open Trip',
                    'date' => '25 – 28 Des 2026',
                    'total' => 'Rp 1.500.000',
                    'status' => 'Menunggu Konfirmasi',
                    'status_key' => 'pending',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Paket Open Trip Prau & Sindoro',
                            'source' => 'Vendor',
                            'source_type' => 'vendor',
                            'qty' => '1 Pax',
                            'duration' => '4 Hari',
                            'subtotal' => 'Rp 1.250.000',
                        ],
                        [
                            'no' => 2,
                            'name' => 'Sleeping Bag Polar',
                            'source' => 'HikeMate',
                            'source_type' => 'hikemate',
                            'qty' => '1 Unit',
                            'duration' => '4 Hari',
                            'subtotal' => 'Rp 250.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Puncak Nusantara Adventure',
                        'location' => 'Gunung Prau',
                        'phone' => '0856-7741-9082',
                        'badge_text' => 'PUNCAK NUSANTARA',
                    ],
                ],
                [
                    'id' => 4,
                    'code' => 'HM-20261129-014',
                    'submitted_at' => '29 Nov 2026, 09:15 WIB',
                    'channel' => 'Pesanan Online',
                    'customer' => 'Deni Irawan',
                    'phone' => '0821 4455 6677',
                    'email' => 'deni.irawan@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Deni Irawan',
                    'service' => 'Penyewaan Alat',
                    'date' => '20 – 22 Des 2026',
                    'total' => 'Rp 2.800.000',
                    'status' => 'Selesai',
                    'status_key' => 'completed',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Set Tenda & Logistik Basecamp',
                            'source' => 'Vendor',
                            'source_type' => 'vendor',
                            'qty' => '4 Set',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 2.200.000',
                        ],
                        [
                            'no' => 2,
                            'name' => 'Headlamp & Cooking Set',
                            'source' => 'HikeMate',
                            'source_type' => 'hikemate',
                            'qty' => '4 Set',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 600.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Merbabu Gear & Camp',
                        'location' => 'Gunung Merbabu',
                        'phone' => '0821-4455-6677',
                        'badge_text' => 'MERBABU GEAR & CAMP',
                    ],
                ],
                [
                    'id' => 5,
                    'code' => 'HM-20261129-013',
                    'submitted_at' => '29 Nov 2026, 08:02 WIB',
                    'channel' => 'Pesanan Online',
                    'customer' => 'Putri Lestari',
                    'phone' => '0878 9012 3456',
                    'email' => 'putri.lestari@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Putri Lestari',
                    'service' => 'Rombongan',
                    'date' => '11 – 13 Des 2026',
                    'total' => 'Rp 300.000',
                    'status' => 'Selesai',
                    'status_key' => 'completed',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Registrasi Rombongan & Matras',
                            'source' => 'HikeMate',
                            'source_type' => 'hikemate',
                            'qty' => '2 Unit',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 300.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Gede Pangrango Outbound',
                        'location' => 'Gunung Gede',
                        'phone' => '0878-9012-3456',
                        'badge_text' => 'GEDEPANGRANGO OUTBOUND',
                    ],
                ],
            ],
            'offline' => [
                [
                    'id' => 101,
                    'code' => 'HM-20261130-003',
                    'submitted_at' => '30 Nov 2026, 13:45 WIB',
                    'channel' => 'Pesanan Offline',
                    'customer' => 'Rizky Hidayat',
                    'phone' => '0819 2233 4455',
                    'email' => 'rizky.hidayat@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Rizky Hidayat',
                    'service' => 'Penyewaan Alat',
                    'date' => '12 – 14 Des 2026',
                    'total' => 'Rp 520.000',
                    'status' => 'Menunggu Konfirmasi',
                    'status_key' => 'pending',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Tenda Ultralight 2P',
                            'source' => 'HikeMate',
                            'source_type' => 'hikemate',
                            'qty' => '1 Unit',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 270.000',
                        ],
                        [
                            'no' => 2,
                            'name' => 'Jaket Gunung Waterproof',
                            'source' => 'Vendor',
                            'source_type' => 'vendor',
                            'qty' => '1 Unit',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 250.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Basecamp Rinjani Store',
                        'location' => 'Gunung Rinjani',
                        'phone' => '0812-3456-7890',
                        'badge_text' => 'BASECAMP RINJANI STORE',
                    ],
                ],
                [
                    'id' => 102,
                    'code' => 'HM-20261129-016',
                    'submitted_at' => '29 Nov 2026, 15:10 WIB',
                    'channel' => 'Pesanan Offline',
                    'customer' => 'Nadia Kusuma',
                    'phone' => '0852 1122 3344',
                    'email' => 'nadia.kusuma@email.com',
                    'id_type' => 'KTP/SIM',
                    'id_preview_label' => 'KTP / SIM — Nadia Kusuma',
                    'service' => 'Rombongan',
                    'date' => '18 – 20 Des 2026',
                    'total' => 'Rp 1.850.000',
                    'status' => 'Diproses',
                    'status_key' => 'processing',
                    'items' => [
                        [
                            'no' => 1,
                            'name' => 'Paket Perlengkapan Rombongan',
                            'source' => 'Vendor',
                            'source_type' => 'vendor',
                            'qty' => '3 Set',
                            'duration' => '3 Hari',
                            'subtotal' => 'Rp 1.850.000',
                        ],
                    ],
                    'vendor' => [
                        'name' => 'Merbabu Gear & Camp',
                        'location' => 'Gunung Merbabu',
                        'phone' => '0821-4455-6677',
                        'badge_text' => 'MERBABU GEAR & CAMP',
                    ],
                ],
            ],
        ];
    @endphp

    <div
        class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
        {{-- 1. Baris 6 Kartu Statistik Ringkasan --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
            @foreach ($summaryCards as $card)
                <div
                    class="flex items-center gap-3 rounded-xl border bg-white px-3.5 py-3 shadow-2xs transition dark:bg-[#062717] {{ $card['border_class'] }}">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-50 dark:bg-emerald-950/80 {{ $card['icon_class'] }}">
                        @if ($card['icon'] === 'clipboard')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        @elseif ($card['icon'] === 'desktop')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="12" rx="2" />
                                <path stroke-linecap="round" d="M8 20h8m-4-4v4" />
                            </svg>
                        @elseif ($card['icon'] === 'store')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
                            </svg>
                        @elseif ($card['icon'] === 'hourglass')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 2h12M6 22h12M8 2v4a4 4 0 004 4 4 4 0 004-4V2M8 22v-4a4 4 0 014-4 4 4 0 014 4v4" />
                            </svg>
                        @elseif ($card['icon'] === 'box')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        @else
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.5 2.5 4.5-5" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <div class="truncate text-[11px] font-semibold text-slate-500 dark:text-emerald-200/75">
                            {{ $card['label'] }}
                        </div>
                        <div class="mt-0.5 text-xl font-extrabold leading-tight text-slate-900 dark:text-white">
                            {{ $card['value'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 2. Grid Utama: Kiri (Tab + Filter + Tabel + Paginasi) & Kanan (Detail Pengajuan Pesanan) --}}
        <div id="orders-split-layout" class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
            {{-- Kolom Kiri --}}
            <div id="left-order-column"
                class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs transition-all duration-200 xl:col-span-6 dark:border-emerald-700/40 dark:bg-[#062717]">
                {{-- Tab Pesanan Online / Pesanan Offline --}}
                <div class="grid grid-cols-2 border-b border-slate-200 dark:border-emerald-800/60">
                    <button type="button" id="tab-online-btn" data-tab="online"
                        class="rental-tab-btn flex cursor-pointer items-center justify-center gap-2 border-b-2 border-[#0b8f3c] bg-[#065f32] px-4 py-3 text-sm font-bold text-white transition">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="12" rx="2" />
                            <path stroke-linecap="round" d="M8 20h8m-4-4v4" />
                        </svg>
                        <span>Pesanan Online (<span id="count-online">42</span>)</span>
                    </button>

                    <button type="button" id="tab-offline-btn" data-tab="offline"
                        class="rental-tab-btn flex cursor-pointer items-center justify-center gap-2 border-b-2 border-transparent bg-slate-50/80 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:bg-[#052113] dark:text-emerald-200/75 dark:hover:bg-emerald-950/60 dark:hover:text-white">
                        <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
                        </svg>
                        <span>Pesanan Offline (<span id="count-offline">14</span>)</span>
                    </button>
                </div>

                {{-- Toolbar Pencarian, Filter & Kontrol Panel Detail --}}
                <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-3 dark:border-emerald-800/50">
                    <div class="relative min-w-[200px] flex-1">
                        <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                        </svg>
                        <input type="text" id="order-search-input"
                            placeholder="Cari No. Pesanan, Nama Pemesan, atau Layanan..."
                            class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-emerald-600 focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40">
                    </div>

                    <select id="order-service-filter" aria-label="Filter layanan"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-emerald-600 focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100">
                        <option value="">Semua Layanan</option>
                        <option value="Penyewaan Alat">Penyewaan Alat</option>
                        <option value="Jasa Porter">Jasa Porter</option>
                        <option value="Open Trip">Open Trip</option>
                        <option value="Rombongan">Rombongan</option>
                    </select>

                    <select id="order-status-filter" aria-label="Filter status"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition focus:border-emerald-600 focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100">
                        <option value="">Semua Status</option>
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>

                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-2.5 h-3.5 w-3.5 text-slate-500 dark:text-emerald-300/75"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <input type="text" id="order-date-filter" placeholder="Pilih Rentang Tanggal"
                            class="w-36 rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-7 text-xs font-medium text-slate-700 placeholder-slate-500 transition focus:border-emerald-600 focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:placeholder-emerald-300/60">
                    </div>

                    {{-- Tombol kontrol panel kanan (muncul saat panel ditutup agar mudah dibuka kembali) --}}
                    <button type="button" id="toggle-detail-panel-btn"
                        class="hidden cursor-pointer items-center gap-1.5 rounded-lg border border-emerald-600/30 bg-emerald-50/80 px-2.5 py-1.5 text-xs font-bold text-[#065f32] transition hover:bg-emerald-100 dark:border-emerald-600/40 dark:bg-emerald-950/70 dark:text-emerald-300 dark:hover:bg-emerald-900/60">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        <span>Buka Panel Detail</span>
                    </button>
                </div>

                {{-- Tabel Daftar Pengajuan --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[660px] border-collapse text-left text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-bold text-slate-600 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/80">
                                <th class="px-3 py-2.5">No. Pesanan</th>
                                <th class="px-2.5 py-2.5">Nama Pemesan</th>
                                <th class="px-2.5 py-2.5">Layanan</th>
                                <th class="px-2.5 py-2.5">Tanggal Kegiatan</th>
                                <th class="px-2.5 py-2.5">Total</th>
                                <th class="px-2.5 py-2.5 text-center">Status</th>
                                <th class="px-3 py-2.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="orders-table-body" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                            {{-- Dirender oleh JavaScript --}}
                        </tbody>
                    </table>
                </div>

                {{-- Footer Paginasi Dinamis --}}
                <div
                    class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                    <div id="orders-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                        Menampilkan 0 pesanan
                    </div>
                    <div class="flex items-center gap-1" id="orders-pagination-controls"></div>
                </div>
            </div>

            {{-- Kolom Kanan: Panel Detail Pengajuan Pesanan (Setengah / xl:col-span-6) --}}
            <div id="detail-order-panel"
                class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs transition-all duration-200 xl:col-span-6 dark:border-emerald-700/40 dark:bg-[#062717]">
                <div
                    class="flex items-center justify-between border-b border-slate-200/80 px-4 py-3 dark:border-emerald-800/60">
                    <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">
                        Detail Pengajuan Pesanan
                    </h2>
                    <button type="button" id="close-detail-btn" title="Tutup Detail" aria-label="Tutup Detail"
                        class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-emerald-900/60 dark:hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div id="detail-order-body" class="space-y-4 p-4 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 font-bold text-[#065f32] dark:text-emerald-300">
                            <svg id="detail-channel-icon" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="12" rx="2" />
                                <path stroke-linecap="round" d="M8 20h8m-4-4v4" />
                            </svg>
                            <span id="detail-channel-text">Pesanan Online</span>
                        </div>

                        <span id="detail-status-badge"
                            class="rounded-full bg-[#fef3c7] px-3 py-1 text-[11px] font-bold text-[#b45309] dark:bg-amber-950/80 dark:text-amber-300">
                            Menunggu Konfirmasi
                        </span>
                    </div>

                    <div class="grid grid-cols-12 gap-y-1 text-xs">
                        <span class="col-span-5 text-slate-500 dark:text-emerald-200/70">No. Pesanan</span>
                        <span class="col-span-7 font-bold text-slate-800 dark:text-white">: <span
                                id="detail-code">-</span></span>

                        <span class="col-span-5 text-slate-500 dark:text-emerald-200/70">Tanggal Pengajuan</span>
                        <span class="col-span-7 font-semibold text-slate-800 dark:text-emerald-100">: <span
                                id="detail-submitted">-</span></span>
                    </div>

                    <div class="grid grid-cols-12 gap-3 border-t border-slate-100 pt-3 dark:border-emerald-800/50">
                        <div class="col-span-7 space-y-1.5">
                            <div class="flex items-center gap-1.5 font-extrabold text-slate-800 dark:text-white">
                                <svg class="h-3.5 w-3.5 text-[#065f32] dark:text-emerald-300" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Data Pemesan</span>
                            </div>
                            <div id="detail-customer" class="font-bold text-slate-800 dark:text-white">-</div>
                            <div class="flex items-center gap-1.5 text-slate-600 dark:text-emerald-200/80">
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span id="detail-phone">-</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-slate-600 dark:text-emerald-200/80">
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span id="detail-email" class="truncate">-</span>
                            </div>
                        </div>

                        <div class="col-span-5 flex flex-col items-end">
                            <div class="mb-1.5 flex items-center gap-1 font-extrabold text-slate-800 dark:text-white">
                                <svg class="h-3.5 w-3.5 text-[#065f32] dark:text-emerald-300" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                                </svg>
                                <span>Jaminan Identitas</span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <button type="button" id="preview-id-btn" title="Perbesar Jaminan Identitas"
                                    class="group relative flex h-12 w-20 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50 transition hover:border-emerald-500 dark:border-emerald-700/60 dark:bg-emerald-950/70">
                                    <span
                                        class="mb-1 text-[9px] font-extrabold tracking-wide text-slate-600 dark:text-emerald-200">KTP/SIM</span>
                                    <div
                                        class="flex w-12 items-center gap-1 rounded bg-white p-0.5 shadow-2xs dark:bg-emerald-900">
                                        <div class="h-3 w-3 rounded-xs bg-sky-200 dark:bg-sky-700"></div>
                                        <div class="flex-1 space-y-0.5">
                                            <div class="h-0.5 w-full rounded bg-slate-300"></div>
                                            <div class="h-0.5 w-2/3 rounded bg-slate-300"></div>
                                        </div>
                                    </div>
                                </button>

                                <button type="button" id="zoom-id-btn" title="Lihat Identitas"
                                    aria-label="Lihat Identitas"
                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-200">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="7" />
                                        <path stroke-linecap="round" d="m21 21-4.35-4.35M11 8v6m-3-3h6" />
                                    </svg>
                                </button>
                            </div>
                            <span
                                class="mt-1 text-[10px] font-semibold text-slate-500 dark:text-emerald-300/70">KTP/SIM</span>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-3 dark:border-emerald-800/50">
                        <div class="mb-2 font-extrabold text-slate-800 dark:text-white">
                            Rincian Pesanan
                        </div>

                        <div class="overflow-x-auto rounded-lg border border-slate-100 dark:border-emerald-800/40">
                            <table class="w-full border-collapse text-left text-[11px]">
                                <thead>
                                    <tr
                                        class="border-b border-slate-100 bg-slate-50/80 text-slate-500 dark:border-emerald-800/50 dark:bg-[#052113] dark:text-emerald-200/75">
                                        <th class="px-2 py-2 font-bold">No.</th>
                                        <th class="px-2 py-2 font-bold">Layanan / Item</th>
                                        <th class="px-2 py-2 text-center font-bold">Sumber</th>
                                        <th class="px-2 py-2 text-center font-bold">Qty</th>
                                        <th class="px-2 py-2 text-center font-bold">Durasi</th>
                                        <th class="px-2 py-2 text-right font-bold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="detail-items-body"
                                    class="divide-y divide-slate-100 dark:divide-emerald-800/35"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-3 dark:border-emerald-800/50">
                        <div class="mb-2 flex items-center gap-1.5 font-extrabold text-slate-800 dark:text-white">
                            <svg class="h-3.5 w-3.5 text-[#065f32] dark:text-emerald-300" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
                            </svg>
                            <span>Vendor Terkait</span>
                        </div>

                        <div
                            class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 dark:border-emerald-800/60 dark:bg-[#052113]">
                            <div class="flex min-w-0 items-center gap-3">
                                <div
                                    class="flex h-14 w-16 shrink-0 flex-col items-center justify-center rounded-lg bg-gradient-to-br from-amber-700 via-stone-700 to-emerald-900 p-1.5 text-center text-white shadow-2xs">
                                    <span
                                        class="text-[8px] font-extrabold leading-tight tracking-tight uppercase">BASECAMP</span>
                                    <span
                                        class="mt-0.5 rounded bg-amber-400/90 px-1 text-[7px] font-extrabold text-slate-900">STORE</span>
                                </div>

                                <div class="min-w-0 space-y-0.5">
                                    <div id="detail-vendor-name"
                                        class="truncate text-xs font-extrabold text-slate-900 dark:text-white">-</div>
                                    <div
                                        class="flex items-center gap-1 text-[11px] font-medium text-slate-600 dark:text-emerald-200/80">
                                        <svg class="h-3 w-3 shrink-0 text-emerald-600" fill="currentColor"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1114.5 9 2.5 2.5 0 0112 11.5z" />
                                        </svg>
                                        <span id="detail-vendor-location" class="truncate">-</span>
                                    </div>
                                    <div
                                        class="flex items-center gap-1 text-[11px] text-slate-600 dark:text-emerald-200/80">
                                        <svg class="h-3 w-3 shrink-0 text-slate-400" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span id="detail-vendor-phone">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex w-full flex-col gap-1.5 sm:w-auto">
                                <button type="button" id="contact-vendor-btn"
                                    class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-emerald-600/30 bg-emerald-50/70 px-3 py-1.5 text-[11px] font-bold text-[#065f32] transition hover:bg-emerald-100 dark:border-emerald-600/40 dark:bg-emerald-950/70 dark:text-emerald-300 dark:hover:bg-emerald-900/60">
                                    <span>Hubungi Vendor</span>
                                </button>

                                <button type="button" id="export-vendor-btn"
                                    class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:hover:bg-emerald-950/60">
                                    <span>Ekspor untuk Vendor</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between border-t border-slate-100 pt-3 dark:border-emerald-800/50">
                        <span class="text-xs font-extrabold text-slate-800 dark:text-white">Total Pembayaran</span>
                        <span id="detail-total-payment"
                            class="text-base font-extrabold text-[#065f32] dark:text-emerald-300">Rp 0</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 pt-1">
                        <button type="button" id="reject-order-btn"
                            class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-rose-500 bg-rose-50/70 px-3 py-2.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100 dark:border-rose-500/60 dark:bg-rose-950/50 dark:text-rose-300 dark:hover:bg-rose-900/60">
                            <span>Tolak Pesanan</span>
                        </button>

                        <button type="button" id="confirm-order-btn"
                            class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-[#065f32] px-3 py-2.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054e29]">
                            <span>Konfirmasi Pesanan</span>
                        </button>
                    </div>

                    <div id="detail-feedback-msg" class="hidden rounded-lg px-3 py-2 text-[11px] font-semibold"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Preview Jaminan Identitas --}}
    <div id="id-preview-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4 backdrop-blur-[1px]">
        <div
            class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl dark:border-emerald-700/60 dark:bg-[#062717]">
            <div
                class="mb-3 flex items-center justify-between border-b border-slate-100 pb-2.5 dark:border-emerald-800/60">
                <h3 id="id-modal-title" class="text-sm font-extrabold text-slate-900 dark:text-white">Jaminan Identitas
                </h3>
                <button type="button" id="close-id-modal-btn"
                    class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-emerald-900/60">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div
                class="rounded-xl border border-dashed border-emerald-500/50 bg-emerald-50/50 p-6 text-center dark:bg-emerald-950/50">
                <div
                    class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                    </svg>
                </div>
                <div id="id-modal-subtitle" class="text-xs font-bold text-slate-800 dark:text-white">KTP / SIM — Andi
                    Pratama</div>
                <p class="mt-1 text-[11px] text-slate-500 dark:text-emerald-200/75">
                    Sambungkan URL file identitas dari database/storage pada elemen ini untuk menampilkan gambar asli.
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
(() => {
    const ordersStore = @json($ordersData);
    const totalCounts = {
        online: ordersStore.online?.length ?? 0,
        offline: ordersStore.offline?.length ?? 0,
    };

    let activeTab = 'online';
    let selectedOrderId = ordersStore.online?.[0]?.id ?? null;
    let currentPage = 1;
    const perPage = 5;

    // Saat true, panel kanan tetap tertutup sampai baris/tombol lihat detail diklik
    let isDetailClosedByUser = false;

    const leftColumn = document.getElementById('left-order-column');
    const detailPanel = document.getElementById('detail-order-panel');
    const toggleDetailBtn = document.getElementById('toggle-detail-panel-btn');
    const closeDetailBtn = document.getElementById('close-detail-btn');
    const tabOnlineBtn = document.getElementById('tab-online-btn');
    const tabOfflineBtn = document.getElementById('tab-offline-btn');
    const searchInput = document.getElementById('order-search-input');
    const serviceFilter = document.getElementById('order-service-filter');
    const statusFilter = document.getElementById('order-status-filter');
    const dateFilter = document.getElementById('order-date-filter');
    const tableBody = document.getElementById('orders-table-body');
    const paginationInfo = document.getElementById('orders-pagination-info');
    const paginationControls = document.getElementById('orders-pagination-controls');
    const feedbackEl = document.getElementById('detail-feedback-msg');

    const syncPanelLayout = () => {
        if (!leftColumn || !detailPanel) return;

        if (isDetailClosedByUser) {
            detailPanel.classList.add('hidden');
            detailPanel.classList.remove('xl:col-span-6');
            leftColumn.classList.remove('xl:col-span-6');
            leftColumn.classList.add('xl:col-span-12');
            toggleDetailBtn?.classList.remove('hidden');
            toggleDetailBtn?.classList.add('inline-flex');
        } else {
            detailPanel.classList.remove('hidden');
            detailPanel.classList.add('xl:col-span-6');
            leftColumn.classList.remove('xl:col-span-12');
            leftColumn.classList.add('xl:col-span-6');
            toggleDetailBtn?.classList.add('hidden');
            toggleDetailBtn?.classList.remove('inline-flex');
        }
    };

    const getStatusBadgeClasses = (status) => {
        if (status === 'Menunggu Konfirmasi') {
            return 'bg-[#fef3c7] text-[#b45309] dark:bg-amber-950/80 dark:text-amber-300';
        }
        if (status === 'Diproses') {
            return 'bg-[#dbeafe] text-[#1d4ed8] dark:bg-sky-950/80 dark:text-sky-300';
        }
        return 'bg-[#dcfce7] text-[#15803d] dark:bg-emerald-950/80 dark:text-emerald-300';
    };

    const getFilteredOrders = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const svc = serviceFilter?.value || '';
        const st = statusFilter?.value || '';
        const dt = (dateFilter?.value || '').trim().toLowerCase();

        return (ordersStore[activeTab] || []).filter((order) => {
            const matchSearch = !q
                || String(order.code || '').toLowerCase().includes(q)
                || String(order.customer || '').toLowerCase().includes(q)
                || String(order.service || '').toLowerCase().includes(q);
            const matchService = !svc || order.service === svc;
            const matchStatus = !st || order.status === st;
            const matchDate = !dt || String(order.date || '').toLowerCase().includes(dt);
            return matchSearch && matchService && matchStatus && matchDate;
        });
    };

    const renderDetail = (order) => {
        if (!order || isDetailClosedByUser) return;

        syncPanelLayout();

        document.getElementById('detail-channel-text').textContent = order.channel || '-';
        document.getElementById('detail-code').textContent = order.code || '-';
        document.getElementById('detail-submitted').textContent = order.submitted_at || '-';
        document.getElementById('detail-customer').textContent = order.customer || '-';
        document.getElementById('detail-phone').textContent = order.phone || '-';
        document.getElementById('detail-email').textContent = order.email || '-';
        document.getElementById('detail-vendor-name').textContent = order.vendor?.name || '-';
        document.getElementById('detail-vendor-location').textContent = order.vendor?.location || '-';
        document.getElementById('detail-vendor-phone').textContent = order.vendor?.phone || '-';
        document.getElementById('detail-total-payment').textContent = order.total || 'Rp 0';

        const modalSubtitle = document.getElementById('id-modal-subtitle');
        if (modalSubtitle && order.id_preview_label) {
            modalSubtitle.textContent = order.id_preview_label;
        }

        const statusBadge = document.getElementById('detail-status-badge');
        statusBadge.textContent = order.status || '-';
        statusBadge.className = `rounded-full px-3 py-1 text-[11px] font-bold ${getStatusBadgeClasses(order.status)}`;

        const itemsBody = document.getElementById('detail-items-body');
        itemsBody.innerHTML = (order.items || []).map((item) => {
            const sourceBadge = item.source_type === 'vendor'
                ? '<span class="inline-block rounded bg-purple-100 px-2 py-0.5 text-[10px] font-bold text-purple-700 dark:bg-purple-950/80 dark:text-purple-300">Vendor</span>'
                : '<span class="inline-block rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-300">HikeMate</span>';

            return `
                <tr class="hover:bg-slate-50/70 dark:hover:bg-emerald-950/40">
                    <td class="px-2 py-2 text-slate-500 dark:text-emerald-200/70">${item.no}.</td>
                    <td class="px-2 py-2 font-semibold text-slate-800 dark:text-white">${item.name}</td>
                    <td class="px-2 py-2 text-center">${sourceBadge}</td>
                    <td class="px-2 py-2 text-center text-slate-600 dark:text-emerald-200/80">${item.qty}</td>
                    <td class="px-2 py-2 text-center text-slate-600 dark:text-emerald-200/80">${item.duration}</td>
                    <td class="px-2 py-2 text-right font-bold text-slate-800 dark:text-white">${item.subtotal}</td>
                </tr>
            `;
        }).join('');

        feedbackEl?.classList.add('hidden');
    };

    const renderPagination = (totalItems, totalPages) => {
        if (!paginationControls) return;

        if (totalItems === 0 || totalPages <= 1) {
            paginationControls.innerHTML = '';
            return;
        }

        const pageBtnClass = (active) => active
            ? 'page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white'
            : 'page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';

        let html = `<button type="button" data-page-nav="prev" ${currentPage === 1 ? 'disabled' : ''} class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-emerald-700/60 dark:text-emerald-200">&lt;</button>`;

        for (let p = 1; p <= totalPages; p += 1) {
            html += `<button type="button" data-page="${p}" class="${pageBtnClass(p === currentPage)}">${p}</button>`;
        }

        html += `<button type="button" data-page-nav="next" ${currentPage === totalPages ? 'disabled' : ''} class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-emerald-700/60 dark:text-emerald-200">&gt;</button>`;

        paginationControls.innerHTML = html;
    };

    const renderTable = () => {
        const allTabOrders = ordersStore[activeTab] || [];
        const filtered = getFilteredOrders();
        const isFiltered = filtered.length !== allTabOrders.length;
        const totalItems = isFiltered ? filtered.length : Math.max(allTabOrders.length, totalCounts[activeTab] || 0);
        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * perPage;
        const pageItems = filtered.slice(start, start + perPage);

        if (!pageItems.length) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data pengajuan pesanan yang sesuai filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 pesanan';
            renderPagination(0, 0);
            return;
        }

        if (!pageItems.some((o) => String(o.id) === String(selectedOrderId))) {
            selectedOrderId = pageItems[0].id;
        }

        tableBody.innerHTML = pageItems.map((order) => {
            const isSelected = String(order.id) === String(selectedOrderId);
            const rowActiveClass = isSelected
                ? 'bg-[#e8f5ee] dark:bg-emerald-900/50'
                : 'hover:bg-slate-50/80 dark:hover:bg-emerald-950/40';

            const arrowIndicator = isSelected
                ? '<span class="mr-1 text-[10px] font-extrabold text-[#065f32] dark:text-emerald-300">▸</span>'
                : '';

            return `
                <tr data-order-id="${order.id}" class="cursor-pointer transition ${rowActiveClass}">
                    <td class="px-3 py-3 font-bold text-slate-800 dark:text-white whitespace-nowrap">
                        ${arrowIndicator}<span>${order.code}</span>
                    </td>
                    <td class="px-2.5 py-3 font-medium text-slate-700 dark:text-emerald-100 whitespace-nowrap">${order.customer}</td>
                    <td class="px-2.5 py-3 text-slate-600 dark:text-emerald-200/80 whitespace-nowrap">${order.service}</td>
                    <td class="px-2.5 py-3 text-slate-600 dark:text-emerald-200/80 whitespace-nowrap">${order.date}</td>
                    <td class="px-2.5 py-3 font-bold text-slate-800 dark:text-white whitespace-nowrap">${order.total}</td>
                    <td class="px-2.5 py-3 text-center whitespace-nowrap">
                        <span class="inline-block rounded-md px-2 py-1 text-[10px] font-bold leading-tight ${getStatusBadgeClasses(order.status)}">
                            ${order.status === 'Menunggu Konfirmasi' ? 'Menunggu<br>Konfirmasi' : order.status}
                        </span>
                    </td>
                    <td class="px-3 py-3 text-center whitespace-nowrap">
                        <button
                            type="button"
                            data-view-order="${order.id}"
                            aria-label="Lihat detail ${order.code}"
                            class="inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-emerald-100 hover:text-[#065f32] dark:text-emerald-300/75 dark:hover:bg-emerald-900/60"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        const shownStart = start + 1;
        const shownEnd = Math.min(start + pageItems.length, totalItems);
        paginationInfo.textContent = `Menampilkan ${shownStart} – ${shownEnd} dari ${totalItems} pesanan`;

        renderPagination(filtered.length, totalPages);

        const activeOrder = allTabOrders.find((o) => String(o.id) === String(selectedOrderId)) || pageItems[0];
        renderDetail(activeOrder);
    };

    const setActiveTab = (tab) => {
        activeTab = tab;
        currentPage = 1;

        const isOnline = tab === 'online';
        tabOnlineBtn.className = isOnline
            ? 'rental-tab-btn flex cursor-pointer items-center justify-center gap-2 border-b-2 border-[#0b8f3c] bg-[#065f32] px-4 py-3 text-sm font-bold text-white transition'
            : 'rental-tab-btn flex cursor-pointer items-center justify-center gap-2 border-b-2 border-transparent bg-slate-50/80 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:bg-[#052113] dark:text-emerald-200/75 dark:hover:bg-emerald-950/60 dark:hover:text-white';

        tabOfflineBtn.className = !isOnline
            ? 'rental-tab-btn flex cursor-pointer items-center justify-center gap-2 border-b-2 border-[#0b8f3c] bg-[#065f32] px-4 py-3 text-sm font-bold text-white transition'
            : 'rental-tab-btn flex cursor-pointer items-center justify-center gap-2 border-b-2 border-transparent bg-slate-50/80 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:bg-[#052113] dark:text-emerald-200/75 dark:hover:bg-emerald-950/60 dark:hover:text-white';

        selectedOrderId = ordersStore[activeTab]?.[0]?.id ?? null;
        renderTable();
    };

    tabOnlineBtn?.addEventListener('click', () => setActiveTab('online'));
    tabOfflineBtn?.addEventListener('click', () => setActiveTab('offline'));

    [searchInput, serviceFilter, statusFilter, dateFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    // Klik baris atau tombol aksi di tabel -> buka kembali panel kanan & tampilkan detail
    tableBody?.addEventListener('click', (e) => {
        const row = e.target.closest('tr[data-order-id]');
        if (!row) return;
        selectedOrderId = row.dataset.orderId;
        isDetailClosedByUser = false;
        syncPanelLayout();
        renderTable();
    });

    paginationControls?.addEventListener('click', (e) => {
        const filtered = getFilteredOrders();
        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        const pageBtn = e.target.closest('[data-page]');
        const navBtn = e.target.closest('[data-page-nav]');

        if (pageBtn) {
            currentPage = Number(pageBtn.dataset.page);
            renderTable();
        } else if (navBtn && !navBtn.disabled) {
            if (navBtn.dataset.pageNav === 'prev' && currentPage > 1) {
                currentPage -= 1;
                renderTable();
            } else if (navBtn.dataset.pageNav === 'next' && currentPage < totalPages) {
                currentPage += 1;
                renderTable();
            }
        }
    });

    const showFeedback = (text, isSuccess) => {
        if (!feedbackEl) return;
        feedbackEl.textContent = text;
        feedbackEl.className = isSuccess
            ? 'rounded-lg bg-emerald-100 px-3 py-2 text-[11px] font-semibold text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300'
            : 'rounded-lg bg-rose-100 px-3 py-2 text-[11px] font-semibold text-rose-700 dark:bg-rose-950/80 dark:text-rose-300';
    };

    const updateSelectedOrderStatus = (nextStatus, message, isSuccess) => {
        const list = ordersStore[activeTab] || [];
        const target = list.find((o) => String(o.id) === String(selectedOrderId));
        if (!target) return;
        target.status = nextStatus;
        renderTable();
        showFeedback(message, isSuccess);
    };

    document.getElementById('confirm-order-btn')?.addEventListener('click', () => {
        updateSelectedOrderStatus('Diproses', 'Pesanan telah dikonfirmasi dan diteruskan ke proses penyiapan.', true);
    });

    document.getElementById('reject-order-btn')?.addEventListener('click', () => {
        updateSelectedOrderStatus('Selesai', 'Pengajuan pesanan telah ditandai ditolak/ditutup.', false);
    });

    // Tutup panel kanan -> kolom kiri jadi full (col-span-12)
    closeDetailBtn?.addEventListener('click', () => {
        isDetailClosedByUser = true;
        syncPanelLayout();
    });

    // Buka kembali panel kanan lewat tombol toolbar -> jadi setengah (col-span-6)
    toggleDetailBtn?.addEventListener('click', () => {
        isDetailClosedByUser = false;
        syncPanelLayout();
        const activeOrder = (ordersStore[activeTab] || []).find((o) => String(o.id) === String(selectedOrderId));
        renderDetail(activeOrder);
    });

    const idModal = document.getElementById('id-preview-modal');
    const openIdModal = () => {
        idModal?.classList.remove('hidden');
        idModal?.classList.add('flex');
    };
    const closeIdModal = () => {
        idModal?.classList.add('hidden');
        idModal?.classList.remove('flex');
    };

    document.getElementById('preview-id-btn')?.addEventListener('click', openIdModal);
    document.getElementById('zoom-id-btn')?.addEventListener('click', openIdModal);
    document.getElementById('close-id-modal-btn')?.addEventListener('click', closeIdModal);
    idModal?.addEventListener('click', (e) => {
        if (e.target === idModal) closeIdModal();
    });

    document.getElementById('contact-vendor-btn')?.addEventListener('click', () => {
        const order = (ordersStore[activeTab] || []).find((o) => String(o.id) === String(selectedOrderId));
        if (order) {
            showFeedback(`Menghubungi ${order.vendor.name} (${order.vendor.phone})...`, true);
        }
    });

    document.getElementById('export-vendor-btn')?.addEventListener('click', () => {
        const order = (ordersStore[activeTab] || []).find((o) => String(o.id) === String(selectedOrderId));
        if (order) {
            showFeedback(`Ringkasan pesanan ${order.code} untuk ${order.vendor.name} siap diekspor.`, true);
        }
    });

    syncPanelLayout();
    renderTable();
})();
</script>
@endpush
