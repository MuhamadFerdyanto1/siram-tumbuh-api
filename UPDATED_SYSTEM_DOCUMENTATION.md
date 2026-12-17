# UPDATED SYSTEM DOCUMENTATION — SIRAM TUMBUH
**Integrated Landscape Service Management Platform (Mitra Rizki — Pontianak)**

**Versi:** Enterprise Release v2.0 (Phase 1–4 Completed)  
**Tanggal Pembaruan:** 16 Desember 2026

---

## 1. Gambaran Umum & Arsitektur Terintegrasi

Siram Tumbuh menghubungkan seluruh siklus layanan taman Mitra Rizki Pontianak dalam satu sumber data terpusat (`MySQL: siram_tumbuh`) melalui REST API CodeIgniter 4:

```mermaid
flowchart LR
    WebCust["Customer Web<br>Laravel 12 + Blade + Tailwind v4<br>(:8000)"] -->|"REST API + X-API-KEY<br>+ Bearer Token"| CI4["Backend & Admin Panel<br>CodeIgniter 4.7<br>(:8080)"]
    Flutter["Mobile Apps (Flutter)<br>Customer & Worker App"] -->|"REST API + X-API-KEY<br>+ Bearer Token"| CI4
    CI4 <--> DB[("MySQL 8<br>siram_tumbuh<br>(31 Tabel)")]
    CI4 --> Storage["public/uploads/<br>(avatars, designs, locations,<br>payments, surveys)"]
    CI4 <--> Midtrans["Midtrans Snap<br>& Verified Webhook"]
```

---

## 2. Daftar Modul Lengkap (Phase 1 – Phase 4)

### A. Customer Web (`siram_tumbuh_customer_web` — Laravel 12)
1. **Landing Page & Katalog Publik (`/`, `/layanan`, `/tema/{code}`):**
   - Menampilkan promo, 7 Tema Taman Tropis Pontianak (`T01–T07`), 42 tanaman lengkap (deskripsi, cahaya, air, perawatan, estimasi harga, pertumbuhan, kesesuaian lahan gambut Pontianak), 8 paket layanan (filter & pencarian), 57 katalog referensi harga, dan portofolio.
   - Public API caching (`Cache::remember` 120–180 detik) untuk respons cepat.
2. **SPK SAW Intelligence (`/spk`, `/spk/hitung`, `/spk/export-pdf`, `/tema/bandingkan`):**
   - Filter Tahap 1 (orientasi bidang & kelayakan anggaran maksimal) + Pemeringkatan Tahap 2 (`C1=25%`, `C2=30%`, `C4=20%`, `C5=25%`, `C3=Filter`).
   - **Transparansi Matriks SAW** langsung dari backend (nilai mentah $X_{ij}$, normalisasi $R_{ij}$, pembobotan $W_j \times R_{ij}$, nilai preferensi $V_i$, dan ranking).
   - **Perbandingan Tema** side-by-side hingga 3 tema.
   - **Ekspor RAB PDF** A4 via `barryvdh/laravel-dompdf` dilengkapi keterangan resmi bahwa harga dapat berubah pascasurvei lapangan.
3. **Customer Experience (`/dashboard`, `/profil`, `/favorit`, `/notifikasi`):**
   - Dashboard pelanggan dengan KPI proyek, ringkasan pembayaran, notifikasi terbaru, aktivitas proyek, dan aksi cepat.
   - Manajemen profil lengkap (edit nama, email dengan konfirmasi sensitif, telepon, alamat, upload avatar, ganti password).
   - Wishlist tema favorit terisolasi per akun.
   - Pusat notifikasi dengan badge unread di navbar, filter Semua/Belum Dibaca, Tandai Dibaca, Tandai Semua Dibaca, dan tautan langsung.
4. **Booking, Proyek, Revisi Desain & Pembayaran (`/booking`, `/proyek`, `/proyek/{id}`, `/pembayaran`, `/pembayaran/{id}/invoice`):**
   - Booking pre-filled dari SPK/Paket + unggah foto lokasi.
   - Multi-status proyek konsisten (Booking, Survei, Desain, Pengerjaan, Pembayaran), riwayat perubahan status (`project_status_logs`), **riwayat versi desain** (`design_revisions`, tidak pernah menghapus versi lama), tombol Setujui & Minta Revisi Desain dengan catatan wajib, galeri progres harian.
   - Pembayaran Midtrans Snap & unggah bukti transfer manual, halaman Riwayat Pembayaran, serta unduh **Invoice PDF** resmi Mitra Rizki.
5. **Chat Konsultasi (`/chat`):**
   - Filter per proyek, status pesan (`Terkirim`/`Dibaca`), penanda pesan baru, kirim AJAX tanpa reload, dan polling cerdas berbasis `document.hidden` (6 detik).

### B. Backend, REST API & Admin Panel (`siram_tumbuh_web` — CodeIgniter 4)
1. **Operasional Proyek, Stok & Lapangan:** Proyek klien, jadwal lapangan (`assignments`), absensi (`attendance`), pengajuan material (`material_requests`), laporan harian & pemotongan stok BHP otomatis (`progress_updates`, `inventory_movements`), katalog RAB (+ impor Excel).
2. **Manajemen SPK 7 Tema & 42 Tanaman:** CRUD 7 tema tropis & edit lengkap 42 spesies tanaman di `spk_themes_content.php`.
3. **Booking, Survei & Revisi Desain Admin:** Konfirmasi booking, penjadwalan survei + petugas (`booking_surveys`), upload desain berversi tanpa menimpa versi sebelumnya (`design_revisions`), dan verifikasi/penolakan transfer manual (`payments`).
4. **Business Analytics & Financial Reports:** Panel analitik di `dashboard_content.php` dengan filter tanggal (`Hari Ini`, `Minggu Ini`, `Bulan Ini`, `Tahun Ini`, `Rentang Khusus`), 7 seri analitik aktual, ekspor **Excel (`.xlsx`)** via `PhpSpreadsheet`, dan **Laporan Cetak/PDF**.

---

## 3. Skema Database Terkini (`siram_tumbuh` — 31 Tabel)
- **Inti & Operasional:** `users` (+`avatar`), `projects`, `project_tools`, `progress_updates`, `assignments`, `attendance`, `material_requests`, `catalogs`, `inventory`, `inventory_movements`, `packages`, `promos`, `testimonials`, `messages`.
- **SPK SAW 7 Tema Tropis:** `spk_criteria`, `spk_themes`, `theme_plants` (+8 kolom detail), `theme_costs`, `theme_profiles`, `spk_saw_results` *(6 tema lama telah dihapus permanen)*.
- **Customer Experience, Financials & Audit (Phase 1–4):** `wishlists`, `design_revisions`, `project_status_logs`, `notifications`, `payments`, `booking_surveys`, `audit_logs`.
- **Index Performa:** Secondary indexes aktif pada `projects`, `messages`, `progress_updates`, `catalogs`, `wishlists`, `design_revisions`, `project_status_logs`, `notifications`, `payments`, `booking_surveys`, dan `audit_logs`.

---

## 4. Ringkasan Keamanan, Pengujian & Dokumen Terkait
- **Keamanan:** `X-API-KEY` & `MIDTRANS_SERVER_KEY` di `.env` (`hash_equals`), validasi MIME/ekstensi/ukuran upload + path traversal guard, verifikasi Google ID Token, rate limiting login/register/SPK/chat, IDOR ownership guard (HTTP 403), XSS escaping Blade, CSRF, Midtrans idempotency & amount verification, serta `audit_logs`.
- **Pengujian Terverifikasi:** CI4 Unit & Security Tests **7/7 lulus (35 assertions)**; Laravel Feature, Security & Performance Tests **19/19 lulus (71 assertions)**; Vite build & uji live end-to-end seluruhnya lulus.
- **Indeks Dokumentasi:**
  - `SYSTEM_AUDIT_REPORT.md`
  - `DEVELOPMENT_CHANGELOG.md`
  - `DATABASE_CHANGELOG.md`
  - `API_CHANGELOG.md`
  - `TESTING_REPORT.md`
  - `SECURITY_REPORT.md`
  - `DEPLOYMENT_GUIDE.md`
  - `UPDATED_SYSTEM_DOCUMENTATION.md`
