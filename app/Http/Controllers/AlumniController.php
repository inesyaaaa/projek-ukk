<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function index()
    {
        $alumnis = Alumni::all();
        return view('alumni.index', compact('alumnis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pekerjaan' => 'nullable|string',
            'pendidikan_lanjut' => 'nullable|string',
            'prestasi' => 'nullable|string',
        ]);

        Alumni::create($request->all());
        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }


public function edit($id)
{
    $alumni = Alumni::findOrFail($id);
    return view('edit', compact('alumni'));
}



    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'pekerjaan' => 'nullable|string|max:255',
            'pendidikan_lanjut' => 'nullable|string|max:255',
            'prestasi' => 'nullable|string|max:255',
        ]);

        $alumni = Alumni::findOrFail($id);
        $alumni->update($request->all());

        return redirect()->route('alumni')->with('success', 'Data alumni berhasil diperbarui!');
    }

public function destroy($id)
{
    Alumni::findOrFail($id)->delete();
    return redirect()->route('alumni')->with('success', 'Data berhasil dihapus!');
}
public function dataAlumni()
{
    $alumnis = Alumni::all();
    return view('data_alumni', compact('alumnis'));
}

}
