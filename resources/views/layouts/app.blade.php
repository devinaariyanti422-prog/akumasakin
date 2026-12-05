<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') — Aku Masakin</title>

    {{-- Editorial Fonts: Cormorant Garamond (Serif) + Plus Jakarta Sans (Body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-ivory text-ink selection:bg-emerald selection:text-ivory">

    @include('navbar')

    @if (session('success'))
        <div class="mx-auto mt-4 max-w-5xl px-4">
            <div class="flex flex-wrap items-center justify-between gap-2.5 rounded border border-gold/50 bg-white px-4 py-3 text-xs font-medium text-emerald shadow-sm sm:px-5">
                <span class="flex items-center gap-2">
                    <span class="shrink-0 text-gold">✦</span>
                    <span>{{ session('success') }}</span>
                </span>
                <a href="{{ route('cart.index') }}" class="shrink-0 text-[11px] font-semibold tracking-[0.16em] text-gold uppercase hover:text-emerald">
                    Lihat Keranjang →
                </a>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('footer')

</body>
</html>
