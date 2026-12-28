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

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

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
                    <td>{{ $item->quantity }}</td>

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