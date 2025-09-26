<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = dosen::all();
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nidn' => 'required|unique:dosens',
            'jabatan' => 'required',
            'email' => 'required|unique:dosens',
            'telepon' => 'required',
        ]);

        dosen::create($request->all());
        return redirect()->route('dosen.index');
    }

    public function edit(dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, dosen $dosen)
    {
        $request->validate([
            'nama' => 'required',
            'nidn' => 'required|unique:dosens,nidn,' . $dosen->id,
            'jabatan' => 'required',
            'email' => 'required|unique:dosens,email,' . $dosen->id,
            'telepon' => 'required',
        ]);

        $dosen->update($request->all());
        return redirect()->route('dosen.index');
    }

    public function destroy(dosen $dosen)
    {
        $dosen->delete();
        return redirect()->route('dosen.index');
    }
}
