<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa | PBW TIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('navbackend')

    <main class="container mt-5 pt-4">
        <h1>Edit Data Mahasiswa</h1>

        <form action="{{ route('datamhs.update', $mahasiswa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name', $mahasiswa->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input id="nim" name="nim" type="number" min="1" step="1" value="{{ old('nim', $mahasiswa->nim) }}" class="form-control @error('nim') is-invalid @enderror" required>
                @error('nim')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="prodi" class="form-label">Program Studi</label>
                <input id="prodi" name="prodi" type="text" value="{{ old('prodi', $mahasiswa->prodi) }}" class="form-control @error('prodi') is-invalid @enderror" required>
                @error('prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $mahasiswa->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nohp" class="form-label">No. HP</label>
                <input id="nohp" name="nohp" type="number" min="1" step="1" value="{{ old('nohp', $mahasiswa->nohp) }}" class="form-control @error('nohp') is-invalid @enderror" required>
                @error('nohp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto (nama/path file)</label>
                <input id="foto" name="foto" type="text" value="{{ old('foto', $mahasiswa->foto) }}" class="form-control @error('foto') is-invalid @enderror" required>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('datamhs') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
