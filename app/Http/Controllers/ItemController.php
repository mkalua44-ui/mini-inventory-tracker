<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::latest()->get();
        return view('items.index', compact('items'));
    }

    //CREATE: display the form to create a new item
    public function create()
    {
        return view('items.create');
    }

    //CREATE: save a new inventory item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',

        ]);

        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item added successfully!');
    }

    //UPDATE: display the  edit form
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    //UPDATE: save changes to an existing item
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item updated successfully!');
    }

    //DELETE: remove an item from the inventory
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Item deleted successfully!');
    }
}
