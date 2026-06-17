@extends('layouts.app')

@section('title','login')

@section('content')
    <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Login</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                    <div class="mt-3">
                        <a href="{{ route('register') }}">Don't have an account? Register here.</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection