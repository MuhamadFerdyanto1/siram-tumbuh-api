<div id="laporan-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Laporan Lapangan &amp; Progress Proyek</h3>
                    <p class="text-subtitle text-muted">Progress tiap proyek dan pemakaian BHP terakumulasi otomatis.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Laporan Lapangan</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="card-title mb-0">Riwayat Laporan Harian</h4>
                <button type="button" id="btn-tambah-laporan" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-clipboard-plus"></i>
                    <span>Buat Laporan</span>
                </button>
            </div>
            <div class="card-body">
                <div id="laporan-list" class="space-y-4"></div>
            </div>
        </div>
    </section>
</div>
