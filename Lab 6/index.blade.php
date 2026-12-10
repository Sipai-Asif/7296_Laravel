@extends('layouts.app')

@section('title', 'Products List')

@section('content')
    <h1>Products List</h1>

    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="background: #fff; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th>ID</th>
                <th>Title</th>
                <th>Price</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product['id'] ?? '-' }}</td>
                    <td>{{ $product['title'] ?? 'N/A' }}</td>
                    <td>${{ $product['price'] ?? '0' }}</td>
                    <td>{{ $product['description'] ?? '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Koi product nahi mila.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection