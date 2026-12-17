<div id="database-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Database Master</h3>
                    <p class="text-subtitle text-muted">Kelola informasi Klien dan Tim Pekerja Mitra Rizki.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Database Master</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h4 class="card-title mb-0">Master Klien &amp; Pekerja</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="db-selector" class="form-select w-auto">
                        <option value="klien">Data Klien</option>
                        <option value="pekerja">Data Pekerja</option>
                    </select>
                    <button type="button" id="btn-tambah-db" class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data</span>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Tampilan Klien -->
                <div id="view-db-klien" class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nama Klien</th>
                                <th>Email</th>
                                <th>No. WhatsApp</th>
                                <th>Alamat Utama</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="klien-table-body"></tbody>
                    </table>
                </div>

                <!-- Tampilan Pekerja -->
                <div id="view-db-pekerja" class="hidden table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nama Pekerja</th>
                                <th>Posisi / Keahlian</th>
                                <th>Kontak (HP)</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="pekerja-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
