<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua tugas
    public function index()
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    // Form tambah tugas
    public function create()
    {
        return view('tasks.create');
    }

    // Menyimpan tugas baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'due_date' => 'required|date'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'is_completed' => false
        ]);

        return redirect()->route('tasks.index');
    }

    // Form edit tugas
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // Update tugas
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required',
            'due_date' => 'required|date'
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date
        ]);

        return redirect()->route('tasks.index');
    }

    // Hapus tugas
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }

    // Tandai tugas selesai
    public function markCompleted(Task $task)
    {
        $task->update([
            'is_completed' => true,
            'completed_at' => now()
        ]);

        return redirect()->route('tasks.index');
    }

    // Halaman tugas selesai
    public function completed()
    {
        $tasks = Task::where('is_completed', true)->get();

        return view('tasks.completed', compact('tasks'));
    }

    // Halaman laporan
    public function report()
    {
        $totalTasks = Task::count();

        $completedTasks = Task::where('is_completed', true)->count();

        $pendingTasks = Task::where('is_completed', false)->count();

        $reports = Task::selectRaw('due_date, COUNT(*) as total')
                        ->groupBy('due_date')
                        ->orderBy('due_date')
                        ->get();

        return view('tasks.report', compact(
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'reports'
        ));
    }
}