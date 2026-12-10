<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    private string $apiUrl = 'https://dummyjson.com/products';

    public function index()
    {
        $response = Http::get($this->apiUrl);

        $products = $response->successful()
            ? ($response->json('products') ?? $response->json() ?? [])
            : [];

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $response = Http::post($this->apiUrl . '/add', $validated);

        if ($response->successful()) {
            return redirect('/products')->with('success', 'Product API ke zariye add ho gaya!');
        }

        return back()->withInput()->with('error', 'Product API me add nahi ho paaya.');
    }
}