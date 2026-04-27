<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class DashboardController extends Controller
{
   public function index()
{
    $tasks = \App\Models\Task::all();

    $total = $tasks->count();
    $selesai = $tasks->where('status','Selesai')->count();
    $proses = $tasks->where('status','Proses')->count();

    $terlambat = $tasks->filter(function ($task) {
    return $task->deadline &&
           $task->status != 'Selesai' &&
           now()->gt($task->deadline);
})->count();

    return view('dashboard', compact(
        'total','selesai','proses','terlambat'
    ));
}
}