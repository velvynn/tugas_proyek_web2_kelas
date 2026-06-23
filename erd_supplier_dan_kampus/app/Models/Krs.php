<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $connection = 'mysql_kampus';
    protected $table = 'krs';
    protected $fillable = ['npm', 'kode_matakuliah', 'semester', 'tahun_akademik'];
    
    // Relasi ke Mahasiswa (many to one)
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'npm', 'npm');
    }
    
    // Relasi ke Matakuliah (many to one)
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_matakuliah', 'kode_matakuliah');
    }
}