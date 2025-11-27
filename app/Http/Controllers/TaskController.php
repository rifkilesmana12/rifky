<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // ❌ Tidak dipakai, tapi tetap harus ada kalau pakai resource route
    public function index()
    {
        // Bisa diarahkan kembali ke home biar tidak error
        return redirect()->route('home');
    }

    // ➕ Create Task
    public function create(Request $request)
    {
        $list_id = $request->list_id;
        return view('tasks.create', compact('list_id'));
    }

    // ➕ Store Task
    public function store(Request $request)
    {
        $request->validate([
            'list_id' => 'required|exists:lists,id',
            'title' => 'required',
            'description' => 'nullable'
        ]);

        Task::create([
            'list_id' => $request->list_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('home');
    }

    // ✏️ Edit Task
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    // 🔄 Update Task
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable'
        ]);

        $task = Task::findOrFail($id);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('home');
    }

    // ✔ Selesai (hapus task)
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('home');
    }
}
