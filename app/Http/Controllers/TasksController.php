<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class TasksController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function index()
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_API_URL') . '/tasks');

        if ($response->successful()) {
            $tasks = $response->json();
            return view('tasks.index', compact('tasks'));
        }

        return back()->withErrors(['message' => 'Failed to fetch tasks. Please try again.']);
    }

    public function store(Request $request)
    {
        $response = Http::withToken(session('api_token'))->post(env('BACKEND_API_URL') . '/tasks', [
            'title' => $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status'    =>$request->status,
        ]);

        if ($response->successful()) {
            return redirect()->route('tasks.index')->with('success', 'Task created successfully');
        }
        $errorMessage = $response->json('message');
        return back()->$errorMessage(['message' => 'Failed to create task. Please try again.']);
    }

    public function destroy($id)
    {
        $response = Http::withToken(session('api_token'))->delete(env('BACKEND_API_URL') . "/tasks/{$id}");

        if ($response->successful()) {
            return redirect()->route('tasks.index')->with('success', 'task deleted successfully');
        }

        return back()->withErrors(['message' => 'Failed to delete task. Please try again.']);
    }

    public function edit($id)
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_API_URL') . "/tasks/{$id}");

        

        if ($response->successful()) {
            $task = $response->json();
            return view('tasks.edit', compact('task'));
        }

        return back()->withErrors(['message' => 'Failed to fetch task details. Please try again.']);
    }

    public function update(Request $request, $id)
    {
        $response = Http::withToken(session('api_token'))->put(env('BACKEND_API_URL') . "/tasks/{$id}", [
            'title' => $request->name,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status'    =>$request->status,
        ]);

        if ($response->successful()) {
            return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
        }

        return back()->withErrors(['message' => 'Failed to update task. Please try again.']);
    }
}
