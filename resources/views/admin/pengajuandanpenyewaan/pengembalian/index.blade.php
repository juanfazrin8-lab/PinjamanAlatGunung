@extends('admin.layouts.app')

{{-- @section('title', 'Pengembalian Pesanan')
@section('subtitle', 'Proses pengecekan kondisi alat dan penyelesaian transaksi pengembalian.')
@section('icon', 'rental') --}}

@section('header_title', 'Pengembalian Pesanan')
@section('header_subtitle', 'Proses pengecekan kondisi alat dan penyelesaian transaksi pengembalian.')
@section('header_icon', 'rental')

@section('content')
    @php
        $returnOrders = [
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
                'items' => 'Open Trip Gunung Prau (1 Pax)',
            ],
            [
                'id' => 6,
                'code' => 'HM-20261125-012',
                'customer' => 'Hendra Wijaya',
                'phone' => '0818 7766 5544',
                'service' => 'Penyewaan Alat',
                'start_date' => '11 Nov 2026',
                'end_date' => '13 Nov 2026',
                'total' => 'Rp 480.000',
                'status' => 'Diproses',
                'items' => 'Sleeping Bag Polar (2 Unit), Kompor Portable (1 Unit)',
            ],
            [
                'id' => 7,
                'code' => 'HM-20261124-007',
                'customer' => 'Lina Marlina',
                'phone' => '0856 3322 1100',
                'service' => 'Jasa Porter',
                'start_date' => '09 Nov 2026',
                'end_date' => '11 Nov 2026',
                'total' => 'Rp 400.000',
                'status' => 'Diproses',
                'items' => 'Jasa Porter Jalur Selo (1 Orang)',
            ],
        ];
    @endphp

    <div
        class="space-y-4 bg-[#f3f5f4] p-4 text-slate-900 transition-colors duration-200 sm:p-5 dark:bg-[#041d11] dark:text-emerald-50">
        {{-- 1. Banner Informasi --}}
        <div
            class="flex items-start gap-3 rounded-xl border border-slate-200/90 bg-white px-4 py-3.5 shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
            <span
                class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0284c7] text-[11px] font-extrabold text-white">
                i
            </span>
            <div>
                <h2 class="text-sm font-extrabold leading-snug text-slate-900 dark:text-white">
                    Pengembalian Pesanan
                </h2>
                <p class="mt-0.5 text-xs font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan daftar penyewaan dengan status Diproses yang sudah dikembalikan atau siap diselesaikan.
                </p>
            </div>
        </div>

        {{-- Notifikasi Aksi --}}
        <div id="return-toast-banner"
            class="hidden items-center justify-between gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200">
            <span id="return-toast-text"></span>
            <button type="button" id="return-toast-close"
                class="cursor-pointer text-emerald-700 hover:underline dark:text-emerald-300">Tutup</button>
        </div>

        {{-- 2. Kartu Tabel Pengembalian Pesanan --}}
        <div
            class="overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-2xs dark:border-emerald-700/40 dark:bg-[#062717]">
            {{-- Toolbar Pencarian & Filter --}}
            <div class="flex flex-wrap items-center gap-2.5 border-b border-slate-100 p-3.5 dark:border-emerald-800/50">
                <div class="relative min-w-[230px] flex-1 max-w-sm">
                    <svg class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m21 21-4.35-4.35" />
                    </svg>
                    <input type="text" id="return-search-input"
                        placeholder="Cari No. Pesanan, Nama Pemesan, atau Layanan..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-800 placeholder-slate-400 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40">
                </div>

                <select id="return-service-filter" aria-label="Filter jenis layanan"
                    class="w-44 cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-emerald-100">
                    <option value="">Semua Layanan</option>
                    <option value="Penyewaan Alat">Penyewaan Alat</option>
                    <option value="Jasa Porter">Jasa Porter</option>
                    <option value="Rombongan">Rombongan</option>
                    <option value="Open Trip">Open Trip</option>
                </select>

                <div class="relative flex items-center">
                    {{-- 1. Diganti ke text-white --}}
                    <svg class="pointer-events-none absolute left-2.5 z-10 h-3.5 w-3.5 text-white" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                    </svg>

                    {{-- 2. Ditambah dark:[&::-webkit-calendar-picker-indicator]:invert --}}
                    <input type="date" id="return-date-filter" aria-label="Filter tanggal"
                        class="w-44 cursor-pointer rounded-lg border border-slate-200 bg-white py-1.5 pr-2.5 pl-8 text-xs font-medium text-slate-700 transition focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:[&::-webkit-calendar-picker-indicator]:invert">
                </div>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                    <thead>
                        <tr
                            class="border-b border-slate-200/80 bg-[#edf5f0] text-[11px] font-bold text-slate-700 dark:border-emerald-800/60 dark:bg-[#052113] dark:text-emerald-200/85">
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
                    <tbody id="return-orders-tbody" class="divide-y divide-slate-100 dark:divide-emerald-800/40">
                        {{-- Dirender oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi --}}
            <div
                class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs dark:border-emerald-800/50">
                <div id="return-pagination-info" class="font-medium text-slate-500 dark:text-emerald-200/75">
                    Menampilkan 1 – 5 dari 12 data
                </div>

                <div class="flex items-center gap-1" id="return-pagination-controls">
                    <button type="button" data-nav="prev"
                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &lt;
                    </button>
                    <button type="button" data-page="1"
                        class="return-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white">1</button>
                    <button type="button" data-page="2"
                        class="return-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">2</button>
                    <button type="button" data-page="3"
                        class="return-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">3</button>
                    <button type="button" data-nav="next"
                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                        &gt;
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Selesaikan Pesanan --}}
    <div id="complete-return-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/55 p-4 backdrop-blur-[1px]">
        <div
            class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl dark:border-emerald-700/60 dark:bg-[#062717]">
            <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-2.5 dark:border-emerald-800/60">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Selesaikan Pengembalian Pesanan</h3>
                    <p id="complete-modal-code" class="text-[11px] font-semibold text-[#065f32] dark:text-emerald-300"></p>
                </div>
                <button type="button" id="close-complete-modal-btn"
                    class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-emerald-900/60">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-[#052113]">
                    <div class="font-bold text-slate-800 dark:text-white" id="complete-modal-customer"></div>
                    <div class="mt-0.5 text-[11px] text-slate-500 dark:text-emerald-200/75" id="complete-modal-items">
                    </div>
                </div>

                <div>
                    <label for="return-condition-select"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-100">
                        Kondisi Barang / Layanan Saat Kembali
                    </label>
                    <select id="return-condition-select"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white">
                        <option value="Baik & Lengkap">Baik &amp; Lengkap</option>
                        <option value="Perlu Pembersihan / Perawatan">Perlu Pembersihan / Perawatan</option>
                        <option value="Ada Catatan Kerusakan / Denda">Ada Catatan Kerusakan / Denda</option>
                    </select>
                </div>

                <div>
                    <label for="return-notes-input"
                        class="mb-1 block text-[11px] font-bold text-slate-700 dark:text-emerald-100">
                        Catatan Tambahan (Opsional)
                    </label>
                    <input type="text" id="return-notes-input"
                        placeholder="Contoh: Dikembalikan tepat waktu, tenda kering..."
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 placeholder-slate-400 focus:border-[#065f32] focus:outline-none dark:border-emerald-700/60 dark:bg-[#041d11] dark:text-white dark:placeholder-emerald-300/40">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" id="cancel-complete-modal-btn"
                        class="cursor-pointer rounded-lg border border-slate-200 px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-950/60">
                        Batal
                    </button>
                    <button type="button" id="confirm-complete-return-btn"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#065f32] px-4 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-[#054d28]">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Selesaikan Pesanan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const orders = @json($returnOrders);
            const totalDisplayCount = 12;
            const perPage = 5;
            let currentPage = 1;
            let targetOrderId = null;

            const searchInput = document.getElementById('return-search-input');
            const serviceFilter = document.getElementById('return-service-filter');
            const dateFilter = document.getElementById('return-date-filter');
            const startDateFilter = document.getElementById('return-date-start');
            const endDateFilter = document.getElementById('return-date-end');
            const tbody = document.getElementById('return-orders-tbody');
            const paginationInfo = document.getElementById('return-pagination-info');
            const paginationControls = document.getElementById('return-pagination-controls');
            const toastBanner = document.getElementById('return-toast-banner');
            const toastText = document.getElementById('return-toast-text');

            const showToast = (msg) => {
                if (!toastBanner || !toastText) return;
                toastText.textContent = msg;
                toastBanner.classList.remove('hidden');
                toastBanner.classList.add('flex');
            };

            document.getElementById('return-toast-close')?.addEventListener('click', () => {
                toastBanner?.classList.add('hidden');
                toastBanner?.classList.remove('flex');
            });

            const normalizeDate = (val) => {
                if (!val) return '';
                const str = String(val).trim();
                // Jika format YYYY-MM-DD atau YYYY-MM-DD HH:mm:ss
                const isoMatch = str.match(/^(\d{4}-\d{2}-\d{2})/);
                if (isoMatch) return isoMatch[1];

                // Jika format DD/MM/YYYY atau DD-MM-YYYY
                const dmyMatch = str.match(/^(\d{2})[/-](\d{2})[/-](\d{4})$/);
                if (dmyMatch) return `${dmyMatch[3]}-${dmyMatch[2]}-${dmyMatch[1]}`;

                const parsed = new Date(str);
                if (!Number.isNaN(parsed.getTime())) {
                    return parsed.toISOString().slice(0, 10);
                }
                return str.toLowerCase();
            };

            const getFiltered = () => {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const svc = serviceFilter?.value || '';
                const singleDate = normalizeDate(dateFilter?.value || '');
                const rangeStart = normalizeDate(startDateFilter?.value || '');
                const rangeEnd = normalizeDate(endDateFilter?.value || '');

                return orders.filter((item) => {
                    const matchQ = !q ||
                        String(item.code || '').toLowerCase().includes(q) ||
                        String(item.customer || '').toLowerCase().includes(q) ||
                        String(item.service || '').toLowerCase().includes(q);

                    const matchSvc = !svc || item.service === svc;

                    const startItem = normalizeDate(item.start_date);
                    const endItem = normalizeDate(item.end_date);

                    let matchDt = true;
                    if (rangeStart || rangeEnd) {
                        // Cek irisan rentang tanggal item [startItem, endItem] dengan filter [rangeStart, rangeEnd]
                        const itemFrom = startItem || endItem;
                        const itemTo = endItem || startItem;
                        const afterStart = !rangeStart || (itemTo && itemTo >= rangeStart);
                        const beforeEnd = !rangeEnd || (itemFrom && itemFrom <= rangeEnd);
                        matchDt = afterStart && beforeEnd;
                    } else if (singleDate) {
                        matchDt = startItem === singleDate ||
                            endItem === singleDate ||
                            (startItem && endItem && singleDate >= startItem && singleDate <= endItem) ||
                            String(item.start_date || '').toLowerCase().includes(String(dateFilter?.value ||
                                '').trim().toLowerCase()) ||
                            String(item.end_date || '').toLowerCase().includes(String(dateFilter?.value ||
                                '').trim().toLowerCase());
                    }

                    return matchQ && matchSvc && matchDt;
                });
            };

            const getTotalPages = (filteredLength) => Math.max(1, Math.ceil(filteredLength / perPage));

            const renderPagination = (totalFiltered, totalPages) => {
                if (!paginationControls) return;

                if (totalFiltered === 0 || totalPages <= 1) {
                    paginationControls.innerHTML = '';
                    return;
                }

                const btnClass = (active) => active ?
                    'return-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-[#065f32] font-bold text-white' :
                    'return-page-btn flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-emerald-700/60 dark:text-emerald-200 dark:hover:bg-emerald-900/50';

                let html =
                    `<button type="button" data-nav="prev" ${currentPage === 1 ? 'disabled' : ''} class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-emerald-700/60 dark:text-emerald-200">&lt;</button>`;

                for (let p = 1; p <= totalPages; p += 1) {
                    html +=
                        `<button type="button" data-page="${p}" class="${btnClass(p === currentPage)}">${p}</button>`;
                }

                html +=
                    `<button type="button" data-nav="next" ${currentPage === totalPages ? 'disabled' : ''} class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-emerald-700/60 dark:text-emerald-200">&gt;</button>`;

                paginationControls.innerHTML = html;
            };

            const renderStatusBadge = (status) => {
                if (status === 'Selesai') {
                    return '<span class="inline-block rounded-full bg-[#dcfce7] px-3 py-0.5 text-[11px] font-bold text-[#15803d] dark:bg-emerald-950/80 dark:text-emerald-300">Selesai</span>';
                }
                return '<span class="inline-block rounded-full bg-[#dbeafe] px-3 py-0.5 text-[11px] font-bold text-[#1d4ed8] dark:bg-sky-950/80 dark:text-sky-300">Diproses</span>';
            };

            const renderActionButton = (item) => {
                if (item.status === 'Selesai') {
                    return '<span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-3 py-1.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">✓ Selesai</span>';
                }
                return `
            <button
                type="button"
                data-complete-id="${item.id}"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-md bg-[#065f32] px-3 py-1.5 text-[11px] font-bold text-white shadow-2xs transition hover:bg-[#054c28]"
            >
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Selesaikan Pesanan</span>
            </button>
        `;
            };

            const renderTable = () => {
                const filtered = getFiltered();
                const isUnfiltered = filtered.length === orders.length;
                const totalCount = isUnfiltered ? Math.max(orders.length, totalDisplayCount) : filtered.length;
                const totalPages = getTotalPages(filtered.length);

                if (currentPage > totalPages) {
                    currentPage = totalPages;
                }

                const start = (currentPage - 1) * perPage;
                const slice = filtered.slice(start, start + perPage);

                if (!slice.length) {
                    tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-xs font-medium text-slate-500 dark:text-emerald-200/70">
                        Tidak ada data pengembalian pesanan yang sesuai dengan filter.
                    </td>
                </tr>
            `;
                    paginationInfo.textContent = 'Menampilkan 0 data';
                    renderPagination(0, 0);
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
                <td class="px-3 py-3 text-center whitespace-nowrap">${renderStatusBadge(item.status)}</td>
                <td class="px-4 py-3 text-center whitespace-nowrap">${renderActionButton(item)}</td>
            </tr>
        `).join('');

                const shownStart = start + 1;
                const shownEnd = Math.min(start + slice.length, totalCount);
                paginationInfo.textContent = `Menampilkan ${shownStart} – ${shownEnd} dari ${totalCount} data`;
                renderPagination(filtered.length, totalPages);
            };

            [searchInput, serviceFilter, dateFilter, startDateFilter, endDateFilter].forEach((el) => {
                el?.addEventListener('input', () => {
                    currentPage = 1;
                    renderTable();
                });
                el?.addEventListener('change', () => {
                    currentPage = 1;
                    renderTable();
                });
            });

            paginationControls?.addEventListener('click', (e) => {
                const filtered = getFiltered();
                const totalPages = getTotalPages(filtered.length);
                const pageBtn = e.target.closest('[data-page]');
                const navBtn = e.target.closest('[data-nav]');

                if (pageBtn) {
                    currentPage = Number(pageBtn.dataset.page) || 1;
                    renderTable();
                } else if (navBtn && !navBtn.disabled) {
                    if (navBtn.dataset.nav === 'prev' && currentPage > 1) {
                        currentPage -= 1;
                        renderTable();
                    } else if (navBtn.dataset.nav === 'next' && currentPage < totalPages) {
                        currentPage += 1;
                        renderTable();
                    }
                }
            });

            const completeModal = document.getElementById('complete-return-modal');
            const closeCompleteModal = () => {
                completeModal?.classList.add('hidden');
                completeModal?.classList.remove('flex');
                targetOrderId = null;
            };

            tbody?.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-complete-id]');
                if (!btn) return;
                const id = Number(btn.dataset.completeId);
                const order = orders.find((o) => Number(o.id) === id);
                if (!order) return;

                targetOrderId = id;
                document.getElementById('complete-modal-code').textContent = order.code;
                document.getElementById('complete-modal-customer').textContent =
                    `${order.customer} • ${order.service}`;
                document.getElementById('complete-modal-items').textContent =
                    `${order.items} (${order.start_date} – ${order.end_date})`;
                document.getElementById('return-notes-input').value = '';

                completeModal?.classList.remove('hidden');
                completeModal?.classList.add('flex');
            });

            document.getElementById('close-complete-modal-btn')?.addEventListener('click', closeCompleteModal);
            document.getElementById('cancel-complete-modal-btn')?.addEventListener('click', closeCompleteModal);
            completeModal?.addEventListener('click', (e) => {
                if (e.target === completeModal) closeCompleteModal();
            });

            document.getElementById('confirm-complete-return-btn')?.addEventListener('click', () => {
                if (!targetOrderId) return;
                const order = orders.find((o) => Number(o.id) === targetOrderId);
                const condition = document.getElementById('return-condition-select')?.value || 'Baik & Lengkap';
                const notes = (document.getElementById('return-notes-input')?.value || '').trim();

                if (order) {
                    order.status = 'Selesai';
                    const extra = notes ? ` — Catatan: ${notes}` : '';
                    showToast(
                        `Pesanan ${order.code} (${order.customer}) telah diselesaikan. Kondisi: ${condition}${extra}.`
                    );
                    renderTable();
                }
                closeCompleteModal();
            });

            renderTable();
        })();
    </script>
@endpush
