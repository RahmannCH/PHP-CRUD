# PHP-CRUD

Aplikasi PHP dan MySQL sederhana untuk latihan CRUD dan login, konteksnya pendaftaran calon siswa. Repo ini arsip belajar, bukan aplikasi produksi untuk data siswa asli.

## Status keamanan

Pada 26 Desember 2026 file `datalogin.sql` dibersihkan: dump lama yang memuat baris data pengguna dikeluarkan dari branch utama dan diganti skema tabel saja tanpa data. Password akun yang pernah ada di dump lama harus dianggap terekspos dan tidak boleh dipakai ulang di layanan mana pun. Menghapus data dari branch utama tidak menghapus riwayat Git lama, jadi pemilik repo masih perlu memutuskan apakah riwayat akan dibersihkan, repo dibuat private, atau repo diarsipkan.

Perbaikan yang sudah masuk:

- `datalogin.sql` hanya berisi `CREATE TABLE`, tanpa `INSERT` data pengguna.
- Kolom `password` diperlebar menjadi `varchar(255)` agar muat hash password.
- Registrasi menyimpan `password_hash()`, login memeriksa dengan `password_verify()`.
- Akun lama di database lokal yang passwordnya masih plaintext dimigrasikan menjadi hash saat login berhasil berikutnya.
- Query login dan registrasi memakai prepared statement.
- `config.php` membaca `DB_HOST`, `DB_USER`, `DB_PASS`, dan `DB_NAME` dari environment variable. Defaultnya hanya untuk pengembangan lokal dan bukan kredensial produksi. Lihat `config.example.php`.

Batasan yang masih ada:

- CRUD calon siswa di file proses lain belum semuanya memakai prepared statement, jadi jangan dipakai untuk data nyata sebelum diaudit dan diperbaiki.
- Beberapa halaman meng-include folder `Layout/` yang tidak ada di repo, jadi halaman itu belum tentu jalan apa adanya.
- Tabel `calon_siswa` dipakai kode, tetapi skemanya tidak ada di repo ini.
- Belum ada proteksi CSRF, rate limit login, dan verifikasi email.

## Cara menjalankan lokal

1. Jalankan Apache dan MySQL lokal, misalnya XAMPP.
2. Buat database, lalu import `datalogin.sql`.
3. Atur environment variable bila nama database atau kredensial lokal berbeda dari default `config.php`.
4. Buka `login.php` atau `regis.php` lewat server lokal.

Jangan mengisi aplikasi ini dengan data siswa, email, atau password asli selama batasan di atas belum dibereskan.
