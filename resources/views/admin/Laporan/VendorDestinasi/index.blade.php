@extends('admin.layouts.app')

{{-- @section('title', 'Laporan Vendor & Destinasi')
@section('subtitle', 'Analisis performa mitra vendor, porter, dan destinasi pendakian.')
@section('icon', 'report') --}}

@section('header_title', 'Laporan Vendor & Destinasi')
@section('header_subtitle', 'Analisis performa mitra vendor, porter, dan destinasi pendakian.')
@section('header_icon', 'report')

@section('content')
    @php
        $summaryCards = [
            [
                'id' => 'stat-total-vendors',
                'label' => 'Total Vendor',
                'value' => '6',
                'unit' => 'Vendor Aktif',
                'icon' => 'store',
                'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
                'icon_bg' => 'bg-purple-100/90 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
            ],
            [
                'id' => 'stat-total-destinations',
                'label' => 'Total Destinasi',
                'value' => '5',
                'unit' => 'Gunung',
                'icon' => 'mountain',
                'card_bg' => 'bg-emerald-50/70 border-emerald-200/80 dark:bg-emerald-950/45 dark:border-emerald-800/50',
                'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
            ],
            [
                'id' => 'stat-vendor-transactions',
                'label' => 'Total Transaksi Vendor',
                'value' => '32',
                'unit' => 'Transaksi',
                'icon' => 'box',
                'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
                'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
            ],
            [
                'id' => 'stat-vendor-participants',
                'label' => 'Total Peserta',
                'value' => '78 Orang',
                'unit' => '',
                'icon' => 'users',
                'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
                'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
            ],
            [
                'id' => 'stat-vendor-revenue',
                'label' => 'Pendapatan Vendor',
                'value' => 'Rp 12.450.000',
                'unit' => '',
                'icon' => 'coins',
                'card_bg' => 'bg-emerald-50/65 border-emerald-200/80 dark:bg-emerald-950/45 dark:border-emerald-800/50',
                'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
            ],
        ];

        $destinationBars = [
            ['name' => 'Rinjani', 'count' => 12, 'pct' => 100],
            ['name' => 'Semeru', 'count' => 8, 'pct' => 67],
            ['name' => 'Merbabu', 'count' => 5, 'pct' => 42],
            ['name' => 'Gede Pangrango', 'count' => 4, 'pct' => 33],
            ['name' => 'Prau', 'count' => 3, 'pct' => 25],
        ];

        $vendorDistribution = [
            ['name' => 'Rinjani Outdoor', 'count' => 10, 'pct' => '31,3%', 'dot' => 'bg-[#065f32]'],
            ['name' => 'Semeru Gear', 'count' => 7, 'pct' => '21,9%', 'dot' => 'bg-emerald-500'],
            ['name' => 'Merbabu Supply', 'count' => 6, 'pct' => '18,8%', 'dot' => 'bg-amber-500'],
            ['name' => 'Prau Adventure', 'count' => 5, 'pct' => '15,6%', 'dot' => 'bg-blue-600'],
            ['name' => 'Gede Outdoor', 'count' => 4, 'pct' => '12,5%', 'dot' => 'bg-purple-600'],
        ];

        $revenueTrend = [
            ['day' => '1 Nov', 'amount' => 'Rp 1.100.000'],
            ['day' => '5 Nov', 'amount' => 'Rp 1.450.000'],
            ['day' => '10 Nov', 'amount' => 'Rp 2.050.000'],
            ['day' => '15 Nov', 'amount' => 'Rp 1.750.000'],
            ['day' => '20 Nov', 'amount' => 'Rp 3.150.000'],
            ['day' => '25 Nov', 'amount' => 'Rp 1.850.000'],
            ['day' => '30 Nov', 'amount' => 'Rp 2.650.000'],
        ];

        $vendorDetails = [
            [
                'id' => 1,
                'name' => 'Rinjani Outdoor',
                'phone' => '0812-3456-7890',
                'destination' => 'Rinjani',
                'transactions' => 10,
                'participants' => 28,
                'revenue' => 'Rp 4.200.000',
                'top_service' => 'Sewa Alat',
                'note' => 'Penyedia paket tenda, carrier, dan perlengkapan basecamp Sembalun.',
            ],
            [
                'id' => 2,
                'name' => 'Semeru Gear',
                'phone' => '0813-9876-5432',
                'destination' => 'Semeru',
                'transactions' => 7,
                'participants' => 18,
                'revenue' => 'Rp 2.800.000',
                'top_service' => 'Sewa Alat',
                'note' => 'Fokus penyewaan perlengkapan musim dingin jalur Ranu Kumbolo.',
            ],
            [
                'id' => 3,
                'name' => 'Merbabu Supply',
                'phone' => '0857-1122-3344',
                'destination' => 'Merbabu',
                'transactions' => 6,
                'participants' => 12,
                'revenue' => 'Rp 1.950.000',
                'top_service' => 'Sewa Alat',
                'note' => 'Mitra perlengkapan pendakian jalur Selo dan Suwanting.',
            ],
            [
                'id' => 4,
                'name' => 'Prau Adventure',
                'phone' => '0812-7788-9900',
                'destination' => 'Prau',
                'transactions' => 5,
                'participants' => 10,
                'revenue' => 'Rp 1.750.000',
                'top_service' => 'Open Trip',
                'note' => 'Mengelola open trip sunrise dan paket wisata Dieng.',
            ],
            [
                'id' => 5,
                'name' => 'Gede Outdoor',
                'phone' => '0858-6677-2211',
                'destination' => 'Gede Pangrango',
                'transactions' => 4,
                'participants' => 10,
                'revenue' => 'Rp 1.150.000',
                'top_service' => 'Jasa Porter',
                'note' => 'Menyediakan jasa porter dan logistik pendakian Cibodas.',
            ],
        ];

        $destinationDetails = [
            [
                'id' => 101,
                'destination' => 'Rinjani',
                'active_vendors' => '2 Vendor',
                'transactions' => 12,
                'participants' => 32,
                'revenue' => 'Rp 4.850.000',
                'top_service' => 'Sewa Alat',
                'note' => 'Destinasi dengan volume transaksi tertinggi bulan November 2026.',
            ],
            [
                'id' => 102,
                'destination' => 'Semeru',
                'active_vendors' => '1 Vendor',
                'transactions' => 8,
                'participants' => 20,
                'revenue' => 'Rp 3.100.000',
                'top_service' => 'Sewa Alat',
                'note' => 'Permintaan tinggi untuk perlengkapan tidur dan logistik.',
            ],
            [
                'id' => 103,
                'destination' => 'Merbabu',
                'active_vendors' => '1 Vendor',
                'transactions' => 5,
                'participants' => 11,
                'revenue' => 'Rp 1.850.000',
                'top_service' => 'Open Trip',
                'note' => 'Didominasi rombongan dan open trip akhir pekan.',
            ],
            [
                'id' => 104,
                'destination' => 'Gede Pangrango',
                'active_vendors' => '1 Vendor',
                'transactions' => 4,
                'participants' => 8,
                'revenue' => 'Rp 1.450.000',
                'top_service' => 'Jasa Porter',
                'note' => 'Banyak pesanan jasa porter menuju Surya Kencana.',
            ],
            [
                'id' => 105,
                'destination' => 'Prau',
                'active_vendors' => '1 Vendor',
                'transactions' => 3,
                'participants' => 6,
                'revenue' => 'Rp 1.200.000',
                'top_service' => 'Open Trip',
                'note' => 'Paket open trip singkat golden sunrise.',
            ],
        ];
    @endphp

    <div
        class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">


        {{-- Banner Feedback --}}
        <div id="vendor-report-toast"
            class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
            <span id="vendor-report-toast-msg"></span>
            <button type="button" id="vendor-report-toast-close"
                class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
        </div>

        {{-- 2. Info Banner + 4 Filter + Terapkan Filter --}}
        <div
            class="space-y-3 rounded-xl border border-slate-200/90 bg-white p-3.5 shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
            <div
                class="flex items-center gap-2 rounded-lg border border-sky-200/80 bg-sky-50/70 px-3 py-2 text-xs font-medium text-sky-900 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-200">
                <svg class="h-4 w-4 shrink-0 text-sky-600 dark:text-sky-300" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8h.01M12 11v5" />
                </svg>
                <span>Rekapitulasi transaksi, pendapatan, dan aktivitas berdasarkan vendor lokal serta destinasi
                    gunung.</span>
            </div>

            <div class="grid grid-cols-1 items-end gap-2.5 md:grid-cols-12">
                <div class="md:col-span-3">
                    <label for="vr-period-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Periode Laporan
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <select id="vr-period-filter"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-6 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                            <option value="2026-11" selected>01 Nov 2026 – 30 Nov 2026</option>
                            <option value="2026-10">01 Okt 2026 – 31 Okt 2026</option>
                            <option value="2026-12">01 Des 2026 – 31 Des 2026</option>
                        </select>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="vr-vendor-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Vendor
                    </label>
                    <select id="vr-vendor-filter"
                        class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        <option value="" selected>Semua Vendor</option>
                        <option value="Rinjani Outdoor">Rinjani Outdoor</option>
                        <option value="Semeru Gear">Semeru Gear</option>
                        <option value="Merbabu Supply">Merbabu Supply</option>
                        <option value="Prau Adventure">Prau Adventure</option>
                        <option value="Gede Outdoor">Gede Outdoor</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="vr-destination-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Destinasi Gunung
                    </label>
                    <select id="vr-destination-filter"
                        class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        <option value="" selected>Semua Gunung</option>
                        <option value="Rinjani">Rinjani</option>
                        <option value="Semeru">Semeru</option>
                        <option value="Merbabu">Merbabu</option>
                        <option value="Gede Pangrango">Gede Pangrango</option>
                        <option value="Prau">Prau</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="vr-service-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Jenis Layanan
                    </label>
                    <select id="vr-service-filter"
                        class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        <option value="" selected>Semua Layanan</option>
                        <option value="Sewa Alat">Sewa Alat</option>
                        <option value="Open Trip">Open Trip</option>
                        <option value="Jasa Porter">Jasa Porter</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button type="button" id="vr-apply-filter-btn"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-[#065f32] px-3 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- 3. Baris 5 Kartu Ringkasan --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($summaryCards as $card)
                <div
                    class="flex items-center gap-3 rounded-xl border px-3.5 py-3 shadow-2xs transition {{ $card['card_bg'] }}">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                        @if ($card['icon'] === 'store')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                            </svg>
                        @elseif ($card['icon'] === 'mountain')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                            </svg>
                        @elseif ($card['icon'] === 'box')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        @elseif ($card['icon'] === 'users')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        @else
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <ellipse cx="12" cy="6" rx="7" ry="3" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 6v6c0 1.66 3.13 3 7 3s7-1.34 7-3V6M5 12v6c0 1.66 3.13 3 7 3s7-1.34 7-3v-6" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <div class="truncate text-[11px] font-semibold text-slate-600 dark:text-emerald-200/80">
                            {{ $card['label'] }}
                        </div>
                        <div id="{{ $card['id'] }}"
                            class="mt-0.5 truncate text-lg font-extrabold leading-tight tracking-tight text-slate-900 dark:text-white">
                            {{ $card['value'] }}
                        </div>
                        @if ($card['unit'])
                            <div class="text-[11px] font-semibold text-slate-500 dark:text-emerald-200/75">
                                {{ $card['unit'] }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 4. Baris 3 Panel Visualisasi --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            {{-- Transaksi per Destinasi Gunung --}}
            <div
                class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs lg:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
                <h2 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">Transaksi per Destinasi Gunung</h2>

                <div class="space-y-2.5 text-xs">
                    @foreach ($destinationBars as $dest)
                        <div class="grid grid-cols-12 items-center gap-2">
                            <div
                                class="col-span-4 flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                                </svg>
                                <span class="truncate">{{ $dest['name'] }}</span>
                            </div>
                            <div class="col-span-6">
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-emerald-950/70">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $dest['pct'] }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-2 text-right font-extrabold text-slate-900 dark:text-white">
                                {{ $dest['count'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Transaksi per Vendor (Top 5) --}}
            <div
                class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs lg:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
                <h2 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">Transaksi per Vendor (Top 5)</h2>

                <div class="flex items-center gap-3.5">
                    <div class="relative flex h-32 w-32 shrink-0 items-center justify-center">
                        <svg class="h-full w-full -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#065f32"
                                stroke-width="18" stroke-dasharray="82.5 263.9" stroke-dashoffset="0" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#10b981"
                                stroke-width="18" stroke-dasharray="57.8 263.9" stroke-dashoffset="-82.5" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#f59e0b"
                                stroke-width="18" stroke-dasharray="49.6 263.9" stroke-dashoffset="-140.3" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#2563eb"
                                stroke-width="18" stroke-dasharray="41.1 263.9" stroke-dashoffset="-189.9" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#9333ea"
                                stroke-width="18" stroke-dasharray="32.9 263.9" stroke-dashoffset="-231.0" />
                        </svg>
                        <div
                            class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-base font-extrabold leading-none text-slate-900 dark:text-white">32</span>
                            <span
                                class="mt-0.5 text-[10px] font-semibold text-slate-500 dark:text-emerald-200/75">Transaksi</span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-1.5 text-[11px]">
                        @foreach ($vendorDistribution as $v)
                            <div class="flex items-center justify-between gap-1.5">
                                <div
                                    class="flex min-w-0 items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-xs {{ $v['dot'] }}"></span>
                                    <span class="truncate">{{ $v['name'] }}</span>
                                </div>
                                <div class="font-bold whitespace-nowrap text-slate-900 dark:text-white">
                                    {{ $v['count'] }} <span
                                        class="font-medium text-slate-500 dark:text-emerald-200/70">({{ $v['pct'] }})</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tren Pendapatan Vendor --}}
            <div
                class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs lg:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
                <h2 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">Tren Pendapatan Vendor</h2>

                <div
                    class="relative rounded-lg border border-slate-100 bg-slate-50/40 p-2 dark:border-emerald-800/40 dark:bg-[#041d11]/60">
                    <div id="vr-trend-tooltip"
                        class="mb-1 inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] shadow-xs dark:border-emerald-700/60 dark:bg-[#062717]">
                        <span class="font-bold text-slate-800 dark:text-white" id="vr-tooltip-day">20 Nov</span>
                        <span class="font-bold text-[#065f32] dark:text-emerald-300" id="vr-tooltip-val">• Rp
                            3.150.000</span>
                    </div>

                    <svg class="h-36 w-full overflow-visible" viewBox="0 0 280 120">
                        <line x1="28" y1="14" x2="272" y2="14" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="28" y1="36" x2="272" y2="36" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="28" y1="58" x2="272" y2="58" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="28" y1="80" x2="272" y2="80" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="28" y1="102" x2="272" y2="102" stroke="#cbd5e1"
                            stroke-width="1" />

                        <text x="22" y="17" text-anchor="end" font-size="8" fill="#64748b">4 jt</text>
                        <text x="22" y="39" text-anchor="end" font-size="8" fill="#64748b">3 jt</text>
                        <text x="22" y="61" text-anchor="end" font-size="8" fill="#64748b">2 jt</text>
                        <text x="22" y="83" text-anchor="end" font-size="8" fill="#64748b">1 jt</text>
                        <text x="22" y="104" text-anchor="end" font-size="8" fill="#64748b">0</text>

                        <polyline fill="none" stroke="#065f32" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round" points="32,78 72,70 112,56 152,63 192,33 232,61 268,43" />

                        @foreach ($revenueTrend as $pt)
                            @php
                                $coords = [
                                    0 => ['x' => 32, 'y' => 78],
                                    1 => ['x' => 72, 'y' => 70],
                                    2 => ['x' => 112, 'y' => 56],
                                    3 => ['x' => 152, 'y' => 63],
                                    4 => ['x' => 192, 'y' => 33],
                                    5 => ['x' => 232, 'y' => 61],
                                    6 => ['x' => 268, 'y' => 43],
                                ];
                                $c = $coords[$loop->index];
                            @endphp
                            <circle cx="{{ $c['x'] }}" cy="{{ $c['y'] }}" r="3.5" fill="#065f32"
                                class="vr-trend-point cursor-pointer" data-day="{{ $pt['day'] }}"
                                data-amount="{{ $pt['amount'] }}" />
                            <text x="{{ $c['x'] }}" y="114" text-anchor="middle" font-size="7.5"
                                fill="#64748b">{{ $pt['day'] }}</text>
                        @endforeach
                    </svg>
                </div>
            </div>
        </div>

        {{-- 5. Sub-tab Detail & Export + Tabel --}}
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="subtab-detail-vendor"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-[#065f32] px-4 py-2 text-xs font-extrabold text-white shadow-2xs transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9" />
                        </svg>
                        <span>Detail per Vendor</span>
                    </button>

                    <button type="button" id="subtab-detail-destinasi"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-2xs transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#062717] dark:text-emerald-100 dark:hover:bg-emerald-950/60">
                        <svg class="h-4 w-4 text-slate-500 dark:text-emerald-300" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                        </svg>
                        <span>Detail per Destinasi Gunung</span>
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" id="vr-export-excel-btn"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-emerald-600/40 bg-emerald-50/70 px-3 py-1.5 text-xs font-bold text-[#065f32] transition hover:bg-emerald-100 dark:border-emerald-700/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Export Excel</span>
                    </button>

                    <button type="button" id="vr-export-pdf-btn"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-rose-600/35 bg-rose-50/70 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-800/60 dark:bg-rose-950/50 dark:text-rose-300">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Export PDF</span>
                    </button>
                </div>
            </div>

            <div id="vr-split-container" class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
                {{-- Kolom Kiri: Tabel --}}
                <div id="vr-table-column"
                    class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs transition-all duration-200 xl:col-span-12 dark:border-emerald-700/40 dark:bg-[#062717]">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                            <thead id="vr-table-thead">
                                {{-- Dirender oleh JavaScript --}}
                            </thead>
                            <tbody id="vr-table-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                                {{-- Dirender oleh JavaScript --}}
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Kolom Kanan: Panel Detail --}}
                <div id="vr-detail-panel"
                    class="hidden overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs transition-all duration-200 xl:col-span-6 dark:border-emerald-700/40 dark:bg-[#062717]">
                    <div
                        class="flex items-center justify-between border-b border-slate-200/80 px-4 py-3 dark:border-emerald-800/60">
                        <div>
                            <div
                                class="text-[10px] font-bold tracking-wider text-emerald-700 uppercase dark:text-emerald-300">
                                Detail Data Terpilih
                            </div>
                            <h3 id="vr-detail-title" class="text-sm font-extrabold text-slate-900 dark:text-white">
                                -
                            </h3>
                        </div>
                        <button type="button" id="vr-detail-close-btn" title="Tutup Detail" aria-label="Tutup Detail"
                            class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-emerald-900/60 dark:hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div id="vr-detail-body" class="space-y-3 p-4 text-xs text-slate-700 dark:text-emerald-100">
                        {{-- Dirender oleh JavaScript --}}
                    </div>
                </div>
            </div>
        </div>
    </div>


@push('scripts')
<script>
(() => {
    const rawVendors = @json($vendorDetails ?? []);
    const rawDestinations = @json($destinationDetails ?? []);

    const vendorDetails = Array.isArray(rawVendors) ? rawVendors : Object.values(rawVendors || {});
    const destinationDetails = Array.isArray(rawDestinations) ? rawDestinations : Object.values(rawDestinations || {});

    let activeSubTab = 'vendor';
    let currentRows = [];
    let isDetailOpen = false;
    let selectedRowIndex = null;

    const vendorFilter = document.getElementById('vr-vendor-filter');
    const destinationFilter = document.getElementById('vr-destination-filter');
    const serviceFilter = document.getElementById('vr-service-filter');
    const tableColumn = document.getElementById('vr-table-column');
    const detailPanel = document.getElementById('vr-detail-panel');
    const detailTitle = document.getElementById('vr-detail-title');
    const detailBody = document.getElementById('vr-detail-body');
    const closeDetailBtn = document.getElementById('vr-detail-close-btn');
    const thead = document.getElementById('vr-table-thead');
    const tbody = document.getElementById('vr-table-tbody');
    const toastEl = document.getElementById('vendor-report-toast');
    const toastMsg = document.getElementById('vendor-report-toast-msg');

    const subtabVendorBtn = document.getElementById('subtab-detail-vendor');
    const subtabDestBtn = document.getElementById('subtab-detail-destinasi');

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('vendor-report-toast-close')?.addEventListener('click', () => {
        toastEl?.classList.add('hidden');
        toastEl?.classList.remove('flex');
    });

    const syncLayout = () => {
        if (!tableColumn || !detailPanel) return;

        if (isDetailOpen) {
            tableColumn.classList.remove('xl:col-span-12');
            tableColumn.classList.add('xl:col-span-6');
            detailPanel.classList.remove('hidden');
            detailPanel.classList.add('xl:col-span-6');
        } else {
            detailPanel.classList.add('hidden');
            detailPanel.classList.remove('xl:col-span-6');
            tableColumn.classList.remove('xl:col-span-6');
            tableColumn.classList.add('xl:col-span-12');
        }
    };

    const renderDetailPanel = (item) => {
        if (!item || !detailTitle || !detailBody) return;

        const isVendor = activeSubTab === 'vendor';
        detailTitle.textContent = isVendor ? (item.name ?? '-') : (item.destination ?? '-');

        detailBody.innerHTML = isVendor
            ? `
                <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-50 p-3 dark:bg-[#041d11]">
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Kontak:</span> <strong class="font-bold">${item.phone ?? '-'}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Destinasi:</span> <strong class="font-bold">${item.destination ?? '-'}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Total Transaksi:</span> <strong class="font-bold">${item.transactions ?? 0}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Total Peserta:</span> <strong class="font-bold">${item.participants ?? 0}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Pendapatan:</span> <strong class="font-extrabold text-[#065f32] dark:text-emerald-300">${item.revenue ?? '-'}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Layanan Terbanyak:</span> <strong class="font-bold">${item.top_service ?? '-'}</strong></div>
                </div>
                <div class="rounded-lg border border-slate-100 p-3 dark:border-emerald-800/50">
                    <div class="mb-1 text-[11px] font-bold text-slate-500 dark:text-emerald-300/75">Catatan</div>
                    <p class="leading-relaxed text-slate-700 dark:text-emerald-100">${item.note || 'Tidak ada catatan tambahan.'}</p>
                </div>
            `
            : `
                <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-50 p-3 dark:bg-[#041d11]">
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Destinasi:</span> <strong class="font-bold">${item.destination ?? '-'}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Vendor Aktif:</span> <strong class="font-bold">${item.active_vendors ?? 0}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Total Transaksi:</span> <strong class="font-bold">${item.transactions ?? 0}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Total Peserta:</span> <strong class="font-bold">${item.participants ?? 0}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Pendapatan:</span> <strong class="font-extrabold text-[#065f32] dark:text-emerald-300">${item.revenue ?? '-'}</strong></div>
                    <div><span class="text-slate-500 dark:text-emerald-300/70">Layanan Terbanyak:</span> <strong class="font-bold">${item.top_service ?? '-'}</strong></div>
                </div>
                <div class="rounded-lg border border-slate-100 p-3 dark:border-emerald-800/50">
                    <div class="mb-1 text-[11px] font-bold text-slate-500 dark:text-emerald-300/75">Catatan</div>
                    <p class="leading-relaxed text-slate-700 dark:text-emerald-100">${item.note || 'Tidak ada catatan tambahan.'}</p>
                </div>
            `;
    };

    const syncSubtabStyles = () => {
        const activeCls = 'inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-[#065f32] px-4 py-2 text-xs font-extrabold text-white shadow-2xs transition';
        const inactiveCls = 'inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-2xs transition hover:bg-slate-50 dark:border-emerald-700/60 dark:bg-[#062717] dark:text-emerald-100 dark:hover:bg-emerald-950/60';

        if (subtabVendorBtn) subtabVendorBtn.className = activeSubTab === 'vendor' ? activeCls : inactiveCls;
        if (subtabDestBtn) subtabDestBtn.className = activeSubTab === 'destination' ? activeCls : inactiveCls;
    };

    const eyeBtnHtml = (idx) => `
        <button type="button" data-row-idx="${idx}" class="vr-inspect-btn inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-emerald-100 hover:text-[#065f32] dark:text-emerald-300/75 dark:hover:bg-emerald-900/60" title="Lihat detail">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </button>
    `;

    const renderTable = () => {
        if (!thead || !tbody) return;

        const vVal = vendorFilter?.value || '';
        const dVal = destinationFilter?.value || '';
        const sVal = serviceFilter?.value || '';

        if (activeSubTab === 'vendor') {
            thead.innerHTML = `
                <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                    <th class="w-12 px-3 py-3 text-center">No.</th>
                    <th class="px-3 py-3">Nama Vendor</th>
                    <th class="px-3 py-3">Kontak</th>
                    <th class="px-3 py-3">Destinasi Dilayani</th>
                    <th class="px-3 py-3 text-center">Total Transaksi</th>
                    <th class="px-3 py-3 text-center">Total Peserta</th>
                    <th class="px-3 py-3">Pendapatan</th>
                    <th class="px-3 py-3">Layanan Terbanyak</th>
                    <th class="px-3 py-3 text-center">Aksi</th>
                </tr>
            `;

            currentRows = vendorDetails.filter((item) => {
                if (!item) return false;
                const mV = !vVal || item.name === vVal;
                const mD = !dVal || item.destination === dVal;
                const mS = !sVal || item.top_service === sVal;
                return mV && mD && mS;
            });

            tbody.innerHTML = currentRows.map((item, idx) => {
                const activeRowCls = isDetailOpen && selectedRowIndex === idx
                    ? 'bg-[#e8f5ee] dark:bg-emerald-900/50'
                    : 'hover:bg-slate-50/80 dark:hover:bg-emerald-950/40';

                return `
                    <tr class="transition ${activeRowCls}">
                        <td class="px-3 py-3 text-center font-medium text-slate-600 dark:text-emerald-200/75">${idx + 1}</td>
                        <td class="px-3 py-3 font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.name ?? '-'}</td>
                        <td class="px-3 py-3 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                                <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>${item.phone ?? '-'}</span>
                            </div>
                        </td>
                        <td class="px-3 py-3 font-medium whitespace-nowrap text-slate-700 dark:text-emerald-100">${item.destination ?? '-'}</td>
                        <td class="px-3 py-3 text-center font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.transactions ?? 0}</td>
                        <td class="px-3 py-3 text-center font-bold whitespace-nowrap text-slate-800 dark:text-white">${item.participants ?? 0}</td>
                        <td class="px-3 py-3 font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.revenue ?? '-'}</td>
                        <td class="px-3 py-3 font-semibold whitespace-nowrap text-slate-700 dark:text-emerald-100">${item.top_service ?? '-'}</td>
                        <td class="px-3 py-3 text-center whitespace-nowrap">${eyeBtnHtml(idx)}</td>
                    </tr>
                `;
            }).join('');
        } else {
            thead.innerHTML = `
                <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                    <th class="w-12 px-3 py-3 text-center">No.</th>
                    <th class="px-3 py-3">Destinasi Gunung</th>
                    <th class="px-3 py-3">Vendor Aktif</th>
                    <th class="px-3 py-3 text-center">Total Transaksi</th>
                    <th class="px-3 py-3 text-center">Total Peserta</th>
                    <th class="px-3 py-3">Pendapatan</th>
                    <th class="px-3 py-3">Layanan Terbanyak</th>
                    <th class="px-3 py-3 text-center">Aksi</th>
                </tr>
            `;

            currentRows = destinationDetails.filter((item) => {
                if (!item) return false;
                const mD = !dVal || item.destination === dVal;
                const mS = !sVal || item.top_service === sVal;
                return mD && mS;
            });

            tbody.innerHTML = currentRows.map((item, idx) => {
                const activeRowCls = isDetailOpen && selectedRowIndex === idx
                    ? 'bg-[#e8f5ee] dark:bg-emerald-900/50'
                    : 'hover:bg-slate-50/80 dark:hover:bg-emerald-950/40';

                return `
                    <tr class="transition ${activeRowCls}">
                        <td class="px-3 py-3 text-center font-medium text-slate-600 dark:text-emerald-200/75">${idx + 1}</td>
                        <td class="px-3 py-3 font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.destination ?? '-'}</td>
                        <td class="px-3 py-3 font-semibold whitespace-nowrap text-slate-700 dark:text-emerald-100">${item.active_vendors ?? 0}</td>
                        <td class="px-3 py-3 text-center font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.transactions ?? 0}</td>
                        <td class="px-3 py-3 text-center font-bold whitespace-nowrap text-slate-800 dark:text-white">${item.participants ?? 0}</td>
                        <td class="px-3 py-3 font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.revenue ?? '-'}</td>
                        <td class="px-3 py-3 font-semibold whitespace-nowrap text-slate-700 dark:text-emerald-100">${item.top_service ?? '-'}</td>
                        <td class="px-3 py-3 text-center whitespace-nowrap">${eyeBtnHtml(idx)}</td>
                    </tr>
                `;
            }).join('');
        }

        if (isDetailOpen && selectedRowIndex !== null && currentRows[selectedRowIndex]) {
            renderDetailPanel(currentRows[selectedRowIndex]);
        }
    };

    closeDetailBtn?.addEventListener('click', () => {
        isDetailOpen = false;
        selectedRowIndex = null;
        syncLayout();
        renderTable();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('.vr-inspect-btn');
        if (!btn) return;
        const idx = Number(btn.dataset.rowIdx);
        const item = currentRows[idx];
        if (!item) return;

        selectedRowIndex = idx;
        isDetailOpen = true;
        syncLayout();
        renderDetailPanel(item);
        renderTable();
    });

    subtabVendorBtn?.addEventListener('click', () => {
        activeSubTab = 'vendor';
        selectedRowIndex = null;
        syncSubtabStyles();
        renderTable();
    });

    subtabDestBtn?.addEventListener('click', () => {
        activeSubTab = 'destination';
        selectedRowIndex = null;
        syncSubtabStyles();
        renderTable();
    });

    document.getElementById('vr-apply-filter-btn')?.addEventListener('click', () => {
        renderTable();
        showToast('Filter Laporan Vendor & Destinasi diterapkan.');
    });

    document.querySelectorAll('.vr-trend-point').forEach((pt) => {
        pt.addEventListener('click', () => {
            document.getElementById('vr-tooltip-day').textContent = pt.dataset.day;
            document.getElementById('vr-tooltip-val').textContent = `• ${pt.dataset.amount}`;
        });
    });

    document.getElementById('vr-export-excel-btn')?.addEventListener('click', () => {
        showToast('Laporan Vendor & Destinasi disiapkan untuk diunduh dalam format Excel.');
    });

    document.getElementById('vr-export-pdf-btn')?.addEventListener('click', () => {
        showToast('Laporan Vendor & Destinasi disiapkan untuk diunduh dalam format PDF.');
    });

    document.getElementById('tab-laporan-hikemate')?.addEventListener('click', () => {
        showToast('Beralih ke tab Laporan HikeMate.');
    });

    syncSubtabStyles();
    syncLayout();
    renderTable();
})();
</script>
@endpush


@endsection