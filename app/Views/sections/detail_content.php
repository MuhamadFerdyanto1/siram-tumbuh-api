<div id="detail-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center g-2">
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" id="btn-kembali" class="btn btn-light-secondary d-inline-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </button>
                        <div>
                            <h3 class="mb-0">Detail Proyek &amp; RAB</h3>
                            <p class="text-subtitle text-muted mb-0">Survei lahan, desain, pembayaran, timeline, dan rincian biaya.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 text-md-end">
                    <div class="d-inline-flex flex-wrap gap-2">
                        <button type="button" id="btn-preview-print" class="btn btn-light-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-printer"></i>
                            <span>Preview Penawaran</span>
                        </button>
                        <button type="button" id="btn-simpan-detail" class="btn btn-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-save"></i>
                            <span>Simpan Proyek</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row g-4">
            <!-- KOLOM KIRI -->
            <div class="col-12 col-lg-4">
                <!-- Profil Klien & Lokasi -->
                <div class="card">
                    <div class="card-header pb-2">
                        <h4 class="card-title mb-0"><i class="bi bi-person-fill text-primary me-2"></i>Profil Klien &amp; Lokasi</h4>
                    </div>
                    <div class="card-body pt-2">
                        <h5 id="detail-nama" class="fw-bold mb-1" style="color: #25396f;"></h5>
                        <p id="detail-wa" class="text-primary text-sm fw-bold mb-2 d-flex align-items-center gap-1"><i class="bi bi-telephone-fill"></i> <span></span></p>
                        <p id="detail-alamat" class="text-muted text-sm p-3 rounded-3 mb-3" style="background-color: #f2f7ff;"></p>
                        <div class="row g-2 border-top pt-3">
                            <div class="col-6">
                                <label for="survey-panjang" class="form-label small fw-bold">P (m)</label>
                                <input type="number" id="survey-panjang" oninput="window.updateLuas()" class="form-control fw-bold">
                            </div>
                            <div class="col-6">
                                <label for="survey-lebar" class="form-label small fw-bold">L (m)</label>
                                <input type="number" id="survey-lebar" oninput="window.updateLuas()" class="form-control fw-bold">
                            </div>
                        </div>
                        <div class="mt-3 p-3 rounded-3 d-flex justify-content-between align-items-center bg-light-primary">
                            <span class="fw-bold small text-uppercase">Luas Tanah</span>
                            <span class="fw-extrabold fs-4 text-primary"><span id="survey-luas">0</span> m&sup2;</span>
                        </div>
                    </div>
                </div>

                <!-- Layanan Desain Taman -->
                <div class="card">
                    <div class="card-header pb-2">
                        <h4 class="card-title mb-0"><i class="bi bi-palette-fill text-success me-2"></i>Layanan Desain Taman</h4>
                    </div>
                    <div class="card-body pt-2 space-y-4">
                        <div>
                            <label class="form-label small fw-bold text-muted">Foto Lokasi dari Klien</label>
                            <div id="desain-foto-lokasi-container" class="rounded-3 overflow-hidden border hidden">
                                <a id="desain-foto-lokasi-link" href="#" target="_blank">
                                    <img id="desain-foto-lokasi-img" src="" alt="Foto Lokasi" class="w-100 object-cover" style="max-height: 190px;">
                                </a>
                            </div>
                            <p id="desain-foto-lokasi-empty" class="small text-muted fst-italic mb-0">Klien belum mengunggah foto lokasi.</p>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-muted">Desain 2D Taman</label>
                            <div id="desain-2d-container" class="rounded-3 overflow-hidden border hidden mb-2">
                                <a id="desain-2d-link" href="#" target="_blank">
                                    <img id="desain-2d-img" src="" alt="Desain 2D" class="w-100 object-cover" style="max-height: 190px;">
                                </a>
                            </div>
                            <input type="file" id="input-file-desain-2d" onchange="window.uploadMedia(this, 'in-desain-2d-url')" class="form-control form-control-sm">
                            <input type="hidden" id="in-desain-2d-url">
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-muted">Mapping Tata Letak (2D Map)</label>
                            <div id="desain-mapping-container" class="rounded-3 overflow-hidden border hidden mb-2">
                                <a id="desain-mapping-link" href="#" target="_blank">
                                    <img id="desain-mapping-img" src="" alt="Mapping Tata Letak" class="w-100 object-cover" style="max-height: 190px;">
                                </a>
                            </div>
                            <input type="file" id="input-file-desain-mapping" onchange="window.uploadMedia(this, 'in-desain-mapping-url')" class="form-control form-control-sm">
                            <input type="hidden" id="in-desain-mapping-url">
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="small fw-bold text-muted">Status Persetujuan:</span>
                            <span id="desain-status-badge" class="badge bg-light-secondary text-secondary">Menunggu Desain</span>
                        </div>

                        <div class="pt-3 border-top">
                            <label class="form-label small fw-bold text-muted">Upload Desain Baru / Revisi (Simpan Versi)</label>
                            <input type="file" id="input-file-desain-revisi" accept="image/*,.pdf" class="form-control form-control-sm mb-2">
                            <input type="text" id="input-catatan-desain-admin" class="form-control form-control-sm mb-2" placeholder="Catatan admin untuk versi ini (opsional)...">
                            <button type="button" onclick="window.uploadDesignRevisionVersion()" class="btn btn-sm btn-success w-100">
                                <i class="bi bi-cloud-upload me-1"></i> Unggah Versi Desain Baru
                            </button>
                            <div id="desain-revisions-history" class="mt-3 space-y-2 small"></div>
                        </div>
                        <div class="pt-3 border-top">
                            <label class="form-label small fw-bold text-muted">Konfirmasi Booking &amp; Jadwal Survei</label>
                            <div class="d-flex gap-2 mb-2">
                                <button type="button" onclick="window.confirmActiveBooking()" class="btn btn-sm btn-outline-success flex-fill">Konfirmasi Booking</button>
                            </div>
                            <input type="datetime-local" id="input-survey-date" class="form-control form-control-sm mb-2">
                            <input type="text" id="input-surveyor-name" class="form-control form-control-sm mb-2" placeholder="Nama petugas survei...">
                            <input type="text" id="input-survey-notes" class="form-control form-control-sm mb-2" placeholder="Catatan survei (opsional)...">
                            <button type="button" onclick="window.scheduleActiveSurvey()" class="btn btn-sm btn-primary w-100">Simpan Jadwal Survei</button>
                        </div>
                    </div>
                </div>

                <!-- Informasi Pembayaran -->
                <div id="payment-section" class="card hidden">
                    <div class="card-header pb-2">
                        <h4 class="card-title mb-0"><i class="bi bi-receipt text-primary me-2"></i>Informasi Pembayaran</h4>
                    </div>
                    <div class="card-body pt-2 space-y-3">
                        <p id="payment-status-badge" class="badge bg-light-primary text-primary mb-0"></p>
                        <div id="payment-proof-container" class="hidden">
                            <p class="small fw-bold text-muted mb-2">Bukti Transfer:</p>
                            <a id="payment-proof-link" href="#" target="_blank" class="d-block rounded-3 overflow-hidden border">
                                <img id="payment-proof-img" src="" alt="Bukti Pembayaran" class="w-100 object-cover" style="max-height: 190px;">
                            </a>
                        </div>
                        <div id="payment-action-container" class="hidden pt-3 border-top">
                            <button type="button" onclick="window.verifikasiPembayaran()" class="btn btn-primary w-100 fw-bold">
                                <i class="bi bi-check-circle me-1"></i> Verifikasi Pembayaran
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Realisasi Pemakaian BHP -->
                <div class="card">
                    <div class="card-header pb-2">
                        <h4 class="card-title mb-0"><i class="bi bi-bar-chart-fill text-info me-2"></i>Realisasi Pemakaian BHP</h4>
                    </div>
                    <div class="card-body pt-2">
                        <p class="small text-muted mb-3">Data ditarik otomatis dari Laporan Harian yang disetujui.</p>
                        <ul id="realisasi-list" class="list-unstyled space-y-2 small fw-bold mb-0"></ul>
                    </div>
                </div>

                <!-- Timeline Pengerjaan -->
                <div class="card">
                    <div class="card-header pb-2">
                        <h4 class="card-title mb-0"><i class="bi bi-calendar-check-fill text-warning me-2"></i>Timeline Pengerjaan</h4>
                    </div>
                    <div class="card-body pt-2 space-y-3">
                        <div><label for="timeline-survei" class="form-label small mb-1">Survei Lokasi Selesai</label><input type="date" id="timeline-survei" class="form-control form-control-sm"></div>
                        <div><label for="timeline-desain" class="form-label small mb-1">Desain Disetujui</label><input type="date" id="timeline-desain" class="form-control form-control-sm"></div>
                        <div><label for="timeline-lahan" class="form-label small mb-1">Pengerjaan Lahan</label><input type="date" id="timeline-lahan" class="form-control form-control-sm"></div>
                        <div><label for="timeline-penanaman" class="form-label small mb-1">Penanaman &amp; Irigasi</label><input type="date" id="timeline-penanaman" class="form-control form-control-sm"></div>
                        <div><label for="timeline-serah-terima" class="form-label small mb-1">Serah Terima</label><input type="date" id="timeline-serah-terima" class="form-control form-control-sm"></div>
                    </div>
                </div>

                <!-- Update Progres Lapangan -->
                <div class="card">
                    <div class="card-header pb-2">
                        <h4 class="card-title mb-0"><i class="bi bi-camera-fill text-success me-2"></i>Update Progres Lapangan</h4>
                    </div>
                    <div class="card-body pt-2 space-y-3">
                        <div>
                            <label for="progress-percentage" class="form-label small mb-1">Persentase (%)</label>
                            <input type="number" id="progress-percentage" placeholder="Contoh: 10" class="form-control form-control-sm">
                        </div>
                        <div>
                            <label for="progress-notes" class="form-label small mb-1">Catatan</label>
                            <textarea id="progress-notes" rows="2" placeholder="Catatan lapangan..." class="form-control form-control-sm"></textarea>
                        </div>
                        <div>
                            <label for="progress-photo-file" class="form-label small mb-1">Foto Bukti</label>
                            <input type="file" id="progress-photo-file" onchange="window.uploadMedia(this, 'progress-photo-url')" class="form-control form-control-sm">
                            <input type="hidden" id="progress-photo-url">
                        </div>
                        <button type="button" onclick="window.submitProyekProgress()" class="btn btn-success w-100 btn-sm fw-bold">Kirim Progres</button>
                    </div>
                </div>

                <!-- Alat Kerja Dipinjam -->
                <div class="card mb-0">
                    <div class="card-header pb-2 d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0"><i class="bi bi-tools text-primary me-2"></i>Alat Kerja</h4>
                        <button type="button" onclick="window.bukaModalPinjamAlat()" class="btn btn-sm btn-light-primary fw-bold">+ Pinjam Alat</button>
                    </div>
                    <div class="card-body pt-2">
                        <ul id="project-tools-list" class="list-unstyled space-y-2 small fw-bold mb-0"></ul>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: RAB -->
            <div class="col-12 col-lg-8">
                <div class="card mb-0 h-100 d-flex flex-column">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h4 class="card-title mb-0">Daftar Biaya RAB (Rencana)</h4>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <select id="filter-kategori-katalog" class="form-select form-select-sm w-auto">
                                <option value="">Semua Kategori</option>
                                <option value="Tanaman & Rumput">Tanaman &amp; Rumput</option>
                                <option value="Material (Hardscape)">Material (Hardscape)</option>
                                <option value="Jasa & Operasional">Jasa &amp; Operasional</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            <input type="text" id="search-katalog" placeholder="Cari..." class="form-control form-control-sm" style="width: 130px;">
                            <div class="relative inline-block text-left" id="katalog-picker-wrapper">
                                <button id="btn-toggle-katalog-dropdown" type="button" class="btn btn-sm btn-light-primary d-inline-flex align-items-center gap-1 fw-bold">
                                    <span>+ Pilih Item</span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                                <div id="dropdown-katalog-picker" class="hidden absolute right-0 mt-1 w-72 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-80 overflow-y-auto p-2"></div>
                            </div>
                            <button type="button" id="btn-tambah-rab" class="btn btn-sm btn-light-secondary fw-bold">+ Manual</button>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column flex-grow-1">
                        <div class="table-responsive flex-grow-1">
                            <table class="table table-hover table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Deskripsi Pekerjaan/Material</th>
                                        <th>Kategori</th>
                                        <th class="text-center" style="width: 72px;">Vol</th>
                                        <th class="text-center" style="width: 60px;">Unit</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="rab-table-body"></tbody>
                            </table>
                        </div>
                        <div class="mt-4 p-4 rounded-3 text-white d-flex justify-content-between align-items-center" style="background-color: #435ebe;">
                            <span class="text-uppercase small fw-bold opacity-75">Grand Total Estimasi</span>
                            <span id="rab-grand-total" class="fw-extrabold fs-4 mb-0"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
