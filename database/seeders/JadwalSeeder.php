<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Lapangan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            ['08:00', '09:00'],
            ['09:00', '10:00'],
            ['10:00', '11:00'],
            ['11:00', '12:00'],
            ['14:00', '15:00'],
            ['15:00', '16:00'],
            ['16:00', '17:00'],
            ['17:00', '18:00'],
            ['18:00', '19:00'],
            ['19:00', '20:00'],
            ['20:00', '21:00'],
        ];

        $start = Carbon::today();
        $days = 14;

        $lapangans = Lapangan::aktif()->get();

        foreach ($lapangans as $lapangan) {
            for ($d = 0; $d < $days; $d++) {
                $tanggal = $start->copy()->addDays($d)->toDateString();

                foreach ($slots as [$mulai, $selesai]) {
                    $exists = Jadwal::where('id_lapangan', $lapangan->id_lapangan)
                        ->whereDate('tanggal', $tanggal)
                        ->whereTime('jam_mulai', $mulai.':00')
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    Jadwal::create([
                        'id_lapangan' => $lapangan->id_lapangan,
                        'tanggal' => $tanggal,
                        'jam_mulai' => $mulai,
                        'jam_selesai' => $selesai,
                        'status' => 'tersedia',
                    ]);
                }
            }
        }
    }
}
