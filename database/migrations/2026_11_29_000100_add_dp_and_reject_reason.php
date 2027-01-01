<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->decimal('jumlah_dp', 12, 2)->default(0)->after('total_harga');
            $table->decimal('sisa_bayar', 12, 2)->default(0)->after('jumlah_dp');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('jenis', 20)->default('dp')->after('id_booking');
            $table->text('alasan_tolak')->nullable()->after('status_pembayaran');
        });

        foreach (DB::table('booking')->get() as $row) {
            $dpPersen = 30;
            $dp = (int) round($row->total_harga * $dpPersen / 100);
            $sisa = max((int) $row->total_harga - $dp, 0);

            if ($row->status_booking === 'terkonfirmasi') {
            DB::table('booking')->where('id_booking', $row->id_booking)->update([
                    'jumlah_dp' => $row->total_harga,
                    'sisa_bayar' => 0,
                    'status_booking' => 'lunas',
                ]);
            } else {
                DB::table('booking')->where('id_booking', $row->id_booking)->update([
                    'jumlah_dp' => $dp,
                    'sisa_bayar' => $sisa,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'alasan_tolak']);
        });

        Schema::table('booking', function (Blueprint $table) {
            $table->dropColumn(['jumlah_dp', 'sisa_bayar']);
        });
    }
};
