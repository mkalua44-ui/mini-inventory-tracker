<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        // Search items by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        // Filter items by status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'In Stock':
                    $query->where('quantity', '>', 5);
                    break;

                case 'Low Stock':
                    $query->whereBetween('quantity', [1, 5]);
                    break;

                case 'Out of Stock':
                    $query->where('quantity', 0);
                    break;
            }
        }

        $items = $query->latest()->get();

        // Dashboard statistics
        $totalItems = Item::count();
        $inStock = Item::where('quantity', '>', 5)->count();
        $lowStock = Item::whereBetween('quantity', [1, 5])->count();
        $outOfStock = Item::where('quantity', 0)->count();

        return view('items.index', compact(
            'items',
            'totalItems',
            'inStock',
            'lowStock',
            'outOfStock'
        ));
    }

    public function adjustQuantity(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => 'required|in:increase,decrease',
        ]);

        if ($validated['direction'] === 'increase') {
            $item->increment('quantity');

            return redirect()
                ->route('items.index')
                ->with('success', 'Quantity increased successfully!');
        }

        $updatedItems = Item::query()
            ->whereKey($item->getKey())
            ->where('quantity', '>', 0)
            ->decrement('quantity');

        if ($updatedItems === 0) {
            return redirect()
                ->route('items.index')
                ->with('error', 'Quantity cannot be lower than zero.');
        }

        return redirect()
            ->route('items.index')
            ->with('success', 'Quantity decreased successfully!');
    }

    // CREATE: display the form to create a new item
    public function create()
    {
        return view('items.create');
    }

    // CREATE: save a new inventory item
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

    // UPDATE: display the  edit form
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    // UPDATE: save changes to an existing item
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

    // DELETE: remove an item from the inventory
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Item deleted successfully!');
    }
}
