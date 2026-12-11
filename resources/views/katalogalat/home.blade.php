@extends('layouts.app')

@section('content')
    @php
        $tanggalHariIni = now()->format('Y-m-d');
        $tanggalSewa = request('tanggal_sewa');
        $tanggalKembali = request('tanggal_kembali');
    @endphp

    <div class="{{ $isLight ? 'bg-[#f1f7f3] text-gray-800' : 'bg-[#121c18] text-white' }} min-h-screen">

        <!-- HERO SECTION -->
        <section class="relative bg-[#182621] py-16 lg:py-24 overflow-hidden border-b border-emerald-900/40">

            <div class="absolute inset-0 z-0 opacity-30 mix-blend-overlay">
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=80"
                    alt="Mountain Background" class="w-full h-full object-cover">
            </div>

            <div class="absolute inset-0 bg-gradient-to-r from-[#121c18] via-[#121c18]/80 to-transparent z-0"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-8">

                <div
                    class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-semibold px-3 py-1.5 rounded-full">
                    <i data-lucide="tent" class="w-3.5 h-3.5"></i>
                    RENTAL ALAT PENDAKIAN
                </div>

                <div class="space-y-3 max-w-2xl">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight text-white">
                        Jelajahi Alam, <br>
                        <span class="text-emerald-400">Siapkan Perlengkapanmu</span>
                    </h1>

                    <p class="text-emerald-100/80 text-sm sm:text-base leading-relaxed">
                        Sewa berbagai alat pendakian dengan kualitas terjamin, terawat,
                        dan siap digunakan.
                    </p>
                </div>

                <!-- SEARCH BAR -->
                <form action="{{ route('home') }}" method="GET"
                    class="{{ $isLight ? 'bg-white/90 border-emerald-300 shadow-lg text-gray-800' : 'bg-[#182621]/90 border-emerald-600/30 shadow-xl text-white' }} backdrop-blur-md p-2 rounded-2xl border max-w-xl flex items-center transition-colors w-full">

                    <input type="hidden" name="tanggal_sewa" value="{{ $tanggalSewa }}">
                    <input type="hidden" name="tanggal_kembali" value="{{ $tanggalKembali }}">

                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="pl-3 {{ $isLight ? 'text-emerald-600' : 'text-emerald-400' }}">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>

                    <input type="text" name="cari" value="{{ request('cari') }}"
                        placeholder="Cari alat pendakian (contoh: tenda, carrier, sleeping bag)..."
                        class="w-full bg-transparent border-none {{ $isLight ? 'text-gray-900 placeholder:text-gray-400' : 'text-white placeholder:text-emerald-300/50' }} px-3 py-2 text-sm focus:outline-none">

                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition shadow-md cursor-pointer shrink-0">
                        Cari
                    </button>
                </form>

                <!-- NAVIGATION -->
                <div class="w-full flex justify-end pt-20 pb-20 font-sans">
                    <div id="nav-tabs"
                        class="bg-[#0B251C] p-1.5 rounded-2xl grid grid-cols-1 sm:grid-cols-2 gap-1.5 shadow-lg">

                        <a href="{{ route('home') }}"
                            class="nav-item flex items-center justify-center gap-2.5 py-3.5 px-5 rounded-xl font-semibold text-sm transition-all duration-200 bg-[#F5A623] text-[#0B251C] shadow-md">

                            <i data-lucide="tent" class="w-5 h-5"></i>
                            <span>Katalog Alat Pendakian</span>

                            <span
                                class="badge text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-black/15 text-[#0B251C]">
                                SEWA
                            </span>
                        </a>

                        <a href="{{ route('vendor.home') }}"
                            class="nav-item flex items-center justify-center gap-2.5 py-3.5 px-5 rounded-xl font-semibold text-sm transition-all duration-200 text-gray-300 hover:text-white hover:bg-white/5">

                            <i data-lucide="mountain" class="w-5 h-5"></i>
                            <span>Vendor & Destinasi Gunung</span>

                            <span
                                class="badge text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#133B2E] text-emerald-400">
                                DIREKTORI
                            </span>
                        </a>

                    </div>
                </div>

            </div>
        </section>

        <!-- MAIN CONTENT -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10 w-full">

            <!-- KATEGORI -->
            <section class="space-y-4">

                <div>
                    <h2 class="text-xl font-bold {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                        Kategori Alat Pendakian
                    </h2>

                    <p class="text-xs sm:text-sm {{ $isLight ? 'text-gray-500' : 'text-emerald-100/70' }}">
                        Pilih kategori untuk menemukan perlengkapan yang kamu butuhkan.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">

                    @foreach ($categories as $category)
                        @php
                            $isActive = request('category') === $category['slug'];
                        @endphp

                        <a href="{{ route(
                            'home',
                            array_merge(request()->only('tanggal_sewa', 'tanggal_kembali', 'cari'), ['category' => $category['slug']]),
                        ) }}"
                            class="{{ $isActive
                                ? 'border-emerald-500 bg-emerald-950/40 ring-2 ring-emerald-500/50'
                                : ($isLight
                                    ? 'bg-white border-gray-200 hover:border-emerald-400 shadow-sm'
                                    : 'bg-[#182621] border-emerald-900/60 hover:border-emerald-500/50 shadow-md') }}
                                border rounded-2xl p-5 text-center transition group flex flex-col items-center justify-center gap-3">

                            <div
                                class="{{ $isLight ? 'bg-emerald-50' : 'bg-emerald-950/60 group-hover:bg-emerald-900/60' }} text-emerald-600 p-3 rounded-xl transition">
                                <i data-lucide="{{ $category['icon'] }}" class="w-6 h-6"></i>
                            </div>

                            <div>
                                <h4 class="text-sm font-semibold {{ $isLight ? 'text-gray-800' : 'text-white' }}">
                                    {{ $category['name'] }}
                                </h4>

                                <span class="text-[11px] {{ $isLight ? 'text-gray-500' : 'text-emerald-300/70' }}">
                                    {{ $category['total'] }}
                                </span>
                            </div>

                        </a>
                    @endforeach

                </div>
            </section>

            <!-- KATALOG PRODUK -->
            <section class="space-y-4">

                <!-- HEADER KATALOG DAN FILTER TANGGAL -->
                <div
                    class="{{ $isLight ? 'bg-[#e8f1eb] border-emerald-200' : 'bg-[#182621] border-emerald-900/60' }} flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 rounded-2xl border">

                    <div>
                        <h2 class="text-xl font-bold {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                            Katalog Alat Pendakian
                        </h2>

                        <p class="text-xs sm:text-sm {{ $isLight ? 'text-gray-500' : 'text-emerald-100/70' }}">
                            Pilih tanggal sewa dan tanggal kembali perlengkapan pendakian.
                        </p>
                    </div>

                    <!-- FORM TANGGAL -->
                    <form action="{{ route('home') }}" method="GET" id="filter-form"
                        class="flex flex-wrap items-end gap-3">

                        <!-- TANGGAL SEWA -->
                        <div class="space-y-1">

                            <label for="tanggal_sewa"
                                class="block text-xs font-semibold {{ $isLight ? 'text-gray-700' : 'text-emerald-200' }}">

                                <i data-lucide="calendar-check" class="w-3.5 h-3.5 inline"></i>
                                Tanggal Sewa
                            </label>

                            <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="{{ $tanggalSewa }}"
                                min="{{ $tanggalHariIni }}" required
                                class="{{ $isLight ? 'bg-white border-gray-300 text-gray-800' : 'bg-[#121c18] border-emerald-600/40 text-white' }} border rounded-xl px-3 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">

                        </div>

                        <!-- TANGGAL KEMBALI -->
                        <div class="space-y-1">

                            <label for="tanggal_kembali"
                                class="block text-xs font-semibold {{ $isLight ? 'text-gray-700' : 'text-emerald-200' }}">

                                <i data-lucide="calendar-clock" class="w-3.5 h-3.5 inline"></i>
                                Tanggal Kembali
                            </label>

                            <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ $tanggalKembali }}"
                                min="{{ $tanggalSewa && $tanggalSewa >= $tanggalHariIni ? $tanggalSewa : $tanggalHariIni }}"
                                required
                                class="{{ $isLight ? 'bg-white border-gray-300 text-gray-800' : 'bg-[#121c18] border-emerald-600/40 text-white' }} border rounded-xl px-3 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">

                        </div>

                        <!-- PERTAHANKAN FILTER KATEGORI -->
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        <!-- PERTAHANKAN PENCARIAN -->
                        @if (request('cari'))
                            <input type="hidden" name="cari" value="{{ request('cari') }}">
                        @endif

                        <!-- TOMBOL TERAPKAN -->
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">

                            Terapkan
                        </button>

                        <!-- RESET TANGGAL -->
                        <a href="{{ route('home', request()->only('category', 'cari')) }}"
                            class="{{ $isLight ? 'bg-white border-gray-300 text-gray-700 hover:bg-emerald-50' : 'bg-[#121c18] border-emerald-600/40 text-emerald-200 hover:bg-emerald-900/60' }} border text-xs font-medium px-4 py-2.5 rounded-xl transition">

                            Reset Tanggal
                        </a>

                    </form>
                </div>

                <!-- JUDUL KATEGORI -->
                @if ($tanggalSewa && $tanggalKembali)
                    <div class="mb-6">

                        <h3
                            class="text-3xl font-extrabold tracking-wide text-amber-500 uppercase font-serif drop-shadow-sm">
                            {{ $selectedCategory ? ucfirst($selectedCategory) : 'Semua Kategori' }}
                        </h3>

                        <div class="w-24 h-1 bg-amber-500/60 rounded-full mt-1"></div>

                    </div>
                @endif

                <!-- LIST PRODUK -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                    @foreach ($products as $index => $product)
                        <div
                            class="{{ $isLight ? 'bg-white border-gray-200 hover:border-emerald-400 shadow-sm' : 'bg-[#182621] border-emerald-900/60 hover:border-emerald-600/40 shadow-md' }} border rounded-2xl p-4 flex flex-col justify-between transition">

                            <!-- GAMBAR DAN DETAIL PRODUK -->
                            <div class="flex items-start gap-4">

                                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                    class="w-24 h-24 rounded-xl object-cover {{ $isLight ? 'border-gray-200' : 'border-emerald-900/80' }} border shrink-0">

                                <div class="flex-1 space-y-1">

                                    <h4 class="text-base font-bold {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                                        {{ $product['name'] }}
                                    </h4>

                                    <div
                                        class="{{ $isLight ? 'text-emerald-700' : 'text-emerald-400' }} font-bold text-sm">

                                        Rp {{ $product['price'] }}

                                        <span
                                            class="text-xs font-normal {{ $isLight ? 'text-gray-500' : 'text-emerald-100/60' }}">
                                            / hari
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <!-- KONTROL SEWA SELALU MUNCUL -->
                            <div
                                class="mt-4 pt-3 border-t {{ $isLight ? 'border-gray-100' : 'border-emerald-900/40' }} space-y-3">

                                <form action="{{ route('katalogalat.keranjang') }}" method="GET" class="space-y-3">

                                    <!-- DATA PRODUK -->
                                    <input type="hidden" name="product_name" value="{{ $product['name'] }}">

                                    <input type="hidden" name="harga" value="{{ $product['price'] }}">

                                    <!-- DATA TANGGAL -->
                                    <input type="hidden" name="tanggal_sewa" value="{{ $tanggalSewa }}">

                                    <input type="hidden" name="tanggal_kembali" value="{{ $tanggalKembali }}">

                                    <!-- JUMLAH UNIT -->

                                    <!-- JUMLAH UNIT + / - -->
                                    <div
                                        class="flex items-center justify-between text-xs font-medium {{ $isLight ? 'text-gray-700' : 'text-emerald-200' }}">

                                        <span>Jumlah unit:</span>

                                        <div class="flex items-center gap-3">

                                            <!-- TOMBOL MINUS -->
                                            <button type="button"
                                                class="btn-qty-minus w-8 h-8 rounded-lg flex items-center justify-center transition
            {{ $isLight ? 'bg-gray-100 hover:bg-gray-200 text-gray-700' : 'bg-emerald-950 hover:bg-emerald-900 text-emerald-300' }}">
                                                <i data-lucide="minus" class="w-4 h-4"></i>
                                            </button>

                                            <!-- JUMLAH -->
                                            <input type="number" name="qty" value="1" min="1"
                                                max="10" readonly
                                                class="qty-input w-10 text-center bg-transparent border-none font-bold text-sm
            {{ $isLight ? 'text-gray-800' : 'text-white' }} focus:outline-none">

                                            <!-- TOMBOL PLUS -->
                                            <button type="button"
                                                class="btn-qty-plus w-8 h-8 rounded-lg flex items-center justify-center transition
            {{ $isLight ? 'bg-emerald-100 hover:bg-emerald-200 text-emerald-700' : 'bg-emerald-900/60 hover:bg-emerald-800 text-emerald-300' }}">
                                                <i data-lucide="plus" class="w-4 h-4"></i>
                                            </button>

                                        </div>
                                    </div>


                                    <!-- TOMBOL SEWA -->
                                    <button type="submit"
                                        class="w-full bg-[#0f382b] hover:bg-[#164e3d] text-emerald-100 text-xs font-bold py-3 rounded-xl transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">

                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>

                                        Sewa Sekarang

                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>

                                    </button>

                                </form>

                            </div>

                        </div>
                    @endforeach

                </div>

            </section>

        </main>

    </div>

    <!-- JAVASCRIPT VALIDASI TANGGAL -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tanggalSewa = document.getElementById('tanggal_sewa');
            const tanggalKembali = document.getElementById('tanggal_kembali');
            const filterForm = document.getElementById('filter-form');

            if (!tanggalSewa || !tanggalKembali) return;

            // TANGGAL SEKARANG SESUAI WAKTU LOKAL BROWSER
            const sekarang = new Date();

            const localToday = new Date(
                sekarang.getTime() - sekarang.getTimezoneOffset() * 60000
            ).toISOString().slice(0, 10);

            // TANGGAL SEWA TIDAK BOLEH KURANG DARI HARI INI
            tanggalSewa.min = localToday;

            // TANGGAL KEMBALI MINIMAL SAMA DENGAN TANGGAL SEWA
            function updateTanggalKembali() {

                tanggalKembali.min = tanggalSewa.value || localToday;

                if (
                    tanggalKembali.value &&
                    tanggalKembali.value < tanggalKembali.min
                ) {
                    tanggalKembali.value = '';
                }

            }

            tanggalSewa.addEventListener('change', updateTanggalKembali);

            updateTanggalKembali();

            // VALIDASI SEBELUM FILTER DIKIRIM
            if (filterForm) {

                filterForm.addEventListener('submit', function(event) {

                    if (!tanggalSewa.value || !tanggalKembali.value) {

                        event.preventDefault();

                        alert('Silakan pilih tanggal sewa dan tanggal kembali terlebih dahulu.');

                        return;
                    }

                    if (tanggalSewa.value < localToday) {

                        event.preventDefault();

                        alert('Tanggal sewa tidak boleh sebelum hari ini.');

                        return;
                    }

                    if (tanggalKembali.value < tanggalSewa.value) {

                        event.preventDefault();

                        alert('Tanggal kembali tidak boleh sebelum tanggal sewa.');

                        return;
                    }

                });

            }

        });



// KONTROL JUMLAH UNIT (+ / -)
document.querySelectorAll('form').forEach(function(form) {

    const minus = form.querySelector('.btn-qty-minus');
    const plus = form.querySelector('.btn-qty-plus');
    const qtyInput = form.querySelector('.qty-input');

    if (!minus || !plus || !qtyInput) return;

    minus.addEventListener('click', function() {
        let qty = parseInt(qtyInput.value) || 1;

        if (qty > 1) {
            qtyInput.value = qty - 1;
        }
    });

    plus.addEventListener('click', function() {
        let qty = parseInt(qtyInput.value) || 1;

        if (qty < 10) {
            qtyInput.value = qty + 1;
        }
    });

});

    </script>
@endsection
