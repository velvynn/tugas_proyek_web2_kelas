<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $connection = 'mysql_kampus';
    protected $table = 'mahasiswa';
    protected $fillable = ['npm', 'nama_mahasiswa', 'jurusan'];
    
    // Relasi ke Krs (one to many)
    public function krs()
    {
        return $this->hasMany(Krs::class, 'npm', 'npm');
    }
}