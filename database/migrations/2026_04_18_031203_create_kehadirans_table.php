<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal');

            $table->enum('jenis_identitas', ['nip', 'nik']);
            $table->string('nomor_identitas')->nullable();

            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('jabatan')->nullable();
            $table->string('unit_kerja')->nullable();

            $table->enum('status_kehadiran', [
                'hadir',
                'terlambat',
                'dinas_luar',
                'izin_cuti'
            ]);

            $table->longText('foto_apel')->nullable();
            $table->string('surat_keterangan')->nullable();
            $table->string('laporan_dinas_luar')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kehadiran');
    }
};
