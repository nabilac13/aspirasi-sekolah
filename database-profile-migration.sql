USE pengaduan_sarana_sekolah;

ALTER TABLE users
  ADD COLUMN foto_profil VARCHAR(255) NULL AFTER nis;
