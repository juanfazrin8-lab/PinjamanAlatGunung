@extends('admin.layouts.app')

@section('header_title', 'Dashboard')
@section('header_subtitle', 'Ringkasan aktivitas penyewaan alat, vendor, dan operasional HikeMate.')
@section('header_icon', 'home')

@section('content')

@php
    $stats = [
        [
            'label' => 'Total Pesanan',
            'value' => '124',
            'badge' => '▲ +12%',
            'badge_class' => 'text-emerald-700 dark:text-emerald-300',
            'sub' => 'Dibanding bulan lalu',
            'card_bg' => 'bg-emerald-50/80 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60',
            'icon_bg' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300',
            'icon' => 'cart',
        ],
        [
            'label' => 'Menunggu Konfirmasi',
            'value' => '8',
            'badge' => null,
            'badge_class' => '',
            'sub' => null,
            'card_bg' => 'bg-amber-50/80 border-amber-200/80 dark:bg-amber-950/40 dark:border-amber-800/60',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
            'icon' => 'clock',
        ],
        [
            'label' => 'Sedang Diproses',
            'value' => '14',
            'badge' => null,
            'badge_class' => '',
            'sub' => null,
            'card_bg' => 'bg-sky-50/80 border-sky-200/80 dark:bg-sky-950/40 dark:border-sky-800/60',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
            'icon' => 'box',
        ],
        [
            'label' => 'Selesai',
            'value' => '98',
            'badge' => '▲ +10%',
            'badge_class' => 'text-emerald-700 dark:text-emerald-300',
            'sub' => null,
            'card_bg' => 'bg-teal-50/80 border-teal-200/80 dark:bg-teal-950/40 dark:border-teal-800/60',
            'icon_bg' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300',
            'icon' => 'check',
        ],
        [
            'label' => 'Dibatalkan',
            'value' => '4',
            'badge' => '▼ -20%',
            'badge_class' => 'text-rose-600 dark:text-rose-400',
            'sub' => null,
            'card_bg' => 'bg-rose-50/80 border-rose-200/80 dark:bg-rose-950/40 dark:border-rose-800/60',
            'icon_bg' => 'bg-rose-100 text-rose-600 dark:bg-rose-900/70 dark:text-rose-300',
            'icon' => 'cancel',
        ],
    ];

    $recentOrders = [
        [
            'code' => 'HM-20261130-001',
            'customer' => 'Andi Pratama',
            'service' => 'Alat Pendakian',
            'service_type' => 'gear',
            'date' => '10 – 12 Des 2026',
            'total' => 'Rp 450.000',
            'status' => 'Diproses',
            'status_class' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200',
        ],
        [
            'code' => 'HM-20261130-002',
            'customer' => 'Siti Rahma',
            'service' => 'Porter',
            'service_type' => 'porter',
            'date' => '25 Des 2026',
            'total' => 'Rp 350.000',
            'status' => 'Menunggu',
            'status_class' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/60 dark:text-sky-200',
        ],
        [
            'code' => 'HM-20261129-015',
            'customer' => 'Budi Santoso',
            'service' => 'Open Trip',
            'service_type' => 'trip',
            'date' => '25 – 28 Des 2026',
            'total' => 'Rp 1.500.000',
            'status' => 'Diproses',
            'status_class' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200',
        ],
        [
            'code' => 'HM-20261129-014',
            'customer' => 'Deni Irawan',
            'service' => 'Rombongan',
            'service_type' => 'group',
            'date' => '20 – 22 Des 2026',
            'total' => 'Rp 2.800.000',
            'status' => 'Selesai',
            'status_class' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200',
        ],
        [
            'code' => 'HM-20261129-013',
            'customer' => 'Putri Lestari',
            'service' => 'Alat Pendakian',
            'service_type' => 'gear',
            'date' => '11 – 13 Des 2026',
            'total' => 'Rp 300.000',
            'status' => 'Selesai',
            'status_class' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200',
        ],
    ];

    $composition = [
        [
            'label' => 'Alat Pendakian',
            'percent' => '56%',
            'count' => '(69)',
            'badge_bg' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300',
            'icon' => 'mountain',
        ],
        [
            'label' => 'Porter',
            'percent' => '16%',
            'count' => '(20)',
            'badge_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
            'icon' => 'porter',
        ],
        [
            'label' => 'Rombongan',
            'percent' => '10%',
            'count' => '(12)',
            'badge_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
            'icon' => 'group',
        ],
        [
            'label' => 'Open Trip',
            'percent' => '18%',
            'count' => '(23)',
            'badge_bg' => 'bg-purple-100 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
            'icon' => 'trip',
        ],
    ];

    $systemSummary = [
        [
            'label' => 'Total Alat',
            'value' => '158 Item',
            'url' => '#',
            'card_bg' => 'bg-emerald-50/90 hover:bg-emerald-100/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60 dark:hover:bg-emerald-900/50',
            'icon_bg' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/80 dark:text-emerald-300',
            'icon' => 'mountain',
        ],
        [
            'label' => 'Total Vendor',
            'value' => '6 Toko',
            'url' => '#',
            'card_bg' => 'bg-lime-50/90 hover:bg-lime-100/70 border-lime-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60 dark:hover:bg-emerald-900/50',
            'icon_bg' => 'bg-lime-100 text-lime-700 dark:bg-lime-900/70 dark:text-lime-300',
            'icon' => 'store',
        ],
        [
            'label' => 'Total Porter',
            'value' => '12 Orang',
            'url' => '#',
            'card_bg' => 'bg-amber-50/90 hover:bg-amber-100/70 border-amber-200/80 dark:bg-amber-950/40 dark:border-amber-800/60 dark:hover:bg-amber-900/40',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300',
            'icon' => 'porter',
        ],
        [
            'label' => 'Total Rombongan',
            'value' => '7 Paket',
            'url' => '#',
            'card_bg' => 'bg-sky-50/90 hover:bg-sky-100/70 border-sky-200/80 dark:bg-sky-950/40 dark:border-sky-800/60 dark:hover:bg-sky-900/40',
            'icon_bg' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300',
            'icon' => 'group',
        ],
        [
            'label' => 'Open Trip Aktif',
            'value' => '5 Trip',
            'url' => '#',
            'card_bg' => 'bg-purple-50/90 hover:bg-purple-100/70 border-purple-200/80 dark:bg-purple-950/40 dark:border-purple-800/60 dark:hover:bg-purple-900/40',
            'icon_bg' => 'bg-purple-100 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300',
            'icon' => 'trip',
        ],
        [
            'label' => 'Destinasi Gunung',
            'value' => '10 Destinasi',
            'url' => '#',
            'card_bg' => 'bg-emerald-50/90 hover:bg-emerald-100/70 border-emerald-200/80 dark:bg-emerald-950/50 dark:border-emerald-800/60 dark:hover:bg-emerald-900/50',
            'icon_bg' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/80 dark:text-emerald-300',
            'icon' => 'destination',
        ],
    ];
@endphp

<div class="space-y-5 bg-slate-100 p-4 text-slate-900 transition-colors duration-200 sm:p-6 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Kartu Statistik Ringkasan Pesanan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($stats as $stat)
            <div class="flex items-center gap-3.5 rounded-2xl border p-4 shadow-2xs transition {{ $stat['card_bg'] }}">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $stat['icon_bg'] }}">
                    @if ($stat['icon'] === 'cart')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    @elseif ($stat['icon'] === 'clock')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                        </svg>
                    @elseif ($stat['icon'] === 'box')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    @elseif ($stat['icon'] === 'check')
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.5 2.5 4.5-5" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 9.5l-5 5m0-5l5 5" />
                        </svg>
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <div class="truncate text-xs font-semibold text-slate-600 dark:text-emerald-200/80">
                        {{ $stat['label'] }}
                    </div>
                    <div class="mt-0.5 flex flex-wrap items-baseline gap-2">
                        <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            {{ $stat['value'] }}
                        </span>
                        @if ($stat['badge'])
                            <span class="text-xs font-bold {{ $stat['badge_class'] }}">
                                {{ $stat['badge'] }}
                            </span>
                        @endif
                    </div>
                    @if ($stat['sub'])
                        <div class="mt-0.5 truncate text-[11px] font-medium text-slate-500 dark:text-emerald-300/65">
                            {{ $stat['sub'] }}
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- 2. Grafik Tren Pesanan & Komposisi Pesanan --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        {{-- Tren Pesanan --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs xl:col-span-7 dark:border-emerald-500/20 dark:bg-gradient-to-b dark:from-[#062b19] dark:to-[#042113]">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 19h16v2H4v-2zm2-7h3v5H6v-5zm5-5h3v10h-3V7zm5-4h3v14h-3V3z" />
                        </svg>
                    </div>
                    <h2 class="text-base font-extrabold text-slate-900 dark:text-white">
                        Tren Pesanan
                    </h2>
                </div>

                <select
                    id="trend-period-select"
                    aria-label="Pilih periode tren pesanan"
                    class="cursor-pointer rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:border-emerald-300 focus:border-emerald-500 focus:outline-none dark:border-emerald-600/40 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="month" selected>Bulan Ini</option>
                    <option value="last_month">Bulan Lalu</option>
                    <option value="7_days">7 Hari Terakhir</option>
                </select>
            </div>

            <div class="relative h-64 w-full">
                <canvas id="orderTrendChart"></canvas>
            </div>
        </div>

        {{-- Komposisi Pesanan --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs xl:col-span-5 dark:border-emerald-500/20 dark:bg-gradient-to-b dark:from-[#062b19] dark:to-[#042113]">
            <div class="mb-4 flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6.5-10 4.5 6.5 2.5-3.5L21 19H3z" />
                    </svg>
                </div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">
                    Komposisi Pesanan
                </h2>
            </div>

            <div class="grid grid-cols-1 items-center gap-5 sm:grid-cols-12">
                <div class="relative mx-auto h-48 w-48 sm:col-span-5">
                    <canvas id="orderCompositionChart"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-xl font-extrabold leading-none text-slate-900 dark:text-white">124</span>
                        <span class="mt-1 text-xs font-semibold text-slate-500 dark:text-emerald-200/75">Pesanan</span>
                    </div>
                </div>

                <div class="space-y-3 sm:col-span-7">
                    @foreach ($composition as $item)
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $item['badge_bg'] }}">
                                    @if ($item['icon'] === 'mountain')
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 19l6.5-10 4.5 6.5 2.5-3.5L21 19H3z" />
                                        </svg>
                                    @elseif ($item['icon'] === 'porter')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="13" cy="5" r="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l3-6 3 2 2-5 3 2" />
                                        </svg>
                                    @elseif ($item['icon'] === 'group')
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                                        </svg>
                                    @else
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71L12 2z" />
                                        </svg>
                                    @endif
                                </span>
                                <span class="truncate font-semibold text-slate-700 dark:text-emerald-50">
                                    {{ $item['label'] }}
                                </span>
                            </div>

                            <div class="shrink-0 text-right font-bold text-slate-900 dark:text-white">
                                <span>{{ $item['percent'] }}</span>
                                <span class="font-semibold text-slate-600 dark:text-emerald-200/75">{{ $item['count'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Pesanan Terbaru & Ringkasan Data Sistem --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        {{-- Pesanan Terbaru --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs xl:col-span-7 dark:border-emerald-500/20 dark:bg-gradient-to-b dark:from-[#062b19] dark:to-[#042113]">
            <div class="mb-4 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h2 class="text-base font-extrabold text-slate-900 dark:text-white">
                        Pesanan Terbaru
                    </h2>
                </div>

                <a
                    href="#"
                    class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 transition hover:text-emerald-800 dark:text-emerald-300 dark:hover:text-emerald-200"
                >
                    <span>Lihat Semua</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 text-slate-600 dark:border-emerald-700/40 dark:text-emerald-200/80">
                            <th class="pb-3 font-bold">No. Pesanan</th>
                            <th class="pb-3 font-bold">Nama Pemesan</th>
                            <th class="pb-3 font-bold">Jenis Layanan</th>
                            <th class="pb-3 font-bold">Tanggal Kegiatan</th>
                            <th class="pb-3 font-bold">Total</th>
                            <th class="pb-3 text-right font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-emerald-800/35">
                        @foreach ($recentOrders as $order)
                            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-900/35">
                                <td class="py-3 font-semibold text-slate-700 dark:text-emerald-100">
                                    {{ $order['code'] }}
                                </td>
                                <td class="py-3 font-medium text-slate-700 dark:text-emerald-50/90">
                                    {{ $order['customer'] }}
                                </td>
                                <td class="py-3">
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-slate-800 dark:text-white">
                                        @if ($order['service_type'] === 'gear')
                                            <span class="flex h-5 w-5 items-center justify-center rounded bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300">
                                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M3 19l6.5-10 4.5 6.5 2.5-3.5L21 19H3z" />
                                                </svg>
                                            </span>
                                        @elseif ($order['service_type'] === 'porter')
                                            <span class="flex h-5 w-5 items-center justify-center rounded bg-amber-100 text-amber-600 dark:bg-amber-900/70 dark:text-amber-300">
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                    <circle cx="13" cy="5" r="2" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l3-6 3 2 2-5 3 2" />
                                                </svg>
                                            </span>
                                        @elseif ($order['service_type'] === 'trip')
                                            <span class="flex h-5 w-5 items-center justify-center rounded bg-purple-100 text-purple-600 dark:bg-purple-900/70 dark:text-purple-300">
                                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71L12 2z" />
                                                </svg>
                                            </span>
                                        @else
                                            <span class="flex h-5 w-5 items-center justify-center rounded bg-sky-100 text-sky-600 dark:bg-sky-900/70 dark:text-sky-300">
                                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                                                </svg>
                                            </span>
                                        @endif
                                        <span>{{ $order['service'] }}</span>
                                    </span>
                                </td>
                                <td class="py-3 text-slate-600 dark:text-emerald-200/80">
                                    {{ $order['date'] }}
                                </td>
                                <td class="py-3 font-bold text-slate-800 dark:text-white">
                                    {{ $order['total'] }}
                                </td>
                                <td class="py-3 text-right">
                                    <span class="inline-flex rounded-md px-2.5 py-1 text-[11px] font-bold {{ $order['status_class'] }}">
                                        {{ $order['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ringkasan Data Sistem --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs xl:col-span-5 dark:border-emerald-500/20 dark:bg-gradient-to-b dark:from-[#062b19] dark:to-[#042113]">
            <div class="mb-4 flex items-center gap-2.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-xs font-extrabold text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300">
                    i
                </div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">
                    Ringkasan Data Sistem
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($systemSummary as $summary)
                    <a
                        href="{{ $summary['url'] }}"
                        class="group flex items-center justify-between gap-2.5 rounded-xl border p-3 transition {{ $summary['card_bg'] }}"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $summary['icon_bg'] }}">
                                @if ($summary['icon'] === 'mountain')
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 19l6.5-10 4.5 6.5 2.5-3.5L21 19H3z" />
                                    </svg>
                                @elseif ($summary['icon'] === 'store')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1 1 0 015.45 4h13.1a1 1 0 01.95.5L21 9M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-5h6v5" />
                                    </svg>
                                @elseif ($summary['icon'] === 'porter')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="13" cy="5" r="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l3-6 3 2 2-5 3 2" />
                                    </svg>
                                @elseif ($summary['icon'] === 'group')
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                                    </svg>
                                @elseif ($summary['icon'] === 'trip')
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71L12 2z" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 3l2.2 4.6L19 8.3l-3.5 3.4.8 4.8L12 14.2l-4.3 2.3.8-4.8L5 8.3l4.8-.7L12 3z" />
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="truncate text-xs font-semibold text-slate-600 dark:text-emerald-200/80">
                                    {{ $summary['label'] }}
                                </div>
                                <div class="truncate text-sm font-extrabold text-slate-900 dark:text-white">
                                    {{ $summary['value'] }}
                                </div>
                            </div>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-emerald-700 dark:text-emerald-300/60">
                            ›
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
(() => {
    const trendCanvas = document.getElementById('orderTrendChart');
    const compCanvas = document.getElementById('orderCompositionChart');
    const periodSelect = document.getElementById('trend-period-select');
    if (!trendCanvas || !compCanvas || typeof Chart === 'undefined') return;

    const trendDatasets = {
        month: {
            labels: ['1 Nov', '', '5 Nov', '', '', '', '', '10 Nov', '', '', '', '', '15 Nov', '', '', '', '', '20 Nov', '', '', '', '', '25 Nov', '', '', '', '', '30 Nov'],
            fullLabels: [
                '1 Nov 2026', '2 Nov 2026', '5 Nov 2026', '6 Nov 2026', '7 Nov 2026', '8 Nov 2026', '9 Nov 2026',
                '10 Nov 2026', '11 Nov 2026', '12 Nov 2026', '13 Nov 2026', '14 Nov 2026',
                '15 Nov 2026', '16 Nov 2026', '17 Nov 2026', '18 Nov 2026', '19 Nov 2026',
                '20 Nov 2026', '21 Nov 2026', '22 Nov 2026', '23 Nov 2026', '24 Nov 2026',
                '25 Nov 2026', '26 Nov 2026', '27 Nov 2026', '28 Nov 2026', '29 Nov 2026', '30 Nov 2026'
            ],
            data: [5, 7, 9, 10, 8, 11, 13, 10, 12, 11, 13, 14, 17, 15, 16, 17, 18, 18, 15, 12, 11, 10, 14, 15, 16, 17, 19, 20],
        },
        last_month: {
            labels: ['1 Okt', '', '5 Okt', '', '', '', '', '10 Okt', '', '', '', '', '15 Okt', '', '', '', '', '20 Okt', '', '', '', '', '25 Okt', '', '', '', '', '31 Okt'],
            fullLabels: [
                '1 Okt 2026', '2 Okt 2026', '5 Okt 2026', '6 Okt 2026', '7 Okt 2026', '8 Okt 2026', '9 Okt 2026',
                '10 Okt 2026', '11 Okt 2026', '12 Okt 2026', '13 Okt 2026', '14 Okt 2026',
                '15 Okt 2026', '16 Okt 2026', '17 Okt 2026', '18 Okt 2026', '19 Okt 2026',
                '20 Okt 2026', '21 Okt 2026', '22 Okt 2026', '23 Okt 2026', '24 Okt 2026',
                '25 Okt 2026', '26 Okt 2026', '27 Okt 2026', '28 Okt 2026', '29 Okt 2026', '31 Okt 2026'
            ],
            data: [4, 6, 7, 8, 9, 8, 10, 11, 9, 12, 10, 13, 14, 12, 13, 15, 14, 16, 13, 12, 14, 15, 13, 14, 16, 15, 17, 18],
        },
        '7_days': {
            labels: ['24 Nov', '25 Nov', '26 Nov', '27 Nov', '28 Nov', '29 Nov', '30 Nov'],
            fullLabels: ['24 Nov 2026', '25 Nov 2026', '26 Nov 2026', '27 Nov 2026', '28 Nov 2026', '29 Nov 2026', '30 Nov 2026'],
            data: [10, 14, 15, 16, 17, 19, 20],
        },
    };

    const isDarkMode = () => document.documentElement.classList.contains('dark');

    const getChartPalette = () => {
        const dark = isDarkMode();
        return {
            tickColor: dark ? '#a7f3d0' : '#475569',
            gridColor: dark ? 'rgba(16, 185, 129, 0.14)' : 'rgba(148, 163, 184, 0.25)',
            doughnutBorder: dark ? '#052516' : '#ffffff',
        };
    };

    const currentPeriod = periodSelect?.value || 'month';
    const initialTrend = trendDatasets[currentPeriod] || trendDatasets.month;
    let palette = getChartPalette();

    const trendChart = new Chart(trendCanvas, {
        type: 'line',
        data: {
            labels: initialTrend.labels,
            datasets: [{
                label: 'Pesanan',
                data: initialTrend.data,
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22, 163, 74, 0.16)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: (ctx) => {
                    const label = ctx.chart.data.labels[ctx.dataIndex];
                    return label !== '' || ctx.dataIndex === ctx.dataset.data.length - 1 ? 3.5 : 1.5;
                },
                pointHoverRadius: 5,
                pointBackgroundColor: '#16a34a',
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: (items) => {
                            const idx = items[0]?.dataIndex ?? 0;
                            const activeKey = periodSelect?.value || 'month';
                            const activeSet = trendDatasets[activeKey] || trendDatasets.month;
                            return activeSet.fullLabels[idx] || items[0]?.label || '';
                        },
                        label: (item) => ` ${item.parsed.y} Pesanan`,
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: palette.tickColor,
                        maxRotation: 0,
                        autoSkip: false,
                        font: { size: 11, weight: '600' },
                    },
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: palette.gridColor },
                    ticks: {
                        color: palette.tickColor,
                        font: { size: 11, weight: '600' },
                    },
                },
            },
        },
    });

    const compositionChart = new Chart(compCanvas, {
        type: 'doughnut',
        data: {
            labels: ['Alat Pendakian', 'Porter', 'Rombongan', 'Open Trip'],
            datasets: [{
                data: [69, 20, 12, 23],
                backgroundColor: ['#16a34a', '#d97706', '#0284c7', '#9333ea'],
                borderColor: palette.doughnutBorder,
                borderWidth: 2,
                hoverOffset: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (item) => ` ${item.label}: ${item.parsed} Pesanan`,
                    },
                },
            },
        },
    });

    periodSelect?.addEventListener('change', (e) => {
        const selected = trendDatasets[e.target.value] || trendDatasets.month;
        trendChart.data.labels = selected.labels;
        trendChart.data.datasets[0].data = selected.data;
        trendChart.update();
    });

    document.getElementById('theme-toggle-btn')?.addEventListener('click', () => {
        requestAnimationFrame(() => {
            palette = getChartPalette();
            trendChart.options.scales.x.ticks.color = palette.tickColor;
            trendChart.options.scales.y.ticks.color = palette.tickColor;
            trendChart.options.scales.y.grid.color = palette.gridColor;
            compositionChart.data.datasets[0].borderColor = palette.doughnutBorder;
            trendChart.update();
            compositionChart.update();
        });
    });
})();
</script>
@endpush