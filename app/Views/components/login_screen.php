<!-- LAYAR LOGIN (MAZER v1.0.0 AUTH SPLIT LAYOUT) -->
<div id="login-screen" class="print-hidden">
    <div id="auth">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-5 col-12 d-flex align-items-center bg-white">
                <div id="auth-left" class="w-100">
                    <div class="auth-logo d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 shadow-sm" style="width: 48px; height: 48px; background: linear-gradient(135deg, #435ebe, #198754);">
                            <i class="bi bi-tree-fill text-white fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-extrabold fs-4 lh-1" style="color: #25396f; letter-spacing: -0.02em;">MITRA RIZKI</div>
                            <small class="text-uppercase fw-bold" style="color: #198754; font-size: 0.7rem; letter-spacing: 0.08em;">Tukang Taman Pontianak</small>
                        </div>
                    </div>

                    <h1 class="auth-title">Log in.</h1>
                    <p class="auth-subtitle mb-4">Masuk ke Panel Admin untuk mengelola proyek landscape, jadwal tim, katalog RAB, dan SPK.</p>

                    <div id="login-error" class="alert alert-light-danger color-danger hidden mb-4 d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                        <span id="error-msg" class="small fw-bold text-danger">Email atau password salah!</span>
                    </div>

                    <form id="login-form" onsubmit="event.preventDefault(); document.getElementById('btn-do-login').click();">
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email" id="login-email" class="form-control form-control-xl" placeholder="Email Admin (admin@mitrarizki.com)" autocomplete="username">
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" id="login-pass" class="form-control form-control-xl" placeholder="Password" autocomplete="current-password">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        <button type="button" id="btn-do-login" class="btn btn-primary btn-block btn-lg shadow-lg mt-3 d-flex align-items-center justify-content-center gap-2">
                            <span>Masuk ke Panel</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <div class="mt-5 pt-3 border-top text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Akses khusus Administrator &amp; Supervisor Mitra Rizki
                    </div>
                </div>
            </div>

            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right" class="d-flex flex-column justify-content-between p-5 text-white">
                    <div class="d-flex justify-content-end">
                        <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill fw-semibold">
                            <i class="bi bi-geo-alt-fill me-1"></i> Pontianak, Kalimantan Barat
                        </span>
                    </div>
                    <div class="p-4 rounded-4" style="background: rgba(15, 23, 42, 0.35); backdrop-filter: blur(8px); max-width: 520px;">
                        <span class="badge bg-success mb-3 px-3 py-2">Sistem Manajemen Terpadu</span>
                        <h2 class="text-white fw-extrabold mb-3">Kelola Proyek Taman, RAB, dan Rekomendasi SPK dalam Satu Panel</h2>
                        <p class="text-white-50 mb-0">Terintegrasi dengan aplikasi Customer &amp; Worker Mitra Rizki untuk pemantauan progres harian, stok gudang, katalog layanan, dan konsultasi.</p>
                    </div>
                    <div class="text-white-50 small">
                        &copy; <?= date('Y') ?> MITRA RIZKI – Tukang Taman Pontianak
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
