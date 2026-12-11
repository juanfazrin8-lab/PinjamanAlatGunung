@extends('layouts.app')

@section('content')
    @php
        $hariSewa = max(1, (int) ($lamaSewa ?? 1));
    @endphp

    <div
        class="min-h-screen transition-colors font-sans {{ $isLight ? 'bg-[#f4f7f5] text-gray-800' : 'bg-[#0b1310] text-emerald-50' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

            <!-- 1. HERO BANNER KERANJANG SEWA -->
            <div
                class="relative rounded-3xl overflow-hidden shadow-md border min-h-[190px] sm:min-h-[220px] flex items-center justify-center text-center px-6 py-10 {{ $isLight ? 'border-emerald-900/15 bg-[#153e27]' : 'border-emerald-800/60 bg-[#0f261c]' }}">
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80"
                    alt="Mountain Background" class="absolute inset-0 w-full h-full object-cover opacity-45">
                <div
                    class="absolute inset-0 {{ $isLight ? 'bg-gradient-to-b from-[#164229]/80 via-[#123822]/75 to-[#0e2d1b]/90' : 'bg-gradient-to-b from-[#0c1f17]/85 via-[#091812]/80 to-[#06110d]/95' }}">
                </div>

                <div class="relative z-10 max-w-3xl mx-auto space-y-2">
                    <div class="flex items-center justify-center gap-3">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-[#F5B027] shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                        </svg>
                        <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white uppercase">
                            KERANJANG SEWA
                        </h1>
                    </div>
                    <p class="text-[11px] sm:text-xs font-bold tracking-wider uppercase text-emerald-100/90">
                        PERIKSA KEMBALI ALAT YANG KAMU PILIH SEBELUM MENGAJUKAN PEMESANAN
                    </p>
                </div>
            </div>

            <!-- 2. GRID UTAMA: KIRI (RINCIAN PESANAN) | KANAN (DETAIL SEWA & RINGKASAN BIAYA) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI: RINCIAN PESANAN -->
                <div
                    class="lg:col-span-8 rounded-2xl border p-5 sm:p-6 shadow-sm transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                    <div
                        class="flex items-center gap-2 pb-4 border-b {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/70' }}">
                        <svg class="w-4 h-4 {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                        </svg>
                        <h2
                            class="text-xs sm:text-sm font-extrabold uppercase tracking-wider {{ $isLight ? 'text-[#164a2e]' : 'text-white' }}">
                            RINCIAN PESANAN
                        </h2>
                    </div>

                    <!-- Tabel Item -->
                    <div class="overflow-x-auto mt-4">
                        <table class="w-full text-left border-collapse min-w-[600px]">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'bg-[#d8f5e5] text-[#174b2f]' : 'bg-[#183126] text-emerald-300' }}">
                                    <th class="py-2.5 px-3 rounded-l-lg w-12">NO</th>
                                    <th class="py-2.5 px-3">ALAT</th>
                                    <th class="py-2.5 px-3 text-right">HARGA SEWA</th>
                                    <th class="py-2.5 px-3 text-center">JUMLAH</th>
                                    <th class="py-2.5 px-3 text-right">SUBTOTAL</th>
                                    <th class="py-2.5 px-3 rounded-r-lg text-center w-16">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="keranjang-tbody"
                                class="divide-y text-xs sm:text-sm {{ $isLight ? 'divide-gray-100' : 'divide-emerald-900/60' }}">
                                @foreach ($items as $index => $item)
                                    @php
                                        $namaItem = (string) data_get($item, 'nama', 'ALAT');
                                        $idItem = (string) data_get($item, 'id', $index + 1);
                                        $harga = (int) data_get($item, 'harga_sewa', 75000);
                                        $qty = max(1, (int) data_get($item, 'jumlah', 1));
                                        $subtotal = $harga * $qty;
                                    @endphp
                                    <tr class="cart-row align-middle" data-id="{{ $idItem }}"
                                        data-nama="{{ $namaItem }}" data-harga="{{ $harga }}"
                                        data-lama="{{ $hariSewa }}">
                                        <td
                                            class="py-4 px-3 font-bold row-number {{ $isLight ? 'text-gray-700' : 'text-emerald-200' }}">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="py-4 px-3">
                                            <div class="flex items-center gap-3.5">
                                                <img src="{{ data_get($item, 'foto') }}" alt="{{ $namaItem }}"
                                                    class="w-16 h-12 sm:w-20 sm:h-14 rounded-xl object-cover border shrink-0 {{ $isLight ? 'border-gray-200' : 'border-emerald-800' }}">
                                                <span
                                                    class="font-extrabold text-xs sm:text-sm uppercase {{ $isLight ? 'text-gray-800' : 'text-white' }}">
                                                    {{ $namaItem }}
                                                </span>
                                            </div>
                                        </td>
                                        <td
                                            class="py-4 px-3 text-right font-bold text-xs whitespace-nowrap {{ $isLight ? 'text-gray-700' : 'text-emerald-100' }}">
                                            RP {{ number_format($harga, 0, ',', '.') }} / HARI
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <div
                                                class="inline-flex items-center border rounded-lg px-1.5 py-0.5 gap-2 {{ $isLight ? 'border-gray-200 bg-white text-gray-800' : 'border-emerald-700/60 bg-emerald-950 text-emerald-100' }}">
                                                <button type="button" onclick="ubahJumlahKeranjang(this, -1)"
                                                    class="w-5 h-5 flex items-center justify-center text-xs font-bold rounded hover:bg-emerald-500/15 cursor-pointer">
                                                    −
                                                </button>
                                                <span
                                                    class="qty-value text-xs font-bold min-w-[14px] text-center">{{ $qty }}</span>
                                                <button type="button" onclick="ubahJumlahKeranjang(this, 1)"
                                                    class="w-5 h-5 flex items-center justify-center text-xs font-bold rounded hover:bg-emerald-500/15 cursor-pointer">
                                                    +
                                                </button>
                                            </div>
                                        </td>
                                        <td
                                            class="py-4 px-3 text-right font-extrabold text-xs sm:text-sm whitespace-nowrap row-subtotal {{ $isLight ? 'text-gray-900' : 'text-emerald-300' }}">
                                            RP {{ number_format($subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <button type="button" onclick="hapusItemKeranjang(this)" title="Hapus item"
                                                class="w-8 h-8 inline-flex items-center justify-center rounded-lg border transition cursor-pointer {{ $isLight ? 'border-rose-200 bg-rose-50 text-rose-500 hover:bg-rose-100' : 'border-rose-800/60 bg-rose-950/50 text-rose-400 hover:bg-rose-900/50' }}">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Baris Tombol Navigasi Bawah -->
                    <div class="mt-8 pt-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <button type="button" onclick="window.history.back()"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border text-xs font-extrabold uppercase tracking-wider transition cursor-pointer {{ $isLight ? 'border-[#1b5e3a] text-[#1b5e3a] hover:bg-emerald-50' : 'border-emerald-500 text-emerald-300 hover:bg-emerald-950' }}">
                            <span>←</span>
                            <span>KEMBALI</span>
                        </button>
                    </div>
                </div>

                <!-- KOLOM KANAN: DETAIL SEWA & RINGKASAN BIAYA -->
                <div class="lg:col-span-4 space-y-5">

                    <!-- Card Detail Sewa -->
                    <div class="mt-4 space-y-2.5 text-[11px] font-bold uppercase tracking-wide bg-emerald-300/10 rounded-2xl border p-5 sm:p-6 transition-colors {{ $isLight ? 'border-emerald-500 text-gray-700' : 'border-emerald-800/50 text-emerald-100' }}">
                        <div class="grid grid-cols-[135px_10px_1fr] items-center gap-1.5">
                            <span
                                class="inline-flex items-center gap-1.5 whitespace-nowrap {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
                                <span>🗓</span> TANGGAL SEWA
                            </span>
                            <span class="{{ $isLight ? 'text-gray-900' : 'text-white' }}">:</span>
                            <span
                                class="text-left {{ $isLight ? 'text-gray-900' : 'text-white' }}">{{ $tanggalSewa }}</span>
                        </div>

                        <div class="grid grid-cols-[135px_10px_1fr] items-center gap-1.5">
                            <span
                                class="inline-flex items-center gap-1.5 whitespace-nowrap {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
                                <span>🗓</span> TANGGAL KEMBALI
                            </span>
                            <span class="{{ $isLight ? 'text-gray-900' : 'text-white' }}">:</span>
                            <span
                                class="text-left {{ $isLight ? 'text-gray-900' : 'text-white' }}">{{ $tanggalKembali }}</span>
                        </div>

                        <div class="grid grid-cols-[135px_10px_1fr] items-center gap-1.5">
                            <span
                                class="inline-flex items-center gap-1.5 whitespace-nowrap {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
                                <span>🗓</span> LAMA SEWA
                            </span>
                            <span class="{{ $isLight ? 'text-gray-900' : 'text-white' }}">:</span>
                            <span class="text-left {{ $isLight ? 'text-gray-900' : 'text-white' }}">{{ $hariSewa }}
                                HARI</span>
                        </div>
                    </div>

                    <!-- Card Ringkasan Biaya & Ajukan Pesanan -->
                    <div
                        class="rounded-2xl border p-5 sm:p-6 shadow-sm space-y-4 transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                        <div
                            class="flex items-center gap-2 pb-3 border-b {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/70' }}">
                            <span
                                class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-bold {{ $isLight ? 'bg-emerald-100 text-[#1b5e3a]' : 'bg-emerald-900/80 text-emerald-300' }}">🧾</span>
                            <h2
                                class="text-xs sm:text-sm font-extrabold uppercase tracking-wider {{ $isLight ? 'text-[#164a2e]' : 'text-white' }}">
                                RINGKASAN BIAYA
                            </h2>
                        </div>

                        <div id="ringkasan-items"
                            class="space-y-2 text-[11px] font-bold uppercase {{ $isLight ? 'text-gray-700' : 'text-emerald-100/85' }}">
                            @foreach ($items as $item)
                                @php
                                    $namaItem = (string) data_get($item, 'nama', 'ALAT');
                                    $harga = (int) data_get($item, 'harga_sewa', 75000);
                                    $qty = max(1, (int) data_get($item, 'jumlah', 1));
                                    $totalItem = $harga * $qty * $hariSewa;
                                @endphp
                                <div class="flex items-start justify-between gap-2">
                                    <span>
                                        {{ $namaItem }} ({{ $qty }} X RP
                                        {{ number_format($harga, 0, ',', '.') }} X {{ $hariSewa }} HARI)
                                    </span>
                                    <span class="whitespace-nowrap">: RP
                                        {{ number_format($totalItem, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        @php
                            $grandTotal = collect($items)->sum(function ($item) use ($hariSewa) {
                                return (int) data_get($item, 'harga_sewa', 75000) *
                                    max(1, (int) data_get($item, 'jumlah', 1)) *
                                    $hariSewa;
                            });
                        @endphp

                        <div
                            class="pt-4 border-t flex items-center justify-between gap-2 {{ $isLight ? 'border-gray-200' : 'border-emerald-800/70' }}">
                            <span
                                class="text-xs sm:text-sm font-extrabold uppercase {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                                TOTAL
                            </span>
                            <span id="grand-total"
                                class="text-sm sm:text-base font-black uppercase {{ $isLight ? 'text-gray-900' : 'text-emerald-400' }}">
                                : RP {{ number_format($grandTotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <form id="form-ajukan-pesanan" action="{{ route('katalogalat.peminjaman') }}" method="POST">
                            @csrf
                            <input type="hidden" name="cart_items" id="cart-items-input">
                            <button type="submit"
                                class="w-full py-3.5 px-5 rounded-xl font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-md cursor-pointer {{ $isLight ? 'bg-[#175936] hover:bg-[#11462a] text-white' : 'bg-[#F5A623] hover:bg-[#e09515] text-[#0B251C]' }}">
                                <span>🗓</span>
                                <span>AJUKAN PESANAN</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>
        function formatRupiah(num) {
            return 'RP ' + Number(num || 0).toLocaleString('id-ID');
        }

        function hitungUlangKeranjang() {
            const rows = document.querySelectorAll('#keranjang-tbody .cart-row');
            const ringkasanEl = document.getElementById('ringkasan-items');
            const hiddenInput = document.getElementById('cart-items-input');
            let grandTotal = 0;
            let ringkasanHtml = '';
            const payloadItems = [];

            rows.forEach((row, idx) => {
                const numCell = row.querySelector('.row-number');
                if (numCell) numCell.innerText = idx + 1;

                const id = row.dataset.id || '';
                const nama = (row.dataset.nama || 'ALAT').toUpperCase();
                const harga = parseInt(row.dataset.harga || '0', 10);
                const lama = Math.max(1, parseInt(row.dataset.lama || '1', 10));
                const qty = Math.max(1, parseInt(row.querySelector('.qty-value')?.innerText || '1', 10));

                const subtotal = harga * qty;
                const totalPerItem = harga * qty * lama;
                grandTotal += totalPerItem;

                const subtotalEl = row.querySelector('.row-subtotal');
                if (subtotalEl) subtotalEl.innerText = formatRupiah(subtotal);

                ringkasanHtml += `
                <div class="flex items-start justify-between gap-2">
                    <span>${nama} (${qty} X ${formatRupiah(harga)} X ${lama} HARI)</span>
                    <span class="whitespace-nowrap">: ${formatRupiah(totalPerItem)}</span>
                </div>
            `;

                payloadItems.push({
                    id: id,
                    nama: nama,
                    harga_sewa: harga,
                    jumlah: qty,
                    lama_sewa: lama,
                    total: totalPerItem
                });
            });

            if (ringkasanEl) {
                ringkasanEl.innerHTML = rows.length > 0 ?
                    ringkasanHtml :
                    '<p class="text-center opacity-70 py-2">Tidak ada item di keranjang.</p>';
            }

            const grandTotalEl = document.getElementById('grand-total');
            if (grandTotalEl) grandTotalEl.innerText = ': ' + formatRupiah(grandTotal);

            if (hiddenInput) {
                hiddenInput.value = JSON.stringify(payloadItems);
            }
        }

        function ubahJumlahKeranjang(btn, delta) {
            const row = btn.closest('.cart-row');
            if (!row) return;
            const qtyEl = row.querySelector('.qty-value');
            if (!qtyEl) return;

            let nextQty = (parseInt(qtyEl.innerText || '1', 10) || 1) + delta;
            if (nextQty < 1) nextQty = 1;
            qtyEl.innerText = nextQty;
            hitungUlangKeranjang();
        }

        function hapusItemKeranjang(btn) {
            const row = btn.closest('.cart-row');
            if (!row) return;
            row.remove();
            hitungUlangKeranjang();
        }

        document.addEventListener('DOMContentLoaded', hitungUlangKeranjang);
    </script>
@endsection
