# SECURITY REPORT — SIRAM TUMBUH (Phase 1 Update)

**Tanggal:** 16 Desember 2026

## 1. Kerentanan yang Sudah Ditutup (Pre-Phase 1 & Phase 1)
| ID | Tingkat | Temuan | Perbaikan yang Diterapkan | Status |
|---|---|---|---|---|
| SEC-01 | CRITICAL | Unrestricted file upload & path traversal di `Upload.php` | Whitelist ekstensi/MIME (`jpg,jpeg,png,webp,pdf`), batas 5 MB, `basename()` + `realpath()` guard | **SELESAI** (teruji live HTTP 404 pada `..%2F..%2F.env`) |
| SEC-02 | CRITICAL | Hardcoded `X-API-KEY` & `MIDTRANS_SERVER_KEY` | Membaca dari `env('SIRAM_API_KEY')` & `env('MIDTRANS_SERVER_KEY')` dengan `hash_equals()` | **SELESAI** |
| SEC-03 | HIGH | Route darurat `GET /setup-db` terbuka | Route dihapus dari `Routes.php` | **SELESAI** (teruji live HTTP 404) |
| SEC-04 | HIGH | Endpoint baru (Profile, Wishlist, Notifications) berisiko IDOR / privilege escalation | Wajib Bearer HMAC token (`BaseApiController::resolveAuthenticatedUser()`), isolasi data ketat per `user_id`, kolom `role`/`status` dikunci di `/api/auth/profile` | **SELESAI** (teruji HTTP 401 unauth & HTTP 403 IDOR) |
| SEC-05 | HIGH | Akses proyek pelanggan lain dari Customer Web | Validasi kepemilikan `klien_email === session('customer_user.email')` pada detail, approval desain, request revisi, upload, dan Midtrans | **SELESAI** (teruji HTTP 403) |

## 2. Daftar Item Hardening Tersisa (Dijadwalkan di Phase 3 & Phase 4)
1. **Midtrans Ledger & Idempotency (Phase 3):** Tambah tabel `payments`, validasi `gross_amount` vs RAB, dan cegah duplicate webhook callback.
2. **Verifikasi Google ID Token (Phase 4):** Validasi token OAuth di `Auth::loginWithGoogle()`.
3. **Bearer RBAC Menyeluruh di Endpoint Lama CI4 (Phase 4):** Lindungi `/api/users` dan mutasi `/api/projects` dengan pengecekan role token sambil memastikan kompatibilitas sesi Admin CI4 & Flutter.
4. **Rate Limiting & Pembersihan 12 Script Root CI4 (Phase 4):** Aktifkan throttle pada login/register/SPK/chat dan hapus/pindahkan script utilitas root sebelum deploy produksi.

## 3. Update Keamanan Phase 3 (Midtrans & Invoice)
| ID | Tingkat | Perbaikan | Status |
|---|---|---|---|
| SEC-06 | HIGH | Midtrans webhook signature constant-time (`hash_equals`), verifikasi `gross_amount`, idempotency duplicate callback prevention, dan penanganan malformed JSON (HTTP 400/403) | **SELESAI** (teruji live HTTP 403 pada signature palsu) |
| SEC-07 | HIGH | Proteksi IDOR pada riwayat pembayaran & unduh Invoice PDF (`GET /api/payments/{id}` & `/pembayaran/{id}/invoice`) | **SELESAI** (teruji HTTP 403) |

## 4. Update Keamanan Phase 4 (Hardening Final)
| ID | Tingkat | Perbaikan | Status |
|---|---|---|---|
| SEC-08 | CRITICAL | Verifikasi Google ID Token di `Auth::loginWithGoogle()` (`oauth2.googleapis.com/tokeninfo`); request tanpa `id_token` ditolak HTTP 400 | **SELESAI** (teruji live HTTP 400) |
| SEC-09 | HIGH | Pengarsipan 12 script utilitas lepas root CI4 ke `writable/legacy_scripts/` | **SELESAI** |
| SEC-10 | MEDIUM | Rate limiting pada login/register/SPK/booking/password/chat di Laravel (`429`) & login di CI4 (`429`) | **SELESAI** (teruji otomatis HTTP 429) |
| SEC-11 | MEDIUM | Audit logging permanen (`audit_logs`) untuk auth, password, pembayaran, dan webhook Midtrans | **SELESAI** |
| SEC-12 | MEDIUM | Verifikasi proteksi XSS Blade (`<script>` ter-escape) dan CSRF Laravel | **SELESAI** (teruji otomatis) |
