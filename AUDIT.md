# AUDIT MyAsrama (Langkah 0)

Basis project: `myasrama/` (hasil ekstrak `laravel-aplikasi-asrama-main.zip`). Baseline git: commit `a6ec3f2` "baseline: project asli, tidak diubah". Salinan zip asli ada di `../_asli/`.

## 1. Stack
| Item | Temuan |
|---|---|
| Laravel / PHP | `laravel/framework ^13.17`, PHP `^8.3` (lokal: PHP 8.3.33, Composer 2.8.12, Node 22.16) |
| Paket | **Filament ~5.0** (panel admin), tinker. Dev: pail, pao, pint, phpunit 12. **Tanpa** Breeze/Jetstream/Livewire-app/Inertia |
| Frontend | Tailwind 4 + Vite 8 (`@tailwindcss/vite`), `resources/css/app.css`, `resources/js/app.js` (hampir kosong) |
| `vendor/`, `node_modules/` | Tidak ada (perlu `composer install`, `npm install`) |
| DB | `.env.example`: `DB_CONNECTION=sqlite`. **Tidak ada** file `.sql` / `database.sqlite`, jadi tidak ada data. Session/cache/queue memakai `database` |
| Storage foto | Tabel `photos` (kolom `disk` default `public`, `path`). Perlu `storage:link` |
| View bawaan | Hanya `welcome.blade.php`. Frontend penghuni belum ada |

## 2. Skema (migration)
- **users**: id, name, username (unik), email (null), password, **role enum(`penghuni`,`pengurus`,`admin`)**, **is_active**, remember_token. Tanpa soft delete.
- **rooms**: room_number (unik), capacity, is_under_maintenance, notes.
- **residents**: user_id (unik, FK), room_id (null), full_name, origin_city, campus, study_program, batch_year, move_in_date, study_end_date, move_out_date, **status enum(`aktif`,`keluar`)**.
- **habits**: name, description, sort_order, is_active, type(boolean/count), unit, max_value.
- **habit_targets**: habit_id, effective_from, target_value, target_period(harian/mingguan), label.
- **habit_logs**: resident_id, habit_id, log_date, value, habit_target_id, week_start, month_start, is_done, note, submitted_at. Unik (resident, habit, tanggal).
- **duty_tasks**: name, description, is_active.
- **duty_schedules**: resident_id, duty_task_id, duty_date, **status enum(`dijadwalkan`,`selesai`,`terlewat`)**, completed_at. Unik (resident, task, tanggal).
- **photo_capture_tokens**: resident_id, token(64), expires_at, used_at (token sekali pakai, ~2 menit).
- **photos**: polymorphic `photoable` (DutySchedule), resident_id, capture_token_id, disk, path, mime_type, size_bytes, sha256, capture_source=`camera`, captured_at, latitude, longitude, device_info.
- **activities**, **activity_participants** (kegiatan harian, dikelola admin/pengurus).
- **View SQL**: `v_resident_overview`, `v_daily_activity_totals`, `v_weekly_activity_totals`, `v_habit_daily_progress`, `v_habit_weekly_totals`, `v_habit_weekly_progress`.
- Model: Activity, ActivityParticipant, DutySchedule, DutyTask, Habit, HabitLog (hook `saving` mengisi target/week/month/is_done), HabitTarget, HabitWeeklyProgress (view), Photo, PhotoCaptureToken, Resident, Room, User.

## 3. Auth, role, routing
- Auth bawaan Laravel (guard `web`, model `User`). **Tidak ada** controller/route login untuk penghuni. Hanya panel Filament `/admin` (khusus role `admin`/`pengurus`, via `canAccessPanel`).
- Pembeda peran: kolom `users.role`. **SPV = `pengurus` (dan `admin`)**; Pengguna = `penghuni`. (Asumsi, perlu konfirmasi.)
- `routes/web.php`: hanya `/` yang menampilkan `welcome`. Tidak ada controller selain `Controller` dasar, tidak ada middleware/policy khusus.
- Seeder bawaan (`AdminSeeder`, `ResidentSeeder`, `HabitAndDutySeeder`) **tidak dijalankan**.
- Ada command `SimulateAsrama` (generator data simulasi), **tidak dijalankan**.

## 4. Desain (Stitch + Code.txt)
Layar: `halaman_login_myasrama`, `home_dashboard`, `daily_habit`, `piket_asrama_bukti_kamera_langsung`, `dashboard_spv_desktop`, `verifikasi_piket_desktop`, `kelola_penghuni_jadwal_desktop`, `modul_spv`, serta `warm_earth_living/DESIGN.md`. Tiap layar punya `code.html` dan `screen.png`.
Palet "Warm Earth Living": primary-container `#0F3D3A`, secondary-container `#FEBA44`, tertiary `#681B0C` / `#EF8069`, surface `#EAFEF8`. Detail font dan komponen akan dibaca saat membangun.

## 5. Pemetaan kebutuhan ↔ backend
| Kebutuhan | Status | Catatan |
|---|---|---|
| Login username + password, 2 peran | ✅ | `users.username/password/role/is_active`. Perlu route/controller baru |
| Siapa belum isi habit hari ini | ✅ | `habit_logs` vs `residents` aktif |
| Siapa belum piket hari ini | ✅ | `duty_schedules.status` |
| Petugas piket hari ini + tugas | ✅ | `duty_schedules` + `duty_tasks` |
| Rekap habit pekan/bulan | ✅ | view `v_habit_*`, `habit_targets` |
| Checklist habit + pilih tanggal + simpan | ✅ | `habit_logs` (bisa backdate) |
| Rekap 1 bulan (heatmap, %) | ✅ | `habit_logs.month_start` |
| Jadwal piket pengguna | ✅ | |
| **SOP / tugas per area** | ⚠️ | hanya `duty_tasks.name/description`, **tidak ada kolom area** |
| Form bukti terkunci jika tidak terjadwal | ✅ | cek `duty_schedules` hari ini |
| Foto kamera + token sekali pakai | ✅ | `photo_capture_tokens` + `photos` (polymorphic ke DutySchedule) |
| Watermark nama/area | ⚠️ | area tidak ada, hanya nama tugas |
| Catatan singkat laporan | ❌ | `photos` tidak punya kolom catatan, `duty_schedules` juga tidak |
| **Status Menunggu/Disetujui/Ditolak + catatan SPV** | ❌ | status hanya `dijadwalkan/selesai/terlewat`, tidak ada kolom alasan tolak/verifikator |
| Verifikasi piket (setujui/tolak) | ❌ | butuh kolom baru (migration baru = menambah file, tetapi perlu `migrate`, tanya dulu) |
| SPV: statistik, grafik | ✅ | dari tabel/view yang ada |
| Rekap habit SPV: filter tanggal/kamar/status | ✅ | |
| Ekspor Excel/PDF | ⚠️ | tidak ada paket. CSV bisa tanpa paket |
| Kelola jadwal piket + deteksi bentrok | ✅ | ada unik (resident, task, date) |
| Kelola penghuni + nonaktif lulus | ✅ | `residents.status='keluar'`, `users.is_active`, tanpa hapus permanen |
| Pengaturan habit | ✅ | `habits`, `habit_targets` |

## 6. BLOKIR / PERTANYAAN (pekerjaan berhenti di sini)
1. **Route baru tidak bisa didaftarkan tanpa mengubah file lama.** `bootstrap/app.php` hanya memuat `routes/web.php`. `bootstrap/providers.php` adalah daftar provider tetap. `composer.json` tidak boleh diubah, jadi tidak ada auto-discovery. Opsi tanpa ubah yang dicoba: tidak ada. Usulan minimal (pilih satu):
   - **A (disarankan):** tambah 1 baris di `bootstrap/providers.php`: `App\Providers\AsramaServiceProvider::class,` (provider-nya file baru, berisi semua route dan view namespace).
   - B: tambah 1 baris `require` di `routes/web.php`.
2. **Database kosong** (SQLite belum ada, skema belum dimigrasi). Boleh saya jalankan `php artisan migrate` (tanpa fresh, tanpa seed) pada `database/database.sqlite` baru? Tanpa data, semua halaman akan tampil sebagai empty state. Atau Anda punya DB/dump sendiri?
3. **Pemetaan peran:** apakah SPV = `pengurus` + `admin`? Dan akun apa yang dipakai untuk uji (tanpa seeder, akun dibuat lewat panel `/admin` atau Anda berikan)?
4. **Verifikasi piket (❌):** skema tidak punya status verifikasi, catatan laporan, maupun alasan tolak. Usulan: migration **baru** `duty_reports` (duty_schedule_id, note, status, verified_by, reject_reason, verified_at). Ini menambah tabel, bukan mengubah yang ada. Setuju? Jika tidak, UI-nya dibuat nonaktif "Belum tersedia".
5. Kolom **area** piket tidak ada. Setuju ditampilkan memakai `duty_tasks.name` saja?
