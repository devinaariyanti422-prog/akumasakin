@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <section class="relative overflow-hidden bg-emerald pt-12 pb-16 text-center text-ivory">
        <div class="relative z-10 mx-auto max-w-4xl px-5">
            <h1 data-split-words data-hero-reveal class="font-serif text-4xl font-medium text-ivory sm:text-5xl">
                Keranjang Pesananmu
            </h1>
            <p class="mt-2 text-sm text-ivory/80">
                Periksa kembali menu dan jumlah porsi sebelum dikirim ke WhatsApp Admin.
            </p>
        </div>
        <svg class="pointer-events-none absolute bottom-0 left-0 h-8 w-full text-ivory" viewBox="0 0 1440 50" fill="currentColor" preserveAspectRatio="none">
            <path d="M0,34 C340,0 740,56 1120,20 C1280,6 1380,14 1440,24 L1440,50 L0,50 Z"></path>
        </svg>
    </section>

    <section class="mx-auto max-w-4xl px-5 py-10">
        @if (empty($cart))
            <div data-motion-card class="atelier-card p-12 text-center">
                <p class="font-serif text-3xl font-medium text-emerald">Keranjangmu masih kosong</p>
                <p class="mt-2 text-sm text-taupe">Yuk pilih menu favoritmu dari 36 pilihan hidangan dan snack Aku Masakin.</p>
                <a href="{{ route('menu') }}" data-motion-btn class="btn-estate mt-6">LIHAT KATALOG →</a>
            </div>
        @else
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-4">
                <p class="text-xs text-taupe">
                    Total <strong class="text-ink">{{ $totalQty }}</strong> item dipilih
                </p>
                <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-burgundy underline hover:opacity-75">
                        Kosongkan Keranjang
                    </button>
                </form>
            </div>

            @if ($totalQty < 20)
                <div class="mt-4 rounded border border-gold/50 bg-white px-4 py-3 text-xs text-taupe">
                    <strong class="text-emerald">Catatan Ketentuan:</strong> Minimum pemesanan adalah <strong>20 porsi</strong> (saat ini {{ $totalQty }} item). Pemesanan paling lambat H-5 sebelum tanggal pengiriman.
                </div>
            @endif

            @if (! empty($shippingPerks))
                <div class="mt-4 rounded border border-emerald/40 bg-emerald/5 px-4 py-3 text-xs text-emerald">
                    <p class="font-semibold">✦ Subsidi Ongkir Aktif:</p>
                    <ul class="mt-1 space-y-0.5">
                        @foreach ($shippingPerks as $perk)
                            <li>• {{ $perk }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-5 space-y-3.5">
                @foreach ($cart as $id => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; @endphp

                    <div data-motion-card class="atelier-card flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full border border-hairline bg-parchment p-1">
                                @if (! empty($item['image']))
                                    <img data-motion-img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full rounded-full object-cover">
                                @endif
                            </div>
                            <div>
                                <h3 class="font-serif text-xl font-medium text-ink">{{ $item['name'] }}</h3>
                                <p class="text-xs text-taupe">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }} / {{ $item['unit'] ?? 'porsi' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                            <form method="POST" action="{{ route('cart.update', $id) }}" class="inline-flex items-center rounded-full border border-[#D4C7B2] bg-white px-2 py-0.5">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="px-2 text-sm text-taupe hover:text-emerald">−</button>
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" onchange="this.form.submit()"
                                       class="w-12 bg-transparent text-center text-xs font-semibold text-ink focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-2 text-sm text-taupe hover:text-emerald">+</button>
                            </form>

                            <p class="w-28 text-right font-sans text-sm font-bold text-burgundy">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </p>

                            <form method="POST" action="{{ route('cart.remove', $id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="grid h-8 w-8 place-items-center rounded border border-hairline text-xs text-taupe hover:border-burgundy hover:text-burgundy" title="Hapus">
                                    ✕
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Total + Pesan lewat WhatsApp --}}
            <div class="notebook-paper mt-6 p-6 sm:p-8">
                <div class="flex items-center justify-between border-b border-hairline pb-4">
                    <div>
                        <p class="font-serif text-2xl font-medium text-ink">Total Estimasi</p>
                        <p class="text-xs text-taupe">DP minimal 50%: Rp {{ number_format((int) ceil($total * 0.5), 0, ',', '.') }}</p>
                    </div>
                    <p class="font-sans text-2xl font-bold text-burgundy">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </p>
                </div>

                <form method="GET" action="{{ route('cart.checkout') }}" target="_blank" class="mt-5 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="cart_name" class="mb-1 block text-xs font-semibold text-ink">Nama pemesan</label>
                            <input id="cart_name" type="text" name="name" placeholder="Nama kamu" class="editorial-field">
                        </div>
                        <div>
                            <label for="cart_date" class="mb-1 block text-xs font-semibold text-ink">Tanggal acara (min. H-5)</label>
                            <input id="cart_date" type="date" name="date" class="editorial-field">
                        </div>
                    </div>
                    <div>
                        <label for="cart_notes" class="mb-1 block text-xs font-semibold text-ink">Catatan (varian rasa / alamat Gresik atau Surabaya)</label>
                        <input id="cart_notes" type="text" name="notes" placeholder="Contoh: Bakpao rasa coklat & ayam, kirim ke Gresik Kota Mas" class="editorial-field">
                    </div>

                    <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('menu') }}" class="btn-estate-outline w-full sm:w-auto">← TAMBAH MENU LAIN</a>
                        <button type="submit" data-motion-btn class="btn-estate w-full py-3.5 sm:w-auto">
                            PESAN LEWAT WHATSAPP →
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </section>
@endsection
