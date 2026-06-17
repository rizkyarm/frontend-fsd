@extends('layouts.app')
@section('title', 'Edit Product')
@section('content')
    <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
        <h1 class="mb-4">Edit Product</h1>
        <form method="POST" action="{{ route('products.update', $product['id']) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $product['name'] }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required>{{ $product['description'] }}</textarea>
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" name="due_date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date') }}"
                                   min="{{ date('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label for="name">Status</label>
                <input class="form-control" id="status" name="status" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
        </form>
    </div>
@endsection