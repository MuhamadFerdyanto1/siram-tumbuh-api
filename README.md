# 🌿 Siram Tumbuh Ecosystem

Selamat datang di repositori proyek **Siram Tumbuh**. Dokumen ini berisi informasi lengkap mengenai ekosistem aplikasi Siram Tumbuh, yang mengintegrasikan layanan administrasi web dengan aplikasi mobile customer untuk mempermudah pemesanan, pemantauan, dan pengelolaan proyek pembuatan serta perawatan taman secara real-time.

---

## 📌 Daftar Isi
1. [Gambaran Umum](#-gambaran-umum)
2. [Arsitektur Sistem](#%EF%B8%8F-arsitektur-sistem)
3. [Proyek 1: Siram Tumbuh Web (Backend & Admin)](#-proyek-1-siram-tumbuh-web-backend--admin)
4. [Proyek 2: Siram Tumbuh Customer App (Mobile)](#-proyek-2-siram-tumbuh-customer-app-mobile)
5. [Alur Integrasi & Fitur Utama](#-alur-integrasi--fitur-utama)
6. [Panduan Pengembangan](#-panduan-pengembangan)

---

## 📖 Gambaran Umum

**Siram Tumbuh** adalah platform B2C (Business-to-Consumer) yang dirancang untuk mendigitalisasi jasa landscaping, pembuatan taman, dan perawatan area hijau. 

Ekosistem ini terdiri dari dua komponen utama yang saling terhubung:
1. **Web Backend & Admin Dashboard**: Dibangun menggunakan **CodeIgniter 4**, berfungsi sebagai panel kendali admin untuk mengelola pesanan, inventaris stok, penjadwalan, laporan, katalog, serta menyediakan RESTful API untuk aplikasi mobile.
2. **Customer Mobile Application**: Dibangun menggunakan **Flutter**, berfungsi sebagai antarmuka bagi pelanggan untuk melakukan pemesanan (booking) jasa, memantau perkembangan proyek secara real-time (foto progress & timeline), berkonsultasi via chat, dan memberikan testimoni.

*(Catatan: Ekosistem ini juga mendukung **Worker App** untuk manajemen tugas pekerja di lapangan).*

---

## 🛠️ Arsitektur Sistem

Ekosistem Siram Tumbuh menggunakan arsitektur client-server berbasis REST API dengan diagram interaksi sebagai berikut:

```mermaid
graph TD
    subgraph Aplikasi Client (Frontend)
        CustApp[Siram Tumbuh Customer App<br>Flutter]
        WorkApp[Siram Tumbuh Worker App<br>Flutter]
    end

    subgraph Server (Backend & Admin)
        WebAdmin[Siram Tumbuh Web Backend<br>CodeIgniter 4]
        MySQL[(Database MySQL<br>siram_tumbuh)]
    end

    CustApp -->|Request API / Auth / Chat| WebAdmin
    WorkApp -->|Absensi / Laporan Progress / Request Material| WebAdmin
    WebAdmin <-->|SQL Queries| MySQL
```

---

## 💻 Proyek 1: Siram Tumbuh Web (Backend & Admin)

Folder: `siram_tumbuh_web/`

Aplikasi berbasis web yang bertindak sebagai **pusat data** dan **panel kontrol admin**.

### 🛠️ Tech Stack & Requirements
- **Framework**: CodeIgniter 4 (PHP full-stack framework)
- **Bahasa Pemrograman**: PHP >= 8.2
- **Database**: MySQL / MariaDB
- **Ekstensi PHP Wajib**: `intl`, `mbstring`, `mysqlnd`, `curl`
- **Frontend Admin**: Vanilla CSS / Bootstrap & JS

### 📂 Struktur Direktori Utama
```
siram_tumbuh_web/
├── app/
│   ├── Config/          # Konfigurasi aplikasi (Database, Routes, CORS, dll.)
│   ├── Controllers/     # Controller untuk Web Dashboard & Api/ (REST Endpoints)
│   ├── Database/        # Migrasi & Seeder database
│   ├── Models/          # Model data (ProjectModel, InventoryModel, UserModel, dll.)
│   └── Views/           # Tampilan dashboard admin (dashboard.php, sections/)
├── public/              # Document root web (index.php, assets, uploads)
├── writable/            # Folder cache, logs, dan sesi (writable)
├── .env                 # Konfigurasi environment & database local
└── composer.json        # Dependensi library PHP
```

### 🚀 Cara Menjalankan (Local Setup)

1. **Clone & Masuk ke Folder Proyek**
   ```bash
   cd siram_tumbuh_web
   ```

2. **Instalasi Dependensi**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file `env` menjadi `.env` dan sesuaikan konfigurasinya:
   ```ini
   CI_ENVIRONMENT = development
   
   database.default.hostname = 127.0.0.1
   database.default.database = siram_tumbuh
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   ```

4. **Jalankan Migrasi Database**
   ```bash
   php spark migrate
   ```

5. **Jalankan Server Lokal**
   ```bash
   php spark serve
   ```
   Secara default, web admin dapat diakses di: `http://localhost:8080`

---

## 📱 Proyek 2: Siram Tumbuh Customer App (Mobile)

Folder: `siram_tumbuh_customer/`

Aplikasi mobile B2C yang digunakan oleh pelanggan untuk memesan dan melacak status pengerjaan taman.

### 🛠️ Tech Stack & Requirements
- **Framework**: Flutter SDK >= 3.9
- **Bahasa Pemrograman**: Dart >= 3.0
- **State Management**: Riverpod (State Notifier & Providers)
- **Routing & Navigasi**: GoRouter
- **HTTP Client**: Dio (untuk komunikasi API dengan interceptor)
- **Penyimpanan Lokal**: SharedPreferences & Hive
- **Desain UI**: Material 3 dengan Google Fonts (Poppins)

### 📂 Struktur Direktori Utama
```
siram_tumbuh_customer/
├── lib/
│   ├── config/          # Pengaturan Router (GoRouter) & Tema UI (Material 3)
│   ├── core/            # Konstanta global, error handling, & utilities
│   ├── features/        # Modul Fitur (Clean Architecture)
│   │   ├── auth/        # Login, Register, & Manajemen Profil
│   │   ├── home/        # Dashboard utama pelanggan
│   │   ├── services/    # Jelajah katalog & detail layanan taman
│   │   ├── booking/     # Form pemesanan & proses checkout/pembayaran
│   │   └── projects/    # Tracker status proyek, timeline, & progress foto
│   ├── services/        # Service bersama (Dio API Client, model global)
│   └── main.dart        # Entry point aplikasi
└── pubspec.yaml         # Manajemen dependensi library Flutter
```

### 🚀 Cara Menjalankan (Local Setup)

1. **Masuk ke Folder Proyek**
   ```bash
   cd siram_tumbuh_customer
   ```

2. **Dapatkan Dependensi**
   ```bash
   flutter pub get
   ```

3. **Konfigurasi Base URL API**
   Buka file `lib/core/constants/app_constants.dart` (atau sesuaikan dengan konfigurasi target) dan arahkan ke alamat IP server lokal/hosting CodeIgniter Anda:
   ```dart
   static const String baseUrl = 'http://127.0.0.1:8080/api'; // Gunakan IP lokal jika ditest di HP fisik
   ```

4. **Jalankan Aplikasi**
   - Untuk Android/iOS:
     ```bash
     flutter run
     ```
   - Jika terdapat dependensi generator kode (build_runner):
     ```bash
     flutter pub run build_runner build --delete-conflicting-outputs
     ```

---

## 🔄 Alur Integrasi & Fitur Utama

Sistem backend web dan mobile customer bekerja secara sinergis melalui beberapa modul utama:

### 1. Sistem Booking Layanan (B2C)
* **Mobile**: Customer melihat paket katalog taman (`/api/catalogs`), memilih jadwal survei, mengisi lokasi, dan membuat reservasi proyek baru (`/api/projects` via POST).
* **Web Admin**: Admin menerima notifikasi proyek baru di sub-menu **Proyek**, mengatur jadwal penugasan survei awal, dan mengubah status proyek.

### 2. Real-Time Project Tracker
* **Web Admin**: Selama proyek berjalan, admin atau pekerja lapangan (via Worker App) mengunggah foto kemajuan pekerjaan dan memperbarui langkah timeline (`/api/assignments` & `/api/projects/progress`).
* **Mobile**: Customer dapat melihat visualisasi timeline interaktif dan galeri foto kemajuan taman mereka secara real-time di halaman detail proyek.

### 3. Integrasi Chat & Chatbot SPK
* **Mobile**: Customer dapat membuka ruang chat konsultasi langsung dengan admin (`/api/chat`). Terdapat sistem chatbot darurat/SPK yang memandu pemilihan jenis tanaman secara otomatis.
* **Web Admin**: Admin membalas pesan customer melalui panel **Chat Konsultasi** di dashboard web secara terintegrasi.

### 4. Manajemen Inventaris & Material
* **Web Admin**: Mengontrol stok bahan baku (tanaman, pupuk, media tanam) di menu **Stok/Inventaris** (`/api/inventory`), serta menyetujui atau menolak request tambahan bahan dari pekerja di lapangan (`/api/material-requests`).

---

## 📝 Panduan Pengembangan

Untuk menjaga kerapihan kode dan integrasi yang lancar, harap perhatikan hal-hal berikut:

1. **Konsistensi REST API**: Perubahan struktur tabel database wajib diikuti dengan pembaruan migrasi di proyek web (`siram_tumbuh_web`), kemudian perbarui model serializer/data mapper di aplikasi mobile customer (`siram_tumbuh_customer`).
2. **CORS (Cross-Origin Resource Sharing)**: Jika mengakses API web dari browser atau emulator lain, pastikan header CORS di `app/Config/Filters.php` dan `app/Config/Routes.php` telah mengizinkan origin dan custom header yang diperlukan (seperti `X-Worker-ID` atau `Authorization`).
3. **Penyimpanan Gambar**: Gambar progress diunggah ke folder `public/uploads` di server web dan disajikan kembali melalui endpoint API `/api/uploads/(:any)`. Pastikan permission folder `writable` dan `public/uploads` dapat ditulis (writable) oleh server.

---

*Hak Cipta © 2026 - Siram Tumbuh. Semua hak dilindungi undang-undang.*
