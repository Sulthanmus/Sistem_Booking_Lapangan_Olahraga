<?php

/**
 * ERD crow's foot yang lebih jelas untuk SKPL.
 * Output: docs/erd.svg
 */

function esc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

$W = 1980;
$H = 1480;
$svg = [];
$svg[] = '<?xml version="1.0" encoding="UTF-8"?>';
$svg[] = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$W.'" height="'.$H.'" viewBox="0 0 '.$W.' '.$H.'">';
$svg[] = '<rect width="100%" height="100%" fill="#ffffff"/>';

$svg[] = '<text x="990" y="36" text-anchor="middle" font-family="Segoe UI, Arial" font-size="22" font-weight="700" fill="#15241c">Gambar 3.23 Entity Relationship Diagram</text>';
$svg[] = '<text x="990" y="58" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" fill="#5d6f66">Sistem Booking Lapangan Olahraga · notasi Crow\'s Foot</text>';

// ===== LEGENDA BESAR =====
$svg[] = '<rect x="40" y="74" width="1900" height="118" rx="10" fill="#f4f7f5" stroke="#b7c9be" stroke-width="1.4"/>';
$svg[] = '<text x="58" y="98" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#1f7a4d">LEGENDA — cara membaca simbol</text>';

$svg[] = '<rect x="58" y="112" width="86" height="58" rx="4" fill="#fff" stroke="#1a2b22" stroke-width="1.5"/>';
$svg[] = '<rect x="58" y="112" width="86" height="18" fill="#1f7a4d"/>';
$svg[] = '<text x="101" y="126" text-anchor="middle" font-family="Segoe UI, Arial" font-size="10" font-weight="700" fill="#fff">tabel</text>';
$svg[] = '<text x="66" y="148" font-family="Consolas, Courier New, monospace" font-size="11" fill="#9f1239">PK id</text>';
$svg[] = '<text x="66" y="162" font-family="Consolas, Courier New, monospace" font-size="11" fill="#1d4ed8">FK id_x</text>';
$svg[] = '<text x="156" y="140" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Kotak = entitas / tabel</text>';
$svg[] = '<text x="156" y="158" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Isi kotak = kolom</text>';

$svg[] = '<text x="360" y="132" font-family="Consolas, Courier New, monospace" font-size="13" font-weight="700" fill="#9f1239">PK</text>';
$svg[] = '<text x="392" y="132" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Primary Key — identitas unik baris</text>';
$svg[] = '<text x="360" y="154" font-family="Consolas, Courier New, monospace" font-size="13" font-weight="700" fill="#1d4ed8">FK</text>';
$svg[] = '<text x="392" y="154" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Foreign Key — menunjuk tabel lain</text>';
$svg[] = '<text x="360" y="176" font-family="Consolas, Courier New, monospace" font-size="13" font-weight="700" fill="#7c3aed">UK</text>';
$svg[] = '<text x="392" y="176" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Unique — nilainya tidak boleh kembar</text>';

// contoh one
$svg[] = '<line x1="760" y1="140" x2="830" y2="140" stroke="#1a2b22" stroke-width="2.2"/>';
$svg[] = '<line x1="818" y1="128" x2="818" y2="152" stroke="#1a2b22" stroke-width="2.6"/>';
$svg[] = '<text x="842" y="136" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#1f4d36">1</text>';
$svg[] = '<text x="842" y="154" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">palang = tepat satu</text>';

// contoh many
$svg[] = '<line x1="1040" y1="140" x2="1090" y2="140" stroke="#1a2b22" stroke-width="2.2"/>';
$svg[] = '<line x1="1090" y1="140" x2="1114" y2="124" stroke="#1a2b22" stroke-width="2.2"/>';
$svg[] = '<line x1="1090" y1="140" x2="1114" y2="140" stroke="#1a2b22" stroke-width="2.2"/>';
$svg[] = '<line x1="1090" y1="140" x2="1114" y2="156" stroke="#1a2b22" stroke-width="2.2"/>';
$svg[] = '<text x="1126" y="136" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#1f4d36">N</text>';
$svg[] = '<text x="1126" y="154" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">kaki gagak = banyak</text>';

$svg[] = '<text x="1320" y="132" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Contoh baca:</text>';
$svg[] = '<text x="1320" y="152" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#15241c">users  1 —— N  booking</text>';
$svg[] = '<text x="1320" y="172" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">1 user punya banyak booking</text>';

function entity(int $x, int $y, int $w, string $title, array $cols, string $color): array
{
    $lineH = 18;
    $head = 30;
    $h = $head + 12 + count($cols) * $lineH + 10;
    $out = [];
    $out[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="6" fill="#ffffff" stroke="#1a2b22" stroke-width="1.8"/>';
    $out[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$head.'" fill="'.$color.'"/>';
    $out[] = '<text x="'.($x + $w / 2).'" y="'.($y + 21).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="15" font-weight="700" fill="#ffffff">'.esc($title).'</text>';
    foreach ($cols as $i => $c) {
        $tag = $c[0];
        $name = $c[1];
        $col = '#15241c';
        if ($tag === 'PK') {
            $col = '#9f1239';
        } elseif ($tag === 'FK') {
            $col = '#1d4ed8';
        } elseif ($tag === 'UK') {
            $col = '#7c3aed';
        }
        $prefix = $tag === '' ? '    ' : $tag.' ';
        $out[] = '<text x="'.($x + 12).'" y="'.($y + $head + 20 + $i * $lineH).'" font-family="Consolas, Courier New, monospace" font-size="13" fill="'.$col.'">'.esc($prefix.$name).'</text>';
    }

    return [
        'svg' => $out,
        'left' => $x, 'right' => $x + $w, 'top' => $y, 'bot' => $y + $h,
        'cx' => (int) ($x + $w / 2), 'cy' => (int) ($y + $h / 2),
        'w' => $w, 'h' => $h,
    ];
}

function line(array $pts): string
{
    $d = 'M '.$pts[0][0].' '.$pts[0][1];
    for ($i = 1; $i < count($pts); $i++) {
        $d .= ' L '.$pts[$i][0].' '.$pts[$i][1];
    }

    return '<path d="'.$d.'" fill="none" stroke="#1a2b22" stroke-width="2"/>';
}

function oneH(int $x, int $y): string
{
    return '<line x1="'.$x.'" y1="'.($y - 10).'" x2="'.$x.'" y2="'.($y + 10).'" stroke="#1a2b22" stroke-width="2.6"/>';
}

function oneV(int $x, int $y): string
{
    return '<line x1="'.($x - 10).'" y1="'.$y.'" x2="'.($x + 10).'" y2="'.$y.'" stroke="#1a2b22" stroke-width="2.6"/>';
}

function manyH(int $x, int $y, string $openTo): string
{
    // openTo: left = kaki menghadap kiri (entitas di kiri)
    $dx = $openTo === 'left' ? 18 : -18;

    return '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + $dx).'" y2="'.($y - 11).'" stroke="#1a2b22" stroke-width="2"/>'
        .'<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + $dx).'" y2="'.$y.'" stroke="#1a2b22" stroke-width="2"/>'
        .'<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + $dx).'" y2="'.($y + 11).'" stroke="#1a2b22" stroke-width="2"/>';
}

function manyV(int $x, int $y, string $openTo): string
{
    $dy = $openTo === 'up' ? 18 : -18;

    return '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x - 11).'" y2="'.($y + $dy).'" stroke="#1a2b22" stroke-width="2"/>'
        .'<line x1="'.$x.'" y1="'.$y.'" x2="'.$x.'" y2="'.($y + $dy).'" stroke="#1a2b22" stroke-width="2"/>'
        .'<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + 11).'" y2="'.($y + $dy).'" stroke="#1a2b22" stroke-width="2"/>';
}

function pill(int $x, int $y, string $text): string
{
    $w = max(70, strlen($text) * 7 + 16);
    return '<rect x="'.($x - $w / 2).'" y="'.($y - 12).'" width="'.$w.'" height="20" rx="10" fill="#ffffff" stroke="#c5d4cb"/>'
        .'<text x="'.$x.'" y="'.($y + 3).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#1f4d36">'.esc($text).'</text>';
}

function card(int $x, int $y, string $t): string
{
    return '<text x="'.$x.'" y="'.$y.'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#9a3412">'.esc($t).'</text>';
}

$users = entity(70, 248, 340, 'users', [
    ['PK', 'id'],
    ['', 'nama'],
    ['UK', 'email'],
    ['', 'password'],
    ['', 'role'],
    ['', 'no_telepon'],
], '#1f4d36');

$pc = entity(560, 258, 340, 'percakapan', [
    ['PK', 'id'],
    ['FK', 'id_user'],
    ['UK', 'id_user'],
], '#0e7490');

$pesan = entity(1060, 248, 380, 'pesan', [
    ['PK', 'id'],
    ['FK', 'id_percakapan'],
    ['FK', 'id_pengirim'],
    ['', 'isi'],
    ['', 'dibaca_pada'],
], '#0e7490');

$booking = entity(70, 560, 400, 'booking', [
    ['PK', 'id_booking'],
    ['UK', 'kode_booking'],
    ['FK', 'id_user'],
    ['FK', 'id_lapangan'],
    ['FK', 'id_jadwal'],
    ['', 'tanggal_booking'],
    ['', 'batas_bayar_dp'],
    ['', 'total_harga'],
    ['', 'jumlah_dp'],
    ['', 'sisa_bayar'],
    ['', 'status_booking'],
], '#1f7a4d');

$bayar = entity(600, 590, 380, 'pembayaran', [
    ['PK', 'id_pembayaran'],
    ['FK', 'id_booking'],
    ['', 'jenis'],
    ['', 'metode_pembayaran'],
    ['', 'jumlah'],
    ['', 'tanggal_pembayaran'],
    ['', 'bukti_pembayaran'],
    ['', 'status_pembayaran'],
    ['', 'alasan_tolak'],
], '#9f1239');

$bj = entity(1100, 610, 360, 'booking_jadwal', [
    ['PK', 'id'],
    ['FK', 'id_booking'],
    ['FK', 'id_jadwal'],
    ['UK', 'id_booking + id_jadwal'],
], '#0f766e');

$lapangan = entity(70, 1040, 360, 'lapangan', [
    ['PK', 'id_lapangan'],
    ['', 'nama_lapangan'],
    ['', 'jenis_lapangan'],
    ['', 'harga_per_jam'],
    ['', 'lokasi'],
    ['', 'fasilitas'],
    ['', 'deskripsi'],
    ['', 'foto'],
    ['', 'status'],
], '#b45309');

$jadwal = entity(600, 1060, 360, 'jadwal', [
    ['PK', 'id_jadwal'],
    ['FK', 'id_lapangan'],
    ['', 'tanggal'],
    ['', 'jam_mulai'],
    ['', 'jam_selesai'],
    ['', 'status'],
], '#b45309');

foreach ([$users, $pc, $pesan, $booking, $bayar, $bj, $lapangan, $jadwal] as $e) {
    $svg = array_merge($svg, $e['svg']);
}

// 1) users 1 — 1 percakapan
$y = $users['cy'];
$svg[] = line([[$users['right'], $y], [$pc['left'], $pc['cy']]]);
$svg[] = oneH($users['right'] + 14, $y);
$svg[] = oneH($pc['left'] - 14, $pc['cy']);
$svg[] = card($users['right'] + 28, $y - 16, '1');
$svg[] = card($pc['left'] - 28, $pc['cy'] - 16, '1');
$svg[] = pill((int) (($users['right'] + $pc['left']) / 2), $y - 2, 'memiliki');

// 2) percakapan 1 — N pesan
$svg[] = line([[$pc['right'], $pc['cy']], [$pesan['left'], $pesan['cy']]]);
$svg[] = oneH($pc['right'] + 14, $pc['cy']);
$svg[] = manyH($pesan['left'], $pesan['cy'], 'right');
$svg[] = card($pc['right'] + 28, $pc['cy'] - 16, '1');
$svg[] = card($pesan['left'] - 30, $pesan['cy'] - 16, 'N');
$svg[] = pill((int) (($pc['right'] + $pesan['left']) / 2), $pc['cy'] - 28, 'berisi');

// 3) users 1 — N booking
$x = $users['cx'];
$svg[] = line([[$x, $users['bot']], [$x, $booking['top']]]);
$svg[] = oneV($x, $users['bot'] + 14);
$svg[] = manyV($x, $booking['top'], 'down');
$svg[] = card($x + 18, $users['bot'] + 28, '1');
$svg[] = card($x + 18, $booking['top'] - 22, 'N');
$svg[] = pill($x + 70, (int) (($users['bot'] + $booking['top']) / 2), 'membuat');

// 4) users 1 — N pesan (pengirim): lewat atas tabel, tidak menembus kotak
$svg[] = line([
    [$users['cx'] + 70, $users['top']],
    [$users['cx'] + 70, 222],
    [$pesan['cx'], 222],
    [$pesan['cx'], $pesan['top']],
]);
$svg[] = oneV($users['cx'] + 70, $users['top'] - 12);
$svg[] = manyV($pesan['cx'], $pesan['top'], 'down');
$svg[] = card($users['cx'] + 88, $users['top'] - 18, '1');
$svg[] = card($pesan['cx'] + 18, $pesan['top'] - 18, 'N');
$svg[] = pill((int) (($users['cx'] + $pesan['cx']) / 2 + 40), 222, 'mengirim');

// 5) booking 1 — N pembayaran
$svg[] = line([[$booking['right'], $booking['cy']], [$bayar['left'], $bayar['cy']]]);
$svg[] = oneH($booking['right'] + 14, $booking['cy']);
$svg[] = manyH($bayar['left'], $bayar['cy'], 'right');
$svg[] = card($booking['right'] + 28, $booking['cy'] - 16, '1');
$svg[] = card($bayar['left'] - 30, $bayar['cy'] - 16, 'N');
$svg[] = pill((int) (($booking['right'] + $bayar['left']) / 2), $booking['cy'] - 2, 'dibayar');

// 6) booking 1 — N booking_jadwal  (koridor di atas booking_jadwal, tidak lewat pembayaran)
$svg[] = line([
    [$booking['right'] - 40, $booking['bot']],
    [$booking['right'] - 40, 940],
    [$bj['cx'] - 50, 940],
    [$bj['cx'] - 50, $bj['bot']],
]);
$svg[] = oneV($booking['right'] - 40, $booking['bot'] + 14);
$svg[] = manyV($bj['cx'] - 50, $bj['bot'], 'up');
$svg[] = card($booking['right'] - 22, $booking['bot'] + 28, '1');
$svg[] = card($bj['cx'] - 32, $bj['bot'] + 28, 'N');
$svg[] = pill(760, 932, 'berisi slot');

// 7) jadwal 1 — N booking_jadwal
$svg[] = line([
    [$jadwal['right'] - 30, $jadwal['top']],
    [$jadwal['right'] - 30, 1010],
    [$bj['cx'] + 60, 1010],
    [$bj['cx'] + 60, $bj['bot']],
]);
$svg[] = oneV($jadwal['right'] - 30, $jadwal['top'] - 14);
$svg[] = manyV($bj['cx'] + 60, $bj['bot'], 'up');
$svg[] = card($jadwal['right'] - 12, $jadwal['top'] - 22, '1');
$svg[] = card($bj['cx'] + 78, $bj['bot'] + 28, 'N');
$svg[] = pill(1040, 1002, 'dipakai di');

// 8) lapangan 1 — N jadwal
$svg[] = line([[$lapangan['right'], $lapangan['cy']], [$jadwal['left'], $jadwal['cy']]]);
$svg[] = oneH($lapangan['right'] + 14, $lapangan['cy']);
$svg[] = manyH($jadwal['left'], $jadwal['cy'], 'right');
$svg[] = card($lapangan['right'] + 28, $lapangan['cy'] - 16, '1');
$svg[] = card($jadwal['left'] - 30, $jadwal['cy'] - 16, 'N');
$svg[] = pill((int) (($lapangan['right'] + $jadwal['left']) / 2), $lapangan['cy'] - 2, 'memiliki');

// 9) lapangan 1 — N booking
$svg[] = line([
    [$lapangan['cx'] - 80, $lapangan['top']],
    [$lapangan['cx'] - 80, $booking['bot'] + 40],
    [$booking['cx'] - 80, $booking['bot'] + 40],
    [$booking['cx'] - 80, $booking['bot']],
]);
$svg[] = oneV($lapangan['cx'] - 80, $lapangan['top'] - 14);
$svg[] = manyV($booking['cx'] - 80, $booking['bot'], 'up');
$svg[] = card($lapangan['cx'] - 62, $lapangan['top'] - 22, '1');
$svg[] = card($booking['cx'] - 62, $booking['bot'] + 28, 'N');
$svg[] = pill(150, 900, 'dipesan');

// ===== PANEL DAFTAR RELASI =====
$svg[] = '<rect x="1520" y="560" width="420" height="700" rx="10" fill="#fbfcfb" stroke="#b7c9be" stroke-width="1.4"/>';
$svg[] = '<rect x="1520" y="560" width="420" height="36" fill="#1f7a4d"/>';
$svg[] = '<text x="1730" y="584" text-anchor="middle" font-family="Segoe UI, Arial" font-size="14" font-weight="700" fill="#ffffff">Daftar Relasi (baca dari sini)</text>';

$rels = [
    '1. users 1 —— 1 percakapan',
    '   1 pelanggan punya 1 ruang chat',
    '2. percakapan 1 —— N pesan',
    '   1 chat berisi banyak pesan',
    '3. users 1 —— N pesan',
    '   pengirim bisa pelanggan/admin',
    '4. users 1 —— N booking',
    '   1 pelanggan membuat banyak booking',
    '5. booking 1 —— N pembayaran',
    '   DP dan pelunasan',
    '6. lapangan 1 —— N jadwal',
    '   1 lapangan punya banyak slot',
    '7. lapangan 1 —— N booking',
    '   1 lapangan dipesan berkali-kali',
    '8. booking 1 —— N booking_jadwal',
    '   1 booking bisa multi-jam',
    '9. jadwal 1 —— N booking_jadwal',
    '   slot dipakai di tabel penghubung',
];
foreach ($rels as $i => $t) {
    $weight = str_starts_with($t, ' ') ? '400' : '700';
    $fill = str_starts_with($t, ' ') ? '#3d5248' : '#15241c';
    $svg[] = '<text x="1540" y="'.(626 + $i * 32).'" font-family="Segoe UI, Arial" font-size="13" font-weight="'.$weight.'" fill="'.$fill.'">'.esc($t).'</text>';
}

$svg[] = '<text x="990" y="1454" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#5d6f66">Semua tabel memiliki created_at dan updated_at. Relasi Booking ↔ Jadwal bersifat many-to-many, dipecah lewat tabel booking_jadwal. Kolom booking.id_jadwal menyimpan slot pertama.</text>';
$svg[] = '</svg>';

file_put_contents(__DIR__.'/erd.svg', implode("\n", $svg));
echo "OK erd.svg\n";
