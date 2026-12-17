<div id="stok-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Stok &amp; Alat Gudang</h3>
                    <p class="text-subtitle text-muted">Pantau jumlah aset, sisa stok gudang, dan kondisi peralatan kerja.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Stok &amp; Alat</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="card-title mb-0">Inventaris Gudang</h4>
                <button type="button" id="btn-tambah-stok" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Barang</span>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th class="text-center">Total Aset</th>
                                <th class="text-center">Sisa Gudang</th>
                                <th class="text-center">Kondisi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="stok-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
