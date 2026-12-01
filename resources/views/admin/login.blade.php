@extends('layouts.app')

@section('content')
    @php
        $isLight = session('theme', 'dark') === 'light';
    @endphp

    <div id="admin-login-page" data-theme="{{ $isLight ? 'light' : 'dark' }}"
        class="relative flex min-h-screen flex-col justify-between overflow-hidden bg-[#072118] text-white">
        {{-- BACKGROUND PEGUNUNGAN & OVERLAY HIJAU TUA --}}
        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=80"
            alt="Background Basecamp Pegunungan" class="absolute inset-0 h-full w-full object-cover object-center opacity-40">
        <div class="absolute inset-0"
            style="background: linear-gradient(125deg, rgba(6, 34, 25, 0.94) 0%, rgba(10, 48, 36, 0.86) 50%, rgba(5, 26, 19, 0.94) 100%);">
        </div>



        {{-- MAIN CONTENT (2 KOLOM: INFO KIRI + CARD LOGIN KANAN) --}}
        <main class="relative z-10 mx-auto my-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- KOLOM KIRI: BRANDING & INFORMASI SISTEM --}}
                <div class="lg:col-span-6">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/15 px-3.5 py-1 text-[11px] font-bold tracking-wider text-amber-300 uppercase backdrop-blur-xs">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        OPERATOR BASECAMP &amp; LOGISTICS
                    </span>

                    <h1
                        class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-[42px] lg:leading-[1.15]">
                        Pusat Kontrol Rental &amp; Logistik Pendakian
                    </h1>

                    <p class="mt-4 max-w-lg text-sm leading-relaxed text-emerald-100/80 sm:text-[15px]">
                        Akses terenkripsi khusus pengelola pos basecamp, staf verifikasi perlengkapan, dan manajemen armada
                        outdoor HikeMate.
                    </p>

                    {{-- 2 Feature Cards --}}
                    <div class="mt-7 space-y-3.5">
                        <div
                            class="flex items-start gap-3.5 rounded-2xl border border-emerald-400/15 bg-[#061c14]/70 p-4 backdrop-blur-md">
                            <div
                                class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-400/15 text-amber-300">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xs font-bold text-white sm:text-sm">Sinkronisasi Stok Real-Time</h2>
                                <p class="mt-0.5 text-xs leading-relaxed text-emerald-100/70">
                                    Ketersediaan tenda, carrier, matras, dan kompor langsung terhubung.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3.5 rounded-2xl border border-emerald-400/15 bg-[#061c14]/70 p-4 backdrop-blur-md">
                            <div
                                class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-400/15 text-amber-300">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xs font-bold text-white sm:text-sm">Verifikasi Identitas &amp; Jaminan</h2>
                                <p class="mt-0.5 text-xs leading-relaxed text-emerald-100/70">
                                    Validasi KTP/SIM pendaki dan status pencairan deposit sewa cepat.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Keamanan Kiri --}}
                    <div
                        class="mt-5 inline-flex items-center gap-2 rounded-lg border border-emerald-400/15 bg-[#061c14]/60 px-3 py-2 text-[11px] text-emerald-200/75">
                        <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Dilindungi standar keamanan transaksi dan audit log basecamp berlisensi</span>
                    </div>
                </div>

                {{-- KOLOM KANAN: FORM CARD LOGIN PORTAL ADMIN --}}
                <div class="lg:col-span-6">
                    <div id="login-card"
                        class="relative overflow-hidden rounded-3xl border shadow-2xl transition-colors duration-300 {{ $isLight ? 'border-slate-200/90 bg-white text-slate-900' : 'border-emerald-900/70 bg-[#0b1f18] text-slate-100 shadow-black/50' }}">
                        {{-- Garis Aksen Hijau-Kuning di Atas Kartu --}}
                        <div class="h-1.5 w-full bg-gradient-to-r from-[#0f5c41] via-emerald-500 to-amber-400"></div>

                        <div class="p-6 sm:p-8">
                            {{-- Badge Atas & Versi OS --}}
                            <div class="flex items-center justify-between gap-2">
                                <span id="login-auth-badge"
                                    class="rounded-md px-2.5 py-1 text-[10px] font-extrabold tracking-wider uppercase {{ $isLight ? 'bg-amber-50 text-amber-700' : 'bg-amber-950/70 text-amber-300 border border-amber-800/50' }}">
                                    AUTENTIKASI STAF &amp; OPERATOR
                                </span>
                                <span class="text-[11px] font-semibold text-slate-400">
                                    HikeMate OS v3.4
                                </span>
                            </div>

                            <h2 id="login-card-title"
                                class="mt-3 text-2xl font-extrabold tracking-tight {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                                Login Portal Admin
                            </h2>
                            <p id="login-card-subtitle"
                                class="mt-1 text-xs {{ $isLight ? 'text-slate-500' : 'text-emerald-100/65' }}">
                                Masukkan kredensial akun operator basecamp Anda untuk memulai shift kerja.
                            </p>

                            {{-- Error Alert Jika Login Gagal --}}
                            @if ($errors->any())
                                <div
                                    class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-600 dark:text-rose-300">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            {{-- FORM LOGIN --}}
                            <form method="POST" action="{{ route('admin.dashboard') }}" class="mt-6 space-y-4">
                                @csrf

                                {{-- Input Username / Nama Pengguna --}}
                                <div>
                                    <label for="username"
                                        class="login-label block text-[11px] font-bold tracking-wider uppercase {{ $isLight ? 'text-slate-600' : 'text-emerald-200/80' }}">
                                        NAMA LENGKAP / NAMA PENGGUNA
                                    </label>
                                    <div class="relative mt-1.5">
                                        <span
                                            class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </span>
                                        <input id="username" name="username" type="text" value="{{ old('username') }}"
                                            required autofocus placeholder="Masukkan nama admin/petugas"
                                            class="login-input w-full rounded-xl border py-2.5 pr-4 pl-10 text-xs transition focus:border-[#0f5c41] focus:ring-2 focus:ring-[#0f5c41]/20 focus:outline-none sm:text-sm {{ $isLight ? 'border-slate-200 bg-slate-50/70 text-slate-900 placeholder-slate-400 focus:bg-white' : 'border-emerald-900/80 bg-[#081712] text-slate-100 placeholder-emerald-200/35 focus:bg-[#091c15]' }}">
                                    </div>
                                </div>

                                {{-- Input Kata Sandi --}}
                                <div>
                                    <div class="flex items-center justify-between">
                                        <label for="password"
                                            class="login-label block text-[11px] font-bold tracking-wider uppercase {{ $isLight ? 'text-slate-600' : 'text-emerald-200/80' }}">
                                            KATA SANDI
                                        </label>
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}"
                                                class="text-[11px] font-semibold text-[#0f5c41] dark:text-emerald-400 underline hover:opacity-80">
                                                Lupa PIN Akses?
                                            </a>
                                        @else
                                            <a href="#lupa-pin"
                                                class="text-[11px] font-semibold text-[#0f5c41] dark:text-emerald-400 underline hover:opacity-80">
                                                Lupa PIN Akses?
                                            </a>
                                        @endif
                                    </div>

                                    <div class="relative mt-1.5">
                                        <span
                                            class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                        </span>
                                        <input id="password" name="password" type="password" required
                                            placeholder="Masukkan kata sandi"
                                            class="login-input w-full rounded-xl border py-2.5 pr-10 pl-10 text-xs transition focus:border-[#0f5c41] focus:ring-2 focus:ring-[#0f5c41]/20 focus:outline-none sm:text-sm {{ $isLight ? 'border-slate-200 bg-slate-50/70 text-slate-900 placeholder-slate-400 focus:bg-white' : 'border-emerald-900/80 bg-[#081712] text-slate-100 placeholder-emerald-200/35 focus:bg-[#091c15]' }}">
                                        <button type="button" onclick="togglePasswordVisibility()"
                                            aria-label="Tampilkan atau sembunyikan kata sandi"
                                            class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-emerald-200 cursor-pointer">
                                            <svg id="eye-open" class="h-4 w-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <svg id="eye-closed" class="hidden h-4 w-4" fill="none"
                                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                {{-- Checkbox Simpan Sesi & IP Perangkat --}}
                                <div class="flex items-center justify-between pt-1">
                                    <label
                                        class="inline-flex items-center gap-2 text-xs text-slate-500 dark:text-emerald-100/70 cursor-pointer select-none">
                                        <input type="checkbox" name="remember"
                                            class="h-4 w-4 rounded border-slate-300 text-[#0f5c41] focus:ring-[#0f5c41]">
                                        <span>Simpan sesi login di perangkat kasir ini</span>
                                    </label>

                                    <span class="text-[10px] font-mono text-slate-400">
                                        IP: {{ request()->ip() ?? '192.168.1.104' }}
                                    </span>
                                </div>

                                {{-- Tombol Submit --}}
                                <button type="submit"
                                    class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0f5c41] px-4 py-3 text-xs font-bold text-white shadow-lg shadow-[#0f5c41]/25 transition hover:bg-[#147251] sm:text-sm cursor-pointer">
                                    <span>Masuk ke Dashboard Basecamp</span>
                                    <span>&rarr;</span>
                                </button>
                                <div class="flex justify-center mt-6">
                                    <a href="{{ route('home') }}"
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold shadow-lg transition-all duration-300 hover:-translate-y-1 active:scale-95

                                        {{ $isLight
                                            ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-emerald-500/20 hover:from-emerald-600 hover:to-teal-600'
                                            : 'bg-gradient-to-r from-emerald-700 to-teal-600 text-emerald-50 shadow-emerald-900/40 hover:from-emerald-600 hover:to-teal-500' }}">

                                        <i class="fa-solid fa-house"></i>
                                        Kembali ke Halaman Utama
                                    </a>
                                </div>

                            </form>

                            {{-- Kotak Peringatan Keamanan Kuning --}}
                            <div id="login-warning-box"
                                class="mt-5 flex items-start gap-2.5 rounded-xl border p-3 text-[11px] leading-relaxed {{ $isLight ? 'border-amber-200/90 bg-amber-50/80 text-amber-900' : 'border-amber-700/40 bg-amber-950/40 text-amber-200/90' }}">
                                <span class="mt-0.5 text-amber-500">▲</span>
                                <p>
                                    <strong>Peringatan Keamanan:</strong> Akses portal ini dipantau secara ketat. Dilarang
                                    memberikan PIN shift kepada pihak ketiga tanpa otorisasi Supervisor Basecamp.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- BOTTOM STATUS BAR --}}
        <footer class="relative z-10 border-t border-white/10 bg-[#051811]/85 backdrop-blur-md">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 text-[11px] text-emerald-100/80 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Status Hari Ini: <strong class="text-white">18 Pesanan Siap Diambil di Basecamp</strong>
                    </span>
                    <span class="hidden sm:inline text-white/20">|</span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="text-amber-300">🛡</span>
                        94% Armada Siap Pakai &amp; Steril
                    </span>
                    <span class="hidden sm:inline text-white/20">|</span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="text-amber-300">🕒</span>
                        Jam Operasional Pos: 08.00 - 21.00 WIB
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-emerald-200/75">
                        Hubungi Supervisor IT: <strong class="text-white">+62 812-3456-7890 (Internal ext. 4)</strong>
                    </span>
                    <span
                        class="rounded border border-emerald-400/25 bg-emerald-400/10 px-2 py-0.5 text-[10px] font-bold tracking-wider text-emerald-300 uppercase">
                        SSL 256-BIT ENCRYPTED
                    </span>
                </div>
            </div>
        </footer>
    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);
        }

        function applyLoginTheme(theme) {
            const isLight = theme === 'light';
            const page = document.getElementById('admin-login-page');
            const card = document.getElementById('login-card');
            const title = document.getElementById('login-card-title');
            const subtitle = document.getElementById('login-card-subtitle');
            const authBadge = document.getElementById('login-auth-badge');
            const warningBox = document.getElementById('login-warning-box');

            page.dataset.theme = theme;

            document.getElementById('login-icon-sun').classList.toggle('hidden', isLight);
            document.getElementById('login-icon-moon').classList.toggle('hidden', !isLight);
            document.getElementById('login-theme-label').textContent = isLight ? 'Mode Gelap' : 'Mode Terang';

            // Card Login
            card.classList.toggle('border-slate-200/90', isLight);
            card.classList.toggle('bg-white', isLight);
            card.classList.toggle('text-slate-900', isLight);
            card.classList.toggle('border-emerald-900/70', !isLight);
            card.classList.toggle('bg-[#0b1f18]', !isLight);
            card.classList.toggle('text-slate-100', !isLight);

            title.classList.toggle('text-slate-900', isLight);
            title.classList.toggle('text-white', !isLight);
            subtitle.classList.toggle('text-slate-500', isLight);
            subtitle.classList.toggle('text-emerald-100/65', !isLight);

            authBadge.classList.toggle('bg-amber-50', isLight);
            authBadge.classList.toggle('text-amber-700', isLight);
            authBadge.classList.toggle('bg-amber-950/70', !isLight);
            authBadge.classList.toggle('text-amber-300', !isLight);

            document.querySelectorAll('.login-label').forEach((el) => {
                el.classList.toggle('text-slate-600', isLight);
                el.classList.toggle('text-emerald-200/80', !isLight);
            });

            document.querySelectorAll('.login-input').forEach((el) => {
                el.classList.toggle('border-slate-200', isLight);
                el.classList.toggle('bg-slate-50/70', isLight);
                el.classList.toggle('text-slate-900', isLight);
                el.classList.toggle('border-emerald-900/80', !isLight);
                el.classList.toggle('bg-[#081712]', !isLight);
                el.classList.toggle('text-slate-100', !isLight);
            });

            warningBox.classList.toggle('border-amber-200/90', isLight);
            warningBox.classList.toggle('bg-amber-50/80', isLight);
            warningBox.classList.toggle('text-amber-900', isLight);
            warningBox.classList.toggle('border-amber-700/40', !isLight);
            warningBox.classList.toggle('bg-amber-950/40', !isLight);
            warningBox.classList.toggle('text-amber-200/90', !isLight);
        }

        function toggleLoginTheme() {
            const page = document.getElementById('admin-login-page');
            const nextTheme = page.dataset.theme === 'light' ? 'dark' : 'light';

            applyLoginTheme(nextTheme);

            fetch('/theme/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    theme: nextTheme
                })
            }).catch(() => {});
        }
    </script>
@endsection
