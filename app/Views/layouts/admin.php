<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'MITRA RIZKI – Admin Dashboard' ?></title>

    <!-- Google Fonts: Nunito (Mazer v1.0.0) -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Mazer v1.0.0 Core Styles -->
    <link rel="stylesheet" href="/assets/mazer/css/bootstrap.css">
    <link rel="stylesheet" href="/assets/mazer/vendors/iconly/bold.css">
    <link rel="stylesheet" href="/assets/mazer/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="/assets/mazer/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/mazer/css/app.css">
    <link rel="stylesheet" href="/assets/mazer/css/pages/auth.css">

    <!-- Tailwind CSS Utilities (preflight disabled so Mazer Bootstrap 5 styling remains untouched) -->
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            corePlugins: {
                preflight: false
            }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Ikon Lucide & Chart.js -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Mazer + Mitra Rizki Overrides -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
</head>
<body class="mazer-admin-body">

    <!-- LAYAR LOGIN (MAZER AUTH) -->
    <?= $this->include('components/login_screen') ?>

    <!-- MAZER DEFAULT DASHBOARD SHELL (EXACT dist/index.html SHAPE) -->
    <div id="app" class="hidden">
        <?= $this->include('components/sidebar') ?>

        <div id="main">
            <?= $this->include('components/topbar') ?>

            <div class="mazer-sections-host">
                <?= $this->renderSection('content') ?>
            </div>

            <footer class="mazer-footer mt-4 print-hidden">
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p><?= date('Y') ?> &copy; MITRA RIZKI – Tukang Taman Pontianak</p>
                    </div>
                    <div class="float-end">
                        <p>Admin Panel <span class="text-danger"><i class="bi bi-heart-fill"></i></span> Template by <span class="text-primary fw-bold">Mazer</span></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- MODALS -->
    <?= $this->include('components/modals') ?>

    <!-- Mazer v1.0.0 Core Scripts -->
    <script src="/assets/mazer/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/assets/mazer/js/bootstrap.bundle.min.js"></script>

    <!-- Mitra Rizki Application Script -->
    <script type="module" src="/assets/js/app.js"></script>
    <script type="module" src="/assets/js/adaptive_admin.js"></script>
</body>
</html>
