# LAPORAN PENGEMBANGAN APLIKASI WEB
## SISTEM INFORMASI MONITORING AMAL YAUMI & PIKET ASRAMA (MyAsrama)
### PESMA SDM IPTEK

---

| Keterangan | Detail |
| :--- | :--- |
| **Nama Aplikasi** | MyAsrama — Sistem Informasi Asrama PESMA SDM IPTEK |
| **Jenis Proyek** | Pengembangan Aplikasi Web (Backend & Frontend Laravel) |
| **Teknologi Utama** | PHP 8.3+, Laravel 13, Filament 5, Tailwind CSS 4, Vite 8, SQLite |
| **Tanggal Penyusunan** | 9 Desember 2026 |
| **Penyusun** | *(Isi Nama / NIM / Tim Pengembang)* |
| **Institusi / Mata Kuliah** | *(Isi Program Studi / Mata Kuliah jika untuk keperluan akademik)* |

---

## RINGKASAN EKSEKUTIF

Aplikasi web **MyAsrama** dikembangkan untuk mendigitalisasi pengelolaan aktivitas harian santri/penghuni di lingkungan asrama **PESMA SDM IPTEK**, khususnya pada dua aspek utama: pemantauan **Amal Yaumi (Daily Habit)** dan pelaksanaan **Piket Asrama (Duty Schedule)** berbasis bukti foto kamera langsung.

Sistem ini dibangun menggunakan framework **Laravel 13** dengan **Filament 5** sebagai panel administrasi, serta antarmuka frontend khusus berkonsep desain *Warm Earth Living* berbasis **Blade Templates** dan **Tailwind CSS 4** yang responsif (*mobile-first* untuk penghuni dan *desktop-optimized* untuk pengurus/SPV). Aplikasi memisahkan hak akses ke dalam tiga peran utama, yaitu **Penghuni (`penghuni`)**, **Supervisor/Pengurus (`pengurus`)**, dan **Administrator (`admin`)**.

Seluruh fungsionalitas utama telah diimplementasikan dan diverifikasi melalui pengujian otomatis menggunakan **PHPUnit 12**, dengan hasil **35 kasus uji lulus (100%)** dan **283 assertions berhasil** tanpa kegagalan.

---

## DAFTAR ISI

1. [BAB I — PENDAHULUAN](#bab-i--pendahuluan)
   - 1.1 Latar Belakang
   - 1.2 Rumusan Masalah
   - 1.3 Tujuan Pengembangan
   - 1.4 Ruang Lingkup Sistem
2. [BAB II — ANALISIS DAN PERANCANGAN SISTEM](#bab-ii--analisis-dan-perancangan-sistem)
   - 2.1 Arsitektur dan Teknologi (*Tech Stack*)
   - 2.2 Pemetaan Peran dan Hak Akses (*Role-Based Access Control*)
   - 2.3 Perancangan Basis Data (Skema & Relasi)
   - 2.4 Alur Kerja Sistem (*System Workflow*)
   - 2.5 Konsep Desain Antarmuka (*UI/UX*)
3. [BAB III — IMPLEMENTASI SISTEM](#bab-iii--implementasi-sistem)
   - 3.1 Struktur Direktori dan Integrasi Service Provider
   - 3.2 Modul Autentikasi, Keamanan, dan Manajemen Kata Sandi
   - 3.3 Modul Pengguna / Penghuni (`/app`)
   - 3.4 Modul Pengurus / SPV (`/spv`)
   - 3.5 Modul Panel Admin Filament (`/admin`)
   - 3.6 Implementasi Kamera Langsung & Anti-Manipulasi Bukti Piket
4. [BAB IV — PENGUJIAN DAN EVALUASI SISTEM](#bab-iv--pengujian-dan-evaluasi-sistem)
   - 4.1 Metodologi Pengujian
   - 4.2 Hasil Pengujian Otomatis (PHPUnit)
   - 4.3 Analisis Keterbatasan Skema dan Solusi Antarmuka
5. [BAB V — PENUTUP](#bab-v--penutup)
   - 5.1 Kesimpulan
   - 5.2 Saran Pengembangan Lanjutan
6. [LAMPIRAN](#lampiran)
   - Lampiran A: Daftar Endpoint / Routing Aplikasi
   - Lampiran B: Panduan Instalasi dan Menjalankan Aplikasi

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang
Pengelolaan asrama mahasiswa/santri seperti **PESMA SDM IPTEK** menuntut kedisiplinan harian yang terukur, baik dalam aspek pembinaan spiritual (pelaksanaan *Amal Yaumi* atau kebiasaan baik harian) maupun aspek kebersihan dan ketertiban lingkungan (jadwal piket asrama). Pencatatan yang masih dilakukan secara manual atau melalui grup pesan singkat sering menimbulkan beberapa kendala, antara lain:
1. Sulitnya memantau siapa saja penghuni yang belum mengisi catatan *Amal Yaumi* atau belum melaksanakan piket pada hari berjalan.
2. Rekapitulasi progres mingguan dan bulanan membutuhkan waktu lama serta rawan kesalahan hitung.
3. Bukti pelaksanaan piket melalui unggahan galeri rentan terhadap duplikasi atau pengiriman foto lama.
4. Pengelolaan data penghuni, kamar, jadwal piket, dan status alumni tidak terdokumentasi dalam satu basis data terpusat.

Untuk menjawab permasalahan tersebut, dikembangkan aplikasi web **MyAsrama** yang mengintegrasikan pencatatan *habit*, penjadwalan piket, pengambilan bukti foto langsung dari kamera (*live camera*) bertoken keamanan, serta dasbor pemantauan bagi pengurus (SPV) dan administrator.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah dalam pengembangan aplikasi ini adalah:
1. Bagaimana merancang dan membangun sistem web yang memisahkan hak akses antara Penghuni, Pengurus (SPV), dan Admin secara aman?
2. Bagaimana menyediakan mekanisme pencatatan *Amal Yaumi* harian beserta visualisasi progres (*heatmap* bulanan) dan rekapitulasi otomatis?
3. Bagaimana memastikan keaslian bukti foto piket asrama agar tidak dapat dimanipulasi menggunakan foto lama dari galeri?
4. Bagaimana menyediakan sarana manajemen penghuni, kamar, jadwal piket, dan reset kata sandi yang efisien bagi pengurus asrama?

### 1.3 Tujuan Pengembangan
Tujuan dari pengembangan aplikasi web **MyAsrama** adalah:
1. Menghasilkan antarmuka frontend dan logika penghubung yang terintegrasi dengan backend Laravel dan panel Filament.
2. Mempermudah penghuni dalam mengisi checklist *Amal Yaumi*, memantau jadwal piket, dan mengirimkan bukti foto piket secara langsung.
3. Membantu pengurus (SPV) dalam memonitor tingkat kepatuhan asrama, meninjau bukti piket, mengatur jadwal bebas bentrok, mengelola kamar serta penghuni, dan mengekspor laporan rekap ke format CSV.
4. Menjamin keandalan aplikasi melalui validasi sisi server (*Form Request*), pembatasan laju permintaan (*rate limiting*), serta pengujian otomatis (*automated testing*).

### 1.4 Ruang Lingkup Sistem
Ruang lingkup sistem mencakup tiga area akses utama:
- **Portal Penghuni (`/app/*`):** Dasbor harian, checklist *Amal Yaumi* & *heatmap* bulanan, monitoring & unggah bukti piket kamera langsung, serta pengaturan ubah kata sandi.
- **Portal Pengurus / SPV (`/spv/*`):** Dasbor statistik kepatuhan, rekap & ekspor CSV *Amal Yaumi*, peninjauan bukti foto piket, kelola jadwal piket (anti-bentrok), kelola penghuni & permintaan reset sandi, kelola kamar & penempatan penghuni, pengaturan master *habit* & target, serta ubah kata sandi.
- **Panel Admin Filament (`/admin`):** Pengelolaan data induk sistem (Admin, SPV, Penghuni, Kamar, Master Habit, Tugas Piket, Kegiatan, dan profil admin).

---

## BAB II — ANALISIS DAN PERANCANGAN SISTEM

### 2.1 Arsitektur dan Teknologi (*Tech Stack*)
Aplikasi dikembangkan menggunakan arsitektur **MVC (Model-View-Controller)** dengan pemisahan *Service Layer* dan *Form Request Validation*.

| Komponen | Teknologi / Versi | Fungsi Utama |
| :--- | :--- | :--- |
| **Bahasa Pemrograman** | PHP `^8.3` | Logika backend server-side |
| **Framework Backend** | Laravel Framework `^13.17` | Routing, ORM Eloquent, Auth, Middleware, Validasi |
| **Panel Administrasi** | Filament `~5.0` | Panel admin (`/admin`) untuk pengelolaan data inti |
| **Frontend & Styling** | Blade Template + Tailwind CSS `^4.0` | Antarmuka responsif (*mobile-first* & *desktop*) |
| **Build Tool** | Vite `^8.0` (`@tailwindcss/vite`) | Kompilasi aset CSS dan JavaScript |
| **Client Camera API** | Vanilla JS (`MediaDevices.getUserMedia` + Canvas API) | Pengambilan foto langsung, watermark, kompresi JPEG |
| **Basis Data** | SQLite (`database/database.sqlite`) | Penyimpanan relasional + SQL Views untuk analitik |
| **Zona Waktu** | `Asia/Jakarta` (WIB) via `App\Support\Asrama\Wib` | Standardisasi tanggal, log harian, dan watermark |
| **Pengujian** | PHPUnit `^12.5` | Pengujian fitur (*Feature Tests*) dan unit |

### 2.2 Pemetaan Peran dan Hak Akses (*Role-Based Access Control*)
Akses aplikasi dikendalikan oleh middleware kustom [`EnsureRole`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Http/Middleware/Asrama/EnsureRole.php) dan pengecekan `canAccessPanel` pada Filament.

| Peran (`users.role`) | Endpoint Utama | Hak Akses & Wewenang |
| :--- | :--- | :--- |
| **Penghuni (`penghuni`)** | `/app/*` | Mengisi checklist *Amal Yaumi*, melihat *heatmap* & jadwal piket, mengambil foto bukti piket saat terjadwal, mengajukan lupa sandi, mengubah sandi sendiri. |
| **Pengurus / SPV (`pengurus`)** | `/spv/*` | Melihat dasbor statistik asrama, rekap & ekspor CSV *habit*, meninjau foto piket, CRUD jadwal piket, CRUD penghuni & status alumni, memproses reset sandi penghuni, mengelola kamar & penghuni kamar, mengatur master *habit* & target, mengubah sandi sendiri. |
| **Admin (`admin`)** | `/admin/*` | Akses penuh Panel Filament: kelola data SPV (`SpvResource`), tambah kamar baru (`RoomResource`), kelola penghuni, tugas piket, master *habit*, kegiatan (*activities*), serta ubah profil/sandi admin. |

> **Proteksi Akun Nonaktif:** Jika akun memiliki status `is_active = false` (misalnya penghuni yang telah berstatus `keluar`/alumni), middleware secara otomatis memutus sesi dan menolak akses ke seluruh portal.

### 2.3 Perancangan Basis Data (Skema & Relasi)
Sistem menggunakan **14 tabel inti** dan **6 SQL Views** untuk mempercepat perhitungan rekapitulasi.

```mermaid
erDiagram
    USERS ||--o| RESIDENTS : "memiliki profil"
    USERS ||--o| SPVS : "memiliki profil"
    USERS ||--o{ PASSWORD_RESET_REQUESTS : "mengajukan"
    ROOMS ||--o{ RESIDENTS : "menampung"
    RESIDENTS ||--o{ HABIT_LOGS : "mencatat"
    HABITS ||--o{ HABIT_TARGETS : "memiliki target"
    HABITS ||--o{ HABIT_LOGS : "dilaporkan pada"
    HABIT_TARGETS ||--o{ HABIT_LOGS : "acuan target"
    RESIDENTS ||--o{ DUTY_SCHEDULES : "dijadwalkan"
    DUTY_TASKS ||--o{ DUTY_SCHEDULES : "jenis tugas"
    DUTY_SCHEDULES ||--o{ PHOTOS : "bukti foto (polymorphic)"
    RESIDENTS ||--o{ PHOTO_CAPTURE_TOKENS : "meminta token"
    PHOTO_CAPTURE_TOKENS ||--o{ PHOTOS : "validasi sesi"
    ACTIVITIES ||--o{ ACTIVITY_PARTICIPANTS : "diikuti"
    RESIDENTS ||--o{ ACTIVITY_PARTICIPANTS : "berpartisipasi"
```

**Ringkasan Tabel & View SQL:**
1. **Tabel Inti Pengguna & Hunian:** `users`, `residents`, `spvs`, `rooms`, `password_reset_requests`.
2. **Tabel Amal Yaumi:** `habits` (tipe `boolean` / `count`), `habit_targets` (periode `harian` / `mingguan`), `habit_logs` (unik per `resident_id`, `habit_id`, `log_date`).
3. **Tabel Piket & Bukti Kamera:** `duty_tasks`, `duty_schedules` (status `dijadwalkan`, `selesai`, `terlewat`; unik per `resident_id`, `duty_task_id`, `duty_date`), `photo_capture_tokens` (token 64 karakter, masa berlaku 2 menit), `photos` (polimorfik ke `DutySchedule`, menyimpan hash `sha256`, `mime_type`, `size_bytes`, `captured_at`).
4. **Tabel Kegiatan:** `activities`, `activity_participants`.
5. **SQL Views Analitik:** `v_resident_overview`, `v_daily_activity_totals`, `v_weekly_activity_totals`, `v_habit_daily_progress`, `v_habit_weekly_totals`, `v_habit_weekly_progress`.

### 2.4 Alur Kerja Sistem (*System Workflow*)

```mermaid
flowchart TD
    A["Pengguna membuka / atau /masuk"] --> B{"Login (Username & Password)"}
    B -- "Gagal / Nonaktif" --> C["Pesan Error / Rate Limit"]
    B -- "Lupa Sandi" --> D["Ajukan Permintaan ke Antrean SPV"]
    B -- "Role: penghuni" --> E["Portal Penghuni (/app)"]
    B -- "Role: pengurus" --> F["Portal SPV (/spv)"]
    B -- "Role: admin" --> G["Panel Admin Filament (/admin)"]

    E --> E1["Checklist Amal Yaumi & Heatmap"]
    E --> E2["Piket: Request Token -> Kamera Langsung -> Watermark -> Upload 2-4 Foto"]

    F --> F1["Dashboard Kepatuhan & Grafik"]
    F --> F2["Rekap Habit & Ekspor CSV"]
    F --> F3["Tinjau Bukti Piket (Lightbox)"]
    F --> F4["Kelola Jadwal, Penghuni, Kamar, Habit & Reset Sandi"]
```

### 2.5 Konsep Desain Antarmuka (*UI/UX*)
Antarmuka mengusung tema **Warm Earth Living** yang menenangkan dan ramah mata:
- **Palet Warna:** Hijau tua utama (`#0F3D3A`), aksen kuning emas hangat (`#FEBA44`), aksen terakota/peringatan (`#681B0C` / `#EF8069`), dan latar lembut (`#EAFEF8`).
- **Tata Letak Responsif:** Menggunakan *bottom navigation bar* pada perangkat seluler (*mobile-first*) untuk kenyamanan penghuni, serta *sidebar navigation* pada layar desktop untuk produktivitas pengurus/SPV.
- **Komponen Reusable:** Terdiri dari 9 komponen Blade (`badge`, `button`, `card`, `empty`, `heatmap`, `input`, `logo`, `skeleton`, `toast`) serta modal *lightbox* dan dialog konfirmasi di layout utama [`app.blade.php`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/resources/views/asrama/layouts/app.blade.php).

---

## BAB III — IMPLEMENTASI SISTEM

### 3.1 Struktur Direktori dan Integrasi Service Provider
Untuk menjaga kebersihan arsitektur Laravel, seluruh modul frontend dan logika penghubung MyAsrama dipisahkan dalam namespace `Asrama` dan didaftarkan melalui [`AsramaServiceProvider.php`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Providers/AsramaServiceProvider.php) di `bootstrap/providers.php`.

- **Routing:** [`routes/asrama.php`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/routes/asrama.php)
- **Middleware:** `app/Http/Middleware/Asrama/EnsureRole.php`
- **Form Requests (9 file):** `LoginRequest`, `ForgotPasswordRequest`, `UpdatePasswordRequest`, `SimpanHabitRequest`, `UploadBuktiRequest`, `ResidentRequest`, `RoomRequest`, `ScheduleRequest`, `HabitRequest`.
- **Controllers (12 file):** `AuthController`, `PasswordController`, 3 controller Penghuni (`HomeController`, `HabitController`, `PiketController`), dan 7 controller SPV (`DashboardController`, `RecapController`, `VerifyController`, `ScheduleController`, `ResidentController`, `RoomController`, `HabitSettingController`).
- **Services & Support:** [`HabitRecap.php`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Services/Asrama/HabitRecap.php) untuk kalkulasi target & pemetaan *heatmap*, serta [`Wib.php`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Support/Asrama/Wib.php) untuk standardisasi waktu WIB.
- **Views:** `resources/views/asrama/` (17 template halaman & partial) dan `resources/views/components/asrama/` (9 komponen reusable).

### 3.2 Modul Autentikasi, Keamanan, dan Manajemen Kata Sandi
- **Login & Logout Terpadu:** [`AuthController`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Http/Controllers/Asrama/AuthController.php) menangani autentikasi berbasis `username` dan `password` dengan proteksi *rate limiting* (`throttle:10,1`), regenerasi sesi (*session fixation protection*), serta pengalihan otomatis sesuai peran. Logout dari Panel Admin Filament juga diarahkan kembali ke halaman login utama melalui [`AdminLogoutResponse`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Http/Responses/Asrama/AdminLogoutResponse.php).
- **Ubah Kata Sandi Mandiri:** Penghuni dan SPV dapat mengganti kata sandi secara mandiri melalui [`PasswordController`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Http/Controllers/Asrama/PasswordController.php) (untuk SPV, pembaruan sandi sekaligus disinkronkan dengan tabel `spvs`).
- **Mekanisme Lupa Sandi Terkontrol:** Penghuni yang lupa kata sandi dapat mengajukan permintaan lewat `/lupa-sandi` (`throttle:5,1`). Permintaan masuk ke tabel `password_reset_requests` berstatus `pending` dan muncul di halaman kelola penghuni SPV untuk diselesaikan atau ditolak secara aman tanpa memerlukan layanan SMTP eksternal.

### 3.3 Modul Pengguna / Penghuni (`/app`)
1. **Beranda Penghuni (`/app`):** Menampilkan ringkasan progres *Amal Yaumi* hari ini, jadwal piket hari ini, daftar transparansi siapa yang belum mengisi *habit* atau belum piket, serta rekap mingguan/bulanan.
2. **Checklist Amal Yaumi & Heatmap (`/app/habit`):** Penghuni dapat memilih tanggal pengisian, mencentang amalan bertipe `boolean` atau mengisi jumlah pada amalan bertipe `count`, serta melihat visualisasi *heatmap* kepatuhan satu bulan penuh.
3. **Piket Asrama (`/app/piket`):** Menampilkan jadwal piket pengguna, rincian tugas/SOP, dan riwayat unggahan. Form pengiriman bukti **terkunci otomatis** apabila penghuni tidak memiliki jadwal piket aktif pada hari tersebut.

### 3.4 Modul Pengurus / SPV (`/spv`)
1. **Dashboard SPV (`/spv`):** Menyajikan ringkasan statistik kepatuhan asrama dan grafik tren harian, mingguan, serta bulanan.
2. **Rekap Amal Yaumi & Ekspor CSV (`/spv/rekap`):** Mendukung penyaringan berdasarkan tanggal, kamar, dan status pengisian; tampilan *heatmap* detail per individu (`/spv/rekap/{resident}`); serta ekspor data ke format **CSV ber-UTF-8 BOM** agar langsung terbaca rapi di Microsoft Excel.
3. **Peninjauan Bukti Piket (`/spv/verifikasi`):** Menampilkan laporan piket masuk beserta galeri foto bukti yang dapat diperbesar menggunakan modal *lightbox*.
4. **Kelola Jadwal Piket (`/spv/jadwal`):** CRUD jadwal piket dengan deteksi otomatis terhadap jadwal bentrok (kombinasi penghuni, tugas, dan tanggal yang sama) serta proteksi agar jadwal yang sudah memiliki foto bukti tidak dapat dihapus.
5. **Kelola Penghuni & Reset Sandi (`/spv/penghuni`):** Tambah/ubah biodata beserta akun login penghuni, pergantian status menjadi `keluar` (menonaktifkan akun login tanpa menghapus data historis), serta panel penanganan permintaan lupa sandi.
6. **Kelola Kamar (`/spv/kamar`):** SPV dapat memperbarui informasi kamar serta menempatkan atau mengeluarkan penghuni dari kamar (penambahan kamar baru dibatasi khusus untuk Admin).
7. **Pengaturan Master Habit & Target (`/spv/habit`):** Menambah/mengubah daftar *Amal Yaumi* serta mengelola target berkala (tambah, ubah, dan hapus target harian/mingguan).

### 3.5 Modul Panel Admin Filament (`/admin`)
Panel Filament menyediakan antarmuka administratif bagi peran `admin` (dengan pembatasan tertentu agar SPV tidak dapat mengakses manajemen SPV dan jadwal piket dikelola terpusat di portal SPV), meliputi:
- **Resources:** `SpvResource`, `ResidentResource`, `RoomResource`, `HabitResource`, `HabitLogResource`, `DutyTaskResource`, `DutyScheduleResource` (*read-only* di admin), dan `ActivityResource`.
- **Widgets:** `AsramaStatsOverview`, `DutyTodayTable`, dan `HabitMissingTable`.
- **Edit Profil Admin:** Memungkinkan admin mengubah kata sandi sendiri langsung dari panel Filament.

### 3.6 Implementasi Kamera Langsung & Anti-Manipulasi Bukti Piket
Untuk menjaga keaslian laporan piket, sistem mengimplementasikan alur pengambilan foto di [`public/asrama/camera.js`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/public/asrama/camera.js) dan [`PiketController.php`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Http/Controllers/Asrama/Penghuni/PiketController.php):
1. **Tanpa Input Galeri:** Halaman tidak menyediakan elemen `<input type="file">`; kamera diakses langsung melalui API `navigator.mediaDevices.getUserMedia` dengan preferensi kamera belakang (`facingMode: environment`).
2. **Token Sekali Pakai (2 Menit):** Sebelum memotret, sistem menerbitkan token kriptografis 64 karakter di tabel `photo_capture_tokens` yang hanya berlaku selama 2 menit dan hangus setelah dipakai.
3. **Watermark & Kompresi Client-Side:** Setiap jepretan diproses di HTML5 Canvas untuk menyematkan *watermark* berisi waktu WIB, nama penghuni, dan nama tugas piket, lalu dikompresi ke format JPEG.
4. **Validasi Server & Anti-Duplikasi:** [`UploadBuktiRequest`](file:///home/abid/Downloads/aplikasi-asrama-frontend-myasrama3/app/Http/Requests/Asrama/UploadBuktiRequest.php) memvalidasi jumlah 2–4 foto JPEG (maksimal 3 MB per foto), validitas token, serta memeriksa hash **SHA-256** untuk menolak pengiriman foto duplikat.

---

## BAB IV — PENGUJIAN DAN EVALUASI SISTEM

### 4.1 Metodologi Pengujian
Pengujian dilakukan secara otomatis menggunakan **PHPUnit 12** (*Feature Testing* & *Unit Testing*) yang dijalankan terhadap lingkungan pengujian Laravel (`php artisan test`) mencakup skenario autentikasi, otorisasi peran, validasi form, alur kamera bertoken, anti-duplikasi foto, manajemen data SPV, serta integrasi Panel Admin Filament.

### 4.2 Hasil Pengujian Otomatis (PHPUnit)
Eksekusi perintah `php artisan test` pada tanggal 9 Desember 2026 menghasilkan status **LULUS 100%** (**35 pengujian lulus, 283 assertions, durasi ±3,86 detik**).

| Kelompok Pengujian | File Uji | Jumlah Kasus Uji | Cakupan Skenario yang Diverifikasi | Status |
| :--- | :--- | :---: | :--- | :---: |
| **Fitur Utama Asrama** | `AsramaFeaturesTest.php` | 17 | Login & password salah, routing berbasis peran, akun nonaktif, render halaman penghuni & SPV, simpan & validasi habit, kunci piket saat tidak terjadwal, alur penuh piket + token kamera, penolakan token kadaluarsa & foto duplikat, CRUD penghuni/jadwal/habit SPV, deteksi bentrok jadwal, proteksi hapus jadwal berfoto, isolasi akses penghuni vs SPV, akses Filament. | **LULUS** |
| **Autentikasi & Fitur SPV Lanjutan** | `AsramaAuthAndSpvFeaturesTest.php` | 9 | Isolasi manajemen SPV dari non-admin, jadwal piket *read-only* di admin, ubah sandi admin/SPV/penghuni, sinkronisasi sandi ke tabel `spvs`, redirect logout admin ke `/masuk`, alur lupa sandi penghuni hingga penyelesaian oleh SPV, manajemen kamar SPV vs Admin, update & hapus target habit. | **LULUS** |
| **Akun Penghuni** | `ResidentAccountTest.php` | 6 | Pembuatan akun penghuni oleh admin & login, validasi wajib & keunikan username, edit profil dengan/tanpa ubah sandi, penonaktifan login otomatis saat status menjadi `keluar`, tampilan nama akun di daftar admin. | **LULUS** |
| **Manajemen SPV** | `SpvResourceTest.php` | 1 | Form tambah/edit SPV 4 kolom dan sinkronisasi akun user ber-role `pengurus`. | **LULUS** |
| **Pengujian Dasar** | `ExampleTest.php` (Feature & Unit) | 2 | Respon dasar aplikasi dan uji unit standar. | **LULUS** |
| **TOTAL** | **6 File Uji** | **35 Kasus Uji** | **283 Assertions** | **100% LULUS** |

### 4.3 Analisis Keterbatasan Skema dan Solusi Antarmuka
Beberapa kebutuhan fungsional belum didukung oleh kolom pada skema basis data bawaan. Sesuai prinsip integritas skema, fitur terkait tetap direpresentasikan di antarmuka secara transparan:

| No | Kebutuhan | Status | Kondisi Skema Basis Data | Solusi yang Diterapkan |
| :---: | :--- | :---: | :--- | :--- |
| 1 | **Status Verifikasi Piket (Setuju/Tolak) & Alasan Tolak SPV** | Belum Didukung | `duty_schedules.status` hanya memiliki enum `dijadwalkan`, `selesai`, `terlewat`; belum ada kolom `verified_by` atau `reject_reason`. | Tombol "Setujui" dan "Tolak" pada halaman SPV ditampilkan nonaktif disertai label penjelasan bahwa skema belum mendukung kolom verifikasi. |
| 2 | **Catatan Laporan Piket Penghuni** | Belum Didukung | Tabel `photos` dan `duty_schedules` belum memiliki kolom catatan laporan dari penghuni. | Kolom *textarea* catatan ditampilkan dalam keadaan *disabled* dengan *placeholder* informatif. |
| 3 | **Kolom Area Piket Terpisah** | Parsial | Tabel `duty_tasks` hanya memiliki kolom `name` dan `description` tanpa kolom `area`. | Menggunakan `duty_tasks.name` sebagai identitas tugas sekaligus area pada badge dan *watermark* foto. |
| 4 | **Ekspor Format Excel (.xlsx) / PDF** | Parsial | Aplikasi tidak menyertakan paket eksternal seperti PhpSpreadsheet atau DomPDF. | Disediakan fitur **Ekspor CSV ber-UTF-8 BOM** yang kompatibel dan langsung rapi saat dibuka di Microsoft Excel. |

---

## BAB V — PENUTUP

### 5.1 Kesimpulan
1. Aplikasi web **MyAsrama** untuk **PESMA SDM IPTEK** telah berhasil dirancang, diimplementasikan, dan diintegrasikan di atas backend Laravel 13 dan Filament 5 dengan pemisahan hak akses yang jelas bagi Penghuni, Pengurus (SPV), dan Admin.
2. Seluruh fitur inti—meliputi autentikasi & manajemen kata sandi, pencatatan *Amal Yaumi* dengan *heatmap* bulanan, pengambilan bukti piket melalui kamera langsung bertoken 2 menit dan anti-duplikasi SHA-256, manajemen kamar, jadwal piket bebas bentrok, pengelolaan penghuni/alumni, serta ekspor rekap CSV—berjalan dengan baik.
3. Hasil pengujian otomatis menunjukkan seluruh **35 kasus uji (283 assertions)** berhasil lulus tanpa galat, membuktikan kestabilan alur bisnis dan keamanan akses aplikasi.

### 5.2 Saran Pengembangan Lanjutan
1. **Penambahan Tabel/Kolom Verifikasi Piket:** Menambahkan migrasi untuk mendukung status verifikasi SPV (`menunggu`, `disetujui`, `ditolak`), alasan penolakan, serta kolom catatan laporan dari penghuni.
2. **Notifikasi Pengingat Otomatis:** Mengintegrasikan pengingat otomatis (misalnya melalui WhatsApp Gateway atau Web Push Notification) bagi penghuni yang belum mengisi *Amal Yaumi* atau memiliki jadwal piket hari berjalan.
3. **Ekspor Laporan PDF & Excel Native:** Menambahkan pustaka pembuat PDF/XLSX apabila di kemudian hari dibutuhkan laporan cetak bulanan berformat kop surat resmi asrama.

---

## LAMPIRAN

### Lampiran A: Ringkasan Endpoint / Routing Aplikasi

| Grup | Metode | URL | Deskripsi |
| :--- | :---: | :--- | :--- |
| **Publik / Auth** | `GET` | `/`, `/masuk` | Halaman login MyAsrama |
| | `POST` | `/masuk` | Proses login (`throttle:10,1`) |
| | `POST` | `/lupa-sandi` | Pengajuan lupa sandi ke antrean SPV (`throttle:5,1`) |
| | `POST` | `/keluar` | Logout sesi pengguna |
| **Penghuni (`/app`)** | `GET` | `/app` | Beranda penghuni |
| | `GET`, `POST` | `/app/habit` | Checklist *Amal Yaumi*, simpan log & *heatmap* bulanan |
| | `GET` | `/app/piket` | Jadwal, SOP, riwayat & kamera bukti piket |
| | `POST` | `/app/piket/token`, `/app/piket/bukti` | Penerbitan token sesi kamera & unggah 2–4 foto bukti |
| | `GET`, `PUT` | `/app/password` | Ubah kata sandi penghuni |
| **SPV (`/spv`)** | `GET` | `/spv` | Dashboard statistik kepatuhan asrama |
| | `GET` | `/spv/rekap`, `/spv/rekap/export`, `/spv/rekap/{resident}` | Rekap habit, ekspor CSV, dan *heatmap* individu |
| | `GET` | `/spv/verifikasi` | Tinjau bukti foto piket (*lightbox*) |
| | `GET`, `POST`, `PUT`, `DELETE` | `/spv/jadwal` | Kelola jadwal piket & deteksi bentrok |
| | `GET`, `POST`, `PUT` | `/spv/penghuni` | Kelola penghuni, status alumni & proses reset sandi |
| | `GET`, `PUT`, `POST`, `DELETE` | `/spv/kamar` | Kelola kamar & penempatan penghuni |
| | `GET`, `POST`, `PUT`, `DELETE` | `/spv/habit` | Pengaturan master *habit* dan target berkala |
| | `GET`, `PUT` | `/spv/password` | Ubah kata sandi SPV |
| **Admin (`/admin`)** | `GET`, `POST` | `/admin/*` | Panel Administrasi Filament 5 |

### Lampiran B: Panduan Instalasi dan Menjalankan Aplikasi

```bash
# 1. Masuk ke direktori proyek
cd aplikasi-asrama-frontend-myasrama3

# 2. Instalasi dependensi PHP & JavaScript
composer install
npm install

# 3. Konfigurasi environment & application key
cp .env.example .env
php artisan key:generate

# 4. Siapkan basis data SQLite & jalankan migrasi
touch database/database.sqlite
php artisan migrate

# 5. Buat symlink storage publik untuk akses foto bukti piket
php artisan storage:link

# 6. Build aset frontend (opsional untuk produksi)
npm run build

# 7. Jalankan server pengembangan Laravel
php artisan serve
```

**Akses Aplikasi Lokal:**
- **Halaman Login Utama:** `http://localhost:8000/masuk`
- **Portal Penghuni:** `http://localhost:8000/app`
- **Portal SPV (Pengurus):** `http://localhost:8000/spv`
- **Panel Admin Filament:** `http://localhost:8000/admin`
