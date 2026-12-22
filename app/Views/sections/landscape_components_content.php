<div id="landscape-components-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <h3>Komponen, Gaya, Fungsi, Tanaman &amp; Aturan Adaptif</h3>
                    <p class="text-subtitle text-muted">Kelola komponen yang disetujui untuk Adaptive Composition, kompatibilitas lingkungan tanaman, serta aturan deteksi kontradiksi.</p>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <button type="button" onclick="window.loadLandscapeCatalog()" class="btn btn-outline-secondary btn-sm">Muat Ulang</button>
                    <button type="button" onclick="window.openComponentModal()" class="btn btn-primary btn-sm ms-1">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Komponen
                    </button>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="adaptive-master-tabs">
                    <li class="nav-item"><a class="nav-link active" href="javascript:void(0)" onclick="window.switchAdaptiveTab('components', this)">Komponen Adaptif</a></li>
                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="window.switchAdaptiveTab('themes', this)">Thumbnail 7 Tema</a></li>
                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="window.switchAdaptiveTab('styles', this)">Gaya Desain</a></li>
                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="window.switchAdaptiveTab('functions', this)">Fungsi Taman</a></li>
                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="window.switchAdaptiveTab('plants', this)">Syarat Tanaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="window.switchAdaptiveTab('rules', this)">Aturan Kompatibilitas</a></li>
                </ul>
            </div>
            <div class="card-body pt-4">
                <div id="adaptive-tab-components" class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Kode &amp; Komponen</th><th>Tipe &amp; Area</th><th>Cahaya / Rawat</th><th>Estimasi Biaya/m²</th><th>Status</th><th class="text-end">Aksi</th></tr>
                        </thead>
                        <tbody id="admin-components-tbody"></tbody>
                    </table>
                </div>

                <div id="adaptive-tab-themes" class="hidden">
                    <p class="small text-muted mb-3">Unggah foto proyek asli Anda (JPG, PNG, atau WEBP, maks. 4 MB) untuk mengganti thumbnail default 7 tema katalog. Perubahan langsung tampil di Customer Web.</p>
                    <div id="admin-themes-grid" class="row g-3"></div>
                </div>

                <div id="adaptive-tab-styles" class="hidden table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Thumbnail</th><th>Kode</th><th>Nama Gaya</th><th>Orientasi</th><th>Min Luas</th><th>Perawatan</th><th>Aktif</th><th class="text-end">Ganti Foto</th></tr></thead>
                        <tbody id="admin-styles-tbody"></tbody>
                    </table>
                </div>

                <div id="adaptive-tab-functions" class="hidden table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Nama Fungsi</th><th>Mapping C5 Legacy</th><th>Min Luas</th><th>Aktif</th></tr></thead>
                        <tbody id="admin-functions-tbody"></tbody>
                    </table>
                </div>

                <div id="adaptive-tab-plants" class="hidden table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Tanaman</th><th>Kategori &amp; Area</th><th>Cahaya / Air</th><th>Drainase &amp; Tanah</th><th>Validasi</th></tr></thead>
                        <tbody id="admin-plants-tbody"></tbody>
                    </table>
                </div>

                <div id="adaptive-tab-rules" class="hidden table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Kode &amp; Aturan</th><th>Scope</th><th>Outcome</th><th>Pesan / Saran</th><th class="text-end">Status</th></tr></thead>
                        <tbody id="admin-rules-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah/Edit Komponen Adaptif -->
<div id="modal-landscape-comp" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" style="z-index: 1055;">
    <div class="card mb-0 w-100 shadow-lg my-4" style="max-width: 620px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0" id="modal-comp-title">Tambah Komponen Adaptif</h5>
            <button type="button" onclick="window.closeComponentModal()" class="btn-close"></button>
        </div>
        <div class="card-body pt-4">
            <form id="form-landscape-comp" onsubmit="window.saveLandscapeComponent(event)">
                <input type="hidden" id="comp_id">
                <div class="row g-3 mb-3">
                    <div class="col-4"><label class="form-label">Kode</label><input type="text" id="comp_code" class="form-control" placeholder="CMP-HS-NEW" required></div>
                    <div class="col-8"><label class="form-label">Nama Komponen</label><input type="text" id="comp_name" class="form-control" required></div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="form-label">Tipe</label>
                        <select id="comp_type" class="form-select">
                            <option value="layout">Layout</option><option value="hardscape">Hardscape</option>
                            <option value="softscape">Softscape</option><option value="irrigation">Irrigation</option>
                            <option value="drainage">Drainage</option><option value="feature">Feature</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Orientasi</label>
                        <select id="comp_orient" class="form-select">
                            <option value="horizontal">Horizontal</option><option value="vertikal">Vertikal</option><option value="both">Keduanya</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Area</label>
                        <select id="comp_area" class="form-select">
                            <option value="outdoor">Outdoor</option><option value="semi_outdoor">Semi-Outdoor</option><option value="indoor">Indoor</option><option value="any">Semua</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-4"><label class="form-label">Biaya Min / m²</label><input type="number" id="comp_cmin" class="form-control" value="150000"></div>
                    <div class="col-4"><label class="form-label">Biaya Max / m²</label><input type="number" id="comp_cmax" class="form-control" value="250000"></div>
                    <div class="col-4">
                        <label class="form-label">Validasi</label>
                        <select id="comp_status" class="form-select">
                            <option value="draft">Draft</option><option value="needs_review">Needs Review</option><option value="approved">Approved</option><option value="archived">Archived</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea id="comp_desc" class="form-control" rows="2"></textarea></div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" onclick="window.closeComponentModal()" class="btn btn-light-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Komponen</button>
                </div>
            </form>
        </div>
    </div>
</div>
