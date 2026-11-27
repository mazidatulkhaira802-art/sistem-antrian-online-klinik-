SISTEM ANTRIAN ONLINE KLINIK SEHAT
=================================

CARA INSTALASI DI XAMPP
1. Extract folder klinik_antrian_online ke:
   C:\xampp\htdocs\
2. Jalankan XAMPP Control Panel.
3. Klik Start pada Apache dan MySQL.
4. Buka http://localhost/phpmyadmin
5. Pilih tab Import, pilih file database.sql dari folder project, lalu klik Import/Go.
   (Alternatif: buka database.sql, salin seluruh SQL, lalu jalankan di tab SQL.)
6. Buka http://localhost/klinik_antrian_online/setup.php untuk membuat akun admin.
7. Login admin:
   Email: admin@klinik.com
   Password: admin123
8. Setelah setup berhasil, hapus file setup.php demi keamanan.
9. Buka http://localhost/klinik_antrian_online/

CARA MENGGUNAKAN
- Pasien: registrasi, login, pilih Pendaftaran Antrian, pilih poli dan dokter.
- Pasien dapat melihat nomor dan status di menu Status Antrian.
- Admin: login menggunakan akun admin, lalu buka Dashboard Admin.
- Admin dapat mengubah status antrian, melihat data pasien, menambah dokter, dan mencetak laporan.

CATATAN
- Ini adalah versi awal untuk pembelajaran/proyek kuliah.
- Nomor antrian dibuat berurutan per poli per tanggal. Untuk pemakaian klinik sungguhan,
  perlu ditambah validasi jadwal dokter, transaksi database untuk mencegah nomor ganda,
  keamanan lanjutan, dan aturan operasional klinik.
- Jika nama folder di htdocs berbeda, sesuaikan URL localhost.
