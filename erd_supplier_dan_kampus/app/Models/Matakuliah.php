<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $connection = 'mysql_kampus';
    protected $table = 'matakuliah';
    protected $primaryKey = 'id';
    protected $fillable = ['kode_matakuliah', 'nama_matakuliah', 'sks'];
    
    // Relasi ke Krs (one to many)
    public function krs()
    {
        return $this->hasMany(Krs::class, 'kode_matakuliah', 'kode_matakuliah');
    }
    
    // Relasi ke Jadwal (one to many)
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'kode_matakuliah', 'kode_matakuliah');
    }
}