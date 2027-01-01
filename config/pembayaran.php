<?php

return [
    // Persentase DP wajib saat booking (sisanya pelunasan)
    'dp_persen' => 30,

    // Batas waktu bayar DP sejak booking dibuat (jam). Lewat = auto batal + slot dibuka lagi.
    'batas_bayar_dp_jam' => 2,

    // Maksimal jam yang bisa dibooking sendiri. Lebih dari ini / sewa harian lewat chat admin.
    'max_jam_booking' => 4,

    'transfer_bank' => [
        'bank' => 'BCA',
        'nomor_rekening' => '1234567890',
        'atas_nama' => 'Booking Lapangan Olahraga',
    ],
    'e_wallet' => [
        'jenis' => 'DANA / GoPay / OVO',
        'nomor' => '081234567890',
        'atas_nama' => 'Booking Lapangan',
    ],
    'qris' => [
        'merchant' => 'Booking Lapangan Olahraga',
        'gambar' => 'images/qris-demo.svg',
        'catatan' => 'Scan QRIS di bawah, lalu unggah bukti transfer/pembayaran.',
    ],
];
