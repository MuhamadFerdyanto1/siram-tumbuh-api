# SYSTEM AUDIT REPORT — SIRAM TUMBUH
**Integrated Landscape Service Platform (Mitra Rizki — Pontianak)**

- **Tanggal Audit:** 16 Desember 2026
- **Cakupan Audit:**
  1. Backend & Admin Panel — `C:\Users\User\siram_tumbuh_web` (CodeIgniter 4.7.2 + MySQL `siram_tumbuh`)
  2. Customer Web — `C:\Users\User\siram_tumbuh_customer_web` (Laravel 12.77 + Blade + Tailwind CSS v4 + Vite 7.3)
  3. Customer Mobile App — `C:\Users\User\siram_tumbuh_customer` (Flutter + Riverpod + GoRouter)
- **Prinsip Audit:** *Improve, Don't Rebuild* — mempertahankan fondasi arsitektur, kontrak API lintas aplikasi, dan sistem SPK SAW 7 Tema Tropis.

---

## 1. Kondisi Sistem Saat Ini (Executive Summary)

| Layer | Status Saat Ini | Ringkasan |
|---|---|---|
| **Backend & Admin (CI4)** | Berjalan (`localhost:8080`) | 20 API Controllers, 22 Models, 25 Migrations, 15 Admin View Sections. SPK SAW sudah di-upgrade ke 7 Tema Tropis (`T01–T07`) dan 6 tema lama telah dihapus. |
| **Database (`siram_tumbuh`)** | Aktif (24 tabel) | Data inti terisi: 7 tema tropis, 42 tanaman, 5 kriteria SAW, 8 paket, 2 promo, 57 katalog, 4 testimoni, 8 user, 2 proyek, 79 pesan chat. |
| **Customer Web (Laravel)** | Berjalan (`127.0.0.1:8000`) | 4 Controllers, 1 Middleware, 1 REST API Client, 19 routes, 10 views + 4 Blade components, terhubung live ke CI4 API (`X-API-KEY` + Bearer Session). |
| **Mobile App (Flutter)** | Eksisting | 44 file fitur (`auth`, `catalog`, `booking`, `projects`, `spk`, `chat`, `notifications`, `profile`). Memakai API CI4 langsung (`X-API-KEY`). |
| **Automated Tests** | Parsial | CI4: 3 unit tests SPK (`SpkSevenThemesTest`). Laravel: 6 tests (`CustomerWebTest`). Belum ada integration/security/Midtrans test. |

---

## 2. Inventaris Fitur: Sudah Berfungsi vs Belum Tersedia

### A. Fitur yang Sudah Berfungsi
1. **Katalog & B2C (CI4 + Laravel + Flutter):** Banner promo, 8 paket layanan (dengan filter kategori & pencarian), 57 katalog tanaman/material (dengan impor Excel di Admin), 4 testimoni/portofolio.
2. **SPK SAW 7 Tema Tropis (`T01–T07`):** Filter Tahap 1 (orientasi bidang & anggaran maksimal) + Pemeringkatan Tahap 2 (`C1=25%`, `C2=30%`, `C4=20%`, `C5=25%`) + penyimpanan hasil ke `spk_saw_results` + CRUD tema & tanaman di Admin CI4.
3. **Booking & Proyek Dasar:** Pemesanan survei (`POST /api/projects`), daftar proyek per email, detail proyek (timeline, RAB, foto lokasi, galeri progres harian), persetujuan desain 2D (`approve-design`), upload foto lokasi & bukti transfer manual.
4. **Pembayaran Midtrans Dasar:** Inisiasi transaksi Snap (`POST /api/projects/{id}/pay`) dan webhook update status proyek (`POST /api/midtrans/notification`).
5. **Chat Konsultasi:** Kirim/baca pesan per pelanggan & proyek (`GET /api/chat`, `POST /api/chat/send`, polling 8 detik di Laravel Web).
6. **Operasional Lapangan (Admin CI4 + Worker App):** Penugasan (`assignments`), absensi (`attendance`), pengajuan material (`material_requests`), stok/alat (`inventory`, `project_tools`, `inventory_movements`), laporan harian + potong stok BHP (`progress_updates`).

### B. Fitur yang Belum Tersedia (Gap terhadap Target Enterprise)
| Fase | Modul | Status Saat Ini |
|---|---|---|
| **Phase 1** | **Customer Dashboard** | Belum ada (login langsung ke `/proyek`; belum ada KPI proyek, status bayar, aktivitas, notifikasi, quick action) |
| **Phase 1** | **Customer Profile Management** | Belum ada di Laravel Web; tabel `users` belum memiliki kolom `avatar`; belum ada endpoint aman khusus ganti profil/password sendiri |
| **Phase 1** | **Design Revision** | Baru ada `approve-design`; belum ada tabel riwayat revisi (`design_revisions`), belum ada tombol/catatan revisi pelanggan & upload desain revisi di Admin |
| **Phase 1** | **Notification Center** | Belum ada tabel `notifications` maupun API notifikasi (Flutter saat ini masih memalsukan notifikasi dengan `customer_name: 'User Test'`) |
| **Phase 1** | **Wishlist Tema Favorit** | Belum ada tabel `wishlists`, endpoint API, maupun UI simpan favorit |
| **Phase 2** | **Transparansi Matriks SAW** | Backend belum mengembalikan matriks nilai mentah, matriks normalisasi $R_{ij}$, dan rincian perkalian bobot $W_j \times R_{ij}$ per alternatif |
| **Phase 2** | **Theme Comparison (≤3 Tema)** | Belum ada halaman perbandingan side-by-side maksimal 3 tema |
| **Phase 2** | **Plant Recommendation Detail (42 Tanaman)** | `theme_plants` baru punya 3 kolom (`local_name`, `scientific_name`, `planting_treatment`); belum ada foto, kebutuhan air/cahaya, estimasi harga, dll. |
| **Phase 2** | **RAB PDF Export** | Belum ada generator PDF hasil SPK SAW (butuh library seperti `barryvdh/laravel-dompdf`) |
| **Phase 3** | **Payment History & Invoice PDF** | Belum ada tabel `payments` / `payment_transactions` dan generator Invoice PDF |
| **Phase 3** | **Admin Business Analytics & Financial Reports** | Dashboard CI4 belum memiliki grafik analitik filter tanggal, rasio konversi booking→proyek, laporan piutang, dan ekspor PDF/Excel keuangan |
| **Phase 3** | **Booking & Project Management Lanjutan** | Belum ada tabel riwayat perubahan status (`project_status_logs`), catatan/dokumentasi survei terstruktur, dan konfirmasi booking terpisah |
| **Phase 4** | **Chat Optimization / Real-Time, Hardening, Caching** | Polling 8s tanpa cek `document.hidden` & unread badge di Customer Web; security hardening & database indexing belum diterapkan |

---

## 3. Audit Database Aktual (`siram_tumbuh` — 24 Tabel)

| Tabel | Baris | Index | Temuan Audit |
|---|---:|---:|---|
| `projects` | 2 | **1 (PK saja)** | **Kurang index** pada `klien_email`, `status`, `is_archived`, `created_at`. Data `survey`, `timeline`, `rabItems` disimpan sebagai JSON text. |
| `messages` | 79 | **1 (PK saja)** | **Kurang index** pada `(project_id, id)`, `(customer_name, is_read, sender_role)`. Relasi masih berbasis string `customer_name`, rawan bentrok bila dua pelanggan bernama sama. |
| `progress_updates` | 0 | **1 (PK saja)** | **Kurang index** pada `project_id` dan `status`. |
| `catalogs` | 57 | **1 (PK saja)** | **Kurang index** pada `kategori` dan `nama`. |
| `users` | 8 | 2 | Belum ada kolom `avatar` / `photo_url`. |
| `spk_themes` / `theme_plants` / `theme_costs` / `theme_profiles` / `spk_saw_results` | 7 / 42 / 7 / 7 / 5 | 2 per tabel | Skema 7 tema tropis sudah bersih & relasional. `spk_saw_results` belum menyimpan `user_id` atau snapshot matriks normalisasi. |
| `spk_nodes` / `spk_options` / `spk_dataset` | 9 / 20 / 0 | 1–2 | Tabel warisan C4.5 masih tersisa di DB; aman dibiarkan dulu selama modul C4.5 di Admin CI4 belum diputuskan untuk dipensiunkan. |

---

## 4. Temuan Kerentanan Keamanan (Security Audit)

| Tingkat | Lokasi | Masalah | Dampak | Solusi |
|---|---|---|---|---|
| **CRITICAL** | `siram_tumbuh_web/app/Controllers/Api/Upload.php` | `index()` tidak memvalidasi MIME, ekstensi, atau ukuran file; `serve($filename)` memakai `$path = FCPATH . 'uploads/' . $filename` tanpa `basename()`/`realpath()`. | Remote Code Execution (upload `.php`) & Path Traversal / LFI (baca `.env`). | Whitelist ekstensi/MIME (`jpg,jpeg,png,webp,pdf`), batas 5 MB, gunakan `basename()` + validasi `realpath()` di dalam `uploads/`. |
| **CRITICAL** | `siram_tumbuh_web/app/Controllers/Api/Auth.php` | `loginWithGoogle()` langsung mempercayai `email` & `name` dari body request tanpa verifikasi Google ID Token. | Account Takeover untuk akun mana pun cukup dengan mengirim email korban. | Wajib verifikasi `id_token` ke Google tokeninfo/OAuth sebelum menerbitkan token sesi. |
| **CRITICAL** | `ApiAuthFilter.php`, `Midtrans.php`, `Auth.php` | `X-API-KEY`, Midtrans `serverKey`, dan fallback HMAC secret di-hardcode di source code. | Kebocoran kredensial jika repositori dibagikan. | Pindahkan seluruh secret ke `.env` CI4 (`env('SIRAM_API_KEY')`, `env('MIDTRANS_SERVER_KEY')`, `env('encryption.key')`). |
| **HIGH** | `siram_tumbuh_web/app/Config/Filters.php` & `Users.php`, `Projects.php` | `ApiAuthFilter` hanya mengecek `X-API-KEY` statis, belum memverifikasi Bearer token/role. `PUT /api/users/{id}` mengizinkan perubahan kolom `role` dan `status` tanpa cek admin. | Privilege escalation & IDOR langsung pada REST API bila `X-API-KEY` bocor dari APK Flutter. | Tambahkan middleware Bearer token & RBAC (`admin`, `client`, `worker`) + endpoint khusus `/api/auth/profile` yang mengunci kolom `role`/`status`. |
| **HIGH** | `siram_tumbuh_web/app/Config/Routes.php` & root folder CI4 | Route darurat `GET /setup-db` terbuka tanpa autentikasi + 12 script lepas di root (`drop.php`, `fix_db.php`, `clear_migrations.php`, `inject_data.php`, dll.) + file nyasar `app/Controllers/Api/siram_tumbuh_customer.code-workspace`. | Risiko destruksi database bila ter-deploy. | Hapus route `/setup-db`, arsipkan/hapus 12 script lepas & file `.code-workspace` nyasar. |
| **HIGH** | `siram_tumbuh_web/app/Controllers/Api/Midtrans.php` | Tidak memakai `hash_equals()`, tidak ada tabel transaksi/idempotency check, tidak memverifikasi `gross_amount` vs total RAB. | Duplicate webhook processing & manipulasi status pembayaran. | Buat tabel `payments`, validasi `hash_equals()` + `gross_amount`, cek idempotency `order_id` + `transaction_status`, catat log webhook. |
| **MEDIUM** | CI4 & Laravel | Belum ada rate limiting pada `/login`, `/register`, `/spk/hitung`, `/chat/send`, dan endpoint upload. | Rentan brute-force & spam. | Aktifkan `ThrottleRequests` Laravel & Throttler CI4 pada endpoint sensitif. |

---

## 5. Analisis Ketergantungan Antarmodul & Dampak terhadap Flutter (CRITICAL)

### Dependency Map
```mermaid
flowchart TD
    DB[(MySQL: siram_tumbuh)]
    CI4_API[CI4 REST API /api/*]
    CI4_ADMIN[CI4 Admin Panel Web]
    LARAVEL[Laravel Customer Web]
    FLUTTER[Flutter Customer & Worker App]

    DB <--> CI4_API
    CI4_ADMIN --> CI4_API
    LARAVEL -->|"X-API-KEY + Bearer"| CI4_API
    FLUTTER -->|"X-API-KEY + Bearer"| CI4_API
```

### Temuan Kritis Kompatibilitas Flutter
1. **Kontrak Response SPK SAW (`siram_tumbuh_customer/lib/features/spk/data/models/spk_models.dart`):**
   - Flutter membaca key `tema_rekomendasi`, `deskripsi`, `match_percentage`, `rincian_biaya`, `detail_material`, `estimasi_range` pada setiap item `recommendations[]`.
   - Setelah upgrade ke 7 Tema Tropis di `Spk.php`, key baru memakai `theme_name`, `description`, `cost_breakdown`, `estimated_rab_min`, `estimated_rab_max`.
   - **Solusi Wajib (Zero-Breaking):** Tambahkan kembali field alias kompatibel (`tema_rekomendasi`, `deskripsi`, `estimasi_range`, `rincian_biaya`, `detail_material`) pada response `Spk::calculateSaw()` di samping struktur 7-tema baru agar **Laravel Web & Flutter App keduanya berjalan mulus**.
2. **Kontrak Proyek Flutter (`project_remote_data_source.dart`):**
   - Flutter membaca `survey.desain_2d`, `survey.mapping_2d`, `survey.desain_2d_status`, `survey.foto_lokasi`, `survey.koordinat_lokasi`, `bukti_pembayaran`, `rabItems`, `timeline`.
   - Fitur **Design Revision** wajib tetap mempertahankan key `survey.desain_2d` dan `survey.desain_2d_status` (sebagai pointer desain aktif) sambil menyimpan histori lengkap di tabel baru `design_revisions` agar Flutter tidak pecah.
3. **Kontrak Notifikasi Flutter (`notification_screen.dart`):**
   - Saat ini Flutter belum punya API notifikasi (masih query `/chat?customer_name=User Test` + baca daftar proyek). Menambah endpoint standar `GET /api/notifications` + `POST /api/notifications/{id}/read` langsung bermanfaat bagi Web Laravel maupun Flutter.
4. **Kontrak API Key (`AppConstants.apiKey`):**
   - Pemindahan `X-API-KEY` ke `.env` di CI4 harus tetap mempertahankan nilai kompatibel selama migrasi agar APK Flutter yang sedang dipakai tidak langsung putus.

---

## 6. Masalah Teknis, Duplikasi Kode & Performa

1. **Sequential API Waterfall di Laravel Customer Web:**
   - `HomeController@index()` melakukan **4 request HTTP berurutan** (`promos`, `spk/themes`, `packages`, `testimonials`) setiap page load tanpa caching maupun `Http::pool()`.
   - `HomeController@services()` melakukan **3 request HTTP berurutan** (`packages`, `spk/themes`, `catalogs`).
   - **Perbaikan:** Gunakan `Cache::remember` singkat (60–300 detik) untuk data publik yang jarang berubah (`spk/themes`, `spk/criteria`, `promos`, `testimonials`) atau `Http::pool()` paralel.
2. **Duplikasi Logika & Error Handling Parsial:**
   - Kalkulasi total RAB proyek (`sum(qty * harga)`) terduplikasi di 3 tempat: `Midtrans.php`, Laravel `CustomerController.php`, dan Flutter `project_remote_data_source.dart`.
   - `HomeController` hanya menampilkan banner offline saat `status === 503`; error `401`/`500` dari CI4 tidak menampilkan pesan error yang jelas.
   - `CustomerController@chat` melakukan polling 8 detik terus-menerus walau tab browser sedang tidak aktif (`document.hidden`).
3. **N+1 / Full-Table Scan Potensial di CI4:**
   - `Projects::index()` tanpa `?email=` melakukan `findAll()` tanpa pagination.
   - `Users::index()`, `Catalogs::index()`, dan `Chat::index()` belum memiliki pagination dan berjalan di tabel tanpa index sekunder.

---

## 7. Urutan Implementasi & Rencana Terperinci (Phase 1 – Phase 4)

### Quick-Win Keamanan & Kompatibilitas (Pre-Phase 1 — Wajib & Paling Aman)
Sebelum membangun fitur baru, lakukan 4 perbaikan kecil berisiko rendah namun berdampak paling besar:
1. Perbaiki kerentanan **CRITICAL** `Upload.php` (validasi MIME/ekstensi/ukuran + proteksi path traversal `basename()`/`realpath()`).
2. Tambahkan **field alias kompatibel Flutter** pada `Spk::calculateSaw()` (`tema_rekomendasi`, `deskripsi`, `estimasi_range`, `rincian_biaya`, `detail_material`).
3. Pindahkan `X-API-KEY` (`ApiAuthFilter.php`) & `MIDTRANS_SERVER_KEY` (`Midtrans.php`) ke `.env` CI4 dengan fallback aman + hapus route `/setup-db`.
4. Tambahkan migrasi **database indexes** untuk `projects`, `messages`, `progress_updates`, dan `catalogs`.

### PHASE 1 — Customer Experience (Fokus Pertama)
Urutan pengerjaan paling aman & berdampak terbesar:
1. **Customer Dashboard (`/dashboard`)** — Agregasi proyek, status pembayaran, notifikasi terbaru, dan quick action dari REST API (setelah login arahkan ke `/dashboard`).
2. **Customer Profile Management (`/profil`)** — Migrasi kolom `avatar` di `users`, endpoint CI4 aman `GET/PUT /api/auth/profile` + `POST /api/auth/avatar` + `PUT /api/auth/password` (terproteksi Bearer token, mengunci kolom `role`/`status`), dan halaman Edit Profil & Ganti Password di Laravel.
3. **Wishlist Tema Favorit (`/favorit`)** — Migrasi tabel `wishlists(id, user_id, theme_id, created_at)`, endpoint `GET/POST/DELETE /api/wishlists`, tombol simpan favorit di kartu/detail tema, dan halaman daftar favorit di Laravel.
4. **Design Revision** — Migrasi tabel `design_revisions(id, project_id, version, design_url, status, customer_notes, admin_notes, created_by, created_at, updated_at)` + `project_status_logs`, endpoint `GET /api/projects/{id}/design-revisions`, `POST /api/projects/{id}/request-revision`, `POST /api/projects/{id}/upload-design`, UI di Customer Web & Admin CI4 (tanpa menghapus desain sebelumnya).
5. **Notification Center (`/notifikasi`)** — Migrasi tabel `notifications(id, user_id, project_id, type, title, body, link_url, is_read, read_at, created_at)`, helper trigger notifikasi otomatis saat booking, desain diunggah/revisi/disetujui, pembayaran, progres diperbarui, dan chat baru; endpoint `GET /api/notifications`, `POST /api/notifications/{id}/read`, `POST /api/notifications/read-all`; badge unread di navbar + halaman pusat notifikasi.

### PHASE 2 — SPK Intelligence
1. **Transparansi Matriks SAW**: Tambah blok `calculation_detail` (input, raw matrix, normalized matrix $R_{ij}$, bobot $W_j$, weighted score $W_j \times R_{ij}$, skor akhir $V_i$) langsung dari `Spk::calculateSaw()` + tampilan tabel transparan di `/spk`.
2. **Perbandingan Tema (`/tema/bandingkan`)**: Bandingkan maksimal 3 tema side-by-side (deskripsi, lahan, cahaya, perawatan, luas, fungsi, RAB, daftar tanaman, keunggulan/keterbatasan).
3. **Detail 42 Tanaman**: Migrasi kolom tambahan di `theme_plants` (`photo_url`, `description`, `light_need`, `water_need`, `maintenance_level`, `estimated_price`, `growth_character`, `pontianak_suitability`) + seeder data aktual + pengelolaan di Admin CI4.
4. **Export RAB PDF**: Pasang `barryvdh/laravel-dompdf` di Laravel + route `POST /spk/export-pdf` mencetak identitas pelanggan, kondisi lahan, ranking, rincian RAB, 6 tanaman, disclaimer survei lapangan, dan info Mitra Rizki.

### PHASE 3 — Business Management & Financials
1. **Payment Ledger & Midtrans Hardening**: Migrasi tabel `payments` (`order_id` unique, `project_id`, `user_id`, `invoice_number`, `amount`, `method`, `status`, `proof_url`, `raw_payload`, `paid_at`), idempotency webhook, `hash_equals()`, verifikasi nominal.
2. **Payment History & Invoice PDF**: Halaman `/pembayaran` & unduh Invoice PDF unik per transaksi/proyek di Laravel.
3. **Admin Analytics, Booking/Project Management & Financial Reports (CI4)**: Endpoint analitik agregasi (`GET /api/analytics/summary`) dengan filter rentang tanggal, visualisasi grafik di Admin CI4, konfirmasi booking & penjadwalan survei terstruktur, laporan keuangan + ekspor PDF & Excel (memakai `phpoffice/phpspreadsheet` yang sudah terpasang).

### PHASE 4 — System Optimization & Production Readiness
1. **Chat Enhancement**: Penanda pesan belum dibaca di Customer Web, optimasi polling (`document.hidden`), filter per proyek, dan evaluasi/implementasi WebSocket/Laravel Reverb bila infrastruktur target mendukung.
2. **Full Security Hardening**: Enforcement Bearer RBAC pada seluruh endpoint CI4, verifikasi Google ID Token, rate limiting, audit logging, HTTPS/session production config.
3. **Performance & Full QA Suite**: Caching API publik, `Http::pool()`, pagination, image optimization, serta pemenuhan lengkap Unit, Feature, Integration, dan Security Tests + seluruh 8 dokumen wajib (`DEVELOPMENT_CHANGELOG.md`, `DATABASE_CHANGELOG.md`, `API_CHANGELOG.md`, `TESTING_REPORT.md`, `SECURITY_REPORT.md`, `DEPLOYMENT_GUIDE.md`, `UPDATED_SYSTEM_DOCUMENTATION.md`).

---

## 8. Fitur Pertama yang Direkomendasikan untuk Eksekusi Segera

1. **Pre-Phase 1 Security & Compatibility Patch** (aman, cepat, menutup 3 celah CRITICAL & menjaga kompatibilitas SPK Flutter).
2. Dilanjutkan **Phase 1 secara bertahap**:
   - Step 1A: **Customer Dashboard + Edit Profile & Password + Avatar**
   - Step 1B: **Wishlist Tema Favorit**
   - Step 1C: **Design Revision (Customer Web + Admin CI4)**
   - Step 1D: **Notification Center terintegrasi trigger backend**
