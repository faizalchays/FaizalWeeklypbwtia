<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PBW TIA | Backend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
        }

        main {
            max-width: 1180px;
        }

        .student-table {
            min-width: 850px;
        }

        .student-table thead th {
            background: #f7f7f7;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .student-table tbody td,
        .student-table tbody th {
            font-size: 13px;
            vertical-align: middle;
        }

        .action-column {
            min-width: 145px;
            text-align: center;
            white-space: nowrap;
        }

        .action-column .btn {
            padding: 5px 9px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    @include('navbackend')

    <main class="container mt-5 pt-4">
        @if (session('status'))
            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <h1 class="h3 mb-4">DATA MAHASISWA</h1>
        <a href="{{ route('datamhs.create') }}" class="btn btn-success mb-3">Tambah Data</a>

        <div class="table-responsive">
            <table class="table table-bordered align-middle student-table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">NIM</th>
                        <th scope="col">Prodi</th>
                        <th scope="col">Email</th>
                        <th scope="col">No. HP</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $mahasiswa)
                        <tr>
                            <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                            <td>{{ $mahasiswa->name }}</td>
                            <td>{{ $mahasiswa->nim }}</td>
                            <td>{{ $mahasiswa->prodi }}</td>
                            <td>{{ $mahasiswa->email }}</td>
                            <td>{{ $mahasiswa->nohp }}</td>
                            <td>{{ $mahasiswa->foto }}</td>
                            <td class="action-column">
                                <a href="{{ route('datamhs.edit', $mahasiswa) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('datamhs.destroy', $mahasiswa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda sudah yakin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
