
@extends('layouts.app')

@section('title', 'Add Inventory Item')

@section('content')

    <div class="page-header">
        <div>
            <h1>Add New Item</h1>
            <p>Enter the details of your inventory item.</p>
        </div>

        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            Back to Inventory
        </a>
    </div>

    <div class="card form-card">

        <form action="{{ route('items.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="name">Item Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter item name"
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
                    value="{{ old('category') }}"
                    placeholder="Enter category"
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
                    value="{{ old('quantity', 0) }}"
                    min="0"
                >

                @error('quantity')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Save Item
            </button>

        </form>

    </div>

@endsection
