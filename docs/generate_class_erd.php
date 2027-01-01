<?php

/**
 * Class Diagram UML + ERD crow's foot untuk SKPL.
 * Garis relasi hanya lewat koridor kosong (tidak menembus kotak).
 */

$outDir = __DIR__;

function esc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function svgHead(int $w, int $h): array
{
    return [
        '<?xml version="1.0" encoding="UTF-8"?>',
        '<svg xmlns="http://www.w3.org/2000/svg" width="'.$w.'" height="'.$h.'" viewBox="0 0 '.$w.' '.$h.'">',
        '<rect width="100%" height="100%" fill="#ffffff"/>',
        '<defs>
          <marker id="tri" markerWidth="18" markerHeight="14" refX="17" refY="7" orient="auto">
            <polygon points="0,0 18,7 0,14" fill="#ffffff" stroke="#1a2b22" stroke-width="1.5"/>
          </marker>
        </defs>',
    ];
}

function classBox(int $x, int $y, int $w, string $name, array $attrs, array $ops, string $header = '#1f7a4d'): array
{
    $lineH = 15;
    $nameH = 28;
    $attrH = 10 + max(1, count($attrs)) * $lineH;
    $opH = 10 + max(1, count($ops)) * $lineH;
    $h = $nameH + $attrH + $opH;
    $s = [];
    $s[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="4" fill="#ffffff" stroke="#1a2b22" stroke-width="1.6"/>';
    $s[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$nameH.'" fill="'.$header.'"/>';
    $s[] = '<text x="'.($x + $w / 2).'" y="'.($y + 19).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#ffffff">'.esc($name).'</text>';
    $s[] = '<line x1="'.$x.'" y1="'.($y + $nameH).'" x2="'.($x + $w).'" y2="'.($y + $nameH).'" stroke="#1a2b22" stroke-width="1.2"/>';
    $ay = $y + $nameH;
    foreach ($attrs as $i => $a) {
        $s[] = '<text x="'.($x + 8).'" y="'.($ay + 16 + $i * $lineH).'" font-family="Consolas, Courier New, monospace" font-size="11" fill="#15241c">'.esc($a).'</text>';
    }
    $oy = $ay + $attrH;
    $s[] = '<line x1="'.$x.'" y1="'.$oy.'" x2="'.($x + $w).'" y2="'.$oy.'" stroke="#1a2b22" stroke-width="1.2"/>';
    if ($ops === []) {
        $ops = ['—'];
    }
    foreach ($ops as $i => $o) {
        $s[] = '<text x="'.($x + 8).'" y="'.($oy + 16 + $i * $lineH).'" font-family="Consolas, Courier New, monospace" font-size="11" fill="#15241c">'.esc($o).'</text>';
    }

    return [
        'svg' => $s,
        'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h,
        'cx' => (int) ($x + $w / 2), 'cy' => (int) ($y + $h / 2),
        'top' => $y, 'bot' => $y + $h, 'left' => $x, 'right' => $x + $w,
    ];
}

function entityBox(int $x, int $y, int $w, string $name, array $cols, string $header = '#1f7a4d'): array
{
    $lineH = 16;
    $head = 26;
    $h = $head + 10 + count($cols) * $lineH + 8;
    $s = [];
    $s[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="4" fill="#ffffff" stroke="#1a2b22" stroke-width="1.6"/>';
    $s[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$head.'" fill="'.$header.'"/>';
    $s[] = '<text x="'.($x + $w / 2).'" y="'.($y + 18).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#ffffff">'.esc($name).'</text>';
    foreach ($cols as $i => $c) {
        $tag = $c[0];
        $lab = $c[1];
        $color = '#15241c';
        if ($tag === 'PK') {
            $color = '#9f1239';
        } elseif ($tag === 'FK') {
            $color = '#1d4ed8';
        } elseif ($tag === 'UK') {
            $color = '#7c3aed';
        }
        $pad = $tag === '' ? '   ' : str_pad($tag, 3);
        $s[] = '<text x="'.($x + 10).'" y="'.($y + $head + 18 + $i * $lineH).'" font-family="Consolas, Courier New, monospace" font-size="11" fill="'.$color.'">'.esc($pad.' '.$lab).'</text>';
    }

    return [
        'svg' => $s,
        'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h,
        'cx' => (int) ($x + $w / 2), 'cy' => (int) ($y + $h / 2),
        'top' => $y, 'bot' => $y + $h, 'left' => $x, 'right' => $x + $w,
    ];
}

function path(array $pts): string
{
    $d = 'M '.$pts[0][0].' '.$pts[0][1];
    for ($i = 1; $i < count($pts); $i++) {
        $d .= ' L '.$pts[$i][0].' '.$pts[$i][1];
    }

    return '<path d="'.$d.'" fill="none" stroke="#1a2b22" stroke-width="1.6"/>';
}

function lab(int $x, int $y, string $t, string $anchor = 'middle'): string
{
    return '<text x="'.$x.'" y="'.$y.'" text-anchor="'.$anchor.'" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#1f4d36">'.esc($t).'</text>';
}

function nameRel(int $x, int $y, string $t): string
{
    return '<text x="'.$x.'" y="'.$y.'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="10" font-style="italic" fill="#3d5248">'.esc($t).'</text>';
}

/* ====================== CLASS DIAGRAM ====================== */

$W = 1860;
$H = 1580;
$svg = svgHead($W, $H);
$svg[] = '<text x="930" y="32" text-anchor="middle" font-family="Segoe UI, Arial" font-size="20" font-weight="700" fill="#15241c">Gambar 3.22 Class Diagram — Sistem Booking Lapangan Olahraga</text>';
$svg[] = '<text x="930" y="52" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#5d6f66">UML · semua simbol dijelaskan pada legenda</text>';

$svg[] = '<rect x="28" y="64" width="1804" height="82" rx="8" fill="#f4f7f5" stroke="#c5d4cb"/>';
$svg[] = '<text x="46" y="84" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#1f7a4d">LEGENDA SIMBOL UML</text>';
$svg[] = '<rect x="46" y="94" width="72" height="40" rx="3" fill="#fff" stroke="#1a2b22"/>';
$svg[] = '<rect x="46" y="94" width="72" height="13" fill="#1f7a4d"/>';
$svg[] = '<line x1="46" y1="116" x2="118" y2="116" stroke="#1a2b22"/>';
$svg[] = '<text x="128" y="118" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Kelas = nama / atribut / operasi</text>';
$svg[] = '<line x1="360" y1="114" x2="400" y2="114" stroke="#1a2b22" stroke-width="1.6" marker-end="url(#tri)"/>';
$svg[] = '<text x="412" y="118" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Generalisasi (segitiga kosong ke kelas induk)</text>';
$svg[] = '<line x1="720" y1="114" x2="780" y2="114" stroke="#1a2b22" stroke-width="1.6"/>';
$svg[] = '<text x="790" y="118" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Asosiasi</text>';
$svg[] = '<text x="870" y="118" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#1f4d36">1 —— 0..*</text>';
$svg[] = '<text x="940" y="118" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Multiplisitas</text>';
$svg[] = '<text x="46" y="138" font-family="Segoe UI, Arial" font-size="11" fill="#5d6f66">Arti multiplisitas:  1 = tepat satu   ·   0..1 = nol atau satu   ·   0..* = nol atau banyak   ·   1..* = satu atau banyak.   Tanda + = operasi/atribut publik.</text>';

$user = classBox(720, 164, 320, 'User', [
    '+ id: int',
    '+ nama: string',
    '+ email: string',
    '+ password: string',
    '+ role: pelanggan | admin | pemilik',
    '+ no_telepon: string',
], ['+ register()', '+ login()', '+ logout()'], '#1f4d36');

$pelanggan = classBox(50, 430, 310, 'Pelanggan', [
    '(mewarisi User)',
    'role = pelanggan',
], [
    '+ lihatLapangan()',
    '+ lihatJadwal()',
    '+ buatBooking()',
    '+ bayar()',
    '+ lihatStatusBooking()',
    '+ lihatRiwayat()',
    '+ batalkanBooking()',
    '+ chatAdmin()',
]);

$admin = classBox(720, 430, 320, 'Admin', [
    '(mewarisi User)',
    'role = admin',
], [
    '+ kelolaLapangan()',
    '+ kelolaJadwal()',
    '+ kelolaBooking()',
    '+ verifikasiPembayaran()',
    '+ kelolaPelanggan()',
    '+ balasPesan()',
], '#2f5d8a');

$pemilik = classBox(1400, 430, 310, 'PemilikPengelola', [
    '(mewarisi User)',
    'role = pemilik',
], [
    '+ lihatLaporanBooking()',
    '+ lihatLaporanTransaksi()',
    '+ lihatLaporanPendapatan()',
], '#6b4c9a');

$lapangan = classBox(50, 760, 310, 'Lapangan', [
    '+ id_lapangan: int',
    '+ nama_lapangan: string',
    '+ jenis_lapangan: string',
    '+ harga_per_jam: decimal',
    '+ lokasi: string',
    '+ fasilitas: text',
    '+ deskripsi: text',
    '+ foto: string',
    '+ status: aktif | nonaktif',
], ['+ tambah()', '+ ubah()', '+ hapus()', '+ detail()'], '#b45309');

$jadwal = classBox(400, 760, 290, 'Jadwal', [
    '+ id_jadwal: int',
    '+ id_lapangan: int',
    '+ tanggal: date',
    '+ jam_mulai: time',
    '+ jam_selesai: time',
    '+ status: tersedia | dibooking',
], ['+ tambah()', '+ ubah()', '+ hapus()', '+ cekKetersediaan()', '+ ubahStatus()'], '#b45309');

$booking = classBox(720, 740, 340, 'Booking', [
    '+ id_booking: int',
    '+ kode_booking: string',
    '+ id_user: int',
    '+ id_lapangan: int',
    '+ id_jadwal: int',
    '+ tanggal_booking: datetime',
    '+ batas_bayar_dp: datetime',
    '+ total_harga: decimal',
    '+ jumlah_dp: decimal',
    '+ sisa_bayar: decimal',
    '+ status_booking: enum',
], ['+ buat()', '+ hitungTotal()', '+ hitungDp()', '+ batalkan()', '+ ubahStatus()']);

$bj = classBox(1120, 1060, 260, 'BookingJadwal', [
    '+ id: int',
    '+ id_booking: int',
    '+ id_jadwal: int',
], ['+ kelas asosiasi', '+ slot multi-jam'], '#0f766e');

$bayar = classBox(1460, 760, 310, 'Pembayaran', [
    '+ id_pembayaran: int',
    '+ id_booking: int',
    '+ jenis: dp | pelunasan',
    '+ metode_pembayaran: string',
    '+ jumlah: decimal',
    '+ tanggal_pembayaran: datetime',
    '+ bukti_pembayaran: string',
    '+ status_pembayaran: enum',
    '+ alasan_tolak: text',
], ['+ simpan()', '+ unggahBukti()', '+ verifikasi()'], '#9f1239');

$pc = classBox(50, 1320, 310, 'Percakapan', [
    '+ id: int',
    '+ id_user: int',
], ['+ bukaChat()', '+ daftarPesan()'], '#0e7490');

$pesan = classBox(400, 1320, 330, 'Pesan', [
    '+ id: int',
    '+ id_percakapan: int',
    '+ id_pengirim: int',
    '+ isi: text',
    '+ dibaca_pada: datetime',
], ['+ kirim()', '+ tandaiDibaca()'], '#0e7490');

foreach ([$user, $pelanggan, $admin, $pemilik, $lapangan, $jadwal, $booking, $bj, $bayar, $pc, $pesan] as $b) {
    $svg = array_merge($svg, $b['svg']);
}

// Generalisasi: segitiga menempel di bawah User
$gY = 400;
$svg[] = path([[$pelanggan['cx'], $pelanggan['top']], [$pelanggan['cx'], $gY], [$user['cx'], $gY]]);
$svg[] = path([[$admin['cx'], $admin['top']], [$admin['cx'], $gY]]);
$svg[] = path([[$pemilik['cx'], $pemilik['top']], [$pemilik['cx'], $gY], [$user['cx'], $gY]]);
$svg[] = '<line x1="'.$user['cx'].'" y1="'.$gY.'" x2="'.$user['cx'].'" y2="'.$user['bot'].'" stroke="#1a2b22" stroke-width="1.6" marker-end="url(#tri)"/>';
$svg[] = nameRel($user['cx'] + 70, $gY - 8, 'generalisasi');

// Pelanggan 1 -- 0..* Booking (membuat): turun di koridor antara Pelanggan dan Jadwal? 
// Pelanggan right=360, Jadwal left=400. Koridor x=380.
$svg[] = path([
    [$pelanggan['right'], $pelanggan['cy']],
    [380, $pelanggan['cy']],
    [380, 720],
    [$booking['left'], 720],
    [$booking['left'], $booking['top'] + 50],
]);
$svg[] = lab($pelanggan['right'] + 8, $pelanggan['cy'] - 8, '1', 'start');
$svg[] = lab($booking['left'] - 8, $booking['top'] + 42, '0..*', 'end');
$svg[] = nameRel(380, 708, 'membuat');

// Lapangan 1 -- 0..* Jadwal
$svg[] = path([[$lapangan['right'], $lapangan['cy']], [$jadwal['left'], $jadwal['cy']]]);
$svg[] = lab($lapangan['right'] + 6, $lapangan['cy'] - 8, '1', 'start');
$svg[] = lab($jadwal['left'] - 6, $jadwal['cy'] - 8, '0..*', 'end');
$svg[] = nameRel(($lapangan['right'] + $jadwal['left']) / 2, $lapangan['cy'] - 14, 'memiliki');

// Lapangan 1 -- 0..* Booking : turun ke koridor y=1188 (di atas chat)
$svg[] = path([
    [$lapangan['cx'], $lapangan['bot']],
    [$lapangan['cx'], 1188],
    [$booking['cx'] - 50, 1188],
    [$booking['cx'] - 50, $booking['bot']],
]);
$svg[] = lab($lapangan['cx'] + 8, $lapangan['bot'] + 14, '1', 'start');
$svg[] = lab($booking['cx'] - 38, $booking['bot'] + 14, '0..*', 'end');
$svg[] = nameRel(420, 1180, 'dipesan pada');

// Booking 1 -- 1..* BookingJadwal
$svg[] = path([
    [$booking['cx'] + 40, $booking['bot']],
    [$booking['cx'] + 40, $bj['cy']],
    [$bj['left'], $bj['cy']],
]);
$svg[] = lab($booking['cx'] + 50, $booking['bot'] + 14, '1', 'start');
$svg[] = lab($bj['left'] - 6, $bj['cy'] - 8, '1..*', 'end');
$svg[] = nameRel(($booking['cx'] + $bj['left']) / 2 + 20, $bj['cy'] - 14, 'berisi slot');

// Jadwal 1 -- 0..* BookingJadwal
$svg[] = path([
    [$jadwal['cx'], $jadwal['bot']],
    [$jadwal['cx'], 1248],
    [$bj['cx'], 1248],
    [$bj['cx'], $bj['bot']],
]);
$svg[] = lab($jadwal['cx'] + 8, $jadwal['bot'] + 14, '1', 'start');
$svg[] = lab($bj['cx'] + 8, $bj['bot'] + 14, '0..*', 'start');
$svg[] = nameRel(($jadwal['cx'] + $bj['cx']) / 2, 1240, 'dipakai di');

// Booking 1 -- 0..* Pembayaran
$svg[] = path([
    [$booking['right'], $booking['cy']],
    [$bayar['left'], $bayar['cy']],
]);
$svg[] = lab($booking['right'] + 8, $booking['cy'] - 10, '1', 'start');
$svg[] = lab($bayar['left'] - 8, $bayar['cy'] - 10, '0..*', 'end');
$svg[] = nameRel(($booking['right'] + $bayar['left']) / 2, $booking['cy'] - 16, 'dibayar dengan');

// Admin 1 -- 0..* Pembayaran
$svg[] = path([
    [$admin['right'], $admin['cy']],
    [1400, $admin['cy']],
    [1400, $bayar['top'] + 70],
    [$bayar['left'], $bayar['top'] + 70],
]);
$svg[] = lab($admin['right'] + 6, $admin['cy'] - 8, '1', 'start');
$svg[] = lab($bayar['left'] - 6, $bayar['top'] + 62, '0..*', 'end');
$svg[] = nameRel(1280, $admin['cy'] - 10, 'memverifikasi');

// Pelanggan 1 -- 1 Percakapan : koridor kiri x=22
$svg[] = path([
    [$pelanggan['left'], $pelanggan['cy'] + 20],
    [22, $pelanggan['cy'] + 20],
    [22, $pc['cy']],
    [$pc['left'], $pc['cy']],
]);
$svg[] = lab($pelanggan['left'] - 4, $pelanggan['cy'] + 12, '1', 'end');
$svg[] = lab($pc['left'] - 4, $pc['cy'] - 8, '1', 'end');
$svg[] = nameRel(22, $pc['top'] - 16, 'memiliki');

// Percakapan 1 -- 0..* Pesan
$svg[] = path([[$pc['right'], $pc['cy']], [$pesan['left'], $pesan['cy']]]);
$svg[] = lab($pc['right'] + 6, $pc['cy'] - 8, '1', 'start');
$svg[] = lab($pesan['left'] - 6, $pesan['cy'] - 8, '0..*', 'end');
$svg[] = nameRel(($pc['right'] + $pesan['left']) / 2, $pc['cy'] - 14, 'berisi');

// User 1 -- 0..* Pesan : koridor kanan x=1738
$svg[] = path([
    [$pesan['right'], $pesan['cy']],
    [1828, $pesan['cy']],
    [1828, $user['cy']],
    [$user['right'], $user['cy']],
]);
$svg[] = lab($pesan['right'] + 6, $pesan['cy'] - 8, '0..*', 'start');
$svg[] = lab($user['right'] + 6, $user['cy'] - 8, '1', 'start');
$svg[] = nameRel(1828, ($pesan['cy'] + $user['cy']) / 2, 'mengirim');

$svg[] = '<text x="930" y="1548" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" fill="#5d6f66">BookingJadwal = kelas asosiasi. Satu booking dapat memakai banyak slot jadwal (multi-jam, maksimal 4 jam booking mandiri).</text>';
$svg[] = '</svg>';
file_put_contents($outDir.'/class-diagram.svg', implode("\n", $svg));
echo "OK class-diagram.svg\n";

/* ====================== ERD ====================== */

$EW = 1760;
$EH = 1280;
$erd = svgHead($EW, $EH);
$erd[] = '<text x="880" y="32" text-anchor="middle" font-family="Segoe UI, Arial" font-size="20" font-weight="700" fill="#15241c">Gambar 3.23 Entity Relationship Diagram — Sistem Booking Lapangan Olahraga</text>';
$erd[] = '<text x="880" y="52" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#5d6f66">Notasi crow\'s foot · PK merah · FK biru · UK ungu</text>';

$erd[] = '<rect x="28" y="64" width="1704" height="96" rx="8" fill="#f4f7f5" stroke="#c5d4cb"/>';
$erd[] = '<text x="46" y="84" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#1f7a4d">LEGENDA SIMBOL ERD</text>';
$erd[] = '<rect x="46" y="94" width="70" height="40" rx="3" fill="#fff" stroke="#1a2b22"/>';
$erd[] = '<rect x="46" y="94" width="70" height="14" fill="#1f7a4d"/>';
$erd[] = '<text x="126" y="118" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Entitas / tabel</text>';
$erd[] = '<text x="250" y="110" font-family="Consolas, Courier New, monospace" font-size="12" font-weight="700" fill="#9f1239">PK</text>';
$erd[] = '<text x="276" y="110" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Primary Key (kunci utama)</text>';
$erd[] = '<text x="250" y="130" font-family="Consolas, Courier New, monospace" font-size="12" font-weight="700" fill="#1d4ed8">FK</text>';
$erd[] = '<text x="276" y="130" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Foreign Key (kunci tamu)</text>';
$erd[] = '<text x="470" y="110" font-family="Consolas, Courier New, monospace" font-size="12" font-weight="700" fill="#7c3aed">UK</text>';
$erd[] = '<text x="496" y="110" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">Unique (tidak boleh sama)</text>';

// one
$erd[] = '<line x1="680" y1="118" x2="724" y2="118" stroke="#1a2b22" stroke-width="1.7"/>';
$erd[] = '<line x1="716" y1="108" x2="716" y2="128" stroke="#1a2b22" stroke-width="2"/>';
$erd[] = '<text x="734" y="122" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">tepat 1 (palang)</text>';

// many crow foot
$erd[] = '<line x1="860" y1="118" x2="888" y2="118" stroke="#1a2b22" stroke-width="1.7"/>';
$erd[] = '<line x1="888" y1="118" x2="906" y2="106" stroke="#1a2b22" stroke-width="1.7"/>';
$erd[] = '<line x1="888" y1="118" x2="906" y2="118" stroke="#1a2b22" stroke-width="1.7"/>';
$erd[] = '<line x1="888" y1="118" x2="906" y2="130" stroke="#1a2b22" stroke-width="1.7"/>';
$erd[] = '<text x="916" y="122" font-family="Segoe UI, Arial" font-size="11" fill="#33443b">banyak / N (kaki gagak)</text>';

$erd[] = '<text x="46" y="150" font-family="Segoe UI, Arial" font-size="11" fill="#5d6f66">Cara baca: palang di ujung garis = sisi "satu". Kaki gagak = sisi "banyak". Contoh: users ——|&lt; booking artinya 1 user punya 0 atau banyak booking.</text>';

function oneMark(array &$erd, int $x, int $y, string $side): void
{
    if ($side === 'h') {
        $erd[] = '<line x1="'.$x.'" y1="'.($y - 8).'" x2="'.$x.'" y2="'.($y + 8).'" stroke="#1a2b22" stroke-width="2.1"/>';
    } else {
        $erd[] = '<line x1="'.($x - 8).'" y1="'.$y.'" x2="'.($x + 8).'" y2="'.$y.'" stroke="#1a2b22" stroke-width="2.1"/>';
    }
}

function manyMark(array &$erd, int $x, int $y, string $toward): void
{
    // toward = arah ke entitas
    if ($toward === 'left') {
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + 16).'" y2="'.($y - 9).'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + 16).'" y2="'.$y.'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + 16).'" y2="'.($y + 9).'" stroke="#1a2b22" stroke-width="1.6"/>';
    } elseif ($toward === 'right') {
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x - 16).'" y2="'.($y - 9).'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x - 16).'" y2="'.$y.'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x - 16).'" y2="'.($y + 9).'" stroke="#1a2b22" stroke-width="1.6"/>';
    } elseif ($toward === 'up') {
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x - 9).'" y2="'.($y + 16).'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.$x.'" y2="'.($y + 16).'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + 9).'" y2="'.($y + 16).'" stroke="#1a2b22" stroke-width="1.6"/>';
    } else {
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x - 9).'" y2="'.($y - 16).'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.$x.'" y2="'.($y - 16).'" stroke="#1a2b22" stroke-width="1.6"/>';
        $erd[] = '<line x1="'.$x.'" y1="'.$y.'" x2="'.($x + 9).'" y2="'.($y - 16).'" stroke="#1a2b22" stroke-width="1.6"/>';
    }
}

$users = entityBox(50, 190, 290, 'users', [
    ['PK', 'id'],
    ['', 'nama'],
    ['UK', 'email'],
    ['', 'password'],
    ['', 'role'],
    ['', 'no_telepon'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#1f4d36');

$lapangan = entityBox(50, 470, 290, 'lapangan', [
    ['PK', 'id_lapangan'],
    ['', 'nama_lapangan'],
    ['', 'jenis_lapangan'],
    ['', 'harga_per_jam'],
    ['', 'lokasi'],
    ['', 'fasilitas'],
    ['', 'deskripsi'],
    ['', 'foto'],
    ['', 'status'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#b45309');

$jadwal = entityBox(420, 470, 270, 'jadwal', [
    ['PK', 'id_jadwal'],
    ['FK', 'id_lapangan'],
    ['', 'tanggal'],
    ['', 'jam_mulai'],
    ['', 'jam_selesai'],
    ['', 'status'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#b45309');

$booking = entityBox(780, 530, 310, 'booking', [
    ['PK', 'id_booking'],
    ['UK', 'kode_booking'],
    ['FK', 'id_user'],
    ['FK', 'id_lapangan'],
    ['FK', 'id_jadwal (slot awal)'],
    ['', 'tanggal_booking'],
    ['', 'batas_bayar_dp'],
    ['', 'total_harga'],
    ['', 'jumlah_dp'],
    ['', 'sisa_bayar'],
    ['', 'status_booking'],
    ['', 'created_at'],
    ['', 'updated_at'],
]);

$bj = entityBox(1180, 190, 270, 'booking_jadwal', [
    ['PK', 'id'],
    ['FK', 'id_booking'],
    ['FK', 'id_jadwal'],
    ['UK', 'id_booking + id_jadwal'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#0f766e');

$bayar = entityBox(1180, 560, 300, 'pembayaran', [
    ['PK', 'id_pembayaran'],
    ['FK', 'id_booking'],
    ['', 'jenis'],
    ['', 'metode_pembayaran'],
    ['', 'jumlah'],
    ['', 'tanggal_pembayaran'],
    ['', 'bukti_pembayaran'],
    ['', 'status_pembayaran'],
    ['', 'alasan_tolak'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#9f1239');

$pc = entityBox(50, 900, 290, 'percakapan', [
    ['PK', 'id'],
    ['FK', 'id_user'],
    ['UK', 'id_user'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#0e7490');

$pesan = entityBox(420, 900, 310, 'pesan', [
    ['PK', 'id'],
    ['FK', 'id_percakapan'],
    ['FK', 'id_pengirim'],
    ['', 'isi'],
    ['', 'dibaca_pada'],
    ['', 'created_at'],
    ['', 'updated_at'],
], '#0e7490');

foreach ([$users, $lapangan, $jadwal, $booking, $bj, $bayar, $pc, $pesan] as $b) {
    $erd = array_merge($erd, $b['svg']);
}

// users 1 -- 0..* booking
$erd[] = path([
    [$users['right'], $users['cy']],
    [740, $users['cy']],
    [740, $booking['top']],
    [$booking['cx'], $booking['top']],
]);
oneMark($erd, $users['right'] + 8, $users['cy'], 'h');
manyMark($erd, $booking['cx'], $booking['top'], 'down');
$erd[] = lab($users['right'] + 16, $users['cy'] - 10, '1', 'start');
$erd[] = lab($booking['cx'] + 12, $booking['top'] - 10, '0..*', 'start');
$erd[] = nameRel(540, $users['cy'] - 10, 'membuat');

// users 1 -- 1 percakapan : koridor kiri, TIDAK lewat lapangan
$erd[] = path([
    [$users['left'], $users['cy'] + 30],
    [22, $users['cy'] + 30],
    [22, $pc['cy']],
    [$pc['left'], $pc['cy']],
]);
oneMark($erd, $users['left'] - 8, $users['cy'] + 30, 'h');
oneMark($erd, $pc['left'] - 8, $pc['cy'], 'h');
$erd[] = lab($users['left'] - 18, $users['cy'] + 22, '1', 'end');
$erd[] = lab($pc['left'] - 18, $pc['cy'] - 10, '1', 'end');
$erd[] = nameRel(22, ($users['bot'] + $pc['top']) / 2, 'memiliki');

// lapangan 1 -- 0..* jadwal
$erd[] = path([[$lapangan['right'], $lapangan['cy']], [$jadwal['left'], $jadwal['cy']]]);
oneMark($erd, $lapangan['right'] + 8, $lapangan['cy'], 'h');
manyMark($erd, $jadwal['left'], $jadwal['cy'], 'right');
$erd[] = lab($lapangan['right'] + 16, $lapangan['cy'] - 10, '1', 'start');
$erd[] = lab($jadwal['left'] - 16, $jadwal['cy'] - 10, '0..*', 'end');
$erd[] = nameRel(($lapangan['right'] + $jadwal['left']) / 2, $lapangan['cy'] - 12, 'memiliki');

// lapangan 1 -- 0..* booking : bawah jadwal
$erd[] = path([
    [$lapangan['cx'], $lapangan['bot']],
    [$lapangan['cx'], 820],
    [$booking['cx'] - 40, 820],
    [$booking['cx'] - 40, $booking['bot']],
]);
oneMark($erd, $lapangan['cx'], $lapangan['bot'] + 8, 'v');
manyMark($erd, $booking['cx'] - 40, $booking['bot'], 'up');
$erd[] = lab($lapangan['cx'] + 10, $lapangan['bot'] + 16, '1', 'start');
$erd[] = lab($booking['cx'] - 28, $booking['bot'] + 16, '0..*', 'start');
$erd[] = nameRel(480, 812, 'dipesan');

// jadwal 1 -- 0..* booking (slot awal)
$erd[] = path([[$jadwal['right'], $jadwal['cy'] - 30], [$booking['left'], $jadwal['cy'] - 30]]);
oneMark($erd, $jadwal['right'] + 8, $jadwal['cy'] - 30, 'h');
manyMark($erd, $booking['left'], $jadwal['cy'] - 30, 'right');
$erd[] = lab($jadwal['right'] + 16, $jadwal['cy'] - 40, '1', 'start');
$erd[] = lab($booking['left'] - 16, $jadwal['cy'] - 40, '0..*', 'end');
$erd[] = nameRel(($jadwal['right'] + $booking['left']) / 2, $jadwal['cy'] - 42, 'slot awal');

// booking 1 -- 1..* booking_jadwal
$erd[] = path([
    [$booking['right'], $booking['top'] + 36],
    [1140, $booking['top'] + 36],
    [1140, $bj['cy']],
    [$bj['left'], $bj['cy']],
]);
oneMark($erd, $booking['right'] + 8, $booking['top'] + 36, 'h');
manyMark($erd, $bj['left'], $bj['cy'], 'right');
$erd[] = lab($booking['right'] + 16, $booking['top'] + 26, '1', 'start');
$erd[] = lab($bj['left'] - 16, $bj['cy'] - 10, '1..*', 'end');
$erd[] = nameRel(1140, $bj['cy'] - 18, 'berisi');

// jadwal 1 -- 0..* booking_jadwal : koridor y=400, di atas booking
$erd[] = path([
    [$jadwal['cx'], $jadwal['top']],
    [$jadwal['cx'], 400],
    [$bj['cx'], 400],
    [$bj['cx'], $bj['bot']],
]);
oneMark($erd, $jadwal['cx'], $jadwal['top'] - 8, 'v');
manyMark($erd, $bj['cx'], $bj['bot'], 'up');
$erd[] = lab($jadwal['cx'] + 10, $jadwal['top'] - 12, '1', 'start');
$erd[] = lab($bj['cx'] + 10, $bj['bot'] + 16, '0..*', 'start');
$erd[] = nameRel(900, 392, 'slot multi-jam');

// booking 1 -- 0..* pembayaran
$erd[] = path([[$booking['right'], $bayar['cy']], [$bayar['left'], $bayar['cy']]]);
oneMark($erd, $booking['right'] + 8, $bayar['cy'], 'h');
manyMark($erd, $bayar['left'], $bayar['cy'], 'right');
$erd[] = lab($booking['right'] + 16, $bayar['cy'] - 10, '1', 'start');
$erd[] = lab($bayar['left'] - 16, $bayar['cy'] - 10, '0..*', 'end');
$erd[] = nameRel(($booking['right'] + $bayar['left']) / 2, $bayar['cy'] - 12, 'dibayar');

// percakapan 1 -- 0..* pesan
$erd[] = path([[$pc['right'], $pc['cy']], [$pesan['left'], $pesan['cy']]]);
oneMark($erd, $pc['right'] + 8, $pc['cy'], 'h');
manyMark($erd, $pesan['left'], $pesan['cy'], 'right');
$erd[] = lab($pc['right'] + 16, $pc['cy'] - 10, '1', 'start');
$erd[] = lab($pesan['left'] - 16, $pesan['cy'] - 10, '0..*', 'end');
$erd[] = nameRel(($pc['right'] + $pesan['left']) / 2, $pc['cy'] - 12, 'berisi');

// users 1 -- 0..* pesan (pengirim) : koridor kanan, tidak menembus booking
$erd[] = path([
    [$pesan['right'], $pesan['cy'] + 24],
    [1728, $pesan['cy'] + 24],
    [1728, $users['cy'] + 50],
    [$users['right'], $users['cy'] + 50],
]);
oneMark($erd, $users['right'] + 8, $users['cy'] + 50, 'h');
manyMark($erd, $pesan['right'], $pesan['cy'] + 24, 'left');
$erd[] = lab($users['right'] + 16, $users['cy'] + 40, '1', 'start');
$erd[] = lab($pesan['right'] + 16, $pesan['cy'] + 14, '0..*', 'start');
$erd[] = nameRel(1728, 700, 'mengirim');

$erd[] = '<text x="880" y="1248" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" fill="#5d6f66">Many-to-many Booking ↔ Jadwal dipecah lewat tabel booking_jadwal. Kolom booking.id_jadwal hanya menyimpan slot pertama.</text>';
$erd[] = '</svg>';
file_put_contents($outDir.'/erd.svg', implode("\n", $erd));
echo "OK erd.svg\n";
