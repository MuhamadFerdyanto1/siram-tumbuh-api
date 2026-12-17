# DEPLOYMENT GUIDE — SIRAM TUMBUH ENTERPRISE PLATFORM

**Mitra Usaha:** Mitra Rizki — Tukang Taman Pontianak, Kalimantan Barat  
**Tanggal:** 16 Desember 2026

---

## 1. Persyaratan Server Produksi
- **PHP:** `>= 8.2` dengan ekstensi `intl`, `mbstring`, `mysqli`, `pdo_mysql`, `curl`, `gd`, `zip`, `fileinfo`, `xml`, `dom`.
- **Database:** MySQL 8.0+ atau MariaDB 10.6+ (nama database: `siram_tumbuh`, engine InnoDB, charset `utf8mb4`).
- **Web Server:** Nginx atau Apache dengan **TLS/HTTPS wajib aktif** (Let's Encrypt / SSL komersial).
- **Node.js & NPM:** `>= 20` (hanya saat build aset Vite `npm run build`).
- **Composer:** `>= 2.6`.

---

## 2. Deployment Backend & Admin Panel (CodeIgniter 4 — `siram_tumbuh_web`)

1. **Arahkan Document Root Web Server ke `siram_tumbuh_web/public`** (jangan pernah expose folder root atau `writable/` ke publik!).
2. **Instalasi Dependensi Produksi:**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
3. **Konfigurasi `.env` Produksi:**
   ```ini
   CI_ENVIRONMENT = production
   app.baseURL = 'https://admin.siramtumbuh.id/'
   app.forceGlobalSecureRequests = true

   database.default.hostname = 127.0.0.1
   database.default.database = siram_tumbuh
   database.default.username = siram_user
   database.default.password = STRONG_DB_PASSWORD
   database.default.DBDriver = MySQLi

   encryption.key = hex2bin:<64-char-random-hex>
   SIRAM_API_KEY = <RANDOM_STRONG_API_KEY>
   MIDTRANS_SERVER_KEY = <MIDTRANS_PRODUCTION_SERVER_KEY>
   MIDTRANS_IS_PRODUCTION = true
   ALLOW_LEGACY_GOOGLE_LOGIN = false
   ```
4. **Jalankan Migrasi & Seeder Wajib:**
   ```bash
   php spark migrate
   php spark db:seed SpkSawSeeder
   php spark db:seed SpkTropicalThemesSeeder
   php spark db:seed SpkPlantDetailsSeeder
   ```
5. **Izin Folder (`chmod` / ACL):** Pastikan `writable/` dan `public/uploads/` writable oleh user web server, namun **matikan eksekusi PHP di dalam `public/uploads/`** (contoh Nginx: `location ~* ^/uploads/.*\.php$ { deny all; }`).
6. **Konfigurasi Webhook Midtrans Dashboard:**
   - Set **Payment Notification URL** di Midtrans Dashboard ke: `https://admin.siramtumbuh.id/api/midtrans/notification`.

---

## 3. Deployment Customer Web (Laravel 12 — `siram_tumbuh_customer_web`)

1. **Arahkan Document Root ke `siram_tumbuh_customer_web/public`.**
2. **Instalasi & Build Aset:**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   ```
3. **Konfigurasi `.env` Produksi:**
   ```ini
   APP_NAME="Siram Tumbuh"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://siramtumbuh.id

   SESSION_DRIVER=file
   SESSION_LIFETIME=120
   SESSION_SECURE_COOKIE=true
   SESSION_HTTP_ONLY=true
   SESSION_SAME_SITE=lax

   CACHE_STORE=file

   SIRAM_API_URL=https://admin.siramtumbuh.id/api
   SIRAM_BACKEND_URL=https://admin.siramtumbuh.id
   SIRAM_API_KEY=<SAMA_DENGAN_CI4_SIRAM_API_KEY>
   SIRAM_API_TIMEOUT=10

   MIDTRANS_CLIENT_KEY=<MIDTRANS_PRODUCTION_CLIENT_KEY>
   MIDTRANS_IS_PRODUCTION=true
   ```
4. **Optimasi Cache Laravel:**
   ```bash
   php artisan key:generate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 4. Sinkronisasi Aplikasi Mobile (Flutter — `siram_tumbuh_customer`)
Perbarui `lib/core/constants/app_constants.dart` sebelum build release APK/AAB:
- Arahkan `baseUrl` / `hostUrl` ke `https://admin.siramtumbuh.id`.
- Samakan `apiKey` dengan `SIRAM_API_KEY` produksi dan pastikan Google Sign-In mengirimkan `id_token` ke `/api/auth/google`.

---

## 5. Checklist Go-Live & Pemulihan (Rollback)
- [ ] HTTPS aktif + redirect HTTP → HTTPS.
- [ ] `APP_DEBUG=false` (Laravel) & `CI_ENVIRONMENT=production` (CI4).
- [ ] Tidak ada file utilitas lepas di root (`writable/legacy_scripts` tidak dapat diakses web).
- [ ] Backup harian MySQL (`mysqldump siram_tumbuh`) & folder `public/uploads/` terjadwal via cron.
- [ ] Rollback migrasi tersedia lewat `php spark migrate:rollback` untuk seluruh migrasi Phase 1–4.
