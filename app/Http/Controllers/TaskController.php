<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $tasks = Task::filterStatus($status)->latest()->get();

        return view('tasks.index', compact('tasks', 'status'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'subject' => 'required', 'deadline' => 'required']);
        Task::create($request->all());
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambah!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate(['title' => 'required', 'subject' => 'required', 'deadline' => 'required']);
        $task->update($request->all());
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas dihapus!');
    }
}
