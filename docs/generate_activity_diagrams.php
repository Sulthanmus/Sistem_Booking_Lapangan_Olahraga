<?php

/**
 * Generator Activity Diagram UML (swimlane) untuk UC-01 s/d UC-20.
 * Simbol: initial, final, action, decision, guard, control flow (panah).
 */

$dir = __DIR__ . '/activity';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

/**
 * Setiap diagram: daftar node berurutan.
 * type: start | end | action | decision
 * lane: actor | system
 * text: label
 * yes / no: untuk decision — label guard + lompat ke end atau loop note
 * fail: teks alur alternatif (tampil di cabang [tidak])
 */
$diagrams = [
    [
        'uc' => 'UC-01', 'fig' => '3.2', 'title' => 'Registrasi', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka halaman registrasi'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan form registrasi'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Isi data + tekan Daftar'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Data valid &\nemail unik?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan error\nPerbaiki data'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Enkripsi password &\nsimpan akun pelanggan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Notifikasi berhasil\nArahkan ke login'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-02', 'fig' => '3.3', 'title' => 'Login', 'actor' => 'Pengguna',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka halaman login'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan form login'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Isi email & password\n+ tekan Login'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Kredensial\nbenar?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan error\nlogin gagal'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Buat sesi login\n& baca role'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Arahkan ke halaman\nsesuai role'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-03', 'fig' => '3.4', 'title' => 'Lihat Daftar Lapangan', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih menu Lapangan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Ambil lapangan\nberstatus aktif'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Ada data\nlapangan?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\ndata kosong'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan daftar\nlapangan'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Filter jenis\n(opsional)'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan hasil\nsesuai filter'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-04', 'fig' => '3.5', 'title' => 'Lihat Detail Lapangan', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih lapangan\ndari daftar'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Lapangan aktif\n& ditemukan?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Pesan error +\nkembali ke daftar'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Ambil data lengkap\nlapangan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan detail\nlapangan'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tekan Lihat Jadwal\n(opsional)'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Arahkan ke halaman\njadwal'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-05', 'fig' => '3.6', 'title' => 'Lihat Jadwal', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka halaman jadwal\nlapangan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan jadwal\ntanggal default'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih tanggal'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Tanggal valid &\nada jadwal?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\ntanggal/jadwal'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan slot jam +\nstatus tersedia/dibooking'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-06', 'fig' => '3.7', 'title' => 'Buat Booking', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih slot tersedia\n+ Booking'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Jadwal masih\ntersedia?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Kembali ke daftar\njadwal'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Hitung total &\ntampilkan ringkasan'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Konfirmasi booking'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan booking\n(Menunggu Pembayaran)'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Ubah jadwal dibooking\n+ arahkan ke bayar'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-07', 'fig' => '3.8', 'title' => 'Pembayaran DP/Lunas', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih booking + Bayar'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan rincian &\ninfo pembayaran'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih jenis/metode\n+ unggah bukti'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Bukti valid?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\nerror berkas'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tekan Kirim'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan pembayaran\n(Menunggu Verifikasi)'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Update status booking\n+ notifikasi'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-08', 'fig' => '3.9', 'title' => 'Lihat Status Booking', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih menu Status /\nBooking Saya'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Ada booking\naktif?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Pesan kosong +\ntautan lapangan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan daftar +\nstatus booking/bayar'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih detail booking'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan detail &\nriwayat pembayaran'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-09', 'fig' => '3.10', 'title' => 'Lihat Riwayat Booking', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih menu Riwayat\nBooking'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Ada riwayat?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\nriwayat kosong'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan riwayat\nterurut terbaru'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih salah satu\n(opsional)'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan detail\nbooking'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-10', 'fig' => '3.11', 'title' => 'Batalkan Booking', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih booking +\nBatalkan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Bisa dibatalkan?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tetap status lama\n+ pesan error'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan dialog\nkonfirmasi'],
            ['type' => 'decision', 'lane' => 'actor', 'text' => 'Konfirmasi\nbatal?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Batalkan aksi\nstatus tetap'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Ubah status booking\njadi Dibatalkan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Kembalikan jadwal\ntersedia + notifikasi'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-11', 'fig' => '3.12', 'title' => 'Kelola Lapangan', 'actor' => 'Admin',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Kelola Lapangan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan daftar\nlapangan'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tambah / Ubah / Hapus'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan form /\ndialog konfirmasi'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Isi/ubah data + Simpan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Valid & boleh\ndisimpan?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tolak aksi +\npesan error'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan perubahan +\nnotifikasi berhasil'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-12', 'fig' => '3.13', 'title' => 'Kelola Jadwal', 'actor' => 'Admin',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Kelola Jadwal'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan daftar\njadwal'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tambah jadwal\n(lapangan, tgl, jam)'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Jam valid &\ntidak bentrok?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tolak aksi +\npesan error'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan jadwal\nstatus tersedia'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Ubah / Hapus\n(opsional)'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Update/hapus jika\nbelum dibooking'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-13', 'fig' => '3.14', 'title' => 'Kelola Booking', 'actor' => 'Admin',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Kelola Booking'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan seluruh\nbooking'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Filter / pilih booking'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan detail\nbooking'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Ubah status / batalkan\n+ Simpan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Perubahan status\nvalid?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\nerror'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan status; jika\ndibatalkan → jadwal tersedia'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-14', 'fig' => '3.15', 'title' => 'Verifikasi Pembayaran', 'actor' => 'Admin',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Verifikasi\nPembayaran'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Ada yang perlu\ndiverifikasi?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Pesan: tidak ada\npembayaran'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan pembayaran\nmenunggu verifikasi'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih pembayaran\n+ cek bukti'],
            ['type' => 'decision', 'lane' => 'actor', 'text' => 'Terima?', 'yes' => '[terima]', 'no' => '[tolak]', 'fail' => 'Status ditolak +\nbooking menunggu bayar'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Status pembayaran\ndiverifikasi'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Update status booking\n+ notifikasi'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-15', 'fig' => '3.16', 'title' => 'Kelola Pelanggan', 'actor' => 'Admin',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Kelola Pelanggan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan daftar\npelanggan'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Cari / pilih pelanggan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan detail +\nriwayat booking'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Ubah data + Simpan\n/ Hapus'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Data valid &\nboleh dihapus?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Error: duplikat /\nmasih ada booking'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan perubahan\natau hapus data'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-16', 'fig' => '3.17', 'title' => 'Lihat Laporan Booking', 'actor' => 'Pemilik/Pengelola',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Laporan Booking'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan form\nperiode'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih periode +\nTampilkan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Periode valid?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\nperiode invalid'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Ambil data booking\nperiode tersebut'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan tabel +\nringkasan per status'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-17', 'fig' => '3.18', 'title' => 'Lihat Laporan Transaksi', 'actor' => 'Pemilik/Pengelola',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Laporan\nTransaksi'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan form\nperiode'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih periode +\nTampilkan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Periode valid?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\nperiode invalid'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Ambil data pembayaran\nperiode tersebut'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan tabel\ntransaksi'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-18', 'fig' => '3.19', 'title' => 'Lihat Laporan Pendapatan', 'actor' => 'Pemilik/Pengelola',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Laporan\nPendapatan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan form\nperiode'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih periode +\nTampilkan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Periode valid?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Tampilkan pesan\nperiode invalid'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Hitung total dari\npembayaran terverifikasi'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan total +\nrincian (atau Rp0)'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-19', 'fig' => '3.20', 'title' => 'Chat Admin', 'actor' => 'Pelanggan',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka Hubungi Admin\n/ Chat admin'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan chat +\nkontak + riwayat'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tulis pesan sewa\n>4 jam / harian'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tekan Kirim'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Pesan tidak\nkosong?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Peringatan: pesan\ntidak boleh kosong'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan pesan ke\npercakapan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan di thread\n+ notifikasi admin'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
    [
        'uc' => 'UC-20', 'fig' => '3.21', 'title' => 'Balas Pesan Pelanggan', 'actor' => 'Admin',
        'nodes' => [
            ['type' => 'start', 'lane' => 'actor'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Buka menu Pesan'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Ada percakapan?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Pesan: belum ada\npercakapan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan daftar\npercakapan (+ unread)'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Pilih percakapan'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Tampilkan chat &\ntandai dibaca'],
            ['type' => 'action', 'lane' => 'actor', 'text' => 'Tulis balasan + Kirim'],
            ['type' => 'decision', 'lane' => 'system', 'text' => 'Balasan tidak\nkosong?', 'yes' => '[ya]', 'no' => '[tidak]', 'fail' => 'Peringatan balasan\nkosong'],
            ['type' => 'action', 'lane' => 'system', 'text' => 'Simpan balasan +\ntampilkan di thread'],
            ['type' => 'end', 'lane' => 'system'],
        ],
    ],
];

function esc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function multilineText(string $text, float $x, float $y, string $anchor = 'middle', int $size = 11, string $weight = '600', string $fill = '#15241c'): array
{
    // dukung newline asli maupun literal "\n" dari string single-quoted
    $text = str_replace(["\\n", "\r\n", "\r"], "\n", $text);
    $lines = preg_split("/\n/", $text) ?: [''];
    $out = [];
    $start = $y - ((count($lines) - 1) * ($size + 3) / 2) + ($size * 0.35);
    foreach ($lines as $i => $ln) {
        $out[] = '<text x="'.$x.'" y="'.($start + $i * ($size + 3)).'" text-anchor="'.$anchor.'" font-family="Segoe UI, Arial" font-size="'.$size.'" font-weight="'.$weight.'" fill="'.$fill.'">'.esc(trim($ln)).'</text>';
    }

    return $out;
}

function arrowMarker(): string
{
    return '<defs>
  <marker id="arrow" markerWidth="10" markerHeight="8" refX="9" refY="4" orient="auto">
    <path d="M0,0 L10,4 L0,8 Z" fill="#1a2b22"/>
  </marker>
  <marker id="arrowRed" markerWidth="10" markerHeight="8" refX="9" refY="4" orient="auto">
    <path d="M0,0 L10,4 L0,8 Z" fill="#b42318"/>
  </marker>
</defs>';
}

foreach ($diagrams as $d) {
    $nodes = $d['nodes'];
    $rowH = 86;
    $top = 158;
    $n = count($nodes);
    $height = $top + $n * $rowH + 120;
    $width = 1100;

    $ax = 280;   // pusat lane aktor
    $sx = 820;   // pusat lane sistem
    $laneW = 460;
    $laneL = 40;
    $laneR = 580;

    $cx = function (string $lane) use ($ax, $sx) {
        return $lane === 'actor' ? $ax : $sx;
    };

    $svg = [];
    $svg[] = '<?xml version="1.0" encoding="UTF-8"?>';
    $svg[] = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$width.'" height="'.$height.'" viewBox="0 0 '.$width.' '.$height.'">';
    $svg[] = arrowMarker();
    $svg[] = '<rect width="100%" height="100%" fill="#ffffff"/>';

    // judul
    $svg[] = '<text x="'.($width / 2).'" y="26" text-anchor="middle" font-family="Segoe UI, Arial" font-size="17" font-weight="700" fill="#15241c">Gambar '.$d['fig'].' Activity Diagram — '.$d['uc'].' '.esc($d['title']).'</text>';
    $svg[] = '<text x="'.($width / 2).'" y="46" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" fill="#5d6f66">Aktor: '.esc($d['actor']).' · Sistem Booking Lapangan Olahraga</text>';

    // legenda simbol
    $ly = 62;
    $svg[] = '<rect x="40" y="'.$ly.'" width="1020" height="42" rx="6" fill="#f4f7f5" stroke="#c5d4cb"/>';
    $svg[] = '<circle cx="70" cy="'.($ly + 21).'" r="7" fill="#15241c"/>';
    $svg[] = '<text x="84" y="'.($ly + 25).'" font-family="Segoe UI, Arial" font-size="10" fill="#33443b">Initial</text>';
    $svg[] = '<circle cx="150" cy="'.($ly + 21).'" r="8" fill="none" stroke="#15241c" stroke-width="2.5"/>';
    $svg[] = '<circle cx="150" cy="'.($ly + 21).'" r="4.5" fill="#15241c"/>';
    $svg[] = '<text x="166" y="'.($ly + 25).'" font-family="Segoe UI, Arial" font-size="10" fill="#33443b">Final</text>';
    $svg[] = '<rect x="230" y="'.($ly + 10).'" width="70" height="22" rx="8" fill="#eef8f1" stroke="#1f7a4d"/>';
    $svg[] = '<text x="265" y="'.($ly + 25).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="9" fill="#15241c">Action</text>';
    $svg[] = '<polygon points="360,'.($ly + 21).' 375,'.($ly + 8).' 390,'.($ly + 21).' 375,'.($ly + 34).'" fill="#fff8e8" stroke="#b7791f"/>';
    $svg[] = '<text x="400" y="'.($ly + 25).'" font-family="Segoe UI, Arial" font-size="10" fill="#33443b">Decision</text>';
    $svg[] = '<line x1="490" y1="'.($ly + 21).'" x2="545" y2="'.($ly + 21).'" stroke="#1a2b22" stroke-width="1.6" marker-end="url(#arrow)"/>';
    $svg[] = '<text x="555" y="'.($ly + 25).'" font-family="Segoe UI, Arial" font-size="10" fill="#33443b">Control flow</text>';
    $svg[] = '<text x="680" y="'.($ly + 25).'" font-family="Segoe UI, Arial" font-size="10" fill="#33443b">[ya]/[tidak] = guard (cabang keputusan)</text>';
    $svg[] = '<line x1="930" y1="'.($ly + 21).'" x2="980" y2="'.($ly + 21).'" stroke="#b42318" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arrowRed)"/>';
    $svg[] = '<text x="990" y="'.($ly + 25).'" font-family="Segoe UI, Arial" font-size="10" fill="#b42318">alt</text>';

    // swimlanes
    $laneTop = 116;
    $laneH = $height - $laneTop - 28;
    $svg[] = '<rect x="'.$laneL.'" y="'.$laneTop.'" width="'.$laneW.'" height="'.$laneH.'" fill="#fbfdfc" stroke="#1f7a4d" stroke-width="1.6"/>';
    $svg[] = '<rect x="'.$laneR.'" y="'.$laneTop.'" width="'.$laneW.'" height="'.$laneH.'" fill="#fbfcfe" stroke="#2f5d8a" stroke-width="1.6"/>';
    $svg[] = '<rect x="'.$laneL.'" y="'.$laneTop.'" width="'.$laneW.'" height="28" fill="#e7f5ec" stroke="#1f7a4d" stroke-width="1.6"/>';
    $svg[] = '<rect x="'.$laneR.'" y="'.$laneTop.'" width="'.$laneW.'" height="28" fill="#e8eef5" stroke="#2f5d8a" stroke-width="1.6"/>';
    $svg[] = '<text x="'.$ax.'" y="'.($laneTop + 19).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#1f7a4d">'.esc($d['actor']).'</text>';
    $svg[] = '<text x="'.$sx.'" y="'.($laneTop + 19).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#2f5d8a">Sistem</text>';

    // hitung posisi Y tiap node
    $pos = [];
    foreach ($nodes as $i => $node) {
        $pos[$i] = [
            'x' => $cx($node['lane']),
            'y' => $top + $i * $rowH,
            'lane' => $node['lane'],
            'type' => $node['type'],
        ];
    }

    // gambar edges dulu (di bawah shape), kecuali cabang alt
    for ($i = 0; $i < $n - 1; $i++) {
        $from = $pos[$i];
        $to = $pos[$i + 1];
        $x1 = $from['x'];
        $y1 = $from['y'];
        $x2 = $to['x'];
        $y2 = $to['y'];

        // offset keluar dari shape
        $out = 22;
        $inn = 22;
        if ($from['type'] === 'start') {
            $out = 10;
        }
        if ($from['type'] === 'decision') {
            $out = 36;
        }
        if ($to['type'] === 'end') {
            $inn = 14;
        }
        if ($to['type'] === 'decision') {
            $inn = 36;
        }
        if ($to['type'] === 'action') {
            $inn = 28;
        }
        if ($from['type'] === 'action') {
            $out = 28;
        }

        if ($x1 === $x2) {
            $svg[] = '<line x1="'.$x1.'" y1="'.($y1 + $out).'" x2="'.$x2.'" y2="'.($y2 - $inn).'" stroke="#1a2b22" stroke-width="1.6" marker-end="url(#arrow)"/>';
        } else {
            $midY = ($y1 + $y2) / 2;
            $svg[] = '<path d="M '.$x1.' '.($y1 + $out).' L '.$x1.' '.$midY.' L '.$x2.' '.$midY.' L '.$x2.' '.($y2 - $inn).'" fill="none" stroke="#1a2b22" stroke-width="1.6" marker-end="url(#arrow)"/>';
        }

        // guard [ya] pada edge keluar decision (happy path)
        if ($from['type'] === 'decision') {
            $label = $nodes[$i]['yes'] ?? '[ya]';
            $gx = $x1 + ($x1 === $ax ? -48 : 48);
            $svg[] = '<text x="'.$gx.'" y="'.($y1 + $out + 14).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="10" font-weight="700" fill="#1f7a4d">'.esc($label).'</text>';
        }
    }

    // cabang alternatif dari setiap decision
    foreach ($nodes as $i => $node) {
        if ($node['type'] !== 'decision') {
            continue;
        }
        $x = $pos[$i]['x'];
        $y = $pos[$i]['y'];
        $fail = $node['fail'] ?? 'Error';
        $no = $node['no'] ?? '[tidak]';

        // cabang ke sisi luar lane, ke action alt + final kecil
        $side = ($node['lane'] === 'actor') ? -1 : 1;
        $bx = $x + $side * 165;
        $by = $y + 10;
        $ex = $bx;
        $ey = $y + 68;

        $svg[] = '<path d="M '.($x + $side * 58).' '.$y.' L '.($bx - $side * 60).' '.$y.' L '.($bx - $side * 60).' '.$by.'" fill="none" stroke="#b42318" stroke-width="1.7" stroke-dasharray="5 3" marker-end="url(#arrowRed)"/>';
        $svg[] = '<text x="'.($x + $side * 70).'" y="'.($y - 10).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#b42318">'.esc($no).'</text>';

        // action alt box
        $svg[] = '<rect x="'.($bx - 78).'" y="'.($by - 22).'" width="156" height="44" rx="10" fill="#fff5f5" stroke="#b42318" stroke-width="1.5"/>';
        foreach (multilineText($fail, $bx, $by + 2, 'middle', 10, '600', '#7a271a') as $t) {
            $svg[] = $t;
        }

        // ke final alt
        $svg[] = '<line x1="'.$bx.'" y1="'.($by + 22).'" x2="'.$ex.'" y2="'.($ey - 11).'" stroke="#b42318" stroke-width="1.5" stroke-dasharray="5 3" marker-end="url(#arrowRed)"/>';
        $svg[] = '<circle cx="'.$ex.'" cy="'.$ey.'" r="10" fill="none" stroke="#b42318" stroke-width="2.4"/>';
        $svg[] = '<circle cx="'.$ex.'" cy="'.$ey.'" r="5" fill="#b42318"/>';
    }

    // gambar nodes
    foreach ($nodes as $i => $node) {
        $x = $pos[$i]['x'];
        $y = $pos[$i]['y'];

        if ($node['type'] === 'start') {
            $svg[] = '<circle cx="'.$x.'" cy="'.$y.'" r="10" fill="#15241c"/>';
            $svg[] = '<text x="'.$x.'" y="'.($y - 16).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="9" fill="#5d6f66">start</text>';
        } elseif ($node['type'] === 'end') {
            $svg[] = '<circle cx="'.$x.'" cy="'.$y.'" r="12" fill="none" stroke="#15241c" stroke-width="3"/>';
            $svg[] = '<circle cx="'.$x.'" cy="'.$y.'" r="6.5" fill="#15241c"/>';
            $svg[] = '<text x="'.$x.'" y="'.($y + 28).'" text-anchor="middle" font-family="Segoe UI, Arial" font-size="9" fill="#5d6f66">end</text>';
        } elseif ($node['type'] === 'decision') {
            // diamond lebih besar agar teks & simbol jelas
            $svg[] = '<polygon points="'.$x.','.($y - 34).' '.($x + 58).','.$y.' '.$x.','.($y + 34).' '.($x - 58).','.$y.'" fill="#fff8e8" stroke="#b7791f" stroke-width="2.2"/>';
            foreach (multilineText($node['text'], $x, $y + 1, 'middle', 11, '700', '#7b4f12') as $t) {
                $svg[] = $t;
            }
        } else { // action
            $fill = $node['lane'] === 'actor' ? '#eef8f1' : '#eef3f8';
            $stroke = $node['lane'] === 'actor' ? '#1f7a4d' : '#2f5d8a';
            $svg[] = '<rect x="'.($x - 115).'" y="'.($y - 26).'" width="230" height="52" rx="14" fill="'.$fill.'" stroke="'.$stroke.'" stroke-width="1.8"/>';
            foreach (multilineText($node['text'], $x, $y + 1, 'middle', 12, '600', '#15241c') as $t) {
                $svg[] = $t;
            }
        }
    }

    $svg[] = '</svg>';

    $file = sprintf('%s/%s_%s.svg', $dir, $d['uc'], preg_replace('/[^A-Za-z0-9]+/', '_', $d['title']));
    file_put_contents($file, implode("\n", $svg));
    echo 'OK '.$file.PHP_EOL;
}

echo 'DONE '.$dir.PHP_EOL;
