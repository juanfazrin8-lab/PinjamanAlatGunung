@php
    $isLight = $isLight ?? true;
    $kodePemesanan = $kodePemesanan ?? session('kode_pemesanan', 'HM-20261012-0001');
    $waToko = $waToko ?? '6281234567890';
    $pesanWa = urlencode("Halo Admin, saya ingin konfirmasi pengajuan sewa alat dengan No. Pemesanan: {$kodePemesanan}");
@endphp

<div id="modal-sukses-online"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-[2px] {{ ($bukaOnline ?? false) ? '' : 'hidden' }}"
    role="dialog" aria-modal="true">

    <div class="w-full max-w-md rounded-2xl border-2 p-6 sm:p-8 text-center shadow-2xl transition-colors space-y-4 {{ $isLight ? 'bg-white border-[#22a05b] text-gray-800' : 'bg-[#12221b] border-emerald-400 text-emerald-50' }}">

        <!-- Icon WhatsApp + Check -->
        <div class="mx-auto w-24 h-24 flex items-center justify-center {{ $isLight ? 'text-[#1b8a4e]' : 'text-emerald-400' }}">
            <svg class="w-20 h-20" viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M44 12a24 24 0 0 1 20.6 36.2L68 62l-14.2-3.4A24 24 0 1 1 44 12z" />
                <path d="M36.5 29.5c-.6-1.4-1.2-1.4-1.8-1.4h-1.5c-.5 0-1.4.2-2.1 1-.7.8-2.7 2.6-2.7 6.4s2.8 7.4 3.2 7.9c.4.5 5.4 8.5 13.3 11.6 6.6 2.6 7.9 2.1 9.3 2 1.4-.1 4.5-1.8 5.1-3.6.6-1.8.6-3.3.4-3.6-.2-.3-.7-.5-1.5-.9-.8-.4-4.5-2.2-5.2-2.5-.7-.3-1.2-.4-1.7.4-.5.8-2 2.5-2.4 3-.4.5-.9.6-1.7.2-.8-.4-3.3-1.2-6.3-3.9-2.3-2.1-3.9-4.7-4.4-5.5-.4-.8 0-1.2.3-1.6.3-.3.8-.9 1.2-1.3.4-.4.5-.7.8-1.2.3-.5.1-1-.1-1.4-.2-.4-1.8-4.3-2.4-5.7z" stroke-width="2.2" />
                <circle cx="22" cy="56" r="11" fill="{{ $isLight ? '#ffffff' : '#12221b' }}" />
                <path d="M17.5 56l3 3 6-6" />
                <path d="M65 22l5-3M66 28h6M64 33l4 3" stroke-width="2.2" />
            </svg>
        </div>

        <h2 class="text-lg sm:text-xl font-black uppercase tracking-wide {{ $isLight ? 'text-gray-900' : 'text-white' }}">
            LANJUT KE WHATSAPP TOKO
        </h2>

        <p class="text-[11px] sm:text-xs font-semibold uppercase leading-relaxed max-w-sm mx-auto {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
            KAMU AKAN DI ARAHKAN KE WHATSAPP TOKO UNTUK MELANJUTKAN PROSES PEMESANAN. PASTIKAN DATA PESANAN KAMU SESUAI.
        </p>

        <div class="pt-1 space-y-2">
            <div class="text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-900' : 'text-emerald-100' }}">
                NO. PEMESANAN
            </div>
            <div class="inline-block px-5 py-2.5 rounded-xl font-black text-sm sm:text-base tracking-wider {{ $isLight ? 'bg-[#d8f5e5] text-[#176b3d]' : 'bg-emerald-950 text-emerald-300 border border-emerald-700/60' }}">
                <span id="kode-pemesanan-online">{{ $kodePemesanan }}</span>
            </div>
        </div>

        <div class="pt-3 flex flex-col items-center gap-3">
            <button type="button" onclick="document.getElementById('modal-sukses-online').classList.add('hidden')"
                class="w-36 py-2.5 px-4 rounded-xl border text-xs font-extrabold uppercase tracking-wider transition cursor-pointer {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 hover:bg-gray-50' : 'bg-[#0e1b15] border-emerald-800 text-emerald-200 hover:bg-emerald-950' }}">
                BATAL
            </button>

            <a id="link-wa-online" href="https://wa.me/{{ $waToko }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer"
                class="w-full max-w-xs py-3.5 px-5 rounded-xl text-xs font-extrabold uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-md {{ $isLight ? 'bg-[#175936] hover:bg-[#11462a] text-white' : 'bg-[#F5A623] hover:bg-[#e09515] text-[#0B251C]' }}">
                <span>💬</span>
                <span>BUKA WHATSAPP</span>
            </a>
        </div>

    </div>
</div>