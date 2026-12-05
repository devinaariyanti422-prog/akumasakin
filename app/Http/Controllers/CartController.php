<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);

        $total      = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $heavyTotal = collect($cart)->where('category', '!=', 'snack')->sum(fn ($item) => $item['price'] * $item['quantity']);
        $snackTotal = collect($cart)->where('category', 'snack')->sum(fn ($item) => $item['price'] * $item['quantity']);
        $totalQty   = collect($cart)->sum('quantity');

        $shippingPerks = [];
        if ($heavyTotal > 1000000) {
            $shippingPerks[] = 'Potongan biaya pengiriman 50% aktif (transaksi makanan berat di atas Rp 1.000.000).';
        }
        if ($snackTotal > 500000) {
            $shippingPerks[] = 'Potongan biaya pengiriman 30% aktif (transaksi snack di atas Rp 500.000).';
        }

        return view('cart', compact('cart', 'total', 'totalQty', 'shippingPerks'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id'  => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $menu = Menu::findOrFail((int) $data['menu_id']);
        $qty  = (int) ($data['quantity'] ?? 1);
        $cart = session('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $qty;
        } else {
            $cart[$menu->id] = [
                'id'       => $menu->id,
                'name'     => $menu->name,
                'category' => $menu->category,
                'price'    => $menu->price,
                'unit'     => $menu->unit,
                'image'    => $menu->image,
                'quantity' => $qty,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', $menu->name . ' (' . $qty . ' ' . $menu->unit . ') ditambahkan ke keranjang.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $cart = session('cart', []);

        if (! isset($cart[$id])) {
            return redirect()->route('cart.index');
        }

        $qty = (int) $request->input('quantity', 1);

        if ($qty <= 0) {
            unset($cart[$id]);
            session(['cart' => $cart]);

            return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
        }

        $cart[$id]['quantity'] = $qty;
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Jumlah pesanan diperbarui.');
    }

    public function remove(int $id): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $lines = [
            'Halo Admin Aku Masakin, saya ingin memesan katering:',
            '',
        ];

        $total = 0;
        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total   += $subtotal;
            $lines[]  = sprintf(
                '- %s (%d %s x Rp %s) = Rp %s',
                $item['name'],
                $item['quantity'],
                $item['unit'] ?? 'porsi',
                number_format($item['price'], 0, ',', '.'),
                number_format($subtotal, 0, ',', '.')
            );
        }

        $lines[] = '';
        $lines[] = 'Total Estimasi: Rp ' . number_format($total, 0, ',', '.');
        $lines[] = 'DP Minimal (50%): Rp ' . number_format((int) ceil($total * 0.5), 0, ',', '.');

        if ($request->filled('name')) {
            $lines[] = 'Nama: ' . $request->input('name');
        }
        if ($request->filled('date')) {
            $lines[] = 'Tanggal acara: ' . $request->input('date');
        }
        if ($request->filled('notes')) {
            $lines[] = 'Catatan: ' . $request->input('notes');
        }

        $lines[] = '';
        $lines[] = 'Mohon info ketersediaan jadwal & ongkir untuk area Gresik / Surabaya. Terima kasih!';

        $text = implode("\n", $lines);
        $wa   = config('akumasakin.wa', '6281228643644');

        return redirect()->away('https://wa.me/' . $wa . '?text=' . rawurlencode($text));
    }
}
