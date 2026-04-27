<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tugas</title>
    <style>
        body {
            font-family: sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .tanggal {
            text-align: right;
            margin-bottom: 20px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th {
            background-color: #f2f2f2;
        }

        th, td {
            padding: 8px;
            font-size: 12px;
            text-align: center;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>

<h2>LAPORAN DATA TUGAS</h2>

<div class="tanggal">
    Tanggal Cetak: {{ date('d M Y') }}
</div>

<table>
    <thead>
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
            <td class="text-left">{{ $task->judul_tugas }}</td>
            <td>{{ $task->status }}</td>
            <td>{{ \Carbon\Carbon::parse($task->tanggal)->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>