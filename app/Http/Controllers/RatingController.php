<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Rating;
use Illuminate\Http\Request;


class RatingController extends Controller
{
    public function store(Request $request, Shop $shop)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // update or create rating for this user
        Rating::updateOrCreate(
            ['shop_id' => $shop->id, 'user_id' => auth()->id()],
            ['rating' => $request->rating]
        );

        return back()->with('success', 'Thanks for rating!');
    }
}


