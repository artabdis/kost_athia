# Tagihan sewa

## Membuat tagihan manual

Masuk sebagai admin, lalu pilih **Buat Tagihan** pada bagian **Tagihan Penghuni** di dashboard. Form hanya menawarkan penghuni dengan pembayaran awal `approved` dan booking yang masih memakai status yang dikenal aplikasi (`pending`, `menunggu_verifikasi`, atau `approved`). Booking dianggap memenuhi syarat untuk ditagih bila booking berstatus `approved` atau kamar terkait ditandai `terisi`.

Pilih kamar dari booking yang ditampilkan. Server memeriksa kembali relasi penghuni dan kamar, serta menolak tagihan kedua untuk penghuni, jenis pembayaran, dan periode yang sama.

## Registrasi dan tagihan pertama

Pilihan kamar tamu disimpan di session sampai registrasi selesai. Pembuatan booking dan tagihan pertama berlangsung di dalam transaksi yang sama; tagihan memakai `rooms.harga`, periode bulan berjalan, serta hari jatuh tempo dari `TAGIHAN_DUE_DAY`. Pemeriksaan tagihan berdasarkan penghuni, kamar, jenis pembayaran, dan periode mencegah request booking berulang membuat tagihan yang sama. Setelah registrasi, penghuni diarahkan ke detail `/tagihan/{tagihan}`.

Penghuni mengunggah bukti dari detail tagihan. File harus berupa JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 5 MB. Admin memeriksa dan menyetujui atau menolak bukti melalui bagian **Tagihan Penghuni**. Penolakan menyimpan catatan pada `tagihans.catatan`, tagihan dapat diunggah ulang, dan booking tetap menunggu persetujuan. Persetujuan mengubah status tagihan menjadi `lunas`, menyimpan `tanggal_bayar`, menyetujui booking, dan membuka dashboard dalam satu transaksi.

`users.payment_status` dan `bookings.status` menyimpan status persetujuan penghuni (antara lain `pending` dan `approved`), sedangkan `tagihans.status` menyimpan status pembayaran (`belum_bayar`, `menunggu_verifikasi`, `ditolak`, atau `lunas`). Persetujuan tagihan menyelaraskan kedua status penghuni dalam transaksi yang sama. Kolom bukti legacy `users.payment_proof` dan `payment_note` serta route `/payment` tetap dipertahankan untuk akun lama yang belum memiliki tagihan; pengguna yang sudah memiliki tagihan diarahkan ke detail tagihan.

## Tagihan bulanan otomatis

Command untuk membuat tagihan bulan berjalan:

```powershell
php artisan tagihan:generate-bulanan
```

Command menggunakan harga kamar, periode bahasa Indonesia (misalnya `Oktober 2026`), dan melewati periode yang tagihannya sudah ada, termasuk yang dibuat secara manual. Atur hari jatuh tempo melalui `.env`:

```dotenv
TAGIHAN_DUE_DAY=10
```

Nilainya harus antara 1 dan 28. Setelah mengubah konfigurasi, jalankan `php artisan config:clear` bila konfigurasi aplikasi sebelumnya di-cache.

Laravel Scheduler sudah menjadwalkan command pada tanggal 1 setiap bulan pukul 00:05. Untuk menjalankannya otomatis di Windows/Laragon:

1. Buka **Task Scheduler** Windows dan buat task yang berjalan berulang setiap satu menit.
2. **Program/script**: gunakan `php.exe` Laragon (atau `php` bila direktori PHP Laragon ada di `PATH`).
3. **Add arguments**: `artisan schedule:run`.
4. **Start in**: direktori proyek, misalnya `C:\laragon\www\kost_athia`.
5. Uji dari terminal di direktori proyek dengan `php artisan schedule:run` dan periksa **History** task bila jadwal tidak berjalan.

Jalankan `php artisan schedule:list` untuk memastikan jadwal terdaftar. Command dapat dipanggil langsung untuk menguji pembuatan bulan berjalan.

## Bukti pembayaran dan keterbatasan data hunian

Bukti tagihan tetap berada pada disk privat `local`; admin melihatnya melalui route admin yang dilindungi, sedangkan penghuni hanya dapat membuka detail dan mengunggah bukti untuk tagihan miliknya sendiri. Karena itu `php artisan storage:link` tidak diperlukan untuk bukti tagihan.

Saat ini proyek tidak memiliki tanggal mulai/akhir hunian atau status booking khusus yang secara konsisten menandai penghuni aktif. Booking baru dibuat dengan status `pending`; kamar dapat diubah menjadi `terisi` melalui pengelolaan kamar, dan alur booking mengenali `pending`, `menunggu_verifikasi`, serta `approved`. Status `users.payment_status` menjadi `approved` setelah pembayaran awal disetujui; tagihan bulanan selanjutnya mensyaratkan penghuni disetujui dan booking yang layak. Bila penghuni mempunyai lebih dari satu booking yang memenuhi syarat, command melewatkan tagihannya agar tidak memilih kamar yang salah; admin dapat memeriksa relasinya dan membuat tagihan manual.

## Alur booking kamar

Tombol booking mengirim request `POST` dengan CSRF. Server mengunci record kamar di dalam transaksi, memeriksa kembali status `tersedia` dan booking aktif lain sebelum membuat booking `pending`. Booking aktif mencegah pemesanan penghuni lain, tetapi status kamar tetap `tersedia` sampai admin mengubah hunian menjadi `terisi`; ini menghindari anggapan bahwa booking yang masih menunggu sudah menjadi hunian. Daftar kamar dan detailnya menandai kamar dengan booking aktif sebagai sedang dipesan. Pilihan kamar tamu disimpan sementara di session, lalu diperiksa ulang dan dibuat bersamaan dengan akun saat registrasi. Booking admin dan penghuni mengambil data dari tabel `bookings` dengan relasi `user_id` dan `room_id`.
