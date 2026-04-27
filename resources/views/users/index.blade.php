@extends('layouts.app')

@section('content')

    <h4 class="mb-3">Manajemen User</h4>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
       Tambah User <i class="fas fa-plus"></i> 
    </button>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($user->foto)
                                    <img src="{{ asset('uploads/' . $user->foto) }}" width="70" height="70"
                                        class="preview-img" style="object-fit: cover;">
                                @else
                                    <img src="{{ asset('images/akaza.jpg') }}" width="70" height="70"
                                        class="preview-img" style="object-fit: cover;">
                                @endif
                            </td>

                            <td class="text-start">
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @if($user->role == 'pimpinan')
                                    <span class="badge bg-primary">Pimpinan</span>
                                @else
                                    <span class="badge bg-secondary">Produksi</span>
                                @endif
                            </td>

                            <td>
                                <button class="btn btn-sm btn-warning text-light" data-bs-toggle="modal"
                                    data-bs-target="#editUser{{ $user->id }}"> Edit
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="confirmDelete({{ $user->id }})" class="btn btn-sm btn-danger"> Hapus
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editUser{{ $user->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <form action="{{ route('users.update', $user->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5>Edit User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <input type="text" name="name" value="{{ $user->name }}" class="form-control mb-2"
                                                required>

                                            <input type="email" name="email" value="{{ $user->email }}"
                                                class="form-control mb-2" required>

                                            <select name="role" class="form-control mb-2">
                                                <option value="produksi" {{ $user->role == 'produksi' ? 'selected' : '' }}>
                                                    Produksi</option>
                                                <option value="pimpinan" {{ $user->role == 'pimpinan' ? 'selected' : '' }}>
                                                    Pimpinan</option>
                                            </select>

                                            <img id="previewTambah" src="{{ asset('images/avatar.png') }}"
                                                class="preview-img" width="100">

                                            <input type="file" name="foto" class="form-control"
                                                onchange="previewFotoTambah(event)">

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

    <div class="modal fade" id="modalTambahUser">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5>Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="text" name="name" class="form-control mb-2" placeholder="Nama" required>

                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                        <select name="role" class="form-control mb-2">
                            <option value="produksi">Produksi</option>
                            <option value="pimpinan">Pimpinan</option>
                        </select>

                        <img id="previewEdit{{ $user->id }}"
                            src="{{ $user->foto ? asset('uploads/' . $user->foto) : asset('images/avatar.png') }}"
                            class="preview-img" width="100">
                        <input type="file" name="foto" class="form-control" onchange="previewFotoTambah(event)">

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        function previewFotoTambah(event) {
            const input = event.target;
            const preview = document.getElementById('previewTambah');

            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
            }
        }

        function previewFotoEdit(event, id) {
            const input = event.target;
            const preview = document.getElementById('previewEdit' + id);

            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
            }
        }
    </script>

@endsection