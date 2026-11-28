
@extends('layouts.app')

@section('content')



<div id="modal-sukses-offline"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-[2px] {{ ($bukaOffline ?? false) ? '' : 'hidden' }}"
    role="dialog" aria-modal="true">

    <div class="w-full max-w-md rounded-2xl border-2 p-6 sm:p-8 text-center shadow-2xl transition-colors space-y-4 {{ $isLight ? 'bg-white border-[#22a05b] text-gray-800' : 'bg-[#12221b] border-emerald-400 text-emerald-50' }}">

        <!-- Icon Clipboard + Check -->
        <div class="mx-auto w-24 h-24 flex items-center justify-center {{ $isLight ? 'text-[#1b7a46]' : 'text-emerald-400' }}">
            <svg class="w-20 h-20" viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <rect x="24" y="12" width="36" height="48" rx="6" />
                <path d="M33 12V9a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v3" />
                <line x1="33" y1="26" x2="51" y2="26" />
                <line x1="33" y1="36" x2="51" y2="36" />
                <line x1="33" y1="46" x2="44" y2="46" />
                <circle cx="23" cy="57" r="11" fill="{{ $isLight ? '#ffffff' : '#12221b' }}" />
                <path d="M18.5 57l3 3 6-6" />
                <path d="M64 44l5-3M65 50h6M63 55l4 3" stroke-width="2.2" />
            </svg>
        </div>

        <h2 class="text-lg sm:text-xl font-black uppercase tracking-wide {{ $isLight ? 'text-gray-900' : 'text-white' }}">
            PENGAJUAN BERHASIL DIKIRIM!
        </h2>

        <p class="text-[11px] sm:text-xs font-semibold uppercase leading-relaxed max-w-sm mx-auto {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
            PESANAN KAMU TELAH DIKIRIM KE ADMIN TOKO. SILAHKAN DATANG KE TOKO DAN TEMUI ADMIN UNTUK MELANJUTKAN PROSES PEMINJAMAN.
        </p>

        <div class="pt-1 space-y-2">
            <div class="text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-900' : 'text-emerald-100' }}">
                NO. PEMESANAN
            </div>
            <div class="inline-block px-5 py-2.5 rounded-xl font-black text-sm sm:text-base tracking-wider {{ $isLight ? 'bg-[#d8f5e5] text-[#176b3d]' : 'bg-emerald-950 text-emerald-300 border border-emerald-700/60' }}">
                <span id="kode-pemesanan-offline">{{ $kodePemesanan }}</span>
            </div>
        </div>

        <div class="pt-3 flex flex-col items-center gap-3">
            <button type="button" onclick="document.getElementById('modal-sukses-offline').classList.add('hidden')"
                class="w-36 py-2.5 px-4 rounded-xl border text-xs font-extrabold uppercase tracking-wider transition cursor-pointer {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 hover:bg-gray-50' : 'bg-[#0e1b15] border-emerald-800 text-emerald-200 hover:bg-emerald-950' }}">
                BATAL
            </button>

            <a href="{{ url('/home') }}"
                class="w-full max-w-xs py-3.5 px-5 rounded-xl text-xs font-extrabold uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-md {{ $isLight ? 'bg-[#175936] hover:bg-[#11462a] text-white' : 'bg-[#F5A623] hover:bg-[#e09515] text-[#0B251C]' }}">
                <span>🏠</span>
                <span>KEMBALI KE BERANDA</span>
            </a>
        </div>

    </div>
</div>

@endsection