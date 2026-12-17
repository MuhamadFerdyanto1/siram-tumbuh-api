<div id="promo-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Manajemen Banner Promo</h3>
                    <p class="text-subtitle text-muted">Banner promo yang ditampilkan di beranda aplikasi customer B2C.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Banner Promo</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card mb-4">
            <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-muted text-sm">Kelola gambar banner dan tautan promo aktif</span>
                <button type="button" id="btn-tambah-promo" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Banner</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="promo-list-container">
            <!-- Promo Cards will be rendered here -->
        </div>
    </section>
</div>
