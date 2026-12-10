@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <h1>Add New Product</h1>

    <form action="{{ url('/products') }}" method="POST" style="background: #fff; padding: 20px; border: 1px solid #e5e7eb; border-radius: 6px;">
        @csrf

        <div style="margin-bottom: 12px;">
            <label><strong>Product Title:</strong></label><br>
            <input type="text" name="title" value="{{ old('title') }}" required style="width: 100%; padding: 8px; margin-top: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Price:</strong></label><br>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required style="width: 100%; padding: 8px; margin-top: 4px;">
        </div>

        <div style="margin-bottom: 14px;">
            <label><strong>Description:</strong></label><br>
            <textarea name="description" rows="3" style="width: 100%; padding: 8px; margin-top: 4px;">{{ old('description') }}</textarea>
        </div>

        <button type="submit" style="padding: 10px 18px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Save Product
        </button>
    </form>
@endsection