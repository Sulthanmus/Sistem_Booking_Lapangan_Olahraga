<?php

function esc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

$W = 1600;
$H = 980;
$svg = [];
$svg[] = '<?xml version="1.0" encoding="UTF-8"?>';
$svg[] = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$W.'" height="'.$H.'" viewBox="0 0 '.$W.' '.$H.'">';
$svg[] = '<rect width="100%" height="100%" fill="#ffffff"/>';
$svg[] = '<defs>
  <marker id="arrow" markerWidth="11" markerHeight="8" refX="10" refY="4" orient="auto">
    <path d="M0,0 L11,4 L0,8 Z" fill="#1a2b22"/>
  </marker>
</defs>';

$svg[] = '<text x="800" y="36" text-anchor="middle" font-family="Segoe UI, Arial" font-size="22" font-weight="700" fill="#15241c">Gambar 2.1 Arsitektur Umum Sistem</text>';
$svg[] = '<text x="800" y="58" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" fill="#5d6f66">Sistem Booking Lapangan Olahraga · arsitektur client-server</text>';

// legend
$svg[] = '<rect x="40" y="74" width="1520" height="70" rx="8" fill="#f4f7f5" stroke="#c5d4cb"/>';
$svg[] = '<text x="58" y="96" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#1f7a4d">LEGENDA</text>';
$svg[] = '<rect x="58" y="106" width="28" height="22" rx="4" fill="#eef8f1" stroke="#1f7a4d"/>';
$svg[] = '<text x="94" y="122" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Sisi klien</text>';
$svg[] = '<rect x="190" y="106" width="28" height="22" rx="4" fill="#eef3f8" stroke="#2f5d8a"/>';
$svg[] = '<text x="226" y="122" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Sisi server</text>';
$svg[] = '<rect x="330" y="106" width="28" height="22" rx="4" fill="#fff7ed" stroke="#b45309"/>';
$svg[] = '<text x="366" y="122" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Penyimpanan data</text>';
$svg[] = '<line x1="530" y1="117" x2="590" y2="117" stroke="#1a2b22" stroke-width="2" marker-end="url(#arrow)"/>';
$svg[] = '<text x="600" y="122" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Alur permintaan / data</text>';
$svg[] = '<text x="820" y="122" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Panah bolak-balik = request dari browser dan response halaman web</text>';

function box(int $x, int $y, int $w, int $h, string $title, array $lines, string $fill, string $stroke): string
{
    $out = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="10" fill="'.$fill.'" stroke="'.$stroke.'" stroke-width="2"/>';
    $out .= '<text x="'.($x + $w / 2).'" y="'.($y + 28).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="15" font-weight="700" fill="#15241c">'.esc($title).'</text>';
    foreach ($lines as $i => $ln) {
        $out .= '<text x="'.($x + $w / 2).'" y="'.($y + 52 + $i * 18).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">'.esc($ln).'</text>';
    }

    return $out;
}

function actor(int $x, int $y, string $name): string
{
    return '<g transform="translate('.$x.','.$y.')">
      <circle cx="0" cy="-28" r="12" fill="none" stroke="#15241c" stroke-width="2"/>
      <line x1="0" y1="-16" x2="0" y2="16" stroke="#15241c" stroke-width="2"/>
      <line x1="-16" y1="-2" x2="16" y2="-2" stroke="#15241c" stroke-width="2"/>
      <line x1="0" y1="16" x2="-12" y2="36" stroke="#15241c" stroke-width="2"/>
      <line x1="0" y1="16" x2="12" y2="36" stroke="#15241c" stroke-width="2"/>
      <text x="0" y="56" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#15241c">'.esc($name).'</text>
    </g>';
}

// actors
$svg[] = actor(120, 250, 'Pelanggan');
$svg[] = actor(120, 430, 'Admin');
$svg[] = actor(120, 610, 'Pemilik/Pengelola');

// client
$svg[] = box(280, 300, 280, 220, 'Browser (Klien)', [
    'Chrome / Edge / Firefox',
    'Menampilkan halaman web',
    'Form login, booking,',
    'pembayaran, chat, laporan',
    'Mengirim request HTTP',
], '#eef8f1', '#1f7a4d');

// server
$svg[] = '<rect x="680" y="190" width="420" height="520" rx="12" fill="#f8fbfe" stroke="#2f5d8a" stroke-width="2"/>';
$svg[] = '<text x="890" y="220" text-anchor="middle" font-family="Segoe UI, Arial" font-size="16" font-weight="700" fill="#2f5d8a">Web Server + Laravel (MVC)</text>';
$svg[] = '<text x="890" y="242" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#5d6f66">Apache / Nginx · PHP 8.2 · Laravel 12</text>';

$svg[] = box(710, 270, 360, 90, 'Routes + Middleware', [
    'Cek login, role, dan CSRF',
    'Mengarahkan request ke controller',
], '#eef3f8', '#2f5d8a');

$svg[] = box(710, 380, 360, 100, 'Controller', [
    'Memproses booking, pembayaran,',
    'chat, kelola data, dan laporan',
], '#eef3f8', '#2f5d8a');

$svg[] = box(710, 500, 170, 90, 'Model', [
    'Eloquent ORM',
    'Akses data',
], '#eef3f8', '#2f5d8a');

$svg[] = box(900, 500, 170, 90, 'View', [
    'Blade template',
    'Tampilan HTML',
], '#eef3f8', '#2f5d8a');

$svg[] = box(710, 610, 360, 74, 'Storage', [
    'Foto lapangan & bukti pembayaran',
], '#eef3f8', '#2f5d8a');

// database
$svg[] = '<ellipse cx="1320" cy="300" rx="150" ry="28" fill="#fff7ed" stroke="#b45309" stroke-width="2"/>';
$svg[] = '<rect x="1170" y="300" width="300" height="250" fill="#fff7ed" stroke="none"/>';
$svg[] = '<line x1="1170" y1="300" x2="1170" y2="550" stroke="#b45309" stroke-width="2"/>';
$svg[] = '<line x1="1470" y1="300" x2="1470" y2="550" stroke="#b45309" stroke-width="2"/>';
$svg[] = '<ellipse cx="1320" cy="550" rx="150" ry="28" fill="#ffedd5" stroke="#b45309" stroke-width="2"/>';
$svg[] = '<ellipse cx="1320" cy="300" rx="150" ry="28" fill="#fff7ed" stroke="#b45309" stroke-width="2"/>';
$svg[] = '<text x="1320" y="360" text-anchor="middle" font-family="Segoe UI, Arial" font-size="16" font-weight="700" fill="#9a3412">MySQL</text>';
$svg[] = '<text x="1320" y="386" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Basis data sistem</text>';
foreach (['users, lapangan, jadwal', 'booking, booking_jadwal', 'pembayaran', 'percakapan, pesan'] as $i => $t) {
    $svg[] = '<text x="1320" y="'.(418 + $i * 22).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">'.esc($t).'</text>';
}

// outside payment
$svg[] = box(1170, 640, 300, 110, 'Pembayaran di luar sistem', [
    'Transfer bank / QRIS',
    'Pelanggan unggah bukti',
    'Admin memverifikasi di sistem',
], '#fff5f5', '#b42318');

// arrows actors -> browser
$svg[] = '<line x1="150" y1="250" x2="278" y2="360" stroke="#1a2b22" stroke-width="2" marker-end="url(#arrow)"/>';
$svg[] = '<line x1="150" y1="430" x2="278" y2="410" stroke="#1a2b22" stroke-width="2" marker-end="url(#arrow)"/>';
$svg[] = '<line x1="150" y1="610" x2="278" y2="470" stroke="#1a2b22" stroke-width="2" marker-end="url(#arrow)"/>';

// browser <-> laravel
$svg[] = '<line x1="560" y1="390" x2="678" y2="390" stroke="#1a2b22" stroke-width="2.2" marker-end="url(#arrow)"/>';
$svg[] = '<line x1="678" y1="430" x2="560" y2="430" stroke="#1a2b22" stroke-width="2.2" marker-end="url(#arrow)"/>';
$svg[] = '<text x="619" y="378" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#1f4d36">HTTP request</text>';
$svg[] = '<text x="619" y="452" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#1f4d36">HTML response</text>';

// internal mvc arrows
$svg[] = '<line x1="890" y1="360" x2="890" y2="378" stroke="#1a2b22" stroke-width="1.8" marker-end="url(#arrow)"/>';
$svg[] = '<line x1="820" y1="480" x2="795" y2="498" stroke="#1a2b22" stroke-width="1.8" marker-end="url(#arrow)"/>';
$svg[] = '<line x1="960" y1="480" x2="985" y2="498" stroke="#1a2b22" stroke-width="1.8" marker-end="url(#arrow)"/>';

// model -> mysql, lewat sisi kanan kotak Laravel agar tidak menembus View
$svg[] = '<line x1="1100" y1="430" x2="1168" y2="430" stroke="#1a2b22" stroke-width="2.2" marker-end="url(#arrow)"/>';
$svg[] = '<text x="1134" y="418" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#1f4d36">SQL</text>';

// flow steps
$svg[] = '<rect x="40" y="800" width="1520" height="140" rx="10" fill="#f8faf9" stroke="#c5d4cb"/>';
$svg[] = '<text x="58" y="826" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#1f7a4d">ALUR SINGKAT</text>';
$steps = [
    '1. Pengguna membuka sistem lewat browser.',
    '2. Browser mengirim request ke web server Laravel.',
    '3. Laravel mengecek login/role, lalu controller memproses fitur.',
    '4. Model membaca atau menyimpan data di MySQL.',
    '5. View Blade menyusun halaman, lalu dikirim kembali ke browser.',
    '6. Bukti bayar dan foto lapangan disimpan di storage server.',
];
foreach ($steps as $i => $t) {
    $col = $i < 3 ? 58 : 820;
    $row = $i < 3 ? $i : $i - 3;
    $svg[] = '<text x="'.$col.'" y="'.(856 + $row * 24).'" font-family="Segoe UI, Arial" font-size="13" fill="#15241c">'.esc($t).'</text>';
}

$svg[] = '</svg>';

file_put_contents(__DIR__.'/arsitektur-umum.svg', implode("\n", $svg));
echo "OK arsitektur-umum.svg\n";
