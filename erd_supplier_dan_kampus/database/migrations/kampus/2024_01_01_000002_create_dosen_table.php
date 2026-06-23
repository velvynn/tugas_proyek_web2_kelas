<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_kampus';
    
    public function up(): void
    {
        Schema::connection($this->connection)->create('dosen', function (Blueprint $table) {
            $table->id();
            $table->char('nidn', 10)->unique();
            $table->string('nama_dosen', 100);
            $table->string('email', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('dosen');
    }
};