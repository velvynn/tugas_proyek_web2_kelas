<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_kampus';
    
    public function up(): void
    {
        Schema::connection($this->connection)->create('krs', function (Blueprint $table) {
            $table->id();
            $table->char('npm', 10);
            $table->char('kode_matakuliah', 8);
            $table->integer('semester');
            $table->year('tahun_akademik');
            $table->timestamps();
            
            $table->foreign('npm')->references('npm')->on('mahasiswa')->onDelete('cascade');
            $table->foreign('kode_matakuliah')->references('kode_matakuliah')->on('matakuliah')->onDelete('cascade');
            $table->unique(['npm', 'kode_matakuliah', 'semester', 'tahun_akademik'], 'krs_unique');
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('krs');
    }
};