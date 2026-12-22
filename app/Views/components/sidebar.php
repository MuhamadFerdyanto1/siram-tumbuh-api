<!-- MAZER SIDEBAR (CALIBRATED ICONS & EXACT TEMPLATE STRUCTURE) -->
<div id="sidebar" class="active print-hidden">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()" class="d-flex align-items-center gap-2 text-decoration-none">
                        <i class="bi bi-tree-fill" style="color: #435ebe; font-size: 1.6rem;"></i>
                        <span style="color: #25396f; font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em;">Mitra Rizki</span>
                    </a>
                </div>
                <div class="toggler">
                    <a href="javascript:void(0)" class="sidebar-hide d-xl-none d-block" aria-label="Tutup Menu">
                        <i class="bi bi-x bi-middle"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item active">
                    <a href="javascript:void(0)" id="nav-dashboard" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub">
                    <a href="javascript:void(0)" class="sidebar-link">
                        <i class="bi bi-kanban-fill"></i>
                        <span>Operasional</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-proyek" class="d-flex justify-content-between align-items-center">
                                <span class="d-inline-flex align-items-center gap-2"><i class="bi bi-briefcase-fill"></i> Proyek Klien</span>
                                <span id="badge-proyek" class="badge bg-warning text-dark rounded-pill hidden">0</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-jadwal" class="d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-event-fill"></i>
                                <span>Jadwal Lapangan</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-laporan" class="d-flex align-items-center gap-2">
                                <i class="bi bi-clipboard-check"></i>
                                <span>Laporan Lapangan</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-stok" class="d-flex justify-content-between align-items-center">
                                <span class="d-inline-flex align-items-center gap-2"><i class="bi bi-box-seam"></i> Stok &amp; Alat</span>
                                <span id="badge-stok" class="badge bg-danger rounded-pill hidden">0</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item has-sub">
                    <a href="javascript:void(0)" class="sidebar-link">
                        <i class="bi bi-shop"></i>
                        <span>Katalog &amp; B2C</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-katalog" class="d-flex align-items-center gap-2">
                                <i class="bi bi-tags-fill"></i>
                                <span>Katalog RAB</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-paket" class="d-flex align-items-center gap-2">
                                <i class="bi bi-bag-check-fill"></i>
                                <span>Katalog Layanan</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-promo" class="d-flex align-items-center gap-2">
                                <i class="bi bi-megaphone-fill"></i>
                                <span>Banner Promo</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-artikel" class="d-flex align-items-center gap-2">
                                <i class="bi bi-camera-reels"></i>
                                <span>Portofolio IG/TikTok</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-title">Data &amp; SPK</li>

                <li class="sidebar-item">
                    <a href="javascript:void(0)" id="nav-database" class="sidebar-link">
                        <i class="bi bi-people-fill"></i>
                        <span>Database Master</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub">
                    <a href="javascript:void(0)" class="sidebar-link">
                        <i class="bi bi-cpu-fill"></i>
                        <span>Sistem SPK</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-spk" class="d-flex align-items-center gap-2">
                                <i class="bi bi-diagram-3-fill"></i>
                                <span>Dataset Latih</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-spk-themes" class="d-flex align-items-center gap-2">
                                <i class="bi bi-journal-richtext"></i>
                                <span>Katalog Tema SPK</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-env-profiles" class="d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Profil Lingkungan</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-landscape-components" class="d-flex align-items-center gap-2">
                                <i class="bi bi-layers-fill"></i>
                                <span>Komponen Adaptif</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-recommendation-history" class="d-flex align-items-center gap-2">
                                <i class="bi bi-clock-history"></i>
                                <span>Riwayat Rekomendasi</span>
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="javascript:void(0)" id="nav-custom-requests" class="d-flex align-items-center gap-2">
                                <i class="bi bi-envelope-paper-fill"></i>
                                <span>Permintaan Khusus</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-title">Komunikasi &amp; Aksi</li>

                <li class="sidebar-item">
                    <a href="javascript:void(0)" id="nav-chat" class="sidebar-link justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-chat-dots-fill"></i>
                            <span>Chat Konsultasi</span>
                        </div>
                        <span id="chat-badge" class="badge bg-danger rounded-pill hidden" style="margin-left: 0;">0</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="javascript:void(0)" onclick="document.getElementById('nav-database').click(); setTimeout(() => document.getElementById('btn-tambah-db')?.click(), 100);" class="sidebar-link">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Tambah Klien</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="javascript:void(0)" onclick="document.getElementById('nav-jadwal').click(); setTimeout(() => document.getElementById('btn-tambah-jadwal')?.click(), 100);" class="sidebar-link">
                        <i class="bi bi-calendar-plus-fill"></i>
                        <span>Buat Jadwal</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="javascript:void(0)" id="btn-logout" class="sidebar-link">
                        <i class="bi bi-box-arrow-left text-danger"></i>
                        <span class="text-danger">Keluar</span>
                    </a>
                </li>
            </ul>
        </div>
        <button class="sidebar-toggler btn x" type="button" onclick="closeSidebar()" aria-label="Tutup Sidebar">
            <i class="bi bi-x"></i>
        </button>
    </div>
</div>
<div id="sidebar-backdrop" class="mazer-sidebar-backdrop hidden print-hidden" onclick="closeSidebar()"></div>
