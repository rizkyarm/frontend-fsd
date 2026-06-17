@extends('layouts.app')
@section('title', 'Edit Tasks')
@section('content')
    <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
        <h1 class="mb-4">Edit Tasks</h1>
        <form method="POST" action="{{ route('tasks.update', $tasks['id']) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ $tasks['title'] }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required>{{ $tasks['description'] }}</textarea>
            </div>
            <div class="form-group">
                <label for="price">Date</label>
                <input type="date" name="due_date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date') }}"
                                   min="{{ date('Y-m-d') }}">
            </div>
            <button type="submit" class="btn btn-primary">Update Tasks</button>
        </form>
    </div>
@endsection