<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $search   = trim((string) $request->query('q', $request->query('search', '')));

        $allMenus       = Menu::all();
        $totalCount     = $allMenus->count();
        $activeCategory = in_array($category, ['nusantara', 'non-nusantara', 'snack'], true)
            ? $category
            : 'semua';

        $menus = $allMenus;

        if ($activeCategory !== 'semua') {
            $menus = $menus->where('category', $activeCategory)->values();
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $menus  = $menus->filter(function (Menu $menu) use ($needle) {
                return str_contains(mb_strtolower($menu->name), $needle)
                    || str_contains(mb_strtolower((string) $menu->description), $needle);
            })->values();
        }

        return view('menu', compact('menus', 'activeCategory', 'search', 'totalCount'));
    }
}
