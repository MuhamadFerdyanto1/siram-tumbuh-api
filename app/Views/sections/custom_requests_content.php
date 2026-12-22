<div id="custom-requests-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <h3>Manajemen Permintaan Khusus (Custom Landscape Requests)</h3>
                    <p class="text-subtitle text-muted">Kelola kebutuhan pelanggan di luar katalog, kirim permintaan info/proposal, konversi ke proyek, dan pantau analitik kebutuhan yang belum terakomodasi.</p>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <button type="button" onclick="window.loadCustomRequests()" class="btn btn-outline-secondary btn-sm">Muat Ulang</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Gap Analytics -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card mb-0 h-100"><div class="card-body py-3">
                <h6 class="text-muted text-uppercase small fw-bold mb-2">Alasan Terbanyak Belum Terakomodasi</h6>
                <div id="cr-gap-reasons" class="small text-muted">Memuat...</div>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card mb-0 h-100"><div class="card-body py-3">
                <h6 class="text-muted text-uppercase small fw-bold mb-2">Wilayah Paling Sering Mengajukan</h6>
                <div id="cr-gap-cities" class="small text-muted">Memuat...</div>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card mb-0 h-100"><div class="card-body py-3">
                <h6 class="text-muted text-uppercase small fw-bold mb-2">Fungsi Paling Sering Diminta</h6>
                <div id="cr-gap-functions" class="small text-muted">Memuat...</div>
            </div></div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Kode &amp; Pelanggan</th><th>Lokasi &amp; Spesifikasi</th><th>Alasan Belum Terakomodasi</th><th>Status</th><th class="text-end">Aksi</th></tr>
                        </thead>
                        <tbody id="custom-requests-tbody">
                            <tr><td colspan="5" class="text-center text-muted py-4">Memuat daftar permintaan khusus...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Proses Custom Request -->
<div id="modal-custom-request" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" style="z-index: 1055;">
    <div class="card mb-0 w-100 shadow-lg my-4" style="max-width: 720px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0" id="modal-cr-title">Proses Permintaan Khusus</h5>
            <button type="button" onclick="window.closeCustomRequestModal()" class="btn-close"></button>
        </div>
        <div class="card-body pt-4">
            <div id="cr-detail-summary" class="alert alert-light border small mb-3"></div>
            <form id="form-cr-status" onsubmit="window.saveCustomRequestStatus(event)">
                <input type="hidden" id="cr_id">
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Status Proses</label>
                        <select id="cr_status" class="form-select">
                            <option value="submitted">Submitted</option>
                            <option value="under_review">Under Review</option>
                            <option value="needs_more_info">Needs More Information</option>
                            <option value="consultation_offered">Consultation Offered</option>
                            <option value="proposal_prepared">Proposal Prepared</option>
                            <option value="accepted">Accepted</option>
                            <option value="rejected">Rejected</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="col-3"><label class="form-label">Proposal Min (Rp)</label><input type="number" id="cr_prop_min" class="form-control"></div>
                    <div class="col-3"><label class="form-label">Proposal Max (Rp)</label><input type="number" id="cr_prop_max" class="form-control"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pesan Publik / Permintaan Info Tambahan / Ringkasan Proposal (Terlihat Pelanggan)</label>
                    <textarea id="cr_public_msg" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan Internal Admin (Rahasia, Tidak Terlihat Pelanggan)</label>
                    <textarea id="cr_admin_notes" class="form-control" rows="2"></textarea>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <button type="button" id="btn-cr-convert" onclick="window.convertCustomRequestToProject()" class="btn btn-success btn-sm">
                        <i class="bi bi-arrow-right-circle me-1"></i> Konversi ke Proyek
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" onclick="window.closeCustomRequestModal()" class="btn btn-light-secondary">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
            <hr class="my-3">
            <h6 class="small fw-bold text-uppercase text-muted">Riwayat Status</h6>
            <div id="cr-histories" class="small"></div>
        </div>
    </div>
</div>
