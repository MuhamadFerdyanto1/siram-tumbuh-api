<div id="env-profiles-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-7">
                    <h3>Manajemen Profil Lingkungan Wilayah</h3>
                    <p class="text-subtitle text-muted">Kelola profil iklim, tanah, drainase, sumber data, dan status verifikasi tiap wilayah agar rekomendasi tidak mengasumsikan satu daerah.</p>
                </div>
                <div class="col-12 col-md-5 text-md-end">
                    <button type="button" onclick="window.openEnvProfileModal()" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Profil Wilayah
                    </button>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Environmental Profiles</h4>
                <button type="button" onclick="window.loadEnvProfiles()" class="btn btn-sm btn-outline-secondary">Muat Ulang</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode &amp; Nama Profil</th>
                                <th>Wilayah Tercakup</th>
                                <th>Karakter Lingkungan</th>
                                <th>Sumber &amp; Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="env-profiles-table">
                            <tr><td colspan="5" class="text-center text-muted py-4">Memuat data profil lingkungan...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah/Edit Profil Lingkungan -->
<div id="modal-env-profile" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" style="z-index: 1055;">
    <div class="card mb-0 w-100 shadow-lg my-4" style="max-width: 680px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0" id="modal-env-title">Tambah Profil Lingkungan Wilayah</h5>
            <button type="button" onclick="window.closeEnvProfileModal()" class="btn-close"></button>
        </div>
        <div class="card-body pt-4">
            <form id="form-env-profile" onsubmit="window.saveEnvProfile(event)">
                <input type="hidden" id="env_id">
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="form-label">Kode Profil</label>
                        <input type="text" id="env_code" class="form-control" placeholder="ENV-ID-JB-BDG" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label">Nama Profil</label>
                        <input type="text" id="env_name" class="form-control" placeholder="Kota Bandung — Dataran Tinggi Sejuk" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="form-label">Negara</label>
                        <input type="text" id="env_country" class="form-control" value="Indonesia">
                    </div>
                    <div class="col-4">
                        <label class="form-label">Provinsi</label>
                        <input type="text" id="env_province" class="form-control" placeholder="Jawa Barat">
                    </div>
                    <div class="col-4">
                        <label class="form-label">Kota / Kabupaten</label>
                        <input type="text" id="env_city" class="form-control" placeholder="Kota Bandung">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="form-label">Zona Iklim</label>
                        <input type="text" id="env_climate" class="form-control" placeholder="Tropis Dataran Tinggi">
                    </div>
                    <div class="col-4">
                        <label class="form-label">Tanah Dominan</label>
                        <select id="env_soil" class="form-select">
                            <option value="">-- Belum Ditentukan --</option>
                            <option value="gambut">Gambut</option>
                            <option value="tanah_merah">Tanah Merah / Latosol</option>
                            <option value="lempung">Lempung Subur</option>
                            <option value="berpasir">Berpasir</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Drainase Umum</label>
                        <select id="env_drainage" class="form-select">
                            <option value="bervariasi">Bervariasi</option>
                            <option value="baik">Baik</option>
                            <option value="sedang">Sedang</option>
                            <option value="buruk">Buruk</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="form-label">Ketersediaan Air</label>
                        <select id="env_water" class="form-select">
                            <option value="cukup">Cukup</option>
                            <option value="melimpah">Melimpah</option>
                            <option value="terbatas">Terbatas</option>
                            <option value="bervariasi">Bervariasi</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Risiko Banjir</label>
                        <select id="env_flood" class="form-select">
                            <option value="rendah">Rendah</option>
                            <option value="sedang">Sedang</option>
                            <option value="tinggi">Tinggi</option>
                            <option value="bervariasi">Bervariasi</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Status Validasi</label>
                        <select id="env_status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="needs_review">Needs Review</option>
                            <option value="verified">Verified</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sumber Informasi (Wajib untuk Verified)</label>
                    <input type="text" id="env_source" class="form-control" placeholder="Contoh: BMKG Stasiun Klimatologi / Survei Lapangan">
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan Ketidakpastian / Panduan Adaptasi</label>
                    <textarea id="env_uncertainty" class="form-control" rows="2"></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" onclick="window.closeEnvProfileModal()" class="btn btn-light-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>
