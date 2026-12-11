<!-- Navbar -->
<header
    class="{{ $isLight ? 'bg-[#f1f7f3] text-gray-800 border-emerald-200' : 'bg-[#121c18] text-white border-emerald-900/40' }} border-b sticky top-0 z-50 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">

        <!-- Brand Logo -->
        <div class="flex items-center gap-3">
            <div class="bg-amber-500 p-2 rounded-xl text-[#121c18] flex items-center justify-center font-bold shadow-md">
                <i data-lucide="mountain" class="w-6 h-6"></i>
            </div>
            <div>
                <!-- Teks HikeMate berubah dinamis: Gelap saat Light Mode, Putih saat Dark Mode -->
                <span
                    class="text-xl font-extrabold tracking-tight {{ $isLight ? 'text-gray-900' : 'text-white' }} block leading-none">HikeMate</span>
                <span class="text-[10px] tracking-widest text-emerald-500 font-semibold uppercase">STORE &
                    DIRECTORY</span>
            </div>
        </div>

        <!-- Right Actions -->
        <div class="flex items-center gap-4">

            <!-- Tombol Keranjang Belanja -->
            <button type="button" onclick="toggleCartModal()"
                class="relative {{ $isLight ? 'text-gray-600 hover:text-gray-900' : 'text-emerald-300 hover:text-white' }} transition p-2 cursor-pointer"
                title="Lihat Keranjang">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                <span id="cart-badge"
                    class="{{ ($cartCount ?? 0) <= 0 ? 'hidden' : '' }} absolute top-1 right-1 bg-amber-500 text-[#121c18] text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                    {{ $cartCount ?? 0 }}
                </span>
            </button>

            <!-- Tombol Login Admin -->
            <a href="{{ route('admin.login') }}"
                class="{{ $isLight ? 'bg-white hover:bg-emerald-50 text-gray-700 border-gray-300' : 'bg-emerald-800/60 hover:bg-emerald-700/80 border-emerald-600/40 text-emerald-100' }} flex items-center gap-2 border px-4 py-2 rounded-xl text-sm font-medium transition shadow-sm">
                <i data-lucide="user" class="w-4 h-4 {{ $isLight ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                <span>Login Admin</span>
            </a>

            <!-- Tombol Switch Tema (Sun / Moon) -->
            <div class="flex gap-2 items-center">
                <a href="{{ route('theme.change', 'light') }}"
                    class="{{ $isLight ? 'bg-amber-100 text-amber-700 ring-2 ring-amber-400' : 'bg-gray-800 text-gray-400 hover:text-white' }} p-2.5 rounded-full shadow transition">
                    <i data-lucide="sun" class="w-4 h-4"></i>
                </a>

                <a href="{{ route('theme.change', 'dark') }}"
                    class="{{ !$isLight ? 'bg-emerald-950 text-emerald-300 ring-2 ring-emerald-500' : 'bg-white text-gray-500 hover:text-gray-900' }} p-2.5 rounded-full shadow border border-gray-200 transition">
                    <i data-lucide="moon" class="w-4 h-4"></i>
                </a>
            </div>

        </div>
    </div>

    <!-- Modal Keranjang -->
<div id="cart-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="{{ $isLight ? 'bg-white text-gray-800 border-gray-200' : 'bg-[#121c18] text-white border-emerald-900/50' }} w-full max-w-md rounded-2xl border shadow-xl overflow-hidden">
        
        <!-- Header Modal -->
        <div class="flex items-center justify-between px-5 py-4 border-b {{ $isLight ? 'border-gray-200' : 'border-emerald-900/40' }}">
            <div class="flex items-center gap-2 font-bold">
                <i data-lucide="shopping-cart" class="w-5 h-5 text-amber-500"></i>
                <span>Keranjang Belanja</span>
            </div>
            <button type="button" onclick="toggleCartModal()" class="p-1 rounded-lg hover:bg-black/10 transition cursor-pointer" title="Tutup">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Isi Keranjang -->
        <div id="cart-items-container" class="p-5 max-h-80 overflow-y-auto space-y-3 text-sm">
            <p class="text-center opacity-70 py-6">Keranjang masih kosong.</p>
        </div>

        <!-- Footer Modal -->
        <div class="px-5 py-4 border-t {{ $isLight ? 'border-gray-200 bg-gray-50' : 'border-emerald-900/40 bg-emerald-950/40' }} flex items-center justify-between gap-3">
            <div>
                <span class="text-xs opacity-75 block">Total Item</span>
                <strong id="cart-modal-count" class="text-base">0</strong>
            </div>
            <button type="button" onclick="toggleCartModal()" class="bg-amber-500 hover:bg-amber-400 text-[#121c18] font-semibold px-4 py-2 rounded-xl text-sm transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function toggleCartModal() {
        const modal = document.getElementById('cart-modal');
        if (!modal) {
            console.warn('Elemen #cart-modal tidak ditemukan.');
            return;
        }
        modal.classList.toggle('hidden');
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function updateCartBadge(count) {
        const badge = document.getElementById('cart-badge');
        const modalCount = document.getElementById('cart-modal-count');

        if (badge) {
            badge.textContent = count;
            badge.classList.toggle('hidden', count <= 0);
        }
        if (modalCount) {
            modalCount.textContent = count;
        }
    }

        function updateCartBadge(count) {
            const badge = document.getElementById('cart-badge');
            if (!badge) return;

            badge.textContent = count;
            badge.classList.toggle('hidden', count <= 0);
        }

        function toggleCartModal() {
            const modal = document.getElementById('cart-modal');
            if (modal) {
                modal.classList.toggle('hidden');
            }
        }
    </script>
</header>
