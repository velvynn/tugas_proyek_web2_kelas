<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $data = Matakuliah::all();
        return view('kampus.matakuliah.index', compact('data'));
    }

    public function create()
    {
        return view('kampus.matakuliah.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'kode_matakuliah' => 'required|max:8|unique:mysql_kampus.matakuliah,kode_matakuliah',
                'nama_matakuliah' => 'required|max:100',
                'sks' => 'required|integer|min:1|max:6'
            ]);

            Matakuliah::create([
                'kode_matakuliah' => $request->kode_matakuliah,
                'nama_matakuliah' => $request->nama_matakuliah,
                'sks' => $request->sks
            ]);

            return redirect()->route('kampus.matakuliah.index')->with('success', 'Data matakuliah berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Matakuliah::with(['krs.mahasiswa', 'jadwal.dosen'])->findOrFail($id);
        return view('kampus.matakuliah.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Matakuliah::findOrFail($id);
        return view('kampus.matakuliah.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            $data = Matakuliah::findOrFail($id);
            
            $request->validate([
                'kode_matakuliah' => 'required|max:8|unique:mysql_kampus.matakuliah,kode_matakuliah,' . $id,
                'nama_matakuliah' => 'required|max:100',
                'sks' => 'required|integer|min:1|max:6'
            ]);

            $data->update([
                'kode_matakuliah' => $request->kode_matakuliah,
                'nama_matakuliah' => $request->nama_matakuliah,
                'sks' => $request->sks
            ]);

            return redirect()->route('kampus.matakuliah.index')->with('success', 'Data matakuliah berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $data = Matakuliah::findOrFail($id);
            
            if ($data->krs()->count() > 0) {
                return redirect()->back()->with('error', 'Matakuliah tidak bisa dihapus karena masih ada di KRS mahasiswa!');
            }
            
            if ($data->jadwal()->count() > 0) {
                return redirect()->back()->with('error', 'Matakuliah tidak bisa dihapus karena masih memiliki jadwal!');
            }
            
            $data->delete();
            return redirect()->route('kampus.matakuliah.index')->with('success', 'Data matakuliah berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}