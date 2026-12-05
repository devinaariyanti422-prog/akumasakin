@php
    $waNumber  = config('akumasakin.wa', '6281228643644');
    $igHandle  = config('akumasakin.instagram', '@akumasakin_byina');
    $openHours = config('akumasakin.hours', [
        'Senin – Jumat' => '09.00 – 20.00',
        'Sabtu'         => '09.00 – 17.00',
    ]);
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo Admin Aku Masakin, saya ingin tanya-tanya menu katering.');
@endphp

<footer class="relative mt-20 overflow-hidden bg-emerald pt-14 text-ivory">
    {{-- Gelombang Atas Cream -> Forest Green (persis PDF) --}}
    <svg class="pointer-events-none absolute top-0 left-0 h-10 w-full text-ivory" viewBox="0 0 1440 60" fill="currentColor" preserveAspectRatio="none">
        <path d="M0,16 C280,58 580,-10 920,28 C1160,52 1340,22 1440,10 L1440,0 L0,0 Z"></path>
    </svg>

    {{-- Siluet Garpu Kiri & Sendok Kanan --}}
    <svg class="pointer-events-none absolute -bottom-8 -left-4 h-48 w-24 rotate-12 text-white/[0.06]" viewBox="0 0 64 160" fill="currentColor" aria-hidden="true">
        <path d="M16 4c-2 0-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C11 5.5 10 4 8 4S5 5.5 5 7.5V40c0 8 5 14 11 16v92c0 4 3 7 7 7s7-3 7-7V56c6-2 11-8 11-16V7.5c0-2-1-3.5-3-3.5s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C33 5.5 32 4 30 4s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C25 5.5 24 4 22 4s-3 1.5-3 3.5V36c0 3-2 3-2 0V7.5C17 5.5 18 4 16 4z"/>
    </svg>
    <svg class="pointer-events-none absolute -right-4 -bottom-8 h-48 w-24 -rotate-12 text-white/[0.06]" viewBox="0 0 64 160" fill="currentColor" aria-hidden="true">
        <path d="M32 6C19 6 10 18 10 34c0 13 6 23 15 26v88c0 4 3 7 7 7s7-3 7-7V60c9-3 15-13 15-26 0-16-9-28-22-28z"/>
    </svg>

    <div class="relative z-10 mx-auto grid max-w-6xl gap-10 px-5 py-10 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Kolom 1: Logo Box + Tagline --}}
        <div>
            <a href="{{ route('home') }}" class="inline-block rounded-sm bg-ivory px-3.5 py-2.5 shadow-sm">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Aku Masakin" class="h-12 w-auto object-contain">
                @else
                    <span class="font-serif text-xl font-bold text-emerald">Aku Masakin</span>
                @endif
            </a>
            <p class="mt-3.5 font-serif text-base italic text-ivory/90">lapar? sini aku masakin.</p>
        </div>

        {{-- Kolom 2: Jelajah --}}
        <div>
            <h4 class="mb-3.5 font-serif text-lg font-medium text-gold-light">Jelajah</h4>
            <ul class="space-y-2.5 text-xs text-ivory/85">
                <li><a href="{{ route('home') }}" class="transition hover:text-gold-light">Home</a></li>
                <li><a href="{{ route('menu') }}" class="transition hover:text-gold-light">Menu</a></li>
                <li><a href="{{ route('testimonials') }}" class="transition hover:text-gold-light">Testimonials</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-gold-light">Contact</a></li>
            </ul>
        </div>

        {{-- Kolom 3: Hubungi Kami --}}
        <div>
            <h4 class="mb-3.5 font-serif text-lg font-medium text-gold-light">Hubungi Kami</h4>
            <ul class="space-y-3 text-xs text-ivory/85">
                <li>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 transition hover:text-gold-light">
                        <svg class="h-4 w-4 shrink-0 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>
                        </svg>
                        <span>WhatsApp Admin</span>
                    </a>
                </li>
                <li>
                    <a href="{{ config('akumasakin.instagram_url', 'https://www.instagram.com/akumasakin_byina?knvt=dWxxN3lhczl2dXM0') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 transition hover:text-gold-light">
                        <svg class="h-4 w-4 shrink-0 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <circle cx="17.5" cy="6.5" r="1"></circle>
                        </svg>
                        <span>{{ $igHandle }}</span>
                    </a>
                </li>
                <li class="text-ivory/65">
                    {{ config('akumasakin.area_antar', 'Area Gresik dan Surabaya') }}
                </li>
            </ul>
        </div>

        {{-- Kolom 4: Jam Buka --}}
        <div>
            <h4 class="mb-3.5 font-serif text-lg font-medium text-gold-light">Jam Buka</h4>
            <ul class="space-y-2 text-xs text-ivory/85">
                @foreach ($openHours as $day => $time)
                    <li class="flex justify-between gap-3">
                        <span>{{ $day }}</span>
                        <strong class="font-semibold text-ivory">{{ $time }}</strong>
                    </li>
                @endforeach
            </ul>
            <p class="mt-2.5 text-[11px] text-ivory/60">
                Gresik Kota Mas, Gresik
            </p>
        </div>
    </div>

    <div class="relative z-10 border-t border-white/10 pt-4 pb-16 text-center text-xs text-ivory/75 sm:pb-4">
        Dibuat dengan cinta oleh Aku Masakin ✦
    </div>
</footer>

{{-- Floating WhatsApp Button (Pojok Kiri Bawah persis PDF) --}}
<a href="{{ $waUrl }}"
   target="_blank"
   rel="noopener"
   data-motion-btn
   aria-label="Chat WhatsApp Admin"
   class="fixed bottom-4 left-4 z-50 grid h-11 w-11 place-items-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>
    </svg>
</a>
