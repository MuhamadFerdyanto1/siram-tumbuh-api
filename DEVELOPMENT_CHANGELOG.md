# DEVELOPMENT CHANGELOG — SIRAM TUMBUH

## [Phase 1 + Pre-Phase 1] — 2026-12-16

### Pre-Phase 1: Security, Flutter Compatibility & Database Indexes (`siram_tumbuh_web`)
- **Perbaikan Keamanan Upload & Path Traversal:** `app/Controllers/Api/Upload.php` kini memvalidasi ekstensi/MIME whitelist (`jpg, jpeg, png, webp, pdf`), batas ukuran 5 MB, serta memproteksi `serve()` dengan `basename()` + `realpath()`.
- **Externalisasi Secret ke Environment:** `ApiAuthFilter.php` membaca `SIRAM_API_KEY` via `env()` dengan `hash_equals()`; `Midtrans.php` membaca `MIDTRANS_SERVER_KEY` & `MIDTRANS_IS_PRODUCTION` via `env()` dengan `hash_equals()`.
- **Pembersihan Route & File Nyasar:** Menghapus route darurat tidak terautentikasi `GET /setup-db` dari `app/Config/Routes.php` dan menghapus file nyasar `app/Controllers/Api/siram_tumbuh_customer.code-workspace`.
- **Kompatibilitas Flutter SPK:** Menambahkan kembali alias field `tema_rekomendasi`, `deskripsi`, `estimasi_range`, `rincian_biaya`, dan `detail_material` pada response `POST /api/spk/calculate-saw` di `app/Controllers/Api/Spk.php` tanpa mengubah struktur 7 tema tropis baru.

### Phase 1: Customer Experience (`siram_tumbuh_web` + `siram_tumbuh_customer_web`)
1. **Customer Dashboard (`/dashboard`):** Pusat aktivitas pelanggan menampilkan ringkasan profil/avatar, KPI (Total Proyek, Proyek Aktif, Proyek Selesai, Menunggu Konfirmasi), ringkasan status pembayaran, notifikasi terbaru, aktivitas proyek terbaru, dan aksi cepat dari data REST API aktual.
2. **Customer Profile Management (`/profil`):** Edit nama, email (dengan konfirmasi eksplisit perubahan email & sinkronisasi otomatis ke proyek milik akun), telepon, alamat, upload foto profil (`avatar` maks 3 MB), dan ganti password dengan verifikasi password lama.
3. **Wishlist Tema Favorit (`/favorit`):** Simpan/hapus tema taman tropis favorit terisolasi per akun (`user_id`), terintegrasi di halaman Katalog Layanan, Detail Tema, dan halaman khusus Wishlist.
4. **Design Revision & Enhanced Project Detail (`/proyek/{id}` + Admin CI4):**
   - Tampilan multi-status proyek terpadu (Booking, Jadwal Survei, Desain, Pengerjaan, Pembayaran) dan riwayat perubahan status (`project_status_logs`).
   - Alur penuh revisi desain berversi (`design_revisions`): Admin mengunggah versi desain baru tanpa menghapus versi sebelumnya; pelanggan melihat riwayat versi, dapat memilih **Setujui Desain** atau **Minta Revisi** dengan catatan wajib; Admin menerima catatan revisi di panel `detail_content.php` dan mengunggah versi revisi baru.
5. **Notification Center (`/notifikasi` + Navbar Badge):** Pusat notifikasi pelanggan dengan filter Semua/Belum Dibaca, Tandai Dibaca, Tandai Semua Dibaca, link langsung ke halaman proyek/chat, serta trigger otomatis di backend untuk booking diterima, jadwal survei, desain/revisi tersedia, persetujuan desain, bukti/konfirmasi pembayaran, progres lapangan, proyek selesai, dan pesan chat admin.

## [Phase 2 — SPK Intelligence] — 2026-12-16
1. **Transparansi Matriks Perhitungan SPK SAW:** `POST /api/spk/calculate-saw` di `Spk.php` kini mengembalikan objek `calculation_detail` (input pelanggan, bobot kriteria, nilai maksimum, matriks nilai mentah $X_{ij}$, normalisasi $R_{ij}$, hasil perkalian $W_j \times R_{ij}$, nilai preferensi $V_i$, dan ranking untuk seluruh alternatif layak) tanpa mengubah bobot (`C1=25%`, `C2=30%`, `C4=20%`, `C5=25%`, `C3=Filter`). Ditampilkan langsung di `/spk` tanpa perhitungan ulang di frontend.
2. **Perbandingan Tema Side-by-Side (`/tema/bandingkan`):** Pelanggan dapat memilih dan membandingkan maksimal 3 tema dari 7 tema tropis aktif berdasarkan deskripsi, kesesuaian lahan Pontianak, cahaya (C1), perawatan (C2), kapasitas luas (C4), fungsi (C5), estimasi RAB/m² per komponen, kelebihan/keterbatasan, dan daftar tanaman.
3. **Peningkatan Detail 42 Tanaman (`theme_plants`):** Menambahkan 8 atribut botani & harga (`photo_url`, `description`, `light_need`, `water_need`, `maintenance_level`, `estimated_price`, `growth_character`, `pontianak_suitability`), mengisi seluruh 42 spesies via `SpkPlantDetailsSeeder`, menambahkan pengelolaan edit/tambah tanaman di Admin CI4 (`PUT /api/spk/themes/plant/{id}`), dan menampilkan kartu detail lengkap di `/tema/{code}`.
4. **Ekspor RAB PDF (`POST /spk/export-pdf`):** Memasang `barryvdh/laravel-dompdf` (`^3.1`) dan template cetak A4 `resources/views/spk/pdf.blade.php` berisi identitas pelanggan, kondisi lahan & preferensi, Top-3 rekomendasi + ranking, rincian 4 komponen RAB, daftar tanaman, informasi Mitra Rizki, serta keterangan resmi bahwa harga dapat berubah setelah survei lapangan.

## [Phase 3 — Business Management & Financials] — 2026-12-16
1. **Payment Ledger & Midtrans Security Hardening (`siram_tumbuh_web`):**
   - Menambahkan tabel `payments` (`invoice_number` & `order_id` unik) dan `PaymentModel`.
   - Memperkuat `Midtrans::handleNotification()` dengan validasi JSON aman, signature `hash_equals()`, verifikasi kesesuaian `gross_amount`, pencegahan duplicate callback (idempotency), pencatatan payload & sinkronisasi status proyek + notifikasi otomatis.
   - Unggah bukti transfer manual di `Projects::uploadPaymentProof()` otomatis mencatat transaksi ke `payments` (`status=verifying`), dan Admin dapat memverifikasi/menolak melalui `POST /api/payments/{id}/verify` & `/reject`.
2. **Payment History & Invoice PDF Pelanggan (`siram_tumbuh_customer_web`):**
   - Halaman `/pembayaran` (`CustomerController@payments`) menampilkan nomor invoice, order ID, proyek, tanggal, metode, nominal, status, bukti pembayaran, dan unduh Invoice PDF.
   - Route `/pembayaran/{id}/invoice` menghasilkan Invoice PDF A4 resmi Mitra Rizki (`customer/invoice_pdf.blade.php`) dengan validasi kepemilikan ketat (HTTP 403 IDOR guard).
3. **Booking & Survey Management (`siram_tumbuh_web`):**
   - Menambahkan tabel `booking_surveys` dan `Bookings.php` (`GET /api/bookings`, `POST /api/bookings/{id}/confirm`, `POST /api/bookings/{id}/schedule-survey`, `POST /api/bookings/{id}/upload-survey-doc`) plus kontrol langsung di detail proyek Admin CI4 (`detail_content.php`).
4. **Admin Business Analytics & Financial Reports (`siram_tumbuh_web`):**
   - Menambahkan `Analytics.php` (`GET /api/analytics/summary`, `GET /api/reports/financial/excel` via `phpoffice/phpspreadsheet`, `GET /api/reports/financial/print`) dengan filter periode (`today`, `week`, `month`, `year`, `all`, `custom`) dan panel Analitik Bisnis di `dashboard_content.php`.
   - Secara eksplisit menandai `operational_expenses_available: false` agar pendapatan kotor tidak diasumsikan sebagai laba bersih sebelum data pengeluaran dicatat.

## [Phase 4 — System Optimization & Production Readiness] — 2026-12-16
1. **Chat Enhancement:** Penambahan `POST /api/chat/mark-customer-read`, validasi panjang & role pesan di `Chat.php`, tampilan status pesan (`Terkirim`/`Dibaca`), kirim AJAX tanpa reload halaman, dan optimasi polling berbasis `document.hidden` (6 detik) di `chat.blade.php`.
2. **Security Hardening:**
   - Tabel `audit_logs` + `AuditLogModel::record()` mencatat login sukses/gagal, ganti password, verifikasi/penolakan pembayaran, dan webhook Midtrans.
   - Verifikasi Google ID Token di `Auth::loginWithGoogle()` (`oauth2.googleapis.com/tokeninfo`).
   - Rate limiting pada Laravel (`throttle:10,1` auth/password, `throttle:20,1` SPK/booking, `throttle:30,1` chat) dan CI4 (`Services::throttler()` pada login).
   - Pengarsipan 12 script utilitas root CI4 ke `writable/legacy_scripts/`.
3. **Performance Optimization:** Public API caching (`Cache::remember` 120–180s) pada `HomeController` (hanya menyimpan respons sukses) dan `connectTimeout(3)` pada `SiramApiClient`.
4. **Final Enterprise Documentation:** Menambahkan `DEPLOYMENT_GUIDE.md` dan `UPDATED_SYSTEM_DOCUMENTATION.md` serta memfinalisasi seluruh changelog, laporan keamanan, dan laporan pengujian.
