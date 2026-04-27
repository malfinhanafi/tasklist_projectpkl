<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        if (session('role') == 'pimpinan') {
            $tasks = Task::all();
            $users = User::where('role', 'produksi')->get();
        } else {
            $tasks = Task::where('user_id', session('user_id'))->get();
            $users = [];
        }

        return view('tasks.index', compact('tasks', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_tugas' => 'required|max:255',
            'deskripsi' => 'required',
            'tanggal' => 'required|date',
            'deadline' => 'required|date|after_or_equal:tanggal',
            'file' => 'nullable|mimes:pdf|max:2048'
        ]);

        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fileName);
        }

        Task::create([
            'user_id' => session('role') == 'pimpinan'
                ? $request->user_id
                : session('user_id'),

            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'deadline' => $request->deadline,
            'status' => 'Proses',
            'file' => $fileName
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'judul_tugas' => 'required|max:255',
            'deskripsi' => 'required',
            'tanggal' => 'required|date',
            'deadline' => 'required|date|after_or_equal:tanggal',
            'file' => 'nullable|mimes:pdf|max:2048'
        ]);

        $fileName = $task->file;

        if ($request->hasFile('file')) {
            if ($task->file && file_exists(public_path('uploads/' . $task->file))) {
                unlink(public_path('uploads/' . $task->file));
            }

            $fileName = time() . '.' . $request->file('file')->extension();
            $request->file('file')->move(public_path('uploads'), $fileName);
        }

        $task->update([
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'file' => $fileName
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diedit');
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus');
    }

    public function monitoring()
    {
        $tasks = Task::all();
        return view('tasks.monitoring', compact('tasks'));
    }
}