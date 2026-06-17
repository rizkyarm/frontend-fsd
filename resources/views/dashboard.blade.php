@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Dashboard</h1>
                <p>Welcome to your dashboard!</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">View Products</a>
            </div>
        </div>
    </div>
@endsection