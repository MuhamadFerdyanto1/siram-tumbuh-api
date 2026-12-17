<div id="katalog-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Katalog Harga &amp; RAB</h3>
                    <p class="text-subtitle text-muted">Master daftar tanaman, material hardscape, dan jasa operasional untuk perhitungan RAB &amp; SPK.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Katalog RAB</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="card-title mb-0">Daftar Item Katalog</h4>
                <div class="d-flex flex-wrap gap-2">
                    <input type="file" id="input-excel-import" class="hidden" accept=".xlsx, .xls, .csv" onchange="window.uploadExcel(this)">
                    <button type="button" onclick="document.getElementById('input-excel-import').click()" class="btn btn-light-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-arrow-up"></i>
                        <span>Import Excel</span>
                    </button>
                    <button type="button" id="btn-tambah-katalog" class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Item</span>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nama Item</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Cahaya</th>
                                <th>Lokasi</th>
                                <th>Perawatan</th>
                                <th>Harga</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="katalog-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
