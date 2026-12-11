@extends('admin.layouts.app')
{{-- 
@section('title', 'Laporan HikeMate')
@section('subtitle', 'Rekapitulasi transaksi, pendapatan, dan performa penyewaan internal.')
@section('icon', 'report') --}}

@section('header_title', 'Laporan HikeMate')
@section('header_subtitle', 'Rekapitulasi transaksi, pendapatan, dan performa penyewaan internal.')
@section('header_icon', 'report')

@section('content')
    @php
        $summaryCards = [
            [
                'id' => 'stat-total-transactions',
                'label' => 'Total Transaksi',
                'value' => '56',
                'delta' => '↑ +12% dari periode sebelumnya',
                'icon' => 'cart',
                'card_bg' => 'bg-emerald-50/65 border-emerald-200/80 dark:bg-emerald-950/45 dark:border-emerald-800/50',
                'icon_bg' => 'bg-emerald-100/90 text-[#065f32] dark:bg-emerald-900/70 dark:text-emerald-300',
            ],
            [
                'id' => 'stat-total-participants',
                'label' => 'Total Peserta',
                'value' => '124 Orang',
                'delta' => '↑ +18% dari periode sebelumnya',
                'icon' => 'users',
                'card_bg' => 'bg-sky-50/70 border-sky-200/80 dark:bg-sky-950/35 dark:border-sky-800/50',
                'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
            ],
            [
                'id' => 'stat-total-revenue',
                'label' => 'Total Pendapatan',
                'value' => 'Rp 18.750.000',
                'delta' => '↑ +21% dari periode sebelumnya',
                'icon' => 'coins',
                'card_bg' => 'bg-amber-50/75 border-amber-200/80 dark:bg-amber-950/35 dark:border-amber-800/50',
                'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
            ],
            [
                'id' => 'stat-avg-transaction',
                'label' => 'Rata-rata Transaksi',
                'value' => 'Rp 334.821',
                'delta' => '↑ +8% dari periode sebelumnya',
                'icon' => 'tag',
                'card_bg' => 'bg-purple-50/65 border-purple-200/80 dark:bg-purple-950/35 dark:border-purple-800/50',
                'icon_bg' => 'bg-purple-100/90 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
            ],
        ];

        $dailyTrend = [
            ['day' => '1 Nov', 'count' => 3],
            ['day' => '5 Nov', 'count' => 6],
            ['day' => '10 Nov', 'count' => 5],
            ['day' => '15 Nov', 'count' => 9],
            ['day' => '20 Nov', 'count' => 12],
            ['day' => '25 Nov', 'count' => 4],
            ['day' => '30 Nov', 'count' => 9],
        ];

        $serviceDistribution = [
            [
                'label' => 'Penyewaan Alat',
                'count' => 28,
                'pct' => '50,0%',
                'color' => '#065f32',
                'dot' => 'bg-[#065f32]',
            ],
            [
                'label' => 'Jasa Porter',
                'count' => 10,
                'pct' => '17,9%',
                'color' => '#10b981',
                'dot' => 'bg-emerald-500',
            ],
            ['label' => 'Open Trip', 'count' => 12, 'pct' => '21,4%', 'color' => '#f59e0b', 'dot' => 'bg-amber-500'],
            ['label' => 'Rombongan', 'count' => 6, 'pct' => '10,7%', 'color' => '#2563eb', 'dot' => 'bg-blue-600'],
        ];

        $topMountains = [
            ['name' => 'Rinjani', 'count' => 18, 'pct' => 100],
            ['name' => 'Semeru', 'count' => 12, 'pct' => 67],
            ['name' => 'Merbabu', 'count' => 8, 'pct' => 44],
            ['name' => 'Gede Pangrango', 'count' => 7, 'pct' => 39],
            ['name' => 'Prau', 'count' => 5, 'pct' => 28],
        ];

        $transactions = [
            [
                'id' => 1,
                'code' => 'HM-20261130-001',
                'date' => '30 Nov 2026',
                'customer' => 'Andi Pratama',
                'service' => 'Penyewaan Alat',
                'mountain' => 'Rinjani',
                'total' => 'Rp 450.000',
                'status' => 'Menunggu Konfirmasi',
                'note' => 'Sewa tenda dome 4P, carrier 60L, dan matras.',
            ],
            [
                'id' => 2,
                'code' => 'HM-20261130-002',
                'date' => '30 Nov 2026',
                'customer' => 'Siti Rahma',
                'service' => 'Jasa Porter',
                'mountain' => 'Semeru',
                'total' => 'Rp 350.000',
                'status' => 'Diproses',
                'note' => 'Jasa porter 2 hari jalur Ranu Pane – Ranu Kumbolo.',
            ],
            [
                'id' => 3,
                'code' => 'HM-20261129-015',
                'date' => '29 Nov 2026',
                'customer' => 'Budi Santoso',
                'service' => 'Open Trip',
                'mountain' => 'Merbabu',
                'total' => 'Rp 1.500.000',
                'status' => 'Selesai',
                'note' => 'Paket open trip Merbabu via Selo (2 peserta).',
            ],
            [
                'id' => 4,
                'code' => 'HM-20261129-014',
                'date' => '29 Nov 2026',
                'customer' => 'Deni Irawan',
                'service' => 'Penyewaan Alat',
                'mountain' => 'Gede Pangrango',
                'total' => 'Rp 2.800.000',
                'status' => 'Selesai',
                'note' => 'Penyewaan paket perlengkapan rombongan 5 hari.',
            ],
            [
                'id' => 5,
                'code' => 'HM-20261129-013',
                'date' => '29 Nov 2026',
                'customer' => 'Putri Lestari',
                'service' => 'Rombongan',
                'mountain' => 'Prau',
                'total' => 'Rp 300.000',
                'status' => 'Selesai',
                'note' => 'Registrasi rombongan pendakian Prau.',
            ],
        ];
    @endphp

    <div
        class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
      

        {{-- Banner Feedback --}}
        <div id="report-toast"
            class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
            <span id="report-toast-msg"></span>
            <button type="button" id="report-toast-close"
                class="cursor-pointer font-bold text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
        </div>

        {{-- 2. Info Banner + Baris Filter --}}
        <div
            class="space-y-3 rounded-xl border border-slate-200/90 bg-white p-3.5 shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
            <div
                class="flex items-center gap-2 rounded-lg border border-sky-200/80 bg-sky-50/70 px-3 py-2 text-xs font-medium text-sky-900 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-200">
                <svg class="h-4 w-4 shrink-0 text-sky-600 dark:text-sky-300" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8h.01M12 11v5" />
                </svg>
                <span>Laporan menyeluruh operasional HikeMate, meliputi transaksi, penyewaan, open trip, pendapatan, dan
                    performa layanan.</span>
            </div>

            <div class="grid grid-cols-1 items-end gap-3 md:grid-cols-12">
                <div class="md:col-span-3">
                    <label for="report-period-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Tanggal Laporan
                    </label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 z-10 h-3.5 w-3.5 -translate-y-1/2 text-slate-500 dark:text-emerald-300/75"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <input type="date" id="report-period-filter"
                            class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:[&::-webkit-calendar-picker-indicator]:invert">
                    </div>
                </div>

                <div class="md:col-span-4">
                    <label for="report-service-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Jenis Layanan
                    </label>
                    <select id="report-service-filter"
                        class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        <option value="" selected>Semua Layanan</option>
                        <option value="Penyewaan Alat">Penyewaan Alat</option>
                        <option value="Jasa Porter">Jasa Porter</option>
                        <option value="Open Trip">Open Trip</option>
                        <option value="Rombongan">Rombongan</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="report-status-filter"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-200/85">
                        Status Transaksi
                    </label>
                    <select id="report-status-filter"
                        class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        <option value="" selected>Semua Status</option>
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button type="button" id="apply-report-filter-btn"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-[#065f32] px-3 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054c28]">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- 3. Baris 4 Kartu Ringkasan --}}
        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($summaryCards as $card)
                <div
                    class="flex items-center gap-3.5 rounded-xl border px-4 py-3.5 shadow-2xs transition {{ $card['card_bg'] }}">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_bg'] }}">
                        @if ($card['icon'] === 'cart')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="9" cy="20" r="1.5" />
                                <circle cx="18" cy="20" r="1.5" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4h2l2.4 11.2a2 2 0 002 1.6h8.8a2 2 0 002-1.5L22 7H6" />
                            </svg>
                        @elseif ($card['icon'] === 'users')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        @elseif ($card['icon'] === 'coins')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <ellipse cx="12" cy="6" rx="7" ry="3" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 6v6c0 1.66 3.13 3 7 3s7-1.34 7-3V6M5 12v6c0 1.66 3.13 3 7 3s7-1.34 7-3v-6" />
                            </svg>
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M7 7h.01M3 11l8.586-8.586a2 2 0 012.828 0l5.172 5.172a2 2 0 010 2.828L11 20l-8-9z" />
                            </svg>
                        @endif
                    </div>

                    <div>
                        <div class="text-xs font-semibold text-slate-600 dark:text-emerald-200/80">
                            {{ $card['label'] }}
                        </div>
                        <div id="{{ $card['id'] }}"
                            class="mt-0.5 text-2xl font-extrabold leading-tight tracking-tight text-slate-900 dark:text-white">
                            {{ $card['value'] }}
                        </div>
                        <div class="mt-0.5 text-[11px] font-bold text-[#065f32] dark:text-emerald-300">
                            {{ $card['delta'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 4. Baris 3 Panel Analitik: Tren Harian, Distribusi Layanan, Top 5 Gunung --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            {{-- Tren Transaksi Harian --}}
            <div
                class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs lg:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
                <h2 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">Tren Transaksi Harian</h2>

                <div
                    class="relative rounded-lg border border-slate-100 bg-slate-50/40 p-2 dark:border-emerald-800/40 dark:bg-[#041d11]/60">
                    <div id="daily-trend-tooltip"
                        class="mb-1 inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] shadow-xs dark:border-emerald-700/60 dark:bg-[#062717]">
                        <span class="font-bold text-slate-800 dark:text-white" id="trend-tooltip-day">20 Nov</span>
                        <span class="font-bold text-[#065f32] dark:text-emerald-300" id="trend-tooltip-val">• 12
                            Transaksi</span>
                    </div>

                    <svg id="daily-trend-svg" class="h-36 w-full overflow-visible" viewBox="0 0 280 120">
                        <line x1="24" y1="14" x2="272" y2="14" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="24" y1="44" x2="272" y2="44" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="24" y1="74" x2="272" y2="74" stroke="#e2e8f0"
                            stroke-dasharray="3 3" stroke-width="1" />
                        <line x1="24" y1="102" x2="272" y2="102" stroke="#cbd5e1"
                            stroke-width="1" />

                        <text x="16" y="17" text-anchor="end" font-size="8" fill="#64748b">20</text>
                        <text x="16" y="47" text-anchor="end" font-size="8" fill="#64748b">15</text>
                        <text x="16" y="77" text-anchor="end" font-size="8" fill="#64748b">10</text>
                        <text x="16" y="104" text-anchor="end" font-size="8" fill="#64748b">0</text>

                        <polyline fill="none" stroke="#065f32" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round" points="28,86 68,68 108,74 148,50 188,34 228,80 268,50" />

                        @foreach ($dailyTrend as $pt)
                            @php
                                $coords = [
                                    0 => ['x' => 28, 'y' => 86],
                                    1 => ['x' => 68, 'y' => 68],
                                    2 => ['x' => 108, 'y' => 74],
                                    3 => ['x' => 148, 'y' => 50],
                                    4 => ['x' => 188, 'y' => 34],
                                    5 => ['x' => 228, 'y' => 80],
                                    6 => ['x' => 268, 'y' => 50],
                                ];
                                $c = $coords[$loop->index];
                            @endphp
                            <circle cx="{{ $c['x'] }}" cy="{{ $c['y'] }}" r="3.5" fill="#065f32"
                                class="trend-point cursor-pointer" data-day="{{ $pt['day'] }}"
                                data-count="{{ $pt['count'] }}" />
                            <text x="{{ $c['x'] }}" y="114" text-anchor="middle" font-size="7.5"
                                fill="#64748b">{{ $pt['day'] }}</text>
                        @endforeach
                    </svg>
                </div>
            </div>

            {{-- Distribusi Jenis Layanan --}}
            <div
                class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs lg:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
                <h2 class="mb-3 text-sm font-extrabold text-slate-900 dark:text-white">Distribusi Jenis Layanan</h2>

                <div class="flex items-center gap-4">
                    <div class="relative flex h-32 w-32 shrink-0 items-center justify-center">
                        <svg class="h-full w-full -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#065f32"
                                stroke-width="18" stroke-dasharray="131.9 263.9" stroke-dashoffset="0" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#10b981"
                                stroke-width="18" stroke-dasharray="47.2 263.9" stroke-dashoffset="-131.9" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#f59e0b"
                                stroke-width="18" stroke-dasharray="56.5 263.9" stroke-dashoffset="-179.1" />
                            <circle cx="60" cy="60" r="42" fill="none" stroke="#2563eb"
                                stroke-width="18" stroke-dasharray="28.3 263.9" stroke-dashoffset="-235.6" />
                        </svg>
                        <div
                            class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-base font-extrabold leading-none text-slate-900 dark:text-white">56</span>
                            <span
                                class="mt-0.5 text-[10px] font-semibold text-slate-500 dark:text-emerald-200/75">Transaksi</span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-2 text-xs">
                        @foreach ($serviceDistribution as $item)
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-xs {{ $item['dot'] }}"></span>
                                    <span>{{ $item['label'] }}</span>
                                </div>
                                <div class="font-bold whitespace-nowrap text-slate-900 dark:text-white">
                                    {{ $item['count'] }} <span
                                        class="font-medium text-slate-500 dark:text-emerald-200/70">({{ $item['pct'] }})</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Transaksi per Gunung (Top 5) --}}
            <div
                class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs lg:col-span-4 dark:border-emerald-700/40 dark:bg-[#062717]">
                <div class="mb-3 flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-slate-700 dark:text-emerald-300" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                    </svg>
                    <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Transaksi per Gunung (Top 5)</h2>
                </div>

                <div class="space-y-2.5 text-xs">
                    @foreach ($topMountains as $mtn)
                        <div class="grid grid-cols-12 items-center gap-2">
                            <div
                                class="col-span-4 flex items-center gap-1.5 font-semibold text-slate-700 dark:text-emerald-100">
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-emerald-300/75" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 19l6.5-11 4.5 7 3-4.5L21 19H3z" />
                                </svg>
                                <span class="truncate">{{ $mtn['name'] }}</span>
                            </div>
                            <div class="col-span-6">
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-emerald-950/70">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $mtn['pct'] }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-2 text-right font-extrabold text-slate-900 dark:text-white">
                                {{ $mtn['count'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 5. Tabel Detail Transaksi --}}
        <div
            class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
            <div
                class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-3 dark:border-emerald-800/50">
                <h2 id="detail-transactions-heading" class="text-sm font-extrabold text-slate-900 dark:text-white">
                    Detail Transaksi (56 Data)
                </h2>

                <div class="flex items-center gap-2">
                    <button type="button" id="export-excel-btn"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-emerald-600/40 bg-emerald-50/70 px-3 py-1.5 text-xs font-bold text-[#065f32] transition hover:bg-emerald-100 dark:border-emerald-700/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Export Excel</span>
                    </button>

                    <button type="button" id="export-pdf-btn"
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

           <div id="tx-split-container" class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
    {{-- Kolom Kiri: Tabel Transaksi --}}
    <div id="tx-table-column" class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs transition-all duration-200 xl:col-span-12 dark:border-emerald-700/40 dark:bg-[#062717]">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                        <th class="w-12 px-3 py-3 text-center">No.</th>
                        <th class="px-3 py-3">No. Transaksi</th>
                        <th class="px-3 py-3">Tanggal</th>
                        <th class="px-3 py-3">Nama Pelanggan</th>
                        <th class="px-3 py-3">Layanan</th>
                        <th class="px-3 py-3">Gunung / Destinasi</th>
                        <th class="px-3 py-3">Total</th>
                        <th class="px-3 py-3 text-center">Status</th>
                        <th class="px-3 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="report-transactions-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                    {{-- Dirender oleh JavaScript --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kolom Kanan: Panel Detail Transaksi --}}
    <div id="tx-detail-panel" class="hidden overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs transition-all duration-200 xl:col-span-6 dark:border-emerald-700/40 dark:bg-[#062717]">
        <div class="flex items-center justify-between border-b border-slate-200/80 px-4 py-3 dark:border-emerald-800/60">
            <div>
                <div class="text-[10px] font-bold tracking-wider text-emerald-700 uppercase dark:text-emerald-300">
                    Detail Transaksi Terpilih
                </div>
                <h3 id="tx-detail-code" class="text-sm font-extrabold text-slate-900 dark:text-white">
                    -
                </h3>
            </div>
            <button
                type="button"
                id="tx-detail-close-btn"
                title="Tutup Detail"
                aria-label="Tutup Detail"
                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-emerald-900/60 dark:hover:text-white"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="tx-detail-body" class="space-y-3 p-4 text-xs text-slate-700 dark:text-emerald-100">
            {{-- Dirender oleh JavaScript --}}
        </div>
    </div>
</div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(() => {
    const rawTransactions = @json($transactions ?? []);
    const transactions = Array.isArray(rawTransactions)
        ? rawTransactions
        : Object.values(rawTransactions || {});

    const periodFilter = document.getElementById('report-period-filter');
    const serviceFilter = document.getElementById('report-service-filter');
    const statusFilter = document.getElementById('report-status-filter');
    const tableColumn = document.getElementById('tx-table-column');
    const detailPanel = document.getElementById('tx-detail-panel');
    const detailCodeEl = document.getElementById('tx-detail-code');
    const detailBodyEl = document.getElementById('tx-detail-body');
    const closeDetailBtn = document.getElementById('tx-detail-close-btn');
    const tbody = document.getElementById('report-transactions-tbody');
    const heading = document.getElementById('detail-transactions-heading');
    const toastEl = document.getElementById('report-toast');
    const toastMsg = document.getElementById('report-toast-msg');

    let isDetailOpen = false;
    let currentFiltered = [];
    let selectedTxIndex = null;

    if (periodFilter && periodFilter.dataset.keepDefault !== 'true') {
        periodFilter.value = '';
    }

    const monthMap = {
        jan: '01', feb: '02', mar: '03', apr: '04', mei: '05', may: '05',
        jun: '06', jul: '07', agu: '08', aug: '08', sep: '09',
        okt: '10', oct: '10', nov: '11', des: '12', dec: '12',
    };

    const getRawDate = (item) => item?.date ?? item?.tanggal ?? item?.created_at ?? item?.start_date ?? '';

    const normalizeToIsoDate = (val) => {
        if (!val) return '';
        const str = String(val).trim();

        const isoMatch = str.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (isoMatch) return `${isoMatch[1]}-${isoMatch[2]}-${isoMatch[3]}`;

        const dmyMatch = str.match(/^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/);
        if (dmyMatch) {
            return `${dmyMatch[3]}-${dmyMatch[2].padStart(2, '0')}-${dmyMatch[1].padStart(2, '0')}`;
        }

        const indoMatch = str.match(/^(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/);
        if (indoMatch) {
            const mm = monthMap[indoMatch[2].slice(0, 3).toLowerCase()];
            if (mm) return `${indoMatch[3]}-${mm}-${indoMatch[1].padStart(2, '0')}`;
        }

        return '';
    };

    const showToast = (msg) => {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
    };

    document.getElementById('report-toast-close')?.addEventListener('click', () => {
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

    const renderStatusBadge = (status) => {
        if (status === 'Menunggu Konfirmasi') {
            return `<span class="inline-flex items-center rounded-md bg-amber-100/90 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-950/70 dark:text-amber-300">Menunggu Konfirmasi</span>`;
        }
        if (status === 'Diproses') {
            return `<span class="inline-flex items-center rounded-md bg-sky-100/90 px-2.5 py-0.5 text-[11px] font-bold text-sky-700 dark:bg-sky-950/70 dark:text-sky-300">Diproses</span>`;
        }
        return `<span class="inline-flex items-center rounded-md bg-emerald-100/90 px-2.5 py-0.5 text-[11px] font-bold text-[#065f32] dark:bg-emerald-950/70 dark:text-emerald-300">Selesai</span>`;
    };

    const renderDetailPanel = (item) => {
        if (!item || !detailCodeEl || !detailBodyEl) return;

        detailCodeEl.textContent = item.code ?? '-';
        detailBodyEl.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-slate-500 dark:text-emerald-300/75">Status Transaksi</span>
                ${renderStatusBadge(item.status)}
            </div>
            <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-50 p-3 dark:bg-[#041d11]">
                <div><span class="text-slate-500 dark:text-emerald-300/70">Tanggal:</span> <strong class="font-bold">${getRawDate(item) || '-'}</strong></div>
                <div><span class="text-slate-500 dark:text-emerald-300/70">Pelanggan:</span> <strong class="font-bold">${item.customer ?? '-'}</strong></div>
                <div><span class="text-slate-500 dark:text-emerald-300/70">Layanan:</span> <strong class="font-bold">${item.service ?? '-'}</strong></div>
                <div><span class="text-slate-500 dark:text-emerald-300/70">Gunung:</span> <strong class="font-bold">${item.mountain ?? '-'}</strong></div>
                <div class="col-span-2"><span class="text-slate-500 dark:text-emerald-300/70">Total:</span> <strong class="text-sm font-extrabold text-[#065f32] dark:text-emerald-300">${item.total ?? '-'}</strong></div>
            </div>
            <div class="rounded-lg border border-slate-100 p-3 dark:border-emerald-800/50">
                <div class="mb-1 text-[11px] font-bold text-slate-500 dark:text-emerald-300/75">Catatan</div>
                <p class="leading-relaxed text-slate-700 dark:text-emerald-100">${item.note || 'Tidak ada catatan transaksi.'}</p>
            </div>
        `;
    };

    const renderRows = () => {
        if (!tbody) return;

        const selectedDate = (periodFilter?.value || '').trim();
        const svc = serviceFilter?.value || '';
        const st = statusFilter?.value || '';

        currentFiltered = transactions.filter((item) => {
            if (!item) return false;

            const rawItemDate = getRawDate(item);
            const itemIsoDate = normalizeToIsoDate(rawItemDate);

            const matchDate = !selectedDate
                || (itemIsoDate && itemIsoDate === selectedDate)
                || String(rawItemDate).toLowerCase().includes(selectedDate.toLowerCase());

            const matchSvc = !svc || item.service === svc;
            const matchSt = !st || item.status === st;

            return matchDate && matchSvc && matchSt;
        });

        const isUnfiltered = !selectedDate && !svc && !st;
        if (heading) {
            heading.textContent = isUnfiltered
                ? `Detail Transaksi (${transactions.length} Data)`
                : `Detail Transaksi (${currentFiltered.length} Data Ditampilkan)`;
        }

        if (!currentFiltered.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="px-4 py-7 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada transaksi yang cocok dengan filter yang dipilih.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = currentFiltered.map((item, idx) => {
            const displayDate = getRawDate(item) || '-';
            const activeRowCls = isDetailOpen && selectedTxIndex === idx
                ? 'bg-[#e8f5ee] dark:bg-emerald-900/50'
                : 'hover:bg-slate-50/80 dark:hover:bg-emerald-950/40';

            return `
                <tr class="transition ${activeRowCls}">
                    <td class="px-3 py-3 text-center font-medium text-slate-600 dark:text-emerald-200/75">${idx + 1}</td>
                    <td class="px-3 py-3 font-bold whitespace-nowrap text-slate-900 dark:text-white">${item.code ?? '-'}</td>
                    <td class="px-3 py-3 font-medium whitespace-nowrap text-slate-700 dark:text-emerald-100">${displayDate}</td>
                    <td class="px-3 py-3 font-semibold whitespace-nowrap text-slate-800 dark:text-white">${item.customer ?? '-'}</td>
                    <td class="px-3 py-3 font-medium whitespace-nowrap text-slate-700 dark:text-emerald-100">${item.service ?? '-'}</td>
                    <td class="px-3 py-3 font-medium whitespace-nowrap text-slate-700 dark:text-emerald-100">${item.mountain ?? '-'}</td>
                    <td class="px-3 py-3 font-extrabold whitespace-nowrap text-slate-900 dark:text-white">${item.total ?? '-'}</td>
                    <td class="px-3 py-3 text-center whitespace-nowrap">${renderStatusBadge(item.status)}</td>
                    <td class="px-3 py-3 text-center whitespace-nowrap">
                        <button type="button" data-tx-idx="${idx}" title="Lihat detail transaksi" class="inspect-tx-btn inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-emerald-100 hover:text-[#065f32] dark:text-emerald-300/75 dark:hover:bg-emerald-900/60">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        if (isDetailOpen && selectedTxIndex !== null && currentFiltered[selectedTxIndex]) {
            renderDetailPanel(currentFiltered[selectedTxIndex]);
        }
    };

    closeDetailBtn?.addEventListener('click', () => {
        isDetailOpen = false;
        selectedTxIndex = null;
        syncLayout();
        renderRows();
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('.inspect-tx-btn');
        if (!btn) return;
        const idx = Number(btn.dataset.txIdx);
        const item = currentFiltered[idx];
        if (!item) return;

        selectedTxIndex = idx;
        isDetailOpen = true;
        syncLayout();
        renderDetailPanel(item);
        renderRows();
    });

    document.getElementById('apply-report-filter-btn')?.addEventListener('click', () => {
        renderRows();
        showToast('Filter laporan HikeMate diterapkan.');
    });

    [periodFilter, serviceFilter, statusFilter].forEach((el) => {
        el?.addEventListener('change', () => {
            renderRows();
        });
    });

    document.querySelectorAll('.trend-point').forEach((pt) => {
        pt.addEventListener('click', () => {
            const dayEl = document.getElementById('trend-tooltip-day');
            const valEl = document.getElementById('trend-tooltip-val');
            if (dayEl) dayEl.textContent = pt.dataset.day;
            if (valEl) valEl.textContent = `• ${pt.dataset.count} Transaksi`;
        });
    });

    document.getElementById('export-excel-btn')?.addEventListener('click', () => {
        showToast('Laporan HikeMate disiapkan untuk diunduh dalam format Excel.');
    });

    document.getElementById('export-pdf-btn')?.addEventListener('click', () => {
        showToast('Laporan HikeMate disiapkan untuk diunduh dalam format PDF.');
    });

    document.getElementById('tab-laporan-vendor')?.addEventListener('click', () => {
        showToast('Beralih ke tab Laporan Vendor & Destinasi Gunung.');
    });

    syncLayout();
    renderRows();
})();
</script>
@endpush
