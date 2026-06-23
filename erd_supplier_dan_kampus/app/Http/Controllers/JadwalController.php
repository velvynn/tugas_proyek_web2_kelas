<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $data = Jadwal::with(['matakuliah', 'dosen'])->get();
        return view('kampus.jadwal.index', compact('data'));
    }

    public function create()
    {
        $matakuliahs = Matakuliah::all();
        $dosens = Dosen::all();
        return view('kampus.jadwal.create', compact('matakuliahs', 'dosens'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'kode_matakuliah' => 'required|exists:mysql_kampus.matakuliah,kode_matakuliah',
                'nidn' => 'required|exists:mysql_kampus.dosen,nidn',
                'kelas' => 'required|max:1',
                'hari' => 'required',
                'jam_mulai' => 'required',
                'jam_selesai' => 'required|after:jam_mulai'
            ]);

            Jadwal::create($request->all());

            return redirect()->route('kampus.jadwal.index')->with('success', 'Data jadwal berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Jadwal::with(['matakuliah', 'dosen'])->findOrFail($id);
        return view('kampus.jadwal.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Jadwal::findOrFail($id);
        $matakuliahs = Matakuliah::all();
        $dosens = Dosen::all();
        return view('kampus.jadwal.edit', compact('data', 'matakuliahs', 'dosens'));
    }

    public function update(Request $request, $id)
    {
        try {
            $data = Jadwal::findOrFail($id);
            
            $request->validate([
                'kode_matakuliah' => 'required|exists:mysql_kampus.matakuliah,kode_matakuliah',
                'nidn' => 'required|exists:mysql_kampus.dosen,nidn',
                'kelas' => 'required|max:1',
                'hari' => 'required',
                'jam_mulai' => 'required',
                'jam_selesai' => 'required|after:jam_mulai'
            ]);

            $data->update($request->all());

            return redirect()->route('kampus.jadwal.index')->with('success', 'Data jadwal berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $data = Jadwal::findOrFail($id);
            $data->delete();
            return redirect()->route('kampus.jadwal.index')->with('success', 'Data jadwal berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}