# Aspirasi Sekolah

Aplikasi aspirasi sarana sekolah dengan antarmuka HTML, CSS, dan JavaScript, serta PHP untuk autentikasi sesi dan koneksi MySQL.

## Fitur

- Formulir pengaduan dengan kategori, lokasi, dan uraian.
- Riwayat laporan siswa, termasuk status dan umpan balik.
- Halaman siswa untuk mengirim dan memantau laporan.
- Halaman admin terpisah untuk mencari laporan, memfilter status, dan memperbarui penanganan.
- Pendaftaran akun siswa dan login berbasis MySQL dengan password hash, pembatasan halaman berdasarkan peran, dan logout.
- Sidebar yang dapat diciutkan serta upload/hapus foto profil untuk siswa dan admin.
- Penyimpanan data prototipe menggunakan `localStorage` di browser.

## Menjalankan aplikasi

1. Pasang dan jalankan Apache serta MySQL melalui XAMPP. Aplikasi memerlukan PHP dengan ekstensi `PDO_MYSQL`; jangan buka file PHP langsung dari browser.
2. Letakkan folder proyek ini di dalam direktori `htdocs`.
3. Impor [`database.sql`](./database.sql) melalui phpMyAdmin atau MySQL.
4. Jika tabel `users` sudah ada dari versi sebelumnya, cek dulu apakah kolom `foto_profil` sudah tersedia. Jika belum, pilih database aplikasi di phpMyAdmin lalu jalankan [`database-profile-migration.sql`](./database-profile-migration.sql) satu kali.
5. Secara default aplikasi memakai database `pengaduan_sarana_sekolah`, host `localhost`, user MySQL `root`, dan password kosong (konfigurasi default XAMPP). Untuk hosting, atur environment variable `ASPIRASI_DB_HOST`, `ASPIRASI_DB_NAME`, `ASPIRASI_DB_USER`, dan `ASPIRASI_DB_PASS`, atau salin `config.example.php` menjadi `config.local.php` lalu isi kredensial MySQL dari panel hosting. Jika hosting memberikan port database, isi `ASPIRASI_DB_PORT` atau nilai `port` dalam file konfigurasi. `config.local.php` sengaja tidak disertakan Git; buat file tersebut langsung di server saat deploy melalui Git. Jangan gunakan akun root di hosting, dan jangan unggah atau bagikan file konfigurasi ke repositori.
6. Pastikan Apache/PHP dapat menulis ke folder proyek agar foto profil dapat disimpan di `uploads/profiles/`.
7. Buat akun pertama dari Command Prompt di folder proyek, misalnya `php create_user.php admin "Admin Sekolah" admin`. Masukkan kata sandi saat diminta. Tambahkan akun siswa dengan peran `siswa` dan NIS opsional; kata sandi disimpan sebagai hash.
8. Buka `http://localhost/aspirasi-sekolah/`; pengguna yang belum masuk akan diarahkan ke halaman login. Akun admin akan masuk ke `admin.php`, akun siswa ke `index.php`.

Halaman pendaftaran tersedia di `register.php`. Pendaftaran publik hanya membuat akun siswa; akun admin harus dibuat administrator lewat Command Prompt menggunakan `create_user.php`. Sesi memakai cookie HttpOnly/SameSite, token CSRF, query prepared statement, dan `password_hash`/`password_verify`.

Untuk deployment, buat database dan user MySQL dari panel hosting, berikan user akses ke database tersebut, lalu impor `database.sql` ke database itu. Pastikan konfigurasi aplikasi memakai host, nama database, username, dan password yang ditampilkan oleh hosting; nilai default XAMPP tidak berlaku di hosting publik.

## Halaman aplikasi

Halaman siswa ada di `index.php`, sedangkan halaman admin ada di `admin.php`. Keduanya dilindungi sesi dan peran akun.

Login sudah menggunakan MySQL, tetapi data aspirasi pada antarmuka masih berupa prototipe `localStorage`. Data laporan belum disimpan atau diambil dari tabel MySQL.

Foto profil maksimal 2 MB dan menerima JPG, PNG, atau WebP. Preferensi sidebar diciutkan disimpan secara lokal di browser.

Logo, favicon, dan foto gedung untuk latar halaman autentikasi tersedia di folder `assets/` dan dimuat menggunakan path relatif agar ikut tampil saat folder proyek di-deploy.

## Alur aplikasi

Rincian aktor, proses, dan aturan akses prototipe dijelaskan di [`workflow.md`](./workflow.md).
