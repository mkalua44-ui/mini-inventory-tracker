<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemQuantityAdjustmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_increases_an_items_quantity(): void
    {
        $item = Item::create([
            'name' => 'Notebook',
            'category' => 'Stationery',
            'quantity' => 2,
        ]);

        $response = $this->post(route('items.adjust-quantity', $item), [
            'direction' => 'increase',
        ]);

        $response->assertRedirect(route('items.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'quantity' => 3,
        ]);
    }

    public function test_it_decreases_an_items_quantity(): void
    {
        $item = Item::create([
            'name' => 'Notebook',
            'category' => 'Stationery',
            'quantity' => 2,
        ]);

        $response = $this->post(route('items.adjust-quantity', $item), [
            'direction' => 'decrease',
        ]);

        $response->assertRedirect(route('items.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'quantity' => 1,
        ]);
    }

    public function test_it_does_not_decrease_an_items_quantity_below_zero(): void
    {
        $item = Item::create([
            'name' => 'Notebook',
            'category' => 'Stationery',
            'quantity' => 0,
        ]);

        $response = $this->post(route('items.adjust-quantity', $item), [
            'direction' => 'decrease',
        ]);

        $response->assertRedirect(route('items.index'))
            ->assertSessionHas('error', 'Quantity cannot be lower than zero.');
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'quantity' => 0,
        ]);
    }

    public function test_inventory_displays_quick_quantity_controls(): void
    {
        $item = Item::create([
            'name' => 'Notebook',
            'category' => 'Stationery',
            'quantity' => 0,
        ]);

        $response = $this->get(route('items.index'));

        $response->assertOk()
            ->assertSee('aria-label="Decrease quantity for Notebook"', false)
            ->assertSee('aria-label="Increase quantity for Notebook"', false)
            ->assertSee('disabled', false);
    }
}
