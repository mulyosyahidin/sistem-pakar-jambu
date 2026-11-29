<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Snapshot hasil perhitungan diagnosa (daftar hama + persentase) saat diagnosa dibuat,
     * supaya riwayat diagnosa tidak berubah ketika bobot gejala / basis pengetahuan diubah.
     */
    public function up(): void
    {
        Schema::table('diagnosa', function (Blueprint $table) {
            $table->json('hasil')->nullable()->after('persentase');
        });
    }

    public function down(): void
    {
        Schema::table('diagnosa', function (Blueprint $table) {
            $table->dropColumn('hasil');
        });
    }
};
