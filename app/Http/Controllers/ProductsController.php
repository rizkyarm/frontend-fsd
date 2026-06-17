<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductsController extends Controller
{
    public function create()
    {
        return view('products.create');
    }
    public function index()
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_API_URL') . '/products');

        if ($response->successful()) {
            $products = $response->json();
            return view('products.index', compact('products'));
        }

        return back()->withErrors(['message' => 'Failed to fetch products. Please try again.']);
    }

    public function store(Request $request)
    {
        $response = Http::withToken(session('api_token'))->post(env('BACKEND_API_URL') . '/products', [
            'name' => $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status'    => $request->status,
        ]);

        if ($response->successful()) {
            return redirect()->route('products.index')->with('success', 'Product created successfully');
        }
        $errorMessage = $response->json('message');
        return back()->$errorMessage(['message' => 'Failed to create product. Please try again.']);
    }

    public function destroy($id)
    {
        $response = Http::withToken(session('api_token'))->delete(env('BACKEND_API_URL') . "/products/{$id}");

        if ($response->successful()) {
            return redirect()->route('products.index')->with('success', 'Product deleted successfully');
        }

        return back()->withErrors(['message' => 'Failed to delete product. Please try again.']);
    }

    public function edit($id)
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_API_URL') . "/products/{$id}");

        

        if ($response->successful()) {
            $product = $response->json();
            return view('products.edit', compact('product'));
        }

        return back()->withErrors(['message' => 'Failed to fetch product details. Please try again.']);
    }

    public function update(Request $request, $id)
    {
        $response = Http::withToken(session('api_token'))->put(env('BACKEND_API_URL') . "/products/{$id}", [
            'name' => $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status'    => $request->status,
        ]);

        if ($response->successful()) {
            return redirect()->route('products.index')->with('success', 'Product updated successfully');
        }

        return back()->withErrors(['message' => 'Failed to update product. Please try again.']);
    }
}
