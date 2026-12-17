# TESTING REPORT — SIRAM TUMBUH (Pre-Phase 1 & Phase 1)

**Tanggal Eksekusi:** 16 Desember 2026  
**Environment:** PHP 8.2.12, CodeIgniter 4.7.2 (`localhost:8080`), Laravel 12.77 (`127.0.0.1:8000`), MySQL (`siram_tumbuh`), Vite 7.3.8 + Tailwind CSS v4.

---

## 1. Unit Testing (CI4 Backend)
Perintah:
```powershell
php vendor\phpunit\phpunit\phpunit --configuration phpunit.xml.dist --no-coverage tests\unit\SpkSevenThemesTest.php
```
- **Hasil:** **LULUS — 3 tests, 13 assertions (1.94s)**
- **Cakupan:** Pemetaan skala luas C4 (`<5`, `5–10`, `10.1–20`, `20.1–35`, `>35` m²), normalisasi kode fungsi C5 (`1..5` & `F1..F5`), dan kalkulasi estimasi RAB min–max 4 komponen.

---

## 2. Feature & Security Testing (Laravel Customer Web)
Perintah:
```powershell
php artisan test
```
- **Hasil:** **LULUS — 11 passed (42 assertions, 1.96s)**
- **Cakupan (`tests/Feature/CustomerWebTest.php`):**
  1. `home_renders_tropical_themes_and_packages_from_api` — LULUS
  2. `spk_calculate_displays_ranked_tropical_theme` — LULUS
  3. `guest_is_redirected_from_all_protected_routes` (`/dashboard`, `/profil`, `/booking`, `/proyek`, `/favorit`, `/notifikasi`, `/chat`) — LULUS
  4. `customer_dashboard_aggregates_projects_notifications_and_wishlists` — LULUS
  5. `profile_update_requires_confirmation_when_changing_email` — LULUS
  6. `profile_update_syncs_session_with_backend` — LULUS *(menemukan dan memperbaiki bug validasi `accepted` pada checkbox opsional)*
  7. `customer_cannot_view_or_request_revision_on_another_customers_project` (IDOR HTTP 403) — LULUS
  8. `customer_can_request_design_revision_with_notes` — LULUS
  9. `wishlist_store_and_notifications_mark_read` — LULUS
  10. `authenticated_customer_can_submit_booking_using_session_email` (verifikasi `X-API-KEY` + session email) — LULUS

---

## 3. Live Integration & Security Verification (CI4 ↔ MySQL)
Seluruh pemeriksaan dieksekusi langsung terhadap `http://localhost:8080/api`:

| Skenario Uji | Ekspektasi | Hasil Aktual | Status |
|---|---|---|---|
| `GET /api/wishlists` tanpa Bearer token | HTTP 401 | HTTP 401 | **LULUS** |
| Path traversal `GET /api/uploads/..%2F..%2F.env` | HTTP 404 | HTTP 404 | **LULUS** |
| Route lama `GET /setup-db` | HTTP 404 | HTTP 404 | **LULUS** |
| `POST /api/spk/calculate-saw` alias kompatibilitas Flutter | `theme_name` & `tema_rekomendasi` sama + `estimasi_range.min` terisi | `Tropical Color Garden` & `7800000` | **LULUS** |
| Siklus live: Register → `GET /api/auth/profile` → `POST/GET/DELETE /api/wishlists` (`T01`) → `GET /api/notifications` → `GET /api/projects/1/design-revisions` → Cleanup user QA | Semua sukses & bersih | `wishlist_added=T01`, `wishlist_count=1`, `wishlist_deleted=True`, `notifs_ok=True`, `revisions_ok=True`, `cleanup=True` | **LULUS** |

---

## 4. Build Frontend Assets
Perintah: `npm run build` di `siram_tumbuh_customer_web`
- **Hasil:** **LULUS** dalam `2.49s` (`public/build/assets/app-B_FhRPJY.css` 71.58 kB, `app-BRb90cA6.js` 60.15 kB).

---

## 5. Tambahan Pengujian Phase 2 (SPK Intelligence) — 2026-12-16
- **CI4 Unit Tests (`SpkSevenThemesTest`):** **LULUS — 3 tests, 13 assertions (0.07s)**.
- **Laravel Feature Tests (`CustomerWebTest`):** **LULUS — 14 passed (56 assertions, 8.33s)**, mencakup 3 skenario baru:
  - `spk_transparency_matrix_and_rab_pdf_export` (verifikasi tabel matriks backend + download PDF `application/pdf` ber-header `%PDF-`) — **LULUS**
  - `theme_comparison_enforces_max_three_themes` (validasi batas maksimal 3 tema di `/tema/bandingkan`) — **LULUS**
  - `theme_detail_displays_enriched_plant_information` (verifikasi detail botani & harga di `/tema/T01`) — **LULUS**
- **Live Verification (`localhost:8080` + `127.0.0.1:8000`):**
  - 42/42 tanaman di `theme_plants` terverifikasi memiliki deskripsi, estimasi harga, dan kesesuaian Pontianak.
  - `POST /api/spk/calculate-saw` mengembalikan `calculation_detail.eligible_matrix` (5 baris layak, rank 1 `preference_score = 0.96`).
  - `GET http://127.0.0.1:8000/tema/bandingkan` → HTTP 200; `GET http://127.0.0.1:8000/tema/T01` menampilkan data tanaman terperinci secara live.
- **Build Frontend Assets:** `npm run build` sukses dalam `1.88s` (`app-DNjRfPqC.css` 72.46 kB).

---

## 6. Tambahan Pengujian Phase 3 (Business Management & Financials) — 2026-12-16
- **CI4 Unit Tests:**
  - `SpkSevenThemesTest`: **LULUS — 3 tests, 13 assertions (0.06s)**
  - `PaymentValidationTest`: **LULUS — 2 tests, 5 assertions (0.26s)** (validasi kalkulasi RAB & keunikan nomor invoice)
- **Laravel Feature & Security Tests (`CustomerWebTest`):** **LULUS — 16 passed (62 assertions, 4.22s)**, mencakup 2 skenario baru:
  - `payment_history_and_invoice_pdf_download` (verifikasi `/pembayaran` + unduh Invoice PDF valid ber-header `%PDF-`) — **LULUS**
  - `customer_cannot_download_another_customers_invoice` (IDOR HTTP 403) — **LULUS**
- **Live Integration Verification (`localhost:8080`):**
  - `GET /api/analytics/summary?range=all` → mengembalikan data aktual (`customers=3`, `bookings=2`, `avg_rab=6250000`, `conversion=50%`, `operational_expenses_available=false`).
  - `GET /api/reports/financial/excel` → HTTP 200 dengan binary `.xlsx` valid (header ZIP `PK`).
  - `GET /api/reports/financial/print` → HTTP 200 laporan siap cetak/PDF.
  - `POST /api/midtrans/notification` dengan signature palsu → HTTP **403**.
- **Build Frontend Assets:** `npm run build` sukses dalam `735ms`.

---

## 7. Ringkasan Final Pengujian Phase 4 (Full Suite) — 2026-12-16
- **CI4 Unit & Security Tests (7/7 LULUS — 35 assertions):**
  - `SpkSevenThemesTest`: 3 tests, 13 assertions (0.06s)
  - `PaymentValidationTest`: 2 tests, 5 assertions (0.04s)
  - `SecurityHardeningTest`: 2 tests, 17 assertions (0.14s) — verifikasi whitelist upload non-eksekusi & schema `audit_logs`
- **Laravel Feature, Security & Performance Tests (19/19 LULUS — 71 assertions, 2.71s):**
  - Seluruh 16 test Phase 1–3 + 3 test Phase 4:
    - `chat_ajax_send_and_xss_payload_is_escaped` — **LULUS**
    - `home_public_cache_prevents_redundant_api_calls` (verifikasi 2x `GET /` hanya memicu 4 request API, bukan 8) — **LULUS**
    - `login_endpoint_is_rate_limited` (verifikasi HTTP `429` setelah batas 10 percobaan) — **LULUS**
- **Live Verification (`localhost:8080` + `127.0.0.1:8000`):**
  - `POST /api/auth/google` tanpa `id_token` → HTTP **400** (account takeover tertutup).
  - `GET http://127.0.0.1:8000/` → HTTP **200**.
- **Build Frontend Assets:** `npm run build` sukses dalam `823ms` (`app-_lQkqNew.css` 72.50 kB).
