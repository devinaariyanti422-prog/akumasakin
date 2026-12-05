@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @php
        $waUrl = 'https://wa.me/' . config('akumasakin.wa', '6281228643644') . '?text=' . rawurlencode('Halo Admin Aku Masakin, saya ingin tanya menu katering.');
        $hero1 = $heroMenus[0] ?? null; // Soto Banjar
        $hero2 = $heroMenus[1] ?? null; // Siomay Bandung
        $hero3 = $heroMenus[2] ?? null; // Ayam Geprek Sambel Bawang
        $hero4 = $heroMenus[3] ?? null; // Nasi Uduk

        $reasons = [
            [
                'icon'  => 'clock',
                'title' => 'Dimasak segar setiap hari',
                'desc'  => 'Tidak ada stok semalam. Pesananmu dimasak di hari yang sama.',
            ],
            [
                'icon'  => 'grid',
                'title' => $totalMenus . ' pilihan menu, dari soto sampai brownies',
                'desc'  => 'Nusantara, geprek, sampai snack manis — tinggal pilih.',
            ],
            [
                'icon'  => 'tag',
                'title' => 'Harga bersahabat, mulai Rp 15.000',
                'desc'  => 'Snack mulai Rp 2.500 saja. Aman buat kantong.',
            ],
            [
                'icon'  => 'box',
                'title' => 'Kemasan rapi: nasi box & mika siap bagi',
                'desc'  => 'Tinggal buka, tinggal bagi. Tanpa ribet.',
            ],
            [
                'icon'  => 'sparkle',
                'title' => 'Cocok untuk arisan, kantor, ulang tahun & acara',
                'desc'  => 'Minimum pemesanan 20 porsi.',
            ],
            [
                'icon'  => 'chat',
                'title' => 'Pesan gampang lewat WhatsApp',
                'desc'  => 'Isi keranjang, klik satu tombol, ngobrol sama admin.',
            ],
        ];
    @endphp

    {{-- ================= HERO SECTION (BESAR & DOMINAN, RESPONSIF DI HP) ================= --}}
    <section class="relative flex flex-col justify-center overflow-hidden pt-8 pb-10 sm:pt-14 sm:pb-16 lg:min-h-[82vh]">
        {{-- Dekorasi organic blobs sesuai PDF --}}
        <div class="pointer-events-none absolute -top-20 -right-16 h-[240px] w-[240px] rounded-full bg-sand/55 sm:h-[420px] sm:w-[420px]"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-20 h-[200px] w-[200px] rounded-full bg-sage/65 sm:h-[300px] sm:w-[300px]"></div>

        <div class="relative mx-auto w-full max-w-7xl px-5 sm:px-10">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-10">

                {{-- Kolom Kiri (Dominan & Tegas) --}}
                <div class="lg:col-span-6">
                    <div class="inline-block border-b border-gold/60 pb-1.5 text-[10px] font-semibold tracking-[0.24em] text-gold uppercase sm:pb-2 sm:text-xs sm:tracking-[0.26em]">
                        ✦ KATERING RUMAHAN
                    </div>

                    <h1 data-split-words data-hero-reveal class="mt-4 font-serif text-[2.75rem] leading-[1.0] font-medium tracking-tight text-emerald sm:mt-6 sm:text-[5rem] lg:text-[5.5rem] xl:text-[6rem]">
                        Lapar? Sini,
                    </h1>
                    <p data-split-words data-hero-reveal class="font-serif text-[2.75rem] leading-[1.04] font-normal italic tracking-tight text-gold sm:text-[5rem] lg:text-[5.5rem] xl:text-[6rem]">
                        Aku Masakin.
                    </p>

                    <p class="mt-5 max-w-lg text-sm leading-relaxed text-taupe sm:mt-7 sm:text-[17px]">
                        Katering &amp; nasi kotak rumahan dengan {{ $totalMenus }} pilihan menu dan snack. Dimasak segar, dikemas rapi, makanan utama mulai dari <strong class="font-semibold text-ink">Rp 15.000</strong>.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:mt-9 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
                        <a href="{{ route('menu') }}" data-motion-btn class="btn-estate w-full px-7 py-3.5 text-xs tracking-[0.2em] sm:w-auto sm:px-8 sm:py-4">
                            LIHAT KATALOG →
                        </a>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" data-motion-btn class="btn-estate-outline w-full px-7 py-3.5 text-xs tracking-[0.2em] sm:w-auto sm:px-8 sm:py-4">
                            TANYA ADMIN
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: Lingkaran Forest Green Besar + 4 Piring Proporsional --}}
                <div class="relative mx-auto flex w-full max-w-[330px] items-center justify-center py-5 sm:max-w-[540px] sm:py-8 lg:col-span-6">
                    {{-- Lingkaran besar deep forest green --}}
                    <div class="absolute h-[250px] w-[250px] rounded-full bg-emerald sm:h-[430px] sm:w-[430px]"></div>

                    {{-- Garis uap hangat di atas piring kiri --}}
                    <svg class="pointer-events-none absolute top-0 left-[22%] h-7 w-9 text-emerald/80 sm:h-10 sm:w-12" viewBox="0 0 40 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <path d="M10 28 C7 22, 13 15, 10 8" />
                        <path d="M20 26 C17 20, 23 13, 20 6" />
                        <path d="M30 28 C27 22, 33 15, 30 8" />
                    </svg>

                    {{-- Sparkle accents --}}
                    <span class="pointer-events-none absolute top-3 right-4 text-base text-emerald sm:top-4 sm:right-6 sm:text-xl">✦</span>
                    <span class="pointer-events-none absolute bottom-10 left-1 text-xs text-emerald sm:bottom-12 sm:left-2 sm:text-sm">✦</span>

                    {{-- Grid 4 Foto Bulat Proporsional --}}
                    <div class="relative z-10 grid grid-cols-12 items-center gap-2.5 sm:gap-4">
                        {{-- Foto 1 Besar (Kiri Atas): Soto Banjar --}}
                        <div class="col-span-7 flex justify-end">
                            <div data-motion-card class="h-36 w-36 overflow-hidden rounded-full border-4 border-white bg-white p-1 shadow-xl sm:h-64 sm:w-64 sm:border-[6px] sm:p-1.5 sm:shadow-2xl">
                                @if ($hero1 && $hero1->image)
                                    <img data-motion-img src="{{ asset($hero1->image) }}?v=3" alt="{{ $hero1->name }}" class="h-full w-full rounded-full object-contain">
                                @endif
                            </div>
                        </div>

                        {{-- Foto 2 (Kanan Atas): Siomay Bandung --}}
                        <div class="col-span-5 pt-3 sm:pt-4">
                            <div data-motion-card class="h-28 w-28 overflow-hidden rounded-full border-4 border-white bg-white p-1 shadow-xl sm:h-46 sm:w-46 sm:border-[6px] sm:p-1.5 sm:shadow-2xl">
                                @if ($hero2 && $hero2->image)
                                    <img data-motion-img src="{{ asset($hero2->image) }}?v=3" alt="{{ $hero2->name }}" class="h-full w-full rounded-full object-contain">
                                @endif
                            </div>
                        </div>

                        {{-- Foto 3 (Kiri Bawah): Ayam Geprek --}}
                        <div class="col-span-6 -mt-3 flex justify-end pr-1 sm:-mt-4 sm:pr-2">
                            <div data-motion-card class="h-28 w-28 overflow-hidden rounded-full border-4 border-white bg-white p-1 shadow-xl sm:h-46 sm:w-46 sm:border-[6px] sm:p-1.5 sm:shadow-2xl">
                                @if ($hero3 && $hero3->image)
                                    <img data-motion-img src="{{ asset($hero3->image) }}?v=3" alt="{{ $hero3->name }}" class="h-full w-full rounded-full object-contain">
                                @endif
                            </div>
                        </div>

                        {{-- Foto 4 (Kanan Bawah): Nasi Uduk --}}
                        <div class="col-span-6 -mt-2 pl-1 sm:pl-2">
                            <div data-motion-card class="h-24 w-24 overflow-hidden rounded-full border-4 border-white bg-white p-1 shadow-xl sm:h-40 sm:w-40 sm:border-[6px] sm:p-1.5 sm:shadow-2xl">
                                @if ($hero4 && $hero4->image)
                                    <img data-motion-img src="{{ asset($hero4->image) }}?v=3" alt="{{ $hero4->name }}" class="h-full w-full rounded-full object-contain">
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Vintage Circular Seal "36" di pojok kanan bawah --}}
                    <div class="pointer-events-none absolute right-0 bottom-0 z-20 grid h-16 w-16 place-items-center rounded-full border border-dashed border-gold/65 bg-ivory/95 text-emerald shadow-md sm:h-24 sm:w-24">
                        <svg class="spin-slow absolute inset-0 h-full w-full text-gold" viewBox="0 0 100 100">
                            <defs>
                                <path id="sealPath" d="M 50,50 m -36,0 a 36,36 0 1,1 72,0 a 36,36 0 1,1 -72,0"/>
                            </defs>
                            <text font-size="8.2" font-weight="600" letter-spacing="2.4" fill="currentColor">
                                <textPath href="#sealPath">SEGAR • DAPUR KAMI • MENU PILIHAN •</textPath>
                            </text>
                        </svg>
                        <span class="font-serif text-base font-semibold text-emerald sm:text-xl">{{ $totalMenus }}</span>
                    </div>
                </div>
            </div>

            {{-- Strip Info Pill Bar (4 poin persis PDF) --}}
            <div data-motion-card class="mt-8 rounded-md border border-hairline bg-white px-4 py-3.5 shadow-sm sm:mt-12 sm:px-6 sm:py-4">
                <div class="grid grid-cols-2 gap-3 text-center text-[11px] font-semibold text-ink sm:grid-cols-4 sm:text-sm">
                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                        <span class="text-emerald">✓</span>
                        <span>{{ $totalMenus }} menu</span>
                    </div>
                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                        <span class="text-emerald">✓</span>
                        <span>Snack mulai Rp 2.500</span>
                    </div>
                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                        <span class="text-emerald">✓</span>
                        <span>Siap antar</span>
                    </div>
                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                        <span class="text-emerald">✓</span>
                        <span>Minimum 20 porsi</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FOREST GREEN MENU MARQUEE RIBBON ================= --}}
    <div class="overflow-hidden border-y border-gold/25 bg-emerald py-3.5 text-ivory">
        <div class="marquee-track items-center">
            @for ($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                <div class="flex items-center">
                    @foreach ($marqueeMenus as $mName)
                        <span class="px-5 font-serif text-lg italic tracking-wide text-ivory/95 sm:text-xl">{{ $mName }}</span>
                        <span class="text-[10px] text-gold">◆</span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    {{-- ================= PALING LARIS DI AKU MASAKIN ================= --}}
    <section class="mx-auto max-w-6xl px-5 py-16 sm:py-20">
        <div class="text-center">
            <h2 data-split-words class="font-serif text-3xl font-medium text-emerald sm:text-[2.6rem]">
                Paling Laris di Aku Masakin
            </h2>
            <div class="ornament-divider mt-3">
                <span class="text-[10px] text-gold">◆</span>
            </div>
            <p class="mt-3 text-sm text-taupe">
                Tiga menu yang paling sering dipesan pelanggan.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($bestSellers as $index => $menu)
                @php
                    $isFullPhoto = $menu->image && (str_ends_with($menu->image, '.jpg') || str_contains($menu->image, 'lada-hitam'));
                @endphp
                <article data-motion-card data-stagger="{{ $index }}" class="group flex flex-col overflow-hidden rounded-xl border border-hairline bg-white shadow-[0_8px_24px_-10px_rgba(30,58,43,0.14)] transition hover:border-gold hover:shadow-[0_18px_36px_-14px_rgba(30,58,43,0.22)]">
                    {{-- Foto Kotak Proporsional di Bagian Atas --}}
                    <div class="relative aspect-[4/3] w-full overflow-hidden bg-gradient-to-b from-[#F5EFE3] to-[#EAE0CE] p-2.5">
                        @if ($menu->image)
                            <img data-motion-img
                                 src="{{ asset($menu->image) }}?v=3"
                                 alt="{{ $menu->name }}"
                                 class="h-full w-full object-contain {{ $isFullPhoto ? 'rounded-lg shadow-sm' : '' }}">
                        @endif
                        <span class="absolute top-3 left-3 rounded bg-emerald px-2.5 py-1 text-[9px] font-semibold tracking-[0.18em] text-ivory uppercase shadow-sm">
                            BEST SELLER
                        </span>
                    </div>

                    {{-- Konten Bawah Kartu --}}
                    <div class="flex flex-1 flex-col justify-between p-4 text-left">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-serif text-xl leading-snug font-semibold text-emerald">
                                    {{ $menu->name }}
                                </h3>
                                <span class="shrink-0 pt-0.5 text-sm text-gold" aria-hidden="true">★</span>
                            </div>

                            @if ($menu->description)
                                <p class="mt-1.5 line-clamp-2 text-[11px] leading-relaxed text-taupe">
                                    {{ $menu->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-4 border-t border-hairline/70 pt-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-semibold tracking-[0.16em] text-gold uppercase">
                                    {{ $menu->categoryLabel() }}
                                </span>
                                <p class="font-sans text-base font-bold text-burgundy">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}@if ($menu->unit === 'pcs')<span class="text-[11px] font-medium">/pcs</span>@endif
                                </p>
                            </div>

                            <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" data-motion-btn class="btn-estate w-full rounded py-2.5">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5h12m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                    </svg>
                                    ADD TO CART
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-9 text-center">
            <a href="{{ route('menu') }}" class="inline-flex items-center gap-1.5 border-b border-gold pb-1 text-xs font-medium text-gold transition hover:border-emerald hover:text-emerald">
                Lihat semua menu →
            </a>
        </div>
    </section>

    {{-- ================= KENAPA HARUS AKU MASAKIN? (6 KARTU NOTEBOOK SPIRAL) ================= --}}
    <section class="mx-auto max-w-6xl px-5 py-10">
        <div class="text-center">
            <h2 data-split-words class="font-serif text-3xl font-medium text-emerald sm:text-[2.5rem]">
                Kenapa Harus Aku Masakin?
            </h2>
            <div class="ornament-divider mt-3">
                <span class="text-[10px] text-gold">◆</span>
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($reasons as $idx => $reason)
                <div data-motion-card data-stagger="{{ $idx }}" class="notebook-paper relative px-6 pt-8 pb-6">
                    {{-- 8 Ring Spiral Emas Antik di atas kartu persis PDF --}}
                    <div class="pointer-events-none absolute -top-2 right-5 left-5 flex justify-between">
                        @for ($ring = 0; $ring < 8; $ring++)
                            <span class="h-4 w-1.5 rounded-full bg-[#C3B192] shadow-xs"></span>
                        @endfor
                    </div>

                    {{-- Ikon Forest Green --}}
                    <div class="grid h-9 w-9 place-items-center rounded bg-emerald text-ivory">
                        @if ($reason['icon'] === 'clock')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                        @elseif ($reason['icon'] === 'grid')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>
                        @elseif ($reason['icon'] === 'tag')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>
                        @elseif ($reason['icon'] === 'box')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/></svg>
                        @elseif ($reason['icon'] === 'sparkle')
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z"/></svg>
                        @else
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        @endif
                    </div>

                    <h3 class="mt-4 font-serif text-[19px] leading-snug font-medium text-ink">
                        {{ $reason['title'] }}
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-taupe">
                        {{ $reason['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= BANNER AJAKAN PESAN (KOMPOSISI STICKER ASLI DALAM PALET OLD MONEY) ================= --}}
    <section class="mx-auto max-w-6xl px-5 pt-8 pb-4">
        <div data-motion-card class="relative overflow-hidden rounded-md border border-hairline bg-ivory px-6 py-12 text-center shadow-lg sm:py-20">
            {{-- Full-bleed SVG artwork mengikuti komposisi persis sticker Aku Masakin --}}
            <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-90 sm:opacity-100" viewBox="0 0 1200 360" preserveAspectRatio="none" aria-hidden="true">
                {{-- Mound pasir lembut kiri bawah --}}
                <path d="M 45,360 C 130,245 275,235 425,360 Z" fill="#D7C8AF" />
                {{-- Dip pasir lembut kanan atas --}}
                <path d="M 790,0 C 860,110 960,115 1065,52 C 1110,25 1150,10 1200,0 Z" fill="#D7C8AF" />
                {{-- Wave utama kiri (Deep Forest Green) --}}
                <path d="M 0,0 L 325,0 C 235,95 190,195 118,285 C 82,330 58,348 45,360 L 0,360 Z" fill="#1E3A2B" />
                {{-- Wave utama kanan (Deep Forest Green) --}}
                <path d="M 1200,15 C 1075,5 990,82 965,175 C 942,262 900,322 795,360 L 1200,360 Z" fill="#1E3A2B" />
            </svg>

            {{-- Garpu Cream Miring di Kiri (persis sticker) --}}
            <svg class="pointer-events-none absolute -bottom-4 -left-2 h-[72%] w-14 rotate-[20deg] text-ivory sm:-bottom-5 sm:left-6 sm:h-[88%] sm:w-32" viewBox="0 0 80 220" fill="currentColor" aria-hidden="true">
                <path d="M18 10c-3.5 0-6 2.5-6 6v54c0 16 11 27 21 31v109c0 5.5 4.5 10 10 10s10-4.5 10-10V101c10-4 21-15 21-31V16c0-3.5-2.5-6-6-6s-6 2.5-6 6v44c0 3.5-2.5 5-5 5s-5-1.5-5-5V16c0-3.5-2.5-6-6-6s-6 2.5-6 6v44c0 3.5-2.5 5-5 5s-5-1.5-5-5V16c0-3.5-2.5-6-6-6s-6 2.5-6 6v44c0 3.5-2.5 5-5 5s-5-1.5-5-5V16c0-3.5-2.5-6-6-6z"/>
            </svg>

            {{-- Sendok Cream Miring di Kanan (persis sticker) --}}
            <svg class="pointer-events-none absolute -right-2 -bottom-4 h-[70%] w-14 -rotate-[22deg] text-ivory sm:right-6 sm:-bottom-5 sm:h-[86%] sm:w-32" viewBox="0 0 90 220" fill="currentColor" aria-hidden="true">
                <path d="M45 12C24 12 10 31 10 58c0 22 10 39 25 45v107c0 5.5 4.5 10 10 10s10-4.5 10-10V103c15-6 25-23 25-45 0-27-14-46-35-46z"/>
            </svg>

            {{-- 2 Bintang Sparkle (kiri atas & kanan tengah persis sticker) --}}
            <svg class="pointer-events-none absolute top-[28%] left-[27%] hidden h-6 w-6 text-emerald md:block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 1 L14.5 9.5 L23 12 L14.5 14.5 L12 23 L9.5 14.5 L1 12 L9.5 9.5 Z"/>
            </svg>
            <svg class="pointer-events-none absolute top-[46%] right-[25%] hidden h-6 w-6 text-gold md:block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 1 L14.5 9.5 L23 12 L14.5 14.5 L12 23 L9.5 14.5 L1 12 L9.5 9.5 Z"/>
            </svg>

            {{-- Kalimat & Tombol Persis Foto Kiri --}}
            <div class="relative z-10 mx-auto max-w-md px-6 sm:max-w-xl sm:px-4">
                <h2 data-split-words class="font-serif text-2xl font-medium text-emerald sm:text-[2.65rem]">
                    Lapar? Yuk, pesan sekarang.
                </h2>
                <div class="mt-5 sm:mt-6">
                    <a href="{{ route('menu') }}" data-motion-btn class="btn-estate px-6 py-3 sm:px-8 sm:py-3.5">
                        LIHAT KATALOG →
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
