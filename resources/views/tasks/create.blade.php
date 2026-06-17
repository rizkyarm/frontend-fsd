@extends('layouts.app')
@section('title', 'Create Tasks')
@section('content')
    <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
        <h1 class="mb-4">Create Tasks</h1>
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
            </div>
            <div class="form-group">
                <label for="price">Date</label>
                <input type="date" name="due_date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date') }}"
                                   min="{{ date('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <textarea class="form-control" id="status" name="status" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Tasks</button>
        </form>
    </div>
@endsection