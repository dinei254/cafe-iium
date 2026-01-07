<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Cafeteria;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CategoryController extends Controller
{
    public function index()
    {
        $cafeteria = Cafeteria::where('user_id', Auth::user()->id)->first();

        if (!$cafeteria) {
            abort(403);
        }

        $categories = $cafeteria->categories ?? collect();


        return view('vendor.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $cafeteria = Cafeteria::where('user_id', Auth::user()->id)->first();

        if (!$cafeteria) {
            abort(403);
        }

        Category::create([
            'name' => $request->name,
            'cafeteria_id' => $cafeteria->id,
        ]);

        return redirect()->back()->with('success', 'Category added');
    }
}
