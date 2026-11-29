<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - gejala.id_kategori: CASCADE -> SET NULL
     *   Menghapus kategori tidak lagi ikut menghapus gejala; gejala masuk kelompok "Lainnya".
     * - diagnosa.user_id: NO ACTION -> CASCADE
     *   Menghapus user ikut menghapus riwayat diagnosanya (sebelumnya gagal karena constraint).
     */
    public function up(): void
    {
        Schema::table('gejala', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->foreign('id_kategori')->references('id')->on('kategori_gejala')
                ->onUpdate('NO ACTION')->onDelete('SET NULL');
        });

        Schema::table('diagnosa', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')->references('id')->on('users')
                ->onUpdate('NO ACTION')->onDelete('CASCADE');
        });
    }

    public function down(): void
    {
        Schema::table('gejala', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->foreign('id_kategori')->references('id')->on('kategori_gejala')
                ->onUpdate('NO ACTION')->onDelete('CASCADE');
        });

        Schema::table('diagnosa', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')->references('id')->on('users')
                ->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }
};
