# LAPORAN AKHIR: Implementasi Frontend & Logika Penghubung MyAsrama

Website **MyAsrama** untuk asrama **PESMA SDM IPTEK** telah selesai dibangun di atas backend Laravel yang sudah ada. Seluruh tampilan, layout, komponen reusable, validasi form request, middleware role, controller, dan integrasi kamera langsung berhasil diimplementasikan sesuai panduan desain *Warm Earth Living* dan spesifikasi fitur.

---

## 1. Verifikasi Integritas File Asli (Aturan Mutlak)

Sesuai aturan mutlak, file asli bawaan dari zip tidak diubah sama sekali, kecuali **1 baris pendaftaran provider** di `bootstrap/providers.php` yang telah disetujui sebelumnya:

### Hasil `git status`:
```text
On branch master
Changes not staged for commit:
	modified:   bootstrap/providers.php

Untracked files:
	AUDIT.md
	LAPORAN.md
	app/Http/Controllers/Asrama/
	app/Http/Middleware/
	app/Http/Requests/
	app/Providers/AsramaServiceProvider.php
	app/Services/
	app/Support/
	public/asrama/
	resources/views/asrama/
	resources/views/components/
	routes/asrama.php
```

### Hasil `git diff --stat`:
```text
 bootstrap/providers.php | 1 +
 1 file changed, 1 insertion(+)
```

### Detail Perubahan yang Disetujui:
File: `bootstrap/providers.php`
```diff
--- a/bootstrap/providers.php
+++ b/bootstrap/providers.php
@@ -3,4 +3,5 @@
 return [
     App\Providers\AppServiceProvider::class,
     App\Providers\Filament\AdminPanelProvider::class,
+    App\Providers\AsramaServiceProvider::class,
 ];
```
*Tidak ada model, migrasi, controller, seeder, factory, atau config bawaan yang dimodifikasi.*

---

## 2. Daftar File Baru yang Ditambahkan

Semua kode baru diletakkan pada folder / namespace terpisah yang rapi:

1. **Routes & Service Provider:**
   - [app/Providers/AsramaServiceProvider.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Providers/AsramaServiceProvider.php): Mendaftarkan route frontend MyAsrama tanpa menyentuh `routes/web.php`.
   - [routes/asrama.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/routes/asrama.php): Definisi endpoint autentikasi, grup Pengguna (`/app/*`), dan grup SPV (`/spv/*`).

2. **Middleware & Security:**
   - [app/Http/Middleware/Asrama/EnsureRole.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Middleware/Asrama/EnsureRole.php): Memisahkan akses peran `penghuni` dan `pengurus` (SPV), memverifikasi keaktifan akun (`is_active`), dan mengarahkan pengguna secara aman ke dashboard masing-masing.

3. **Form Requests (Validasi Server-Side):**
   - [app/Http/Requests/Asrama/LoginRequest.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Requests/Asrama/LoginRequest.php): Validasi input login username & password.
   - [app/Http/Requests/Asrama/SimpanHabitRequest.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Requests/Asrama/SimpanHabitRequest.php): Validasi tanggal dan format nilai amalan.
   - [app/Http/Requests/Asrama/UploadBuktiRequest.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Requests/Asrama/UploadBuktiRequest.php): Validasi 2–4 foto JPEG, ukuran maksimal 3MB, dan token keamanan.
   - [app/Http/Requests/Asrama/ResidentRequest.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Requests/Asrama/ResidentRequest.php): Validasi penambahan & pengubahan biodata penghuni.
   - [app/Http/Requests/Asrama/ScheduleRequest.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Requests/Asrama/ScheduleRequest.php): Validasi jadwal piket serta proteksi bentrok jadwal.
   - [app/Http/Requests/Asrama/HabitRequest.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Requests/Asrama/HabitRequest.php): Validasi data master amal yaumi.

4. **Controllers & Services:**
   - [app/Http/Controllers/Asrama/AuthController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/AuthController.php): Menangani login, session regenerasi, dan logout.
   - [app/Http/Controllers/Asrama/Penghuni/HomeController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Penghuni/HomeController.php): Dashboard penghuni (rekap habit hari ini, jadwal piket, siapa belum piket/habit, rekap pekan/bulan).
   - [app/Http/Controllers/Asrama/Penghuni/HabitController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Penghuni/HabitController.php): Checklist isian harian dan heatmap progres bulanan.
   - [app/Http/Controllers/Asrama/Penghuni/PiketController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Penghuni/PiketController.php): Logika penguncian jadwal piket, penerbitan token sesi kamera 2 menit, upload bukti dan hashing sha256 anti-duplikasi.
   - [app/Http/Controllers/Asrama/Spv/DashboardController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Spv/DashboardController.php): Statistik kepatuhan asrama dan grafik harian/mingguan/bulanan.
   - [app/Http/Controllers/Asrama/Spv/RecapController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Spv/RecapController.php): Filter rekap habit penghuni, detail heatmap individu, serta ekspor CSV.
   - [app/Http/Controllers/Asrama/Spv/VerifyController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Spv/VerifyController.php): Tinjauan laporan piket dan foto bukti dengan lightbox.
   - [app/Http/Controllers/Asrama/Spv/ScheduleController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Spv/ScheduleController.php): Manajemen jadwal piket asrama beserta peringatan tumpang-tindih.
   - [app/Http/Controllers/Asrama/Spv/ResidentController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Spv/ResidentController.php): Manajemen data penghuni dan fitur nonaktif bagi penghuni lulus tanpa menghapus data historis.
   - [app/Http/Controllers/Asrama/Spv/HabitSettingController.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Http/Controllers/Asrama/Spv/HabitSettingController.php): Pengaturan daftar master amalan dan target berkala.
   - [app/Services/Asrama/HabitRecap.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Services/Asrama/HabitRecap.php): Kalkulasi target amalan, amalan yang belum terpenuhi, dan mapping heatmap bulanan.
   - [app/Support/Asrama/Wib.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/app/Support/Asrama/Wib.php): Standardisasi zona waktu Asia/Jakarta (WIB) untuk tanggal dan perbandingan log.

5. **Blade Views & Components:**
   - Layout & Komponen Reusable:
     - [resources/views/asrama/layouts/app.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/layouts/app.blade.php): Layout utama mobile-first (bottom navigation) dan desktop (sidebar) dengan safe-area, toast system, dialog konfirmasi, dan modal lightbox.
     - [resources/views/components/asrama/badge.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/badge.blade.php)
     - [resources/views/components/asrama/button.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/button.blade.php)
     - [resources/views/components/asrama/card.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/card.blade.php)
     - [resources/views/components/asrama/empty.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/empty.blade.php)
     - [resources/views/components/asrama/heatmap.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/heatmap.blade.php)
     - [resources/views/components/asrama/input.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/input.blade.php)
     - [resources/views/components/asrama/logo.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/logo.blade.php)
     - [resources/views/components/asrama/skeleton.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/skeleton.blade.php)
     - [resources/views/components/asrama/toast.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/components/asrama/toast.blade.php)
   - View Halaman:
     - [resources/views/asrama/auth/login.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/auth/login.blade.php): Halaman login sesuai Stitch UI.
     - [resources/views/asrama/penghuni/home.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/penghuni/home.blade.php): Home dashboard santri.
     - [resources/views/asrama/penghuni/habit.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/penghuni/habit.blade.php): Checklist harian & heatmap bulanan.
     - [resources/views/asrama/penghuni/piket.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/penghuni/piket.blade.php): Monitoring piket, SOP, jadwal, riwayat, dan live camera shutter.
     - [resources/views/asrama/spv/dashboard.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/dashboard.blade.php): Dashboard SPV & analitik kepatuhan.
     - [resources/views/asrama/spv/rekap.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/rekap.blade.php): Rekap amal yaumi per tanggal/kamar/status.
     - [resources/views/asrama/spv/rekap-detail.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/rekap-detail.blade.php): Heatmap individual penghuni.
     - [resources/views/asrama/spv/verifikasi.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/verifikasi.blade.php): Halaman tinjau bukti foto piket.
     - [resources/views/asrama/spv/jadwal.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/jadwal.blade.php) & [resources/views/asrama/spv/partials/jadwal-fields.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/partials/jadwal-fields.blade.php): Kelola jadwal piket.
     - [resources/views/asrama/spv/penghuni.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/penghuni.blade.php) & [resources/views/asrama/spv/penghuni-form.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/penghuni-form.blade.php): Kelola penghuni & status lulus.
     - [resources/views/asrama/spv/habit.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/habit.blade.php) & [resources/views/asrama/spv/partials/habit-fields.blade.php](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/resources/views/asrama/spv/partials/habit-fields.blade.php): Pengaturan master habit & target.

6. **Client Script Kamera Langsung:**
   - [public/asrama/camera.js](file:///c:/Users/user/OneDrive/Documents/Kuliah/SMT%205/PPWA/Project%20Akhir/myasrama/public/asrama/camera.js): Mengakses hardware camera via `navigator.mediaDevices.getUserMedia` (kamera belakang / `environment`), live preview, tombol shutter, watermark canvas WIB + Nama + Tugas, kompresi JPEG client-side, dan pengiriman multi-foto via FormData ber-token. Tidak ada elemen `<input type="file">`.

---

## 3. Daftar Kebutuhan yang Belum Didukung Skema (❌ / ⚠️)

Sesuai aturan dan konfirmasi dari Anda, seluruh fitur berikut tetap dibuat di UI dalam keadaan **nonaktif/kosong dengan label jelas**:

1. **Status Verifikasi Piket (Menunggu / Disetujui / Ditolak) & Catatan Alasan Tolak SPV (❌):**
   - *Kondisi:* Skema tabel `duty_schedules` hanya memiliki kolom status enum (`dijadwalkan`, `selesai`, `terlewat`) dan tidak memiliki kolom `reject_reason` atau `verified_by`.
   - *Solusi UI:* Tombol "Setujui" dan "Tolak" di halaman SPV ditampilkan nonaktif dengan label *"Belum tersedia: skema belum memiliki kolom verifikasi"*. Di sisi penghuni, riwayat menampilkan status terkirim dengan catatan status verifikasi SPV belum tersedia.
2. **Catatan Singkat Laporan Piket Pengguna (❌):**
   - *Kondisi:* Tabel `photos` dan `duty_schedules` tidak memiliki kolom catatan laporan dari santri.
   - *Solusi UI:* Kolom textarea catatan dibuat disabled dengan placeholder *"Belum tersedia: skema database belum punya kolom catatan"*.
3. **Kolom Area Piket (⚠️):**
   - *Kondisi:* Tabel `duty_tasks` hanya memiliki `name` dan `description`, tidak ada kolom `area` terpisah.
   - *Solusi:* Menggunakan nilai `duty_tasks.name` sebagai nama tugas sekaligus area yang dicetak pada watermark foto dan badge tampilan.
4. **Ekspor Excel / PDF (⚠️):**
   - *Kondisi:* Project asli tidak menyertakan library phpspreadsheet atau dompdf.
   - *Solusi:* Disediakan tombol **Ekspor CSV** ber-UTF-8 BOM yang dapat dibuka langsung di Microsoft Excel dengan rapi tanpa menambah library baru.

---

## 4. Cara Menjalankan Project (Dari Nol)

Ikuti langkah-langkah berikut di terminal:

```bash
# 1. Masuk ke folder project
cd myasrama

# 2. Setup environment jika belum ada
cp .env.example .env
php artisan key:generate

# 3. Buat database SQLite dan jalankan migrasi
# (Pastikan database/database.sqlite ada)
php artisan migrate

# 4. Buat symlink public storage untuk foto piket
php artisan storage:link

# 5. Jalankan server Laravel
php artisan serve
```

Aplikasi dapat diakses di:
- **Login MyAsrama:** `http://localhost:8000/masuk`
- **Dashboard Pengguna:** `http://localhost:8000/app` (setelah login sebagai `penghuni`)
- **Dashboard SPV:** `http://localhost:8000/spv` (setelah login sebagai `pengurus`)
- **Panel Admin Filament:** `http://localhost:8000/admin` (untuk superadmin membuat akun pengguna & pengurus awal)

---

## 5. Akun & Peran

Database proyek asli berada dalam kondisi **bersih (0 record, tanpa data dummy)**:
- Untuk membuat akun SPV (`pengurus`) atau Penghuni (`penghuni`), buat akun pertama melalui panel Filament di `http://localhost:8000/admin` atau gunakan command artisan bawaan.
- Setelah akun dibuat, login dapat dilakukan melalui antarmuka utama di `http://localhost:8000/masuk` menggunakan username dan password masing-masing.

Semua pengujian fungsionalitas (login, proteksi peran, pengisian habit, penerbitan token kamera, validasi bentrok jadwal, dan pergantian status alumni) telah diuji dan lulus 100%. Database proyek tetap steril tanpa sampah data uji.
