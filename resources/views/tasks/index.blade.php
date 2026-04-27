@extends('layouts.app')

@section('content')

    <h4 class="mb-3">Manajemen Tugas</h4>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah"> Tambah Tugas
        <i class="fas fa-plus"></i> 
    </button>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="text-start" style="max-width: 250px;">
                                <strong>{{ $task->judul_tugas }}</strong><br>
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($task->deskripsi, 40) }}
                                </small>
                            </td>

                            <td>
                                @if($task->deadline)
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @php
                                    $isLate = $task->deadline && \Carbon\Carbon::parse($task->deadline)->isPast() && $task->status != 'Selesai';
                                @endphp

                                @if($task->status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($isLate)
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    <span class="badge bg-warning text-dark">Proses</span>
                                @endif
                            </td>

                            <td>
                                @if($task->file)
                                    <a href="{{ asset('uploads/' . $task->file) }}" target="_blank" class="btn btn-sm btn-info">
                                        Lihat <i class="fas fa-eye"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <button class="btn btn-sm btn-warning text-light" data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $task->id }}"> Edit
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="confirmDelete({{ $task->id }})" class="btn btn-sm btn-danger"> Hapus
                                        <i class="fas fa-trash"> </i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $task->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <form action="{{ route('tasks.update', $task->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5>Edit Task</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <input type="text" name="judul_tugas" value="{{ $task->judul_tugas }}"
                                                class="form-control mb-2" required>

                                            <textarea name="deskripsi"
                                                class="form-control mb-2">{{ $task->deskripsi }}</textarea>

                                            <input type="date" name="deadline" value="{{ $task->deadline }}"
                                                class="form-control mb-2" required>

                                            @if(session('role') == 'pimpinan')
                                                <select name="user_id" class="form-control mb-2" required>
                                                    <option value="">-- Pilih User --</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            @endif

                                            <select name="status" class="form-control mb-2">
                                                <option value="Proses" {{ $task->status == 'Proses' ? 'selected' : '' }}>Proses
                                                </option>
                                                <option value="Selesai" {{ $task->status == 'Selesai' ? 'selected' : '' }}>Selesai
                                                </option>
                                            </select>

                                            <input type="date" name="tanggal" value="{{ $task->tanggal }}"
                                                class="form-control mb-2">
                                            <input type="file" name="file" class="form-control">

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Update</button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5>Tambah Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        @if(session('role') == 'pimpinan')
                            <select name="user_id" class="form-control mb-2" required>
                                <option value="">-- Pilih User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        @endif

                        <input type="text" name="judul_tugas" class="form-control mb-2" placeholder="Judul" required>

                        <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>

                        <input type="date" name="tanggal" class="form-control mb-2" required>

                        <input type="date" name="deadline" class="form-control mb-2" required>

                        <input type="file" name="file" class="form-control">

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection