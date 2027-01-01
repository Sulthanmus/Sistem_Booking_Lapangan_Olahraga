<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_jadwal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_booking');
            $table->unsignedBigInteger('id_jadwal');
            $table->timestamps();

            $table->foreign('id_booking')
                ->references('id_booking')
                ->on('booking')
                ->cascadeOnDelete();

            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal')
                ->restrictOnDelete();

            $table->unique(['id_booking', 'id_jadwal']);
            $table->index('id_jadwal');
        });

        $now = now();
        foreach (DB::table('booking')->select('id_booking', 'id_jadwal')->get() as $row) {
            DB::table('booking_jadwal')->insert([
                'id_booking' => $row->id_booking,
                'id_jadwal' => $row->id_jadwal,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_jadwal');
    }
};
