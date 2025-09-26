<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Matakuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Data Matakuliah</h2>
    <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kode MK</label>
            <input type="text" name="kode_mk" value="{{ old('kode_mk', $matakuliah->kode_mk) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama MK</label>
            <input type="text" name="nama_mk" value="{{ old('nama_mk', $matakuliah->nama_mk) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>SKS</label>
            <input type="number" name="sks" value="{{ old('sks', $matakuliah->sks) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Semester</label>
            <input type="number" name="semester" value="{{ old('semester', $matakuliah->semester) }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
