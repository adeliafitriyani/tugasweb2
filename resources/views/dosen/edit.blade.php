<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen</title>
    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <h3>Edit Dosen</h3>

<form action="{{ route('dosen.update', $dosen) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama:</label>
    <input type="text" name="nama" value="{{ old('nama', $dosen->nama) }}"><br>

    <label>NIDN:</label>
    <input type="text" name="nidn" value="{{ old('nidn', $dosen->nidn) }}"><br>

    <label>Jabatan:</label>
    <input type="text" name="jabatan" value="{{ old('jabatan', $dosen->jabatan) }}"><br>

    <label>E-Mail:</label>
    <input type="text" name="email" value="{{ old('email', $dosen->email) }}"><br>

    <label>Telepon:</label>
    <input type="text" name="telepon" value="{{ old('telepon', $dosen->telepon) }}"><br>

    <button type="submit">Update</button>
</form>
    </div>
</body>
</html>

