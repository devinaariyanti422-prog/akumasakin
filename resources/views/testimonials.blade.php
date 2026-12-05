@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')
    {{-- ================= HEADER TESTIMONIALS (PERSIS PDF) ================= --}}
    <section class="relative overflow-hidden pt-12 pb-8 text-center sm:pt-16">
        {{-- Siluet garpu krem tipis kiri atas --}}
        <svg class="pointer-events-none absolute top-4 -left-3 h-36 w-16 rotate-12 text-sand/70" viewBox="0 0 64 160" fill="currentColor" aria-hidden="true">
            <path d="M16 4c-2 0-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C11 5.5 10 4 8 4S5 5.5 5 7.5V40c0 8 5 14 11 16v92c0 4 3 7 7 7s7-3 7-7V56c6-2 11-8 11-16V7.5c0-2-1-3.5-3-3.5s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C33 5.5 32 4 30 4s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C25 5.5 24 4 22 4s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C17 5.5 18 4 16 4z"/>
        </svg>

        {{-- Sparkle forest green kanan atas --}}
        <span class="pointer-events-none absolute top-12 right-[18%] text-lg text-emerald">✦</span>

        <div class="relative z-10 mx-auto max-w-3xl px-5">
            <h1 data-split-words data-hero-reveal class="font-serif text-4xl leading-tight font-medium text-emerald sm:text-5xl">
                Pesanan yang Sudah Kami<br>Masakin
            </h1>

            <div class="ornament-divider mt-3.5">
                <span class="text-[10px] text-gold">◆</span>
            </div>

            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-taupe">
                Dari nasi box kantor sampai syukuran keluarga — setiap pesanan dimasak dengan perhatian yang sama. Ini dokumentasi asli dan cerita dari pelanggan kami di Gresik &amp; Surabaya.
            </p>
        </div>
    </section>

    {{-- ================= DAFTAR TESTIMONIALS + KE-9 FOTO ASLI (KIRI-KANAN BERGANTIAN) ================= --}}
    <section class="mx-auto max-w-5xl space-y-14 px-5 py-8 sm:space-y-16">
        @foreach ($testimonials as $index => $item)
            @php $isEven = $index % 2 === 1; @endphp

            <article class="grid items-center gap-8 md:grid-cols-12 md:gap-10">
                {{-- Kartu Foto Sand-Gold + Lingkaran Forest Green (Persis PDF) --}}
                <div class="md:col-span-6 {{ $isEven ? 'md:order-2' : '' }}">
                    <div data-motion-card class="relative overflow-hidden rounded-md border border-[#CFC2AA] bg-[#D8CCB4] p-4 shadow-md sm:p-5">
                        {{-- Dekorasi lingkaran forest green di sudut kartu --}}
                        <div class="pointer-events-none absolute -bottom-16 -left-12 h-60 w-60 rounded-full bg-emerald/90"></div>
                        <div class="pointer-events-none absolute -top-12 -right-12 h-36 w-36 rounded-full bg-ivory/25"></div>

                        {{-- Foto Pesanan Asli disesuaikan rasio (9:16 untuk portrait, 4:3 untuk landscape) agar tidak banyak terpotong --}}
                        @php
                            $layout = $item['layout'] ?? 'landscape-pair';
                        @endphp

                        @if ($layout === 'portrait-pair')
                            <div class="relative z-10 grid grid-cols-2 gap-3">
                                @foreach ($item['photos'] as $photo)
                                    <div class="aspect-[9/16] overflow-hidden rounded border-4 border-white bg-white shadow-md">
                                        <img data-motion-img
                                             src="{{ asset($photo['src']) }}?v=3"
                                             alt="{{ $photo['alt'] }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover object-center">
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($layout === 'portrait-single')
                            <div class="relative z-10 flex justify-center">
                                @foreach ($item['photos'] as $photo)
                                    <div class="aspect-[9/16] w-full max-w-[270px] overflow-hidden rounded border-4 border-white bg-white shadow-md">
                                        <img data-motion-img
                                             src="{{ asset($photo['src']) }}?v=3"
                                             alt="{{ $photo['alt'] }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover object-center">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="relative z-10 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                @foreach ($item['photos'] as $photo)
                                    <div class="aspect-[5/4] overflow-hidden rounded border-4 border-white bg-white shadow-md">
                                        <img data-motion-img
                                             src="{{ asset($photo['src']) }}?v=3"
                                             alt="{{ $photo['alt'] }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover object-center">
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Pill label bawah kanan persis PDF --}}
                        <div class="relative z-10 mt-3 flex justify-end">
                            <span class="rounded-full bg-white/95 px-3 py-1 text-[9.5px] font-semibold tracking-[0.14em] text-emerald uppercase shadow-xs">
                                DOKUMENTASI ASLI · AKU MASAKIN
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Detail Pesanan & Kutipan Testimoni --}}
                <div class="md:col-span-6 {{ $isEven ? 'md:order-1' : '' }}">
                    <span class="inline-block rounded-full bg-emerald px-3.5 py-1 text-[10.5px] font-semibold tracking-wide text-ivory">
                        {{ $item['badge'] }}
                    </span>

                    <h2 data-split-words class="mt-3 font-serif text-3xl font-medium text-ink">
                        {{ $item['title'] }}
                    </h2>

                    <div class="mt-3 space-y-1 text-xs">
                        <div class="flex gap-4">
                            <span class="w-14 shrink-0 font-semibold text-gold">Jumlah</span>
                            <span class="font-bold text-burgundy">{{ $item['amount'] }}</span>
                        </div>
                        <div class="flex gap-4">
                            <span class="w-14 shrink-0 font-semibold text-gold">Menu</span>
                            <span class="text-taupe">{{ $item['menu'] }}</span>
                        </div>
                    </div>

                    {{-- Kartu Kutipan Notebook Bergaris (Persis PDF) --}}
                    <blockquote data-motion-card class="notebook-paper relative mt-5 px-5 pt-5 pb-4">
                        <span class="pointer-events-none absolute -top-3.5 left-4 font-serif text-4xl leading-none text-emerald">
                            “
                        </span>
                        <p class="text-xs leading-relaxed italic text-ink/90 sm:text-[13px]">
                            {{ $item['quote'] }}
                        </p>
                        <footer class="mt-2.5 text-[11px] font-medium text-taupe">
                            — {{ $item['author'] }}
                        </footer>
                    </blockquote>
                </div>
            </article>
        @endforeach
    </section>

    {{-- ================= BAR STATISTIK FOREST GREEN (PERSIS PDF) ================= --}}
    <section class="mx-auto max-w-5xl px-5 pt-8 pb-4">
        <div data-motion-card class="relative overflow-hidden rounded-sm bg-emerald px-6 py-12 text-center text-ivory shadow-lg">
            <span class="pointer-events-none absolute top-5 left-6 text-sm text-ivory/75">✦</span>
            <span class="pointer-events-none absolute right-6 bottom-5 text-sm text-ivory/75">✦</span>

            <div class="mx-auto grid max-w-2xl grid-cols-3 gap-2 sm:gap-4">
                @foreach ($stats as $stat)
                    <div>
                        <p class="font-serif text-3xl font-normal text-gold-light sm:text-5xl">
                            {{ $stat['number'] }}
                        </p>
                        <p class="mt-1 text-[11px] font-medium text-ivory/90 sm:mt-1.5 sm:text-xs">
                            {{ $stat['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-7 sm:mt-8">
                <a href="{{ route('contact') }}" data-motion-btn class="btn-cream px-5 py-3 text-[10px] sm:px-7 sm:py-3.5 sm:text-[11px]">
                    MAU PESAN UNTUK ACARAMU? TANYA ADMIN →
                </a>
            </div>
        </div>
    </section>
@endsection
