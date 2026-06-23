<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_kampus';
    
    public function up(): void
    {
        Schema::connection($this->connection)->create('matakuliah', function (Blueprint $table) {
            $table->id();
            $table->char('kode_matakuliah', 8)->unique();
            $table->string('nama_matakuliah', 100);
            $table->integer('sks');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('matakuliah');
    }
};