@extends('admin.layouts.app')


@section('header_title', 'Penyewaan Aktif')
@section('header_subtitle', 'Pantau alat yang sedang disewa pelanggan beserta tanggal pengembaliannya.')
@section('header_icon', 'rental')

@section('content')
@php
    $activeRentals = [
        [
            'id' => 1,
            'code' => 'HM-20261130-002',
            'customer' => 'Siti Rahma',
            'phone' => '0813 8890 2211',
            'service' => 'Penyewaan Alat',
            'start_date' => '25 Nov 2026',
            'end_date' => '28 Nov 2026',
            'total' => 'Rp 350.000',
            'status' => 'Diproses',
            'vendor' => 'Basecamp Rinjani Store',
            'items' => 'Tenda Dome 2P (1 Unit), Carrier 45L (1 Unit)',
        ],
        [
            'id' => 2,
            'code' => 'HM-20261129-014',
            'customer' => 'Deni Irawan',
            'phone' => '0821 4455 6677',
            'service' => 'Penyewaan Alat',
            'start_date' => '20 Nov 2026',
            'end_date' => '22 Nov 2026',
            'total' => 'Rp 2.800.000',
            'status' => 'Diproses',
            'vendor' => 'Merbabu Gear & Camp',
            'items' => 'Paket Basecamp Rombongan (4 Set Tenda & Matras)',
        ],
        [
            'id' => 3,
            'code' => 'HM-20261128-010',
            'customer' => 'Rizal Saputra',
            'phone' => '0857 1234 5678',
            'service' => 'Jasa Porter',
            'start_date' => '18 Nov 2026',
            'end_date' => '20 Nov 2026',
            'total' => 'Rp 600.000',
            'status' => 'Diproses',
            'vendor' => 'Sembalun Trekker Hub',
            'items' => 'Jasa Porter Gunung Rinjani (2 Hari)',
        ],
        [
            'id' => 4,
            'code' => 'HM-20261127-008',
            'customer' => 'Maya Lestari',
            'phone' => '0812 9988 7766',
            'service' => 'Rombongan',
            'start_date' => '15 Nov 2026',
            'end_date' => '17 Nov 2026',
            'total' => 'Rp 1.200.000',
            'status' => 'Diproses',
            'vendor' => 'Gede Pangrango Outbound',
            'items' => 'Paket Rombongan 6 Pendaki + Logistik',
        ],
        [
            'id' => 5,
            'code' => 'HM-20261126-006',
            'customer' => 'Andi Pratama',
            'phone' => '0812 3456 7890',
            'service' => 'Open Trip',
            'start_date' => '12 Nov 2026',
            'end_date' => '14 Nov 2026',
            'total' => 'Rp 1.500.000',
            'status' => 'Diproses',
            'vendor' => 'Puncak Nusantara Adventure',
            'items' => 'Open Trip Gunung Prau (1 Pax)',
        ],
        [
            'id' => 6,
            'code' => 'HM-20261125-011',
            'customer' => 'Fajar Nugroho',
            'phone' => '0815 6677 8899',
            'service' => 'Penyewaan Alat',
            'start_date' => '11 Nov 2026',
            'end_date' => '13 Nov 2026',
            'total' => 'Rp 420.000',
            'status' => 'Diproses',
            'vendor' => 'Basecamp Rinjani Store',
            'items' => 'Sleeping Bag Polar (2 Unit), Kompor Portable (1 Unit)',
        ],
        [
            'id' => 7,
            'code' => 'HM-20261124-009',
            'customer' => 'Dewi Anggraini',
            'phone' => '0877 5544 3322',
            'service' => 'Jasa Porter',
            'start_date' => '10 Nov 2026',
            'end_date' => '12 Nov 2026',
            'total' => 'Rp 450.000',
            'status' => 'Diproses',
            'vendor' => 'Merbabu Gear & Camp',
            'items' => 'Jasa Porter Jalur Selo (1 Orang)',
        ],
    ];
@endphp

<div class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
    {{-- 1. Banner Info + Kartu Total Penyewaan Aktif --}}
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200/90 bg-white px-4 py-3.5 shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0284c7] text-[11px] font-extrabold text-white">
                i
            </span>
            <div>
                <h2 class="text-sm font-extrabold leading-snug text-slate-900 dark:text-white">
                    Penyewaan Aktif
                </h2>
                <p class="mt-0.5 text-xs font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan daftar pesanan yang telah dikonfirmasi dan sedang dalam proses penyewaan.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-slate-200/90 bg-slate-50/60 px-3.5 py-2 dark:border-emerald-700/50 dark:bg-[#052113]">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-[#065f32] dark:bg-emerald-950/80 dark:text-emerald-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500 dark:text-emerald-200/75">
                    Total Penyewaan Aktif
                </div>
                <div id="active-rentals-total-count" class="text-lg font-extrabold leading-tight text-slate-900 dark:text-white">
                    12
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Tabel Penyewaan Aktif --}}
    <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
        {{-- Toolbar Filter & Ekspor --}}
        <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
            <div class="flex flex-1 flex-wrap items-center gap-2.5">
                <div class="relative min-w-[230px] flex-1 max-w-sm">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input
                        type="text"
                        id="active-search-input"
                        placeholder="Cari No. Pesanan, Nama Pemesan, atau Layanan..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40"
                    >
                </div>

                <select
                    id="active-service-filter"
                    aria-label="Filter jenis layanan"
                    class="w-44 cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100"
                >
                    <option value="">Semua Layanan</option>
                    <option value="Penyewaan Alat">Penyewaan Alat</option>
                    <option value="Jasa Porter">Jasa Porter</option>
                    <option value="Rombongan">Rombongan</option>
                    <option value="Open Trip">Open Trip</option>
                </select>

                <div class="relative flex items-center">
                    <svg class="pointer-events-none absolute left-2.5 h-3.5 w-3.5 text-slate-500 dark:text-emerald-300/75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                    <input
                        type="text"
                        id="active-date-filter"
                        placeholder="Pilih Rentang Tanggal"
                        class="w-44 rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs font-medium text-slate-700 placeholder-slate-500 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100 dark:placeholder-emerald-300/60"
                    >
                </div>
            </div>

            <button
                type="button"
                id="export-active-rentals-btn"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054d28]"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Ekspor Data</span>
            </button>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] border-collapse text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
                        <th class="px-4 py-3">No. Pesanan</th>
                        <th class="px-3 py-3">Nama Pemesan</th>
                        <th class="px-3 py-3">Layanan</th>
                        <th class="px-3 py-3">Tanggal Sewa</th>
                        <th class="px-3 py-3">Tanggal Kembali</th>
                        <th class="px-3 py-3">Total</th>
                        <th class="px-3 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="active-rentals-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                    {{-- Dirender oleh JavaScript --}}
                </tbody>
            </table>
        </div>

        {{-- Footer Paginasi --}}
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
            <div id="active-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                Menampilkan 1 – 5 dari 12 penyewaan aktif
            </div>

            <div class="flex items-center gap-1" id="active-pagination-controls">
                <button type="button" data-nav="prev" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                    &lt;
                </button>
                <button type="button" data-page="1" class="active-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                <button type="button" data-page="2" class="active-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                <button type="button" data-page="3" class="active-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                <button type="button" data-nav="next" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                    &gt;
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Penyewaan Aktif --}}
<div id="active-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/55 p-4 backdrop-blur-[1px]">
    <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-5 shadow-xl dark:border-emerald-700/60 dark:bg-[#062717]">
        <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-2.5 dark:border-emerald-800/60">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Detail Penyewaan Aktif</h3>
                <p id="modal-order-code" class="text-[11px] font-semibold text-[#065f32] dark:text-emerald-300"></p>
            </div>
            <button type="button" id="close-active-modal-btn" class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-emerald-900/60">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="space-y-2.5 text-xs">
            <div class="flex justify-between gap-2">
                <span class="text-slate-500 dark:text-emerald-200/75">Nama Pemesan</span>
                <span id="modal-customer" class="font-bold text-slate-800 dark:text-white"></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500 dark:text-emerald-200/75">No. Telepon</span>
                <span id="modal-phone" class="font-semibold text-slate-800 dark:text-emerald-100"></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500 dark:text-emerald-200/75">Jenis Layanan</span>
                <span id="modal-service" class="font-semibold text-slate-800 dark:text-emerald-100"></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500 dark:text-emerald-200/75">Periode Sewa</span>
                <span id="modal-dates" class="font-semibold text-slate-800 dark:text-emerald-100"></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500 dark:text-emerald-200/75">Vendor Terkait</span>
                <span id="modal-vendor" class="font-semibold text-slate-800 dark:text-emerald-100"></span>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-[#052113]">
                <div class="mb-1 text-[11px] font-bold text-slate-600 dark:text-emerald-200/80">Item / Keterangan</div>
                <div id="modal-items" class="text-slate-700 dark:text-emerald-100"></div>
            </div>
            <div class="flex items-center justify-between border-t border-slate-100 pt-2.5 dark:border-emerald-800/60">
                <span class="font-bold text-slate-800 dark:text-white">Total Tagihan</span>
                <span id="modal-total" class="text-sm font-extrabold text-[#065f32] dark:text-emerald-300"></span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const rentals = @json($activeRentals);
    const totalActiveDisplay = 12;
    const perPage = 5;
    let currentPage = 1;

    const searchInput = document.getElementById('active-search-input');
    const serviceFilter = document.getElementById('active-service-filter');
    const dateFilter = document.getElementById('active-date-filter');
    const tbody = document.getElementById('active-rentals-tbody');
    const paginationInfo = document.getElementById('active-pagination-info');
    const pageButtons = Array.from(document.querySelectorAll('#active-pagination-controls .active-page-btn'));

    const getFiltered = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const svc = serviceFilter?.value || '';
        const dt = (dateFilter?.value || '').trim().toLowerCase();

        return rentals.filter((item) => {
            const matchQ = !q
                || item.code.toLowerCase().includes(q)
                || item.customer.toLowerCase().includes(q)
                || item.service.toLowerCase().includes(q);
            const matchSvc = !svc || item.service === svc;
            const matchDt = !dt
                || item.start_date.toLowerCase().includes(dt)
                || item.end_date.toLowerCase().includes(dt);
            return matchQ && matchSvc && matchDt;
        });
    };

    const syncPageButtons = () => {
        pageButtons.forEach((btn) => {
            const p = Number(btn.dataset.page);
            const active = p === currentPage;
            btn.className = active
                ? 'active-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white'
                : 'active-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';
        });
    };

    const openDetailModal = (item) => {
        if (!item) return;
        document.getElementById('modal-order-code').textContent = item.code;
        document.getElementById('modal-customer').textContent = item.customer;
        document.getElementById('modal-phone').textContent = item.phone;
        document.getElementById('modal-service').textContent = item.service;
        document.getElementById('modal-dates').textContent = `${item.start_date} – ${item.end_date}`;
        document.getElementById('modal-vendor').textContent = item.vendor;
        document.getElementById('modal-items').textContent = item.items;
        document.getElementById('modal-total').textContent = item.total;

        const modal = document.getElementById('active-detail-modal');
        modal?.classList.remove('hidden');
        modal?.classList.add('flex');
    };

    const renderTable = () => {
        const filtered = getFiltered();
        const isUnfiltered = filtered.length === rentals.length;
        const totalCount = isUnfiltered ? totalActiveDisplay : filtered.length;

        const start = (currentPage - 1) * perPage;
        const slice = filtered.slice(start, start + perPage);

        if (!slice.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada penyewaan aktif yang cocok dengan filter.
                    </td>
                </tr>
            `;
            paginationInfo.textContent = 'Menampilkan 0 penyewaan aktif';
            return;
        }

        tbody.innerHTML = slice.map((item) => `
            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-emerald-950/40">
                <td class="px-4 py-3 font-medium text-slate-700 dark:text-emerald-100 whitespace-nowrap">${item.code}</td>
                <td class="px-3 py-3 font-medium text-slate-700 dark:text-emerald-50 whitespace-nowrap">${item.customer}</td>
                <td class="px-3 py-3 text-slate-600 dark:text-emerald-200/80 whitespace-nowrap">${item.service}</td>
                <td class="px-3 py-3 text-slate-600 dark:text-emerald-200/80 whitespace-nowrap">${item.start_date}</td>
                <td class="px-3 py-3 text-slate-600 dark:text-emerald-200/80 whitespace-nowrap">${item.end_date}</td>
                <td class="px-3 py-3 font-semibold text-slate-700 dark:text-white whitespace-nowrap">${item.total}</td>
                <td class="px-3 py-3 text-center whitespace-nowrap">
                    <span class="inline-block rounded-full bg-[#dbeafe] px-3 py-0.5 text-[11px] font-bold text-[#1d4ed8] dark:bg-sky-950/80 dark:text-sky-300">
                        ${item.status}
                    </span>
                </td>
                <td class="px-4 py-3 text-center whitespace-nowrap">
                    <button
                        type="button"
                        data-detail-id="${item.id}"
                        aria-label="Lihat detail ${item.code}"
                        class="inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-md text-slate-500 transition hover:bg-emerald-100 hover:text-[#065f32] dark:text-emerald-300/80 dark:hover:bg-emerald-900/60"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </td>
            </tr>
        `).join('');

        const shownStart = start + 1;
        const shownEnd = Math.min(start + slice.length, totalCount);
        paginationInfo.textContent = `Menampilkan ${shownStart} – ${shownEnd} dari ${totalCount} penyewaan aktif`;
        syncPageButtons();
    };

    [searchInput, serviceFilter, dateFilter].forEach((el) => {
        el?.addEventListener('input', () => {
            currentPage = 1;
            renderTable();
        });
        el?.addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });
    });

    pageButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            currentPage = Number(btn.dataset.page) || 1;
            renderTable();
        });
    });

    document.querySelector('[data-nav="prev"]')?.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage -= 1;
            renderTable();
        }
    });

    document.querySelector('[data-nav="next"]')?.addEventListener('click', () => {
        if (currentPage < pageButtons.length) {
            currentPage += 1;
            renderTable();
        }
    });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-detail-id]');
        if (!btn) return;
        const id = Number(btn.dataset.detailId);
        openDetailModal(rentals.find((r) => r.id === id));
    });

    const detailModal = document.getElementById('active-detail-modal');
    const closeDetailModal = () => {
        detailModal?.classList.add('hidden');
        detailModal?.classList.remove('flex');
    };
    document.getElementById('close-active-modal-btn')?.addEventListener('click', closeDetailModal);
    detailModal?.addEventListener('click', (e) => {
        if (e.target === detailModal) closeDetailModal();
    });

    document.getElementById('export-active-rentals-btn')?.addEventListener('click', () => {
        const rows = getFiltered();
        const headers = ['No. Pesanan', 'Nama Pemesan', 'Layanan', 'Tanggal Sewa', 'Tanggal Kembali', 'Total', 'Status'];
        const csvLines = [
            headers.join(','),
            ...rows.map((r) => [r.code, r.customer, r.service, r.start_date, r.end_date, `"${r.total}"`, r.status].join(',')),
        ];
        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'penyewaan-aktif-hikemate.csv';
        link.click();
        URL.revokeObjectURL(url);
    });

    renderTable();
})();
</script>
@endpush