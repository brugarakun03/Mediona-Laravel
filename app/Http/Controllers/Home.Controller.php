<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // I-filter ang menus kung may category na pinili
        $menus = Menu::when($request->category, function ($query) use ($request) {
                        $query->where('category', $request->category);
                    })
                    ->get();

        return view('home', compact('menus'));
    }
}