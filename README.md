# KosMelati — Aplikasi Manajemen Kos (CodeIgniter 4)

Implementasi web dari ERD 8 tabel KosMelati: pengelolaan gedung, kamar, penyewa, kontrak, tagihan bulanan, pembayaran, dan laporan.

**Tugas Individu — Perancangan Basis Data**
Reza Nurfachmi (250702040)

---

## Fitur

- **Login & peran** — `admin` dan `owner` (session-based).
- **Dashboard** — total kamar, okupansi per gedung, kontrak aktif, total tunggakan, pendapatan bulan ini.
- **Gedung** — CRUD gedung di dalam satu lokasi.
- **Kamar** — CRUD kamar, filter per gedung/status, nomor unik per gedung.
- **Penyewa** — CRUD data penyewa.
- **Kontrak** — buat kontrak untuk kamar kosong, ubah, dan akhiri kontrak (status kamar ikut berubah).
- **Tagihan** — buat tagihan bulanan otomatis untuk semua kontrak aktif (sewa + listrik + air), detail komponen, catat pembayaran (bisa bertahap).
- **Laporan** — okupansi, daftar tunggakan dengan umur hari, pendapatan per bulan per gedung, siap dicetak.

## Stack

| Komponen | Versi |
|---|---|
| PHP | 8.1+ (diuji 8.3) |
| CodeIgniter | 4.7 |
| Database | MySQL 8 (wajib, memakai generated column & trigger) |
| CSS | lokal (`public/css/app.css`), tanpa CDN |

---

## Instalasi

### 1. Siapkan database

```bash
mysql -u root -p < database/kosmelati.sql
```

File ini membuat database `kosmelati`, 8 tabel inti + tabel `pengguna`, trigger, view, dan data contoh.

### 2. Sesuaikan koneksi

Edit `.env`:

```ini
database.default.hostname = 127.0.0.1
database.default.database = kosmelati
database.default.username = root
database.default.password =
database.default.port     = 3306
```

> XAMPP/Laragon umumnya memakai port `3306` dan password kosong. Jika MySQL Anda memakai port lain, ubah `port`.

### 3. Jalankan

```bash
composer install     # hanya jika folder vendor belum ada
php spark serve
```

Buka **http://localhost:8080**.

### Akun demo

| Username | Password | Peran |
|---|---|---|
| `admin` | `admin123` | admin |
| `owner` | `owner123` | owner |

---

## Alur demo singkat

1. Login sebagai **admin**.
2. Buka **Kontrak → Tambah kontrak**, pilih penyewa dan kamar kosong.
3. Buka **Tagihan → Buat tagihan**, pilih periode (mis. `2026-12`), lalu buat.
4. Buka salah satu tagihan, catat pembayaran (boleh sebagian).
5. Cek **Dashboard** dan **Laporan** untuk melihat tunggakan, okupansi, dan pendapatan.

---

## Struktur penting

```
app/
  Controllers/   Auth, Dashboard, Gedung, Kamar, Penyewa, Kontrak, Tagihan, Laporan
  Models/        9 model (8 tabel inti + pengguna)
  Views/         layout, auth, dashboard, gedung, kamar, penyewa, kontrak, tagihan, laporan
  Filters/       AuthFilter (proteksi halaman)
  Config/        Routes, Database, Filters
database/
  kosmelati.sql  skema + trigger + view + data contoh + akun
public/css/
  app.css        seluruh tampilan
```

## Catatan teknis

- **Satu kontrak aktif per kamar** dijaga oleh kolom generated `aktif_kamar` + `UNIQUE` (pengganti partial index PostgreSQL).
- **Total & status tagihan** dihitung ulang otomatis oleh trigger `sp_refresh_tagihan` setiap komponen atau pembayaran berubah.
- **Nomor kamar unik per gedung** lewat `UNIQUE (id_bangunan, nomor)`.
- Status kamar diperbarui oleh aplikasi saat kontrak dibuat, diubah, atau diakhiri.
- Mode aplikasi diset `production` agar debug toolbar tidak muncul. Untuk debugging, ubah `.env` menjadi `CI_ENVIRONMENT = development`.
