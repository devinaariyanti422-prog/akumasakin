@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    @php
        $tabs = [
            'semua'         => 'SEMUA',
            'nusantara'     => 'MASAKAN NUSANTARA',
            'non-nusantara' => 'MASAKAN NON NUSANTARA',
            'snack'         => 'SNACK',
        ];
    @endphp

    {{-- ================= HEADER BANNER FOREST GREEN (PERSIS PDF) ================= --}}
    <section class="relative overflow-hidden bg-emerald pt-10 pb-14 text-center text-ivory sm:pt-16 sm:pb-20">
        {{-- Siluet Garpu Kiri & Sendok Kanan --}}
        <svg class="pointer-events-none absolute -top-2 -left-2 h-28 w-14 rotate-12 text-white/[0.08] sm:h-44 sm:w-20" viewBox="0 0 64 160" fill="currentColor" aria-hidden="true">
            <path d="M16 4c-2 0-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C11 5.5 10 4 8 4S5 5.5 5 7.5V40c0 8 5 14 11 16v92c0 4 3 7 7 7s7-3 7-7V56c6-2 11-8 11-16V7.5c0-2-1-3.5-3-3.5s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C33 5.5 32 4 30 4s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C25 5.5 24 4 22 4s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C17 5.5 18 4 16 4z"/>
        </svg>
        <svg class="pointer-events-none absolute top-2 -right-2 h-28 w-14 -rotate-12 text-white/[0.08] sm:h-44 sm:w-20" viewBox="0 0 64 160" fill="currentColor" aria-hidden="true">
            <path d="M32 6C19 6 10 18 10 34c0 13 6 23 15 26v88c0 4 3 7 7 7s7-3 7-7V60c9-3 15-13 15-26 0-16-9-28-22-28z"/>
        </svg>

        <span class="pointer-events-none absolute top-7 left-[12%] hidden text-sm text-ivory/80 sm:inline sm:left-[20%]">✦</span>
        <span class="pointer-events-none absolute right-[12%] bottom-10 hidden text-sm text-ivory/80 sm:inline sm:right-[22%]">✦</span>

        <div class="relative z-10 mx-auto max-w-4xl px-5">
            <h1 data-split-words data-hero-reveal class="font-serif text-3xl font-medium text-ivory sm:text-5xl">
                Semua Menu Aku Masakin
            </h1>
            <p class="mt-2.5 text-xs text-ivory/80 sm:mt-3 sm:text-sm">
                {{ $totalCount }} menu, tinggal pilih. Tambah ke keranjang, lalu tanya admin.
            </p>
        </div>

        {{-- Wave bawah menuju ivory cream --}}
        <svg class="pointer-events-none absolute bottom-0 left-0 h-8 w-full text-ivory sm:h-9" viewBox="0 0 1440 50" fill="currentColor" preserveAspectRatio="none">
            <path d="M0,34 C340,0 740,56 1120,20 C1280,6 1380,14 1440,24 L1440,50 L0,50 Z"></path>
        </svg>
    </section>

    {{-- ================= FILTER TABS + SEARCH ================= --}}
    <section class="mx-auto max-w-6xl px-5 pt-6 pb-4">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            {{-- Tombol Kategori --}}
            <div class="flex flex-wrap gap-1.5 sm:gap-2">
                @foreach ($tabs as $key => $label)
                    @php $isActive = $activeCategory === $key; @endphp
                    <a href="{{ route('menu', array_filter(['category' => $key === 'semua' ? null : $key, 'q' => $search])) }}"
                       class="rounded-[2px] border px-3 py-1.5 text-[10px] font-semibold tracking-[0.12em] uppercase transition sm:px-4 sm:py-2 sm:text-[10.5px] sm:tracking-[0.14em] {{ $isActive ? 'border-emerald bg-emerald text-ivory' : 'border-[#D7CEBE] bg-ivory text-ink hover:border-emerald hover:bg-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Kotak Pencarian --}}
            <form action="{{ route('menu') }}" method="GET" class="relative w-full md:w-72">
                @if ($activeCategory !== 'semua')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-taupe" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                </svg>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari menu, cth: soto"
                       class="editorial-field rounded-sm py-2 pr-4 pl-10 text-xs">
            </form>
        </div>

        <p class="mt-5 text-xs text-taupe">
            {{ $menus->count() }} menu ditampilkan
            @if ($search !== '')
                untuk pencarian "<strong class="text-ink">{{ $search }}</strong>"
                — <a href="{{ route('menu', array_filter(['category' => $activeCategory === 'semua' ? null : $activeCategory])) }}" class="underline text-emerald">Reset</a>
            @endif
        </p>
    </section>

    {{-- ================= GRID 4 KOLOM KARTU MENU KOTAK (PERSIS REFERENSI FOTO) ================= --}}
    <section class="mx-auto max-w-6xl px-5 pb-12">
        @if ($menus->isEmpty())
            <div class="atelier-card mx-auto max-w-md px-8 py-12 text-center">
                <p class="font-serif text-2xl text-emerald">Menu tidak ditemukan</p>
                <p class="mt-2 text-xs text-taupe">Coba kata kunci lain atau lihat seluruh katalog kami.</p>
                <a href="{{ route('menu') }}" class="btn-estate mt-5">Tampilkan Semua Menu</a>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($menus as $idx => $menu)
                    @php
                        $isFullPhoto = $menu->image && (str_ends_with($menu->image, '.jpg') || str_contains($menu->image, 'lada-hitam'));
                    @endphp
                    <article data-motion-card data-stagger="{{ $idx % 8 }}" class="group flex flex-col overflow-hidden rounded-xl border border-hairline bg-white shadow-[0_8px_24px_-10px_rgba(30,58,43,0.14)] transition hover:border-gold hover:shadow-[0_18px_36px_-14px_rgba(30,58,43,0.22)]">
                        {{-- Foto Kotak Proporsional di Atas (seluruh 36 foto rapi, tanpa terlalu kecil/zoom) --}}
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-gradient-to-b from-[#F5EFE3] to-[#EAE0CE] {{ $isFullPhoto ? 'p-2.5' : 'p-2' }}">
                            @if ($menu->image)
                                <img data-motion-img
                                     src="{{ asset($menu->image) }}?v=3"
                                     alt="{{ $menu->name }}"
                                     loading="lazy"
                                     class="h-full w-full object-contain {{ $isFullPhoto ? 'rounded-lg shadow-sm' : '' }}">
                            @endif

                            @if ($menu->is_best_seller)
                                <span class="absolute top-2.5 left-2.5 rounded bg-emerald px-2 py-0.5 text-[8.5px] font-semibold tracking-[0.16em] text-ivory uppercase shadow-sm">
                                    BEST SELLER
                                </span>
                            @endif
                        </div>

                        {{-- Bagian Informasi Bawah --}}
                        <div class="flex flex-1 flex-col justify-between p-4 text-left">
                            <div>
                                <h3 class="font-serif text-[18px] leading-snug font-semibold text-emerald">
                                    {{ $menu->name }}
                                </h3>

                                @if ($menu->description)
                                    <p class="mt-1.5 line-clamp-2 text-[10.5px] leading-relaxed text-taupe">
                                        {{ $menu->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-3.5 border-t border-hairline/70 pt-3">
                                {{-- Harga Merah Burgundy --}}
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[9.5px] font-semibold tracking-[0.14em] text-gold uppercase">
                                        {{ $menu->unit === 'pcs' ? 'Snack' : 'Per Porsi' }}
                                    </span>
                                    <p class="shrink-0 font-sans text-[15px] font-bold text-burgundy">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}@if ($menu->unit === 'pcs')<span class="text-[10px] font-medium">/pcs</span>@endif
                                    </p>
                                </div>

                                {{-- Stepper Jumlah + Tombol Add to Cart Ringkas --}}
                                <form action="{{ route('cart.add') }}" method="POST" class="mt-3 flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                                    <div class="inline-flex shrink-0 items-center rounded border border-[#D4C7B2] bg-parchment px-1 py-0.5 text-xs">
                                        <button type="button" data-qty-minus class="grid h-6 w-5 place-items-center text-taupe hover:text-emerald">−</button>
                                        <input type="number" name="quantity" value="1" min="1" max="500"
                                               class="w-7 border-0 bg-transparent text-center text-[11px] font-semibold text-ink focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                        <button type="button" data-qty-plus class="grid h-6 w-5 place-items-center text-taupe hover:text-emerald">+</button>
                                    </div>

                                    <button type="submit" data-motion-btn class="btn-estate flex-1 rounded px-2.5 py-2 text-[9.5px] tracking-[0.14em]">
                                        <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5h12m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                        </svg>
                                        ADD
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
