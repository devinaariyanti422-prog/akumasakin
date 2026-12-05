@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    @php
        $waUrl = 'https://wa.me/' . $wa . '?text=' . rawurlencode('Halo Admin Aku Masakin, saya ingin tanya menu / hitung porsi katering.');
        $mapsEmbedUrl = 'https://maps.google.com/maps?q=' . rawurlencode($mapsQuery) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
        $mapsLinkUrl  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapsQuery);
    @endphp

    {{-- ================= HEADER CONTACT (PERSIS PDF) ================= --}}
    <section class="relative mx-auto max-w-5xl px-5 pt-10 pb-5 text-center sm:pt-16 sm:pb-6">
        <span class="pointer-events-none absolute top-14 left-[14%] hidden text-lg text-emerald sm:inline">✦</span>

        <h1 data-split-words data-hero-reveal class="font-serif text-3xl font-medium text-emerald sm:text-5xl">
            Yuk, Ngobrol Sama Admin
        </h1>
        <p class="mx-auto mt-2.5 max-w-md text-xs leading-relaxed text-taupe sm:mt-3 sm:text-sm">
            Mau tanya menu, hitung porsi, atau langsung pesan? Admin kami siap bantu.
        </p>
    </section>

    {{-- ================= GRID UTAMA: INFO KONTAK + FORM WHATSAPP ================= --}}
    <section class="mx-auto max-w-5xl px-5 py-6">
        <div class="grid items-start gap-7 lg:grid-cols-12">

            {{-- Kolom Kiri --}}
            <div class="space-y-4 lg:col-span-6">
                {{-- Tombol Lebar CHAT WHATSAPP ADMIN --}}
                <a href="{{ $waUrl }}"
                   target="_blank"
                   rel="noopener"
                   data-motion-btn
                   class="btn-estate flex w-full items-center justify-center gap-2.5 py-4 text-xs">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>
                    </svg>
                    CHAT WHATSAPP ADMIN
                </a>

                {{-- 2 Kartu Kecil: Instagram & Area Antar (Gresik dan Surabaya) --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div data-motion-card class="atelier-card flex items-center gap-3.5 p-4">
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded bg-gold text-ivory">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                <circle cx="12" cy="12" r="4"></circle>
                                <circle cx="17.5" cy="6.5" r="1"></circle>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-ink">Instagram</p>
                            <a href="{{ config('akumasakin.instagram_url', 'https://www.instagram.com/akumasakin_byina?knvt=dWxxN3lhczl2dXM0') }}"
                               target="_blank"
                               rel="noopener"
                               class="block truncate text-xs font-medium text-gold hover:underline">
                                {{ $instagram }}
                            </a>
                        </div>
                    </div>

                    <div data-motion-card class="atelier-card flex items-start gap-3.5 p-4">
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded bg-emerald text-ivory">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-11a6 6 0 1 1 12 0c0 5.67-6 11-6 11Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-ink">Area antar</p>
                            <p class="mt-0.5 text-xs leading-snug text-taupe">
                                {{ $areaAntar }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Kartu Jam Operasional (Senin–Jumat 09.00–20.00, Sabtu 09.00–17.00) --}}
                <div data-motion-card class="atelier-card p-5">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                        </svg>
                        <h2 class="font-serif text-lg font-medium text-ink">Jam Operasional</h2>
                    </div>

                    <div class="mt-3.5 space-y-2.5 text-xs sm:text-sm">
                        @foreach ($hours as $day => $time)
                            <div class="flex items-center justify-between">
                                <span class="text-taupe">{{ $day }}</span>
                                <strong class="font-semibold text-ink">{{ $time }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Google Maps: Gresik Kota Mas --}}
                <div data-motion-card class="overflow-hidden rounded-md border border-[#D4C7B2] bg-[#EAE0CD] shadow-sm">
                    <div class="h-52 w-full">
                        <iframe
                            title="Lokasi Dapur Aku Masakin - Gresik Kota Mas"
                            src="{{ $mapsEmbedUrl }}"
                            class="h-full w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-t border-[#D4C7B2] bg-white px-4 py-3 text-xs">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="h-4 w-4 shrink-0 text-emerald" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-11a6 6 0 1 1 12 0c0 5.67-6 11-6 11Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            <span class="truncate font-semibold text-ink">{{ $address }}</span>
                        </div>
                        <a href="{{ $mapsLinkUrl }}" target="_blank" rel="noopener" class="shrink-0 font-semibold text-gold hover:text-emerald hover:underline">
                            Buka Maps →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Form Notebook "Tulis pesananmu" --}}
            <div class="lg:col-span-6">
                <div data-motion-card class="notebook-paper p-5 sm:p-8">
                    <h2 class="font-serif text-2xl font-medium text-ink">Tulis pesananmu</h2>
                    <p class="mt-1 text-xs text-taupe">
                        Setelah klik kirim, WhatsApp terbuka dengan pesan sudah terisi.
                    </p>

                    <form method="GET" action="{{ route('contact.send') }}" target="_blank" class="mt-6 space-y-4">
                        <div>
                            <label for="name" class="mb-1 block text-xs font-semibold text-ink">Nama</label>
                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama kamu"
                                   required
                                   class="editorial-field">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="date" class="mb-1 block text-xs font-semibold text-ink">Tanggal acara</label>
                                <input id="date"
                                       type="date"
                                       name="date"
                                       value="{{ old('date') }}"
                                       class="editorial-field">
                            </div>

                            <div>
                                <label for="portions" class="mb-1 block text-xs font-semibold text-ink">Jumlah porsi</label>
                                <input id="portions"
                                       type="number"
                                       min="20"
                                       name="portions"
                                       value="{{ old('portions') }}"
                                       placeholder="cth: 40"
                                       class="editorial-field">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="mb-1 block text-xs font-semibold text-ink">Pesan</label>
                            <textarea id="message"
                                      name="message"
                                      rows="4"
                                      required
                                      placeholder="Mau menu apa? Ada pantangan?"
                                      class="editorial-field">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" data-motion-btn class="btn-estate w-full py-3.5">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>
                            </svg>
                            KIRIM LEWAT WHATSAPP
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </section>

    {{-- ================= YANG SERING DITANYA (FAQ <details> TANPA JS) ================= --}}
    <section class="mx-auto max-w-3xl px-5 pt-12 pb-6">
        <h2 data-split-words class="text-center font-serif text-3xl font-medium text-emerald sm:text-4xl">
            Yang Sering Ditanya
        </h2>

        <div class="mt-7 space-y-3">
            @foreach ($faqs as $faq)
                <details @if (! empty($faq['open'])) open @endif
                         class="group rounded-md border border-[#D8CEBE] bg-white px-5 py-4 shadow-xs transition hover:border-gold">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-xs font-semibold text-ink sm:text-sm [&::-webkit-details-marker]:hidden">
                        <span>{{ $faq['q'] }}</span>
                        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald text-xs font-bold text-ivory transition-transform duration-300 group-open:rotate-45">
                            +
                        </span>
                    </summary>
                    <p class="mt-3 text-xs leading-relaxed text-taupe sm:text-[13px]">
                        {{ $faq['a'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </section>
@endsection
