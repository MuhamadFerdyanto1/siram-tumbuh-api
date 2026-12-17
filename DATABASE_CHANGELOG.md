# DATABASE CHANGELOG — SIRAM TUMBUH (`siram_tumbuh`)

## Migrasi `2026-12-16-000001_DropLegacySixThemeSpkTables`
- **Aksi:** Menghapus tabel warisan 6 tema lama (`spk_theme_scores`, `spk_recipes`, `spk_results`) serta melepas foreign key lama `spk_dataset.result_id -> spk_results.id`.
- **Tujuan:** Menyatukan seluruh sistem SPK SAW ke 5 tabel relasional 7 Tema Taman Tropis (`spk_themes`, `theme_plants`, `theme_costs`, `theme_profiles`, `spk_saw_results`).

## Migrasi `2026-12-16-000002_Phase1CustomerExperienceTables` (Reversible `up()` & `down()`)
Dieksekusi sukses pada `2026-12-16` di database MySQL `siram_tumbuh`.

### 1. Perubahan Tabel Eksisting
- **`users`**: Menambahkan kolom `avatar VARCHAR(255) NULL AFTER address`.

### 2. Tabel Baru
| Tabel | Kolom Utama | Relasi / Index |
|---|---|---|
| `wishlists` | `id`, `user_id`, `theme_id`, `created_at` | `UNIQUE (user_id, theme_id)`, FK `user_id -> users.id`, FK `theme_id -> spk_themes.id` (CASCADE) |
| `design_revisions` | `id`, `project_id`, `version`, `design_url`, `status` (`uploaded`, `revision_requested`, `approved`), `customer_notes`, `admin_notes`, `created_by`, `created_at`, `updated_at` | `INDEX (project_id, version)`, FK `project_id -> projects.id` (CASCADE) |
| `project_status_logs` | `id`, `project_id`, `old_status`, `new_status`, `notes`, `changed_by`, `created_at` | `INDEX (project_id)`, FK `project_id -> projects.id` (CASCADE) |
| `notifications` | `id`, `user_id`, `project_id`, `type`, `title`, `body`, `link_url`, `is_read`, `read_at`, `created_at` | `INDEX (user_id, is_read)`, FK `user_id -> users.id` (CASCADE) |

### 3. Penambahan Secondary Indexes (Optimasi Performa)
- `projects`: `idx_projects_klien_email (klien_email)`, `idx_projects_status (status)`
- `messages`: `idx_messages_project_id (project_id)`, `idx_messages_customer_name (customer_name)`
- `progress_updates`: `idx_progress_project_id (project_id)`
- `catalogs`: `idx_catalogs_kategori (kategori)`

## Migrasi `2026-12-16-000003_EnhanceThemePlantsDetails` (Reversible `up()` & `down()`)
Dieksekusi sukses pada `2026-12-16` di database MySQL `siram_tumbuh`, diikuti seeder `SpkPlantDetailsSeeder` (42/42 baris terisi penuh).

### Perubahan Tabel `theme_plants`
- Menambahkan 8 kolom baru: `photo_url VARCHAR(255) NULL`, `description TEXT NULL`, `light_need VARCHAR(100) NULL`, `water_need VARCHAR(100) NULL`, `maintenance_level VARCHAR(50) NULL`, `estimated_price DECIMAL(12,2) NULL`, `growth_character VARCHAR(150) NULL`, `pontianak_suitability TEXT NULL`.

## Migrasi `2026-12-16-000004_CreatePaymentsAndBookingSurveyTables` (Reversible `up()` & `down()`)
Dieksekusi sukses pada `2026-12-16` di database MySQL `siram_tumbuh`.

### Tabel Baru
| Tabel | Kolom Utama | Index & Relasi |
|---|---|---|
| `payments` | `id`, `project_id`, `user_id`, `invoice_number`, `order_id`, `amount`, `method`, `status` (`pending`,`verifying`,`paid`,`failed`,`expired`,`cancelled`), `proof_url`, `midtrans_transaction_id`, `midtrans_status`, `raw_payload`, `paid_at`, `created_at`, `updated_at` | `UNIQUE (invoice_number)`, `UNIQUE (order_id)`, `INDEX (project_id, status)`, `INDEX (user_id, created_at)`, `INDEX (paid_at)`, FK `project_id -> projects.id`, FK `user_id -> users.id` |
| `booking_surveys` | `id`, `project_id`, `booking_status`, `survey_date`, `surveyor_id`, `surveyor_name`, `survey_notes`, `documentation_photos`, `confirmed_at`, `created_at`, `updated_at` | `UNIQUE (project_id)`, `INDEX (booking_status)`, FK `project_id -> projects.id`, FK `surveyor_id -> users.id` |

## Migrasi `2026-12-16-000005_CreateAuditLogsTable` (Reversible `up()` & `down()`)
Dieksekusi sukses pada `2026-12-16` di database MySQL `siram_tumbuh`.
- **Tabel Baru `audit_logs`**: `id`, `user_id`, `actor_email`, `actor_role`, `action`, `entity_type`, `entity_id`, `ip_address`, `user_agent`, `metadata`, `created_at` dengan index `(action, created_at)` dan `(entity_type, entity_id)`.
