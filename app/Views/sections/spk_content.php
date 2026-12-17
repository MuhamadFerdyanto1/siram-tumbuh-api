<div id="spk-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>SPK Dataset Latih</h3>
                    <p class="text-subtitle text-muted">Simple Additive Weighting (SAW) &amp; data latih rekomendasi tema taman.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">SPK Dataset Latih</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <button id="btn-generate-c45" class="hidden btn btn-primary mb-3">
            <i class="bi bi-cpu me-2"></i> Konfigurasi Pembobotan (Soon)
        </button>

        <div class="row g-4">
            <!-- Tabel Dataset -->
            <div class="col-12 col-xl-8">
                <div class="card mb-0">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Dataset Latih (Training Data)</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Lokasi</th>
                                        <th>Cahaya</th>
                                        <th>Perawatan</th>
                                        <th>Luas</th>
                                        <th>Anggaran</th>
                                        <th>Fungsi</th>
                                        <th>Hasil / Tema</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="spk-dataset-table">
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted fst-italic">Memuat dataset...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Tambah Dataset (Mazer Form Layout Card) -->
            <div class="col-12 col-xl-4">
                <div class="card mb-0">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Tambah Data Latih</h4>
                    </div>
                    <div class="card-body">
                        <form id="form-add-dataset">
                            <div class="form-group mb-3">
                                <label for="spk-lokasi" class="form-label">Lokasi Lahan</label>
                                <select id="spk-lokasi" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Indoor">Indoor (Dalam Ruangan)</option>
                                    <option value="Outdoor">Outdoor (Luar Ruangan)</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="spk-cahaya" class="form-label">Cahaya Matahari</label>
                                <select id="spk-cahaya" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Teduh">Teduh / Tertutup Atap</option>
                                    <option value="Panas">Panas Terik</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="spk-perawatan" class="form-label">Perawatan</label>
                                <select id="spk-perawatan" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Jarang">Jarang (Low Maintenance)</option>
                                    <option value="Sering">Sering (High Maintenance)</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="spk-luas" class="form-label">Luas Lahan</label>
                                <select id="spk-luas" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Sempit">Sempit (&lt; 10 m²)</option>
                                    <option value="Sedang">Sedang (10 - 30 m²)</option>
                                    <option value="Luas">Luas (&gt; 30 m²)</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="spk-anggaran" class="form-label">Kategori Anggaran</label>
                                <select id="spk-anggaran" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Ekonomis">Ekonomis</option>
                                    <option value="Menengah">Menengah</option>
                                    <option value="Premium">Premium</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="spk-fungsi" class="form-label">Fungsi Utama</label>
                                <select id="spk-fungsi" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Estetika Visual">Estetika Visual</option>
                                    <option value="Area Bersantai Keluarga">Area Bersantai Keluarga</option>
                                    <option value="Area Bermain">Area Bermain (Ramah anak/hewan)</option>
                                </select>
                            </div>
                            <div class="form-group mb-4">
                                <label for="spk-result-id" class="form-label">Klasifikasi (Hasil Tema)</label>
                                <select id="spk-result-id" class="form-select" required>
                                    <option value="">Memuat Tema...</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block w-100 fw-bold">
                                Simpan Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
