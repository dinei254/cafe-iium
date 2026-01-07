<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Cafeteria;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index()
    {
        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria) {
            abort(403);
        }

        $menuItems = $cafeteria->menuItems;

        return view('vendor.menu.index', compact('menuItems'));
    }

    public function create()
    {
        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria) {
            abort(403);
        }

       $categories = \App\Models\Category::all();

        return view('vendor.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
        ]);

        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria) {
            abort(403);
        }

        $data = [
            'cafeteria_id' => $cafeteria->id,
            'category_id'  => $request->category_id,
            'name'         => $request->name,
            'price'        => $request->price,
            'status'       => 1, // available by default
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('menu_images', 'public');
        }

        MenuItem::create($data);

        return redirect()->route('vendor.menu')
            ->with('success', 'Menu item added successfully');
    }

    public function edit(MenuItem $item)
    {
        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria || $item->cafeteria_id !== $cafeteria->id) {
            abort(403);
        }

        $categories = \App\Models\Category::all();

        return view('vendor.menu.edit', compact('item', 'categories'));
    }

    public function update(Request $request, MenuItem $item)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'required|boolean',
            'image'       => 'nullable|image|max:2048',
        ]);

        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria || $item->cafeteria_id !== $cafeteria->id) {
            abort(403);
        }

        $item->name = $request->name;
        $item->price = $request->price;
        $item->category_id = $request->category_id;
        $item->status = $request->status;

        if ($request->hasFile('image')) {
            $item->image = $request->file('image')
                ->store('menu_images', 'public');
        }

        $item->save();

        return redirect()->route('vendor.menu')
            ->with('success', 'Menu item updated successfully');
    }

    public function destroy(MenuItem $item)
    {
        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria || $item->cafeteria_id !== $cafeteria->id) {
            abort(403);
        }

        $item->delete();

        return redirect()->route('vendor.menu')
            ->with('success', 'Menu item deleted');
    }

    public function toggleStatus(MenuItem $item)
    {
        $cafeteria = Cafeteria::where('user_id', Auth::id())->first();

        if (!$cafeteria || $item->cafeteria_id !== $cafeteria->id) {
            abort(403);
        }

        $item->status = !$item->status;
        $item->save();

        return redirect()->back();
    }
}
