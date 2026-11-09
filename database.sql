CREATE DATABASE IF NOT EXISTS pengaduan_sarana_sekolah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pengaduan_sarana_sekolah;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(120) NOT NULL,
  nis VARCHAR(30) NULL,
  role ENUM('siswa', 'admin') NOT NULL DEFAULT 'siswa',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_nis (nis)
) ENGINE=InnoDB;

CREATE TABLE categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_nama (nama)
) ENGINE=InnoDB;

INSERT INTO categories (nama) VALUES
  ('Bangunan dan ruangan'),
  ('Meja dan kursi'),
  ('Kebersihan'),
  ('Listrik'),
  ('Air dan sanitasi'),
  ('Lainnya');

CREATE TABLE aspirasi (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(150) NOT NULL,
  deskripsi TEXT NOT NULL,
  lokasi VARCHAR(150) NULL,
  -- Update this and the status history together in one transaction.
  status ENUM('menunggu', 'diproses', 'selesai', 'ditolak')
    NOT NULL DEFAULT 'menunggu',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_aspirasi_student_created (student_id, created_at),
  KEY idx_aspirasi_category_created (category_id, created_at),
  KEY idx_aspirasi_status_created (status, created_at),
  CONSTRAINT fk_aspirasi_student
    FOREIGN KEY (student_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_aspirasi_category
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- On submission, insert the initial 'menunggu' row into this history table
-- in the same transaction that creates the aspirasi row.
CREATE TABLE aspiration_status_history (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  aspiration_id BIGINT UNSIGNED NOT NULL,
  status ENUM('menunggu', 'diproses', 'selesai', 'ditolak') NOT NULL,
  catatan VARCHAR(500) NULL,
  changed_by_user_id BIGINT UNSIGNED NULL,
  changed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_status_history_aspiration_time (aspiration_id, changed_at),
  CONSTRAINT fk_status_history_aspiration
    FOREIGN KEY (aspiration_id) REFERENCES aspirasi (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_status_history_user
    FOREIGN KEY (changed_by_user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE aspiration_feedback (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  aspiration_id BIGINT UNSIGNED NOT NULL,
  admin_id BIGINT UNSIGNED NULL,
  isi_umpan_balik TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_feedback_aspiration_time (aspiration_id, created_at),
  CONSTRAINT fk_feedback_aspiration
    FOREIGN KEY (aspiration_id) REFERENCES aspirasi (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_feedback_admin
    FOREIGN KEY (admin_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;
