<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{      

    public function up(): void
{
    Schema::create('status_alumnis', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->enum('status', ['Bekerja', 'Kuliah', 'Tidak bekerja', 'Wirausaha']);
        $table->string('keterangan')->nullable(); // nama perusahaan / kampus / lainnya
        $table->string('tahun_lulus')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('status_alumnis');
}

};
