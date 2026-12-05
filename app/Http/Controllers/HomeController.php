<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $allMenus = Menu::all();

        $bestSellerOrder = [
            'Ayam Geprek Sambel Bawang',
            'Siomay Bandung',
            'Soto Banjar',
        ];

        $bestSellers = $allMenus
            ->where('is_best_seller', true)
            ->sortBy(function (Menu $m) use ($bestSellerOrder) {
                $pos = array_search($m->name, $bestSellerOrder, true);

                return $pos === false ? 99 : $pos;
            })
            ->take(3)
            ->values();

        $heroNames = [
            'Soto Banjar',
            'Siomay Bandung',
            'Ayam Geprek Sambel Bawang',
            'Nasi Uduk',
        ];

        $heroMenus = $allMenus
            ->whereIn('name', $heroNames)
            ->sortBy(fn (Menu $m) => array_search($m->name, $heroNames, true))
            ->values();

        $marqueeMenus = $allMenus->pluck('name');
        $totalMenus   = $allMenus->count();

        return view('home', compact('bestSellers', 'heroMenus', 'marqueeMenus', 'totalMenus'));
    }
}
