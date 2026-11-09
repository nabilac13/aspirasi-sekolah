# Workflow Aplikasi Pengaduan Sarana Sekolah

## Aktor

- **Siswa**: mengirim pengaduan sarana sekolah dan memantau status, progres, serta umpan balik.
- **Admin**: meninjau pengaduan, memperbarui status penyelesaian, dan memberikan umpan balik.

## Alur utama

```mermaid
flowchart TD
    A([Mulai]) --> B{Pengguna sudah masuk?}
    B -- Tidak --> C[Masuk ke aplikasi]
    C --> B
    B -- Ya --> D{Peran pengguna}

    D -- Siswa --> E[Form Aspirasi Siswa]
    E --> F[Isi kategori dan uraian pengaduan]
    F --> G{Data valid?}
    G -- Tidak --> H[Tampilkan kesalahan dan minta perbaikan]
    H --> F
    G -- Ya --> I[Simpan pengaduan dengan status Menunggu]
    I --> J[Siswa melihat riwayat dan status pengaduan]
    J --> K[Tampilkan progres dan umpan balik admin]
    K --> Z([Selesai])

    D -- Admin --> L[Daftar seluruh aspirasi]
    L --> M[Filter berdasarkan tanggal/bulan, siswa, atau kategori]
    M --> N[Pilih dan tinjau aspirasi]
    N --> O[Perbarui status penyelesaian]
    O --> P[Tulis umpan balik atau progres]
    P --> Q[Simpan perubahan dan riwayat status]
    Q --> L
```

## Rincian proses

### Siswa — Form dan riwayat aspirasi

1. Siswa masuk ke aplikasi.
2. Siswa membuka **Form Aspirasi Siswa**, memilih kategori, dan mengisi uraian pengaduan.
3. Sistem memvalidasi data wajib. Jika tidak valid, sistem menampilkan kesalahan agar siswa dapat memperbaikinya.
4. Sistem menyimpan aspirasi dengan status awal **Menunggu** dan mencatat waktu pengiriman.
5. Siswa dapat melihat daftar aspirasi miliknya beserta status terkini, progres, dan umpan balik admin.

### Admin — Pengelolaan aspirasi dan umpan balik

1. Admin masuk ke aplikasi dan membuka daftar aspirasi.
2. Admin dapat menyaring daftar berdasarkan tanggal/bulan, siswa, atau kategori.
3. Admin memilih aspirasi untuk meninjau detailnya.
4. Admin memperbarui status sesuai progres penanganan: **Menunggu**, **Diproses**, **Selesai**, atau **Ditolak**.
5. Admin menambahkan umpan balik/progres. Setiap perubahan status dicatat sebagai riwayat.
6. Sistem menyimpan perubahan agar status dan umpan balik terbaru dapat dilihat siswa.

## Aturan data dan akses

- Siswa hanya dapat membuat dan melihat aspirasi miliknya sendiri.
- Admin dapat melihat dan mengelola seluruh aspirasi.
- Setiap perubahan status menyimpan status, waktu perubahan, admin yang mengubah, dan catatan opsional.
- Umpan balik disimpan sebagai entri tersendiri agar pesan terdahulu tetap menjadi bagian dari histori.
