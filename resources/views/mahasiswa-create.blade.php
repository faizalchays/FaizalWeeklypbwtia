<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa | PBW TIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('navbackend')

    <main class="container mt-5 pt-4">
        <div class="mx-auto" style="max-width: 390px;">
            <h1 class="text-center mb-3" style="color:#26708a;font-size:28px;">Tambah Data Mahasiswa</h1>

            <form action="{{ route('datamhs.store') }}" method="POST" class="border rounded p-3">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label text-secondary small">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nim" class="form-label text-secondary small">NIM</label>
                    <input id="nim" name="nim" type="number" min="1" step="1" value="{{ old('nim') }}" class="form-control @error('nim') is-invalid @enderror" required>
                    @error('nim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="prodi" class="form-label text-secondary small">Prodi</label>
                    <input id="prodi" name="prodi" type="text" value="{{ old('prodi') }}" class="form-control @error('prodi') is-invalid @enderror" required>
                    @error('prodi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nohp" class="form-label text-secondary small">No. HP</label>
                    <input id="nohp" name="nohp" type="tel" inputmode="numeric" value="{{ old('nohp') }}" class="form-control @error('nohp') is-invalid @enderror" required>
                    @error('nohp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label text-secondary small">Foto</label>
                    <input id="foto" name="foto" type="text" value="{{ old('foto') }}" class="form-control @error('foto') is-invalid @enderror" required>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
