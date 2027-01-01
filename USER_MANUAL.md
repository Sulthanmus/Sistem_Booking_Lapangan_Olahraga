# User Manual  
## Sistem Booking Lapangan Olahraga

Dokumen ini menjelaskan cara menggunakan aplikasi web **Booking Lapangan** untuk pelanggan, admin, dan pemilik/pengelola.

---

## 1. Informasi Umum

| Item | Keterangan |
|------|------------|
| Nama sistem | Sistem Booking Lapangan Olahraga |
| Jenis | Aplikasi web (browser) |
| Alamat lokal | `http://127.0.0.1:8000` |
| Bahasa UI | Indonesia |

### 1.1 Jenis Pengguna

| Role | Fungsi utama |
|------|----------------|
| **Pelanggan** | Mencari lapangan, booking jadwal, bayar DP/pelunasan, chat admin |
| **Admin** | Kelola lapangan & jadwal, verifikasi pembayaran, balas pesan, kelola pelanggan |
| **Pemilik** | Melihat laporan booking, transaksi, dan pendapatan |

### 1.2 Akun Demo (password: `password`)

| Email | Role |
|-------|------|
| `andi@email.com` / `siti@email.com` / `doni@email.com` | Pelanggan |
| `admin@booking.com` | Admin |
| `pemilik@booking.com` | Pemilik |

---

## 2. Memulai Aplikasi

1. Pastikan MySQL (Laragon/XAMPP) aktif.
2. Di folder proyek jalankan:
   ```bash
   php artisan serve
   ```
3. Buka browser ke `http://127.0.0.1:8000`.
4. Pilih **Masuk** atau **Daftar** (untuk pelanggan baru).

---

## 3. Panduan Pelanggan

### 3.1 Registrasi & Login

1. Klik **Daftar**, isi nama, email, telepon, dan password.
2. Setelah daftar, login lewat **Masuk**.
3. Setelah login, menu yang muncul: **Lapangan**, **Booking Saya**, **Hubungi Admin**.

### 3.2 Melihat Lapangan & Jadwal

1. Klik **Lapangan**.
2. Pilih lapangan yang diinginkan → buka detail.
3. Di panel **Jadwal Tersedia**:
   - Pilih tanggal (tab di atas).
   - Klik **jam mulai**, lalu **jam akhir** untuk memilih beberapa jam berurutan.
4. Total harga muncul di bawah sesuai jumlah jam.

**Batasan booking mandiri:** maksimal **4 jam** per booking.  
Untuk sewa **lebih dari 4 jam** atau **harian**, gunakan **Hubungi Admin** (lihat 3.6).

### 3.3 Membuat Booking

1. Setelah jam dipilih, klik **Lanjut Booking**.
2. Periksa rincian: lapangan, tanggal, jam, total, DP (30%), sisa.
3. Klik **Buat Booking & Bayar DP**.
4. Sistem menahan slot sementara. Bayar DP dalam **2 jam**, atau booking otomatis dibatalkan dan slot dibuka lagi.

### 3.4 Pembayaran DP

1. Di halaman pembayaran, pilih metode:
   - **Transfer Bank** → salin nomor rekening yang ditampilkan.
   - **E-Wallet** → kirim ke nomor yang ditampilkan.
   - **QRIS** → scan kode QR yang ditampilkan.
2. Transfer **tepat nominal DP**, lalu unggah **bukti pembayaran** (gambar).
3. Klik **Kirim Bukti DP**.
4. Status menjadi **Menunggu Verifikasi**.

Jika bukti ditolak admin, alasan penolakan akan muncul. Unggah ulang bukti yang benar.

### 3.5 Status Booking & Pelunasan

Buka **Booking Saya** atau detail booking.

| Status | Artinya |
|--------|---------|
| Menunggu DP | Belum bayar / perlu unggah ulang DP |
| Menunggu Verifikasi | Bukti menunggu dicek admin |
| DP Diterima (Belum Lunas) | DP OK; sisa bisa dilunasi |
| Lunas | DP + pelunasan sudah diverifikasi |
| Dibatalkan | Booking batal; slot dibuka lagi |

**Pelunasan:** setelah DP diterima, klik **Bayar Pelunasan**, bayar sisa, unggah bukti, tunggu verifikasi admin.

**Pembatalan oleh pelanggan:** hanya sebelum DP diverifikasi (status Menunggu DP / Menunggu Verifikasi DP).

### 3.6 Hubungi Admin (sewa panjang / harian)

1. Klik **Hubungi Admin**, atau tombol **Chat admin** di detail lapangan.
2. Isi pesan (contoh: tanggal, lapangan, durasi/harian).
3. Kirim. Admin membalas di percakapan yang sama.
4. Contact person juga ditampilkan (telepon / WhatsApp) untuk kontak cepat; riwayat resmi tetap di chat sistem.

---

## 4. Panduan Admin

Login dengan `admin@booking.com`.

### 4.1 Dashboard

Ringkasan data dan booking terbaru.

### 4.2 Kelola Lapangan

Menu **Lapangan**:
- Tambah / ubah / hapus lapangan.
- Isi nama, jenis, harga per jam, lokasi, fasilitas, deskripsi, foto, status (aktif/nonaktif).

### 4.3 Kelola Jadwal

Menu **Jadwal**:
- Tambah slot tanggal + jam untuk lapangan.
- Sistem menolak jam yang bentrok di lapangan & tanggal yang sama.
- Jadwal yang sudah dibooking tidak boleh dihapus / diubah jadi tersedia tanpa membatalkan booking.

### 4.4 Kelola Booking

Menu **Booking**:
- Pantau semua booking pelanggan.
- Admin dapat **membatalkan** booking aktif untuk membuka slot kembali.

### 4.5 Verifikasi Pembayaran

Menu **Pembayaran**:
1. Lihat jenis (**DP** / **Pelunasan**), nominal, dan bukti.
2. **Verifikasi** jika bukti valid.
3. **Tolak** jika palsu/salah — wajib isi **alasan tolak**.

Efek:
- DP diverifikasi → booking **terkonfirmasi** (slot terkunci).
- Pelunasan diverifikasi → booking **lunas**.
- Ditolak → pelanggan harus unggah ulang sesuai jenis pembayaran.

### 4.6 Kelola Pelanggan

Menu **Pelanggan**: lihat, ubah, atau hapus data pelanggan.  
Jika pelanggan dihapus, booking aktifnya dibatalkan dan slot dibuka.

### 4.7 Pesan / Chat

Menu **Pesan**:
1. Lihat daftar percakapan (ada badge jika ada pesan belum dibaca).
2. Buka percakapan → baca permintaan sewa panjang/harian.
3. Ketik balasan → **Kirim balasan**.

---

## 5. Panduan Pemilik / Pengelola

Login dengan `pemilik@booking.com`.

1. Buka menu **Laporan**.
2. Pilih periode tanggal (**dari** – **sampai**).
3. Lihat ringkasan:
   - Laporan booking (per status)
   - Laporan transaksi (pembayaran diverifikasi)
   - Laporan pendapatan
   - Ringkasan per lapangan

---

## 6. Alur Singkat End-to-End

```
Pelanggan daftar/login
        ↓
Pilih lapangan & jam (maks. 4 jam)
        ↓
Buat booking → bayar DP + unggah bukti
        ↓
Admin verifikasi DP
        ↓
(opsional) Pelanggan bayar pelunasan → admin verifikasi → Lunas
```

Sewa > 4 jam / harian:

```
Pelanggan → Hubungi Admin (chat)
        ↓
Admin balas & atur secara manual
```

---

## 7. Informasi Pembayaran & Kontak

### Rekening / metode (default demo)

| Metode | Detail |
|--------|--------|
| Transfer Bank | BCA `1234567890` a.n. Booking Lapangan Olahraga |
| E-Wallet | DANA/GoPay/OVO `081234567890` |
| QRIS | Scan gambar QRIS di halaman bayar |

DP default: **30%** dari total.  
Batas bayar DP: **2 jam** setelah booking dibuat.

### Contact person admin

| Field | Nilai |
|-------|--------|
| Nama | Rina Amelia |
| Telepon | 081234567890 |

(Data bisa diubah di `config/kontak.php` dan `config/pembayaran.php`.)

---

## 8. Tips & Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Tidak bisa login | Pastikan email/password benar; coba akun demo di atas |
| Slot tidak muncul | Admin belum buat jadwal, atau tanggal sudah lewat / slot sudah dibooking |
| Tidak bisa pilih > 4 jam | Gunakan **Hubungi Admin** untuk sewa panjang/harian |
| Booking hilang sendiri | Lewat batas 2 jam tanpa DP diverifikasi → auto batal |
| Bukti ditolak | Baca alasan tolak, unggah bukti yang sesuai nominal & metode |
| Foto/bukti tidak tampil | Jalankan `php artisan storage:link` |
| Error database | Pastikan MySQL nyala dan database `db_booking_lapangan` sudah di-migrate |

---

## 9. Keamanan Singkat

- Password disimpan ter-hash.
- Setiap role hanya mengakses menu sesuai haknya.
- Bukti pembayaran dicek manual oleh admin (bukan otomatis).
- Upload bukti hanya menerima file gambar dengan batas ukuran.

---

*Dokumen ini mengikuti perilaku aplikasi Sistem Booking Lapangan Olahraga versi pengembangan tugas Impal.*
