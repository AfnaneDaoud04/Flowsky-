<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyTasksController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Auth::user()->assignedTasks()
            ->with(['project', 'assignees'])
            ->when($request->filled('priority'), fn ($query) =>
                $query->where('priority', $request->priority)
            )
            ->when($request->filled('status'), fn ($query) =>
                $query->where('status', $request->status)
            )
            ->latest()
            ->get();

        return view('tasks.my-tasks', compact('tasks'));
    }

    public function kanban()
    {
        $tasks = Auth::user()->assignedTasks()
            ->with(['project', 'assignees'])
            ->get()
            ->groupBy('status');

        $columns = [
            'todo' => $tasks->get('todo', collect()),
            'in_progress' => $tasks->get('in_progress', collect()),
            'done' => $tasks->get('done', collect()),
        ];

        return view('tasks.my-tasks-kanban', compact('columns'));
    }
}