<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopCommentController extends Controller
{
    public function __invoke(Request $request, Shop $shop)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        $shop->comments()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'rating'  => $validated['rating'],
        ]);

        return back()->with('success', 'Comment posted!');
    }
}
