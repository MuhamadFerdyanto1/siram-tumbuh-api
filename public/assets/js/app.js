// =========================================================================
// MITRA RIZKI – TUKANG TAMAN PONTIANAK
// Full MySQL REST API Frontend Application (CodeIgniter 4 Backend)
// =========================================================================

// Intercept fetch untuk menyertakan X-API-KEY dan Bearer Token pada request ke /api/
const originalFetch = window.fetch;
window.fetch = function (resource, init) {
    const url = typeof resource === 'string' ? resource : resource.url;
    if (url.includes('/api/')) {
        init = init || {};
        init.headers = init.headers || {};
        const token = localStorage.getItem('mitra_rizki_token') || '';
        if (init.headers instanceof Headers) {
            init.headers.set('X-API-KEY', 'MitraRizkiSecureApiKey2026');
            if (token && !init.headers.has('Authorization')) {
                init.headers.set('Authorization', `Bearer ${token}`);
            }
        } else if (Array.isArray(init.headers)) {
            if (!init.headers.some(h => h[0].toLowerCase() === 'x-api-key')) {
                init.headers.push(['X-API-KEY', 'MitraRizkiSecureApiKey2026']);
            }
            if (token && !init.headers.some(h => h[0].toLowerCase() === 'authorization')) {
                init.headers.push(['Authorization', `Bearer ${token}`]);
            }
        } else {
            init.headers['X-API-KEY'] = 'MitraRizkiSecureApiKey2026';
            if (token && !init.headers['Authorization']) {
                init.headers['Authorization'] = `Bearer ${token}`;
            }
        }
    }
    return originalFetch.call(this, resource, init);
};

lucide.createIcons();

const ui = {
    app: document.getElementById('app'),
    login: document.getElementById('login-screen'),
    sidebar: document.getElementById('sidebar'),
    backdrop: document.getElementById('sidebar-backdrop'),
    navs: ['dashboard', 'proyek', 'database', 'jadwal', 'laporan', 'stok', 'katalog', 'paket', 'artikel', 'promo', 'chat', 'spk', 'spk-themes', 'env-profiles', 'landscape-components', 'recommendation-history', 'custom-requests'],
    contents: ['dashboard-content', 'main-content', 'database-content', 'jadwal-content', 'laporan-content', 'stok-content', 'katalog-content', 'paket-content', 'artikel-content', 'promo-content', 'chat-content', 'detail-content', 'print-content', 'spk-content', 'spk-themes-content', 'env-profiles-content', 'landscape-components-content', 'recommendation-history-content', 'custom-requests-content']
};

let state = {
    currentUser: null,
    activeProjectId: null,
    activeProjectData: null,
    activeRabItems: [],
    katalog: [],
    stok: [],
    laporanList: [],
    proyekList: [],
    klienList: [],
    pekerjaList: [],
    jadwalList: [],
    paketList: [],
    testimoniList: [],
    promoList: [],
    showArchived: false
};
let currentBhpForm = [];
let currentPaketItems = [];
let editingLaporanId = null;
let pollingTimer = null;

const formatRupiah = n => new Intl.NumberFormat('id-ID').format(Number(n) || 0);

const parseImageUrl = (url) => {
    if (!url) return '';

    const regex = /(localhost|127\.0\.0\.1|\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}):8080/g;
    url = url.replace(regex, window.location.host);

    if (url.includes('drive.google.com/file/d/')) {
        const match = url.match(/\/d\/([a-zA-Z0-9_-]+)/);
        if (match && match[1]) return `https://drive.google.com/uc?export=view&id=${match[1]}`;
    } else if (url.includes('drive.google.com/open?id=')) {
        const urlParams = new URLSearchParams(url.split('?')[1]);
        if (urlParams.has('id')) return `https://drive.google.com/uc?export=view&id=${urlParams.get('id')}`;
    }

    if (url.startsWith('uploads/')) {
        return '/' + url;
    }
    return url;
};

const syncSidebarBackdrop = () => {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar || !backdrop) return;
    if (window.innerWidth < 1200 && sidebar.classList.contains('active')) {
        backdrop.classList.remove('hidden');
    } else {
        backdrop.classList.add('hidden');
    }
};

window.openSidebar = () => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.add('active');
        syncSidebarBackdrop();
    }
};

window.closeSidebar = () => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.remove('active');
        syncSidebarBackdrop();
    }
};

window.toggleSidebar = () => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar && sidebar.classList.contains('active')) {
        window.closeSidebar();
    } else {
        window.openSidebar();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        if (window.innerWidth < 1200) {
            sidebar.classList.remove('active');
        } else {
            sidebar.classList.add('active');
        }
        syncSidebarBackdrop();
    }

    document.querySelectorAll('.sidebar-hide').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            window.closeSidebar();
        });
    });

    window.addEventListener('resize', () => {
        if (!sidebar) return;
        if (window.innerWidth < 1200) {
            sidebar.classList.remove('active');
        } else {
            sidebar.classList.add('active');
        }
        syncSidebarBackdrop();
    });

    document.querySelectorAll('.sidebar-item.has-sub > .sidebar-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const parentItem = link.closest('.sidebar-item.has-sub');
            const submenu = parentItem?.querySelector('.submenu');
            if (!submenu) return;
            const isOpen = submenu.classList.contains('active');
            submenu.classList.toggle('active', !isOpen);
            submenu.style.display = isOpen ? 'none' : 'block';
        });
    });

    if (typeof window.PerfectScrollbar === 'function') {
        const container = document.querySelector('.sidebar-wrapper');
        if (container) {
            new window.PerfectScrollbar(container, { wheelPropagation: false });
        }
    }

    checkAuthSession();
});

window.uploadMedia = async (fileInput, targetInputId) => {
    const file = fileInput.files[0];
    if (!file) return;

    const targetInput = document.getElementById(targetInputId);
    const originalPlaceholder = targetInput.placeholder;
    targetInput.value = 'Mengunggah file...';
    targetInput.disabled = true;

    const formData = new FormData();
    formData.append('file', file);

    try {
        const res = await fetch('/api/upload', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (res.ok && data.url) {
            const absoluteUrl = data.url.startsWith('/') ? window.location.origin + data.url : data.url;
            targetInput.value = absoluteUrl;

            let prefix = '';
            if (targetInputId === 'in-desain-2d-url') prefix = 'desain-2d';
            else if (targetInputId === 'in-desain-mapping-url') prefix = 'desain-mapping';

            if (prefix) {
                const container = document.getElementById(prefix + '-container');
                const img = document.getElementById(prefix + '-img');
                const link = document.getElementById(prefix + '-link');
                if (container && img && link) {
                    img.src = absoluteUrl;
                    link.href = absoluteUrl;
                    container.classList.remove('hidden');
                }
            }

            alert('File berhasil diunggah!');
        } else {
            alert('Gagal unggah: ' + (data.message || 'Error'));
            targetInput.value = '';
        }
    } catch (e) {
        alert('Terjadi kesalahan koneksi saat mengunggah.');
        targetInput.value = '';
    } finally {
        targetInput.disabled = false;
        targetInput.placeholder = originalPlaceholder;
        fileInput.value = '';
    }
};

window.uploadExcel = async (fileInput) => {
    const file = fileInput.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('excel', file);

    try {
        const res = await fetch('/api/catalogs/import', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (res.ok) {
            alert(data.message || 'Excel berhasil diunggah.');
            if (window.loadKatalogAPI) window.loadKatalogAPI();
        } else {
            alert('Gagal unggah: ' + (data.messages?.error || data.message || 'Error'));
        }
    } catch (e) {
        alert('Terjadi kesalahan koneksi saat mengunggah Excel.');
    } finally {
        fileInput.value = '';
    }
};

window.submitProyekProgress = async () => {
    if (!state.activeProjectId) {
        alert('Pilih proyek terlebih dahulu.');
        return;
    }

    const percentage = document.getElementById('progress-percentage').value;
    const notes = document.getElementById('progress-notes').value;
    const photoUrl = document.getElementById('progress-photo-url').value;

    if (!percentage) {
        alert('Persentase progres wajib diisi.');
        return;
    }

    const payload = {
        progress_percentage: parseFloat(percentage),
        notes: notes,
    };

    if (photoUrl) {
        payload.photos = [{
            photo_url: photoUrl,
            timestamp: new Date().toISOString()
        }];
    }

    try {
        const res = await fetch(`/api/projects/${state.activeProjectId}/progress`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (res.ok) {
            alert('Progres berhasil diperbarui!');
            document.getElementById('progress-percentage').value = '';
            document.getElementById('progress-notes').value = '';
            document.getElementById('progress-photo-url').value = '';
            document.getElementById('progress-photo-file').value = '';

            if (window.loadProyekAPI) window.loadProyekAPI();
            if (window.loadLaporanAPI) window.loadLaporanAPI();
        } else {
            alert('Gagal mengirim progres: ' + (data.messages?.error || data.message || 'Error'));
        }
    } catch (e) {
        alert('Terjadi kesalahan saat mengirim progres.');
    }
};

// --- CLOCK SCRIPT ---
function updateClock() {
    const now = new Date();
    const timeEl = document.getElementById('clock-time');
    const dateEl = document.getElementById('clock-date');
    if (timeEl) timeEl.innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    if (dateEl) dateEl.innerText = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
}
setInterval(updateClock, 1000);
updateClock();

const switchView = (contentId) => {
    ui.contents.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    });
    const target = document.getElementById(contentId);
    if (target) {
        target.classList.remove('hidden');
        target.classList.add('flex');
    }
    document.querySelectorAll('#sidebar .sidebar-item').forEach(item => item.classList.remove('active'));
    document.querySelectorAll('#sidebar .submenu-item').forEach(item => item.classList.remove('active'));

    ui.navs.forEach(nav => {
        const el = document.getElementById(`nav-${nav}`);
        if (!el) return;
        const isActive = contentId === `${nav === 'proyek' ? 'main' : nav}-content`;
        if (isActive) {
            const subItem = el.closest('.submenu-item');
            const sidebarItem = el.closest('.sidebar-item');
            if (subItem) {
                subItem.classList.add('active');
                const parentSubmenu = subItem.closest('.submenu');
                if (parentSubmenu) {
                    parentSubmenu.classList.add('active');
                    parentSubmenu.style.display = 'block';
                }
            }
            if (sidebarItem) {
                sidebarItem.classList.add('active');
            }
        }
    });
    if (window.innerWidth < 1200) {
        window.closeSidebar();
    }
    window.scrollTo({ top: 0, behavior: 'instant' });
    lucide.createIcons();

    const titles = {
        'dashboard': 'MITRA RIZKI / Ringkasan Operasional',
        'proyek': 'MITRA RIZKI / Manajemen Proyek Klien',
        'database': 'MITRA RIZKI / Database Master Klien & Pekerja',
        'jadwal': 'MITRA RIZKI / Jadwal Penugasan Lapangan',
        'laporan': 'MITRA RIZKI / Laporan Lapangan & BHP',
        'stok': 'MITRA RIZKI / Stok & Alat Gudang',
        'katalog': 'MITRA RIZKI / Katalog Harga & RAB',
        'paket': 'MITRA RIZKI / Katalog Paket Layanan (B2C)',
        'artikel': 'MITRA RIZKI / Testimoni Instagram',
        'promo': 'MITRA RIZKI / Banner Promo (B2C)',
        'chat': 'MITRA RIZKI / Chat Konsultasi Pelanggan',
        'spk': 'MITRA RIZKI / SPK Dataset Latih (SAW & C4.5)',
        'spk-themes': 'MITRA RIZKI / Katalog Tema SPK (7 Tema)',
        'env-profiles': 'MITRA RIZKI / Profil Lingkungan Wilayah',
        'landscape-components': 'MITRA RIZKI / Komponen & Aturan Adaptif',
        'recommendation-history': 'MITRA RIZKI / Riwayat & Audit Rekomendasi',
        'custom-requests': 'MITRA RIZKI / Permintaan Khusus & Gap Analytics',
        'detail': 'MITRA RIZKI / Detail Proyek & RAB',
        'print': 'MITRA RIZKI / Preview Dokumen Penawaran'
    };
    const currentNav = ui.navs.find(n => contentId === `${n === 'proyek' ? 'main' : n}-content`) || (contentId.includes('detail') ? 'detail' : 'print');
    const titleEl = document.getElementById('topbar-title');
    if (titleEl) titleEl.innerText = titles[currentNav] || 'MITRA RIZKI – Tukang Taman Pontianak';
};

ui.navs.forEach(nav => {
    const el = document.getElementById(`nav-${nav}`);
    if (el) el.onclick = () => { switchView(`${nav === 'proyek' ? 'main' : nav}-content`); };
});

// =========================================================================
// AUTHENTICATION (MYSQL BACKEND /api/auth/login & /api/auth/me)
// =========================================================================
function updateNavbarUser(user) {
    const name = user?.name || user?.nama || user?.email || 'Admin Mitra Rizki';
    const roleRaw = user?.role || 'Administrator';
    const role = roleRaw.charAt(0).toUpperCase() + roleRaw.slice(1);
    const initials = name
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map(part => part[0].toUpperCase())
        .join('') || 'MR';

    const nameEl = document.getElementById('navbar-user-name');
    const roleEl = document.getElementById('navbar-user-role');
    const greetEl = document.getElementById('navbar-user-greeting');
    const avatarEl = document.getElementById('navbar-user-avatar');

    if (nameEl) nameEl.innerText = name;
    if (roleEl) roleEl.innerText = role;
    if (greetEl) greetEl.innerText = `Halo, ${name.split(' ')[0]}!`;
    if (avatarEl) avatarEl.innerText = initials;
}

function showLoginView() {
    if (ui.login) ui.login.classList.remove('hidden');
    if (ui.app) ui.app.classList.add('hidden');
    if (ui.sidebar) ui.sidebar.classList.add('hidden');
}

function showAdminShell(user) {
    updateNavbarUser(user);
    if (ui.login) ui.login.classList.add('hidden');
    if (ui.app) ui.app.classList.remove('hidden');
    if (ui.sidebar) {
        ui.sidebar.classList.remove('hidden');
        if (window.innerWidth >= 1200) {
            ui.sidebar.classList.add('active');
        }
    }
    syncSidebarBackdrop();
}

async function checkAuthSession() {
    const token = localStorage.getItem('mitra_rizki_token');
    if (!token) {
        showLoginView();
        return;
    }

    try {
        const res = await fetch('/api/auth/me');
        const json = await res.json();
        if (res.ok && json.success && json.data?.user) {
            state.currentUser = json.data.user;
            showAdminShell(state.currentUser);
            switchView('dashboard-content');
            initDataListeners();
        } else {
            localStorage.removeItem('mitra_rizki_token');
            localStorage.removeItem('mitra_rizki_user');
            showLoginView();
        }
    } catch (e) {
        showLoginView();
    }
}

document.getElementById('btn-do-login').onclick = async () => {
    const email = document.getElementById('login-email').value.trim();
    const pass = document.getElementById('login-pass').value;
    const errBox = document.getElementById('login-error');
    const errMsg = document.getElementById('error-msg');
    if (!email || !pass) {
        if (errMsg) errMsg.innerText = 'Email dan password wajib diisi!';
        if (errBox) errBox.classList.remove('hidden');
        return;
    }

    const btn = document.getElementById('btn-do-login');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span><span>Memproses...</span>';
    if (errBox) errBox.classList.add('hidden');

    try {
        const res = await fetch('/api/auth/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                email: email,
                password: pass,
                required_role: ['admin', 'supervisor']
            })
        });
        const json = await res.json();

        if (res.ok && json.success && json.data?.token) {
            localStorage.setItem('mitra_rizki_token', json.data.token);
            localStorage.setItem('mitra_rizki_user', JSON.stringify(json.data.user));
            state.currentUser = json.data.user;
            showAdminShell(state.currentUser);
            switchView('dashboard-content');
            initDataListeners();
        } else {
            if (errMsg) errMsg.innerText = json.message || 'Email atau password salah!';
            if (errBox) errBox.classList.remove('hidden');
        }
    } catch (err) {
        if (errMsg) errMsg.innerText = 'Gagal menghubungi server autentikasi.';
        if (errBox) errBox.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span>Masuk ke Panel</span><i class="bi bi-arrow-right"></i>';
        lucide.createIcons();
    }
};

document.getElementById('btn-logout').onclick = async () => {
    if (confirm('Keluar dari sesi Admin Mitra Rizki?')) {
        try {
            await fetch('/api/auth/logout', { method: 'POST' });
        } catch (e) {}
        localStorage.removeItem('mitra_rizki_token');
        localStorage.removeItem('mitra_rizki_user');
        state.currentUser = null;
        window.location.reload();
    }
};

// =========================================================================
// AUTOMATED SPK INSIGHTS (DASHBOARD)
// =========================================================================
function runAutomatedSPK() {
    const insightsContainer = document.getElementById('automated-spk-insights');
    if (!insightsContainer) return;
    insightsContainer.innerHTML = '';
    let insights = [];

    // Rule 1: Stok Kritis
    const criticalStok = state.stok.filter(s => (s.sisa !== undefined ? s.sisa : s.jumlah) <= 5);
    if (criticalStok.length > 0) {
        insights.push({
            type: 'warning',
            title: 'Stok Material / Alat Menipis',
            desc: `Terdapat ${criticalStok.length} item (termasuk ${criticalStok[0].nama}) dengan stok <= 5 unit. Segera lakukan pengadaan untuk kelancaran proyek.`
        });
    } else {
        insights.push({
            type: 'good',
            title: 'Stok Gudang & Material Aman',
            desc: 'Seluruh persediaan material dan alat kerja Mitra Rizki berada dalam jumlah aman (> 5 unit).'
        });
    }

    // Rule 2: Proyek Menunggu Survei
    const surveiPending = state.proyekList.filter(p => p.status === 'Menunggu Survei' && p.is_archived != 1);
    if (surveiPending.length > 0) {
        insights.push({
            type: 'action',
            title: 'Tindak Lanjut Survei Lokasi Klien',
            desc: `Ada ${surveiPending.length} proyek klien yang menunggu jadwal survei lokasi di Pontianak & sekitarnya. Segera jadwalkan tim survei.`
        });
    }

    // Rule 3: Analisa Beban Kerja (Jadwal)
    const jadwalBerjalan = state.jadwalList.filter(j => j.status !== 'Selesai' && j.status !== 'Batal');
    if (jadwalBerjalan.length >= 3) {
        insights.push({
            type: 'alert',
            title: 'Beban Jadwal Lapangan Padat',
            desc: `Terdapat ${jadwalBerjalan.length} jadwal penugasan aktif. Pastikan pembagian Tim Mandor, Vertical Garden, Kolam, dan Perawatan tidak bentrok.`
        });
    }

    // Rule 4: Monitoring Progres Harian
    const proyekJalan = state.proyekList.filter(p => p.status === 'Sedang Dikerjakan' && p.is_archived != 1);
    const todayStr = new Date().toDateString();
    const laporansToday = state.laporanList.filter(l => {
        const dStr = l.tanggal || l.created_at;
        return dStr ? new Date(dStr).toDateString() === todayStr : false;
    });
    const lapProyekIds = laporansToday.map(l => String(l.proyek_id || l.project_id));
    const unhandledProyek = proyekJalan.filter(p => !lapProyekIds.includes(String(p.id)));

    if (unhandledProyek.length > 0) {
        insights.push({
            type: 'warning',
            title: 'Monitoring Laporan Harian Proyek',
            desc: `${unhandledProyek.length} proyek sedang dikerjakan namun belum ada laporan harian masuk hari ini.`
        });
    }

    if (insights.length === 0) {
        insightsContainer.innerHTML = '<p class="text-sm text-muted fst-italic mb-0">Sistem berjalan optimal. Belum ada peringatan operasional saat ini.</p>';
    } else {
        insights.forEach(ins => {
            let icon = 'bi-info-circle-fill', alertClass = 'alert-light-primary', iconColor = 'text-primary';
            if (ins.type === 'warning') { icon = 'bi-exclamation-triangle-fill'; alertClass = 'alert-light-danger'; iconColor = 'text-danger'; }
            if (ins.type === 'action') { icon = 'bi-briefcase-fill'; alertClass = 'alert-light-primary'; iconColor = 'text-primary'; }
            if (ins.type === 'alert') { icon = 'bi-clock-history'; alertClass = 'alert-light-warning'; iconColor = 'text-warning'; }
            if (ins.type === 'good') { icon = 'bi-check-circle-fill'; alertClass = 'alert-light-success'; iconColor = 'text-success'; }

            insightsContainer.innerHTML += `
                <div class="alert ${alertClass} mb-0 d-flex align-items-start gap-3">
                    <i class="bi ${icon} ${iconColor} fs-5 mt-1"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1" style="margin-left: 0; color: #25396f;">${ins.title}</h6>
                        <p class="mb-0 small text-muted">${ins.desc}</p>
                    </div>
                </div>
            `;
        });
    }
    lucide.createIcons();
}

// =========================================================================
// INITIALIZE ALL MYSQL DATA LOADERS
// =========================================================================
function initDataListeners() {
    // 1. JADWAL PENUGASAN LAPANGAN (MYSQL /api/assignments)
    window.loadJadwalAPI = async () => {
        const table = document.getElementById('jadwal-table-body');
        const dashList = document.getElementById('dashboard-jadwal-list');
        if (!table || !dashList) return;

        try {
            const res = await fetch('/api/assignments');
            const json = await res.json();
            let jadwalArr = json.data || json || [];
            if (!Array.isArray(jadwalArr)) jadwalArr = [];

            jadwalArr.sort((a, b) => new Date(a.tanggal || a.assigned_date || 0) - new Date(b.tanggal || b.assigned_date || 0));
            state.jadwalList = jadwalArr;

            table.innerHTML = '';
            dashList.innerHTML = '';
            let upcCount = 0;

            if (jadwalArr.length === 0) {
                table.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400 italic font-medium">Belum ada jadwal terdaftar.</td></tr>';
                dashList.innerHTML = '<p class="text-xs text-gray-400 italic">Belum ada jadwal terdekat.</p>';
            }

            jadwalArr.forEach(j => {
                const rawDate = j.tanggal || j.assigned_date;
                const tgl = rawDate ? new Date(rawDate).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';

                if (j.status !== 'Selesai' && upcCount < 4) {
                    upcCount++;
                    dashList.innerHTML += `
                        <div class="d-flex justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                            <div class="min-w-0">
                                <div class="text-primary fw-bold mb-1" style="font-size: 0.72rem;"><i class="bi bi-calendar-event me-1"></i>${tgl}</div>
                                <div class="fw-bold text-truncate" style="color: #25396f; font-size: 0.9rem;">${j.tugas || 'Pekerjaan Taman'}</div>
                                <div class="text-muted text-truncate mt-1" style="font-size: 0.78rem;"><i class="bi bi-geo-alt-fill me-1 text-primary"></i>${j.nama_proyek || 'Proyek Umum'}</div>
                            </div>
                            <span class="badge bg-light-primary text-primary flex-shrink-0">${j.tim || 'Tim Lapangan'}</span>
                        </div>
                    `;
                }

                const statusOpts = ['Belum Mulai', 'Berjalan', 'Selesai'].map(opt => `<option value="${opt}" ${j.status === opt ? 'selected' : ''}>${opt}</option>`).join('');

                table.innerHTML += `
                    <tr class="border-b border-gray-100 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <td class="p-4 font-black">${tgl}</td>
                        <td class="p-4">
                            <p class="font-bold text-gray-800">${j.tugas || '-'}</p>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">${j.nama_proyek || '-'}</p>
                        </td>
                        <td class="p-4"><span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black">${j.tim || '-'}</span></td>
                        <td class="p-4">
                            <select onchange="window.ubahStatusJadwal('${j.id}', this.value)" class="bg-white border border-gray-200 px-3 py-1.5 rounded-xl text-xs font-bold outline-none cursor-pointer shadow-sm focus:ring-2 focus:ring-blue-500">
                                ${statusOpts}
                            </select>
                        </td>
                        <td class="p-4 text-right">
                            <button onclick="window.hapusJadwal('${j.id}')" class="text-red-400 hover:text-red-600 p-2 bg-white rounded-lg shadow-sm border border-gray-100 transition-colors"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </td>
                    </tr>
                `;
            });

            if (upcCount === 0 && jadwalArr.length > 0) {
                dashList.innerHTML = '<p class="text-xs text-gray-400 italic">Semua jadwal telah selesai dikerjakan.</p>';
            }
            lucide.createIcons();
            runAutomatedSPK();
        } catch (e) {
            console.error('Gagal memuat jadwal MySQL', e);
        }
    };

    // 2. DATABASE MASTER KLIEN (MYSQL /api/users?role=client)
    window.loadKlienAPI = async () => {
        const table = document.getElementById('klien-table-body');
        const selKlien = document.getElementById('input-klien-id');
        const recentList = document.getElementById('dashboard-recent-klien');
        if (!table || !selKlien) return;

        try {
            const res = await fetch('/api/users?role=client');
            const json = await res.json();
            let kArr = json.data || json || [];
            if (!Array.isArray(kArr)) kArr = [];

            kArr.sort((a, b) => (a.nama || '').localeCompare(b.nama || ''));
            state.klienList = kArr;

            table.innerHTML = '';
            selKlien.innerHTML = '<option value="">-- Pilih Klien Terdaftar --</option>';
            if (recentList) recentList.innerHTML = '';

            const statKlienEl = document.getElementById('stat-klien');
            if (statKlienEl) statKlienEl.innerText = kArr.length;

            let recentKArr = [...kArr].sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0)).slice(0, 5);
            if (recentKArr.length === 0 && recentList) {
                recentList.innerHTML = '<p class="text-xs text-gray-400 italic">Belum ada klien mendaftar.</p>';
            }
            const avatarBgPalette = ['#9694ff', '#57caeb', '#5ddab4', '#435ebe', '#ff7976'];
            recentKArr.forEach((k, idx) => {
                const d = k.created_at ? new Date(k.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) : 'Baru';
                const initial = (k.nama || 'K').trim().charAt(0).toUpperCase();
                const bgColor = avatarBgPalette[idx % avatarBgPalette.length];
                if (recentList) {
                    recentList.innerHTML += `
                        <div class="recent-message d-flex align-items-center py-2 border-bottom">
                            <div class="avatar avatar-md flex-shrink-0">
                                <span class="avatar-content rounded-circle fw-bold text-white" style="background-color: ${bgColor}; width: 40px; height: 40px;">${initial}</span>
                            </div>
                            <div class="name ms-3 min-w-0 flex-grow-1">
                                <h6 class="mb-0 fw-bold text-truncate" style="color: #25396f;">${k.nama}</h6>
                                <small class="text-muted d-block text-truncate">${k.email || k.wa || '-'}</small>
                            </div>
                            <span class="badge bg-light-secondary text-secondary ms-2 flex-shrink-0" style="font-size: 0.7rem;">${d}</span>
                        </div>
                    `;
                }
            });

            if (kArr.length === 0) {
                table.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400 italic">Database klien kosong.</td></tr>';
            }
            kArr.forEach(k => {
                const waClean = (k.wa || '').replace(/[^0-9]/g, '');
                selKlien.innerHTML += `<option value="${k.id}">${k.nama} (${k.wa || '-'})</option>`;
                table.innerHTML += `<tr class="border-b hover:bg-blue-50 font-medium"><td class="p-4 text-gray-900 font-bold">${k.nama}</td><td class="p-4 text-gray-600">${k.email || '-'}</td><td class="p-4 text-blue-600 font-bold"><a href="https://wa.me/${waClean}" target="_blank" class="hover:underline flex items-center"><i data-lucide="phone" class="w-3 h-3 mr-1"></i>${k.wa || '-'}</a></td><td class="p-4 text-xs text-gray-500">${k.alamat || '-'}</td><td class="p-4 text-right flex justify-end space-x-2"><button onclick="window.editKlien('${k.id}')" class="text-amber-500 hover:text-amber-700 p-1.5 bg-amber-50 rounded-lg"><i data-lucide="pencil" class="w-4 h-4"></i></button><button onclick="window.hapusKlien('${k.id}')" class="text-red-400 hover:text-red-600 p-1.5 bg-red-50 rounded-lg"><i data-lucide="trash-2" class="w-4 h-4"></i></button></td></tr>`;
            });
            lucide.createIcons();
        } catch (e) {
            console.error('Gagal memuat klien MySQL', e);
        }
    };

    // 3. DATABASE MASTER PEKERJA (MYSQL /api/users?role=worker)
    window.loadPekerjaAPI = async () => {
        const table = document.getElementById('pekerja-table-body');
        if (!table) return;

        try {
            const res = await fetch('/api/users?role=worker');
            const json = await res.json();
            let pArr = json.data || json || [];
            if (!Array.isArray(pArr)) pArr = [];

            pArr.sort((a, b) => (a.nama || '').localeCompare(b.nama || ''));
            state.pekerjaList = pArr;

            table.innerHTML = '';
            if (pArr.length === 0) {
                table.innerHTML = '<tr><td colspan="4" class="p-8 text-center text-gray-400 italic">Database pekerja kosong.</td></tr>';
            }
            pArr.forEach(p => {
                const hpClean = (p.hp || '').replace(/[^0-9]/g, '');
                table.innerHTML += `<tr class="border-b hover:bg-blue-50 font-medium"><td class="p-4 text-gray-900 font-bold">${p.nama}<span class="block text-[10px] text-gray-400 font-normal">${p.email || ''}</span></td><td class="p-4 text-gray-600">${p.posisi || 'Tukang Taman'}</td><td class="p-4 text-blue-600 font-bold"><a href="https://wa.me/${hpClean}" target="_blank" class="hover:underline flex items-center"><i data-lucide="phone" class="w-3 h-3 mr-1"></i>${p.hp || '-'}</a></td><td class="p-4 text-right flex justify-end space-x-2"><button onclick="window.editPekerja('${p.id}')" class="text-amber-500 hover:text-amber-700 p-1.5 bg-amber-50 rounded-lg"><i data-lucide="pencil" class="w-4 h-4"></i></button><button onclick="window.hapusPekerja('${p.id}')" class="text-red-400 hover:text-red-600 p-1.5 bg-red-50 rounded-lg"><i data-lucide="trash-2" class="w-4 h-4"></i></button></td></tr>`;
            });
            lucide.createIcons();
        } catch (e) {
            console.error('Gagal memuat pekerja MySQL', e);
        }
    };

    // 4. PROYEK KLIEN (MYSQL /api/projects)
    window.loadProyekAPI = async () => {
        try {
            const res = await fetch('/api/projects');
            const data = await res.json();
            const table = document.getElementById('table-body');
            const selLaporan = document.getElementById('in-laporan-proyek');
            const selJadwal = document.getElementById('in-jadwal-proyek');
            const selStokLok = document.getElementById('in-stok-lokasi');
            if (!table) return;
            table.innerHTML = '';
            if (selLaporan) selLaporan.innerHTML = '<option value="">Pilih Proyek...</option>';
            if (selJadwal) selJadwal.innerHTML = '<option value="">Pilih Proyek...</option>';
            let valStokLok = 'Gudang Utama';
            if (selStokLok) {
                valStokLok = selStokLok.value;
                selStokLok.innerHTML = '<option value="Gudang Utama">Gudang Utama</option><option value="Tempat Servis (Perbaikan)">Tempat Servis (Perbaikan)</option>';
            }

            let stats = { total: 0, aktif: 0, omzet: 0 };
            let monthlyTrend = { 'Jan': 0, 'Feb': 0, 'Mar': 0, 'Apr': 0, 'Mei': 0, 'Jun': 0, 'Jul': 0, 'Agu': 0, 'Sep': 0, 'Okt': 0, 'Nov': 0, 'Des': 0 };
            let proyekArr = data.data || data || [];
            if (!Array.isArray(proyekArr)) proyekArr = [];

            proyekArr.forEach(d => {
                if (d.created_at) {
                    const dDate = new Date(d.created_at);
                    const mName = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][dDate.getMonth()];
                    if (monthlyTrend[mName] !== undefined) monthlyTrend[mName]++;
                }
                if (selLaporan) selLaporan.innerHTML += `<option value="${d.id}">${d.nama_klien}</option>`;
                if (selJadwal) selJadwal.innerHTML += `<option value="${d.id}">${d.nama_klien}</option>`;
                if (selStokLok && d.status !== 'Selesai' && d.is_archived != 1) {
                    selStokLok.innerHTML += `<option value="Proyek: ${d.nama_klien}">Proyek: ${d.nama_klien}</option>`;
                }
            });
            if (selStokLok && Array.from(selStokLok.options).some(o => o.value === valStokLok)) selStokLok.value = valStokLok;
            state.proyekList = proyekArr;
            proyekArr.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));

            const visibleProyek = state.showArchived ? proyekArr : proyekArr.filter(p => p.is_archived != 1);

            const pendingSurvei = proyekArr.filter(p => p.status === 'Menunggu Survei' && p.is_archived != 1).length;
            const badgeProyek = document.getElementById('badge-proyek');
            if (badgeProyek) {
                badgeProyek.innerText = pendingSurvei;
                if (pendingSurvei > 0) badgeProyek.classList.remove('hidden');
                else badgeProyek.classList.add('hidden');
            }

            if (visibleProyek.length === 0) {
                table.innerHTML = `<tr><td colspan="4" class="p-8 text-center text-gray-400 italic">${state.showArchived ? 'Tidak ada proyek diarsip.' : 'Belum ada proyek berjalan.'}</td></tr>`;
            }

            visibleProyek.forEach(d => {
                stats.total++;
                if (d.status !== 'Selesai' && d.status !== 'Batal') stats.aktif++;
                if (typeof d.rabItems === 'string') {
                    try { d.rabItems = JSON.parse(d.rabItems); } catch (e) {}
                }
                if (d.status !== 'Batal' && d.rabItems && Array.isArray(d.rabItems)) {
                    let projTotal = 0;
                    d.rabItems.forEach(i => {
                        let isPersen = (i.satuan && (i.satuan.toUpperCase() === 'PERSEN' || i.satuan === '%'));
                        if (isPersen) {
                            projTotal -= Math.round(projTotal * (i.qty || 0) / 100);
                        } else {
                            projTotal += ((i.qty || 0) * (i.harga || 0));
                        }
                    });
                    stats.omzet += projTotal;
                }

                const isArchived = d.is_archived == 1;
                let statusColor = 'bg-gray-50';
                if (['Selesai'].includes(d.status)) statusColor = 'bg-green-50 border-green-200 text-green-700';
                else if (['Sedang Dikerjakan'].includes(d.status)) statusColor = 'bg-blue-50 border-blue-200 text-blue-700';
                else if (['Menunggu Survei', 'Pembuatan RAB', 'Negosiasi', 'Survey'].includes(d.status)) statusColor = 'bg-amber-50 border-amber-200 text-amber-700';
                else if (['Batal'].includes(d.status)) statusColor = 'bg-red-50 border-red-200 text-red-700';

                const selectHtml = `<select onchange="window.ubahStatusProyek('${d.id}', this.value)" class="${statusColor} border px-2 py-1.5 rounded-lg text-xs font-bold outline-none cursor-pointer">` + ['Survey', 'Menunggu Survei', 'Pembuatan RAB', 'Negosiasi', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Sedang Dikerjakan', 'Selesai', 'Batal'].map(opt => `<option value="${opt}" ${d.status === opt ? 'selected' : ''} class="text-gray-800 bg-white">${opt}</option>`).join('') + `</select>`;
                table.innerHTML += `<tr class="border-b hover:bg-green-50 font-bold ${isArchived ? 'opacity-60 bg-gray-50' : ''}"><td class="p-4 text-sm">${d.nama_klien} ${isArchived ? '<span class="ml-2 text-[9px] bg-gray-200 text-gray-500 px-1.5 py-0.5 rounded-full uppercase">Arsip</span>' : ''}</td><td class="text-xs text-gray-400 leading-relaxed">${d.alamat || '-'}</td><td class="p-4">${selectHtml}</td><td class="p-4 text-right flex justify-end items-center space-x-2"><button onclick="window.bukaDetail('${d.id}')" class="text-green-600 bg-green-50 px-3 py-1 rounded-lg border text-xs hover:bg-green-600 hover:text-white transition">RAB</button>${isArchived ? `<button onclick="window.arsipProyek('${d.id}', 0)" title="Kembalikan dari Arsip" class="text-blue-500 bg-blue-50 p-1.5 rounded-lg border border-blue-100 hover:bg-blue-500 hover:text-white transition"><i data-lucide="archive-restore" class="w-4 h-4"></i></button>` : ''}<button onclick="window.hapusProyek('${d.id}')" class="text-red-300 hover:text-red-600"><i data-lucide="trash-2" class="w-4 h-4"></i></button></td></tr>`;
            });

            if (!document.getElementById('archive-toggle-container')) {
                const header = document.querySelector('#main-content .flex.justify-between.items-center');
                if (header) {
                    const toggleDiv = document.createElement('div');
                    toggleDiv.id = 'archive-toggle-container';
                    toggleDiv.className = 'flex items-center ml-4';
                    toggleDiv.innerHTML = `<label class="flex items-center cursor-pointer"><div class="relative"><input type="checkbox" id="chk-show-archived" class="sr-only" ${state.showArchived ? 'checked' : ''}><div class="block bg-gray-200 w-10 h-6 rounded-full"></div><div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition"></div></div><div class="ml-3 text-gray-400 text-xs font-bold uppercase tracking-wider">Lihat Arsip</div></label>`;
                    header.insertBefore(toggleDiv, header.lastElementChild);
                    document.getElementById('chk-show-archived').onchange = (e) => {
                        state.showArchived = e.target.checked;
                        window.loadProyekAPI();
                    };
                }
            }
            document.getElementById('stat-total').innerText = stats.total;
            document.getElementById('stat-aktif').innerText = stats.aktif;
            document.getElementById('stat-nilai').innerText = 'Rp ' + formatRupiah(stats.omzet);
            renderChart(monthlyTrend);
            lucide.createIcons();
            if (state.activeProjectId) window.renderRealisasiBhp(state.activeProjectId);
            runAutomatedSPK();
        } catch (e) {
            console.error('Gagal load proyek MySQL', e);
        }
    };

    // 5. LAPORAN HARIAN & PEMOTONGAN STOK BHP (MYSQL /api/progress-updates)
    window.loadLaporanAPI = async () => {
        const container = document.getElementById('laporan-list');
        if (!container) return;

        try {
            const res = await fetch('/api/progress-updates');
            const json = await res.json();
            let lapArr = json.data || json || [];
            if (!Array.isArray(lapArr)) lapArr = [];

            lapArr.sort((a, b) => new Date(b.created_at || b.tanggal || 0) - new Date(a.created_at || a.tanggal || 0));
            state.laporanList = lapArr;
            container.innerHTML = '';

            if (lapArr.length === 0) {
                container.innerHTML = `<div class="p-16 bg-white rounded-3xl text-center border-2 border-dashed border-gray-200">
                    <div class="w-16 h-16 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-4"><i data-lucide="clipboard" class="w-8 h-8 text-gray-300"></i></div>
                    <p class="font-black text-gray-400 mb-2">Belum ada laporan lapangan</p>
                </div>`;
                lucide.createIcons();
                return;
            }

            const grupByProyek = {};
            lapArr.forEach(lap => {
                const pid = lap.proyek_id || lap.project_id || 'unknown';
                const proj = state.proyekList.find(p => String(p.id) === String(pid));

                if (proj && proj.is_archived == 1) return;

                if (!grupByProyek[pid]) {
                    grupByProyek[pid] = {
                        proyek_id: pid,
                        nama: lap.nama_klien || (proj ? proj.nama_klien : 'Proyek Umum'),
                        laporan: [],
                        progressVerified: 0,
                        progressPending: 0,
                        status: proj ? proj.status : ''
                    };
                }
                grupByProyek[pid].laporan.push(lap);
                if (lap.status === 'Disetujui') grupByProyek[pid].progressVerified += (parseFloat(lap.progress) || 0);
                else grupByProyek[pid].progressPending += (parseFloat(lap.progress) || 0);
            });

            Object.keys(grupByProyek).forEach(pid => {
                const grp = grupByProyek[pid];
                const verified = Math.min(grp.progressVerified, 100);
                const pending = Math.min(grp.progressPending, Math.max(0, 100 - verified));

                const laporanHTML = grp.laporan.map(lap => {
                    const rawDate = lap.tanggal || lap.created_at;
                    const tgl = rawDate ? new Date(rawDate).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : 'Hari ini';
                    const isPending = lap.status === 'Pending' || !lap.status;
                    const matHtml = (lap.materials && lap.materials.length > 0)
                        ? `<div class="flex flex-wrap gap-1 mt-2">${lap.materials.map(m => `<span class="bg-white border text-gray-500 px-2 py-0.5 rounded-lg text-[10px] font-bold">${m.nama} (${m.qty})</span>`).join('')}</div>`
                        : '';
                    const statusBadge = isPending
                        ? `<span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full text-[10px] font-black">Pending</span>`
                        : `<span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-[10px] font-black">Disetujui</span>`;
                    const fotoLink = lap.foto ? `<a href="${parseImageUrl(lap.foto)}" target="_blank" class="text-blue-500 text-[10px] font-bold hover:underline">Lihat Foto Bukti</a>` : `<span class="text-gray-300 text-[10px] italic">Tanpa Foto</span>`;
                    const actionBtns = isPending
                        ? `<div class="flex gap-2 mt-3"><button onclick="window.editLaporan('${lap.id}')" class="flex-1 bg-white border py-2 rounded-xl text-[10px] font-black hover:bg-gray-50 transition">Edit</button><button onclick="window.setujuiLaporan('${lap.id}')" class="flex-2 bg-green-600 text-white py-2 px-4 rounded-xl text-[10px] font-black hover:bg-green-700">Setujui & Potong BHP</button><button onclick="window.hapusLaporan('${lap.id}')" class="bg-red-50 text-red-400 p-2 rounded-xl"><i data-lucide="trash-2" class="w-3 h-3"></i></button></div>`
                        : `<div class="flex justify-between items-center mt-2">${fotoLink}<button onclick="window.hapusLaporan('${lap.id}')" class="text-red-300 hover:text-red-500"><i data-lucide="trash-2" class="w-3 h-3"></i></button></div>`;

                    return `<div class="p-4 bg-gray-50 rounded-2xl ${isPending ? 'border-l-4 border-amber-400' : 'border-l-4 border-green-400'}"><div class="flex justify-between items-start mb-2"><div class="flex items-center gap-2"><span class="text-[10px] font-bold text-gray-400">${tgl}</span>${statusBadge}<span class="text-[10px] text-gray-400 font-bold">• ${lap.pekerja || 1} Pekerja</span></div><span class="font-black text-xl text-gray-700">+${lap.progress}%</span></div><p class="text-xs text-gray-500 italic">"${lap.catatan || '-'}"</p>${matHtml}${actionBtns}</div>`;
                }).join('');

                const isSelesai = grp.status === 'Selesai';
                container.innerHTML += `
                    <div class="bg-white rounded-3xl border shadow-sm overflow-hidden">
                        <div class="p-6 cursor-pointer hover:bg-gray-50" onclick="window.toggleProyekLaporan('${pid}')">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 mb-1">Proyek</p>
                                    <h3 class="font-black text-lg leading-tight">${grp.nama}</h3>
                                    ${isSelesai ? '<span class="mt-2 inline-block bg-green-100 text-green-700 text-[9px] font-black px-2 py-0.5 rounded-full uppercase">Pekerjaan Selesai</span>' : ''}
                                </div>
                                <div class="flex items-start gap-2">
                                    ${isSelesai ? `<button onclick="event.stopPropagation(); window.arsipProyek('${pid}', 1)" title="Pindahkan ke Arsip" class="bg-amber-50 text-amber-600 px-3 py-1.5 rounded-xl text-[10px] font-black border border-amber-200 hover:bg-amber-600 hover:text-white transition flex items-center"><i data-lucide="archive" class="w-3 h-3 mr-1"></i> Arsipkan</button>` : ''}
                                    <button onclick="event.stopPropagation(); window.hapusSeluruhLaporan('${pid}')" title="Hapus Seluruh Laporan Proyek" class="bg-red-50 text-red-500 p-2 rounded-xl border border-red-100 hover:bg-red-600 hover:text-white transition group"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    <div class="text-right ml-2">
                                        <p class="text-[10px] font-black text-gray-400">Terverifikasi</p>
                                        <p class="font-black text-3xl text-green-700">${verified}%</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5">
                                <div class="w-full bg-gray-100 rounded-full h-3 flex">
                                    <div class="bg-green-500 h-full rounded-l-full" style="width:${verified}%"></div>
                                    <div class="bg-amber-400 h-full" style="width:${pending}%"></div>
                                </div>
                            </div>
                        </div>
                        <div id="acc-lap-${pid}" class="hidden">
                            <div class="border-t p-6 space-y-3">
                                ${laporanHTML}
                                <button onclick="window.tambahLaporanUntuk('${pid}')" class="w-full mt-2 py-3 border-2 border-dashed border-blue-200 rounded-2xl text-xs font-black text-blue-500 hover:bg-blue-50">Tambah Laporan</button>
                            </div>
                        </div>
                    </div>`;
            });
            lucide.createIcons();
            if (state.activeProjectId) window.renderRealisasiBhp(state.activeProjectId);
            runAutomatedSPK();
        } catch (e) {
            console.error('Gagal load laporan MySQL', e);
        }
    };

    // 6. STOK & ALAT GUDANG (MYSQL /api/inventory)
    window.loadStokAPI = async () => {
        try {
            const res = await fetch('/api/inventory');
            const data = await res.json();
            const table = document.getElementById('stok-table-body');
            const lowStockList = document.getElementById('low-stock-list');
            if (!table) return;
            table.innerHTML = '';
            if (lowStockList) lowStockList.innerHTML = '';
            let lowCount = 0;
            let stokArr = data.data || data || [];
            if (!Array.isArray(stokArr)) stokArr = [];
            stokArr.sort((a, b) => (a.nama || '').localeCompare(b.nama || ''));
            state.stok = stokArr;

            stokArr.forEach(d => {
                if (d.sisa <= 5) {
                    lowCount++;
                    if (lowStockList) {
                        lowStockList.innerHTML += `
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <i class="bi bi-circle-fill text-danger" style="font-size: 0.5rem;"></i>
                                    <span class="fw-bold text-truncate" style="color: #25396f; font-size: 0.9rem;">${d.nama}</span>
                                </div>
                                <span class="badge bg-light-danger text-danger rounded-pill px-2 fw-bold">${d.sisa}</span>
                            </div>
                        `;
                    }
                }

                let jumlahColor = d.sisa <= 5 ? 'text-rose-600 bg-rose-50 border border-rose-100 px-2 py-1 rounded-lg' : (d.sisa <= 15 ? 'text-amber-600 bg-amber-50 border border-amber-100 px-2 py-1 rounded-lg' : 'text-gray-800');
                table.innerHTML += `<tr class="border-b text-sm text-gray-700"><td class="p-4 font-black">${d.nama}</td><td class="p-4 font-black text-center text-gray-400">${d.jumlah}</td><td class="p-4 font-black text-center"><span class="${jumlahColor}">${d.sisa}</span></td><td class="p-4 text-center"><span class="text-[10px] font-black px-2 py-0.5 rounded-full ${d.kondisi === 'Bagus' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700'}">${d.kondisi}</span></td><td class="p-4 flex justify-center space-x-2"><button onclick="window.adjustStok('${d.id}', 1)" class="p-1.5 bg-green-50 text-green-600 rounded-lg border border-green-100 hover:bg-green-600 hover:text-white transition" title="Tambah Total Aset"><i data-lucide="plus-circle" class="w-4 h-4"></i></button><button onclick="window.adjustStok('${d.id}', -1)" class="p-1.5 bg-red-50 text-red-600 rounded-lg border border-red-100 hover:bg-red-600 hover:text-white transition" title="Kurangi Total Aset"><i data-lucide="minus-circle" class="w-4 h-4"></i></button><button onclick="window.hapusStok('${d.id}')" class="p-1.5 bg-gray-50 text-gray-400 rounded-lg border border-gray-200 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition" title="Hapus Data"><i data-lucide="trash-2" class="w-4 h-4"></i></button></td></tr>`;

                if (d.breakdown && d.breakdown.length > 0) {
                    d.breakdown.forEach(b => {
                        table.innerHTML += `<tr class="border-b border-dashed text-xs text-gray-500 bg-gray-50/50"><td colspan="5" class="pl-12 py-3 flex items-center"><i data-lucide="corner-down-right" class="w-4 h-4 mr-2 text-gray-400"></i> Terpakai di: <b class="ml-1 text-gray-700">${b.project_name}</b> <span class="ml-3 px-2 py-0.5 bg-orange-100 text-orange-700 rounded-lg font-bold">${b.qty} item</span></td></tr>`;
                    });
                }
            });

            const badgeStok = document.getElementById('badge-stok');
            if (badgeStok) {
                badgeStok.innerText = lowCount;
                if (lowCount > 0) badgeStok.classList.remove('hidden');
                else badgeStok.classList.add('hidden');
            }

            if (lowCount === 0 && lowStockList) {
                lowStockList.innerHTML += '<p class="text-xs text-gray-400 italic font-medium">Semua stok terpantau aman.</p>';
            }
            const statStokEl = document.getElementById('stat-stok-low');
            if (statStokEl) statStokEl.innerText = lowCount;
            lucide.createIcons();
            runAutomatedSPK();
        } catch (e) {
            console.error('Gagal load stok MySQL', e);
        }
    };

    // 7. KATALOG HARGA & RAB (MYSQL /api/catalogs)
    window.tambahVarianKatalog = (nama, kategori, satuan) => {
        document.getElementById('in-katalog-id').value = '';
        document.getElementById('in-katalog-nama').value = nama;
        document.getElementById('in-katalog-kategori').value = kategori || 'Tanaman & Rumput';
        document.getElementById('in-katalog-sub-kategori').value = '';
        document.getElementById('in-katalog-satuan').value = satuan || 'm2';
        document.getElementById('in-katalog-harga').value = '0';
        document.getElementById('modal-katalog').classList.remove('hidden');
    };

    window.loadKatalogAPI = async () => {
        try {
            const res = await fetch('/api/catalogs');
            const data = await res.json();
            const select = document.getElementById('select-katalog') || document.getElementById('btn-toggle-katalog-dropdown');
            const table = document.getElementById('katalog-table-body');
            if (!table) return;
            if (select && select.tagName === 'SELECT') select.innerHTML = '<option value="">+ Katalog</option>';
            table.innerHTML = '';
            let katalogArr = data.data || data || [];
            if (!Array.isArray(katalogArr)) katalogArr = [];
            katalogArr.sort((a, b) => (a.nama || '').localeCompare(b.nama || ''));
            state.katalog = katalogArr;
            window.updateKatalogDropdown();

            let groups = {};
            katalogArr.forEach((d, i) => {
                const key = d.nama.trim();
                if (!groups[key]) groups[key] = [];
                groups[key].push({ item: d, originalIndex: i });
            });

            Object.keys(groups).forEach(nama => {
                const groupItems = groups[nama];

                if (groupItems.length === 1 && !groupItems[0].item.sub_kategori) {
                    const entry = groupItems[0];
                    const d = entry.item;
                    const idx = entry.originalIndex;
                    const safeNama = d.nama.replace(/'/g, "\\'");
                    const safeKat = (d.kategori || '').replace(/'/g, "\\'");
                    const safeSat = (d.satuan || '').replace(/'/g, "\\'");

                    table.innerHTML += `<tr class="border-b text-gray-700 hover:bg-gray-50/40">
                        <td class="p-4 font-bold text-gray-700">${d.nama}</td>
                        <td><span class="bg-gray-100 px-2 py-1 rounded text-[10px] font-bold text-gray-500">${d.kategori || '-'}</span></td>
                        <td class="text-gray-400 text-xs">${d.satuan || 'pcs'}</td>
                        <td class="text-gray-500 text-xs">${d.cahaya || 'Semua'}</td>
                        <td class="text-gray-500 text-xs">${d.lokasi || 'Semua'}</td>
                        <td class="text-gray-500 text-xs">${d.perawatan || 'Semua'}</td>
                        <td class="font-black text-green-700">Rp ${formatRupiah(d.harga)}</td>
                        <td class="p-4 text-center flex justify-center items-center space-x-2">
                            <button onclick="window.tambahVarianKatalog('${safeNama}', '${safeKat}', '${safeSat}')" class="bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 px-2 py-1 rounded text-[10px] font-black transition flex items-center shadow-sm" title="Tambah varian baru untuk item ini">
                                <i data-lucide="plus" class="w-3 h-3 mr-0.5"></i> Varian
                            </button>
                            <button onclick="window.editKatalog(${idx})" class="text-blue-400 hover:text-blue-600 transition"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                            <button onclick="window.hapusKatalog('${d.id}')" class="text-red-400 hover:text-red-600 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </td>
                    </tr>`;
                } else {
                    const groupId = 'table-kat-' + nama.replace(/[^a-zA-Z0-9]/g, '-');

                    let childRowsHtml = '';
                    groupItems.forEach(entry => {
                        const d = entry.item;
                        const idx = entry.originalIndex;
                        const subName = d.sub_kategori || 'Original / Standard';
                        childRowsHtml += `<tr class="border-b border-gray-100/50 text-gray-600 hover:bg-gray-100/40">
                            <td class="p-3 pl-8 text-xs font-semibold text-gray-700">Varian: <span class="font-bold text-gray-800">${subName}</span></td>
                            <td class="p-3 text-xs w-32"><span class="bg-gray-100 px-1.5 py-0.5 rounded text-[9px] font-bold text-gray-400">${d.kategori || '-'}</span></td>
                            <td class="p-3 text-xs text-gray-400 w-24">${d.satuan || 'pcs'}</td>
                            <td class="p-3 text-xs text-gray-500">${d.cahaya || 'Semua'}</td>
                            <td class="p-3 text-xs text-gray-500">${d.lokasi || 'Semua'}</td>
                            <td class="p-3 text-xs text-gray-500">${d.perawatan || 'Semua'}</td>
                            <td class="p-3 text-xs font-extrabold text-green-600 w-36">Rp ${formatRupiah(d.harga)}</td>
                            <td class="p-3 text-center flex justify-center space-x-3 w-32">
                                <button onclick="window.editKatalog(${idx})" class="text-blue-400 hover:text-blue-600 transition"><i data-lucide="edit-3" class="w-3.5 h-3.5"></i></button>
                                <button onclick="window.hapusKatalog('${d.id}')" class="text-red-400 hover:text-red-600 transition"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                            </td>
                        </tr>`;
                    });

                    const safeNamaGroup = nama.replace(/'/g, "\\'");
                    const safeKatGroup = (groupItems[0].item.kategori || '').replace(/'/g, "\\'");
                    const safeSatGroup = (groupItems[0].item.satuan || '').replace(/'/g, "\\'");

                    table.innerHTML += `
                    <tr class="border-b bg-gray-50/20 text-gray-800 hover:bg-gray-50 cursor-pointer" onclick="window.toggleKatalogTableAccordion('${groupId}')">
                        <td class="p-4 font-black flex items-center">
                            <i data-lucide="chevron-right" id="icon-table-row-${groupId}" class="w-4 h-4 mr-2 text-gray-400 transform transition-transform duration-200"></i>
                            <span>${nama}</span>
                            <span class="ml-2 text-[9px] bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full font-extrabold">${groupItems.length} Varian</span>
                        </td>
                        <td><span class="bg-gray-100 px-2 py-1 rounded text-[10px] font-bold text-gray-500">${groupItems[0].item.kategori || '-'}</span></td>
                        <td class="text-gray-400 font-bold text-xs">${groupItems[0].item.satuan || '-'}</td>
                        <td class="text-gray-400 font-bold text-xs">${groupItems[0].item.cahaya || 'Semua'}</td>
                        <td class="text-gray-400 font-bold text-xs">${groupItems[0].item.lokasi || 'Semua'}</td>
                        <td class="text-gray-400 font-bold text-xs">${groupItems[0].item.perawatan || 'Semua'}</td>
                        <td class="font-black text-green-700">Rp ${formatRupiah(groupItems[0].item.harga)}</td>
                        <td class="p-4 text-center flex justify-center space-x-2" onclick="event.stopPropagation()">
                            <button onclick="window.tambahVarianKatalog('${safeNamaGroup}', '${safeKatGroup}', '${safeSatGroup}')" class="bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 px-2 py-1 rounded text-[10px] font-black transition flex items-center shadow-sm" title="Tambah varian baru untuk kelompok item ini">
                                <i data-lucide="plus" class="w-3 h-3 mr-0.5"></i> Varian
                            </button>
                            <button onclick="window.editKatalog(${groupItems[0].originalIndex})" class="text-blue-400 hover:text-blue-600 transition"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                            <button onclick="window.hapusKatalog('${groupItems[0].item.id}')" class="text-red-400 hover:text-red-600 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </td>
                    </tr>
                    <tr id="row-table-row-${groupId}" class="hidden bg-gray-50/5 border-b border-gray-100">
                        <td colspan="8" class="p-0">
                            <table class="w-full text-left bg-gray-50/10 border-l-4 border-green-600">
                                <tbody>
                                    ${childRowsHtml}
                                </tbody>
                            </table>
                        </td>
                    </tr>`;
                }
            });

            lucide.createIcons();
        } catch (e) {
            console.error('Gagal load katalog MySQL', e);
        }
    };

    window.toggleKatalogTableAccordion = (groupId) => {
        const row = document.getElementById('row-table-row-' + groupId);
        const icon = document.getElementById('icon-table-row-' + groupId);
        if (row) {
            row.classList.toggle('hidden');
            if (icon) {
                if (row.classList.contains('hidden')) icon.classList.remove('rotate-90');
                else icon.classList.add('rotate-90');
            }
        }
    };

    // 8. PAKET LAYANAN B2C (MYSQL /api/packages)
    window.renderPaketGrid = () => {
        const container = document.getElementById('paket-list-container');
        if (!container) return;
        container.innerHTML = '';
        let pArr = state.paketList || [];

        const filterVal = document.getElementById('filter-paket-kategori')?.value || 'Semua Kategori';
        if (filterVal !== 'Semua Kategori') {
            pArr = pArr.filter(p => p.category === filterVal);
        }

        if (pArr.length === 0) {
            container.innerHTML = '<div class="col-span-full p-12 text-center text-gray-400 border border-dashed rounded-3xl">Belum ada paket layanan pada kategori ini.</div>';
            return;
        }

        pArr.forEach(p => {
            const imgUrl = parseImageUrl(p.image_url || p.imageUrl) || 'https://via.placeholder.com/400x200';
            const catBadge = p.category ? `<span class="absolute top-4 left-4 bg-green-600 text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg z-10 border border-white/20">${p.category}</span>` : '';
            const itemsCount = Array.isArray(p.included_items || p.includedItems) ? (p.included_items || p.includedItems).length : 0;

            container.innerHTML += `
                <div class="bg-white rounded-3xl border shadow-sm overflow-hidden flex flex-col relative">
                    ${catBadge}
                    <img src="${imgUrl}" alt="${p.name}" class="w-full h-48 object-cover" onerror="this.src='https://via.placeholder.com/400x200?text=Mitra+Rizki'">
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg text-gray-800 mt-1">${p.name}</h3>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-3">${p.description || ''}</p>
                        ${itemsCount > 0 ? `<p class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg mt-3 w-fit">${itemsCount} Komponen RAB Termasuk</p>` : ''}
                        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                            <div>
                                <span class="text-[9px] uppercase font-bold text-gray-400 block">Estimasi Mulai</span>
                                <span class="font-black text-green-600">Rp ${formatRupiah(p.price)}</span>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="window.editPaket('${p.id}')" class="text-amber-500 bg-amber-50 p-2 rounded-lg hover:bg-amber-100"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                <button onclick="window.hapusPaket('${p.id}')" class="text-red-400 bg-red-50 p-2 rounded-lg hover:bg-red-100"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        lucide.createIcons();
    };

    window.loadPaketAPI = async () => {
        try {
            const res = await fetch('/api/packages');
            const json = await res.json();
            state.paketList = json.data || json || [];
            window.renderPaketGrid();
        } catch (e) {
            console.error('Gagal load paket layanan MySQL', e);
        }
    };

    const filterPaketEl = document.getElementById('filter-paket-kategori');
    if (filterPaketEl) filterPaketEl.addEventListener('change', window.renderPaketGrid);

    // 9. BANNER PROMO B2C (MYSQL /api/promos)
    window.loadPromoAPI = async () => {
        const container = document.getElementById('promo-list-container');
        if (!container) return;

        try {
            const res = await fetch('/api/promos');
            const json = await res.json();
            let proArr = json.data || json || [];
            if (!Array.isArray(proArr)) proArr = [];
            proArr.sort((a, b) => (a.sort_order || a.order || 0) - (b.sort_order || b.order || 0));
            state.promoList = proArr;

            container.innerHTML = '';
            if (proArr.length === 0) {
                container.innerHTML = '<div class="col-span-full p-12 text-center text-gray-400 border border-dashed rounded-3xl">Belum ada banner promo. Klik "Tambah Banner" untuk menambahkan.</div>';
                return;
            }

            proArr.forEach((p, idx) => {
                const parsedImg = parseImageUrl(p.image_url || p.imageUrl) || '';
                container.innerHTML += `
                    <div class="bg-white rounded-3xl border shadow-sm overflow-hidden flex flex-col">
                        <div class="relative">
                            ${parsedImg ? `<img src="${parsedImg}" alt="${p.title || 'Banner'}" class="w-full h-48 object-cover" onerror="this.style.display='none'">` : `<div class="w-full h-48 bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center"><i data-lucide="image" class="w-16 h-16 text-pink-300"></i></div>`}
                            <div class="absolute top-3 right-3 bg-black/50 text-white text-xs font-black px-2 py-1 rounded-full">Urutan #${p.sort_order ?? (idx + 1)}</div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-lg text-gray-800">${p.title || '(Tanpa Judul)'}</h3>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">${p.description || ''}</p>
                            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end items-center space-x-2">
                                <button onclick="window.editPromo('${p.id}')" class="text-amber-500 bg-amber-50 p-2 rounded-lg hover:bg-amber-100"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                <button onclick="window.hapusPromo('${p.id}')" class="text-red-400 bg-red-50 p-2 rounded-lg hover:bg-red-100"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </div>
                        </div>
                    </div>
                `;
            });
            lucide.createIcons();
        } catch (e) {
            console.error('Gagal load banner promo MySQL', e);
        }
    };

    // 10. TESTIMONI IG API (MYSQL /api/testimonials)
    window.loadTestimoniAPI = async () => {
        const container = document.getElementById('testimoni-list-container');
        if (!container) return;
        container.innerHTML = '<div class="col-span-full p-12 text-center flex flex-col items-center justify-center border border-dashed rounded-3xl"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-pink-600 mb-4"></div><p class="text-gray-400 font-medium">Memuat Testimoni...</p></div>';
        try {
            const res = await fetch('/api/testimonials');
            const data = await res.json();
            container.innerHTML = '';

            let aArr = data.data || data || [];
            if (!Array.isArray(aArr)) aArr = [];
            aArr.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
            state.testimoniList = aArr;

            if (aArr.length === 0) {
                container.innerHTML = '<div class="col-span-full p-12 text-center flex flex-col items-center border border-dashed rounded-3xl"><div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4"><i data-lucide="instagram" class="w-8 h-8 text-gray-300"></i></div><p class="text-gray-400 font-bold">Belum ada testimoni.</p><p class="text-xs text-gray-400 mt-1">Tambahkan testimoni pertama Anda dari tombol di atas.</p></div>';
            }

            aArr.forEach(a => {
                let parsedThumb = parseImageUrl(a.thumbnail_url);
                let thumbHtml = parsedThumb ? `<img src="${parsedThumb}" alt="Thumbnail" class="w-full h-40 object-cover border-b" onerror="this.src='https://via.placeholder.com/400x200?text=Gambar+Gagal+Dimuat'">` : `<div class="w-full h-40 bg-pink-50 flex items-center justify-center border-b"><i data-lucide="instagram" class="w-12 h-12 text-pink-200"></i></div>`;
                container.innerHTML += `
                    <div class="bg-white rounded-3xl border shadow-sm overflow-hidden flex flex-col">
                        ${thumbHtml}
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-lg text-gray-800 line-clamp-2 mb-2">${a.title || 'Testimoni Instagram'}</h3>
                            <a href="${a.ig_url}" target="_blank" class="text-pink-600 text-sm font-bold truncate hover:underline mb-4"><i data-lucide="instagram" class="inline w-4 h-4 mr-1"></i> Buka Postingan IG</a>
                            <div class="mt-auto pt-4 border-t border-gray-100 flex justify-end items-center space-x-2">
                                <button onclick="window.editTestimoni('${a.id}')" class="text-amber-500 bg-amber-50 p-2 rounded-lg hover:bg-amber-100"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                                <button onclick="window.hapusTestimoni('${a.id}')" class="text-red-400 bg-red-50 p-2 rounded-lg hover:bg-red-100"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </div>
                        </div>
                    </div>
                `;
            });
            lucide.createIcons();
        } catch (e) {
            container.innerHTML = '<div class="col-span-full p-12 text-center text-red-400 border border-red-100 bg-red-50 rounded-3xl font-bold">Gagal memuat testimoni. Silakan coba lagi nanti.</div>';
            console.error('Gagal load testimoni MySQL', e);
        }
    };

    // Execute all initial MySQL data loads
    window.loadKlienAPI();
    window.loadPekerjaAPI();
    window.loadProyekAPI();
    window.loadJadwalAPI();
    window.loadLaporanAPI();
    window.loadStokAPI();
    window.loadKatalogAPI();
    window.loadPaketAPI();
    window.loadPromoAPI();
    window.loadTestimoniAPI();

    // Periodic refresh for active tab
    if (pollingTimer) clearInterval(pollingTimer);
    pollingTimer = setInterval(() => {
        if (document.getElementById('main-content') && !document.getElementById('main-content').classList.contains('hidden')) {
            window.loadProyekAPI();
        }
        if (document.getElementById('stok-content') && !document.getElementById('stok-content').classList.contains('hidden')) {
            window.loadStokAPI();
        }
        if (document.getElementById('jadwal-content') && !document.getElementById('jadwal-content').classList.contains('hidden')) {
            window.loadJadwalAPI();
        }
        if (document.getElementById('laporan-content') && !document.getElementById('laporan-content').classList.contains('hidden')) {
            window.loadLaporanAPI();
        }
    }, 10000);
}

let myChart = null;
function renderChart(data) {
    const container = document.getElementById('chart-container');
    if (!container) return;

    let canvas = document.getElementById('monthly-trend-chart');
    if (!canvas) {
        container.innerHTML = '<canvas id="monthly-trend-chart" class="w-full h-64"></canvas>';
        canvas = document.getElementById('monthly-trend-chart');
    }

    const ctx = canvas.getContext('2d');
    const labels = Object.keys(data);
    const values = Object.values(data);

    if (myChart) {
        myChart.data.labels = labels;
        myChart.data.datasets[0].data = values;
        myChart.update();
    } else {
        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Proyek',
                    data: values,
                    backgroundColor: '#435ebe',
                    borderColor: '#435ebe',
                    borderWidth: 0,
                    borderRadius: 4,
                    hoverBackgroundColor: '#364da1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: '#7c8db5', font: { family: 'Nunito, sans-serif' } },
                        grid: { color: '#edf2f9', borderDash: [4, 4] }
                    },
                    x: {
                        ticks: { color: '#7c8db5', font: { family: 'Nunito, sans-serif', weight: '600' } },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#25396f',
                        titleFont: { size: 13, family: 'Nunito, sans-serif' },
                        bodyFont: { size: 14, weight: 'bold', family: 'Nunito, sans-serif' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false
                    }
                }
            }
        });
    }
}

// =========================================================================
// MANAJEMEN DATABASE MASTER (KLIEN & PEKERJA -> MYSQL /api/users)
// =========================================================================
document.getElementById('db-selector').addEventListener('change', (e) => {
    if (e.target.value === 'klien') {
        document.getElementById('view-db-klien').classList.remove('hidden');
        document.getElementById('view-db-pekerja').classList.add('hidden');
    } else {
        document.getElementById('view-db-klien').classList.add('hidden');
        document.getElementById('view-db-pekerja').classList.remove('hidden');
    }
});

document.getElementById('btn-tambah-db').onclick = () => {
    if (document.getElementById('db-selector').value === 'klien') {
        editingKlienId = null;
        document.getElementById('in-klien-nama').value = '';
        document.getElementById('in-klien-wa').value = '';
        document.getElementById('in-klien-alamat').value = '';
        if (document.getElementById('in-klien-email')) document.getElementById('in-klien-email').value = '';
        document.getElementById('modal-klien').classList.remove('hidden');
    } else {
        editingPekerjaId = null;
        document.getElementById('in-pekerja-nama').value = '';
        if (document.getElementById('in-pekerja-email')) document.getElementById('in-pekerja-email').value = '';
        if (document.getElementById('in-pekerja-password')) document.getElementById('in-pekerja-password').value = '';
        document.getElementById('in-pekerja-posisi').value = '';
        document.getElementById('in-pekerja-hp').value = '';
        document.getElementById('modal-pekerja').classList.remove('hidden');
    }
};

// Klien CRUD (MySQL /api/users)
let editingKlienId = null;
document.getElementById('btn-batal-klien').onclick = () => {
    document.getElementById('modal-klien').classList.add('hidden');
    editingKlienId = null;
};
document.getElementById('btn-simpan-klien').onclick = async () => {
    const n = document.getElementById('in-klien-nama').value.trim();
    const w = document.getElementById('in-klien-wa').value.trim();
    const a = document.getElementById('in-klien-alamat').value.trim();
    const e = document.getElementById('in-klien-email') ? document.getElementById('in-klien-email').value.trim() : '';
    if (!n || !w) return alert('Nama dan WhatsApp wajib diisi!');

    const btn = document.getElementById('btn-simpan-klien');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const url = editingKlienId ? `/api/users/${editingKlienId}` : '/api/users';
        const method = editingKlienId ? 'PUT' : 'POST';
        const res = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name: n,
                phone: w,
                address: a,
                email: e,
                role: 'client'
            })
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Gagal menyimpan klien: ' + (json.message || 'Periksa kembali input Anda'));
            return;
        }
        editingKlienId = null;
        document.getElementById('modal-klien').classList.add('hidden');
        window.loadKlienAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan klien: ' + err.message);
    } finally {
        btn.innerText = 'Simpan Data';
        btn.disabled = false;
    }
};

window.editKlien = (id) => {
    const k = state.klienList.find(x => String(x.id) === String(id));
    if (!k) return;
    editingKlienId = k.id;
    document.getElementById('in-klien-nama').value = k.nama || k.name || '';
    document.getElementById('in-klien-wa').value = k.wa || k.phone || '';
    document.getElementById('in-klien-alamat').value = k.alamat || k.address || '';
    if (document.getElementById('in-klien-email')) document.getElementById('in-klien-email').value = k.email || '';
    document.getElementById('modal-klien').classList.remove('hidden');
};

window.hapusKlien = async (id) => {
    if (!confirm('Hapus klien ini dari database MySQL?')) return;
    try {
        const res = await fetch(`/api/users/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadKlienAPI();
        else alert('Gagal menghapus klien.');
    } catch (e) {
        alert('Terjadi kesalahan saat menghapus klien.');
    }
};

// Pekerja CRUD (MySQL /api/users)
let editingPekerjaId = null;
document.getElementById('btn-batal-pekerja').onclick = () => {
    document.getElementById('modal-pekerja').classList.add('hidden');
    editingPekerjaId = null;
};
document.getElementById('btn-simpan-pekerja').onclick = async () => {
    const n = document.getElementById('in-pekerja-nama').value.trim();
    const email = document.getElementById('in-pekerja-email') ? document.getElementById('in-pekerja-email').value.trim() : '';
    const pass = document.getElementById('in-pekerja-password') ? document.getElementById('in-pekerja-password').value.trim() : '';
    const p = document.getElementById('in-pekerja-posisi').value.trim();
    const hp = document.getElementById('in-pekerja-hp').value.trim();

    if (!n || !hp || !email) return alert('Nama, Email, dan No. HP wajib diisi!');
    if (!editingPekerjaId && !pass) return alert('Password wajib diisi untuk pekerja baru!');

    const btn = document.getElementById('btn-simpan-pekerja');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const url = editingPekerjaId ? `/api/users/${editingPekerjaId}` : '/api/users';
        const method = editingPekerjaId ? 'PUT' : 'POST';
        const payload = {
            name: n,
            email: email,
            phone: hp,
            position: p || 'Tukang Taman',
            role: 'worker'
        };
        if (pass) payload.password = pass;

        const res = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Gagal menyimpan pekerja: ' + (json.message || 'Cek input'));
            return;
        }

        editingPekerjaId = null;
        document.getElementById('modal-pekerja').classList.add('hidden');
        window.loadPekerjaAPI();
    } catch (e) {
        console.error(e);
        alert('Gagal menyimpan pekerja: ' + e.message);
    } finally {
        btn.innerText = 'Simpan Data';
        btn.disabled = false;
    }
};

window.editPekerja = (id) => {
    const k = state.pekerjaList.find(x => String(x.id) === String(id));
    if (!k) return;
    editingPekerjaId = k.id;
    document.getElementById('in-pekerja-nama').value = k.nama || k.name || '';
    if (document.getElementById('in-pekerja-email')) document.getElementById('in-pekerja-email').value = k.email || '';
    if (document.getElementById('in-pekerja-password')) document.getElementById('in-pekerja-password').value = '';
    document.getElementById('in-pekerja-posisi').value = k.posisi || k.position || '';
    document.getElementById('in-pekerja-hp').value = k.hp || k.phone || '';
    document.getElementById('modal-pekerja').classList.remove('hidden');
};

window.hapusPekerja = async (id) => {
    if (!confirm('Hapus pekerja ini dari database MySQL?')) return;
    try {
        const res = await fetch(`/api/users/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadPekerjaAPI();
        else alert('Gagal menghapus pekerja.');
    } catch (e) {
        alert('Terjadi kesalahan saat menghapus pekerja.');
    }
};

// =========================================================================
// MANAJEMEN JADWAL LAPANGAN (MYSQL /api/assignments)
// =========================================================================
document.getElementById('btn-tambah-jadwal').onclick = () => document.getElementById('modal-jadwal').classList.remove('hidden');
document.getElementById('btn-batal-jadwal').onclick = () => document.getElementById('modal-jadwal').classList.add('hidden');
document.getElementById('btn-simpan-jadwal').onclick = async () => {
    const tanggal = document.getElementById('in-jadwal-tanggal').value;
    const proyek_id = document.getElementById('in-jadwal-proyek').value;
    const tugas = document.getElementById('in-jadwal-tugas').value.trim();
    const tim = document.getElementById('in-jadwal-tim').value;

    if (!tanggal || !proyek_id || !tugas) return alert('Mohon lengkapi Tanggal, Proyek, dan Tugas!');

    const projObj = state.proyekList.find(p => String(p.id) === String(proyek_id));
    const btn = document.getElementById('btn-simpan-jadwal');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const res = await fetch('/api/assignments', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                tanggal: tanggal,
                project_id: parseInt(proyek_id),
                nama_proyek: projObj ? projObj.nama_klien : 'Umum',
                tugas: tugas,
                tim: tim,
                status: 'Belum Mulai'
            })
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Gagal menyimpan jadwal: ' + (json.message || 'Error'));
            return;
        }

        document.getElementById('modal-jadwal').classList.add('hidden');
        document.getElementById('in-jadwal-tugas').value = '';
        window.loadJadwalAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan jadwal: ' + err.message);
    } finally {
        btn.innerText = 'Simpan Jadwal';
        btn.disabled = false;
    }
};

window.hapusJadwal = async (id) => {
    if (!confirm('Hapus jadwal penugasan ini?')) return;
    try {
        const res = await fetch(`/api/assignments/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadJadwalAPI();
    } catch (e) {}
};

window.ubahStatusJadwal = async (id, statusBaru) => {
    try {
        await fetch(`/api/assignments/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ status: statusBaru })
        });
        window.loadJadwalAPI();
    } catch (e) {}
};

// =========================================================================
// MANAJEMEN LAPORAN HARIAN & APPROVAL BHP (MYSQL /api/progress-updates)
// =========================================================================
window.renderLaporanMaterials = () => {
    const container = document.getElementById('bhp-list-container');
    container.innerHTML = '';
    currentBhpForm.forEach((item, idx) => {
        let opts = '<option value="">-- Cari Gudang --</option>';
        state.stok.forEach(s => {
            opts += `<option value="${s.id}" ${String(s.id) === String(item.stok_id) ? 'selected' : ''}>${s.nama} (Sisa: ${s.jumlah})</option>`;
        });
        container.innerHTML += `<div class="flex space-x-2 mb-2"><select onchange="window.updateLapMat(${idx}, 'stok_id', this.value)" class="flex-1 border rounded-xl p-2 text-xs outline-none bg-white font-bold">${opts}</select><input type="number" onchange="window.updateLapMat(${idx}, 'qty', this.value)" value="${item.qty}" class="w-16 border rounded-xl p-2 text-xs outline-none text-center bg-white font-bold" min="1"><button onclick="window.hapusLapMat(${idx})" class="text-red-400 hover:text-red-600 bg-white p-2 rounded-xl border"><i data-lucide="trash-2" class="w-4 h-4"></i></button></div>`;
    });
    lucide.createIcons();
};

const resetModalLaporan = () => {
    editingLaporanId = null;
    currentBhpForm = [];
    window.renderLaporanMaterials();
    const modal = document.getElementById('modal-laporan');
    modal.querySelector('h2').innerHTML = '<i data-lucide="clipboard-check" class="mr-2 text-blue-600"></i> Form Laporan Lapangan';
    document.getElementById('in-laporan-proyek').value = '';
    document.getElementById('in-laporan-progress').value = '';
    document.getElementById('in-laporan-pekerja').value = '';
    document.getElementById('in-laporan-catatan').value = '';
    document.getElementById('in-laporan-foto').value = '';
    const btn = document.getElementById('btn-simpan-laporan');
    btn.textContent = 'Kirim Approval';
    btn.className = btn.className.replace('bg-amber-500 hover:bg-amber-600', 'bg-blue-600 hover:bg-blue-700');
    lucide.createIcons();
};

window.toggleProyekLaporan = (pid) => {
    const acc = document.getElementById(`acc-lap-${pid}`);
    if (acc) acc.classList.toggle('hidden');
};

window.tambahLaporanUntuk = (pid) => {
    resetModalLaporan();
    document.getElementById('in-laporan-proyek').value = pid;
    document.getElementById('modal-laporan').classList.remove('hidden');
};

window.updateLapMat = (idx, key, val) => {
    currentBhpForm[idx][key] = key === 'qty' ? parseInt(val) || 1 : val;
};
window.hapusLapMat = idx => {
    currentBhpForm.splice(idx, 1);
    window.renderLaporanMaterials();
};

document.getElementById('btn-tambah-bhp').onclick = () => {
    currentBhpForm.push({ stok_id: '', qty: 1 });
    window.renderLaporanMaterials();
};
document.getElementById('btn-tambah-laporan').onclick = () => {
    resetModalLaporan();
    document.getElementById('modal-laporan').classList.remove('hidden');
};
document.getElementById('btn-batal-laporan').onclick = () => {
    editingLaporanId = null;
    document.getElementById('modal-laporan').classList.add('hidden');
};

document.getElementById('btn-simpan-laporan').onclick = async () => {
    const pid = document.getElementById('in-laporan-proyek').value;
    const progress = document.getElementById('in-laporan-progress').value;
    const pekerja = document.getElementById('in-laporan-pekerja').value;
    const catatan = document.getElementById('in-laporan-catatan').value.trim();
    const fotoUrl = document.getElementById('in-laporan-foto').value.trim();
    const projObj = state.proyekList.find(p => String(p.id) === String(pid));

    if (!pid || !progress || !pekerja) return alert('Proyek, Progres, dan Jumlah Pekerja wajib diisi.');

    const btn = document.getElementById('btn-simpan-laporan');
    const originalText = btn.textContent;
    btn.textContent = 'Menyimpan...';
    btn.disabled = true;

    const validMats = currentBhpForm.filter(m => m.stok_id !== '' && m.qty > 0).map(m => {
        const s = state.stok.find(x => String(x.id) === String(m.stok_id));
        return { stok_id: parseInt(m.stok_id), nama: s ? s.nama : 'Unknown', qty: parseInt(m.qty) };
    });

    try {
        const url = editingLaporanId ? `/api/progress-updates/${editingLaporanId}` : '/api/progress-updates';
        const method = editingLaporanId ? 'PUT' : 'POST';

        const res = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                project_id: parseInt(pid),
                nama_klien: projObj ? projObj.nama_klien : 'Umum',
                progress_percentage: parseFloat(progress),
                workers_count: parseInt(pekerja),
                notes: catatan,
                foto: fotoUrl,
                materials: validMats,
                user: state.currentUser?.email || 'admin'
            })
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Gagal menyimpan laporan: ' + (json.message || 'Error'));
            return;
        }

        editingLaporanId = null;
        document.getElementById('modal-laporan').classList.add('hidden');
        window.loadLaporanAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan laporan: ' + err.message);
    } finally {
        btn.textContent = originalText;
        btn.disabled = false;
    }
};

window.setujuiLaporan = async (lapId) => {
    if (!confirm('Setujui laporan ini? Stok gudang MySQL akan otomatis dipotong sesuai pemakaian BHP dan progres proyek akan diperbarui.')) return;

    try {
        const res = await fetch(`/api/projects/progress/${lapId}/approve`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Approval dibatalkan: ' + (json.message || 'Gagal menyetujui laporan'));
            return;
        }

        alert(json.message || 'Laporan disetujui, stok telah dipotong otomatis dan progres proyek diperbarui.');
        window.loadLaporanAPI();
        window.loadStokAPI();
        window.loadProyekAPI();
    } catch (e) {
        alert('Terjadi kesalahan koneksi saat menyetujui laporan.');
    }
};

window.hapusLaporan = async (id) => {
    if (!confirm('Hapus laporan ini secara permanen?')) return;
    try {
        const res = await fetch(`/api/progress-updates/${id}`, { method: 'DELETE' });
        if (res.ok) {
            window.loadLaporanAPI();
            window.loadProyekAPI();
        }
    } catch (e) {}
};

window.hapusSeluruhLaporan = async (proyekId) => {
    const warning = "⚠️ PERINGATAN KERAS ⚠️\n\nAnda akan menghapus SELURUH laporan harian untuk proyek ini.\nKetik 'KONFIRMASI HAPUS' untuk melanjutkan:";
    const confirmText = prompt(warning);

    if (confirmText === 'KONFIRMASI HAPUS') {
        try {
            const res = await fetch(`/api/projects/${proyekId}/progress`, { method: 'DELETE' });
            if (res.ok) {
                alert('Seluruh laporan untuk proyek ini telah dihapus secara permanen.');
                window.loadLaporanAPI();
                window.loadProyekAPI();
            }
        } catch (e) {
            alert('Terjadi kesalahan saat menghapus: ' + e.message);
        }
    } else if (confirmText !== null) {
        alert('Konfirmasi gagal. Teks yang dimasukkan tidak cocok.');
    }
};

window.editLaporan = (lapId) => {
    const lap = state.laporanList.find(l => String(l.id) === String(lapId));
    if (!lap) return;
    editingLaporanId = lap.id;
    document.getElementById('in-laporan-proyek').value = lap.proyek_id || lap.project_id || '';
    document.getElementById('in-laporan-progress').value = lap.progress || lap.progress_percentage || '';
    document.getElementById('in-laporan-pekerja').value = lap.pekerja || lap.workers_count || '';
    document.getElementById('in-laporan-catatan').value = lap.catatan || lap.notes || '';
    document.getElementById('in-laporan-foto').value = lap.foto || '';

    currentBhpForm = (lap.materials || []).map(m => ({ stok_id: m.stok_id, qty: m.qty }));
    window.renderLaporanMaterials();

    const modal = document.getElementById('modal-laporan');
    modal.querySelector('h2').innerHTML = '<i data-lucide="pencil" class="mr-2 text-amber-500"></i> Edit Laporan Lapangan';
    document.getElementById('btn-simpan-laporan').textContent = 'Simpan Perubahan';
    document.getElementById('btn-simpan-laporan').className = document.getElementById('btn-simpan-laporan').className.replace('bg-blue-600 hover:bg-blue-700', 'bg-amber-500 hover:bg-amber-600');
    modal.classList.remove('hidden');
    lucide.createIcons();
};

window.renderRealisasiBhp = (proyekId) => {
    const container = document.getElementById('realisasi-list');
    if (!container) return;
    const lapApproved = state.laporanList.filter(l => String(l.proyek_id || l.project_id) === String(proyekId) && l.status === 'Disetujui');
    let usedBhp = {};
    let totalPekerja = 0;

    lapApproved.forEach(lap => {
        totalPekerja += parseInt(lap.pekerja || lap.workers_count || 0);
        if (lap.materials && Array.isArray(lap.materials)) {
            lap.materials.forEach(m => {
                if (usedBhp[m.nama]) usedBhp[m.nama] += parseInt(m.qty || 0);
                else usedBhp[m.nama] = parseInt(m.qty || 0);
            });
        }
    });

    container.innerHTML = `<li class="flex justify-between border-b border-blue-100 pb-1 mb-1"><span class="text-blue-800 font-black text-xs">Total Tenaga Harian</span><span class="text-blue-600">${totalPekerja} HK</span></li>`;

    if (Object.keys(usedBhp).length === 0) {
        container.innerHTML += `<li class="text-[10px] text-gray-400 italic">Belum ada BHP ditarik.</li>`;
    } else {
        Object.keys(usedBhp).forEach(key => {
            const rabItem = state.activeRabItems.find(r => r.nama.toLowerCase().includes(key.toLowerCase()));
            let warning = '';
            if (rabItem && usedBhp[key] > rabItem.qty) {
                warning = `<span class="text-[9px] bg-red-100 text-red-600 px-1 py-0.5 rounded ml-1 font-black">OVER RAB! (Batas: ${rabItem.qty})</span>`;
            }
            container.innerHTML += `<li class="flex justify-between items-center text-xs border-b border-blue-100/50 py-1"><span class="text-gray-600">${key} ${warning}</span><span class="font-black text-blue-700">${usedBhp[key]}</span></li>`;
        });
    }
};

// =========================================================================
// PROYEK & RAB MYSQL API (/api/projects)
// =========================================================================
document.getElementById('btn-tambah').onclick = () => document.getElementById('modal-form').classList.remove('hidden');
document.getElementById('btn-batal-modal').onclick = () => document.getElementById('modal-form').classList.add('hidden');
document.getElementById('btn-simpan-modal').onclick = async () => {
    const klienId = document.getElementById('input-klien-id').value;
    const alamatSpec = document.getElementById('input-alamat-proyek').value.trim();
    if (!klienId) return alert('Pilih klien terlebih dahulu.');

    const btn = document.getElementById('btn-simpan-modal');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const klienObj = state.klienList.find(k => String(k.id) === String(klienId));
        if (!klienObj) return alert('Data klien tidak ditemukan.');

        await fetch('/api/projects', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                nama_klien: klienObj.nama || klienObj.name,
                telepon: klienObj.wa || klienObj.phone,
                klien_email: (klienObj.email || '').toLowerCase(),
                alamat: alamatSpec !== '' ? alamatSpec : (klienObj.alamat || klienObj.address || ''),
                status: 'Menunggu Survei',
                progress: 0,
                survey: { p: 0, l: 0 },
                rabItems: []
            })
        });
        document.getElementById('modal-form').classList.add('hidden');
        document.getElementById('input-alamat-proyek').value = '';
        window.loadProyekAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan proyek: ' + err.message);
    } finally {
        btn.innerText = 'Buat Proyek';
        btn.disabled = false;
    }
};

window.hapusProyek = async id => {
    if (confirm('Hapus proyek ini secara permanen?')) {
        await fetch(`/api/projects/${id}`, { method: 'DELETE' });
        window.loadProyekAPI();
    }
};

window.arsipProyek = async (id, val = 1) => {
    const msg = val == 1 ? 'Arsipkan proyek ini? Proyek akan disembunyikan dari daftar aktif.' : 'Kembalikan proyek dari arsip?';
    if (confirm(msg)) {
        try {
            await fetch(`/api/projects/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ is_archived: val })
            });
            window.loadProyekAPI();
            window.loadLaporanAPI();
        } catch (e) {}
    }
};

window.ubahStatusProyek = async (id, statusBaru) => {
    try {
        await fetch(`/api/projects/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ status: statusBaru })
        });
        window.loadProyekAPI();
    } catch (e) {}
};

window.updateLuas = () => {
    const p = parseFloat(document.getElementById('survey-panjang').value) || 0;
    const l = parseFloat(document.getElementById('survey-lebar').value) || 0;
    const lu = document.getElementById('survey-luas');
    if (lu) lu.innerText = (p * l).toFixed(2);
};

window.loadProjectTools = async (id) => {
    try {
        const res = await fetch(`/api/projects/${id}/tools`);
        const data = await res.json();
        const list = document.getElementById('project-tools-list');
        if (!list) return;
        list.innerHTML = '';
        const tools = data.data || data || [];
        if (tools.length === 0) {
            list.innerHTML = '<li class="text-gray-400 font-medium italic">Tidak ada alat yang dipinjam.</li>';
            return;
        }
        tools.forEach(t => {
            list.innerHTML += `<li class="flex justify-between items-center bg-white p-3 rounded-xl border border-indigo-100 shadow-sm"><div class="flex flex-col"><span class="font-black">${t.nama} <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-md ml-2 text-[10px]">${t.qty}x</span></span><span class="text-[10px] text-gray-400 mt-1">Kondisi: ${t.kondisi}</span></div><button onclick="window.kembalikanAlat(${t.id})" class="text-[10px] text-rose-600 bg-rose-50 px-2 py-1 rounded-lg border border-rose-100 hover:bg-rose-600 hover:text-white transition font-bold">Kembalikan</button></li>`;
        });
    } catch (e) {
        console.error(e);
    }
};

window.bukaModalPinjamAlat = async () => {
    const select = document.getElementById('in-pinjam-alat-id');
    select.innerHTML = '<option value="">Sedang memuat...</option>';
    document.getElementById('modal-pinjam-alat').classList.remove('hidden');
    try {
        const res = await fetch('/api/inventory');
        const data = await res.json();
        const stok = data.data || data || [];
        select.innerHTML = '<option value="">+ Pilih Alat</option>';
        stok.forEach(s => {
            if (s.sisa > 0) {
                select.innerHTML += `<option value="${s.id}">${s.nama} (${s.kondisi}) - Sisa: ${s.sisa}</option>`;
            }
        });
    } catch (e) {
        select.innerHTML = '<option value="">Gagal memuat</option>';
    }
};

window.simpanPinjamAlat = async () => {
    const invId = document.getElementById('in-pinjam-alat-id').value;
    const qty = document.getElementById('in-pinjam-alat-qty').value;
    if (!invId || !qty || !state.activeProjectId) return;
    try {
        await fetch(`/api/projects/${state.activeProjectId}/tools`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ inventory_id: invId, qty: parseInt(qty) })
        });
        document.getElementById('modal-pinjam-alat').classList.add('hidden');
        document.getElementById('in-pinjam-alat-id').value = '';
        document.getElementById('in-pinjam-alat-qty').value = '1';
        window.loadProjectTools(state.activeProjectId);
        window.loadStokAPI();
    } catch (e) {
        alert('Gagal menyimpan data');
    }
};

window.kembalikanAlat = async (toolId) => {
    if (!confirm('Kembalikan alat ini ke gudang?')) return;
    try {
        await fetch(`/api/projects/${state.activeProjectId}/tools`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ delete_id: toolId })
        });
        window.loadProjectTools(state.activeProjectId);
        window.loadStokAPI();
    } catch (e) {
        alert('Gagal mengembalikan alat');
    }
};

window.bukaDetail = async id => {
    state.activeProjectId = id;
    try {
        const res = await fetch(`/api/projects/${id}`);
        const json = await res.json();
        const projData = json.data || json;
        state.activeProjectData = projData;

        if (typeof projData.rabItems === 'string') {
            try { projData.rabItems = JSON.parse(projData.rabItems); } catch (e) { projData.rabItems = []; }
        }
        if (typeof projData.survey === 'string') {
            try { projData.survey = JSON.parse(projData.survey); } catch (e) { projData.survey = { p: 0, l: 0 }; }
        }
        if (typeof projData.timeline === 'string') {
            try { projData.timeline = JSON.parse(projData.timeline); } catch (e) { projData.timeline = {}; }
        }

        state.activeRabItems = Array.isArray(projData.rabItems) ? projData.rabItems : [];
        document.getElementById('detail-nama').innerText = state.activeProjectData.nama_klien;
        document.getElementById('detail-wa').innerHTML = `<i data-lucide="phone" class="w-3 h-3 mr-1"></i> ${state.activeProjectData.telepon || 'Tidak ada kontak'}`;
        document.getElementById('detail-alamat').innerText = state.activeProjectData.alamat || '-';
        document.getElementById('survey-panjang').value = state.activeProjectData.survey?.p || 0;
        document.getElementById('survey-lebar').value = state.activeProjectData.survey?.l || 0;

        const surveyData = state.activeProjectData.survey || {};

        // 1. Foto Lokasi
        const flContainer = document.getElementById('desain-foto-lokasi-container');
        const flImg = document.getElementById('desain-foto-lokasi-img');
        const flLink = document.getElementById('desain-foto-lokasi-link');
        const flEmpty = document.getElementById('desain-foto-lokasi-empty');
        if (surveyData.foto_lokasi) {
            const flUrl = parseImageUrl(surveyData.foto_lokasi);
            flImg.src = flUrl;
            flLink.href = flUrl;
            flContainer.classList.remove('hidden');
            flEmpty.classList.add('hidden');
        } else {
            flContainer.classList.add('hidden');
            flEmpty.classList.remove('hidden');
        }

        // 2. Desain 2D
        const d2Container = document.getElementById('desain-2d-container');
        const d2Img = document.getElementById('desain-2d-img');
        const d2Link = document.getElementById('desain-2d-link');
        const d2UrlInput = document.getElementById('in-desain-2d-url');
        if (surveyData.desain_2d) {
            const d2Url = parseImageUrl(surveyData.desain_2d);
            d2Img.src = d2Url;
            d2Link.href = d2Url;
            d2Container.classList.remove('hidden');
            d2UrlInput.value = surveyData.desain_2d;
        } else {
            d2Container.classList.add('hidden');
            d2UrlInput.value = '';
        }

        // 3. Mapping Tata Letak
        const mapContainer = document.getElementById('desain-mapping-container');
        const mapImg = document.getElementById('desain-mapping-img');
        const mapLink = document.getElementById('desain-mapping-link');
        const mapUrlInput = document.getElementById('in-desain-mapping-url');
        if (surveyData.mapping_2d) {
            const mapUrl = parseImageUrl(surveyData.mapping_2d);
            mapImg.src = mapUrl;
            mapLink.href = mapUrl;
            mapContainer.classList.remove('hidden');
            mapUrlInput.value = surveyData.mapping_2d;
        } else {
            mapContainer.classList.add('hidden');
            mapUrlInput.value = '';
        }

        // 4. Status Persetujuan
        const statusBadge = document.getElementById('desain-status-badge');
        statusBadge.className = 'px-2 py-0.5 rounded-full text-[9px] font-bold uppercase';
        if (surveyData.desain_2d_status === 'approved') {
            statusBadge.innerText = 'Disetujui';
            statusBadge.classList.add('bg-green-100', 'text-green-700');
        } else if (surveyData.desain_2d_status === 'revision_requested') {
            statusBadge.innerText = 'Revisi Diminta';
            statusBadge.classList.add('bg-red-100', 'text-red-700');
        } else if (surveyData.desain_2d) {
            statusBadge.innerText = 'Menunggu Persetujuan';
            statusBadge.classList.add('bg-blue-100', 'text-blue-700');
        } else {
            statusBadge.innerText = 'Menunggu Desain';
            statusBadge.classList.add('bg-amber-100', 'text-amber-700');
        }
        if (window.loadDesignRevisionsHistory && state.activeProjectId) {
            window.loadDesignRevisionsHistory(state.activeProjectId);
        }

        let t = state.activeProjectData.timeline || {};
        if (typeof t === 'string') {
            try { t = JSON.parse(t); } catch (e) { t = {}; }
        }
        document.getElementById('timeline-survei').value = t.survei || '';
        document.getElementById('timeline-desain').value = t.desain || '';
        document.getElementById('timeline-lahan').value = t.lahan || '';
        document.getElementById('timeline-penanaman').value = t.penanaman || '';
        document.getElementById('timeline-serah-terima').value = t.serah_terima || '';

        const paymentSection = document.getElementById('payment-section');
        const paymentStatusBadge = document.getElementById('payment-status-badge');
        const paymentProofContainer = document.getElementById('payment-proof-container');
        const paymentProofImg = document.getElementById('payment-proof-img');
        const paymentProofLink = document.getElementById('payment-proof-link');
        const paymentActionContainer = document.getElementById('payment-action-container');

        if (paymentSection) {
            paymentSection.classList.add('hidden');
            paymentProofContainer.classList.add('hidden');
            paymentActionContainer.classList.add('hidden');
            paymentStatusBadge.className = 'inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest';

            const isPaymentStatus = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Pembayaran Diverifikasi', 'Lunas'].includes(state.activeProjectData.status);

            if (isPaymentStatus || state.activeProjectData.bukti_pembayaran) {
                paymentSection.classList.remove('hidden');

                let stTxt = state.activeProjectData.status || 'Menunggu Pembayaran';
                paymentStatusBadge.innerText = stTxt;
                if (stTxt === 'Menunggu Pembayaran') paymentStatusBadge.classList.add('bg-amber-100', 'text-amber-700');
                else if (stTxt === 'Menunggu Verifikasi') paymentStatusBadge.classList.add('bg-blue-100', 'text-blue-700');
                else paymentStatusBadge.classList.add('bg-green-100', 'text-green-700');

                if (state.activeProjectData.bukti_pembayaran) {
                    const proofUrl = parseImageUrl(state.activeProjectData.bukti_pembayaran);
                    paymentProofImg.src = proofUrl;
                    paymentProofLink.href = proofUrl;
                    paymentProofContainer.classList.remove('hidden');
                } else {
                    paymentProofImg.src = '';
                    paymentProofLink.href = '#';
                }

                if (stTxt === 'Menunggu Verifikasi') {
                    paymentActionContainer.classList.remove('hidden');
                }
            }
        }

        window.updateLuas();
        renderRabTable();
        switchView('detail-content');
        if (window.loadProjectTools) window.loadProjectTools(id);
        window.renderRealisasiBhp(id);
    } catch (e) {
        console.error('Gagal load detail proyek MySQL', e);
    }
};

window.verifikasiPembayaran = async () => {
    if (!state.activeProjectId) return;
    if (!confirm('Verifikasi pembayaran dan ubah status proyek menjadi Sedang Dikerjakan?')) return;
    try {
        const res = await fetch(`/api/projects/${state.activeProjectId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ status: 'Sedang Dikerjakan' })
        });
        if (res.ok) {
            alert('Pembayaran berhasil diverifikasi.');
            window.loadProyekAPI();
            window.bukaDetail(state.activeProjectId);
        } else {
            alert('Gagal memverifikasi pembayaran.');
        }
    } catch (e) {
        console.error(e);
    }
};

const renderRabTable = () => {
    const body = document.getElementById('rab-table-body');
    body.innerHTML = '';
    let total = 0;
    state.activeRabItems.forEach((item, idx) => {
        let sub = 0;
        let isPersen = (item.satuan && (item.satuan.toUpperCase() === 'PERSEN' || item.satuan === '%'));

        if (isPersen) {
            sub = -Math.round(total * (item.qty || 0) / 100);
        } else {
            sub = (item.qty || 0) * (item.harga || 0);
        }
        total += sub;

        let readonlyHarga = isPersen ? 'readonly title="Harga otomatis dihitung dari persentase"' : '';
        let hargaClass = isPersen ? 'text-gray-400 opacity-50 cursor-not-allowed font-medium text-xs' : 'text-gray-700 font-black text-xs';

        body.innerHTML += `<tr class="border-b border-gray-100/70 hover:bg-gray-50/20">
            <td class="py-2 pr-2">
                <input type="text" onchange="window.editRab(${idx},'nama',this.value)" value="${item.nama}" class="w-full bg-transparent font-bold outline-none border-b border-transparent focus:border-green-500 text-gray-700 text-xs" placeholder="Nama Item">
                <input type="text" onchange="window.editRab(${idx},'sub_kategori',this.value)" value="${item.sub_kategori || ''}" class="w-full bg-transparent text-[10px] text-gray-400 font-semibold outline-none border-b border-transparent focus:border-green-500 mt-0.5" placeholder="Sub-kategori / Varian (Contoh: Kecil / Besar)">
            </td>
            <td class="py-2 pr-2 w-28">
                <input type="text" onchange="window.editRab(${idx},'kategori',this.value)" value="${item.kategori || ''}" class="w-full bg-transparent text-[10px] text-gray-500 font-bold outline-none border-b border-transparent focus:border-green-500" placeholder="Kategori">
            </td>
            <td class="w-14 px-1">
                <input type="number" onchange="window.editRab(${idx},'qty',this.value)" value="${item.qty}" class="w-full bg-gray-50 border border-gray-200 text-center outline-none rounded-lg py-1 text-xs">
            </td>
            <td class="w-12 px-1">
                <input type="text" onchange="window.editRab(${idx},'satuan',this.value)" value="${item.satuan}" class="w-full bg-gray-50 border border-gray-200 text-center outline-none rounded-lg py-1 text-[9px] uppercase font-bold text-gray-500">
            </td>
            <td class="w-28 px-1">
                <div class="flex items-center bg-gray-50 border border-gray-200 rounded-lg px-1.5 py-1">
                    <span class="text-[9px] text-gray-400 font-bold mr-0.5">Rp</span>
                    <input type="number" ${readonlyHarga} onchange="window.editRab(${idx},'harga',this.value)" value="${isPersen ? 0 : item.harga}" class="w-full bg-transparent text-right outline-none ${hargaClass}">
                </div>
            </td>
            <td class="text-right font-black text-xs ${sub < 0 ? 'text-red-500' : 'text-gray-800'} pl-2">
                ${sub < 0 ? '-' : ''}Rp ${formatRupiah(Math.abs(sub))}
            </td>
            <td class="text-right pl-2">
                <button onclick="window.hapusRab(${idx})" class="text-red-200 hover:text-red-500 transition"><i data-lucide="x-circle" class="w-4 h-4"></i></button>
            </td>
        </tr>
        <tr class="bg-gray-50/40 border-b border-gray-100/70">
            <td colspan="7" class="px-3 py-1.5">
                <div class="flex flex-col md:flex-row md:space-x-4 space-y-1.5 md:space-y-0">
                    <div class="flex-1 flex items-center">
                        <span class="text-[9px] font-extrabold text-gray-400 mr-2 uppercase tracking-wider select-none">Cakupan Qty:</span>
                        <input type="text" onchange="window.editRab(${idx},'detail_qty',this.value)" value="${item.detail_qty || ''}" class="flex-1 bg-transparent border-b border-dashed border-gray-200 focus:border-green-500 outline-none text-[11px] text-gray-600 font-medium" placeholder="Detail cakupan (Contoh: Depan: 2, Belakang: 3)">
                    </div>
                    <div class="flex-1 flex items-center">
                        <span class="text-[9px] font-extrabold text-gray-400 mr-2 uppercase tracking-wider select-none">Catatan:</span>
                        <input type="text" onchange="window.editRab(${idx},'keterangan',this.value)" value="${item.keterangan || ''}" class="flex-1 bg-transparent border-b border-dashed border-gray-200 focus:border-green-500 outline-none text-[11px] text-gray-600 font-medium" placeholder="Keterangan tambahan material/pekerjaan">
                    </div>
                </div>
            </td>
        </tr>`;
    });
    document.getElementById('rab-grand-total').innerText = 'Rp ' + formatRupiah(total);
    lucide.createIcons();
    if (state.activeProjectId) window.renderRealisasiBhp(state.activeProjectId);
};

window.editRab = (idx, key, val) => {
    state.activeRabItems[idx][key] = (key === 'qty' || key === 'harga') ? parseFloat(val) || 0 : val;
    renderRabTable();
};
window.hapusRab = idx => {
    state.activeRabItems.splice(idx, 1);
    renderRabTable();
};
document.getElementById('btn-tambah-rab').onclick = () => {
    state.activeRabItems.push({
        kategori: '',
        nama: 'Item Baru',
        sub_kategori: '',
        qty: 1,
        satuan: 'm2',
        harga: 0,
        detail_qty: '',
        keterangan: ''
    });
    renderRabTable();
};

window.updateKatalogDropdown = () => {
    const picker = document.getElementById('dropdown-katalog-picker');
    if (!picker || !state.katalog) return;

    const search = document.getElementById('search-katalog')?.value.toLowerCase() || '';
    const kat = document.getElementById('filter-kategori-katalog')?.value || '';

    picker.innerHTML = '';

    let filtered = state.katalog.filter(m => {
        if (kat && m.kategori !== kat) return false;
        const matchesSearch = !search ||
            m.nama.toLowerCase().includes(search) ||
            (m.sub_kategori && m.sub_kategori.toLowerCase().includes(search));
        return matchesSearch;
    });

    if (filtered.length === 0) {
        picker.innerHTML = '<div class="text-gray-400 text-[11px] p-3 text-center font-bold">Tidak ada item ditemukan</div>';
        return;
    }

    let groups = {};
    filtered.forEach(m => {
        const key = m.nama.trim();
        if (!groups[key]) groups[key] = [];
        groups[key].push(m);
    });

    Object.keys(groups).forEach(nama => {
        const items = groups[nama];

        if (items.length === 1 && !items[0].sub_kategori) {
            const m = items[0];
            const idx = state.katalog.findIndex(x => x.id === m.id);
            picker.innerHTML += `
                <button onclick="window.pilihItemKatalog(${idx})" class="w-full text-left px-3 py-2 text-xs hover:bg-green-50 rounded-lg text-gray-700 font-bold transition flex justify-between items-center mb-0.5 border border-transparent hover:border-green-100">
                    <span class="truncate">${m.nama}</span>
                    <span class="text-green-600 font-black flex-shrink-0 ml-2">Rp ${formatRupiah(m.harga)}</span>
                </button>
            `;
        } else {
            const groupId = 'kat-group-' + nama.replace(/[^a-zA-Z0-9]/g, '-');

            let subOptionsHtml = '';
            items.forEach(m => {
                const idx = state.katalog.findIndex(x => x.id === m.id);
                const subName = m.sub_kategori || 'Original / Standard';
                subOptionsHtml += `
                    <button onclick="window.pilihItemKatalog(${idx})" class="w-full text-left pl-6 pr-3 py-1.5 text-[11px] hover:bg-green-50 rounded-md text-gray-600 font-semibold transition flex justify-between items-center mb-0.5">
                        <span class="truncate flex items-center"><i data-lucide="corner-down-right" class="w-3 h-3 mr-1 text-gray-400"></i>${subName}</span>
                        <span class="text-green-600 font-bold flex-shrink-0 ml-2">Rp ${formatRupiah(m.harga)}</span>
                    </button>
                `;
            });

            picker.innerHTML += `
                <div class="mb-1">
                    <button onclick="window.toggleAccordion('${groupId}')" class="w-full text-left px-3 py-2 text-xs hover:bg-gray-50 rounded-lg text-gray-800 font-black transition flex justify-between items-center border border-gray-100">
                        <span class="truncate flex items-center"><i data-lucide="folder" class="w-3.5 h-3.5 mr-1.5 text-yellow-500 fill-yellow-500/20"></i>${nama}</span>
                        <div class="flex items-center text-gray-400">
                            <span class="text-[9px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full font-bold mr-1.5">${items.length} varian</span>
                            <i data-lucide="chevron-down" id="icon-${groupId}" class="w-3.5 h-3.5 transform transition-transform duration-200"></i>
                        </div>
                    </button>
                    <div id="${groupId}" class="hidden mt-1 pl-1 border-l border-gray-100">
                        ${subOptionsHtml}
                    </div>
                </div>
            `;
        }
    });

    lucide.createIcons();
};

window.toggleAccordion = (id) => {
    const el = document.getElementById(id);
    const icon = document.getElementById('icon-' + id);
    if (el) {
        el.classList.toggle('hidden');
        if (icon) {
            if (el.classList.contains('hidden')) icon.classList.remove('rotate-180');
            else icon.classList.add('rotate-180');
        }
    }
};

window.pilihItemKatalog = (idx) => {
    const m = state.katalog[idx];
    state.activeRabItems.push({
        kategori: m.kategori || '',
        nama: m.nama,
        sub_kategori: m.sub_kategori || '',
        qty: 1,
        satuan: m.satuan || 'pcs',
        harga: parseFloat(m.harga) || 0,
        detail_qty: '',
        keterangan: ''
    });
    renderRabTable();

    const picker = document.getElementById('dropdown-katalog-picker');
    if (picker) picker.classList.add('hidden');
};

const searchInput = document.getElementById('search-katalog');
if (searchInput) searchInput.oninput = window.updateKatalogDropdown;
const filterSelect = document.getElementById('filter-kategori-katalog');
if (filterSelect) filterSelect.onchange = window.updateKatalogDropdown;

const toggleBtn = document.getElementById('btn-toggle-katalog-dropdown');
if (toggleBtn) {
    toggleBtn.onclick = (e) => {
        e.stopPropagation();
        const picker = document.getElementById('dropdown-katalog-picker');
        if (picker) {
            picker.classList.toggle('hidden');
            if (!picker.classList.contains('hidden')) {
                window.updateKatalogDropdown();
            }
        }
    };
}

window.addEventListener('click', (e) => {
    const picker = document.getElementById('dropdown-katalog-picker');
    const toggleBtn = document.getElementById('btn-toggle-katalog-dropdown');
    if (picker && toggleBtn) {
        if (!picker.contains(e.target) && !toggleBtn.contains(e.target)) {
            picker.classList.add('hidden');
        }
    }
});

document.getElementById('btn-simpan-detail').onclick = async () => {
    const btn = document.getElementById('btn-simpan-detail');
    const originalHtml = btn.innerHTML;
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const p = parseFloat(document.getElementById('survey-panjang').value) || 0;
        const l = parseFloat(document.getElementById('survey-lebar').value) || 0;

        const existingSurvey = state.activeProjectData.survey || {};
        const foto_lokasi = existingSurvey.foto_lokasi || '';
        const desain_2d = document.getElementById('in-desain-2d-url').value;
        const mapping_2d = document.getElementById('in-desain-mapping-url').value;
        const finalStatus = (desain_2d && desain_2d !== existingSurvey.desain_2d) ? 'pending' : (existingSurvey.desain_2d_status || 'pending');

        const survey = {
            p: p,
            l: l,
            foto_lokasi: foto_lokasi,
            desain_2d: desain_2d,
            mapping_2d: mapping_2d,
            desain_2d_status: finalStatus
        };

        const timeline = {
            survei: document.getElementById('timeline-survei').value,
            desain: document.getElementById('timeline-desain').value,
            lahan: document.getElementById('timeline-lahan').value,
            penanaman: document.getElementById('timeline-penanaman').value,
            serah_terima: document.getElementById('timeline-serah-terima').value
        };

        await fetch(`/api/projects/${state.activeProjectId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ survey: survey, rabItems: state.activeRabItems, timeline: timeline })
        });
        alert('Data proyek & RAB berhasil disimpan!');
        window.loadProyekAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan RAB: ' + err.message);
    } finally {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
    }
};

document.getElementById('btn-kembali').onclick = () => switchView('main-content');

// =========================================================================
// STOK & KATALOG MYSQL API (/api/inventory & /api/catalogs)
// =========================================================================
window.adjustStok = async (id, val) => {
    const curStok = state.stok.find(s => String(s.id) === String(id));
    if (curStok) {
        const cur = parseInt(curStok.jumlah) || 0;
        if (cur + val < 0) return alert('Stok tidak boleh kurang dari 0!');
        try {
            await fetch(`/api/inventory/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ jumlah: cur + val })
            });
            window.loadStokAPI();
        } catch (e) {
            alert('Gagal mengubah stok');
        }
    }
};

window.hapusStok = async (id) => {
    if (!confirm('Yakin ingin menghapus data inventaris ini secara permanen?')) return;
    try {
        await fetch(`/api/inventory/${id}`, { method: 'DELETE' });
        window.loadStokAPI();
    } catch (e) {
        alert('Gagal menghapus stok');
    }
};

document.getElementById('btn-simpan-stok').onclick = async () => {
    const n = document.getElementById('in-stok-nama').value.trim();
    const j = document.getElementById('in-stok-jumlah').value;
    const k = document.getElementById('in-stok-kondisi').value;
    if (!n) return alert('Nama barang wajib diisi!');

    const btn = document.getElementById('btn-simpan-stok');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;
    try {
        await fetch('/api/inventory', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nama: n, jumlah: parseInt(j) || 0, kondisi: k })
        });
        document.getElementById('modal-stok').classList.add('hidden');
        document.getElementById('in-stok-nama').value = '';
        document.getElementById('in-stok-jumlah').value = '';
        window.loadStokAPI();
    } catch (e) {
        console.error(e);
        alert('Gagal menyimpan stok: ' + e.message);
    } finally {
        btn.innerText = 'Simpan Inventaris';
        btn.disabled = false;
    }
};
document.getElementById('btn-tambah-stok').onclick = () => document.getElementById('modal-stok').classList.remove('hidden');
document.getElementById('btn-batal-stok').onclick = () => document.getElementById('modal-stok').classList.add('hidden');

window.hapusKatalog = async id => {
    if (confirm('Hapus item master dari Katalog RAB?')) {
        try {
            await fetch(`/api/catalogs/${id}`, { method: 'DELETE' });
            window.loadKatalogAPI();
        } catch (e) {
            alert('Gagal menghapus.');
        }
    }
};

window.editKatalog = i => {
    const m = state.katalog[i];
    if (!m) return;
    document.getElementById('in-katalog-id').value = m.id;
    document.getElementById('in-katalog-nama').value = m.nama;
    document.getElementById('in-katalog-kategori').value = m.kategori || 'Lainnya';
    document.getElementById('in-katalog-sub-kategori').value = m.sub_kategori || '';
    document.getElementById('in-katalog-satuan').value = m.satuan;
    document.getElementById('in-katalog-harga').value = m.harga;
    document.getElementById('in-katalog-cahaya').value = m.cahaya || 'Semua';
    document.getElementById('in-katalog-lokasi').value = m.lokasi || 'Semua';
    document.getElementById('in-katalog-perawatan').value = m.perawatan || 'Semua';
    document.getElementById('modal-katalog').classList.remove('hidden');
};

document.getElementById('btn-tambah-katalog').onclick = () => {
    document.getElementById('in-katalog-id').value = '';
    document.getElementById('in-katalog-nama').value = '';
    document.getElementById('in-katalog-kategori').value = 'Tanaman & Rumput';
    document.getElementById('in-katalog-sub-kategori').value = '';
    document.getElementById('in-katalog-satuan').value = 'm2';
    document.getElementById('in-katalog-harga').value = '0';
    document.getElementById('in-katalog-cahaya').value = 'Semua';
    document.getElementById('in-katalog-lokasi').value = 'Semua';
    document.getElementById('in-katalog-perawatan').value = 'Semua';
    document.getElementById('modal-katalog').classList.remove('hidden');
};

document.getElementById('btn-batal-katalog').onclick = () => {
    document.getElementById('modal-katalog').classList.add('hidden');
};

document.getElementById('btn-simpan-katalog').onclick = async () => {
    const id = document.getElementById('in-katalog-id').value;
    const n = document.getElementById('in-katalog-nama').value.trim();
    const k = document.getElementById('in-katalog-kategori').value;
    const sub = document.getElementById('in-katalog-sub-kategori').value.trim();
    const s = document.getElementById('in-katalog-satuan').value.trim();
    const h = document.getElementById('in-katalog-harga').value;
    const cah = document.getElementById('in-katalog-cahaya').value;
    const lok = document.getElementById('in-katalog-lokasi').value;
    const per = document.getElementById('in-katalog-perawatan').value;

    if (n && h !== '') {
        const btn = document.getElementById('btn-simpan-katalog');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        try {
            const method = id ? 'PUT' : 'POST';
            const url = id ? `/api/catalogs/${id}` : '/api/catalogs';
            await fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    nama: n,
                    kategori: k,
                    sub_kategori: sub,
                    satuan: s,
                    harga: parseFloat(h) || 0,
                    cahaya: cah,
                    lokasi: lok,
                    perawatan: per
                })
            });
            document.getElementById('modal-katalog').classList.add('hidden');
            window.loadKatalogAPI();
        } catch (e) {
            alert('Gagal menyimpan katalog: ' + e.message);
        } finally {
            btn.innerText = 'Simpan Katalog';
            btn.disabled = false;
        }
    } else {
        alert('Nama Material dan Harga wajib diisi!');
    }
};

// =========================================================================
// PAKET LAYANAN B2C LOGIC (MYSQL /api/packages)
// =========================================================================
window.renderPaketItems = () => {
    const container = document.getElementById('item-paket-container');
    if (!container) return;
    container.innerHTML = '';
    currentPaketItems.forEach((item, idx) => {
        const itemNama = item.nama || item.name || '';
        const itemSatuan = item.satuan || 'pcs';
        const itemHarga = item.harga || 0;
        container.innerHTML += `
            <div class="flex space-x-2 items-center bg-gray-50 p-2 rounded-xl border border-gray-100">
                <input type="text" placeholder="Nama Item" onchange="window.updatePaketItem(${idx}, 'nama', this.value)" value="${itemNama}" class="flex-1 bg-transparent text-[10px] font-bold outline-none border-b border-transparent focus:border-green-500">
                <input type="number" placeholder="Qty" onchange="window.updatePaketItem(${idx}, 'qty', this.value)" value="${item.qty || 1}" class="w-12 bg-white border rounded-lg p-1 text-[10px] text-center outline-none">
                <input type="text" placeholder="Satuan" onchange="window.updatePaketItem(${idx}, 'satuan', this.value)" value="${itemSatuan}" class="w-12 bg-white border rounded-lg p-1 text-[10px] text-center outline-none uppercase">
                <input type="number" placeholder="Harga" onchange="window.updatePaketItem(${idx}, 'harga', this.value)" value="${itemHarga}" class="w-20 bg-white border rounded-lg p-1 text-[10px] text-right outline-none">
                <button onclick="window.hapusPaketItem(${idx})" class="text-red-400 hover:text-red-600"><i data-lucide="x-circle" class="w-4 h-4"></i></button>
            </div>
        `;
    });
    lucide.createIcons();
};

window.updatePaketItem = (idx, key, val) => {
    currentPaketItems[idx][key] = (key === 'qty' || key === 'harga') ? parseFloat(val) || 0 : val;
};

window.hapusPaketItem = (idx) => {
    currentPaketItems.splice(idx, 1);
    window.renderPaketItems();
};

document.getElementById('btn-tambah-item-paket').onclick = () => {
    currentPaketItems.push({ nama: 'Item Baru', qty: 1, satuan: 'm2', harga: 0 });
    window.renderPaketItems();
};

window.populateSelectKatalogPaket = () => {
    const sel = document.getElementById('select-katalog-paket');
    if (!sel) return;
    sel.innerHTML = '<option value="">+ Dari Katalog</option>';

    if (state.katalog && state.katalog.length > 0) {
        const optgroup = document.createElement('optgroup');
        optgroup.label = 'Katalog Material & Jasa Mitra Rizki';
        state.katalog.forEach(k => {
            const val = JSON.stringify({ nama: k.nama, satuan: k.satuan, harga: parseFloat(k.harga) || 0 });
            optgroup.innerHTML += `<option value='${val}'>${k.nama} (Rp${formatRupiah(k.harga)})</option>`;
        });
        sel.appendChild(optgroup);
    }
};

document.getElementById('select-katalog-paket').onchange = (e) => {
    const val = e.target.value;
    if (!val) return;
    try {
        const item = JSON.parse(val);
        currentPaketItems.push({ nama: item.nama, qty: 1, satuan: item.satuan, harga: item.harga });
        window.renderPaketItems();
    } catch (err) {}
    e.target.value = '';
};

document.getElementById('btn-tambah-paket').onclick = () => {
    document.getElementById('in-paket-id').value = '';
    document.getElementById('in-paket-nama').value = '';
    document.getElementById('in-paket-kategori').value = 'Pembuatan & Perawatan Taman';
    document.getElementById('in-paket-harga').value = '';
    document.getElementById('in-paket-gambar').value = '';
    document.getElementById('in-paket-deskripsi').value = '';
    currentPaketItems = [];
    window.renderPaketItems();
    window.populateSelectKatalogPaket();
    document.getElementById('modal-paket').classList.remove('hidden');
};

document.getElementById('btn-batal-paket').onclick = () => document.getElementById('modal-paket').classList.add('hidden');

document.getElementById('btn-simpan-paket').onclick = async () => {
    const id = document.getElementById('in-paket-id').value;
    const nama = document.getElementById('in-paket-nama').value.trim();
    const kategori = document.getElementById('in-paket-kategori').value;
    const harga = parseFloat(document.getElementById('in-paket-harga').value) || 0;
    const gambar = parseImageUrl(document.getElementById('in-paket-gambar').value.trim());
    const desc = document.getElementById('in-paket-deskripsi').value.trim();

    if (!nama || !kategori) return alert('Nama dan Kategori paket wajib diisi!');

    const btn = document.getElementById('btn-simpan-paket');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const payload = {
            name: nama,
            category: kategori,
            price: harga,
            image_url: gambar,
            description: desc,
            included_items: currentPaketItems
        };

        const url = id ? `/api/packages/${id}` : '/api/packages';
        const method = id ? 'PUT' : 'POST';

        const res = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Gagal menyimpan paket: ' + (json.message || 'Error'));
            return;
        }

        document.getElementById('modal-paket').classList.add('hidden');
        window.loadPaketAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan paket: ' + err.message);
    } finally {
        btn.innerText = 'Simpan Paket';
        btn.disabled = false;
    }
};

window.editPaket = (id) => {
    const p = state.paketList.find(x => String(x.id) === String(id));
    if (!p) return;
    document.getElementById('in-paket-id').value = p.id;
    document.getElementById('in-paket-nama').value = p.name || '';
    document.getElementById('in-paket-kategori').value = p.category || '';
    document.getElementById('in-paket-harga').value = p.price || '';
    document.getElementById('in-paket-gambar').value = p.image_url || p.imageUrl || '';
    document.getElementById('in-paket-deskripsi').value = p.description || '';
    currentPaketItems = Array.isArray(p.included_items || p.includedItems) ? [...(p.included_items || p.includedItems)] : [];
    window.renderPaketItems();
    window.populateSelectKatalogPaket();
    document.getElementById('modal-paket').classList.remove('hidden');
};

window.hapusPaket = async (id) => {
    if (!confirm('Hapus paket layanan ini dari database?')) return;
    try {
        const res = await fetch(`/api/packages/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadPaketAPI();
    } catch (e) {}
};

// =========================================================================
// PROMO BANNER B2C LOGIC (MYSQL /api/promos)
// =========================================================================
document.getElementById('btn-tambah-promo').onclick = () => {
    document.getElementById('in-promo-id').value = '';
    document.getElementById('in-promo-judul').value = '';
    document.getElementById('in-promo-gambar').value = '';
    document.getElementById('in-promo-deskripsi').value = '';
    document.getElementById('in-promo-content').value = '';
    document.getElementById('in-promo-cta-label').value = '';
    document.getElementById('in-promo-cta-url').value = '';
    document.getElementById('in-promo-order').value = '1';
    document.getElementById('modal-promo').classList.remove('hidden');
};
document.getElementById('btn-batal-promo').onclick = () => document.getElementById('modal-promo').classList.add('hidden');
document.getElementById('btn-simpan-promo').onclick = async () => {
    const id = document.getElementById('in-promo-id').value;
    const judul = document.getElementById('in-promo-judul').value.trim();
    const gambar = parseImageUrl(document.getElementById('in-promo-gambar').value.trim());
    const deskripsi = document.getElementById('in-promo-deskripsi').value.trim();
    const content = document.getElementById('in-promo-content').value.trim();
    const ctaLabel = document.getElementById('in-promo-cta-label').value.trim();
    const ctaUrl = document.getElementById('in-promo-cta-url').value.trim();
    const order = parseInt(document.getElementById('in-promo-order').value) || 0;

    if (!gambar) return alert('URL Gambar Banner wajib diisi!');

    const btn = document.getElementById('btn-simpan-promo');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        const promoData = {
            title: judul,
            image_url: gambar,
            description: deskripsi,
            content: content,
            cta_label: ctaLabel,
            cta_url: ctaUrl,
            sort_order: order
        };

        const url = id ? `/api/promos/${id}` : '/api/promos';
        const method = id ? 'PUT' : 'POST';

        const res = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(promoData)
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            alert('Gagal menyimpan banner: ' + (json.message || 'Error'));
            return;
        }

        document.getElementById('modal-promo').classList.add('hidden');
        window.loadPromoAPI();
    } catch (err) {
        console.error('Error saving promo:', err);
        alert('Gagal menyimpan banner: ' + err.message);
    } finally {
        btn.innerText = 'Simpan Banner';
        btn.disabled = false;
    }
};

window.editPromo = (id) => {
    const p = state.promoList.find(x => String(x.id) === String(id));
    if (!p) return;
    document.getElementById('in-promo-id').value = p.id;
    document.getElementById('in-promo-judul').value = p.title || '';
    document.getElementById('in-promo-gambar').value = p.image_url || p.imageUrl || '';
    document.getElementById('in-promo-deskripsi').value = p.description || '';
    document.getElementById('in-promo-content').value = p.content || '';
    document.getElementById('in-promo-cta-label').value = p.cta_label || p.ctaLabel || '';
    document.getElementById('in-promo-cta-url').value = p.cta_url || p.ctaUrl || '';
    document.getElementById('in-promo-order').value = p.sort_order ?? p.order ?? 0;
    document.getElementById('modal-promo').classList.remove('hidden');
};

window.hapusPromo = async (id) => {
    if (!confirm('Hapus banner promo ini?')) return;
    try {
        const res = await fetch(`/api/promos/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadPromoAPI();
    } catch (e) {}
};

// =========================================================================
// TESTIMONI IG LOGIC (MYSQL /api/testimonials)
// =========================================================================
document.getElementById('btn-tambah-testimoni').onclick = () => {
    document.getElementById('in-testimoni-id').value = '';
    document.getElementById('in-testimoni-judul').value = '';
    document.getElementById('in-testimoni-url').value = '';
    if (document.getElementById('in-testimoni-thumbnail')) document.getElementById('in-testimoni-thumbnail').value = '';
    document.getElementById('modal-testimoni').classList.remove('hidden');
};
document.getElementById('btn-batal-testimoni').onclick = () => document.getElementById('modal-testimoni').classList.add('hidden');
document.getElementById('btn-simpan-testimoni').onclick = async () => {
    const id = document.getElementById('in-testimoni-id').value;
    const judul = document.getElementById('in-testimoni-judul').value.trim();
    const url = document.getElementById('in-testimoni-url').value.trim();
    const thumb = parseImageUrl(document.getElementById('in-testimoni-thumbnail') ? document.getElementById('in-testimoni-thumbnail').value.trim() : '');

    if (!url || !url.includes('instagram.com')) return alert('URL Instagram tidak valid!');

    const btn = document.getElementById('btn-simpan-testimoni');
    btn.innerText = 'Menyimpan...';
    btn.disabled = true;

    try {
        if (id) {
            await fetch(`/api/testimonials/${id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title: judul, ig_url: url, thumbnail_url: thumb }) });
        } else {
            await fetch('/api/testimonials', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title: judul, ig_url: url, thumbnail_url: thumb }) });
        }

        document.getElementById('modal-testimoni').classList.add('hidden');
        window.loadTestimoniAPI();
    } catch (err) {
        console.error(err);
        alert('Gagal menyimpan testimoni: ' + err.message);
    } finally {
        btn.innerText = 'Simpan Testimoni';
        btn.disabled = false;
    }
};
window.editTestimoni = (id) => {
    const a = state.testimoniList.find(x => String(x.id) === String(id));
    if (!a) return;
    document.getElementById('in-testimoni-id').value = id;
    document.getElementById('in-testimoni-judul').value = a.title || '';
    document.getElementById('in-testimoni-url').value = a.ig_url || '';
    if (document.getElementById('in-testimoni-thumbnail')) document.getElementById('in-testimoni-thumbnail').value = a.thumbnail_url || '';
    document.getElementById('modal-testimoni').classList.remove('hidden');
};
window.hapusTestimoni = async id => {
    if (confirm('Hapus testimoni ini?')) {
        await fetch(`/api/testimonials/${id}`, { method: 'DELETE' });
        window.loadTestimoniAPI();
    }
};

// =========================================================================
// PRINT VIEW PENAWARAN RAB
// =========================================================================
document.getElementById('btn-preview-print').onclick = () => {
    document.getElementById('print-nama').innerText = state.activeProjectData.nama_klien;
    document.getElementById('print-kontak').innerText = state.activeProjectData.telepon || '-';
    document.getElementById('print-alamat').innerText = state.activeProjectData.alamat || '-';
    document.getElementById('print-tanggal').innerText = 'Pontianak, ' + new Date().toLocaleDateString('id-ID', { dateStyle: 'long' });

    const p = parseFloat(document.getElementById('survey-panjang').value) || 0;
    const l = parseFloat(document.getElementById('survey-lebar').value) || 0;
    document.getElementById('print-luas').innerText = p * l;

    const b = document.getElementById('print-table-body');
    b.innerHTML = '';
    let t = 0;
    state.activeRabItems.forEach((it, i) => {
        let sub = 0;
        let isPersen = (it.satuan && (it.satuan.toUpperCase() === 'PERSEN' || it.satuan === '%'));
        if (isPersen) {
            sub = -Math.round(t * (it.qty || 0) / 100);
        } else {
            sub = (it.qty || 0) * (it.harga || 0);
        }
        t += sub;

        const subKatText = it.sub_kategori ? ` <span class="text-gray-500 font-medium text-[11px] font-sans">(${it.sub_kategori})</span>` : '';
        const detailQtyText = it.detail_qty ? `<div class="text-[10px] text-gray-500 font-normal italic mt-0.5"><span class="font-bold select-none text-gray-400 text-[9px] uppercase">Cakupan:</span> ${it.detail_qty}</div>` : '';
        const keteranganText = it.keterangan ? `<div class="text-[10px] text-gray-400 font-normal mt-0.5"><span class="font-bold select-none text-gray-400 text-[9px] uppercase">Catatan:</span> ${it.keterangan}</div>` : '';

        b.innerHTML += `<tr class="border-b">
            <td class="p-3 text-center align-top text-xs pt-4">${i + 1}</td>
            <td class="p-3 text-xs align-top">
                <div class="font-bold text-gray-800">${it.nama}${subKatText}</div>
                ${it.kategori ? `<span class="inline-block mt-1 text-[8px] font-black uppercase bg-gray-100 border border-gray-200 text-gray-500 px-1.5 py-0.5 rounded tracking-widest">${it.kategori}</span>` : ''}
                ${detailQtyText}
                ${keteranganText}
            </td>
            <td class="p-3 text-center align-top text-xs pt-4">${it.qty} ${it.satuan}</td>
            <td class="p-3 text-right align-top text-xs pt-4">Rp ${isPersen ? 0 : formatRupiah(it.harga)}</td>
            <td class="p-3 text-right font-black align-top text-xs pt-4 ${sub < 0 ? 'text-red-500' : ''}">${sub < 0 ? '-' : ''}Rp ${formatRupiah(Math.abs(sub))}</td>
        </tr>`;
    });
    document.getElementById('print-grand-total').innerText = 'Rp ' + formatRupiah(t);
    switchView('print-content');
};
document.getElementById('btn-kembali-print').onclick = () => switchView('detail-content');

// =========================================================================
// CHAT MANAGEMENT (MYSQL /api/chat)
// =========================================================================
let activeChatCustomer = null;

const updateChatBadge = async () => {
    if (!localStorage.getItem('mitra_rizki_token')) return;
    try {
        const res = await fetch('/api/chat/unread-count');
        const data = await res.json();
        const badge = document.getElementById('chat-badge');
        if (badge) {
            if (data.count > 0) {
                badge.innerText = data.count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    } catch (e) {}
};

const loadChatList = async () => {
    try {
        const res = await fetch('/api/chat');
        let messages = await res.json();
        messages = messages.data || messages || [];
        const listContainer = document.getElementById('chat-list');
        if (!listContainer) return;

        const groups = {};
        messages.forEach(m => {
            const name = m.customer_name || 'Guest';
            if (!groups[name]) groups[name] = { lastMessage: m, unread: 0 };
            if (m.created_at > groups[name].lastMessage.created_at) groups[name].lastMessage = m;
            if (m.is_read == 0 && m.sender_role == 'customer') groups[name].unread++;
        });

        listContainer.innerHTML = '';
        const keys = Object.keys(groups);
        if (keys.length === 0) {
            listContainer.innerHTML = '<div class="p-8 text-center text-gray-400 italic text-sm">Belum ada percakapan</div>';
            return;
        }

        keys.forEach(name => {
            const g = groups[name];
            const isActive = activeChatCustomer === name;
            listContainer.innerHTML += `
                <div onclick="window.selectChat('${name}')" class="p-4 border-b cursor-pointer transition ${isActive ? 'bg-green-50 border-r-4 border-green-600' : 'hover:bg-gray-50'}">
                    <div class="flex justify-between items-start mb-1">
                        <h4 class="font-bold text-sm text-gray-800">${name}</h4>
                        <span class="text-[10px] text-gray-400">${new Date(g.lastMessage.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-xs text-gray-500 truncate w-4/5">${g.lastMessage.message}</p>
                        ${g.unread > 0 ? `<span class="bg-green-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded-full">${g.unread}</span>` : ''}
                    </div>
                </div>
            `;
        });
    } catch (e) {}
};

window.selectChat = async (name) => {
    activeChatCustomer = name;
    document.getElementById('chat-window-header').classList.remove('hidden');
    document.getElementById('chat-input-container').classList.remove('hidden');
    document.getElementById('active-chat-name').innerText = name;

    await loadMessages(name);
    loadChatList();
    updateChatBadge();
};

const loadMessages = async (name) => {
    try {
        const res = await fetch('/api/chat');
        let allMessages = await res.json();
        allMessages = allMessages.data || allMessages || [];
        const messages = allMessages.filter(m => m.customer_name === name);
        const container = document.getElementById('chat-messages');

        container.innerHTML = '';
        messages.forEach(m => {
            const isMe = m.sender_role === 'admin';
            const isBot = m.sender_role === 'bot';
            container.innerHTML += `
                <div class="flex ${isMe ? 'justify-end' : 'justify-start'}">
                    <div class="max-w-[80%] p-3 rounded-2xl shadow-sm text-sm ${isMe ? 'bg-green-600 text-white' : (isBot ? 'bg-green-100 text-green-800 italic' : 'bg-white text-gray-800')}">
                        ${isBot ? '<span class="text-[9px] block font-black uppercase mb-1 opacity-50">SiramBot AI</span>' : ''}
                        <p>${m.message}</p>
                        <span class="text-[9px] block mt-1 opacity-50 text-right">${new Date(m.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</span>
                    </div>
                </div>
            `;
        });
        container.scrollTop = container.scrollHeight;

        await fetch('/api/chat/mark-as-read', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `customer_name=${encodeURIComponent(name)}`
        });
    } catch (e) {}
};

document.getElementById('btn-send-chat').onclick = async () => {
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    if (!message || !activeChatCustomer) return;

    const btn = document.getElementById('btn-send-chat');
    btn.disabled = true;

    try {
        await fetch('/api/chat/send', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `customer_name=${encodeURIComponent(activeChatCustomer)}&message=${encodeURIComponent(message)}&sender_role=admin`
        });
        input.value = '';
        loadMessages(activeChatCustomer);
    } catch (e) {
        alert('Gagal kirim pesan: ' + e.message);
    } finally {
        btn.disabled = false;
    }
};

const btnResetChat = document.getElementById('btn-reset-chat');
if (btnResetChat) {
    btnResetChat.onclick = async () => {
        if (!activeChatCustomer) return;
        if (!confirm(`Hapus seluruh riwayat chat untuk ${activeChatCustomer}?`)) return;

        try {
            const response = await fetch(`/api/chat/delete?customer_name=${encodeURIComponent(activeChatCustomer)}`, {
                method: 'DELETE'
            });
            if (!response.ok) throw new Error('Gagal menghapus riwayat');

            document.getElementById('chat-messages').innerHTML = `
                <div class="h-full flex flex-col items-center justify-center text-gray-400 space-y-4">
                    <i data-lucide="message-square" class="w-16 h-16 opacity-20"></i>
                    <p class="font-bold italic">Riwayat telah dihapus. Ketik pesan untuk memulai.</p>
                </div>
            `;
            lucide.createIcons();
            loadChatList();
        } catch (e) {
            alert('Gagal menghapus chat: ' + e.message);
        }
    };
}

setInterval(() => {
    updateChatBadge();
    const chatEl = document.getElementById('chat-content');
    if (chatEl && !chatEl.classList.contains('hidden')) {
        loadChatList();
        if (activeChatCustomer) loadMessages(activeChatCustomer);
    }
}, 5000);

// =========================================================================
// SPK (SAW & MACHINE LEARNING C4.5) - 6 TEMA LAYANAN MITRA RIZKI
// =========================================================================
const loadSpkDataset = async () => {
    try {
        const res = await fetch('/api/spk/dataset');
        const json = await res.json();
        const tbody = document.getElementById('spk-dataset-table');
        if (!tbody) return;

        if (!json.data || json.data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-8 text-gray-400 font-bold italic">Belum ada data latih.</td></tr>`;
            return;
        }

        tbody.innerHTML = json.data.map(d => `
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                <td class="px-4 py-3 font-medium text-slate-800">${d.lokasi}</td>
                <td class="px-4 py-3">${d.cahaya}</td>
                <td class="px-4 py-3">${d.perawatan}</td>
                <td class="px-4 py-3">${d.luas_lahan}</td>
                <td class="px-4 py-3">${d.anggaran}</td>
                <td class="px-4 py-3">${d.fungsi}</td>
                <td class="px-4 py-3 font-bold text-emerald-600">${d.result_theme}</td>
                <td class="px-4 py-3">
                    <button onclick="window.deleteSpkDataset('${d.id}')" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded-lg transition" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </td>
            </tr>
        `).join('');
        lucide.createIcons();
    } catch (e) {
        console.error('Failed to load SPK dataset', e);
    }
};

const loadSpkResults = async () => {
    try {
        const res = await fetch('/api/spk/dataset/results');
        const json = await res.json();
        const select = document.getElementById('spk-result-id');
        if (!select) return;

        select.innerHTML = '<option value="">-- Pilih Tema Rekomendasi --</option>' +
            (json.data || []).map(r => `<option value="${r.id}">${r.theme}</option>`).join('');
    } catch (e) {
        console.error(e);
    }
};

window.deleteSpkDataset = async (id) => {
    if (!confirm('Hapus data latih ini?')) return;
    try {
        await fetch(`/api/spk/dataset/${id}`, { method: 'DELETE' });
        loadSpkDataset();
    } catch (e) {
        alert('Gagal menghapus');
    }
};

const formAddSpk = document.getElementById('form-add-dataset');
if (formAddSpk) {
    formAddSpk.onsubmit = async (e) => {
        e.preventDefault();
        const btn = formAddSpk.querySelector('button[type="submit"]');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;

        const payload = {
            lokasi: document.getElementById('spk-lokasi').value,
            cahaya: document.getElementById('spk-cahaya').value,
            perawatan: document.getElementById('spk-perawatan').value,
            luas_lahan: document.getElementById('spk-luas').value,
            anggaran: document.getElementById('spk-anggaran').value,
            fungsi: document.getElementById('spk-fungsi').value,
            result_id: document.getElementById('spk-result-id').value
        };

        try {
            const res = await fetch('/api/spk/dataset', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            if (res.ok) {
                formAddSpk.reset();
                loadSpkDataset();
            } else {
                alert('Gagal menyimpan data');
            }
        } catch (err) {
            alert('Error jaringan');
        } finally {
            btn.innerText = 'Simpan Data';
            btn.disabled = false;
        }
    };
}

const btnGenerateC45 = document.getElementById('btn-generate-c45');
if (btnGenerateC45) {
    btnGenerateC45.onclick = async () => {
        if (!confirm('Anda yakin ingin melatih ulang (Generate) Pohon Keputusan C4.5 dari data latih saat ini?')) return;

        btnGenerateC45.innerHTML = '<i data-lucide="loader" class="w-5 h-5 mr-2 animate-spin"></i> Generating...';
        lucide.createIcons();

        try {
            const res = await fetch('/api/spk/generate-c45', { method: 'POST' });
            const json = await res.json();
            if (res.ok) {
                alert(json.message || 'Pohon keputusan C4.5 berhasil dibangun dan disimpan ke MySQL!');
            } else {
                alert('Gagal generate: ' + json.message);
            }
        } catch (e) {
            alert('Error: ' + e.message);
        } finally {
            btnGenerateC45.innerHTML = '<i data-lucide="brain-circuit" class="w-5 h-5 mr-2"></i> Generate C4.5 Tree';
            lucide.createIcons();
        }
    };
}

const navSpk = document.getElementById('nav-spk');
if (navSpk) {
    navSpk.addEventListener('click', () => {
        loadSpkDataset();
        loadSpkResults();
    });
}

const navSpkThemes = document.getElementById('nav-spk-themes');
if (navSpkThemes) {
    navSpkThemes.addEventListener('click', () => {
        window.loadSpkThemes();
    });
}

window.loadSpkThemes = async () => {
    try {
        const res = await fetch('/api/spk/themes');
        const json = await res.json();
        const tbody = document.getElementById('spk-themes-table');
        if (!tbody) return;

        if (!json.data || json.data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-slate-400 font-medium">Belum ada tema taman tropis.</td></tr>`;
            return;
        }

        tbody.innerHTML = json.data.map(t => {
            const costMin = t.cost ? parseFloat(t.cost.total_cost_min).toLocaleString('id-ID') : '-';
            const costMax = t.cost ? parseFloat(t.cost.total_cost_max).toLocaleString('id-ID') : '-';
            const prof = t.profile || {};
            const areaText = t.max_area ? `${t.min_area}–${t.max_area} m²` : `≥ ${t.min_area} m²`;
            const plantsHtml = t.plants && t.plants.length > 0
                ? `<ul class="list-disc list-inside text-xs text-slate-500 mb-3 space-y-1">` + t.plants.map(p => `<li><span class="font-medium text-slate-700">${p.local_name}</span> <em class="text-slate-400">(${p.scientific_name})</em> ${p.estimated_price ? `<span class="text-emerald-700">Rp ${parseFloat(p.estimated_price).toLocaleString('id-ID')}</span>` : ''} <button onclick='window.editSpkPlant(${JSON.stringify(p)})' class="text-blue-500 hover:underline ml-1">Edit</button> <button onclick="window.deleteSpkRecipe(${p.id})" class="text-red-400 hover:text-red-600 hover:underline ml-1 transition">Hapus</button></li>`).join('') + `</ul>`
                : `<span class="text-xs text-slate-400 italic block mb-2">Belum ada tanaman</span>`;

            return `
            <tr class="group hover:bg-emerald-50/30 transition-colors duration-200">
                <td class="px-6 py-5 font-mono text-xs font-bold text-emerald-700">${t.theme_code}</td>
                <td class="px-6 py-5">
                    <div class="font-bold text-slate-800">${t.theme_name}</div>
                    <div class="text-xs text-slate-500 mt-1">${t.description}</div>
                    <div class="text-xs text-emerald-700 mt-1">Bidang: <strong>${t.orientation}</strong> | Luas: <strong>${areaText}</strong></div>
                </td>
                <td class="px-6 py-5 text-xs text-slate-600">
                    <div class="font-semibold text-slate-800">Rp ${costMin} – Rp ${costMax} / m²</div>
                    <div class="mt-1 text-slate-500">C1: ${prof.c1_score ?? '-'} | C2: ${prof.c2_score ?? '-'} | C4: ${prof.c4_reference ?? '-'} | C5: ${prof.c5_function ?? t.primary_function}</div>
                </td>
                <td class="px-6 py-5">
                    ${plantsHtml}
                    <button onclick="window.openSpkRecipeModal(${t.id})" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-all inline-flex items-center mt-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5 mr-1.5"></i> Tambah Tanaman
                    </button>
                </td>
                <td class="px-6 py-5 text-right whitespace-nowrap">
                    <button onclick='window.editSpkTheme(${JSON.stringify(t)})' class="text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 p-2 rounded-xl transition-all mr-2" title="Edit Tema">
                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                    </button>
                    <button onclick="window.deleteSpkTheme(${t.id}, '${t.theme_code}')" class="text-red-500 hover:text-white bg-red-50 hover:bg-red-500 p-2 rounded-xl transition-all shadow-sm hover:shadow-red-200" title="Hapus Tema">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </td>
            </tr>
        `}).join('');
        lucide.createIcons();
    } catch (e) {
        console.error('Gagal load SPK Themes', e);
    }
};

window.closeSpkThemeModal = () => {
    document.getElementById('modal-spk-theme').classList.add('hidden');
    document.getElementById('form-spk-theme').reset();
    document.getElementById('spk_theme_pk').value = '';
    document.getElementById('spk_theme_id').readOnly = false;
    document.getElementById('modal-spk-theme-title').innerText = 'Tambah Tema Tropis';
};

window.openAddSpkThemeModal = () => {
    document.getElementById('spk_theme_pk').value = '';
    document.getElementById('spk_theme_id').readOnly = false;
    document.getElementById('modal-spk-theme').classList.remove('hidden');
};

window.editSpkTheme = (t) => {
    document.getElementById('spk_theme_pk').value = t.id;
    document.getElementById('spk_theme_id').value = t.theme_code;
    document.getElementById('spk_theme_id').readOnly = true;
    document.getElementById('spk_theme_name').value = t.theme_name;
    document.getElementById('spk_theme_orientation').value = t.orientation || 'horizontal';
    document.getElementById('spk_theme_function').value = t.primary_function || 'F1';
    document.getElementById('spk_theme_desc').value = t.description || '';
    document.getElementById('spk_theme_cost_min').value = t.cost ? t.cost.total_cost_min : 350000;
    document.getElementById('spk_theme_cost_max').value = t.cost ? t.cost.total_cost_max : 550000;
    document.getElementById('spk_theme_c1').value = t.profile ? t.profile.c1_score : 3;
    document.getElementById('spk_theme_c2').value = t.profile ? t.profile.c2_score : 3;
    document.getElementById('spk_theme_c4').value = t.profile ? t.profile.c4_reference : 3;

    document.getElementById('modal-spk-theme-title').innerText = `Edit Tema ${t.theme_code}`;
    document.getElementById('modal-spk-theme').classList.remove('hidden');
};

window.saveSpkTheme = async (e) => {
    e.preventDefault();
    const pk = document.getElementById('spk_theme_pk').value;
    const isEdit = pk !== '';

    const data = {
        theme_code: document.getElementById('spk_theme_id').value,
        theme_name: document.getElementById('spk_theme_name').value,
        orientation: document.getElementById('spk_theme_orientation').value,
        primary_function: document.getElementById('spk_theme_function').value,
        description: document.getElementById('spk_theme_desc').value,
        total_cost_min: parseFloat(document.getElementById('spk_theme_cost_min').value),
        total_cost_max: parseFloat(document.getElementById('spk_theme_cost_max').value),
        c1_score: parseInt(document.getElementById('spk_theme_c1').value, 10),
        c2_score: parseInt(document.getElementById('spk_theme_c2').value, 10),
        c4_reference: parseInt(document.getElementById('spk_theme_c4').value, 10)
    };

    try {
        const url = isEdit ? `/api/spk/themes/${pk}` : '/api/spk/themes';
        const method = isEdit ? 'PUT' : 'POST';
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const json = await res.json();
        if (res.ok) {
            window.closeSpkThemeModal();
            window.loadSpkThemes();
        } else {
            alert(json.message || 'Gagal menyimpan tema');
        }
    } catch (err) {
        alert('Terjadi kesalahan.');
    }
};

window.deleteSpkTheme = async (id, code) => {
    if (!confirm(`Hapus tema ${code || id}? Semua data tanaman dan biaya terkait akan ikut terhapus.`)) return;
    try {
        const res = await fetch(`/api/spk/themes/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadSpkThemes();
        else alert('Gagal menghapus tema');
    } catch (err) {}
};

window.openSpkRecipeModal = (themeId) => {
    document.getElementById('spk_plant_id').value = '';
    document.getElementById('spk_recipe_result_id').value = themeId;
    document.getElementById('modal-spk-plant-title').innerText = 'Tambah Rekomendasi Tanaman';
    document.getElementById('modal-spk-recipe').classList.remove('hidden');
};

window.editSpkPlant = (p) => {
    document.getElementById('spk_plant_id').value = p.id;
    document.getElementById('spk_recipe_result_id').value = p.theme_id;
    document.getElementById('spk_plant_local').value = p.local_name || '';
    document.getElementById('spk_plant_scientific').value = p.scientific_name || '';
    document.getElementById('spk_plant_photo').value = p.photo_url || '';
    document.getElementById('spk_plant_price').value = p.estimated_price || '';
    document.getElementById('spk_plant_desc').value = p.description || '';
    document.getElementById('spk_plant_light').value = p.light_need || '';
    document.getElementById('spk_plant_water').value = p.water_need || '';
    document.getElementById('spk_plant_maint').value = p.maintenance_level || '';
    document.getElementById('spk_plant_growth').value = p.growth_character || '';
    document.getElementById('spk_plant_suitability').value = p.pontianak_suitability || '';
    document.getElementById('spk_plant_treatment').value = p.planting_treatment || '';
    document.getElementById('modal-spk-plant-title').innerText = `Edit Tanaman: ${p.local_name}`;
    document.getElementById('modal-spk-recipe').classList.remove('hidden');
};

window.closeSpkRecipeModal = () => {
    document.getElementById('modal-spk-recipe').classList.add('hidden');
    document.getElementById('form-spk-recipe').reset();
    document.getElementById('spk_plant_id').value = '';
};

window.saveSpkRecipe = async (e) => {
    e.preventDefault();
    const plantId = document.getElementById('spk_plant_id').value;
    const isEdit  = plantId !== '';
    const data = {
        theme_id: parseInt(document.getElementById('spk_recipe_result_id').value, 10),
        local_name: document.getElementById('spk_plant_local').value,
        scientific_name: document.getElementById('spk_plant_scientific').value,
        photo_url: document.getElementById('spk_plant_photo').value,
        estimated_price: document.getElementById('spk_plant_price').value,
        description: document.getElementById('spk_plant_desc').value,
        light_need: document.getElementById('spk_plant_light').value,
        water_need: document.getElementById('spk_plant_water').value,
        maintenance_level: document.getElementById('spk_plant_maint').value,
        growth_character: document.getElementById('spk_plant_growth').value,
        pontianak_suitability: document.getElementById('spk_plant_suitability').value,
        planting_treatment: document.getElementById('spk_plant_treatment').value
    };

    try {
        const res = await fetch(isEdit ? `/api/spk/themes/plant/${plantId}` : '/api/spk/themes/plant', {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        if (res.ok) {
            window.closeSpkRecipeModal();
            window.loadSpkThemes();
        } else {
            alert('Gagal menyimpan data tanaman');
        }
    } catch (err) {}
};

window.deleteSpkRecipe = async (id) => {
    if (!confirm('Hapus rekomendasi tanaman ini?')) return;
    try {
        const res = await fetch(`/api/spk/themes/plant/${id}`, { method: 'DELETE' });
        if (res.ok) window.loadSpkThemes();
    } catch (err) {}
};

window.loadDesignRevisionsHistory = async (projectId) => {
    const box = document.getElementById('desain-revisions-history');
    if (!box || !projectId) return;
    try {
        const res = await fetch(`/api/projects/${projectId}/design-revisions`);
        const json = await res.json();
        const revisions = json?.data?.revisions || [];
        if (revisions.length === 0) {
            box.innerHTML = '<p class="text-muted fst-italic mb-0">Belum ada riwayat versi desain.</p>';
            return;
        }
        box.innerHTML = '<div class="fw-bold text-muted mb-1">Riwayat Versi Desain:</div>' + revisions.map(r => {
            const url = r.design_url ? parseImageUrl(r.design_url) : '';
            const badge = r.status === 'approved'
                ? '<span class="badge bg-success">Disetujui</span>'
                : (r.status === 'revision_requested'
                    ? '<span class="badge bg-danger">Revisi Diminta</span>'
                    : '<span class="badge bg-info text-dark">Diunggah</span>');
            return `<div class="border rounded p-2 bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Versi ${r.version}</strong> ${badge}
                </div>
                ${r.admin_notes ? `<div class="text-muted mt-1">Admin: ${r.admin_notes}</div>` : ''}
                ${r.customer_notes ? `<div class="text-danger mt-1 fw-semibold">Catatan Revisi Klien: ${r.customer_notes}</div>` : ''}
                ${url ? `<a href="${url}" target="_blank" class="d-inline-block mt-1 text-primary">Lihat File Desain &rarr;</a>` : ''}
            </div>`;
        }).join('');
    } catch (e) {
        box.innerHTML = '';
    }
};

window.uploadDesignRevisionVersion = async () => {
    const projectId = state.activeProjectId;
    const fileInput = document.getElementById('input-file-desain-revisi');
    const noteInput = document.getElementById('input-catatan-desain-admin');
    if (!projectId || !fileInput || !fileInput.files.length) {
        alert('Pilih file desain terlebih dahulu.');
        return;
    }
    const formData = new FormData();
    formData.append('desain', fileInput.files[0]);
    if (noteInput && noteInput.value.trim() !== '') {
        formData.append('admin_notes', noteInput.value.trim());
    }
    try {
        const res = await fetch(`/api/projects/${projectId}/upload-design`, {
            method: 'POST',
            body: formData
        });
        const json = await res.json();
        if (res.ok && json.success) {
            fileInput.value = '';
            if (noteInput) noteInput.value = '';
            alert(json.message || 'Desain baru berhasil diunggah.');
            window.loadDesignRevisionsHistory(projectId);
            if (json.data?.design_url) {
                const d2Url = parseImageUrl(json.data.design_url);
                document.getElementById('desain-2d-img').src = d2Url;
                document.getElementById('desain-2d-link').href = d2Url;
                document.getElementById('desain-2d-container').classList.remove('hidden');
                document.getElementById('in-desain-2d-url').value = json.data.design_url;
            }
        } else {
            alert(json.message || 'Gagal mengunggah desain.');
        }
    } catch (e) {
        alert('Terjadi kesalahan saat mengunggah desain.');
    }
};

// --- Phase 3: Business Analytics, Financial Reports & Booking Survey Controls ---
window.onAnalyticsRangeChange = () => {
    const val = document.getElementById('analytics-range-filter')?.value;
    const s = document.getElementById('analytics-start-date');
    const e = document.getElementById('analytics-end-date');
    if (s && e) {
        s.classList.toggle('hidden', val !== 'custom');
        e.classList.toggle('hidden', val !== 'custom');
    }
};

window.buildAnalyticsQuery = () => {
    const range = document.getElementById('analytics-range-filter')?.value || 'all';
    const params = new URLSearchParams({ range });
    if (range === 'custom') {
        const s = document.getElementById('analytics-start-date')?.value;
        const e = document.getElementById('analytics-end-date')?.value;
        if (s) params.set('start', s);
        if (e) params.set('end', e);
    }
    return params.toString();
};

window.loadBusinessAnalytics = async () => {
    try {
        const q = window.buildAnalyticsQuery();
        const res = await fetch(`/api/analytics/summary?${q}`);
        const json = await res.json();
        const d = json?.data;
        if (!d) return;

        const fmtRp = (v) => 'Rp ' + Math.round(Number(v || 0)).toLocaleString('id-ID');
        const setTxt = (id, txt) => { const el = document.getElementById(id); if (el) el.innerText = txt; };

        setTxt('kpi-revenue', fmtRp(d.financial?.revenue));
        setTxt('kpi-receivables', fmtRp(d.financial?.receivables));
        setTxt('kpi-avg-project', fmtRp(d.analytics?.avg_project_value));
        setTxt('kpi-conversion', (d.analytics?.conversion_ratio ?? 0) + '%');
        setTxt('analytics-expense-note', d.financial?.expense_note || '');

        const themesEl = document.getElementById('analytics-popular-themes');
        if (themesEl) {
            const list = d.analytics?.popular_themes || [];
            themesEl.innerHTML = list.length
                ? list.map(t => `<div class="d-flex justify-content-between border-bottom pb-1"><span><strong>${t.theme_code}</strong> — ${t.theme_name}</span><span class="badge bg-light-success text-success">${t.count}x</span></div>`).join('')
                : '<p class="text-muted fst-italic mb-0">Belum ada data peminat tema.</p>';
        }

        const statusEl = document.getElementById('analytics-status-dist');
        if (statusEl) {
            const dist = d.analytics?.status_distribution || {};
            const entries = Object.entries(dist);
            const txLine = `<div class="d-flex justify-content-between border-bottom pb-1"><span>Transaksi Berhasil / Gagal</span><strong>${d.financial?.paid_transactions ?? 0} / ${d.financial?.failed_transactions ?? 0}</strong></div>`;
            statusEl.innerHTML = txLine + (entries.length
                ? entries.map(([k, v]) => `<div class="d-flex justify-content-between border-bottom pb-1"><span>${k}</span><span class="badge bg-light-primary text-primary">${v}</span></div>`).join('')
                : '');
        }
    } catch (e) {
        console.error('Gagal load business analytics', e);
    }
};

window.exportFinancialReport = (type) => {
    const q = window.buildAnalyticsQuery();
    const apiKey = window.API_KEY || 'MitraRizkiSecureApiKey2026';
    const endpoint = type === 'excel' ? '/api/reports/financial/excel' : '/api/reports/financial/print';
    window.open(`${endpoint}?${q}&api_key=${encodeURIComponent(apiKey)}`, '_blank');
};

window.confirmActiveBooking = async () => {
    const pid = state.activeProjectId;
    if (!pid) return;
    try {
        const res = await fetch(`/api/bookings/${pid}/confirm`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ notes: 'Booking dikonfirmasi admin' })
        });
        const json = await res.json();
        alert(json.message || 'Booking dikonfirmasi.');
    } catch (e) {
        alert('Gagal mengonfirmasi booking.');
    }
};

window.scheduleActiveSurvey = async () => {
    const pid = state.activeProjectId;
    const surveyDate = document.getElementById('input-survey-date')?.value;
    const surveyorName = document.getElementById('input-surveyor-name')?.value || '';
    const surveyNotes = document.getElementById('input-survey-notes')?.value || '';
    if (!pid || !surveyDate) {
        alert('Pilih tanggal & jam survei terlebih dahulu.');
        return;
    }
    try {
        const res = await fetch(`/api/bookings/${pid}/schedule-survey`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                survey_date: surveyDate.replace('T', ' ') + ':00',
                surveyor_name: surveyorName,
                survey_notes: surveyNotes
            })
        });
        const json = await res.json();
        alert(json.message || 'Jadwal survei disimpan.');
    } catch (e) {
        alert('Gagal menyimpan jadwal survei.');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        if (document.getElementById('analytics-kpi-row')) {
            window.loadBusinessAnalytics();
        }
    }, 600);
});
