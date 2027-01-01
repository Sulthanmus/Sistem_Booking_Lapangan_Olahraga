<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            // Lepas FK dulu agar UNIQUE id_jadwal bisa dihapus
            $table->dropForeign(['id_jadwal']);
        });

        Schema::table('booking', function (Blueprint $table) {
            $table->dropUnique(['id_jadwal']);
        });

        Schema::table('booking', function (Blueprint $table) {
            $table->index('id_jadwal');
            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal')
                ->restrictOnDelete();

            $table->dateTime('batas_bayar_dp')->nullable()->after('tanggal_booking');
        });
    }

    public function down(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->dropForeign(['id_jadwal']);
            $table->dropIndex(['id_jadwal']);
            $table->dropColumn('batas_bayar_dp');
        });

        Schema::table('booking', function (Blueprint $table) {
            $table->unique('id_jadwal');
            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal')
                ->restrictOnDelete();
        });
    }
};
