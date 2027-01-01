# -*- coding: utf-8 -*-
from docx import Document
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_LINE_SPACING
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

OUT = r"E:\Tugas Kuliah\Impal\Sistem_Booking_Lapangan\DUPL_Sistem_Booking_Lapangan_Olahraga.docx"


def set_run_font(run, size=11, bold=False, italic=False, name="Times New Roman"):
    run.font.name = name
    run._element.rPr.rFonts.set(qn("w:eastAsia"), name)
    run.font.size = Pt(size)
    run.bold = bold
    run.italic = italic


def shade(cell, color):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), color)
    shd.set(qn("w:val"), "clear")
    tcPr.append(shd)


def set_cell_border(cell):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    tcBorders = OxmlElement("w:tcBorders")
    for edge in ("top", "left", "bottom", "right"):
        el = OxmlElement(f"w:{edge}")
        el.set(qn("w:val"), "single")
        el.set(qn("w:sz"), "4")
        el.set(qn("w:color"), "444444")
        tcBorders.append(el)
    tcPr.append(tcBorders)


def cell_text(cell, text, bold=False, size=10, center=False):
    cell.text = ""
    p = cell.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER if center else WD_ALIGN_PARAGRAPH.LEFT
    p.paragraph_format.space_after = Pt(0)
    p.paragraph_format.space_before = Pt(0)
    run = p.add_run(text)
    set_run_font(run, size=size, bold=bold)
    set_cell_border(cell)
    cell.vertical_alignment = 1


def add_p(doc, text, size=11, bold=False, italic=False, align="left", space_after=6, space_before=0):
    p = doc.add_paragraph()
    p.alignment = {
        "left": WD_ALIGN_PARAGRAPH.LEFT,
        "center": WD_ALIGN_PARAGRAPH.CENTER,
        "justify": WD_ALIGN_PARAGRAPH.JUSTIFY,
    }[align]
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.line_spacing = 1.15
    run = p.add_run(text)
    set_run_font(run, size=size, bold=bold, italic=italic)
    return p


def add_h(doc, text, level=1):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(12 if level == 1 else 8)
    p.paragraph_format.space_after = Pt(4)
    run = p.add_run(text)
    set_run_font(run, size=14 if level == 1 else 12, bold=True)
    return p


def add_bullets(doc, items):
    for item in items:
        p = doc.add_paragraph()
        p.paragraph_format.left_indent = Cm(0.75)
        p.paragraph_format.space_after = Pt(2)
        run = p.add_run("• " + item)
        set_run_font(run, size=11)


def add_table(doc, headers, rows, col_widths=None):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = True
    for i, h in enumerate(headers):
        cell_text(table.rows[0].cells[i], h, bold=True, size=9, center=True)
        shade(table.rows[0].cells[i], "E8E8E8")
    for r_i, row in enumerate(rows):
        for c_i, val in enumerate(row):
            cell_text(table.rows[r_i + 1].cells[c_i], val, size=9)
    doc.add_paragraph().paragraph_format.space_after = Pt(4)
    return table


def page_break(doc):
    doc.add_page_break()


doc = Document()
for section in doc.sections:
    section.top_margin = Cm(2)
    section.bottom_margin = Cm(2)
    section.left_margin = Cm(2.2)
    section.right_margin = Cm(2.2)
    section.page_width = Cm(21.0)
    section.page_height = Cm(29.7)

# COVER
add_p(doc, "DOKUMEN UJI PERANGKAT LUNAK", size=16, bold=True, align="center", space_before=36)
add_p(doc, "Sistem Booking Lapangan Olahraga", size=18, bold=True, align="center")
add_p(doc, "untuk:", align="center", space_before=8)
add_p(doc, "Pengguna Umum / Pengelola Lapangan", size=12, bold=True, align="center")
add_p(doc, "Dipersiapkan oleh:", align="center", space_before=18)
for nama in [
    "Sulthan Musyaffa Putra Sadarisman — 103012400232",
    "Aurel Betran Attala — 103012400292",
    "Muhammad Miqdad Aditya — 103012400351",
    "Aditya Putra Pratama — 103012400403",
]:
    add_p(doc, nama, align="center", space_after=2)
add_p(doc, "Prodi S1 Informatika — Universitas Telkom", align="center", space_before=10)

add_table(
    doc,
    ["Institusi", "Nomor Dokumen", "Halaman"],
    [["Prodi S1 Informatika\nUniversitas Telkom", "DUPL-013", "1"]],
)
add_table(
    doc,
    ["Revisi", "Tanggal"],
    [["00", "27 Desember 2026"]],
)
add_p(
    doc,
    "Catatan: dokumen ini masih draf yang dapat diubah. Kolom Pengamatan dan Kesimpulan diisi setelah pengujian dijalankan.",
    size=10,
    italic=True,
    align="center",
    space_before=12,
)

page_break(doc)

add_h(doc, "Daftar Isi", 1)
toc = [
    "1 Pendahuluan",
    "    1.1 Tujuan Pembuatan Dokumen",
    "    1.2 Ruang Lingkup Pengujian",
    "    1.3 Referensi",
    "    1.4 Overview Sistem & Fitur Utama",
    "    1.5 Overview Pengujian",
    "        1.5.1 Perangkat Keras Pengujian",
    "        1.5.2 Sumber Daya Manusia",
    "        1.5.3 Perangkat Lunak Pengujian",
    "        1.5.4 Material Pengujian",
    "        1.5.5 Strategi dan Metode Pengujian",
    "        1.5.6 Jadwal Pengujian",
    "2 Pelaksanaan Pengujian",
    "    2.1 Pengujian Unit",
    "        2.1.1 Pengujian White Box Method",
    "        2.1.2 Pengujian Class dengan PHPUnit",
    "    2.2 Pengujian Integrasi",
    "    2.3 User Acceptance Test",
    "    2.4 Summary Pengujian yang Masih Gagal",
    "3 Lampiran",
]
for line in toc:
    add_p(doc, line, space_after=1)

page_break(doc)

add_h(doc, "1 Pendahuluan", 1)
add_h(doc, "1.1 Tujuan Pembuatan Dokumen", 2)
add_p(
    doc,
    "Dokumen Uji Perangkat Lunak ini disusun sebagai acuan dalam melaksanakan pengujian terhadap Sistem Booking Lapangan Olahraga. Tujuan dokumen ini adalah:",
    align="justify",
)
add_bullets(
    doc,
    [
        "Memastikan seluruh fitur dan fungsi aplikasi berjalan sesuai dengan Spesifikasi SKPL dan DPPL.",
        "Menyediakan rencana, skenario, dan data pengujian yang terstruktur untuk setiap use case.",
        "Menjadi acuan bagi tim pengembang, tim penguji, dan pihak terkait dalam proses validasi dan verifikasi perangkat lunak.",
        "Mendokumentasikan hasil pengujian sebagai dasar penerimaan sistem oleh pemangku kepentingan.",
    ],
)

add_h(doc, "1.2 Ruang Lingkup Pengujian", 2)
add_p(doc, "Pengujian mencakup seluruh kebutuhan fungsional RF-01 sampai RF-20 yang didefinisikan dalam SKPL, meliputi:", align="justify")
add_bullets(
    doc,
    [
        "Autentikasi: registrasi, login, logout, dan pembatasan hak akses berdasarkan role.",
        "Pelanggan: melihat daftar dan detail lapangan, melihat jadwal, membuat booking, membayar DP/lunas, melihat status dan riwayat, membatalkan booking, serta chat admin.",
        "Admin: mengelola lapangan, jadwal, booking, dan pelanggan, memverifikasi atau menolak pembayaran, serta membalas pesan pelanggan.",
        "Pemilik/pengelola: melihat laporan booking, laporan transaksi, dan laporan pendapatan.",
        "Aturan bisnis: DP 30%, batas bayar DP 2 jam, booking mandiri maksimal 4 jam, dan sewa lebih dari 4 jam atau harian melalui chat admin.",
    ],
)

add_h(doc, "1.3 Referensi", 2)
add_bullets(
    doc,
    [
        "Spesifikasi Kebutuhan Perangkat Lunak (SKPL) Sistem Booking Lapangan Olahraga.",
        "Dokumen Perancangan Perangkat Lunak (DPPL) Sistem Booking Lapangan Olahraga.",
        "Template Dokumen Uji Perangkat Lunak Prodi Informatika Universitas Telkom.",
    ],
)

add_h(doc, "1.4 Overview Sistem & Fitur Utama", 2)
add_p(
    doc,
    "Sistem Booking Lapangan Olahraga adalah aplikasi web yang membantu pelanggan memesan lapangan olahraga dan membantu pengelola mengatur operasional. Sistem memakai arsitektur client-server. Pengguna mengakses sistem melalui browser. Permintaan diproses oleh aplikasi Laravel 12 dengan pola Model-View-Controller, dan data disimpan pada basis data MySQL.",
    align="justify",
)
add_p(
    doc,
    "Pelanggan memilih slot jadwal, membayar DP 30%, lalu mengunggah bukti pembayaran. Admin memverifikasi bukti tersebut. Sisa pembayaran dapat dilunasi kemudian. Booking mandiri dibatasi maksimal 4 jam. Untuk sewa lebih dari 4 jam atau sewa harian, pelanggan menghubungi admin melalui fitur chat. Pembayaran transfer bank, e-wallet, atau QRIS dilakukan di luar sistem.",
    align="justify",
)

add_h(doc, "1.5 Overview Pengujian", 2)
add_h(doc, "1.5.1 Perangkat Keras Pengujian", 2)
add_p(doc, "Pengujian dilakukan menggunakan perangkat keras berikut:")
add_bullets(
    doc,
    [
        "Komputer/laptop untuk pengembangan dan pengujian.",
        "RAM minimal 8 GB.",
        "Prosesor Intel Core i5 atau setara.",
    ],
)

add_h(doc, "1.5.2 Sumber Daya Manusia", 2)
add_p(doc, "Tim pengujian Sistem Booking Lapangan Olahraga:")
add_table(
    doc,
    ["Nama", "NIM", "Peran"],
    [
        ["Sulthan Musyaffa Putra Sadarisman", "103012400232", "Penguji registrasi, login, lapangan, dan booking"],
        ["Aurel Betran Attala", "103012400292", "Penguji pembayaran, status, riwayat, dan batal booking"],
        ["Muhammad Miqdad Aditya", "103012400351", "Penguji kelola lapangan, jadwal, booking, verifikasi, dan pelanggan"],
        ["Aditya Putra Pratama", "103012400403", "Penguji laporan pemilik dan chat"],
    ],
)

add_h(doc, "1.5.3 Perangkat Lunak Pengujian", 2)
add_bullets(
    doc,
    [
        "PHP 8.2 dan Laravel 12: menjalankan aplikasi.",
        "MySQL pada XAMPP/Laragon: basis data pengujian.",
        "Browser Google Chrome atau Microsoft Edge: pengujian antarmuka.",
        "PHPUnit: pengujian class/unit.",
        "Visual Studio Code dan terminal Artisan: eksekusi aplikasi dan migrasi.",
    ],
)

add_h(doc, "1.5.4 Material Pengujian", 2)
add_p(doc, "Modul yang diuji meliputi 20 use case berikut:")
materials = [
    "DUPL-01 Registrasi",
    "DUPL-02 Login",
    "DUPL-03 Lihat Daftar Lapangan",
    "DUPL-04 Lihat Detail Lapangan",
    "DUPL-05 Lihat Jadwal",
    "DUPL-06 Buat Booking",
    "DUPL-07 Pembayaran DP/Lunas",
    "DUPL-08 Lihat Status Booking",
    "DUPL-09 Lihat Riwayat Booking",
    "DUPL-10 Batalkan Booking",
    "DUPL-11 Kelola Lapangan",
    "DUPL-12 Kelola Jadwal",
    "DUPL-13 Kelola Booking",
    "DUPL-14 Verifikasi Pembayaran",
    "DUPL-15 Kelola Pelanggan",
    "DUPL-16 Lihat Laporan Booking",
    "DUPL-17 Lihat Laporan Transaksi",
    "DUPL-18 Lihat Laporan Pendapatan",
    "DUPL-19 Chat Admin",
    "DUPL-20 Balas Pesan Pelanggan",
]
add_bullets(doc, materials)

add_h(doc, "1.5.5 Strategi dan Metode Pengujian", 2)
add_p(doc, "Pengujian menggunakan tiga lapis pendekatan:", align="justify")
add_bullets(
    doc,
    [
        "Black-box testing (integration testing): menguji setiap use case berdasarkan alur utama dan alur alternatif, tanpa melihat kode internal. Fokus pada input, output, dan perilaku sistem.",
        "White-box testing (unit testing): menguji method kritis BookingService::validasiSlot() melalui flowgraph, cyclomatic complexity, dan path uji. Perhitungan DP diuji sebagai class dengan PHPUnit.",
        "User Acceptance Test (UAT): pengujian penerimaan memakai akun pelanggan, admin, dan pemilik untuk memastikan sistem sesuai kebutuhan pengguna.",
    ],
)

add_h(doc, "1.5.6 Jadwal Pengujian", 2)
add_table(
    doc,
    ["Use Case", "PIC", "Jadwal Pengujian"],
    [
        ["DUPL-01 s.d. DUPL-05", "Sulthan Musyaffa Putra Sadarisman", "28 Desember 2026"],
        ["DUPL-06 s.d. DUPL-10", "Aurel Betran Attala", "28 Desember 2026"],
        ["DUPL-11 s.d. DUPL-15", "Muhammad Miqdad Aditya", "29 Desember 2026"],
        ["DUPL-16 s.d. DUPL-20", "Aditya Putra Pratama", "29 Desember 2026"],
        ["White box, PHPUnit, dan UAT", "Tim penguji", "30 Desember 2026"],
    ],
)

page_break(doc)
add_h(doc, "2 Pelaksanaan Pengujian", 1)
add_p(
    doc,
    "Pengujian dilakukan untuk setiap use case menggunakan metode black-box, dilengkapi pengujian unit pada method dan class yang kritis. Kolom pengamatan diisi sesuai hasil yang terlihat saat uji.",
    align="justify",
)

add_h(doc, "2.1 Pengujian Unit", 2)
add_h(doc, "2.1.1 Pengujian White Box Method", 2)
add_p(doc, "Method yang diuji: App\\Services\\BookingService::validasiSlot()", bold=True)
add_p(
    doc,
    "Method ini memvalidasi slot booking multi-jam: jumlah slot, lapangan dan tanggal yang sama, status tersedia, serta jam yang harus berurutan.",
    align="justify",
)
add_p(doc, "Flowgraph ringkas:", bold=True)
flow = (
    "Mulai\n"
    "→ normalisasi id_jadwal[]\n"
    "→ [ids kosong?] Ya → error \"Pilih minimal satu jam.\"\n"
    "→ [jumlah > 4?] Ya → error \"Maksimal 4 jam dalam satu booking.\"\n"
    "→ ambil slot dari basis data\n"
    "→ [jumlah data ≠ jumlah input?] Ya → error \"Ada jadwal yang tidak ditemukan.\"\n"
    "→ untuk tiap slot:\n"
    "     [beda lapangan/tanggal?] → error\n"
    "     [lapangan nonaktif?] → error\n"
    "     [status bukan tersedia?] → error\n"
    "     [sudah punya booking aktif?] → error\n"
    "     [bukan slot pertama dan jam tidak nyambung?] → error\n"
    "→ kembalikan daftar slot\n"
    "Selesai"
)
p = doc.add_paragraph()
run = p.add_run(flow)
set_run_font(run, size=10, name="Consolas")

add_p(doc, "Cyclomatic complexity", bold=True, space_before=8)
add_p(doc, "Decision node:")
add_bullets(
    doc,
    [
        "D1: id jadwal kosong",
        "D2: jumlah jam lebih dari 4",
        "D3: jadwal tidak ditemukan",
        "D4: lapangan atau tanggal berbeda",
        "D5: lapangan nonaktif",
        "D6: status bukan tersedia",
        "D7: slot sudah punya booking aktif",
        "D8: jam tidak berurutan",
    ],
)
add_p(doc, "V(G) = jumlah decision + 1 = 8 + 1 = 9.")

add_p(doc, "Path yang perlu diuji", bold=True)
add_table(
    doc,
    ["Path", "Jalur", "Hasil diharapkan"],
    [
        ["P1", "1 slot tersedia dan valid", "Validasi lolos, 1 slot dikembalikan"],
        ["P2", "3 jam berurutan dan tersedia", "Validasi lolos, 3 slot dikembalikan"],
        ["P3", "Tidak memilih jam", "Error: Pilih minimal satu jam."],
        ["P4", "Memilih lebih dari 4 jam", "Error: Maksimal 4 jam dalam satu booking."],
        ["P5", "ID jadwal tidak ada", "Error: Ada jadwal yang tidak ditemukan."],
        ["P6", "Slot beda lapangan atau tanggal", "Error: Semua jam harus di lapangan dan tanggal yang sama."],
        ["P7", "Slot sudah dibooking atau tidak tersedia", "Error slot tidak tersedia atau sudah dibooking"],
        ["P8", "Jam tidak berurutan", "Error: Jam yang dipilih harus berurutan."],
        ["P9", "Lapangan nonaktif", "Error: Lapangan tidak aktif."],
    ],
)

add_p(doc, "Data uji", bold=True)
add_table(
    doc,
    ["Path", "Data masukan"],
    [
        ["P1", "id_jadwal = [slot tersedia 08:00–09:00]"],
        ["P2", "id_jadwal = [08:00–09:00, 09:00–10:00, 10:00–11:00]"],
        ["P3", "id_jadwal = []"],
        ["P4", "id_jadwal = 5 slot berurutan"],
        ["P5", "id_jadwal = [99999]"],
        ["P6", "Dua slot dari lapangan atau tanggal berbeda"],
        ["P7", "Slot yang statusnya dibooking"],
        ["P8", "Slot 08:00–09:00 dan 10:00–11:00 tanpa 09:00–10:00"],
        ["P9", "Slot pada lapangan berstatus nonaktif"],
    ],
)

add_p(doc, "Hasil uji path", bold=True)
add_table(
    doc,
    ["Path", "Pengamatan", "Kesimpulan"],
    [[f"P{i}", "", "[ ] Sesuai    [ ] Tidak sesuai"] for i in range(1, 10)],
)

add_h(doc, "2.1.2 Pengujian Class dengan PHPUnit", 2)
add_p(doc, "Class yang diuji: App\\Models\\Booking, method hitungDp().", align="justify")
add_p(doc, "Tabel 2. Pengujian Class Booking", bold=True)
add_table(
    doc,
    ["Class", "Method", "Data masukan", "Yang diharapkan", "Pengamatan", "Kesimpulan"],
    [
        ["Booking", "hitungDp()", "total = 150000", "persen 30; jumlah_dp 45000; sisa_bayar 105000", "", "[ ] diterima\n[ ] ditolak"],
        ["Booking", "hitungDp()", "total = 20000", "persen 30; jumlah_dp 6000; sisa_bayar 14000", "", "[ ] diterima\n[ ] ditolak"],
        ["Booking", "hitungDp()", "total = 0", "jumlah_dp 0; sisa_bayar 0", "", "[ ] diterima\n[ ] ditolak"],
    ],
)
add_p(doc, "Contoh kode PHPUnit:", bold=True)
code = (
    "public function test_hitung_dp_tiga_puluh_persen(): void\n"
    "{\n"
    "    $hasil = \\App\\Models\\Booking::hitungDp(150000);\n"
    "    $this->assertSame(30, $hasil['persen']);\n"
    "    $this->assertSame(45000, $hasil['jumlah_dp']);\n"
    "    $this->assertSame(105000, $hasil['sisa_bayar']);\n"
    "}"
)
p = doc.add_paragraph()
run = p.add_run(code)
set_run_font(run, size=10, name="Consolas")
add_p(doc, "Catatan: file tes PHPUnit khusus belum dijalankan pada draf ini. Hasil diisi setelah tes dieksekusi.", italic=True, size=10)

page_break(doc)
add_h(doc, "2.2 Pengujian Integrasi", 2)
add_p(
    doc,
    "Setiap use case diuji dengan data normal dan data salah. Kolom pengamatan dan kesimpulan dikosongkan agar dapat diisi setelah pengujian.",
    align="justify",
)

cases = [
    (
        "2.2.1 Pengujian DUPL-01 Registrasi",
        [
            ["Nama, email baru, nomor telepon, password dan konfirmasi valid, tekan Daftar", "Akun pelanggan tersimpan dan pengguna masuk ke daftar lapangan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Email yang sudah terdaftar", "Sistem menolak dan menampilkan pesan email sudah digunakan", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Password dan konfirmasi tidak sama", "Sistem menampilkan pesan konfirmasi password tidak sesuai", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Kolom wajib dikosongkan", "Sistem menampilkan validasi kolom wajib diisi", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.2 Pengujian DUPL-02 Login",
        [
            ["Email: andi@email.com, Password: password", "Login berhasil, masuk dashboard pelanggan", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Login admin dan pemilik dengan akun yang sesuai", "Pengguna diarahkan ke halaman sesuai role", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Email atau password salah", "Sistem menampilkan \"Email atau password salah.\"", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Email dan password kosong", "Sistem menampilkan validasi kolom wajib diisi", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Pelanggan membuka /admin", "Akses ditolak oleh middleware role", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.3 Pengujian DUPL-03 Lihat Daftar Lapangan",
        [
            ["Pelanggan membuka menu Lapangan", "Daftar lapangan aktif tampil beserta jenis, lokasi, dan harga", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Filter jenis lapangan, misalnya Futsal", "Hanya lapangan sesuai filter yang tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Lapangan berstatus nonaktif", "Lapangan nonaktif tidak tampil pada daftar pelanggan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.4 Pengujian DUPL-04 Lihat Detail Lapangan",
        [
            ["Pelanggan memilih salah satu lapangan", "Deskripsi, fasilitas, harga, dan jadwal lapangan tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Membuka lapangan nonaktif atau ID tidak ada", "Sistem menampilkan halaman tidak ditemukan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.5 Pengujian DUPL-05 Lihat Jadwal",
        [
            ["Membuka detail lapangan yang memiliki jadwal ke depan", "Tab tanggal dan slot jam tampil. Slot tersedia dapat dipilih, slot dibooking ditandai", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Lapangan tidak memiliki jadwal mulai hari ini", "Sistem menampilkan \"Belum ada jadwal ke depan.\"", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.6 Pengujian DUPL-06 Buat Booking",
        [
            ["Pilih 1 sampai 4 jam berurutan, lalu konfirmasi booking", "Ringkasan, total harga, dan DP 30% tampil. Booking tersimpan dengan status menunggu pembayaran. Slot menjadi dibooking. Batas bayar DP 2 jam", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Memilih lebih dari 4 jam", "Booking mandiri ditolak dan pelanggan diarahkan untuk chat admin", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Memilih jam yang tidak berurutan", "Sistem menampilkan pesan jam harus berurutan", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Memilih slot yang sudah dibooking", "Sistem menolak dan meminta memilih ulang", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Belum login lalu mencoba booking", "Pengguna diarahkan ke halaman login", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.7 Pengujian DUPL-07 Pembayaran DP/Lunas",
        [
            ["Pilih metode transfer bank, e-wallet, atau QRIS, unggah bukti gambar DP", "Instruksi pembayaran tampil. Bukti tersimpan. Status menjadi menunggu verifikasi", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Setelah DP diverifikasi, unggah bukti pelunasan", "Nominal pelunasan sama dengan sisa tagihan. Status menunggu verifikasi", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Kirim pembayaran tanpa bukti", "Sistem menolak karena bukti wajib diunggah", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Unggah file yang bukan gambar", "Sistem menampilkan validasi berkas tidak valid", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Mencoba pelunasan sebelum DP diterima", "Sistem menolak pelunasan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.8 Pengujian DUPL-08 Lihat Status Booking",
        [
            ["Pelanggan membuka Booking Saya", "Daftar booking aktif beserta status booking dan pembayaran tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Membuka detail booking milik pelanggan lain", "Akses ditolak", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.9 Pengujian DUPL-09 Lihat Riwayat Booking",
        [
            ["Pelanggan membuka riwayat booking", "Seluruh booking milik pelanggan tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Pelanggan belum pernah booking", "Sistem menampilkan riwayat kosong", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.10 Pengujian DUPL-10 Batalkan Booking",
        [
            ["Batalkan booking yang masih menunggu pembayaran dan DP belum diterima", "Status menjadi dibatalkan dan slot kembali tersedia", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Membatalkan booking yang DP-nya sudah diverifikasi", "Sistem menolak pembatalan oleh pelanggan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.11 Pengujian DUPL-11 Kelola Lapangan",
        [
            ["Admin menambah lapangan dengan data lengkap", "Data tersimpan dan tampil pada daftar lapangan", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Admin mengubah data lapangan", "Perubahan tersimpan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Menyimpan lapangan dengan kolom wajib kosong", "Sistem menampilkan validasi", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.12 Pengujian DUPL-12 Kelola Jadwal",
        [
            ["Admin menambah jadwal: lapangan, tanggal, jam mulai, jam selesai", "Jadwal tersimpan dengan status tersedia", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Menambah jadwal yang jamnya bentrok", "Sistem menolak dan menampilkan pesan jam bentrok", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Menghapus jadwal yang sudah dibooking", "Sistem menolak penghapusan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.13 Pengujian DUPL-13 Kelola Booking",
        [
            ["Admin membuka daftar booking", "Seluruh booking tampil dan dapat dilihat detailnya", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Admin membatalkan booking aktif", "Status menjadi dibatalkan dan slot dibuka kembali", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Pelanggan membuka menu kelola booking admin", "Akses ditolak", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.14 Pengujian DUPL-14 Verifikasi Pembayaran",
        [
            ["Admin menerima bukti DP yang valid", "Pembayaran diverifikasi. Booking menjadi terkonfirmasi jika masih ada sisa bayar", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Admin menerima bukti pelunasan", "Pembayaran diverifikasi dan booking menjadi lunas", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Admin menolak pembayaran dan mengisi alasan minimal 5 karakter", "Pembayaran ditolak. Jika yang ditolak DP, booking kembali menunggu pembayaran", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Menolak pembayaran tanpa alasan atau alasan terlalu pendek", "Sistem menolak karena alasan wajib diisi", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.15 Pengujian DUPL-15 Kelola Pelanggan",
        [
            ["Admin membuka daftar pelanggan dan memilih salah satu", "Detail pelanggan dan riwayat booking tampil", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Admin mengubah data pelanggan dengan email yang belum dipakai", "Perubahan tersimpan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Mengubah email menjadi email yang sudah dipakai akun lain", "Sistem menolak karena email harus unik", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Menghapus pelanggan yang masih memiliki booking aktif", "Sistem menolak penghapusan", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.16 Pengujian DUPL-16 Lihat Laporan Booking",
        [
            ["Pemilik login, membuka laporan, memilih periode, lalu tampilkan", "Daftar booking dan ringkasan status pada periode tersebut tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Pelanggan membuka /pemilik/laporan", "Akses ditolak", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Periode tidak memiliki booking", "Laporan tampil tanpa data booking", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.17 Pengujian DUPL-17 Lihat Laporan Transaksi",
        [
            ["Pemilik memilih periode yang memiliki pembayaran terverifikasi", "Daftar transaksi terverifikasi tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Periode tidak memiliki transaksi terverifikasi", "Daftar transaksi kosong", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.18 Pengujian DUPL-18 Lihat Laporan Pendapatan",
        [
            ["Pemilik memilih periode yang memiliki pembayaran terverifikasi", "Total pendapatan dan rincian tampil", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Periode tidak memiliki pembayaran terverifikasi", "Total pendapatan Rp0", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.19 Pengujian DUPL-19 Chat Admin",
        [
            ["Pelanggan yang sudah login membuka Hubungi Admin dan mengirim pesan minimal 2 karakter, misalnya pertanyaan sewa harian", "Pesan tersimpan dan tampil pada ruang percakapan. Admin dapat melihat pesan tersebut", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Mengirim pesan kosong atau kurang dari 2 karakter", "Sistem menolak pengiriman", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Belum login lalu membuka chat", "Pengguna diarahkan ke halaman login", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
    (
        "2.2.20 Pengujian DUPL-20 Balas Pesan Pelanggan",
        [
            ["Admin membuka menu Pesan, memilih percakapan, lalu mengirim balasan", "Pesan pelanggan tampil, ditandai dibaca, dan balasan admin tersimpan pada thread yang sama", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
        [
            ["Admin mengirim balasan kosong", "Sistem menolak pengiriman", "", "[ ] Diterima\n[ ] Ditolak"],
            ["Belum ada percakapan dari pelanggan", "Sistem menampilkan daftar percakapan kosong", "", "[ ] Diterima\n[ ] Ditolak"],
        ],
    ),
]

headers = ["Data Masukan", "Yang Diharapkan", "Pengamatan", "Kesimpulan"]
for title, normal, salah in cases:
    add_h(doc, title, 2)
    add_p(doc, "Kasus dan hasil uji (data normal)", bold=True, size=11)
    add_table(doc, headers, normal)
    add_p(doc, "Kasus dan hasil uji (data salah)", bold=True, size=11)
    add_table(doc, headers, salah)

page_break(doc)
add_h(doc, "2.3 User Acceptance Test", 2)
add_p(doc, "USER ACCEPTANCE TEST OLEH: Tim penguji", bold=True)
add_p(doc, "TANGGAL: 30 Desember 2026", bold=True)
add_p(doc, "Tabel UAT", bold=True)
uat_rows = []
for item in materials:
    uat_rows.append([
        item,
        "Black-box testing pada antarmuka pengguna",
        "Fitur berjalan sesuai skenario use case",
        "",
        "",
    ])
add_table(
    doc,
    ["Use Case yang Diuji", "Rencana Pengujian", "Hasil yang Diharapkan", "Hasil Aktual", "Kesimpulan"],
    uat_rows,
)

add_h(doc, "2.4 Summary Pengujian yang Masih Gagal", 2)
add_p(doc, "Bagian ini diisi hanya jika ada butir uji yang gagal. Jika seluruh pengujian lulus, biarkan seperti tabel berikut.")
add_table(
    doc,
    ["Kelas Uji", "Butir Uji", "Kesimpulan Pengujian"],
    [["-", "-", "-"]],
)

add_h(doc, "3 Lampiran", 1)
add_p(doc, "Lampiran yang disiapkan setelah pengujian:", align="justify")
add_bullets(
    doc,
    [
        "Lampiran A. Screenshot hasil pengujian integrasi untuk setiap use case.",
        "Lampiran B. Screenshot hasil PHPUnit untuk method hitungDp(), jika tes class sudah dijalankan.",
        "Lampiran C. Catatan revisi data uji jika ada skenario yang diubah saat pelaksanaan.",
    ],
)
add_p(
    doc,
    "Pengukuran OOMetric tidak dilampirkan pada draf ini karena belum diukur pada kode Laravel sistem ini.",
    italic=True,
    size=10,
)

doc.save(OUT)
print(OUT)
