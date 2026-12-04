-- =====================================================================
-- KosMelati - Skema Basis Data (MySQL 8)
-- Tugas Individu - Perancangan Basis Data
-- Reza Nurfachmi (250702040)
--
-- Urutan eksekusi:
--   1) 01-schema.sql   -> membuat database, tabel, trigger, view
--   2) 02-seed.sql     -> mengisi data contoh
--   3) 03-query.sql    -> query laporan & pengecekan
-- =====================================================================

DROP DATABASE IF EXISTS kosmelati;
CREATE DATABASE kosmelati
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE kosmelati;

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. lokasi : satu kompleks/alamat, menaungi beberapa gedung
-- ---------------------------------------------------------------------
CREATE TABLE lokasi (
  id_lokasi   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lokasi VARCHAR(100) NOT NULL,
  alamat      TEXT         NOT NULL,
  kota        VARCHAR(60)  NOT NULL,
  kode_pos    CHAR(5)      NOT NULL,
  PRIMARY KEY (id_lokasi)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. bangunan : gedung di dalam satu lokasi
-- ---------------------------------------------------------------------
CREATE TABLE bangunan (
  id_bangunan  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_lokasi    INT UNSIGNED NOT NULL,
  nama_gedung  VARCHAR(60)  NOT NULL,
  jumlah_lantai TINYINT UNSIGNED NOT NULL DEFAULT 1,
  keterangan   TEXT NULL,
  PRIMARY KEY (id_bangunan),
  CONSTRAINT uq_bangunan_nama UNIQUE (id_lokasi, nama_gedung),
  CONSTRAINT fk_bangunan_lokasi
    FOREIGN KEY (id_lokasi) REFERENCES lokasi (id_lokasi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. kamar : nomor unik per gedung (bukan per lokasi)
-- ---------------------------------------------------------------------
CREATE TABLE kamar (
  id_kamar    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_bangunan INT UNSIGNED NOT NULL,
  nomor       VARCHAR(10)  NOT NULL,
  tipe        VARCHAR(30)  NOT NULL,
  tarif_sewa  DECIMAL(12,2) NOT NULL,
  status      ENUM('kosong','terisi','maintenance') NOT NULL DEFAULT 'kosong',
  PRIMARY KEY (id_kamar),
  CONSTRAINT uq_kamar_nomor UNIQUE (id_bangunan, nomor),
  CONSTRAINT chk_kamar_tarif CHECK (tarif_sewa >= 0),
  CONSTRAINT fk_kamar_bangunan
    FOREIGN KEY (id_bangunan) REFERENCES bangunan (id_bangunan)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. penyewa
-- ---------------------------------------------------------------------
CREATE TABLE penyewa (
  id_penyewa    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama          VARCHAR(100) NOT NULL,
  no_hp         VARCHAR(20)  NOT NULL,
  email         VARCHAR(120) NULL,
  pekerjaan     VARCHAR(60)  NULL,
  kontak_darurat VARCHAR(120) NULL,
  PRIMARY KEY (id_penyewa),
  CONSTRAINT uq_penyewa_hp UNIQUE (no_hp),
  CONSTRAINT uq_penyewa_email UNIQUE (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. kontrak : relasi kamar-penyewa
--    aktif_kamar adalah generated column untuk menjamin hanya ada
--    SATU kontrak aktif per kamar (partial unique index versi MySQL).
-- ---------------------------------------------------------------------
CREATE TABLE kontrak (
  id_kontrak  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_kamar    INT UNSIGNED NOT NULL,
  id_penyewa  INT UNSIGNED NOT NULL,
  tgl_mulai   DATE         NOT NULL,
  tgl_selesai DATE         NOT NULL,
  deposit     DECIMAL(12,2) NOT NULL DEFAULT 0,
  status      ENUM('aktif','selesai','batal') NOT NULL DEFAULT 'aktif',
  aktif_kamar INT UNSIGNED
    GENERATED ALWAYS AS (CASE WHEN status = 'aktif' THEN id_kamar ELSE NULL END) VIRTUAL,
  -- VIRTUAL (bukan STORED): MySQL tidak mengizinkan STORED generated column
  -- yang bergantung pada kolom dengan ON UPDATE CASCADE.
  PRIMARY KEY (id_kontrak),
  CONSTRAINT uq_kontrak_aktif UNIQUE (aktif_kamar),
  CONSTRAINT chk_kontrak_tanggal CHECK (tgl_selesai > tgl_mulai),
  CONSTRAINT chk_kontrak_deposit CHECK (deposit >= 0),
  CONSTRAINT fk_kontrak_kamar
    FOREIGN KEY (id_kamar) REFERENCES kamar (id_kamar)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_kontrak_penyewa
    FOREIGN KEY (id_penyewa) REFERENCES penyewa (id_penyewa)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. tagihan : satu tagihan per kontrak per periode
--    total dipelihara oleh trigger (lihat sp_refresh_tagihan)
-- ---------------------------------------------------------------------
CREATE TABLE tagihan (
  id_tagihan  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_kontrak  INT UNSIGNED NOT NULL,
  periode     CHAR(7)      NOT NULL,          -- format YYYY-MM
  jatuh_tempo DATE         NOT NULL,
  total       DECIMAL(12,2) NOT NULL DEFAULT 0,
  status      ENUM('belum_bayar','sebagian','lunas') NOT NULL DEFAULT 'belum_bayar',
  PRIMARY KEY (id_tagihan),
  CONSTRAINT uq_tagihan_periode UNIQUE (id_kontrak, periode),
  CONSTRAINT chk_tagihan_periode
    CHECK (periode REGEXP '^[0-9]{4}-(0[1-9]|1[0-2])$'),
  CONSTRAINT chk_tagihan_total CHECK (total >= 0),
  CONSTRAINT fk_tagihan_kontrak
    FOREIGN KEY (id_kontrak) REFERENCES kontrak (id_kontrak)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. komponen_tagihan : rincian biaya (sewa, listrik, air, denda, ...)
-- ---------------------------------------------------------------------
CREATE TABLE komponen_tagihan (
  id_komponen INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_tagihan  INT UNSIGNED NOT NULL,
  jenis       ENUM('sewa','listrik','air','denda','lainnya') NOT NULL,
  nominal     DECIMAL(12,2) NOT NULL,
  keterangan  VARCHAR(150) NULL,
  PRIMARY KEY (id_komponen),
  CONSTRAINT chk_komponen_nominal CHECK (nominal >= 0),
  CONSTRAINT fk_komponen_tagihan
    FOREIGN KEY (id_tagihan) REFERENCES tagihan (id_tagihan)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 8. pembayaran : satu tagihan bisa dibayar lebih dari sekali
-- ---------------------------------------------------------------------
CREATE TABLE pembayaran (
  id_pembayaran INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_tagihan    INT UNSIGNED NOT NULL,
  tgl_bayar     DATE         NOT NULL,
  nominal       DECIMAL(12,2) NOT NULL,
  metode        ENUM('tunai','transfer','qris') NOT NULL,
  bukti         VARCHAR(150) NULL,
  PRIMARY KEY (id_pembayaran),
  CONSTRAINT chk_pembayaran_nominal CHECK (nominal > 0),
  CONSTRAINT fk_pembayaran_tagihan
    FOREIGN KEY (id_tagihan) REFERENCES tagihan (id_tagihan)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Index tambahan untuk query laporan
CREATE INDEX idx_tagihan_status_tempo ON tagihan (status, jatuh_tempo);
CREATE INDEX idx_pembayaran_tanggal   ON pembayaran (tgl_bayar);
CREATE INDEX idx_kontrak_status       ON kontrak (status);

-- ---------------------------------------------------------------------
-- Prosedur: hitung ulang total & status tagihan
-- total = jumlah komponen; status mengikuti nominal yang sudah dibayar
-- ---------------------------------------------------------------------
DELIMITER //

CREATE PROCEDURE sp_refresh_tagihan(IN p_id_tagihan INT UNSIGNED)
BEGIN
  DECLARE v_total DECIMAL(12,2) DEFAULT 0;
  DECLARE v_bayar DECIMAL(12,2) DEFAULT 0;

  SELECT COALESCE(SUM(nominal), 0) INTO v_total
    FROM komponen_tagihan
   WHERE id_tagihan = p_id_tagihan;

  SELECT COALESCE(SUM(nominal), 0) INTO v_bayar
    FROM pembayaran
   WHERE id_tagihan = p_id_tagihan;

  UPDATE tagihan
     SET total  = v_total,
         status = CASE
                    WHEN v_total > 0 AND v_bayar >= v_total THEN 'lunas'
                    WHEN v_bayar > 0 THEN 'sebagian'
                    ELSE 'belum_bayar'
                  END
   WHERE id_tagihan = p_id_tagihan;
END//

-- Trigger komponen_tagihan
CREATE TRIGGER trg_komponen_ai
AFTER INSERT ON komponen_tagihan
FOR EACH ROW
BEGIN
  CALL sp_refresh_tagihan(NEW.id_tagihan);
END//

CREATE TRIGGER trg_komponen_au
AFTER UPDATE ON komponen_tagihan
FOR EACH ROW
BEGIN
  CALL sp_refresh_tagihan(NEW.id_tagihan);
  IF OLD.id_tagihan <> NEW.id_tagihan THEN
    CALL sp_refresh_tagihan(OLD.id_tagihan);
  END IF;
END//

CREATE TRIGGER trg_komponen_ad
AFTER DELETE ON komponen_tagihan
FOR EACH ROW
BEGIN
  CALL sp_refresh_tagihan(OLD.id_tagihan);
END//

-- Trigger pembayaran
CREATE TRIGGER trg_bayar_ai
AFTER INSERT ON pembayaran
FOR EACH ROW
BEGIN
  CALL sp_refresh_tagihan(NEW.id_tagihan);
END//

CREATE TRIGGER trg_bayar_au
AFTER UPDATE ON pembayaran
FOR EACH ROW
BEGIN
  CALL sp_refresh_tagihan(NEW.id_tagihan);
  IF OLD.id_tagihan <> NEW.id_tagihan THEN
    CALL sp_refresh_tagihan(OLD.id_tagihan);
  END IF;
END//

CREATE TRIGGER trg_bayar_ad
AFTER DELETE ON pembayaran
FOR EACH ROW
BEGIN
  CALL sp_refresh_tagihan(OLD.id_tagihan);
END//

DELIMITER ;

-- ---------------------------------------------------------------------
-- View laporan
-- ---------------------------------------------------------------------
CREATE OR REPLACE VIEW v_okupansi_gedung AS
SELECT
  l.id_lokasi,
  l.nama_lokasi,
  b.id_bangunan,
  b.nama_gedung,
  COUNT(k.id_kamar)                                        AS total_kamar,
  SUM(CASE WHEN k.status = 'terisi' THEN 1 ELSE 0 END)     AS kamar_terisi,
  SUM(CASE WHEN k.status = 'kosong' THEN 1 ELSE 0 END)     AS kamar_kosong,
  SUM(CASE WHEN k.status = 'maintenance' THEN 1 ELSE 0 END) AS kamar_maintenance,
  ROUND(100 * SUM(CASE WHEN k.status = 'terisi' THEN 1 ELSE 0 END)
        / NULLIF(COUNT(k.id_kamar), 0), 1)                 AS okupansi_persen
FROM lokasi l
JOIN bangunan b ON b.id_lokasi = l.id_lokasi
LEFT JOIN kamar k ON k.id_bangunan = b.id_bangunan
GROUP BY l.id_lokasi, l.nama_lokasi, b.id_bangunan, b.nama_gedung;

CREATE OR REPLACE VIEW v_tunggakan AS
SELECT
  t.id_tagihan,
  p.nama                                AS penyewa,
  b.nama_gedung,
  k.nomor                               AS kamar,
  t.periode,
  t.jatuh_tempo,
  t.total,
  COALESCE(SUM(py.nominal), 0)          AS dibayar,
  t.total - COALESCE(SUM(py.nominal), 0) AS sisa,
  DATEDIFF(CURDATE(), t.jatuh_tempo)    AS umur_hari
FROM tagihan t
JOIN kontrak c   ON c.id_kontrak = t.id_kontrak
JOIN penyewa p   ON p.id_penyewa = c.id_penyewa
JOIN kamar k     ON k.id_kamar   = c.id_kamar
JOIN bangunan b  ON b.id_bangunan = k.id_bangunan
LEFT JOIN pembayaran py ON py.id_tagihan = t.id_tagihan
WHERE t.status <> 'lunas'
GROUP BY t.id_tagihan, p.nama, b.nama_gedung, k.nomor,
         t.periode, t.jatuh_tempo, t.total
HAVING sisa > 0;

CREATE OR REPLACE VIEW v_pendapatan_bulanan AS
SELECT
  DATE_FORMAT(py.tgl_bayar, '%Y-%m') AS bulan,
  b.nama_gedung,
  COUNT(py.id_pembayaran)             AS jumlah_transaksi,
  SUM(py.nominal)                     AS pendapatan
FROM pembayaran py
JOIN tagihan t  ON t.id_tagihan = py.id_tagihan
JOIN kontrak c  ON c.id_kontrak = t.id_kontrak
JOIN kamar k    ON k.id_kamar   = c.id_kamar
JOIN bangunan b ON b.id_bangunan = k.id_bangunan
GROUP BY DATE_FORMAT(py.tgl_bayar, '%Y-%m'), b.nama_gedung;

-- ---------------------------------------------------------------------
-- 9. pengguna : tabel pendukung autentikasi aplikasi
--    (di luar 8 tabel inti ERD, hanya untuk login & peran)
-- ---------------------------------------------------------------------
CREATE TABLE pengguna (
  id_pengguna   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama          VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('owner','admin') NOT NULL DEFAULT 'admin',
  aktif         TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (id_pengguna),
  CONSTRAINT uq_pengguna_username UNIQUE (username)
) ENGINE=InnoDB;

-- =====================================================================
-- KosMelati - Data Contoh
-- Jalankan setelah 01-schema.sql
-- Data ini sengaja kecil: cukup untuk menguji constraint, trigger,
-- dan query laporan.
-- =====================================================================
USE kosmelati;
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Lokasi & gedung
-- ---------------------------------------------------------------------
INSERT INTO lokasi (id_lokasi, nama_lokasi, alamat, kota, kode_pos) VALUES
  (1, 'Kos Melati', 'Jl. Melati No. 5, Kel. Sukamaju', 'Bandung', '40123');

INSERT INTO bangunan (id_bangunan, id_lokasi, nama_gedung, jumlah_lantai, keterangan) VALUES
  (1, 1, 'Gedung A', 3, 'Gedung utama, semua kamar AC'),
  (2, 1, 'Gedung B', 2, 'Gedung tengah, semua kamar AC'),
  (3, 1, 'Gedung C', 2, 'Gedung belakang, kamar non-AC');

-- ---------------------------------------------------------------------
-- 36 kamar: A 14, B 12, C 10
-- ---------------------------------------------------------------------
INSERT INTO kamar (id_kamar, id_bangunan, nomor, tipe, tarif_sewa, status) VALUES
  -- Gedung A
  (1, 1,'01','AC',900000,'terisi'),
  (2, 1,'02','AC',900000,'kosong'),
  (3, 1,'03','AC',900000,'terisi'),
  (4, 1,'04','AC',900000,'kosong'),
  (5, 1,'05','AC',900000,'kosong'),
  (6, 1,'06','AC',900000,'kosong'),
  (7, 1,'07','AC',900000,'kosong'),
  (8, 1,'08','AC',900000,'kosong'),
  (9, 1,'09','AC',900000,'kosong'),
  (10,1,'10','AC',900000,'kosong'),
  (11,1,'11','AC',900000,'kosong'),
  (12,1,'12','AC',900000,'kosong'),
  (13,1,'13','AC',900000,'kosong'),
  (14,1,'14','AC',900000,'maintenance'),
  -- Gedung B
  (15,2,'01','AC',800000,'kosong'),
  (16,2,'02','AC',800000,'kosong'),
  (17,2,'03','AC',800000,'terisi'),
  (18,2,'04','AC',800000,'kosong'),
  (19,2,'05','AC',800000,'terisi'),
  (20,2,'06','AC',800000,'kosong'),
  (21,2,'07','AC',800000,'terisi'),
  (22,2,'08','AC',800000,'kosong'),
  (23,2,'09','AC',800000,'kosong'),
  (24,2,'10','AC',800000,'kosong'),
  (25,2,'11','AC',800000,'kosong'),
  (26,2,'12','AC',800000,'kosong'),
  -- Gedung C
  (27,3,'01','Non-AC',700000,'kosong'),
  (28,3,'02','Non-AC',700000,'terisi'),
  (29,3,'03','Non-AC',700000,'kosong'),
  (30,3,'04','Non-AC',700000,'kosong'),
  (31,3,'05','Non-AC',700000,'kosong'),
  (32,3,'06','Non-AC',700000,'terisi'),
  (33,3,'07','Non-AC',700000,'kosong'),
  (34,3,'08','Non-AC',700000,'kosong'),
  (35,3,'09','Non-AC',700000,'kosong'),
  (36,3,'10','Non-AC',700000,'kosong');

-- ---------------------------------------------------------------------
-- Penyewa
-- ---------------------------------------------------------------------
INSERT INTO penyewa (id_penyewa, nama, no_hp, email, pekerjaan, kontak_darurat) VALUES
  (1,'Reza Nurfachmi','0812-1111-0001','reza@example.com','Mahasiswa','0812-9999-0001'),
  (2,'Sari Dewi','0813-2222-0002','sari@example.com','Karyawan swasta','0813-9999-0002'),
  (3,'Budi Santoso','0814-3333-0003','budi@example.com','Mahasiswa','0814-9999-0003'),
  (4,'Anisa Putri','0815-4444-0004','anisa@example.com','Guru','0815-9999-0004'),
  (5,'Dimas Pratama','0816-5555-0005','dimas@example.com','Freelancer','0816-9999-0005'),
  (6,'Nadia Rahma','0817-6666-0006','nadia@example.com','Mahasiswa','0817-9999-0006'),
  (7,'Fajar Hidayat','0818-7777-0007','fajar@example.com','Karyawan','0818-9999-0007'),
  (8,'Intan Permata','0819-8888-0008','intan@example.com','Mahasiswa','0819-9999-0008');

-- ---------------------------------------------------------------------
-- Kontrak sewa (8 kontrak; satu aktif per kamar)
-- ---------------------------------------------------------------------
INSERT INTO kontrak (id_kontrak, id_kamar, id_penyewa, tgl_mulai, tgl_selesai, deposit, status) VALUES
  (1, 1, 1,'2026-01-05','2026-12-31',500000,'aktif'),
  (2,17, 2,'2026-01-03','2026-12-31',400000,'aktif'),
  (3,28, 3,'2026-02-01','2027-01-31',350000,'aktif'),
  (4, 5, 4,'2025-08-01','2026-08-31',500000,'selesai'),
  (5,21, 5,'2026-09-01','2027-08-31',400000,'aktif'),
  (6, 3, 6,'2026-10-01','2027-09-30',500000,'aktif'),
  (7,19, 7,'2026-11-01','2027-10-31',400000,'aktif'),
  (8,32, 8,'2026-12-01','2027-11-30',350000,'aktif');

-- ---------------------------------------------------------------------
-- Tagihan (periode September-Desember 2026)
-- total awal 0; akan dihitung trigger setelah komponen masuk
-- ---------------------------------------------------------------------
INSERT INTO tagihan (id_tagihan, id_kontrak, periode, jatuh_tempo, total, status) VALUES
  (1,1,'2026-09','2026-09-05',0,'belum_bayar'),
  (2,1,'2026-10','2026-10-05',0,'belum_bayar'),
  (3,1,'2026-11','2026-11-05',0,'belum_bayar'),
  (4,2,'2026-09','2026-09-05',0,'belum_bayar'),
  (5,2,'2026-10','2026-10-05',0,'belum_bayar'),
  (6,3,'2026-10','2026-10-05',0,'belum_bayar'),
  (7,3,'2026-11','2026-11-05',0,'belum_bayar'),
  (8,4,'2026-08','2026-08-05',0,'belum_bayar'),
  (9,5,'2026-11','2026-11-05',0,'belum_bayar'),
  (10,6,'2026-10','2026-10-05',0,'belum_bayar'),
  (11,6,'2026-11','2026-11-05',0,'belum_bayar'),
  (12,7,'2026-11','2026-11-05',0,'belum_bayar'),
  (13,8,'2026-12','2026-12-05',0,'belum_bayar');

-- ---------------------------------------------------------------------
-- Komponen tagihan dibuat dari tarif kamar (sewa + listrik + air).
-- Ditampung dulu di temporary table agar trigger tidak meng-update
-- tabel tagihan yang sedang dibaca oleh statement INSERT ... SELECT.
-- ---------------------------------------------------------------------
CREATE TEMPORARY TABLE tmp_komponen AS
SELECT t.id_tagihan, 'sewa' AS jenis, k.tarif_sewa AS nominal,
       'Sewa bulanan' AS keterangan
FROM tagihan t
JOIN kontrak c ON c.id_kontrak = t.id_kontrak
JOIN kamar k   ON k.id_kamar   = c.id_kamar
UNION ALL
SELECT t.id_tagihan, 'listrik',
       CASE WHEN k.tipe = 'AC' THEN 80000 ELSE 40000 END,
       'Listrik (flat per kamar)'
FROM tagihan t
JOIN kontrak c ON c.id_kontrak = t.id_kontrak
JOIN kamar k   ON k.id_kamar   = c.id_kamar
UNION ALL
SELECT t.id_tagihan, 'air',
       CASE WHEN k.tipe = 'AC' THEN 40000 ELSE 30000 END,
       'Air (flat per kamar)'
FROM tagihan t
JOIN kontrak c ON c.id_kontrak = t.id_kontrak
JOIN kamar k   ON k.id_kamar   = c.id_kamar;

INSERT INTO komponen_tagihan (id_tagihan, jenis, nominal, keterangan)
SELECT id_tagihan, jenis, nominal, keterangan
FROM tmp_komponen
ORDER BY id_tagihan, FIELD(jenis, 'sewa', 'listrik', 'air');

DROP TEMPORARY TABLE tmp_komponen;

-- ---------------------------------------------------------------------
-- Pembayaran (sebagian tagihan lunas, satu dibayar sebagian)
-- ---------------------------------------------------------------------
INSERT INTO pembayaran (id_pembayaran, id_tagihan, tgl_bayar, nominal, metode, bukti) VALUES
  (1, 1,'2026-09-07',1020000,'transfer','TRX-0901'),
  (2, 2,'2026-10-10', 500000,'transfer','TRX-1002'),
  (3, 4,'2026-09-03', 920000,'tunai',NULL),
  (4, 6,'2026-10-04', 770000,'qris','QR-1004'),
  (5, 8,'2026-08-03',1020000,'transfer','TRX-0803'),
  (6,10,'2026-10-06',1020000,'transfer','TRX-1006');

-- ---------------------------------------------------------------------
-- Pengguna aplikasi
--   admin / admin123  (role: admin)
--   owner / owner123  (role: owner)
-- ---------------------------------------------------------------------
INSERT INTO pengguna (id_pengguna, nama, username, password_hash, role, aktif) VALUES
  (1,'Administrator','admin','$2y$10$4rep.vCuFfGdnzjTxf.knOqd053CciCWDSlwi2QePgtwFn.5k4/fm','admin',1),
  (2,'Pak Budi (Owner)','owner','$2y$10$Ncn8faEKy8bathOGGKW0z.a4wkEJG9.IecwhIVmpOJXwlLQigdxrq','owner',1);
