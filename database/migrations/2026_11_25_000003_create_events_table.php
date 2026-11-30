<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->foreignId('program_studi_id')->constrained('program_studis');
            $table->text('deskripsi');
            $table->string('narasumber');
            $table->string('venue');
            $table->string('alamat_venue')->nullable();
            $table->text('ketentuan_venue')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->date('batas_daftar');
            $table->date('batas_bayar');
            $table->unsignedInteger('kuota');
            $table->string('banner')->nullable();
            $table->string('status')->default('publish'); // draft | publish
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
