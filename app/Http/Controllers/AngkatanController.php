<?php

namespace App\Http\Controllers;

use App\Models\Angkatan;
use Illuminate\Http\Request;

class AngkatanController extends Controller
{
    public function index()
    {
        $angkatans = Angkatan::all();
        return view('angkatan.index', compact('angkatans'));
    }

    public function create()
    {
        return view('angkatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|unique:angkatans,nisn',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        Angkatan::create([
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin
        ]);

        return redirect()->route('angkatan')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $angkatan = Angkatan::where('id', $id)->firstOrFail();
        return view('angkatan.edit', compact('angkatan'));
    }

   public function update(Request $request, $id)
{
    $angkatan = Angkatan::where('id', $id)->firstOrFail();

    $angkatan->update([ 'nama' => $request->nama, 'nisn' => $request->nisn, 'jenis_kelamin' => $request->jenis_kelamin ]);

    // Redirect dengan pesan sukses
    return redirect()
        ->route('angkatan') // pastikan nama rute benar (biasanya 'angkatan.index', bukan 'angkatan')
        ->with('success', 'Data angkatan berhasil diperbarui.');
}

   

        public function destroy($id)
{
    angkatan::findOrFail($id)->delete();
    return redirect()->route('angkatan')->with('success', 'Data berhasil dihapus!');


        return redirect()->route('angkatan')->with('success', 'Data berhasil dihapus');
    }
}
