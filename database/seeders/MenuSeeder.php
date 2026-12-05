<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 36 Menu Terbaru dari Menu AKU_MASAKIN.pdf
        // [nama, kategori, isi paket, harga, satuan, best seller?, foto]
        // Kategori: nusantara | non-nusantara | snack
        $menus = [
            // ===== MASAKAN NUSANTARA (20 Menu) =====
            ['Soto Betawi', 'nusantara', 'Nasi, daging, kentang, tomat, sambel & jeruk limau', 20000, 'porsi', false, 'menus/soto-betawi.png'],
            ['Soto Banjar', 'nusantara', 'Nasi, ayam, bihun, perkedel, telur, sambal, jeruk nipis, bawang goreng', 20000, 'porsi', true, 'menus/soto-banjar.png'],
            ['Ayam Bakar Taliwang', 'nusantara', 'Nasi, ayam, plecing kangkung', 20000, 'porsi', false, 'menus/ayam-bakar-taliwang.png'],
            ['Nasi Gandul', 'nusantara', 'Nasi, daging, telur, sambal, jeruk nipis, bawang goreng', 18000, 'porsi', false, 'menus/nasi-gandul.png'],
            ['Soto Mie Bogor', 'nusantara', 'Daging, bihun, mie, kikil, kentang, risol bihun, sambal, jeruk nipis', 20000, 'porsi', false, 'menus/soto-mie-bogor.png'],
            ['Siomay Bandung', 'nusantara', 'Siomay bulat, siomay tahu, siomay pare, siomay kubis, kentang, telur, jeruk limau, bumbu kacang', 15000, 'porsi', true, 'menus/siomay-bandung.png'],
            ['Nasi Kuning', 'nusantara', 'Nasi kuning, sambal goreng kentang, ayam goreng, telur, kering tempe, perkedel, timun', 22000, 'porsi', false, 'menus/nasi-kuning.jpg'],
            ['Nasi Uduk', 'nusantara', 'Nasi uduk, ayam goreng, bihun, eseng-eseng tempe, sambal, kerupuk', 22000, 'porsi', false, 'menus/nasi-uduk.png'],
            ['Lontong Padang', 'nusantara', 'Lontong, ayam, gulai nangka, tahu, daun pakis, kerupuk', 20000, 'porsi', false, 'menus/lontong-padang.png'],
            ['Gado-gado', 'nusantara', 'Lontong, telur, kentang, tahu, tempe, timun, tomat, selada, kol, tauge, kerupuk, bumbu kacang', 15000, 'porsi', false, 'menus/gado-gado.png'],
            ['Soto Padang', 'nusantara', 'Nasi, bihun, daging, perkedel, kerupuk, sambal, jeruk nipis', 20000, 'porsi', false, 'menus/soto-padang.png'],
            ['Soto Ceker', 'nusantara', 'Nasi, ayam, bihun, ceker, telur, jeruk nipis, sambal, kerupuk', 18000, 'porsi', false, 'menus/soto-ceker.png'],
            ['Nasi Bakar Daun Jeruk Ikan Tongkol', 'nusantara', 'Nasi daun jeruk, ikan tongkol, tahu tempe goreng', 17000, 'porsi', false, 'menus/nasi-bakar-daun-jeruk-ikan-tongkol.png'],
            ['Ayam Bakar + Sayur Asem', 'nusantara', 'Nasi, ayam bakar, tahu tempe goreng, sayur asem, sambal', 22000, 'porsi', false, 'menus/ayam-bakar-sayur-asem.png'],
            ['Nasi Campur', 'nusantara', 'Nasi, telur balado, ayam goreng, oseng tempe kacang panjang', 22000, 'porsi', false, 'menus/nasi-campur.jpg'],
            ['Penyetan', 'nusantara', 'Nasi, ayam goreng, lalapan, terong, tahu goreng, sambal', 22000, 'porsi', false, 'menus/penyetan.jpg'],
            ['Nasi Telor Balado', 'nusantara', 'Nasi, telur balado, ayam suwir, mie goreng, telur dadar, oseng buncis', 22000, 'porsi', false, 'menus/nasi-telor-balado.jpg'],
            ['Nasi Ayam Lada Hitam', 'nusantara', 'Nasi, ayam lada hitam, sambal goreng kentang puyuh, tahu goreng, timun', 20000, 'porsi', false, 'menus/nasi-ayam-lada-hitam.png'],
            ['Ayam Goreng Bumbu Bebek', 'nusantara', 'Nasi, ayam goreng, sambal, bumbu bebek, lalapan', 22000, 'porsi', false, 'menus/ayam-goreng-bumbu-bebek.png'],
            ['Ayam Saus Madu', 'nusantara', 'Nasi, ayam saus madu, lalapan', 18000, 'porsi', false, 'menus/ayam-saus-madu.png'],

            // ===== MASAKAN NON NUSANTARA (6 Menu) =====
            ['Mie Pangsit', 'non-nusantara', 'Mie, pangsit goreng, ayam cincang, daun bawang', 15000, 'porsi', false, 'menus/mie-pangsit.png'],
            ['Mie Ayam', 'non-nusantara', 'Mie, ayam kecap, sayur, sambal', 15000, 'porsi', false, 'menus/mie-ayam.png'],
            ['Ayam Geprek Sambel Bawang', 'non-nusantara', 'Nasi, ayam geprek, sambel bawang, timun, selada', 15000, 'porsi', true, 'menus/ayam-geprek-sambel-bawang.png'],
            ['Ayam Geprek Sambal Matah', 'non-nusantara', 'Nasi, ayam geprek, sambal matah, timun, selada', 15000, 'porsi', false, 'menus/ayam-geprek-sambal-matah.png'],
            ['Geprek Mozarella', 'non-nusantara', 'Nasi, ayam geprek, keju mozarella leleh, timun', 18000, 'porsi', false, 'menus/geprek-mozarella.png'],
            ['Geprek Mentai', 'non-nusantara', 'Nasi, ayam geprek, saus mentai, timun, selada', 15000, 'porsi', false, 'menus/geprek-mentai.png'],

            // ===== SNACK & PATISSERIE (10 Menu) =====
            ['Dimsum Goreng Keju', 'snack', 'Dimsum goreng renyah isi keju leleh', 5000, 'pcs', false, 'menus/dimsum-goreng-keju.png'],
            ['Siomay', 'snack', 'Siomay kukus lembut disajikan dengan saus khas', 2500, 'pcs', false, 'menus/siomay.png'],
            ['Tahu Isi Sayur', 'snack', 'Tahu goreng renyah berisi tumisan sayuran segar', 3000, 'pcs', false, 'menus/tahu-isi-sayur.png'],
            ['Udang Keju', 'snack', 'Udang & keju leleh berbalut tepung renyah keemasan', 3000, 'pcs', false, 'menus/udang-keju.png'],
            ['Bakpao', 'snack', 'Tersedia rasa: coklat, blueberry, ayam, kacang tanah', 5000, 'pcs', false, 'menus/bakpao.png'],
            ['Donat', 'snack', 'Tersedia rasa: coklat, oreo, tiramisu', 5000, 'pcs', false, 'menus/donat.png'],
            ['Double Chocolate Cookies', 'snack', 'Soft cookies coklat ganda dengan lelehan dark chocolate', 12000, 'pcs', false, 'menus/double-chocolate-cookies.png'],
            ['Chocolate Muffin', 'snack', 'Muffin coklat lembut panggang segar setiap hari', 10000, 'pcs', false, 'menus/chocolate-muffin.png'],
            ['Brownies Original', 'snack', 'Fudgy brownies klasik dengan taburan almond panggang', 10000, 'pcs', false, 'menus/brownies-original.png'],
            ['Brownies Cookies', 'snack', 'Perpaduan fudgy brownies dan soft cookie choco chip', 10000, 'pcs', false, 'menus/brownies-cookies.png'],
        ];

        foreach ($menus as [$name, $category, $description, $price, $unit, $best, $image]) {
            Menu::updateOrCreate(
                ['name' => $name],
                [
                    'category'       => $category,
                    'description'    => $description,
                    'price'          => $price,
                    'unit'           => $unit,
                    'is_best_seller' => $best,
                    'image'          => $image,
                ]
            );
        }
    }
}
