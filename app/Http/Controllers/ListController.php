<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ToDoList;
use App\Models\Task;

class ListController extends Controller
{
    public function index()
    {
        $lists = ToDoList::with('tasks')->get();

        $completedTasks = Task::where('is_done', true)->count();
        $pendingTasks   = Task::where('is_done', false)->count();

        return view('lists.index', compact('lists', 'completedTasks', 'pendingTasks'));
    }

    public function create()
    {
        return view('lists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $list = ToDoList::create([
            'name' => $request->name
        ]);

        return redirect()->route('tasks.create', [
            'list_id' => $list->id
        ]);
    }

    // ================================
    // HAPUS SATU LIST + semua TASK
    // ================================
    public function destroy($id)
{
    $list = ToDoList::findOrFail($id);

    // Hapus semua task milik list ini
    Task::where('list_id', $list->id)->delete();

    // Hapus list utama
    $list->delete();

    return redirect()->route('home');
}


    // =====================================
    // FITUR BARU: HAPUS SEMUA LIST + TASK
    // =====================================
    public function destroyAll()
    {
        // hapus seluruh tasks
        Task::truncate();

        // hapus seluruh lists
        ToDoList::truncate();

        return redirect()->route('home')
                         ->with('success', 'Semua list dan task berhasil dihapus!');
    }
}
