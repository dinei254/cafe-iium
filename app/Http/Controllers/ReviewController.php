<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create(MenuItem $menuItem)
    {
        // prevent duplicate review
        $alreadyReviewed = Review::where('user_id', Auth::id())
            ->where('menu_item_id', $menuItem->id)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()->back()->with('error', 'You already reviewed this item.');
        }

        return view('reviews.create', compact('menuItem'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'menu_item_id' => $request->menu_item_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('orders')
            ->with('success', 'Review submitted successfully');
    }
}
