# API CHANGELOG — SIRAM TUMBUH REST API (CodeIgniter 4)

Semua endpoint berada di prefix `/api` dan mewajibkan header `X-API-KEY` (kecuali webhook Midtrans & penyajian berkas `/api/uploads/*`).

## [Phase 1 + Pre-Phase 1] — 2026-12-16

### Endpoint Baru
| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| `GET` | `/api/auth/profile` | Bearer Token | Mengambil profil pengguna login (tanpa `password_hash`) |
| `PUT` | `/api/auth/profile` | Bearer Token | Memperbarui `name`, `email` (cek duplikasi & sinkron `projects.klien_email`), `phone`, `address`; mengunci `role` & `status` |
| `POST` | `/api/auth/avatar` | Bearer Token | Unggah foto profil (`avatar`, JPG/PNG/WebP maks 3 MB) |
| `PUT` | `/api/auth/password` | Bearer Token | Ganti password dengan verifikasi `current_password` |
| `GET` | `/api/wishlists` | Bearer Token | Daftar tema tropis favorit milik akun login (terhidrasi dengan biaya) |
| `POST` | `/api/wishlists` | Bearer Token | Simpan tema ke favorit (`theme_id` atau `theme_code`, idempoten) |
| `DELETE` | `/api/wishlists/{themeKey}` | Bearer Token | Hapus tema dari favorit akun login |
| `GET` | `/api/notifications` | Bearer Token | Daftar notifikasi akun login + `unread_count` (mendukung `?unread=1`) |
| `POST` | `/api/notifications/{id}/read` | Bearer Token | Tandai satu notifikasi milik sendiri sebagai dibaca |
| `POST` | `/api/notifications/read-all` | Bearer Token | Tandai seluruh notifikasi akun login sebagai dibaca |
| `GET` | `/api/projects/{id}/design-revisions` | API Key | Mengambil seluruh riwayat versi desain (`revisions`) & riwayat perubahan status (`status_logs`) |
| `POST` | `/api/projects/{id}/upload-design` | API Key | Admin mengunggah desain baru/revisi berversi (`desain`, maks 5 MB), tidak menimpa versi lama, otomatis update `survey.desain_2d` untuk kompatibilitas Flutter |
| `POST` | `/api/projects/{id}/request-revision` | API Key + Bearer Ownership | Pelanggan meminta revisi desain dengan catatan wajib (`notes`, min 5 karakter) |

### Perubahan Endpoint Eksisting (Backwards-Compatible)
- **`POST /api/spk/calculate-saw`**: Menambahkan kembali field alias kompatibilitas Flutter (`tema_rekomendasi`, `deskripsi`, `estimasi_range`, `rincian_biaya`, `detail_material`) pada setiap item `recommendations[]`.
- **`POST /api/projects`**, **`PUT /api/projects/{id}`**, **`POST /api/projects/{id}/approve-design`**, **`POST /api/projects/{id}/upload-payment`**, **`POST /api/midtrans/notification`**, **`POST /api/progress-updates/{id}/approve`**, **`POST /api/chat/send`**: Kini mencatat `project_status_logs` dan mengirim notifikasi otomatis ke tabel `notifications`.
- **`POST /api/upload`** & **`GET /api/uploads/{file}`**: Validasi ketat MIME/ekstensi/ukuran (5 MB) dan pencegahan path traversal.

### Endpoint Dihapus
- **`GET /setup-db`**: Route darurat tidak terautentikasi dihapus untuk keamanan produksi.

## [Phase 2 — SPK Intelligence] — 2026-12-16
- **Endpoint Baru:** `PUT /api/spk/themes/plant/{id}` (`SpkThemeController::updatePlant`) untuk memperbarui detail lengkap tanaman dari Admin CI4.
- **Perluasan Response (Backwards-Compatible):**
  - `POST /api/spk/calculate-saw`: menambah blok `calculation_detail` (`inputs`, `criteria`, `max_per_criteria`, `eligible_matrix`).
  - `GET /api/spk/themes` & `GET /api/spk/themes/{id}`: item `plants[]` kini menyertakan `photo_url`, `description`, `light_need`, `water_need`, `maintenance_level`, `estimated_price`, `growth_character`, dan `pontianak_suitability`.

## [Phase 3 — Business Management & Financials] — 2026-12-16
| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| `GET` | `/api/payments` | API Key / Bearer | Riwayat pembayaran (otomatis terfilter ke akun login jika Bearer client) |
| `GET` | `/api/payments/{id}` | API Key / Bearer Ownership | Detail transaksi + RAB + riwayat bayar proyek + sisa tagihan untuk Invoice PDF |
| `POST` | `/api/payments/{id}/verify` | API Key | Admin memverifikasi pembayaran manual menjadi `paid` & proyek `Lunas` |
| `POST` | `/api/payments/{id}/reject` | API Key | Admin menolak bukti pembayaran manual & kirim notifikasi pelanggan |
| `GET` | `/api/bookings` | API Key | Daftar booking tergabung dengan status & jadwal survei |
| `POST` | `/api/bookings/{projectId}/confirm` | API Key | Konfirmasi booking oleh admin + log status + notifikasi |
| `POST` | `/api/bookings/{projectId}/schedule-survey` | API Key | Penjadwalan survei + petugas + sinkronisasi `projects.timeline.survei` |
| `POST` | `/api/bookings/{projectId}/upload-survey-doc` | API Key | Unggah foto dokumentasi survei (JPG/PNG/WebP maks 5 MB) |
| `GET` | `/api/analytics/summary` | API Key | Overview KPI, 7 seri analitik bisnis, dan ringkasan keuangan dengan filter rentang tanggal |
| `GET` | `/api/reports/financial/excel` | API Key (`header`/`api_key`) | Unduh laporan keuangan Excel (`.xlsx`) |
| `GET` | `/api/reports/financial/print` | API Key (`header`/`api_key`) | Laporan keuangan siap cetak / simpan PDF |

## [Phase 4 — System Optimization & Hardening] — 2026-12-16
- **Endpoint Baru:** `POST /api/chat/mark-customer-read` untuk menandai pesan admin sudah dibaca oleh pelanggan.
- **Hardening Endpoint Eksisting:**
  - `POST /api/auth/login`: rate limiting CI4 (`20 req/menit/IP` → HTTP `429`) + pencatatan `audit_logs`.
  - `POST /api/auth/google`: mewajibkan verifikasi `id_token` ke Google `tokeninfo` (kecuali `ALLOW_LEGACY_GOOGLE_LOGIN=true` secara eksplisit).
  - `POST /api/chat/send`: validasi isi pesan (wajib, maks 1000 karakter) dan whitelist `sender_role`.
