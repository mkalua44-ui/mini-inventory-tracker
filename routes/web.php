<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// Displays the item index page
Route::get('/', function () {
    return redirect()->route('items.index');
});

// READ: display all items
Route::get('/items', [ItemController::class, 'index'])
    ->name('items.index');

// CREATE: display the form to create a new item
Route::get('/items/create', [ItemController::class, 'create'])
    ->name('items.create');

// CREATE: save a new inventory item
Route::post('/items', [ItemController::class, 'store'])
    ->name('items.store');

// UPDATE: adjust an item's quantity
Route::post('/items/{item}/quantity', [ItemController::class, 'adjustQuantity'])
    ->name('items.adjust-quantity');

// UPDATE: display the edit form
Route::get('/items/{item}/edit', [ItemController::class, 'edit'])
    ->name('items.edit');

// UPDATE: save changes to an existing item
Route::put('/items/{item}', [ItemController::class, 'update'])
    ->name('items.update');

// DELETE: remove an item from the inventory
Route::delete('/items/{item}', [ItemController::class, 'destroy'])
    ->name('items.destroy');
