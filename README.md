# Hibah Buku — Backend API

REST API untuk **Sistem Penulisan Hibah Buku**: platform yang mengotomatisasi alur kerja hibah naskah buku — dari form kesediaan penulis, validasi kontrak, upload naskah, review, pra-cetak, sampai siap cetak.

Dikembangkan sebagai proyek PBL mata kuliah *Perancangan dan Pengembangan Service API* (4 kelompok, satu repository, branch per kelompok). Frontend: SvelteKit (`hibah-buku-frontend`).

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13.7 (PHP ^8.3) |
| Auth | JWT (`php-open-source-saver/jwt-auth` ^2.9) |
| Database | MySQL (Eloquent ORM, migration) |
| Mail | Laravel Mail (16 mailable, template Blade di `resources/views/emails/`) |
| Background | Queue database + scheduler (`SendDeadlineReminders`, `SendDraftUploadReminders`) |
| Test | Pest 4 + plugin Laravel |

## Role & Alur Bisnis

4 role: **admin**, **penulis**, **reviewer**, **penerbit**.

```
kesediaan (publik) → admin approve → akun penulis dibuat + kredensial via email
  → penulis upload kontrak PDF → admin validasi (deadline draft H+7)
  → penulis upload draft → admin plotting reviewer → reviewer menilai (rubrik)
  → penulis revisi → pra-cetak → penerbit approved/revised → siap cetak
```

Status utama: `registered → account_created → contract_uploaded → contract_validated → initial_draft_uploaded → reviewer_assigned → under_review → review_completed → revision_uploaded → preprint → ready_to_print`. Dicatat di `status_logs`.

## Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/Api/   # 16 controller (lihat tabel endpoint)
│   ├── Middleware/CheckRole.php   # proteksi role via JWT (alias `role`)
│   └── Resources/         # User, WillingnessForm, Contract, Manuscript, AuthorDocument (+ Collection, HATEOAS _links)
├── Models/                # 21 model Eloquent
├── Services/NotificationService.php  # pengiriman email + pencatatan notification_logs
├── Mail/                  # 16 mailable
├── Helpers/ApiResponse.php  # response seragam {status, message, data[, errors]}
└── Console/Commands/      # SendDeadlineReminders (H-3/H-2/H-1), SendDraftUploadReminders
database/
├── migrations/            # 25 migration
└── seeders/               # RoleAndAdminSeeder, ReviewerModuleSeeder, PublisherSeeder
routes/api.php             # seluruh endpoint (grup per role)
```

## Endpoint API

Base URL: `{APP_URL}/api`. Response seragam: `success → {status, message, data}`, `error → {status, message, data: null, errors?}`.

### Publik

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/auth/login` | Login,返回 JWT + user + expiry (tolak 403 jika akun nonaktif) |
| POST | `/auth/register-willingness` | Submit form kesediaan (penulis utama + co-author 1 wajib, 2–4 opsional; `book_type`: `bukuajar`/`bukureferensi`) |

### Terautentikasi (`auth:api`)

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/auth/logout` | Invalidate token |
| GET | `/auth/me` | Profil user login |

### Admin (`role:admin`)

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/dashboard`, `/dashboard/activities`, `/admin/tasks` | Ringkasan statistik + aktivitas + tugas |
| GET | `/willingness-forms`, `/willingness-forms/{id}` | Daftar (filter status, search, paginate 10) + detail |
| PATCH | `/willingness-forms/{id}/approve` | Setuju → **buat User + Author dalam DB transaction**, kirim kredensial via email |
| PATCH | `/willingness-forms/{id}/reject` | Tolak + alasan + email notifikasi |
| GET/POST | `/users`, GET/PATCH/DELETE `/users/{id}` | CRUD reviewer/penerbit/admin (filter role, search, `include_deleted`; hapus = `inactive` + soft delete) |
| GET | `/contracts`, `/contracts/{id}`, `/contracts/{id}/preview`, `/contracts/{id}/download` | Daftar + detail + preview inline PDF + download |
| PATCH | `/contracts/{id}/validate` | Valid → `contract_validated`, set `draft_deadline` H+7, email ke penulis |
| PATCH | `/contracts/{id}/reject` | Tolak (alasan wajib min 5 char) + email |
| GET/POST | `/assignments`, POST `/assignments/{id}/notify` | Plotting reviewer + notifikasi tugas |
| GET | `/reviewers`, `/rubrics` | Daftar reviewer + rubrik penilaian |

### Penulis (`role:penulis`)

| Method | Endpoint | Fungsi |
|---|---|---|
| GET/POST | `/contracts/me`, `/contracts` | Lihat + upload kontrak (PDF, maks 5 MB) |
| GET | `/manuscripts/dashboard`, `/manuscripts/me`, `/manuscripts/me/review-results`, `/manuscripts/{id}/status` | Dashboard, daftar naskah, hasil review, status |
| POST | `/manuscripts/upload-draft`, `/manuscripts/{id}/upload-revision` | Upload draft awal + revisi |
| GET/POST/DELETE | `/manuscripts/me/documents[...]` | Dokumen administrasi |

### Reviewer (`role:reviewer,admin`)

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/reviewers/{reviewer}/assignments` | Daftar naskah yang ditugaskan ke reviewer |
| GET | `/assignments/{assignment}` | Detail penugasan |
| GET | `/assignments/{assignment}/preview` | Preview file naskah |
| POST | `/assignments/{assignment}/reviews` | Submit nilai + catatan review |
| GET | `/assignments/{assignment}/results` | Hasil review |
| GET | `/rubrics` | Daftar rubrik penilaian |

### Penerbit (`role:penerbit`)

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/publisher/dashboard` | Dashboard penerbit |
| GET | `/publisher/manuscripts` | Daftar naskah masuk pra-cetak |
| GET | `/publisher/manuscripts/{id}` | Detail pemeriksaan naskah |
| POST | `/publisher/manuscripts/{id}/decision` | Keputusan `approved`/`revised` |

### Akses naskah bersama (`role:penulis,penerbit,admin`)

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/manuscripts/{manuscript}` | Detail naskah |
| GET | `/manuscripts/{manuscript}/download` | Download file naskah |

### Notifikasi

| Method | Endpoint | Fungsi |
|---|---|---|
| GET/POST/PUT | `/notification-templates[/{id}]` | Kelola template email |
| GET/DELETE | `/notification-logs[/{id}]`, `GET /notification-logs/summary` | Log pengiriman email + ringkasan |

## Model & Relasi Inti

- `Role ← User → Author` (satu user penulis punya satu author)
- `WillingnessForm`: status `pending|approved|rejected` (+ `rejection_reason`, `admin_notes`)
- `Contract → Author`: status `contract_uploaded|contract_validated|contract_rejected` (+ `validated_by/at`, `draft_deadline`, soft delete)
- `Manuscript → User/Author` + `ManuscriptFile` + `BookMetadata` + `AuthorDocument`
- Review: `Reviewer → ReviewerAssignment → ReviewScore` (+ `ReviewRubric`)
- Penerbit: `PublisherCheck` + `PublisherDecision` per manuscript
- Notifikasi: `NotificationTemplate` + `NotificationLog`; reminder: `Deadline` + `ReminderLog`
- Audit: `StatusLog`, `RevokedToken`

Seeder bawaan: `RoleAndAdminSeeder` (4 role + `SuperAdmin / admin@hibahbuku.ac.id / password123`), `ReviewerModuleSeeder`, `PublisherSeeder`.

## Keputusan Desain Penting

- **Kontrak tidak digenerate sistem** (plotting aslinya optional) — penulis upload PDF sendiri, admin validasi. Penyederhanaan atas arahan dosen agar proyek cepat selesai.
- **Approve kesediaan tidak ada di plotting awal** — tambahan implementasi: admin approve/reject willingness-form, approve otomatis membuat akun.
- **Validasi kontrak memicu deadline draft** H+7 sebagai handoff ke modul naskah.
- **Akun penulis hanya lahir dari approve willingness-form** — endpoint `POST /users` hanya untuk role reviewer/penerbit/admin.

## Setup Lokal

```bash
cp .env.example .env
composer install
php artisan key:generate
# sesuaikan DB_* di .env (default: mysql, database hibah_buku_backend)
php artisan migrate --seed
php artisan serve
```

Antrian email & scheduler (opsional, untuk reminder):

```bash
php artisan queue:listen --tries=1
php artisan schedule:run
```

## Testing

```bash
php artisan test
```

## Lisensi

MIT (kerangka Laravel). Kode aplikasi proyek PBL — lihat riwayat git per branch kelompok untuk atribusi kontribusi.
