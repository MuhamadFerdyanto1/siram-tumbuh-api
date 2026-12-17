<div id="jadwal-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Jadwal Penugasan Proyek</h3>
                    <p class="text-subtitle text-muted">Atur jadwal survei, pengerjaan, dan perawatan untuk tim lapangan.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Jadwal Lapangan</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="card-title mb-0">Daftar Jadwal Tim</h4>
                <button type="button" id="btn-tambah-jadwal" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-calendar-plus"></i>
                    <span>Jadwal Baru</span>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pekerjaan &amp; Proyek</th>
                                <th>Tim Bertugas</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="jadwal-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
