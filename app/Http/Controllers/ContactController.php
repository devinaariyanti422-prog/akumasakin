<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $faqs = [
            [
                'q'    => 'Minimal pesan berapa?',
                'a'    => 'Minimum pemesanan adalah 20 porsi agar seluruh bahan dan masakan dapat kami olah segar khusus untuk acaramu.',
                'open' => false,
            ],
            [
                'q'    => 'Pesan berapa hari sebelumnya?',
                'a'    => 'Pemesanan dilakukan paling lambat H-5 sebelum tanggal pengiriman.',
                'open' => true,
            ],
            [
                'q'    => 'Bagaimana biaya pengirimannya?',
                'a'    => 'Biaya pengiriman ditanggung customer dan menyesuaikan jarak dari Area Gresik dan Surabaya (Gresik Kota Mas). Potongan ongkir 50% untuk makanan berat di atas Rp 1.000.000, atau 30% untuk snack di atas Rp 500.000.',
                'open' => true,
            ],
            [
                'q'    => 'Bagaimana ketentuan pembayarannya?',
                'a'    => 'Pesanan dikonfirmasi setelah pembayaran DP minimal 50%. Pelunasan dilakukan paling lambat pada hari H sebelum pesanan diserahkan.',
                'open' => true,
            ],
            [
                'q'    => 'Menu atau jumlah pesanan bisa diubah?',
                'a'    => 'Bisa. Perubahan jumlah pesanan atau menu dilakukan paling lambat H-3 sebelum pengiriman.',
                'open' => false,
            ],
        ];

        return view('contact', [
            'wa'        => config('akumasakin.wa'),
            'instagram' => config('akumasakin.instagram'),
            'areaAntar' => config('akumasakin.area_antar'),
            'address'   => config('akumasakin.address'),
            'mapsQuery' => config('akumasakin.maps_query'),
            'hours'     => config('akumasakin.hours'),
            'faqs'      => $faqs,
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'date'     => ['nullable', 'string', 'max:50'],
            'portions' => ['nullable', 'string', 'max:50'],
            'message'  => ['required', 'string', 'max:1000'],
        ]);

        $lines = [
            'Halo Admin Aku Masakin, saya ingin tanya / pesan katering:',
            '',
            'Nama: ' . $data['name'],
        ];

        if (! empty($data['date'])) {
            $lines[] = 'Tanggal acara: ' . $data['date'];
        }
        if (! empty($data['portions'])) {
            $lines[] = 'Jumlah porsi: ' . $data['portions'];
        }

        $lines[] = 'Pesan: ' . $data['message'];

        $text = implode("\n", $lines);
        $wa   = config('akumasakin.wa', '6281228643644');

        return redirect()->away('https://wa.me/' . $wa . '?text=' . rawurlencode($text));
    }
}
