@extends('layouts.app')

@section('title', 'Inventory Dashboard')

@section('content')

<div class="page-header">
    <div>
        <h1>Inventory Dashboard</h1>
        <p>Manage and monitor your inventory.</p>
    </div>

    <a href="{{ route('items.create') }}" class="btn btn-primary">Add New Item</a>

</div>
<div class="stats-container">

    <div class="stat-card">
        <h3>Total Items</h3>
        <p>{{ $totalItems }}</p>
    </div>

    <div class="stat-card">
        <h3>In Stock</h3>
        <p>{{ $inStock }}</p>
    </div>

    <div class="stat-card">
        <h3>Low Stock</h3>
        <p>{{ $lowStock }}</p>
    </div>

    <div class="stat-card">
        <h3>Out of Stock</h3>
        <p>{{ $outOfStock }}</p>
    </div>

</div>
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert alert-error">
    {{ session('error') }}
</div>
@endif
@if($errors->any())
<div class="alert alert-error">
    {{ $errors->first() }}
</div>
@endif

<form action="{{ route('items.index') }}" method="GET" class="filter-form">

    <input
        type="text"
        name="search"
        placeholder="Search by item name..."
        value="{{ request('search') }}">

    <select name="status">
        <option value="">All Statuses</option>

        <option value="In Stock"
            {{ request('status') == 'In Stock' ? 'selected' : '' }}>
            In Stock
        </option>

        <option value="Low Stock"
            {{ request('status') == 'Low Stock' ? 'selected' : '' }}>
            Low Stock
        </option>

        <option value="Out of Stock"
            {{ request('status') == 'Out of Stock' ? 'selected' : '' }}>
            Out of Stock
        </option>
    </select>

    <button type="submit" class="btn btn-primary">
        Search / Filter
    </button>

    <a href="{{ route('items.index') }}" class="btn btn-secondary">
        Reset
    </a>

</form>

<div class="card">
    <h2>Inventory Items</h2>

    @if ($items->isEmpty())
    <p class="empty-state">No items found in the inventory.</p>
    @else

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category }}</td>
                    <td class="quantity-column">
                        <div class="quantity-control">
                            <form action="{{ route('items.adjust-quantity', $item) }}" method="POST">
                                @csrf
                                <input type="hidden" name="direction" value="decrease">
                                <button
                                    type="submit"
                                    class="btn btn-sm btn-secondary"
                                    aria-label="Decrease quantity for {{ $item->name }}"
                                    @disabled($item->quantity === 0)
                                >-</button>
                            </form>

                            <span>{{ $item->quantity }}</span>

                            <form action="{{ route('items.adjust-quantity', $item) }}" method="POST">
                                @csrf
                                <input type="hidden" name="direction" value="increase">
                                <button
                                    type="submit"
                                    class="btn btn-sm btn-secondary"
                                    aria-label="Increase quantity for {{ $item->name }}"
                                >+</button>
                            </form>
                        </div>
                    </td>

                    <td>
                        <span class="badge">
                            {{ $item->status }}
                        </span>

                    </td>

                    <td class="actions">
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>

                        <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this item?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
    @endif
</div>
@endsection