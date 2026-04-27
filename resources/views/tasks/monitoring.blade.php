@extends('layouts.app')

@section('content')

<h4 class="mb-3">Monitoring Pekerjaan</h4>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Judul Tugas</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $task->user->name ?? '-' }}
                        </span>
                    </td>

                    <td class="text-start">
                        <strong>{{ $task->judul_tugas }}</strong><br>
                        <small class="text-muted">{{ $task->deskripsi }}</small>
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                    </td>

                    <td>
                        @if($task->status == 'Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($task->status == 'Proses')
                            <span class="badge bg-warning text-dark">Proses</span>
                        @else
                            <span class="badge bg-danger">Terlambat</span>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection