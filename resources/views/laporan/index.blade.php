@extends('layouts.app')

@section('content')

    <h4 class="mb-3">Laporan Tugas</h4>

    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Terlambat">Terlambat</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary">Filter</button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary ms-2">Reset</a>
                </div>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <a href="{{ route('laporan.export') }}" class="btn btn-danger mb-3">
                        Export PDF
                    </a>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $task->user->name ?? '-' }}</td>

                            <td class="text-start">{{ $task->judul_tugas }}</td>

                            <td>
                                @if($task->status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($task->status == 'Proses')
                                    <span class="badge bg-warning text-dark">Proses</span>
                                @else
                                    <span class="badge bg-danger">Terlambat</span>
                                @endif
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($task->tanggal)->format('d M Y') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

@endsection