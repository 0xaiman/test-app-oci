<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
   // List all todos
    public function index()
    {
        return response()->json(Todo::all());
    }

    // Create a new todo
    public function store(Request $request)
    {
        $todo = Todo::create($request->validate([
            'title' => 'required|string|max:255',
        ]));

        return response()->json($todo, 201);
    }

    // Show single todo
    public function show(Todo $todo)
    {
        return response()->json($todo);
    }

    // Update a todo
    public function update(Request $request, Todo $todo)
    {
        $todo->update($request->validate([
            'title' => 'sometimes|string|max:255',
            'completed' => 'sometimes|boolean',
        ]));

        return response()->json($todo);
    }

    // Delete a todo
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return response()->json(null, 204);
    }
}
