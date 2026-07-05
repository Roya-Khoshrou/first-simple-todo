<?php

namespace First\SimpleTodo\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use First\SimpleTodo\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::latest()->paginate(10);
        return view('simple-todo::index', compact('todos'));
    }

    public function create()
    {
        $statuses = Todo::getStatuses();
        return view('simple-todo::create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        Todo::create($validated);

        return redirect()->route('todo.index')
            ->with('success', 'Todo با موفقیت ایجاد شد!');
    }

    public function show($id)
    {
        $todo = Todo::findOrFail($id);
        return view('simple-todo::show', compact('todo'));
    }

    public function edit($id)
    {
        $todo = Todo::findOrFail($id);
        $statuses = Todo::getStatuses();
        return view('simple-todo::edit', compact('todo', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $todo = Todo::findOrFail($id);
        $todo->title = $validated['title'];
        $todo->description = $validated['description'];
        $todo->status = $validated['status'];
        $todo->save();

        return redirect()->route('todo.index')
            ->with('success', 'Todo با موفقیت بروزرسانی شد!');
    }

    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todo.index')
            ->with('success', 'Todo با موفقیت حذف شد!');
    }
}