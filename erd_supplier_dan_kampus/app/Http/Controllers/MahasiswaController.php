<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();
        return view('kampus.mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('kampus.mahasiswa.create');
    }

    public function store(Request $request)
    {
        try {
            // Validasi dengan koneksi database yang benar
            $request->validate([
                'npm' => 'required|max:10|unique:mysql_kampus.mahasiswa,npm',
                'nama_mahasiswa' => 'required|max:100',
                'jurusan' => 'required|max:50'
            ]);

            Mahasiswa::create([
                'npm' => $request->npm,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'jurusan' => $request->jurusan
            ]);

            return redirect()->route('kampus.mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Mahasiswa::with('krs.matakuliah')->findOrFail($id);
        return view('kampus.mahasiswa.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('kampus.mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            $data = Mahasiswa::findOrFail($id);
            
            $request->validate([
                'npm' => 'required|max:10|unique:mysql_kampus.mahasiswa,npm,' . $id,
                'nama_mahasiswa' => 'required|max:100',
                'jurusan' => 'required|max:50'
            ]);

            $data->update([
                'npm' => $request->npm,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'jurusan' => $request->jurusan
            ]);

            return redirect()->route('kampus.mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $data = Mahasiswa::findOrFail($id);
            
            if ($data->krs()->count() > 0) {
                return redirect()->back()->with('error', 'Mahasiswa tidak bisa dihapus karena masih memiliki data KRS!');
            }
            
            $data->delete();
            return redirect()->route('kampus.mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}