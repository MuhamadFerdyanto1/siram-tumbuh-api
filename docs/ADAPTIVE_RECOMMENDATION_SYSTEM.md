# Adaptive Landscape Recommendation System — Siram Tumbuh

**Tanggal Pembaruan:** 17 Desember 2026  
**Arsitektur:** CodeIgniter 4.7.2 (Backend REST API & Admin Panel) + Laravel 12 (Customer Web) + Flutter (Mobile App) + MySQL (`siram_tumbuh`)  
**Prinsip Pengembangan:** *IMPROVE, DON'T REBUILD* — 100% backward-compatible dengan 7 tema katalog existing (`T01`–`T07`), bobot SAW existing, booking, pembayaran, chat, pengelolaan proyek, dan kontrak API Flutter.

---

## 1. Dokumentasi Sistem & Arsitektur

Sistem rekomendasi taman ditingkatkan dari pemeringkatan 7 tema statis menjadi **Adaptive Landscape Recommendation System** dengan pendekatan hybrid deterministik (**Rule-Based + SAW + Adaptive Component Composition**, bukan klaim AI):

```text
[Customer Web / Flutter]
          │
          ▼  (Single Source of Truth: Backend CI4)
POST /api/recommendations/evaluate
          │
          ▼
[RecommendationOrchestrator]
  ├─ Tahap 1: InputValidatorService         (validasi range, nilai kosong, deteksi kontradiksi)
  ├─ Tahap 2: EnvironmentalProfileResolver  (cek profil wilayah, override input, anti-asumsi Pontianak)
  ├─ Tahap 3: CompatibilityEvaluator        (compatible | compatible_with_adjustment | needs_validation | not_recommended)
  ├─ Tahap 4: HardConstraintFilter          (orientasi, C3 anggaran hard filter, kompatibilitas serius, skala besar)
  ├─ Tahap 5: SawRankingService             (C1=25%, C2=30%, C4=20%, C5=25% + matriks X, R, V transparan)
  └─ Tahap 6: AdaptiveCompositionService    (rakit konsep 'generated' dari komponen approved admin, atau fallback 'custom_request')
```

### Tiga Jenis Hasil Rekomendasi
1. **`catalog`** — Rekomendasi berasal dari 7 tema katalog resmi (`spk_themes`). Dapat langsung masuk ke halaman detail tema, ekspor PDF RAB, dan booking proyek.
2. **`generated`** — Konsep adaptif yang dirakit dari komponen disetujui admin (`landscape_components` + `component_plants` + `component_materials`) ketika katalog tidak cocok. Ditandai eksplisit sebagai **konsep konseptual (bukan desain final tervalidasi)** lengkap dengan catatan keterbatasan dan tingkat keyakinan biaya.
3. **`custom_request`** — Fallback ketika kebutuhan tidak layak secara anggaran/lingkungan/skala besar atau komponen belum mencukupi. Pelanggan mendapat penjelasan alasan, alternatif penyesuaian (misal pengerjaan bertahap), dan dapat menyimpan permintaan konsultasi khusus ke database untuk ditindaklanjuti admin.
4. *(Intermediary)* **`clarification_needed`** — Dikembalikan ketika terdeteksi kontradiksi input (misal area `indoor` dengan cahaya penuh level `5`, atau kombinasi fungsi yang saling bertentangan) disertai opsi perbaikan 1-klik atau opsi lanjut dengan catatan.

---

## 2. Dokumentasi Database

### Migrasi Baru (3 Modul, 18 Tabel, InnoDB `utf8mb4_general_ci`)
Seluruh tabel lama (`users`, `projects`, `catalogs`, `spk_themes`, `theme_profiles`, `theme_costs`, `theme_plants`, `spk_criteria`, `spk_saw_results`, `booking_surveys`, dll.) **tidak dihapus dan tidak diubah strukturnya secara breaking**.

1. [`2026-12-18-000001_CreateEnvironmentalAndMasterLandscapeTables.php`](../app/Database/Migrations/2026-12-18-000001_CreateEnvironmentalAndMasterLandscapeTables.php)
   - `environmental_profiles` — Profil iklim, suhu, kelembapan, curah hujan, tanah dominan, drainase, ketersediaan air, risiko banjir, sumber data, status validasi (`draft`, `needs_review`, `verified`, `deprecated`), catatan ketidakpastian, soft delete.
   - `environmental_profile_regions` — Pemetaan wilayah (`country`, `province`, `city_regency`, `district`) dengan `match_priority`.
   - `landscape_styles` — Master gaya desain dinamis dikelola admin (10 gaya awal).
   - `landscape_functions` — Master fungsi taman utama/tambahan + pemetaan legacy `F1`–`F5` (10 fungsi awal).
   - `theme_landscape_mappings` — Jembatan non-breaking antara `spk_themes` (7 tema existing) dengan `landscape_styles` & `landscape_functions`.
   - `spk_configurations` — Versioning konfigurasi bobot SPK SAW (`SAW-V1-LEGACY`, `SAW-V2-ADAPTIVE`, threshold skala besar).
2. [`2026-12-18-000002_CreateLandscapeComponentsAndRulesTables.php`](../app/Database/Migrations/2026-12-18-000002_CreateLandscapeComponentsAndRulesTables.php)
   - `landscape_components` — Komponen taman modular (hardscape, softscape, water feature, drainage, irrigation, lighting, layout) dengan status persetujuan admin (`approval_status`), kebutuhan cahaya/perawatan, dan rentang estimasi biaya.
   - `plant_environment_requirements` — Profil kompatibilitas lingkungan 28 tanaman (terhubung ke `catalogs`/`theme_plants`): kategori, cahaya min/max, air, drainase, kesesuaian indoor/outdoor, toleransi tanah/genangan, perawatan.
   - `component_plants` & `component_materials` — Relasi tanaman dan material per komponen.
   - `landscape_compatibility_rules` — Aturan kompatibilitas lingkungan yang dapat diaktifkan/dinonaktifkan admin.
3. [`2026-12-18-000003_CreateRecommendationSessionsAndCustomRequestsTables.php`](../app/Database/Migrations/2026-12-18-000003_CreateRecommendationSessionsAndCustomRequestsTables.php)
   - `recommendation_sessions`, `recommendation_inputs`, `recommendation_results`, `recommendation_result_items`, `recommendation_explanations` — Penyimpanan relasional terstruktur (audit-ready, bukan JSON blob tunggal) untuk setiap sesi evaluasi rekomendasi.
   - `custom_landscape_requests` & `custom_request_status_histories` — Permintaan konsultasi khusus pelanggan dengan alur status (`submitted`, `under_review`, `needs_more_info`, `consultation_offered`, `proposal_prepared`, `accepted`, `rejected`, `closed`), catatan internal admin terpisah, dan kolom `converted_project_id` untuk konversi ke `projects`.

### Seeding & Integritas Data
- Seeder: [`AdaptiveRecommendationSeeder.php`](../app/Database/Seeds/AdaptiveRecommendationSeeder.php) (idempoten, aman dijalankan berulang).
- Hanya meng-seed profil **Kota Pontianak** (`verified`, bersumber dari data operasional existing Siram Tumbuh) dan **Kabupaten Kubu Raya** (`needs_review`, ditandai butuh verifikasi tapak). Tidak ada data iklim/tanah fiktif untuk wilayah lain.
- Migrasi telah diuji penuh: `php spark migrate` → `php spark migrate:rollback` → `php spark migrate` → `php spark db:seed AdaptiveRecommendationSeeder` (2x).

---

## 3. Dokumentasi Logika Rekomendasi

### Bobot SAW (Tetap Sesuai Konfigurasi Tervalidasi)
| Kriteria | Keterangan | Tipe | Bobot |
|---|---|---|---:|
| C1 | Intensitas Cahaya | Benefit (Kedekatan Profil) | **25%** |
| C2 | Kebutuhan Perawatan | Cost / Kesesuaian Kapasitas | **30%** |
| C3 | Anggaran Maksimal | **Hard Eligibility Filter** | — |
| C4 | Luas Lahan (Skala Dinamis 1–5) | Benefit | **20%** |
| C5 | Fungsi Taman | Benefit | **25%** |

### Penanganan Wilayah & Ketidakpastian
- **Wilayah dengan profil `verified` (mis. Kota Pontianak):** Profil digunakan sebagai baseline, tetap dapat di-override input spesifik lahan pengguna.
- **Wilayah dengan profil `needs_review` (mis. Kubu Raya):** Rekomendasi ditandai `needs_validation`.
- **Wilayah tanpa profil (mis. Bandung, Surabaya, luar negeri):** Sistem **TIDAK pernah memakai profil Pontianak**. Sistem mengembalikan `profile_resolution_status = unknown_region`, menandai hasil membutuhkan validasi, dan menyarankan kelengkapan data tanah/drainase atau konsultasi.
- **Jenis tanah `tidak_tahu`:** Sistem tetap melanjutkan evaluasi dengan batasan dan menandai rekomendasi memerlukan verifikasi tapak.

---

## 4. Dokumentasi REST API & Kompatibilitas Flutter

Semua endpoint `/api/*` mewajibkan header `X-API-KEY`. Endpoint privat/admin mewajibkan `Authorization: Bearer <HMAC-SHA256-token>`.

### A. Endpoint Legacy (Tetap Utuh & Kompatibel 100% dengan Flutter)
| Method | Endpoint | Catatan Kompatibilitas Flutter |
|---|---|---|
| `GET` | `/api/spk/themes` | Tetap mengembalikan 7 tema katalog (`T01`–`T07`). |
| `GET` | `/api/spk/criteria` | Tetap mengembalikan kriteria dengan bobot `25/30/20/25`. |
| `POST` | `/api/spk/calculate-saw` | Seluruh field existing dipertahankan + alias non-breaking (`kode_alternatif`, `tema_rekomendasi`, `estimasi_range`, `rincian_biaya`, `detail_material`, `filtered_out[].kode/tema/estimasi_rab`). |
| `GET/POST` | `/api/packages`, `/api/projects`, `/api/bookings`, `/api/chat/*`, `/api/payments/*` | Tidak berubah secara breaking. |

### B. Endpoint Baru — Adaptive Recommendation & Custom Request
| Method | Endpoint | Auth | Fungsi |
|---|---|---|---|
| `GET` | `/api/recommendations/options` | API Key | Mengambil master dinamis gaya, fungsi, wilayah terpetakan, kategori tanaman, dan konfigurasi SAW aktif. |
| `GET` | `/api/recommendations/environmental-profile` | API Key | Cek status profil lingkungan berdasarkan `country`, `province`, `city`, `district`, `area_type`. |
| `POST` | `/api/recommendations/evaluate` | API Key (+ optional Bearer) | Menjalankan 6 tahap hybrid pipeline dan menyimpan sesi ke DB. |
| `GET` | `/api/recommendations/sessions/{uuid}` | API Key | Mengambil detail sesi rekomendasi (menyembunyikan `admin_notes`). |
| `POST` | `/api/custom-requests` | API Key (+ optional Bearer) | Menyimpan permintaan konsultasi khusus pelanggan. |
| `GET` | `/api/custom-requests/mine` | API Key + Bearer | Daftar permintaan khusus milik akun yang login (tanpa `admin_notes`/`internal_note`). |
| `GET` | `/api/custom-requests/{id}` | API Key + Bearer (Owner/Admin) | Detail permintaan khusus dengan validasi kepemilikan (403 bila bukan pemilik). |
| `POST` | `/api/custom-requests/{id}/reply-info` | API Key + Bearer (Owner) | Mengirim info tambahan pelanggan saat status `needs_more_info` → otomatis kembali ke `under_review`. |

### C. Endpoint Admin Panel (RBAC Wajib `role === 'admin'` + Audit Log)
| Method | Endpoint | Fungsi |
|---|---|---|
| `GET/POST/PUT/DELETE` | `/api/admin/environmental-profiles`, `/api/admin/environmental-profiles/{id}`, `/{id}/verify` | CRUD & verifikasi profil lingkungan + wilayah. |
| `GET` | `/api/admin/landscape-catalog` | Ambil seluruh gaya, fungsi, komponen, profil tanaman, dan aturan kompatibilitas. |
| `POST/PUT/DELETE` | `/api/admin/landscape-styles`, `/api/admin/landscape-functions`, `/api/admin/landscape-components`, `/api/admin/plant-requirements`, `/api/admin/compatibility-rules/{id}` | Kelola master dinamis & toggle aturan kompatibilitas. |
| `GET/PUT` | `/api/admin/recommendations`, `/api/admin/recommendations/{uuid}`, `/{uuid}/review` | Audit riwayat sesi, matriks SAW, penjelasan, dan catatan validasi admin. |
| `GET/PUT/POST` | `/api/admin/custom-requests`, `/{id}`, `/{id}/status`, `/{id}/convert-project` | Kelola permintaan khusus, gap analytics kebutuhan tak terpenuhi, kirim proposal, dan konversi ke proyek/booking existing. |

### D. Catatan Integrasi Flutter (`siram_tumbuh_customer`)
- Aplikasi Flutter existing (`lib/features/chat/presentation/screens/consultation_chat_screen.dart`) tetap berjalan tanpa modifikasi karena `/api/spk/calculate-saw` mempertahankan seluruh field legacy.
- Untuk adopsi bertahap di rilis Flutter berikutnya, cukup panggil `GET /api/recommendations/options` dan `POST /api/recommendations/evaluate` menggunakan `ApiClient` yang sama agar logika tetap 100% di backend CI4.
- **Temuan Non-Breaking (Catat untuk Rilis Flutter Berikutnya):** Pada `siram_tumbuh_customer/lib/services/api_client.dart` baris 158 terdapat typo interpolasi string `'Bearer \$token'` (escaped `$`). Saat Flutter mengadopsi endpoint Bearer privat seperti `/api/custom-requests/mine`, ubah menjadi `'Bearer $token'`.

---

## 5. Panduan Pengguna Admin (Mazer Panel CI4)

Menu baru tersedia di sidebar Admin di bawah grup **Rekomendasi Adaptif**:
1. **Profil Lingkungan:** Tambah/edit wilayah, isi sumber data iklim/tanah, catat ketidakpastian, dan klik **Verifikasi** setelah data tervalidasi lapangan.
2. **Komponen & Master Taman:** Kelola Gaya Desain, Fungsi Taman, Komponen (hardscape/softscape/irigasi beserta status `approved`/`draft`), Profil Lingkungan Tanaman, serta aktif/nonaktif Aturan Kompatibilitas.
3. **Riwayat Rekomendasi:** Pantau distribusi outcome (`catalog`, `generated`, `custom_request`, `clarification_needed`), buka detail input, hasil SAW, explainability log, dan simpan status review admin.
4. **Permintaan Khusus (Custom Requests):** Lihat analitik alasan kebutuhan yang sering tidak terakomodasi untuk prioritas perluasan katalog, ubah status (`under_review`, `needs_more_info` dengan pertanyaan ke pelanggan, `proposal_prepared` dengan estimasi biaya), atau klik **Konversi ke Proyek** agar langsung tercatat di modul `projects` & `booking_surveys` existing.

---

## 6. Laporan Pengujian & Validasi 20 Acceptance Criteria

### Ringkasan Eksekusi Automated Tests (17 Desember 2026)
| Repository | Test Suite | Hasil | Assertions |
|---|---|---|---:|
| `siram_tumbuh_web` (CI4) | `SpkSevenThemesTest` (Legacy SAW helpers) | **3 / 3 PASSED** | 12 |
| `siram_tumbuh_web` (CI4) | `AdaptiveRecommendationEngineTest` (32 skenario: 12 kasus wajib + normal, ekstrem, kontradiktif, tidak lengkap, persistensi) | **32 / 32 PASSED** | 125 |
| `siram_tumbuh_web` (CI4) | `AdaptiveApiSecurityTest` (API Key, Flutter legacy contract, env profile non-Pontianak, RBAC admin 403/200, ownership 403, anti-leak `admin_notes`) | **7 / 7 PASSED** | 62 |
| `siram_tumbuh_customer_web` (Laravel) | `AdaptiveRecommendationFlowTest` (Progressive wizard, env-profile proxy, 4 outcome, email lock, auth guard, reply-info) | **8 / 8 PASSED** | 45 |
| `siram_tumbuh_customer_web` (Laravel) | `CustomerWebTest` (Regresi home, SPK SAW + PDF, booking, proyek, revisi, wishlist, notifikasi, pembayaran, invoice PDF, chat XSS, rate limit, cache) | **21 / 21 PASSED** | 77 |
| `siram_tumbuh_customer_web` (Laravel) | `ExampleTest` | **1 / 1 PASSED** | 1 |
| **TOTAL** | **6 Test Suites** | **72 / 72 PASSED (100%)** | **322** |

### Verifikasi 20 Acceptance Criteria
1. **7 tema existing tetap tersedia** — Terverifikasi (`testFlutterLegacySpkThemesAndCriteriaRemainUnbroken`).
2. **Rekomendasi tema katalog (`catalog`)** — Terverifikasi (CI4 engine + Laravel UI).
3. **Rekomendasi adaptif (`generated`) dari komponen valid** — Terverifikasi (32 skenario + Laravel UI).
4. **Penanganan kebutuhan di luar katalog** — Terverifikasi (komposisi adaptif & fallback `custom_request`).
5. **Input tidak valid tidak crash** — Terverifikasi (negatif, 0, nilai tidak dikenal, string kosong).
6. **Input kontradiktif memunculkan klarifikasi** — Terverifikasi (`indoor` + full sun, kombinasi fungsi kontradiktif + tombol 1-klik di UI).
7. **Wilayah luar profil tidak memakai asumsi Pontianak** — Terverifikasi (`unknown_region`, `profile = null`).
8. **Kompatibilitas tanaman & lingkungan diperiksa** — Terverifikasi (`CompatibilityEvaluator`, peringatan tanaman tidak cocok cahaya/genangan).
9. **Anggaran sebagai hard eligibility filter (C3)** — Terverifikasi (`HardConstraintFilter` + `spk_configurations`).
10. **SAW tetap transparan** — Terverifikasi (matriks X, R, V + bobot `25/30/20/25` di API & UI).
11. **Hasil rekomendasi dapat dijelaskan** — Terverifikasi (`recommendation_explanations` di DB, API, Admin, dan Customer Web).
12. **Custom request tersimpan di database** — Terverifikasi (`custom_landscape_requests` + `custom_request_status_histories`).
13. **Admin dapat memproses custom request** — Terverifikasi (`AdminRecommendationController` + UI + konversi ke proyek).
14. **Customer Web tetap berfungsi** — Terverifikasi (`CustomerWebTest` 21/21 PASSED + `npm run build` sukses).
15. **Flutter API existing tetap kompatibel** — Terverifikasi (`testFlutterLegacyCalculateSawPreservesAllExpectedContractFields`).
16. **Booking & pembayaran tidak rusak** — Terverifikasi (`CustomerWebTest` booking, payment ledger, invoice PDF).
17. **Tidak ada dummy data menggantikan data operasional** — Terverifikasi (hanya data terverifikasi/bertanda jelas).
18. **Migration & rollback aman** — Terverifikasi (`migrate` → `rollback` → `migrate` → `seed` 2x).
19. **Semua edge case utama teruji** — Terverifikasi (32 skenario engine + 7 API/security + 8 Laravel UI flow).
20. **Dokumentasi diperbarui** — Terverifikasi (dokumen ini + `docs/ADAPTIVE_CUSTOMER_WEB.md`).

---

## 7. Development Changelog & Panduan Deploy Pasca-Pameran

### Ringkasan Perubahan (`siram_tumbuh_web` — branch `feat/adaptive-recommendation`)
- **Database:** 3 migrasi baru (18 tabel), 1 seeder idempoten, 15 Model baru.
- **Engine Services:** 7 modul di `app/Services/Recommendation/` (`InputValidatorService`, `EnvironmentalProfileResolver`, `CompatibilityEvaluator`, `HardConstraintFilter`, `SawRankingService`, `AdaptiveCompositionService`, `RecommendationOrchestrator`).
- **API Controllers:** `AdaptiveRecommendationController`, `CustomLandscapeRequestController`, `AdminEnvironmentalProfileController`, `AdminLandscapeComponentController`, `AdminRecommendationController`, helper RBAC `requireAdminUser()` di `BaseApiController`, dan alias kompatibilitas Flutter di `Spk`.
- **Admin UI:** 4 section Mazer (`env_profiles_content`, `landscape_components_content`, `recommendation_history_content`, `custom_requests_content`) + `public/assets/js/adaptive_admin.js`.
- **Tests:** `AdaptiveRecommendationEngineTest.php` (32 skenario), `AdaptiveApiSecurityTest.php` (7 skenario).

### Langkah Merge & Deploy Aman Setelah Pameran
1. Pastikan pameran selesai sebelum mengubah branch `main` (yang terhubung ke auto-deploy Railway).
2. Di `siram_tumbuh_web`: commit perubahan di branch `feat/adaptive-recommendation`, merge ke `main`, lalu jalankan migrasi & seeder pada database produksi:
   ```bash
   php spark migrate
   php spark db:seed AdaptiveRecommendationSeeder
   ```
3. Di `siram_tumbuh_customer_web`: commit perubahan (termasuk hasil `npm run build`) dan push ke `main` setelah backend API produksi selesai migrasi.
