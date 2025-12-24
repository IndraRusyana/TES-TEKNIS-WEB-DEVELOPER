<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique(); // Wajib unik [cite: 99]
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin');
            // Foreign Keys
            $table->foreignId('jabatan_id')->constrained('jabatan');
            $table->foreignId('skpd_id')->constrained('skpd');
            $table->foreignId('unit_kerja_id')->constrained('unit_kerja');

            $table->string('nama_golongan');
            $table->string('nama_pangkat');
            $table->text('alamat_lengkap');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
