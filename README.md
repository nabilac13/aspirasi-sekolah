# Aspirasi Sekolah

Aplikasi prototipe untuk menyampaikan pengaduan sarana sekolah dan memantau tindak lanjutnya. Antarmuka dibuat dengan React, sementara halaman disajikan melalui PHP.

## Fitur

- Formulir pengaduan dengan kategori, lokasi, dan uraian.
- Riwayat laporan siswa, termasuk status dan umpan balik.
- Mode admin untuk mencari laporan, memfilter status, dan memperbarui penanganan.
- Penyimpanan data prototipe menggunakan `localStorage` di browser.

## Menjalankan aplikasi

1. Pasang dan jalankan Apache melalui XAMPP.
2. Letakkan folder proyek ini di dalam direktori `htdocs`.
3. Buka `http://localhost/web_pengaduan_sekolah/` di browser.

PHP digunakan untuk menyajikan halaman. React 18, Babel, dan font DM Sans/Manrope dimuat dari CDN, sehingga koneksi internet diperlukan saat membuka aplikasi. Gaya antarmuka menggunakan CSS di `index.php`.

## Mode penggunaan

Gunakan pilihan **Mode siswa** dan **Mode admin** di bagian atas untuk melihat alur masing-masing. Keduanya adalah mode demo, bukan autentikasi pengguna.

Data laporan disimpan di browser pada perangkat yang sedang digunakan. Data tidak disimpan ke MySQL dan tidak dibagikan antar-browser atau perangkat. Skema awal database tersedia di [`database.sql`](./database.sql); skema tersebut belum dihubungkan ke antarmuka prototipe ini.

## Alur aplikasi

Rincian aktor, proses, dan aturan akses prototipe dijelaskan di [`workflow.md`](./workflow.md).
