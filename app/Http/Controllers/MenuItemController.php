<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::orderBy('id')->get();
        return view('menu.items', compact('menuItems'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:120',
            'price'    => 'required|numeric|min:0',
            'category' => 'required|in:food,beverage,condiment',
        ]);

        $menuItem->update($validated);

        return response()->json([
            'success' => true,
            'item'    => $menuItem->fresh(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:120',
            'price'    => 'required|numeric|min:0',
            'category' => 'required|in:food,beverage,condiment',
        ]);

        $menuItem = MenuItem::create($validated);

        return response()->json([
            'success' => true,
            'item'    => $menuItem,
        ], 201);
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();
        return response()->json(['success' => true]);
    }
}