<div id="dashboard-content" class="hidden fade-in flex-col">
    <!-- MAZER PAGE HEADING (EXACT dist/index.html) -->
    <div class="page-heading">
        <h3>Statistik Operasional</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <!-- LEFT 9 COLUMNS (EXACT MAZER 9/3 GRID) -->
            <div class="col-12 col-lg-9">
                <!-- ROW 1: 4 KPI STATS CARDS (MAZER ICONLY BOLD CALIBRATED) -->
                <div class="row">
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-3 py-4-5">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stats-icon purple">
                                        <i class="iconly-boldProfile"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="text-muted font-semibold mb-1 text-truncate">Total Klien</h6>
                                        <h6 class="font-extrabold mb-0" id="stat-klien">0</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-3 py-4-5">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stats-icon blue">
                                        <i class="iconly-boldWork"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="text-muted font-semibold mb-1 text-truncate">Total Proyek</h6>
                                        <h6 class="font-extrabold mb-0" id="stat-total">0</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-3 py-4-5">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stats-icon green">
                                        <i class="iconly-boldWallet"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="text-muted font-semibold mb-1 text-truncate">Estimasi Omzet</h6>
                                        <h6 class="font-extrabold mb-0 text-truncate" id="stat-nilai" style="font-size: 0.92rem;">Rp 0</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-3 py-4-5">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stats-icon red">
                                        <i class="iconly-boldTime-Circle"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="text-muted font-semibold mb-1 text-truncate">On-Progress</h6>
                                        <h6 class="font-extrabold mb-0" id="stat-aktif">0</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ROW 2: MAIN BAR CHART CARD (EXACT MATCH TO MAZER PROFILE VISIT) -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">Tren Proyek Bulanan</h4>
                                <span class="badge bg-light-primary text-primary">Mitra Rizki</span>
                            </div>
                            <div class="card-body">
                                <div id="chart-container" class="w-full h-64 relative"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ROW 3: BOTTOM 4 / 8 SPLIT CARDS (EXACT MATCH TO MAZER BOTTOM ROW) -->
                <div class="row">
                    <div class="col-12 col-xl-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">Stok Menipis</h4>
                                <span class="badge bg-light-danger text-danger rounded-pill px-3" id="stat-stok-low">0</span>
                            </div>
                            <div class="card-body">
                                <div id="low-stock-list" class="space-y-3"></div>
                                <div class="mt-3">
                                    <button type="button" onclick="document.getElementById('nav-stok').click()" class="btn btn-sm btn-light-danger btn-block font-bold">
                                        Kelola Stok Gudang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">Analisa SPK Otomatis</h4>
                                <a href="javascript:void(0)" onclick="document.getElementById('nav-spk-themes').click()" class="text-sm font-bold text-primary">Tema SPK &rarr;</a>
                            </div>
                            <div class="card-body">
                                <div id="automated-spk-insights" class="space-y-3">
                                    <p class="text-sm text-muted fst-italic mb-0">Memproses data dari database...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ROW 4: ANALITIK BISNIS & LAPORAN KEUANGAN (PHASE 3) -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <h4 class="mb-0">Analitik Bisnis &amp; Laporan Keuangan</h4>
                                    <small class="text-muted">Data aktual transaksi, piutang, rasio konversi, dan tema taman terpopuler.</small>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <select id="analytics-range-filter" onchange="window.onAnalyticsRangeChange()" class="form-select form-select-sm" style="width:auto;">
                                        <option value="all">Semua Waktu</option>
                                        <option value="today">Hari Ini</option>
                                        <option value="week">Minggu Ini</option>
                                        <option value="month">Bulan Ini</option>
                                        <option value="year">Tahun Ini</option>
                                        <option value="custom">Rentang Khusus</option>
                                    </select>
                                    <input type="date" id="analytics-start-date" class="form-control form-control-sm hidden" style="width:auto;">
                                    <input type="date" id="analytics-end-date" class="form-control form-control-sm hidden" style="width:auto;">
                                    <button type="button" onclick="window.loadBusinessAnalytics()" class="btn btn-sm btn-primary">Terapkan</button>
                                    <button type="button" onclick="window.exportFinancialReport('excel')" class="btn btn-sm btn-success">Export Excel</button>
                                    <button type="button" onclick="window.exportFinancialReport('print')" class="btn btn-sm btn-outline-danger">Cetak / PDF</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3 mb-4" id="analytics-kpi-row">
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded border bg-light">
                                            <small class="text-muted d-block">Pendapatan Terverifikasi</small>
                                            <strong id="kpi-revenue" class="text-success">Rp 0</strong>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded border bg-light">
                                            <small class="text-muted d-block">Piutang / Sisa RAB</small>
                                            <strong id="kpi-receivables" class="text-warning">Rp 0</strong>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded border bg-light">
                                            <small class="text-muted d-block">Rata-Rata Nilai Proyek</small>
                                            <strong id="kpi-avg-project">Rp 0</strong>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded border bg-light">
                                            <small class="text-muted d-block">Konversi Booking → Proyek</small>
                                            <strong id="kpi-conversion">0%</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-muted mb-2">Tema Taman Paling Diminati</h6>
                                        <div id="analytics-popular-themes" class="space-y-2 small">Memuat...</div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-muted mb-2">Distribusi Status &amp; Transaksi</h6>
                                        <div id="analytics-status-dist" class="space-y-2 small">Memuat...</div>
                                    </div>
                                </div>
                                <p id="analytics-expense-note" class="mt-3 mb-0 small text-muted fst-italic"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT 3 COLUMNS (EXACT MATCH TO MAZER PROFILE + RECENT MESSAGES + BOTTOM WIDGET) -->
            <div class="col-12 col-lg-3">
                <!-- PROFILE CARD (JOHN DUCK SLOT) -->
                <div class="card">
                    <div class="card-body py-4 px-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl">
                                <span id="navbar-user-avatar" class="avatar-content bg-primary text-white">MR</span>
                            </div>
                            <div class="ms-3 name min-w-0">
                                <h5 class="font-bold mb-0 text-truncate" id="navbar-user-name">Admin Mitra Rizki</h5>
                                <h6 class="text-muted mb-0 text-truncate" id="navbar-user-role">Administrator</h6>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <div id="clock-time" class="font-extrabold" style="color: #25396f; font-size: 1rem;">00:00:00</div>
                                <div id="clock-date" class="text-muted" style="font-size: 0.72rem;"></div>
                            </div>
                            <span id="navbar-user-greeting" class="badge bg-light-primary text-primary">Online</span>
                        </div>
                    </div>
                </div>

                <!-- RECENT CLIENTS CARD (RECENT MESSAGES SLOT) -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Klien Baru Terdaftar</h4>
                    </div>
                    <div class="card-content pb-4">
                        <div id="dashboard-recent-klien" class="px-4 space-y-3 max-h-[260px] overflow-y-auto custom-scroll"></div>
                        <div class="px-4">
                            <button type="button" onclick="document.getElementById('nav-chat').click()" class="btn btn-block btn-xl btn-light-primary font-bold mt-3">
                                Buka Chat Konsultasi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- UPCOMING SCHEDULE CARD (VISITORS PROFILE SLOT) -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Jadwal Terdekat</h4>
                        <a href="javascript:void(0)" onclick="document.getElementById('nav-jadwal').click()" class="text-sm font-bold text-primary">Lihat</a>
                    </div>
                    <div class="card-body">
                        <div id="dashboard-jadwal-list" class="space-y-3">
                            <p class="text-sm text-muted fst-italic mb-0">Memuat jadwal...</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
