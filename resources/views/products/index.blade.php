@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
        <h1 class="mb-4">Products</h1>
        @if(empty($products))
            <p>No products available.</p>
        @endif
    </div>

    <div class="max-w-md mx-auto mt-5">
        <a href="{{ route('products.create') }}" class="btn btn-primary">Create New Product</a>
    </div>
    @foreach($products as $product)
        <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
            <h1 class="mb-4">{{ $product['name'] }}</h1>
            <p>{{ $product['description'] }}</p>
            <div class="mt-3">
                <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-secondary">Edit</a>
            </div>
        </div>
        
        <form method="POST" action="{{ route('products.destroy', $product['id']) }}" class="max-w-md mx-auto mt-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    @endforeach

    
    

        
@endsection