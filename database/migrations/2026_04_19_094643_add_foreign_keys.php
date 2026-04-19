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

        // jadwal -> dosen & matakuliah
        Schema::table('jadwal', function (Blueprint $table) {
            $table->foreign('nidn')
                ->references('nidn')
                ->on('dosen')
                ->cascadeOnDelete();

            $table->foreign('kode_matakuliah')
                ->references('kode_matakuliah')
                ->on('matakuliah')
                ->cascadeOnDelete();
        });
                // mahasiswa -> dosen
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->foreign('nidn')
                ->references('nidn')
                ->on('dosen')
                ->cascadeOnDelete();
        });


        // krs -> mahasiswa & matakuliah
        Schema::table('krs', function (Blueprint $table) {
            $table->foreign('npm')
                ->references('npm')
                ->on('mahasiswa')
                ->cascadeOnDelete();

            $table->foreign('kode_matakuliah')
                ->references('kode_matakuliah')
                ->on('matakuliah')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // mahasiswa -> dosen
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropForeign(['nidn']);
        });

        // jadwal -> dosen & matakuliah
        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropForeign(['nidn']);
            $table->dropForeign(['kode_matakuliah']);
        });

        // krs -> mahasiswa & matakuliah
        Schema::table('krs', function (Blueprint $table) {
            $table->dropForeign(['npm']);
            $table->dropForeign(['kode_matakuliah']);
        });
    }
};
