<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $connection = 'mysql_kampus';
    protected $table = 'dosen';
    protected $fillable = ['nidn', 'nama_dosen', 'email'];
    
    // Relasi ke Jadwal (one to many)
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'nidn', 'nidn');
    }
}