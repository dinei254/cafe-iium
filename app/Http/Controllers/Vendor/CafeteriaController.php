<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Cafeteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CafeteriaController extends Controller
{
    public function create()
    {
        // Prevent creating more than one cafeteria
        $existing = Cafeteria::where('user_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('home');
        }

        return view('vendor.cafeteria.create');
    }

    public function store(Request $request)
    {
        // Prevent creating more than one cafeteria
        $existing = Cafeteria::where('user_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('home');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        Cafeteria::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'location' => $request->location,
        ]);

        return redirect()->route('vendor.menu')
            ->with('success', 'Cafeteria created successfully');
    }
}
