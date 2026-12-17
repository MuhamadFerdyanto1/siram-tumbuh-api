<div id="paket-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Katalog Paket Layanan</h3>
                    <p class="text-subtitle text-muted">Katalog paket layanan B2C Mitra Rizki (Taman, Vertical Garden, Kolam, Rental &amp; Dekorasi).</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Katalog Layanan</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card mb-4">
            <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <label for="filter-paket-kategori" class="text-sm fw-bold text-muted mb-0">Filter Kategori:</label>
                    <select id="filter-paket-kategori" class="form-select w-auto">
                        <option value="Semua Kategori">Semua Kategori</option>
                        <option value="Pembuatan & Perawatan Taman">Pembuatan &amp; Perawatan Taman</option>
                        <option value="Vertical Garden">Vertical Garden</option>
                        <option value="Pembuatan Kolam">Pembuatan Kolam</option>
                        <option value="Penataan & Rental Tanaman">Penataan &amp; Rental Tanaman</option>
                        <option value="Tanaman Hias & Bibit Buah">Tanaman Hias &amp; Bibit Buah</option>
                        <option value="Dekorasi Panggung & Event">Dekorasi Panggung &amp; Event</option>
                    </select>
                </div>
                <button type="button" id="btn-tambah-paket" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Paket</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="paket-list-container">
            <!-- Paket Cards will be rendered here -->
        </div>
    </section>
</div>
