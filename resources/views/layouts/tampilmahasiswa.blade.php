<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #fff;
            color: #2c3e50;
        }

        .form-card {
            width: min(390px, calc(100% - 32px));
            margin: 70px auto 40px;
        }

        .form-card h1 {
            margin-bottom: 18px;
            color: #26708a;
            font-size: 28px;
            font-weight: 600;
            text-align: center;
        }

        .student-form {
            padding: 12px 16px 16px;
            border: 1px solid #dbe1e6;
            border-radius: 7px;
        }

        .student-form .mb-3 {
            margin-bottom: 12px !important;
        }

        .student-form .form-label {
            margin-bottom: 5px;
            color: #7a8792;
            font-size: 13px;
            font-weight: 600;
        }

        .student-form .form-control {
            min-height: 42px;
            border: 1px solid #cfd6dc;
            border-radius: 6px;
            box-shadow: none;
        }

        .student-form .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.12);
        }

        .student-form .btn-primary {
            border: 0;
            background: #80a8cf;
        }
    </style>
</head>
<body>
    <main class="form-card">
        <h1>Tambah Data Mahasiswa</h1>

        <form class="student-form" action="{{ route('datamhs.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input id="nim" name="nim" type="number" min="1" step="1" value="{{ old('nim') }}" class="form-control @error('nim') is-invalid @enderror" required>
                @error('nim')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="prodi" class="form-label">Prodi</label>
                <input id="prodi" name="prodi" type="text" value="{{ old('prodi') }}" class="form-control @error('prodi') is-invalid @enderror" required>
                @error('prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nohp" class="form-label">No. HP</label>
                <input id="nohp" name="nohp" type="number" min="1" step="1" value="{{ old('nohp') }}" class="form-control @error('nohp') is-invalid @enderror" required>
                @error('nohp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input id="foto" name="foto" type="text" value="{{ old('foto') }}" class="form-control @error('foto') is-invalid @enderror" required>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary px-3 py-2">Submit</button>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
