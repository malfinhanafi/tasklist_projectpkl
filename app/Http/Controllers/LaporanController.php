<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
{
    $query = Task::with('user');

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $tasks = $query->get();

    return view('laporan.index', compact('tasks'));
}
public function exportPdf(Request $request)
{
    $query = \App\Models\Task::with('user');

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $tasks = $query->get();

    $pdf = Pdf::loadView('laporan.pdf', compact('tasks'));

    return $pdf->download('laporan_tugas.pdf');
}
}
