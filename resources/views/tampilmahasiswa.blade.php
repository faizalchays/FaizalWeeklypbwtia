<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa | PBW TIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('navbackend')

    <main class="container mt-5 pt-4">
        <h1 class="h3 mb-4">Detail Data Mahasiswa</h1>

        <dl class="row">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $data->name }}</dd>

            <dt class="col-sm-3">NIM</dt>
            <dd class="col-sm-9">{{ $data->nim }}</dd>

            <dt class="col-sm-3">Program Studi</dt>
            <dd class="col-sm-9">{{ $data->prodi }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $data->email }}</dd>

            <dt class="col-sm-3">No. HP</dt>
            <dd class="col-sm-9">{{ $data->nohp }}</dd>

            <dt class="col-sm-3">Foto</dt>
            <dd class="col-sm-9">{{ $data->foto }}</dd>
        </dl>

        <a href="{{ route('datamhs') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('datamhs.edit', $data) }}" class="btn btn-primary">Edit</a>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
