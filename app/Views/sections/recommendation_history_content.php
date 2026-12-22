<div id="recommendation-history-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <h3>Riwayat &amp; Audit Rekomendasi Pelanggan</h3>
                    <p class="text-subtitle text-muted">Pantau seluruh sesi konsultasi adaptif, hasil SAW, konsep generated, status validasi, dan berikan catatan review admin.</p>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <button type="button" onclick="window.loadRecommendationHistory()" class="btn btn-outline-secondary btn-sm">Muat Ulang</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4" id="rec-history-kpi">
        <div class="col-6 col-md-3"><div class="card mb-0"><div class="card-body py-3"><small class="text-muted">Total Sesi</small><h4 class="mb-0" id="kpi-rec-total">0</h4></div></div></div>
        <div class="col-6 col-md-3"><div class="card mb-0"><div class="card-body py-3"><small class="text-success">Katalog Resmi</small><h4 class="mb-0" id="kpi-rec-catalog">0</h4></div></div></div>
        <div class="col-6 col-md-3"><div class="card mb-0"><div class="card-body py-3"><small class="text-warning">Adaptif (Generated)</small><h4 class="mb-0" id="kpi-rec-generated">0</h4></div></div></div>
        <div class="col-6 col-md-3"><div class="card mb-0"><div class="card-body py-3"><small class="text-danger">Custom Request</small><h4 class="mb-0" id="kpi-rec-custom">0</h4></div></div></div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Tanggal &amp; Lokasi</th><th>Input Ringkas</th><th>Outcome</th><th>Validasi</th><th>Review Admin</th><th class="text-end">Detail</th></tr>
                        </thead>
                        <tbody id="rec-history-tbody">
                            <tr><td colspan="6" class="text-center text-muted py-4">Memuat riwayat rekomendasi...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Detail Sesi Rekomendasi -->
<div id="modal-rec-detail" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" style="z-index: 1055;">
    <div class="card mb-0 w-100 shadow-lg my-4" style="max-width: 780px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0">Detail Sesi Rekomendasi</h5>
            <button type="button" onclick="window.closeRecDetailModal()" class="btn-close"></button>
        </div>
        <div class="card-body pt-4" id="rec-detail-body"></div>
    </div>
</div>
