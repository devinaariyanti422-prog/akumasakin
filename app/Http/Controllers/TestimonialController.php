<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        // Seluruh 9 foto asli kiriman pelanggan (disajikan langsung dari public/images/testimonials)
        $testimonials = [
            [
                'badge'  => 'Acara Sekolah & Pesanan Skala Besar',
                'title'  => 'Kegiatan SSV SMAK St Louis 2 & Bento Crispy',
                'amount' => '150+ Nasi & Bento Box',
                'menu'   => 'Nasi Ayam Bakar, Mie Goreng, Bento Ayam Crispy & Salad',
                'quote'  => 'Pengantaran tepat waktu, kotak rapi, dan seluruh panitia serta peserta suka banget sama ayam bakarnya. Pesanan skala besar tetap hangat dan konsisten!',
                'author' => 'Panitia SSV SMAK St Louis 2 & Sekolah',
                'layout' => 'portrait-pair',
                'photos' => [
                    ['src' => 'images/testimonials/03-ssv-smak-st-louis-2.jpg', 'alt' => 'Pesanan Nasi Ayam Bakar untuk kegiatan SSV SMAK St Louis 2'],
                    ['src' => 'images/testimonials/04-bento-crispy-besar.jpg',  'alt' => 'Pesanan Bento Ayam Crispy Skala Besar'],
                ],
            ],
            [
                'badge'  => 'Nasi Box Kantor & Syukuran',
                'title'  => 'Bento Eksekutif & Nasi Box Komplit',
                'amount' => '100+ Box',
                'menu'   => 'Nasi Ayam Lada Hitam, Sambal Goreng Kentang Puyuh & Nasi Box Syukuran Kerupuk Udang',
                'quote'  => 'Tepat waktu, rapi, higienis, dan semua kolega kebagian porsi pas. Bento hitamnya bikin jamuan rapat kelihatan makin classy!',
                'author' => 'HRD & Panitia Acara Kantor',
                'layout' => 'landscape-pair',
                'photos' => [
                    ['src' => 'images/testimonials/01-bento-lada-hitam.jpg',  'alt' => 'Bento Nasi Ayam Lada Hitam'],
                    ['src' => 'images/testimonials/05-nasi-box-syukuran.jpg', 'alt' => 'Nasi Box Putih Syukuran Komplit'],
                ],
            ],
            [
                'badge'  => 'Ulang Tahun & Peresmian',
                'title'  => 'Tumpeng Kuning & Tumpeng Putih Nusantara',
                'amount' => 'Tampah Besar Komplit',
                'menu'   => 'Tumpeng Nasi Kuning, Tumpeng Putih Urap, Ayam Goreng, Orek Tempe, Mie & Perkedel',
                'quote'  => 'Tamu-tamu puas, penataan tumpengnya cantik dan lauknya melimpah. Terima kasih sudah bikin acara syukuran kami hangat.',
                'author' => 'Keluarga Besar Gresik & Surabaya',
                'layout' => 'landscape-pair',
                'photos' => [
                    ['src' => 'images/testimonials/06-tumpeng-kuning.jpg', 'alt' => 'Tumpeng Kuning Tradisional'],
                    ['src' => 'images/testimonials/02-tumpeng-putih.jpg',  'alt' => 'Tumpeng Putih & Urap Nusantara'],
                ],
            ],
            [
                'badge'  => 'Arisan & Kumpul Keluarga',
                'title'  => 'Soto Banjar Bowl & Paket Sayur Asem',
                'amount' => '80 Porsi',
                'menu'   => 'Soto Banjar Paper Bowl, Nasi Box Ayam Bakar + Sayur Asem & Sambal',
                'quote'  => 'Ibu-ibu pada nambah semua! Kuah soto banjarnya gurih banget, kemasan paper bowl-nya rapi dan nggak tumpah sama sekali.',
                'author' => 'Ketua Arisan & Keluarga',
                'layout' => 'portrait-pair',
                'photos' => [
                    ['src' => 'images/testimonials/08-soto-banjar-bowl.jpg',   'alt' => 'Soto Banjar Paper Bowl'],
                    ['src' => 'images/testimonials/07-nasi-box-sayur-asem.jpg', 'alt' => 'Paket Nasi Box Ayam Bakar & Sayur Asem'],
                ],
            ],
            [
                'badge'  => 'Snack Box Seminar & Hampers Kue',
                'title'  => 'Snack Box, Risoles, Lemper & Kue Kering',
                'amount' => '150+ Box & Toples',
                'menu'   => 'Risoles, Lemper Daun Pisang, Bolu Coklat & Kue Nastar',
                'quote'  => 'Snack-nya fresh, nastarnya lumer, dan kue tradisionalnya lembut banget. Pasti pesan lagi untuk acara berikutnya!',
                'author' => 'Panitia Seminar & Pengajian',
                'layout' => 'portrait-single',
                'photos' => [
                    ['src' => 'images/testimonials/09-snack-box-kue.jpg', 'alt' => 'Snack Box Seminar & Kue Kering Nastar'],
                ],
            ],
        ];

        $stats = [
            ['number' => '500+',                 'label' => 'pesanan'],
            ['number' => '50+',                  'label' => 'pelanggan tetap'],
            ['number' => (string) Menu::count(), 'label' => 'menu'],
        ];

        return view('testimonials', compact('testimonials', 'stats'));
    }
}
