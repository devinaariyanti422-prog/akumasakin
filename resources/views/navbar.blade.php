@php
    $links = [
        'home'         => 'HOME',
        'menu'         => 'MENU',
        'testimonials' => 'TESTIMONIALS',
        'contact'      => 'CONTACT',
    ];
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<header class="sticky top-0 z-40 border-b border-hairline bg-ivory/95 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">

        {{-- Logo Asli Aku Masakin (sesuai PDF) --}}
        <a href="{{ route('home') }}" class="flex items-center">
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Aku Masakin" class="h-12 w-auto object-contain sm:h-14">
            @else
                <span class="font-serif text-2xl font-bold text-emerald">Aku Masakin</span>
            @endif
        </a>

        {{-- Navigasi Tengah Uppercase Tracked + Garis Emas Aktif --}}
        <nav class="order-3 flex w-full items-center justify-center gap-6 border-t border-hairline/70 pt-2.5 text-[11px] font-semibold tracking-[0.2em] uppercase sm:order-none sm:w-auto sm:gap-9 sm:border-0 sm:pt-0">
            @foreach ($links as $route => $label)
                @php $active = request()->routeIs($route); @endphp
                <a href="{{ route($route) }}"
                   class="relative px-1 pb-1.5 transition {{ $active ? 'text-emerald' : 'text-taupe hover:text-emerald' }}">
                    {{ $label }}
                    <span class="absolute right-0 bottom-0 left-0 h-[1.5px] bg-gold transition-transform duration-300 {{ $active ? 'scale-x-100' : 'scale-x-0' }}"></span>
                </a>
            @endforeach
        </nav>

        {{-- Ikon Keranjang Bulat + Angka Jumlah Item --}}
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

    </div>
</header>
