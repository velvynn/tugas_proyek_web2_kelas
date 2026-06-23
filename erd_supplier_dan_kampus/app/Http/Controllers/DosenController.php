<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $data = Dosen::all();
        return view('kampus.dosen.index', compact('data'));
    }

    public function create()
    {
        return view('kampus.dosen.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nidn' => 'required|max:10|unique:mysql_kampus.dosen,nidn',
                'nama_dosen' => 'required|max:100',
                'email' => 'required|email|max:100'
            ]);

            Dosen::create([
                'nidn' => $request->nidn,
                'nama_dosen' => $request->nama_dosen,
                'email' => $request->email
            ]);

            return redirect()->route('kampus.dosen.index')->with('success', 'Data dosen berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Dosen::with('jadwal.matakuliah')->findOrFail($id);
        return view('kampus.dosen.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Dosen::findOrFail($id);
        return view('kampus.dosen.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            $data = Dosen::findOrFail($id);
            
            $request->validate([
                'nidn' => 'required|max:10|unique:mysql_kampus.dosen,nidn,' . $id,
                'nama_dosen' => 'required|max:100',
                'email' => 'required|email|max:100'
            ]);

            $data->update([
                'nidn' => $request->nidn,
                'nama_dosen' => $request->nama_dosen,
                'email' => $request->email
            ]);

            return redirect()->route('kampus.dosen.index')->with('success', 'Data dosen berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $data = Dosen::findOrFail($id);
            
            if ($data->jadwal()->count() > 0) {
                return redirect()->back()->with('error', 'Dosen tidak bisa dihapus karena masih memiliki data jadwal!');
            }
            
            $data->delete();
            return redirect()->route('kampus.dosen.index')->with('success', 'Data dosen berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}