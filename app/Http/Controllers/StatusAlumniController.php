<?php
namespace App\Http\Controllers;

use App\Models\StatusAlumni;
use Illuminate\Http\Request;

class StatusAlumniController extends Controller
{
    public function index()
    {
        $statuses = StatusAlumni::all();
        return view('status.index', compact('statuses'));
    }

    public function create()
    {
        return view('status.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'status' => 'required',
        ]);

        StatusAlumni::create($request->all());

        return redirect()->route('status.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(StatusAlumni $status)
    {
        return view('status.edit', compact('status'));
    }

    public function update(Request $request, StatusAlumni $status)
    {
        $request->validate([
            'nama' => 'required',
            'status' => 'required',
        ]);

        $status->update($request->all());

        return redirect()->route('status.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(StatusAlumni $status)
    {
        $status->delete();
        return redirect()->route('status.index')->with('success', 'Data berhasil dihapus');
    }
}
