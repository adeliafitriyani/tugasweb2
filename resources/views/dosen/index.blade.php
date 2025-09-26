<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>
<body>
    @include('layouts.navbar')
    <div class="container mt-5">
    <h2>Data Dosen</h2>
<a href="{{ route('dosen.create') }}" class="btn btn-primary mb-2">Tambah Dosen</a>
<table class="table table-bordered">
    <thead class="table-dark">
    <tr>
        <th>ID</th><th>Nama</th><th>NIDN</th><th>Jabatan</th><th>Email</th><th>Telepon</th><th>Aksi</th>
    </tr>
    </thead>
    @foreach ($dosens as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->nidn }}</td>
        <td>{{ $d->jabatan }}</td>
        <td>{{ $d->email }}</td>
        <td>{{ $d->telepon }}</td>
        <td>
            <a href="{{ route('dosen.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('dosen.destroy', $d->id) }}" method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
    </div>
</body>
</html>