<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $connection = 'mysql_kampus';
    protected $table = 'jadwal';
    protected $fillable = ['kode_matakuliah', 'nidn', 'kelas', 'hari', 'jam_mulai', 'jam_selesai'];
    
    // Relasi ke Matakuliah (many to one)
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_matakuliah', 'kode_matakuliah');
    }
    
    // Relasi ke Dosen (many to one)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }
}