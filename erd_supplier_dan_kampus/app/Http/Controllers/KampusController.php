<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\Jadwal;
use App\Models\Krs;

class KampusController extends Controller
{
    // Get all Mahasiswa with their KRS and Matakuliah
    public function mahasiswa()
    {
        $data = Mahasiswa::with('krs.matakuliah')->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    // Get all Dosen with their Jadwal and Matakuliah
    public function dosen()
    {
        $data = Dosen::with('jadwal.matakuliah')->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    // Get all Matakuliah with their KRS and Jadwal
    public function matakuliah()
    {
        $data = Matakuliah::with(['krs', 'jadwal'])->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    // Get all Jadwal with Matakuliah and Dosen
    public function jadwal()
    {
        $data = Jadwal::with(['matakuliah', 'dosen'])->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    
    // Get all KRS with Mahasiswa and Matakuliah
    public function krs()
    {
        $data = Krs::with(['mahasiswa', 'matakuliah'])->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}