
@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('content')

    <div class="page-header">
        <div>
            <h1>Edit Inventory Item</h1>
            <p>Update the details of {{ $item->name }}.</p>
        </div>

        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            Back to Inventory
        </a>
    </div>

    <div class="card form-card">

        <form action="{{ route('items.update', $item->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Item Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $item->name) }}"
                >

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="category">Category</label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    value="{{ old('category', $item->category) }}"
                >

                @error('category')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity', $item->quantity) }}"
                    min="0"
                >

                @error('quantity')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update Item
            </button>

        </form>

    </div>

@endsection
