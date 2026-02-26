# 🏍️ Bravo Motor — Laravel 12 Backend API

Backend REST API untuk website dealer **Bravo Motor**, brand motor performa tinggi buatan Indonesia.
Dibangun dengan **Laravel 12 + PostgreSQL + Sanctum**.

---

## 🗂️ Struktur API

| Method | Endpoint | Auth | Keterangan |
|--------|----------|------|------------|
| GET | `/api/home` | ❌ | Data landing page (featured motor + berita terbaru) |
| GET | `/api/motorcycles` | ❌ | Daftar semua motor aktif |
| GET | `/api/motorcycles/types` | ❌ | Daftar tipe motor tersedia |
| GET | `/api/motorcycles/{id}` | ❌ | Detail satu motor |
| GET | `/api/news` | ❌ | Daftar berita yang dipublish |
| GET | `/api/news/{id}` | ❌ | Detail satu berita |
| POST | `/api/contact` | ❌ | Kirim pesan kontak |
| POST | `/api/register` | ❌ | Daftar akun baru |
| POST | `/api/login` | ❌ | Login, dapat token |
| POST | `/api/logout` | ✅ | Logout |
| GET | `/api/admin/motorcycles` | ✅ | Kelola motor (semua termasuk tidak aktif) |
| POST | `/api/admin/motorcycles` | ✅ | Tambah motor |
| PUT | `/api/admin/motorcycles/{id}` | ✅ | Edit motor |
| DELETE | `/api/admin/motorcycles/{id}` | ✅ | Hapus motor |
| GET | `/api/admin/brands` | ✅ | Kelola brand |
| POST | `/api/admin/brands` | ✅ | Tambah brand |
| PUT | `/api/admin/brands/{id}` | ✅ | Edit brand |
| DELETE | `/api/admin/brands/{id}` | ✅ | Hapus brand |
| GET | `/api/admin/news` | ✅ | Kelola berita (semua status) |
| POST | `/api/admin/news` | ✅ | Tambah berita |
| PUT | `/api/admin/news/{id}` | ✅ | Edit berita |
| DELETE | `/api/admin/news/{id}` | ✅ | Hapus berita |

> ✅ = Butuh header `Authorization: Bearer {token}`

### Query Params untuk GET /api/motorcycles
- `?type=Sport Fairing` — filter by tipe
- `?stroke=2T` — filter 2-tak / 4-tak
- `?search=evo` — cari by nama model

---

## 🚀 Cara Setup dari Awal

### 1. Buat Database PostgreSQL

Buka terminal / CMD, ketik:
```bash
psql -U postgres
```
*(kalau diminta password, masukkan password PostgreSQL-mu)*

Setelah masuk ke prompt `postgres=#`, jalankan:
```sql
-- Buat database baru
CREATE DATABASE bravo_motor;

-- Verifikasi (optional)
\l

-- Keluar dari psql
\q
```

---

### 2. Konfigurasi .env

Buka file `.env`, sesuaikan bagian ini:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=bravo_motor
DB_USERNAME=postgres
DB_PASSWORD=password_postgresql_kamu
```

---

### 3. Install Dependencies & Setup Laravel

```bash
# Install composer packages
composer install

# Generate app key (kalau belum ada)
php artisan key:generate

# Jalankan migrasi (buat semua tabel)
php artisan migrate

# Isi data awal (22 motor + admin + berita)
php artisan db:seed

# Jalankan server
php artisan serve
```

---

### 4. Test API

Setelah server jalan di `http://localhost:8000`, coba:

```bash
# Cek semua motor
curl http://localhost:8000/api/motorcycles

# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@bravomotor.com","password":"password123"}'
```

Atau pakai **Postman / Thunder Client** (VS Code).

---

## 🔐 Akun Admin Default

| Field | Value |
|-------|-------|
| Email | `admin@bravomotor.com` |
| Password | `password123` |

---

## 🗃️ Alternatif: Import SQL Langsung (Skip Migrate + Seed)

Kalau mau skip `php artisan migrate` dan `db:seed`, bisa import SQL langsung:

```bash
# Buat database dulu (langkah 1 di atas)
# Lalu import:
psql -U postgres -d bravo_motor -f bravo_motor_postgresql.sql
```

Setelah itu langsung `php artisan serve` sudah jalan.

---

## 📦 Lineup Motor (22 Model)

| Model | Tipe | CC | Stroke | Harga |
|-------|------|----|--------|-------|
| Bravo Evo 125 | Sport Fairing | 125 | 4T | Rp 45 Juta |
| Bravo Evo 150R | Sport Fairing | 150 | 4T | Rp 52 Juta |
| Bravo Super Evo 150R | Sport Fairing Limited | 150 | 4T | Rp 75 Juta |
| Bravo Evo 250R | Sport Fairing | 250 | 4T | Rp 85 Juta |
| Bravo Evo 350R | Sport Fairing | 350 | 4T | Rp 115 Juta |
| Bravo Evo 650R | Sport Fairing | 650 | 4T | Rp 185 Juta |
| Bravo Evo 1000R | Sport Fairing | 1000 | 4T | Rp 420 Juta |
| Bravo Super Evo 1 | Superbike Flagship | 1240 | 4T | Rp 1,2 M |
| Bravo Helios | Hyperbike / Drag GT | 1400 | 4T | Rp 1,35 M |
| Bravo Leo 150 | Naked Bike | 150 | 4T | Rp 38 Juta |
| Bravo Leo 150T | Street Fighter | 150 | 4T | Rp 48 Juta |
| Bravo Leo 350T | Street Fighter | 350 | 4T | Rp 125 Juta |
| Bravo Leo 650T | Street Fighter | 650 | 4T | Rp 210 Juta |
| Bravo Extreme 1K | Extreme Street Fighter | 1000 | 4T | Rp 480 Juta |
| Bravo Durandal | Bebek Sport | 150 | **2T** | Rp 38 Juta |
| Bravo Viper 150 | Bebek Sport | 150 | 4T | Rp 32 Juta |
| Bravo RV 150 Trail | Trail / Cross | 150 | **2T** | Rp 42 Juta |
| Bravo RV 250 Trail | Trail / Cross | 250 | **2T** | Rp 68 Juta |
| Bravo Desmonio | Cruiser | 1400 | 4T | Rp 980 Juta |
| Bravo Shark Q | MotoGP Prototype | 1000 | 4T | Prototype |
| Bravo Megalodon HSP | MotoGP 2027 Prototype | 1000 | 4T | Prototype |
| Bravo Proto M1 | Concept Hyper Naked | 1400 | 4T | Concept Only |

---

## 🛠️ Tech Stack

- **Laravel 12** — Framework
- **PostgreSQL** — Database
- **Laravel Sanctum** — API Token Authentication
- **PHP 8.2+** — Runtime
