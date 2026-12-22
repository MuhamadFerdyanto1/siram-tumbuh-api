// =========================================================================
// Adaptive Landscape Recommendation System — Admin Operational JS Module
// =========================================================================

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const fmtRp = (n) => n === null || n === undefined || n === '' ? '-' : 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(n) || 0);

const statusBadge = (st) => {
    const map = {
        verified: 'bg-success', approved: 'bg-success', catalog: 'bg-success', accepted: 'bg-success',
        needs_review: 'bg-warning text-dark', generated: 'bg-warning text-dark', needs_more_info: 'bg-warning text-dark', under_review: 'bg-info text-dark',
        proposal_prepared: 'bg-primary', consultation_offered: 'bg-info text-dark',
        draft: 'bg-secondary', submitted: 'bg-secondary', closed: 'bg-secondary',
        custom_request: 'bg-danger', rejected: 'bg-danger', archived: 'bg-dark', deprecated: 'bg-dark',
    };
    return `<span class="badge ${map[st] || 'bg-secondary'}">${esc(st)}</span>`;
};

let cachedEnvProfiles = [];
let cachedComponents = [];

// 1. ENVIRONMENTAL PROFILES
window.loadEnvProfiles = async () => {
    const tbody = document.getElementById('env-profiles-table');
    if (!tbody) return;
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Memuat...</td></tr>';
    try {
        const res = await fetch('/api/admin/environmental-profiles');
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal memuat profil');
        cachedEnvProfiles = json.data || [];
        if (!cachedEnvProfiles.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada profil lingkungan.</td></tr>';
            return;
        }
        tbody.innerHTML = cachedEnvProfiles.map((p) => {
            const regs = (p.regions || []).map((r) => `${esc(r.city_regency)}, ${esc(r.province)}`).join('<br>') || '<span class="text-muted">Belum dipetakan</span>';
            return `<tr>
                <td><strong>${esc(p.profile_code)}</strong><br><span class="small">${esc(p.profile_name)}</span></td>
                <td class="small">${regs}</td>
                <td class="small">Iklim: ${esc(p.climate_zone || '-')}<br>Tanah: ${esc(p.dominant_soil_type || '-')} · Drainase: ${esc(p.typical_drainage || '-')}<br>Air: ${esc(p.water_availability || '-')} · Banjir: ${esc(p.flood_risk || '-')}</td>
                <td class="small">${statusBadge(p.validation_status)}<br><span class="text-muted">${esc(p.data_source || 'Sumber belum diisi')}</span></td>
                <td class="text-end text-nowrap">
                    ${p.validation_status !== 'verified' ? `<button class="btn btn-sm btn-success me-1" onclick="window.verifyEnvProfile(${p.id})">Verifikasi</button>` : ''}
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="window.openEnvProfileModal(${p.id})">Edit</button>
                    <button class="btn btn-sm btn-outline-danger" onclick="window.deleteEnvProfile(${p.id})">Hapus</button>
                </td>
            </tr>`;
        }).join('');
    } catch (e) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${esc(e.message)}</td></tr>`;
    }
};

window.openEnvProfileModal = (id = null) => {
    const modal = document.getElementById('modal-env-profile');
    if (!modal) return;
    document.getElementById('form-env-profile').reset();
    document.getElementById('env_id').value = id || '';
    document.getElementById('modal-env-title').textContent = id ? 'Edit Profil Lingkungan' : 'Tambah Profil Lingkungan Wilayah';
    if (id) {
        const p = cachedEnvProfiles.find((x) => Number(x.id) === Number(id));
        if (p) {
            document.getElementById('env_code').value = p.profile_code || '';
            document.getElementById('env_code').readOnly = true;
            document.getElementById('env_name').value = p.profile_name || '';
            document.getElementById('env_climate').value = p.climate_zone || '';
            document.getElementById('env_soil').value = p.dominant_soil_type || '';
            document.getElementById('env_drainage').value = p.typical_drainage || 'bervariasi';
            document.getElementById('env_water').value = p.water_availability || 'cukup';
            document.getElementById('env_flood').value = p.flood_risk || 'rendah';
            document.getElementById('env_status').value = p.validation_status || 'draft';
            document.getElementById('env_source').value = p.data_source || '';
            document.getElementById('env_uncertainty').value = p.uncertainty_notes || '';
        }
    } else {
        document.getElementById('env_code').readOnly = false;
    }
    modal.classList.remove('hidden');
};

window.closeEnvProfileModal = () => document.getElementById('modal-env-profile')?.classList.add('hidden');

window.saveEnvProfile = async (e) => {
    e.preventDefault();
    const id = document.getElementById('env_id').value;
    const payload = {
        profile_code: document.getElementById('env_code').value,
        profile_name: document.getElementById('env_name').value,
        country: document.getElementById('env_country').value,
        province: document.getElementById('env_province').value,
        city_regency: document.getElementById('env_city').value,
        add_country: document.getElementById('env_country').value,
        add_province: document.getElementById('env_province').value,
        add_city_regency: document.getElementById('env_city').value,
        climate_zone: document.getElementById('env_climate').value,
        dominant_soil_type: document.getElementById('env_soil').value,
        typical_drainage: document.getElementById('env_drainage').value,
        water_availability: document.getElementById('env_water').value,
        flood_risk: document.getElementById('env_flood').value,
        validation_status: document.getElementById('env_status').value,
        data_source: document.getElementById('env_source').value,
        uncertainty_notes: document.getElementById('env_uncertainty').value,
    };
    const res = await fetch(id ? `/api/admin/environmental-profiles/${id}` : '/api/admin/environmental-profiles', {
        method: id ? 'PUT' : 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });
    const json = await res.json();
    if (!res.ok) return alert(json.message || 'Gagal menyimpan profil');
    window.closeEnvProfileModal();
    window.loadEnvProfiles();
};

window.verifyEnvProfile = async (id) => {
    const src = prompt('Masukkan sumber informasi terverifikasi (mis. BMKG / Survei Tim Mitra Rizki):');
    if (!src) return;
    const res = await fetch(`/api/admin/environmental-profiles/${id}/verify`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ data_source: src }),
    });
    const json = await res.json();
    if (!res.ok) return alert(json.message || 'Gagal memverifikasi');
    window.loadEnvProfiles();
};

window.deleteEnvProfile = async (id) => {
    if (!confirm('Hapus profil lingkungan ini?')) return;
    const res = await fetch(`/api/admin/environmental-profiles/${id}`, { method: 'DELETE' });
    if (res.ok) window.loadEnvProfiles();
};

// 2. LANDSCAPE COMPONENTS, THEMES, STYLES, FUNCTIONS, PLANTS, RULES
window.switchAdaptiveTab = (tab, el) => {
    ['components', 'themes', 'styles', 'functions', 'plants', 'rules'].forEach((t) => {
        document.getElementById(`adaptive-tab-${t}`)?.classList.toggle('hidden', t !== tab);
    });
    document.querySelectorAll('#adaptive-master-tabs .nav-link').forEach((a) => a.classList.remove('active'));
    if (el) el.classList.add('active');
};

window.loadLandscapeCatalog = async () => {
    try {
        const res = await fetch('/api/admin/landscape-catalog');
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal memuat katalog adaptif');
        const d = json.data || {};
        cachedComponents = d.components || [];

        const compTb = document.getElementById('admin-components-tbody');
        if (compTb) {
            compTb.innerHTML = cachedComponents.map((c) => `<tr>
                <td><strong>${esc(c.code)}</strong><br><span class="small">${esc(c.name)}</span></td>
                <td class="small">${esc(c.component_type)} · ${esc(c.orientation)} · ${esc(c.area_type)}</td>
                <td class="small">Cahaya ${esc(c.light_min)}–${esc(c.light_max)} · Rawat: ${esc(c.maintenance_level)}</td>
                <td class="small">${fmtRp(c.cost_min_per_m2)} – ${fmtRp(c.cost_max_per_m2)}</td>
                <td>${statusBadge(c.validation_status)}</td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="window.openComponentModal(${c.id})">Edit</button>
                    <button class="btn btn-sm btn-outline-danger" onclick="window.deleteLandscapeComponent(${c.id})">Hapus</button>
                </td>
            </tr>`).join('');
        }

        const themeGrid = document.getElementById('admin-themes-grid');
        if (themeGrid) {
            themeGrid.innerHTML = (d.themes || []).map((t) => {
                const imgSrc = t.thumbnail_url ? `/${String(t.thumbnail_url).replace(/^\/+/, '')}?v=${Date.now()}` : '';
                return `<div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border h-100 mb-0">
                        <div style="height: 150px; background: #eef2ee; overflow: hidden;" class="rounded-top">
                            ${imgSrc ? `<img src="${esc(imgSrc)}" alt="${esc(t.theme_name)}" style="width:100%;height:100%;object-fit:cover;">` : '<div class="d-flex h-100 align-items-center justify-content-center text-muted small">Belum ada thumbnail</div>'}
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-success">${esc(t.theme_code)}</span>
                                <span class="small text-muted">${esc(t.orientation)}</span>
                            </div>
                            <h6 class="mb-2">${esc(t.theme_name)}</h6>
                            <label class="btn btn-sm btn-outline-primary w-100 mb-0">
                                <i class="bi bi-upload me-1"></i> Upload / Ganti Foto
                                <input type="file" accept="image/jpeg,image/png,image/webp" class="d-none" onchange="window.uploadCatalogThumbnail('theme', ${t.id}, this)">
                            </label>
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        const stTb = document.getElementById('admin-styles-tbody');
        if (stTb) {
            stTb.innerHTML = (d.styles || []).map((s) => {
                const imgSrc = s.thumbnail_url ? `/${String(s.thumbnail_url).replace(/^\/+/, '')}?v=${Date.now()}` : '';
                return `<tr>
                    <td>${imgSrc ? `<img src="${esc(imgSrc)}" alt="${esc(s.name)}" style="width:72px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #dee2e6;">` : '<span class="text-muted small">-</span>'}</td>
                    <td><strong>${esc(s.code)}</strong></td>
                    <td>${esc(s.name)}</td>
                    <td>${esc(s.suitable_orientations)}</td>
                    <td>${esc(s.min_recommended_area)} m²</td>
                    <td>${esc(s.typical_maintenance)}</td>
                    <td>${s.is_active ? 'Aktif' : 'Nonaktif'}</td>
                    <td class="text-end text-nowrap">
                        <label class="btn btn-sm btn-outline-primary mb-0">
                            <i class="bi bi-image me-1"></i> Ganti Foto
                            <input type="file" accept="image/jpeg,image/png,image/webp" class="d-none" onchange="window.uploadCatalogThumbnail('style', ${s.id}, this)">
                        </label>
                    </td>
                </tr>`;
            }).join('');
        }

        const fnTb = document.getElementById('admin-functions-tbody');
        if (fnTb) {
            fnTb.innerHTML = (d.functions || []).map((f) => `<tr><td><strong>${esc(f.code)}</strong></td><td>${esc(f.name)}</td><td>${esc(f.legacy_c5_code || '-')}</td><td>${esc(f.min_recommended_area)} m²</td><td>${f.is_active ? 'Aktif' : 'Nonaktif'}</td></tr>`).join('');
        }

        const plTb = document.getElementById('admin-plants-tbody');
        if (plTb) {
            plTb.innerHTML = (d.plants || []).map((p) => `<tr>
                <td><strong>${esc(p.local_name)}</strong><br><em class="small text-muted">${esc(p.scientific_name)}</em></td>
                <td class="small">${esc(p.plant_category)} · ${esc(p.area_type)} · ${esc(p.orientation)}</td>
                <td class="small">Cahaya ${esc(p.light_min)}–${esc(p.light_max)} · Air: ${esc(p.water_need)}</td>
                <td class="small">Drainase: ${esc(p.drainage_need)}<br>Tanah: ${esc(p.soil_types)}</td>
                <td>${statusBadge(p.validation_status)}</td>
            </tr>`).join('');
        }

        const ruTb = document.getElementById('admin-rules-tbody');
        if (ruTb) {
            ruTb.innerHTML = (d.rules || []).map((r) => `<tr>
                <td><strong>${esc(r.rule_code)}</strong><br><span class="small">${esc(r.rule_name)}</span></td>
                <td class="small">${esc(r.rule_scope)}</td>
                <td>${statusBadge(r.outcome_status)}</td>
                <td class="small">${esc(r.message_template)}</td>
                <td class="text-end"><button class="btn btn-sm ${Number(r.is_active) ? 'btn-success' : 'btn-outline-secondary'}" onclick="window.toggleCompatibilityRule(${r.id})">${Number(r.is_active) ? 'Aktif' : 'Nonaktif'}</button></td>
            </tr>`).join('');
        }
    } catch (e) {
        alert(e.message);
    }
};

window.openComponentModal = (id = null) => {
    const modal = document.getElementById('modal-landscape-comp');
    if (!modal) return;
    document.getElementById('form-landscape-comp').reset();
    document.getElementById('comp_id').value = id || '';
    document.getElementById('modal-comp-title').textContent = id ? 'Edit Komponen Adaptif' : 'Tambah Komponen Adaptif';
    if (id) {
        const c = cachedComponents.find((x) => Number(x.id) === Number(id));
        if (c) {
            document.getElementById('comp_code').value = c.code || '';
            document.getElementById('comp_code').readOnly = true;
            document.getElementById('comp_name').value = c.name || '';
            document.getElementById('comp_type').value = c.component_type || 'hardscape';
            document.getElementById('comp_orient').value = c.orientation || 'horizontal';
            document.getElementById('comp_area').value = c.area_type || 'outdoor';
            document.getElementById('comp_cmin').value = c.cost_min_per_m2 ?? '';
            document.getElementById('comp_cmax').value = c.cost_max_per_m2 ?? '';
            document.getElementById('comp_status').value = c.validation_status || 'draft';
            document.getElementById('comp_desc').value = c.description || '';
        }
    } else {
        document.getElementById('comp_code').readOnly = false;
    }
    modal.classList.remove('hidden');
};

window.closeComponentModal = () => document.getElementById('modal-landscape-comp')?.classList.add('hidden');

window.saveLandscapeComponent = async (e) => {
    e.preventDefault();
    const id = document.getElementById('comp_id').value;
    const payload = {
        code: document.getElementById('comp_code').value,
        name: document.getElementById('comp_name').value,
        component_type: document.getElementById('comp_type').value,
        orientation: document.getElementById('comp_orient').value,
        area_type: document.getElementById('comp_area').value,
        cost_min_per_m2: document.getElementById('comp_cmin').value,
        cost_max_per_m2: document.getElementById('comp_cmax').value,
        validation_status: document.getElementById('comp_status').value,
        description: document.getElementById('comp_desc').value,
    };
    const res = await fetch(id ? `/api/admin/landscape-components/${id}` : '/api/admin/landscape-components', {
        method: id ? 'PUT' : 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });
    const json = await res.json();
    if (!res.ok) return alert(json.message || 'Gagal menyimpan komponen');
    window.closeComponentModal();
    window.loadLandscapeCatalog();
};

window.deleteLandscapeComponent = async (id) => {
    if (!confirm('Hapus komponen adaptif ini?')) return;
    const res = await fetch(`/api/admin/landscape-components/${id}`, { method: 'DELETE' });
    if (res.ok) window.loadLandscapeCatalog();
};

window.uploadCatalogThumbnail = async (kind, id, inputEl) => {
    const file = inputEl?.files?.[0];
    if (!file) return;
    if (file.size > 4 * 1024 * 1024) {
        alert('Ukuran foto maksimal 4 MB.');
        inputEl.value = '';
        return;
    }
    const fd = new FormData();
    fd.append('thumbnail', file);
    const url = kind === 'theme'
        ? `/api/admin/themes/${id}/thumbnail`
        : `/api/admin/landscape-styles/${id}/thumbnail`;
    try {
        const res = await fetch(url, { method: 'POST', body: fd });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal mengunggah thumbnail');
        window.loadLandscapeCatalog();
    } catch (e) {
        alert(e.message);
    } finally {
        inputEl.value = '';
    }
};

window.toggleCompatibilityRule = async (id) => {
    const res = await fetch(`/api/admin/compatibility-rules/${id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: '{}' });
    if (res.ok) window.loadLandscapeCatalog();
};

// 3. RECOMMENDATION HISTORY
window.loadRecommendationHistory = async () => {
    const tbody = document.getElementById('rec-history-tbody');
    if (!tbody) return;
    try {
        const res = await fetch('/api/admin/recommendations');
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal memuat riwayat');
        const s = json.data?.summary || {};
        document.getElementById('kpi-rec-total').textContent = s.total ?? 0;
        document.getElementById('kpi-rec-catalog').textContent = s.catalog ?? 0;
        document.getElementById('kpi-rec-generated').textContent = s.generated ?? 0;
        document.getElementById('kpi-rec-custom').textContent = s.custom_request ?? 0;

        const rows = json.data?.sessions || [];
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Belum ada sesi rekomendasi tersimpan.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((r) => `<tr>
            <td class="small"><strong>${esc(r.created_at)}</strong><br>${esc(r.city_regency || '-')} (${esc(r.profile_resolution_status)})</td>
            <td class="small">${esc(r.area_m2 || '-')} m² · ${esc(r.orientation || '-')} · ${esc(r.area_type || '-')}<br>Fungsi: ${esc(r.primary_function_code || '-')} · Budget: ${fmtRp(r.budget_max)}</td>
            <td>${statusBadge(r.outcome_type)}</td>
            <td>${statusBadge(r.validation_status)}</td>
            <td>${statusBadge(r.admin_review_status)}</td>
            <td class="text-end"><button class="btn btn-sm btn-outline-primary" onclick="window.inspectRecommendation('${esc(r.session_uuid)}')">Inspeksi</button></td>
        </tr>`).join('');
    } catch (e) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">${esc(e.message)}</td></tr>`;
    }
};

window.inspectRecommendation = async (uuid) => {
    const body = document.getElementById('rec-detail-body');
    const modal = document.getElementById('modal-rec-detail');
    if (!body || !modal) return;
    body.innerHTML = '<p class="text-muted">Memuat detail sesi...</p>';
    modal.classList.remove('hidden');

    const res = await fetch(`/api/admin/recommendations/${uuid}`);
    const json = await res.json();
    if (!res.ok) {
        body.innerHTML = `<div class="alert alert-danger">${esc(json.message || 'Error')}</div>`;
        return;
    }
    const { session, input, results, explanations } = json.data;
    body.innerHTML = `
        <div class="mb-3 small">
            <strong>UUID:</strong> ${esc(session.session_uuid)} · <strong>Outcome:</strong> ${statusBadge(session.outcome_type)} · <strong>Validasi:</strong> ${statusBadge(session.validation_status)}<br>
            <strong>Ringkasan:</strong> ${esc(session.summary_reason)}
        </div>
        <div class="mb-3 p-3 bg-light rounded small">
            <strong>Input:</strong> ${esc(input?.city_regency || '-')}, ${esc(input?.province || '-')} | ${esc(input?.area_m2)} m² (${esc(input?.area_type)} / ${esc(input?.orientation)}) | Fungsi: ${esc(input?.primary_function_code)} | Cahaya: ${esc(input?.light_level)} | Perawatan: ${esc(input?.maintenance_level)} | Anggaran: ${fmtRp(input?.budget_max)}
        </div>
        <h6 class="small fw-bold text-uppercase">Hasil Rekomendasi (${(results || []).length})</h6>
        <ul class="small mb-3">${(results || []).map((r) => `<li><strong>#${r.rank_order} [${esc(r.result_type)}] ${esc(r.concept_name)}</strong> (${esc(r.compatibility_status)}) — ${fmtRp(r.estimated_cost_min)} s/d ${fmtRp(r.estimated_cost_max)}</li>`).join('') || '<li class="text-muted">Tidak ada hasil otomatis (diarahkan ke konsultasi)</li>'}</ul>
        <h6 class="small fw-bold text-uppercase">Penjelasan &amp; Aturan (${(explanations || []).length})</h6>
        <ul class="small mb-3">${(explanations || []).map((ex) => `<li><strong>[${esc(ex.stage)} / ${esc(ex.severity)}]</strong> ${esc(ex.title)}: ${esc(ex.detail)}</li>`).join('')}</ul>
        <form onsubmit="window.saveRecReview(event, '${esc(session.session_uuid)}')" class="border-top pt-3">
            <div class="row g-2 align-items-end">
                <div class="col-4">
                    <label class="form-label small">Status Review</label>
                    <select id="rec_rev_status" class="form-select form-select-sm">
                        <option value="unreviewed" ${session.admin_review_status === 'unreviewed' ? 'selected' : ''}>Unreviewed</option>
                        <option value="reviewed" ${session.admin_review_status === 'reviewed' ? 'selected' : ''}>Reviewed</option>
                        <option value="flagged" ${session.admin_review_status === 'flagged' ? 'selected' : ''}>Flagged</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label small">Catatan Admin</label>
                    <input type="text" id="rec_rev_notes" class="form-control form-control-sm" value="${esc(session.admin_review_notes || '')}">
                </div>
                <div class="col-2"><button type="submit" class="btn btn-primary btn-sm w-100">Simpan</button></div>
            </div>
        </form>`;
};

window.closeRecDetailModal = () => document.getElementById('modal-rec-detail')?.classList.add('hidden');

window.saveRecReview = async (e, uuid) => {
    e.preventDefault();
    const res = await fetch(`/api/admin/recommendations/${uuid}/review`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            admin_review_status: document.getElementById('rec_rev_status').value,
            admin_review_notes: document.getElementById('rec_rev_notes').value,
        }),
    });
    if (res.ok) {
        window.closeRecDetailModal();
        window.loadRecommendationHistory();
    }
};

// 4. CUSTOM LANDSCAPE REQUESTS + GAP ANALYTICS
window.loadCustomRequests = async () => {
    const tbody = document.getElementById('custom-requests-tbody');
    if (!tbody) return;
    try {
        const res = await fetch('/api/admin/custom-requests');
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal memuat custom requests');
        const a = json.data?.analytics || {};

        document.getElementById('cr-gap-reasons').innerHTML = (a.top_reasons || []).map((x) => `<div>${esc(x.unmet_reason_code)}: <strong>${x.total}</strong></div>`).join('') || 'Belum ada data';
        document.getElementById('cr-gap-cities').innerHTML = (a.top_cities || []).map((x) => `<div>${esc(x.location_city)} (${esc(x.location_province || '-')}): <strong>${x.total}</strong></div>`).join('') || 'Belum ada data';
        document.getElementById('cr-gap-functions').innerHTML = (a.top_functions || []).map((x) => `<div>${esc(x.primary_function_code)}: <strong>${x.total}</strong></div>`).join('') || 'Belum ada data';

        const rows = json.data?.requests || [];
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada permintaan khusus pelanggan.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((r) => `<tr>
            <td class="small"><strong>${esc(r.request_code)}</strong><br>${esc(r.customer_name)}<br><span class="text-muted">${esc(r.customer_email)}</span></td>
            <td class="small">${esc(r.location_city || '-')}, ${esc(r.location_province || '-')}<br>${esc(r.area_m2 || '-')} m² · ${esc(r.orientation)} · ${fmtRp(r.budget_max)}</td>
            <td class="small"><strong>${esc(r.unmet_reason_code)}</strong><br>${esc(r.unmet_reason_detail || r.customer_notes || '-')}</td>
            <td>${statusBadge(r.status)}${r.converted_project_id ? `<br><span class="badge bg-success mt-1">Proyek #${r.converted_project_id}</span>` : ''}</td>
            <td class="text-end"><button class="btn btn-sm btn-primary" onclick="window.openCustomRequestModal(${r.id})">Proses</button></td>
        </tr>`).join('');
    } catch (e) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${esc(e.message)}</td></tr>`;
    }
};

window.openCustomRequestModal = async (id) => {
    const modal = document.getElementById('modal-custom-request');
    if (!modal) return;
    const res = await fetch(`/api/admin/custom-requests/${id}`);
    const json = await res.json();
    if (!res.ok) return alert(json.message || 'Gagal memuat detail');
    const r = json.data;
    document.getElementById('cr_id').value = r.id;
    document.getElementById('modal-cr-title').textContent = `Proses ${r.request_code} — ${r.customer_name}`;
    document.getElementById('cr-detail-summary').innerHTML = `
        <strong>Lokasi:</strong> ${esc(r.location_city || '-')}, ${esc(r.location_province || '-')} | <strong>Area:</strong> ${esc(r.area_m2 || '-')} m² (${esc(r.area_type)}/${esc(r.orientation)}) | <strong>Budget:</strong> ${fmtRp(r.budget_max)}<br>
        <strong>Fungsi/Gaya:</strong> ${esc(r.primary_function_code || '-')} / ${esc(r.preferred_style_code || '-')} | <strong>Tanaman diminta:</strong> ${esc(r.desired_plants_text || '-')}<br>
        <strong>Alasan:</strong> ${esc(r.unmet_reason_code)} — ${esc(r.unmet_reason_detail || '-')}<br>
        <strong>Catatan Pelanggan:</strong> ${esc(r.customer_notes || '-')}
    `;
    document.getElementById('cr_status').value = r.status;
    document.getElementById('cr_prop_min').value = r.proposal_estimated_min || '';
    document.getElementById('cr_prop_max').value = r.proposal_estimated_max || '';
    document.getElementById('cr_public_msg').value = r.proposal_summary || r.requested_info_prompt || '';
    document.getElementById('cr_admin_notes').value = r.admin_notes || '';
    const convertBtn = document.getElementById('btn-cr-convert');
    if (convertBtn) convertBtn.disabled = Boolean(r.converted_project_id);

    document.getElementById('cr-histories').innerHTML = (r.histories || []).map((h) => `
        <div class="border-start border-2 ps-2 mb-2">
            <strong>${esc(h.old_status || 'awal')} &rarr; ${esc(h.new_status)}</strong> <span class="text-muted">(${esc(h.actor_role)} · ${esc(h.created_at)})</span>
            <div>${esc(h.public_message || '-')}</div>
        </div>
    `).join('') || '<span class="text-muted">Belum ada histori.</span>';

    modal.classList.remove('hidden');
};

window.closeCustomRequestModal = () => document.getElementById('modal-custom-request')?.classList.add('hidden');

window.saveCustomRequestStatus = async (e) => {
    e.preventDefault();
    const id = document.getElementById('cr_id').value;
    const st = document.getElementById('cr_status').value;
    const msg = document.getElementById('cr_public_msg').value;
    const res = await fetch(`/api/admin/custom-requests/${id}/status`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            status: st,
            public_message: msg,
            requested_info_prompt: st === 'needs_more_info' ? msg : undefined,
            proposal_summary: st === 'proposal_prepared' ? msg : undefined,
            proposal_estimated_min: document.getElementById('cr_prop_min').value,
            proposal_estimated_max: document.getElementById('cr_prop_max').value,
            admin_notes: document.getElementById('cr_admin_notes').value,
        }),
    });
    const json = await res.json();
    if (!res.ok) return alert(json.message || 'Gagal memperbarui status');
    window.closeCustomRequestModal();
    window.loadCustomRequests();
};

window.convertCustomRequestToProject = async () => {
    const id = document.getElementById('cr_id').value;
    if (!confirm('Konversi permintaan khusus ini menjadi Proyek & Booking Survei aktif?')) return;
    const res = await fetch(`/api/admin/custom-requests/${id}/convert-project`, { method: 'POST' });
    const json = await res.json();
    if (!res.ok) return alert(json.message || 'Gagal mengonversi ke proyek');
    alert(json.message || 'Berhasil dikonversi ke proyek!');
    window.closeCustomRequestModal();
    window.loadCustomRequests();
};

// Auto-load data ketika menu sidebar diklik
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('nav-env-profiles')?.addEventListener('click', () => window.loadEnvProfiles());
    document.getElementById('nav-landscape-components')?.addEventListener('click', () => window.loadLandscapeCatalog());
    document.getElementById('nav-recommendation-history')?.addEventListener('click', () => window.loadRecommendationHistory());
    document.getElementById('nav-custom-requests')?.addEventListener('click', () => window.loadCustomRequests());
});
