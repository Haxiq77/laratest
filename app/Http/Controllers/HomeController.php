<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // load the first 3 shops and their comments + commenter
        $shops = Shop::with(['comments.user'])->take(3)->get();
        return view('home', compact('shops'));
    }
}
