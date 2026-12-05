@php
    $links = [
        'home'         => 'HOME',
        'menu'         => 'MENU',
        'testimonials' => 'TESTIMONIALS',
        'contact'      => 'CONTACT',
    ];
    $cartCount = collect(session('cart', []))->sum('quantity');
    $waNavUrl  = 'https://wa.me/' . config('akumasakin.wa', '6281228643644') . '?text=' . rawurlencode('Halo Admin Aku Masakin, saya ingin tanya menu katering.');
@endphp

<header class="sticky top-0 z-40 border-b border-hairline bg-ivory/95 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2.5 sm:px-6 sm:py-3">

        {{-- Logo Asli Aku Masakin --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center">
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Aku Masakin" class="h-10 w-auto object-contain sm:h-13">
            @else
                <span class="font-serif text-2xl font-bold text-emerald">Aku Masakin</span>
            @endif
        </a>

        {{-- Navigasi Desktop (md ke atas) --}}
        <nav class="hidden items-center justify-center gap-8 text-[11px] font-semibold tracking-[0.2em] uppercase md:flex lg:gap-9">
            @foreach ($links as $route => $label)
                @php $active = request()->routeIs($route); @endphp
                <a href="{{ route($route) }}"
                   class="relative px-1 pb-1.5 transition {{ $active ? 'text-emerald' : 'text-taupe hover:text-emerald' }}">
                    {{ $label }}
                    <span class="absolute right-0 bottom-0 left-0 h-[1.5px] bg-gold transition-transform duration-300 {{ $active ? 'scale-x-100' : 'scale-x-0' }}"></span>
                </a>
            @endforeach
        </nav>

        {{-- Aksi Kanan: Keranjang + Tombol Hamburger Mobile --}}
        <div class="flex items-center gap-2.5">
            <a href="{{ route('cart.index') }}"
               data-motion-btn
               class="relative grid h-10 w-10 place-items-center rounded-full border border-[#D4C7B2] bg-[#FAF6EE] text-emerald transition hover:border-gold hover:bg-white"
               aria-label="Keranjang Pesanan">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5h12m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                </svg>
                @if ($cartCount > 0)
                    <span class="absolute -top-1 -right-1 grid h-5 min-w-5 place-items-center rounded-full bg-emerald px-1 text-[10px] font-bold text-ivory">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            {{-- Tombol Hamburger (Hanya muncul di HP / tablet kecil) --}}
            <button type="button"
                    id="mobile-menu-toggle"
                    aria-controls="mobile-nav-menu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="grid h-10 w-10 place-items-center rounded-full border border-[#D4C7B2] bg-[#FAF6EE] text-emerald transition hover:border-gold hover:bg-white md:hidden">
                <svg id="hamburger-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg id="hamburger-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

    </div>

    {{-- Drawer Menu Mobile (Muncul saat tombol Hamburger diklik) --}}
    <div id="mobile-nav-menu" class="hidden border-t border-hairline bg-[#FAF6EE] px-5 pt-3 pb-5 shadow-lg md:hidden">
        <nav class="flex flex-col divide-y divide-hairline/70">
            @foreach ($links as $route => $label)
                @php $active = request()->routeIs($route); @endphp
                <a href="{{ route($route) }}"
                   class="flex items-center justify-between py-3.5 text-xs font-semibold tracking-[0.22em] uppercase transition {{ $active ? 'text-emerald' : 'text-taupe hover:text-emerald' }}">
                    <span>{{ $label }}</span>
                    @if ($active)
                        <span class="text-[10px] text-gold">◆</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="mt-4 pt-2">
            <a href="{{ $waNavUrl }}" target="_blank" rel="noopener" class="btn-estate w-full py-3">
                CHAT WHATSAPP ADMIN
            </a>
        </div>
    </div>
</header>
