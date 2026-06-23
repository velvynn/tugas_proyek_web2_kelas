<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index()
    {
        $data = Krs::with(['mahasiswa', 'matakuliah'])->get();
        return view('kampus.krs.index', compact('data'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::all();
        $matakuliahs = Matakuliah::all();
        return view('kampus.krs.create', compact('mahasiswas', 'matakuliahs'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'npm' => 'required|exists:mysql_kampus.mahasiswa,npm',
                'kode_matakuliah' => 'required|exists:mysql_kampus.matakuliah,kode_matakuliah',
                'semester' => 'required|integer|min:1|max:8',
                'tahun_akademik' => 'required|digits:4'
            ]);

            // Cek duplikasi
            $exists = Krs::where('npm', $request->npm)
                ->where('kode_matakuliah', $request->kode_matakuliah)
                ->where('semester', $request->semester)
                ->where('tahun_akademik', $request->tahun_akademik)
                ->exists();

            if ($exists) {
                return redirect()->back()->with('error', 'Data KRS sudah ada!')->withInput();
            }

            Krs::create($request->all());

            return redirect()->route('kampus.krs.index')->with('success', 'Data KRS berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Krs::with(['mahasiswa', 'matakuliah'])->findOrFail($id);
        return view('kampus.krs.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Krs::findOrFail($id);
        $mahasiswas = Mahasiswa::all();
        $matakuliahs = Matakuliah::all();
        return view('kampus.krs.edit', compact('data', 'mahasiswas', 'matakuliahs'));
    }

    public function update(Request $request, $id)
    {
        try {
            $data = Krs::findOrFail($id);
            
            $request->validate([
                'npm' => 'required|exists:mysql_kampus.mahasiswa,npm',
                'kode_matakuliah' => 'required|exists:mysql_kampus.matakuliah,kode_matakuliah',
                'semester' => 'required|integer|min:1|max:8',
                'tahun_akademik' => 'required|digits:4'
            ]);

            $data->update($request->all());

            return redirect()->route('kampus.krs.index')->with('success', 'Data KRS berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $data = Krs::findOrFail($id);
            $data->delete();
            return redirect()->route('kampus.krs.index')->with('success', 'Data KRS berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}