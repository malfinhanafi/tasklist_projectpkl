<!DOCTYPE html>
<html>

<head>
    <title>Task List KTM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <style>
        body {
            background: #f8fafc;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: white;
            padding: 20px;
            border-right: 1px solid #e5e7eb;
        }

        .sidebar h4 {
            color: #3b82f6;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #374151;
            margin: 10px 0;
            text-decoration: none;
            padding: 8px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .content {
            margin-left: 250px;
            padding: 25px;
        }

        .card-custom {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .btn-primary {
            background: #3b82f6;
            border: none;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        table {
            background: white;
        }

        th {
            background: #f1f5f9;
        }

        h2 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .card-custom {
            transition: 0.3s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        button,
        .btn {
            transition: 0.2s;
        }

        button:hover {
            transform: scale(1.05);
        }

        table tr:hover {
            background: #f1f5f9;
        }

        .sidebar a.active {
            background: #dbeafe;
            color: #2563eb;
        }

        .table-hover tbody tr:hover {
            background-color: #f5f7ff;
            transition: 0.3s;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card .icon {
            font-size: 40px;
            opacity: 0.7;
        }

        .card {
            border-radius: 15px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .btn {
            border-radius: 8px;
        }

        .badge {
            font-size: 13px;
            padding: 6px 10px;
        }

        .sidebar {
            list-style: none;
            padding: 0;
            margin: 0;
            padding: 20px 15px;
        }


        .sidebar img {
            object-fit: cover;
            border: 3px solid #0d6efd;
        }

        .sidebar h6 {
            font-weight: bold;
        }

        .sidebar small {
            font-size: 12px;
        }

        .sidebar a {
            display: flex;
            padding: 10px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            align-items: center;
            padding: 12px 18px;
        }

        .sidebar a:hover {
            background-color: #f0f4ff;
            color: #4e73df;
            transform: translateX(5px);
        }

        .sidebar .active a {
            background-color: #4e73df;
            color: white;
            font-weight: bold;
        }

        .sidebar li {
            list-style: none;
            margin-bottom: 12px;
        }

        .sidebar .profile {
            margin-bottom: 25px;
        }

        .sidebar h4 {
            margin-top: 20px;
            margin-bottom: 15px;
        }

        .logout-btn {
            margin-top: 25px;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .preview-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #eee;
        }

        .preview-img:hover {
            transform: scale(1.05);
            transition: 0.3s;
        }

        table td{
            vertical-align: middle;
        }
    </style>
</head>

<body>

    @php
        $user = \App\Models\User::find(session('user_id'));
    @endphp

    <div class="sidebar">

        <div class="text-center mb-4">
            <img src="{{ $user && $user->foto ? asset('uploads/' . $user->foto) : asset('images/akaza.jpg') }}"
                class="rounded-circle mb-2" width="70" height="70">

            <h6 class="mb-0">{{ session('nama') }}</h6>
            <small class="text-muted text-capitalize">
                {{ session('role') }}
            </small>
        </div>

        <hr>

        <h4>TaskList</h4>

        <li class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="/dashboard"> <i class="fa-solid fa-gauge"></i> Dashboard</a>
        </li>

        @if(session('role') == 'produksi')
            <li class="{{ request()->is('tasks*') ? 'active' : '' }}">
                <a href="/tasks"><i class="fa-solid fa-list-check"></i> Data Tugas</a>
            </li>
        @endif

        @if(session('role') == 'pimpinan')
            <a href="{{ route('users.index') }}"><i class="fa-solid fa-user-gear"></i> User</a>
            <li class="{{ request()->is('monitoring*') ? 'active' : '' }}">
                <a href="/monitoring"><i class="fa-solid fa-eye"></i> Monitoring</a>
            </li>
            <li class="{{ request()->is('laporan*') ? 'active' : '' }}">
                <a href="/laporan"><i class="fa-solid fa-file-lines"></i> Laporan</a>
            </li>
            <li class="{{ request()->is('tasks*') ? 'active' : '' }}">
                <a href="/tasks"><i class="fa-solid fa-list-check"></i> Data Tugas</a>
            </li>
        @endif

        <form id="logoutForm" action="/logout" method="POST">
            @csrf
            <button type="button" onclick="logoutConfirm()" class="btn btn-danger w-100 mt-3">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: 'BERHASIL!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'Oke',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Login Gagal!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#d33',
            });
        </script>
    @endif

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Anda yakin?',
                text: "Data ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm' + id).submit();
                }
            });
        }
    </script>
    <script>
        function logoutConfirm() {
            Swal.fire({
                title: "Logout?",
                text: "Anda yakin ingin keluar dari sistem?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Logout",
                cancelButtonText: "Batal",
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("logoutForm").submit();
                }
            });
        }
    </script>

</body>

</html>