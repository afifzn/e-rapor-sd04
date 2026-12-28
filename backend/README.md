# Backend API E-Rapor SD 04 Kajai Pariaman Timur (Laravel + MySQL)

Backend REST API berbasis **Laravel 13 + Sanctum + MySQL 8.0** yang mengimplementasikan **8 tabel relasional** sesuai rancangan Kamus Data pada aplikasi frontend:

1. `users` — akun autentikasi & RBAC (`superadmin`, `admin`, `guru`, `wali`)
2. `academic_years` — periode tahun ajaran & semester aktif
3. `classrooms` — 6 rombel (Kelas I–VI) & relasi wali kelas
4. `students` — 216 peserta didik unik + status rapor (`Proses Input` / `Siap Cetak`)
5. `subjects` — 9 mata pelajaran aktif + KKM
6. `grades` — nilai Formatif (30%), UTS (30%), UAS (40%), Nilai Akhir, Predikat (`A`–`D`), & deskripsi otomatis
7. `attendances` — rekap sakit, izin, alpha & catatan wali kelas
8. `school_settings` — identitas kop surat, NPSN, & penandatangan kepala sekolah

## Akun Default (Hasil Seeder)

Password default seluruh akun hasil seeder: **`Erapor@2026`** *(segera ganti di lingkungan produksi!)*

| Role | Email / Login | Nama |
| :--- | :--- | :--- |
| `superadmin` | `ikhfal.mayendra@sdn04kajai.sch.id` | Ikhfal Mayendra |
| `admin` | `admin@sdn04kajai.sch.id` | Admin Akademik |
| `admin` | `kepsek@sdn04kajai.sch.id` | Drs. Syafrizal, M.Pd |
| `guru` | `hendra.saputra@sdn04kajai.sch.id` | Hendra Saputra, S.Pd |
| `guru` | `rina.marlina@sdn04kajai.sch.id` | Rina Marlina, S.Pd |
| `wali` | `0151000037` | Wali Murid (Contoh) |

## Menjalankan Lokal dengan Docker (MySQL 8.0)

```bash
cd backend
cp .env.mysql.example .env
# Hasilkan APP_KEY:
# php artisan key:generate
# Atau jalankan Docker Compose (MySQL 8.0 + Laravel API):
docker compose up -d --build
docker compose exec api php artisan db:seed --force
```

API aktif di `http://localhost:8000/api/health`.

## Menjalankan Lokal tanpa Docker (XAMPP / Laragon / MySQL Lokal)

```bash
cd backend
composer install
cp .env.mysql.example .env
php artisan key:generate
# Sesuaikan DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env
php artisan migrate --seed
php artisan serve
```

## Deploy ke Hosting (Railway / Render / VPS / cPanel)

1. **Railway (paling praktis untuk Laravel + MySQL):**
   - Buat project baru di Railway dari repositori GitHub `afifzn/e-rapor-sd04` (set **Root Directory** ke `backend`).
   - Tambahkan service **MySQL**.
   - Set environment variables: `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `CORS_ALLOWED_ORIGINS=https://afifzn.github.io`.
   - Setelah deploy, jalankan `php artisan db:seed --force` satu kali via Railway CLI/Console.
2. **VPS / Shared Hosting PHP 8.2+ & MySQL 8.0:**
   - Upload folder `backend/`, jalankan `composer install --no-dev --optimize-autoloader`, arahkan document root ke `backend/public/`, isi `.env`, lalu jalankan `php artisan migrate --seed --force`.

## Daftar Endpoint API Utama

| Method | Endpoint | Akses | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/health` | Publik | Cek status server & koneksi database |
| `GET` | `/api/school-settings` | Publik | Identitas kop surat sekolah |
| `POST` | `/api/auth/login` | Publik | Login & dapatkan Sanctum Bearer token |
| `GET` | `/api/auth/me` | Auth | Profil pengguna aktif |
| `POST` | `/api/auth/logout` | Auth | Hapus token sesi aktif |
| `GET` | `/api/dashboard/summary` | Auth | Statistik agregat, rata-rata mapel, predikat & absensi |
| `GET` | `/api/academic-years` | Auth | Daftar tahun ajaran |
| `GET` | `/api/classrooms` | Auth | Daftar 6 rombel beserta wali kelas & jumlah siswa |
| `GET` | `/api/subjects` | Auth | Daftar 9 mata pelajaran & KKM |
| `GET` | `/api/students` | Auth | Daftar siswa (filter `kelas`, `search`, `per_page`) |
| `GET` | `/api/rapor/{student}` | Auth | Payload lengkap cetak E-Rapor satu siswa |
| `POST` | `/api/grades` | Guru / Admin | Simpan nilai & hitung NA/predikat/deskripsi otomatis |
| `POST` | `/api/grades/bulk` | Guru / Admin | Simpan batch nilai sekaligus |
| `POST` | `/api/attendances` | Guru / Admin | Simpan rekap absensi & catatan wali kelas |
| `POST/PUT/DELETE` | `/api/students`, `/api/subjects`, `/api/users` | Admin | CRUD data siswa, mapel, dan pengguna |
| `PUT` | `/api/school-settings` | Admin | Ubah identitas kop surat & kepala sekolah |
