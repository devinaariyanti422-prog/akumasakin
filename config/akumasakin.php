<?php

return [
    'brand'         => 'Aku Masakin',
    'founder'       => 'by inadevina',
    'wa'            => env('AKU_WA', '6281228643644'),
    'wa_display'    => '0812-2864-3644',
    'instagram'     => env('AKU_IG', '@akumasakin_byina'),
    'instagram_url' => env('AKU_IG_URL', 'https://www.instagram.com/akumasakin_byina?knvt=dWxxN3lhczl2dXM0'),
    'area_antar'    => env('AKU_AREA', 'Area Gresik dan Surabaya'),
    'address'       => env('AKU_ADDRESS', 'Gresik Kota Mas, Gresik, Jawa Timur'),
    'maps_query'    => 'Gresik Kota Mas, Gresik, Jawa Timur',
    'hours'         => [
        'Senin – Jumat' => '09.00 – 20.00',
        'Sabtu'         => '09.00 – 17.00',
    ],
    'terms'         => [
        [
            'num'   => '01',
            'title' => 'Minimum Pemesanan',
            'body'  => 'Minimum pemesanan adalah 20 porsi.',
        ],
        [
            'num'   => '02',
            'title' => 'Waktu Pemesanan',
            'body'  => 'Pemesanan dilakukan paling lambat H-5 sebelum tanggal pengiriman.',
        ],
        [
            'num'   => '03',
            'title' => 'Biaya Pengiriman',
            'body'  => 'Biaya pengiriman sepenuhnya ditanggung oleh customer.',
            'sub'   => [
                'Potongan biaya pengiriman 50% untuk transaksi di atas Rp 1.000.000 (kategori makanan berat).',
                'Potongan biaya pengiriman 30% untuk transaksi di atas Rp 500.000 (kategori snack).',
            ],
        ],
        [
            'num'   => '04',
            'title' => 'Pembayaran DP',
            'body'  => 'Pemesanan dikonfirmasi setelah pembayaran DP minimal 50%.',
        ],
        [
            'num'   => '05',
            'title' => 'Pelunasan',
            'body'  => 'Pelunasan pembayaran dilakukan paling lambat pada hari H, sebelum pesanan diserahkan.',
        ],
        [
            'num'   => '06',
            'title' => 'Perubahan Pesanan',
            'body'  => 'Perubahan jumlah pesanan atau menu dapat dilakukan paling lambat H-3 sebelum pengiriman.',
        ],
    ],
];
