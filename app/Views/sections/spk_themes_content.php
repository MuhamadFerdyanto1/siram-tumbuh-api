<div id="spk-themes-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Katalog 7 Tema Tropis SPK</h3>
                    <p class="text-subtitle text-muted">Kelola tema taman tropis Pontianak (T01-T07), profil SAW, estimasi RAB/m², dan rekomendasi tanaman.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Katalog Tema SPK</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="card-title mb-0">Daftar Tema Tropis Aktif</h4>
                <button type="button" onclick="window.openAddSpkThemeModal()" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle"></i>
                    <span>Buat Tema Baru</span>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tema &amp; Bidang</th>
                                <th>Estimasi RAB / m² &amp; Profil SAW</th>
                                <th>Rekomendasi Tanaman</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="spk-themes-table">
                            <!-- Data diload via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah/Edit Tema Tropis -->
<div id="modal-spk-theme" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="card mb-0 w-100 shadow-lg" style="max-width: 540px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0" id="modal-spk-theme-title">Tambah Tema Tropis</h5>
            <button type="button" onclick="closeSpkThemeModal()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4">
            <form id="form-spk-theme" onsubmit="saveSpkTheme(event)">
                <input type="hidden" id="spk_theme_pk">
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label for="spk_theme_id" class="form-label">Kode Tema</label>
                        <input type="text" id="spk_theme_id" class="form-control" placeholder="T08" required>
                    </div>
                    <div class="col-8">
                        <label for="spk_theme_name" class="form-label">Nama Tema</label>
                        <input type="text" id="spk_theme_name" class="form-control" placeholder="Contoh: Tropical Zen Garden" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="spk_theme_orientation" class="form-label">Orientasi Bidang</label>
                        <select id="spk_theme_orientation" class="form-select">
                            <option value="horizontal">Horizontal</option>
                            <option value="vertikal">Vertikal</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="spk_theme_function" class="form-label">Fungsi Utama (C5)</label>
                        <select id="spk_theme_function" class="form-select">
                            <option value="F1">F1 - Estetika &amp; Dekorasi</option>
                            <option value="F2">F2 - Keteduhan &amp; Kesejukan</option>
                            <option value="F3">F3 - Produktif &amp; Pangan</option>
                            <option value="F4">F4 - Relaksasi &amp; Air</option>
                            <option value="F5">F5 - Dekorasi Dinding</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label for="spk_theme_desc" class="form-label">Deskripsi Tema</label>
                    <textarea id="spk_theme_desc" class="form-control" rows="2" required></textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="spk_theme_cost_min" class="form-label">RAB Min / m² (Rp)</label>
                        <input type="number" id="spk_theme_cost_min" class="form-control" value="350000" required>
                    </div>
                    <div class="col-6">
                        <label for="spk_theme_cost_max" class="form-label">RAB Max / m² (Rp)</label>
                        <input type="number" id="spk_theme_cost_max" class="form-control" value="550000" required>
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <label for="spk_theme_c1" class="form-label">C1 Cahaya (1-5)</label>
                        <input type="number" min="1" max="5" id="spk_theme_c1" class="form-control" value="3" required>
                    </div>
                    <div class="col-4">
                        <label for="spk_theme_c2" class="form-label">C2 Rawat (1-5)</label>
                        <input type="number" min="1" max="5" id="spk_theme_c2" class="form-control" value="3" required>
                    </div>
                    <div class="col-4">
                        <label for="spk_theme_c4" class="form-label">C4 Luas (1-5)</label>
                        <input type="number" min="1" max="5" id="spk_theme_c4" class="form-control" value="3" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" onclick="closeSpkThemeModal()" class="btn btn-light-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Tema</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Tanaman Tema -->
<div id="modal-spk-recipe" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-4" style="max-width: 580px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0" id="modal-spk-plant-title">Tambah Rekomendasi Tanaman</h5>
            <button type="button" onclick="closeSpkRecipeModal()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4">
            <form id="form-spk-recipe" onsubmit="saveSpkRecipe(event)">
                <input type="hidden" id="spk_recipe_result_id">
                <input type="hidden" id="spk_plant_id">
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="spk_plant_local" class="form-label">Nama Lokal Tanaman</label>
                        <input type="text" id="spk_plant_local" class="form-control" placeholder="Contoh: Bunga Soka" required>
                    </div>
                    <div class="col-6">
                        <label for="spk_plant_scientific" class="form-label">Nama Ilmiah</label>
                        <input type="text" id="spk_plant_scientific" class="form-control" placeholder="Contoh: Ixora coccinea" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="spk_plant_photo" class="form-label">URL Foto (Opsional)</label>
                        <input type="text" id="spk_plant_photo" class="form-control" placeholder="https://... atau uploads/...">
                    </div>
                    <div class="col-6">
                        <label for="spk_plant_price" class="form-label">Estimasi Harga (Rp)</label>
                        <input type="number" id="spk_plant_price" class="form-control" placeholder="25000">
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label for="spk_plant_desc" class="form-label">Deskripsi Tanaman</label>
                    <textarea id="spk_plant_desc" class="form-control" rows="2"></textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label for="spk_plant_light" class="form-label">Kebutuhan Cahaya</label>
                        <input type="text" id="spk_plant_light" class="form-control" placeholder="Matahari penuh">
                    </div>
                    <div class="col-4">
                        <label for="spk_plant_water" class="form-label">Kebutuhan Air</label>
                        <input type="text" id="spk_plant_water" class="form-control" placeholder="Sedang">
                    </div>
                    <div class="col-4">
                        <label for="spk_plant_maint" class="form-label">Perawatan</label>
                        <input type="text" id="spk_plant_maint" class="form-control" placeholder="Ringan">
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label for="spk_plant_growth" class="form-label">Karakteristik Pertumbuhan</label>
                    <input type="text" id="spk_plant_growth" class="form-control" placeholder="Rumpun tegak 50-90 cm...">
                </div>
                <div class="form-group mb-3">
                    <label for="spk_plant_suitability" class="form-label">Kesesuaian Lingkungan Pontianak</label>
                    <textarea id="spk_plant_suitability" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group mb-4">
                    <label for="spk_plant_treatment" class="form-label">Perlakuan Tanam</label>
                    <textarea id="spk_plant_treatment" class="form-control" rows="2" placeholder="Media subur, drainase baik..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" onclick="closeSpkRecipeModal()" class="btn btn-light-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Tanaman</button>
                </div>
            </form>
        </div>
    </div>
</div>
