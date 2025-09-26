<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //Menampilkan daftar mahasiswa
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('created_at','DESC')->get();
        return view('mahasiswa.index',compact('mahasiswas'));
    }
    //Menampilkan form untuk membuat mahasiswa baru
    public function create()
    {
        return view('mahasiswa.create');
    }
    //Menyimpan data
    public function store(Request $request)
    {
        //Validasi Input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:mahasiswas,nim|max:10',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'prodi' => 'required|string|max:255',
            'tahun_angkatan' => 'required|digits:4',
            'tanggal_lahir' => 'required|date',
        ]);

        //Simpan data
        Mahasiswa::create($request->all());

        //Redirect ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data Mahasiswa berhasil ditambahkan...!');
    }
    // Menampilkan form edit mahasiswa
public function edit(Mahasiswa $mahasiswa)
{
    return view('mahasiswa.edit', compact('mahasiswa'));
}

// Update data mahasiswa
public function update(Request $request, Mahasiswa $mahasiswa)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'nim' => 'required|string|max:10|unique:mahasiswas,nim,' . $mahasiswa->id,
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'prodi' => 'required|string|max:255',
        'tahun_angkatan' => 'required|digits:4',
        'tanggal_lahir' => 'required|date',
    ]);

    // Hanya update field yg diperlukan
    $mahasiswa->update($request->only([
        'nama','nim','jenis_kelamin','prodi','tahun_angkatan','tanggal_lahir'
    ]));

    return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil diperbarui.');
}

// Hapus data mahasiswa
public function destroy(Mahasiswa $mahasiswa)
{
    $mahasiswa->delete();

    return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil dihapus.');
}
}
