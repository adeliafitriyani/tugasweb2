<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}"></a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="{{ route('mahasiswa.index') }}" class="nav-link">Mahasiswa</a></li>
        <li class="nav-item"><a href="{{ route('dosen.index') }}" class="nav-link">Dosen</a></li>
        <li class="nav-item"><a href="{{ route('matakuliah.index') }}" class="nav-link">Matakuliah</a></li>
      </ul>
    </div>
  </div>
</nav>
