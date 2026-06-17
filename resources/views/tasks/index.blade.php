@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
        <h1 class="mb-4">Tasks</h1>
        @if(empty($tasks))
            <p>No tasks available.</p>
        @endif
    </div>

    <div class="max-w-md mx-auto mt-5">
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create New tasks</a>
    </div>
    @foreach($tasks as $task)
        <div class="max-w-md mx-auto mt-5 bg-white p-5 rounded shadow">
            <h1 class="mb-4">{{ $task['title'] }}</h1>
            <p>{{ $task['description'] }}</p>
            <strong>{{ $task['due_date'] }}</strong>
            <div class="mt-3">
                <a href="{{ route('tasks.edit', $task['id']) }}" class="btn btn-secondary">Edit</a>
            </div>
        </div>
        
        <form method="POST" action="{{ route('tasks.destroy', $task['id']) }}" class="max-w-md mx-auto mt-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    @endforeach

    
    

        
@endsection