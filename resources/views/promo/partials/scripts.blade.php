<script>
    let PROMO_STATE = @json($initialData);
    let PROMO_AUTH = @json($isAuthenticated);
    let PROMO_ACTIVE_MOD = 'dashboard';
    let PROMO_ACTIVE_FOLDER = null;

    const PROMO_ROUTES = {
        login: @json(route('promo.auth.login')),
        logout: @json(route('promo.auth.logout')),
        archivesStore: @json(route('api.promo.archives.store')),
        archivesBase: @json(url('/api/promo/archives')),
        categoriesStore: @json(route('api.promo.categories.store')),
        categoriesBase: @json(url('/api/promo/categories')),
        foldersStore: @json(route('api.promo.folders.store')),
        loansStore: @json(route('api.promo.loans.store')),
        loansBase: @json(url('/api/promo/loans')),
        usersStore: @json(route('api.promo.users.store')),
        reportPdf: @json(route('promo.report.pdf')),
    };

    const PROMO_COLLECTIONS = {
        produksi: { title: 'Arsip Produksi Promo', subtitle: 'Dokumentasi hasil produksi materi promosi yang tersinkron otomatis per folder paket', filter: () => true },
    };

    const PROMO_MOD_TITLES = {
        dashboard: ['Dashboard Arsip Bidang Promo', 'Statistik materi promosi, pertumbuhan arsip, kontribusi tim kreatif, dan distribusi publikasi'],
        pencarian: ['Pencarian Arsip', 'Pencarian materi promosi berdasarkan metadata kampanye dan kanal distribusi'],
        tambah_paket: ['Tambah Paket Promo', 'Kelola daftar nama paket promo dan unggah arsip langsung sesuai folder paket ke Arsip Produksi & Bukti Tayang'],
        upload: ['Upload Arsip Baru', 'Unggah video promo, audio, foto, desain grafis/poster, dan dokumen kampanye'],
        sirkulasi: ['Pengambilan Video', 'Pencatatan pengambilan dan pengembalian video materi promosi antar unit kerja'],
        bukti_tayang: ['Bukti Tayang Bidang Promo', 'Dokumentasi dan verifikasi bukti penayangan materi promosi TVRI Maluku'],
        laporan: ['Laporan Arsip Promo', 'Rekap inventaris, cetak PDF resmi, dan backup database JSON'],
        bukti_tayang: ['Bukti Tayang Bidang Promo', 'Verifikasi penayangan materi promosi per folder paket dan kampanye'],
        metadata: ['Meta Data & Google Drive Promo', 'Indeks metadata teknis materi promosi dan akses cepat Google Drive TVRI Maluku'],
    };

    let prmChartGrowth = null, prmChartMat = null, prmChartTeams = null, prmChartDist = null;

    function getPromoCsrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''; }
    function setPromoCsrf(t) { if (t) document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', t); }
    function esc(s) { return s == null ? '' : String(s).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m])); }
    function fmtBytes(b) {
        const n = Number(b || 0);
        if (n < 1024) return n + ' B';
        if (n < 1048576) return (n / 1024).toFixed(1) + ' KB';
        if (n < 1073741824) return (n / 1048576).toFixed(2) + ' MB';
        return (n / 1073741824).toFixed(2) + ' GB';
    }
    function hasPromoPerm(p) { return !!(PROMO_STATE.user && PROMO_STATE.user.permissions && PROMO_STATE.user.permissions[p]); }
    function notifyPromo(msg, err = false) {
        const el = document.getElementById('promoToast');
        el.className = `toast align-items-center border-0 ${err ? 'text-bg-danger' : 'text-bg-dark'}`;
        document.getElementById('promoToastBody').textContent = msg;
        bootstrap.Toast.getOrCreateInstance(el, { delay: 3200 }).show();
    }

    window.addEventListener('DOMContentLoaded', () => {
        const today = new Date().toISOString().slice(0, 10);
        ['pup-prod-date', 'pup-start-date', 'ploan-date', 'pret-date'].forEach(id => {
            const el = document.getElementById(id); if (el) el.value = today;
        });
        const due = document.getElementById('ploan-due');
        if (due) { const d = new Date(); d.setDate(d.getDate() + 5); due.value = d.toISOString().slice(0, 10); }
        if (PROMO_AUTH) renderAllPromo();
    });

    function togglePromoSidebar() {
        document.getElementById('promo-sidebar').classList.toggle('show');
        document.getElementById('promo-sidebar-backdrop').classList.toggle('d-none');
    }

    function switchPromoModule(mod) {
        PROMO_ACTIVE_MOD = mod;
        document.querySelectorAll('.promo-module').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.promo-nav-item').forEach(b => b.classList.remove('active'));
        document.getElementById(`pnav-${mod}`)?.classList.add('active');

        if (PROMO_COLLECTIONS[mod]) {
            document.getElementById('promo-mod-collection').classList.remove('d-none');
            document.getElementById('promo-header-title').textContent = PROMO_COLLECTIONS[mod].title;
            document.getElementById('promo-header-subtitle').textContent = PROMO_COLLECTIONS[mod].subtitle;
            renderPromoCollection();
        } else {
            document.getElementById(`promo-mod-${mod}`)?.classList.remove('d-none');
            const m = PROMO_MOD_TITLES[mod] || ['Promo Digital Archive', 'Bidang Promo TVRI Maluku'];
            document.getElementById('promo-header-title').textContent = m[0];
            document.getElementById('promo-header-subtitle').textContent = m[1];
            if (mod === 'dashboard') renderPromoCharts();
        }
        if (window.innerWidth < 992) {
            document.getElementById('promo-sidebar').classList.remove('show');
            document.getElementById('promo-sidebar-backdrop').classList.add('d-none');
        }
    }

    function quickFillPromoGate(u) { document.getElementById('promo-gate-user').value = u; document.getElementById('promo-gate-pass').value = 'tvri2026'; }
    function fillPromoRoleSwitch(u) { document.getElementById('prm-switch-user').value = u; document.getElementById('prm-switch-pass').value = 'tvri2026'; }

    async function doPromoLogin(username, password) {
        const res = await fetch(PROMO_ROUTES.login, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
            body: JSON.stringify({ username, password }),
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Login gagal.');
        setPromoCsrf(json.csrf_token);
        PROMO_STATE = json.data;
        PROMO_AUTH = true;
        return json;
    }

    async function handlePromoGateLogin(e) {
        e.preventDefault();
        try {
            const json = await doPromoLogin(document.getElementById('promo-gate-user').value.trim(), document.getElementById('promo-gate-pass').value);
            document.getElementById('promo-auth-gate').classList.add('d-none');
            document.getElementById('promo-auth-gate').classList.remove('d-flex');
            document.getElementById('promo-app-shell').classList.remove('d-none');
            document.getElementById('promo-app-shell').classList.add('d-flex');
            renderAllPromo();
            notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handlePromoRoleSwitch(e) {
        e.preventDefault();
        try {
            const json = await doPromoLogin(document.getElementById('prm-switch-user').value.trim(), document.getElementById('prm-switch-pass').value);
            bootstrap.Modal.getInstance(document.getElementById('modalPromoSwitchRole'))?.hide();
            renderAllPromo();
            notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handlePromoLogout() {
        try {
            const res = await fetch(PROMO_ROUTES.logout, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() } });
            const json = await res.json();
            if (json.csrf_token) setPromoCsrf(json.csrf_token);
        } catch {}
        PROMO_AUTH = false;
        document.getElementById('promo-app-shell').classList.add('d-none');
        document.getElementById('promo-app-shell').classList.remove('d-flex');
        document.getElementById('promo-auth-gate').classList.remove('d-none');
        document.getElementById('promo-auth-gate').classList.add('d-flex');
        notifyPromo('Anda telah keluar dari Promo Digital Archive.');
    }

    function applyPromoPermissions() {
        if (PROMO_STATE.user) {
            document.getElementById('promo-user-name').textContent = PROMO_STATE.user.name;
            document.getElementById('promo-user-role').textContent = PROMO_STATE.user.role_label;
            const prod = document.getElementById('pup-producer');
            if (prod && !prod.value) prod.value = PROMO_STATE.user.name;
        }
        document.querySelectorAll('[data-promo-perm]').forEach(el => {
            el.classList.toggle('d-none', !hasPromoPerm(el.getAttribute('data-promo-perm')));
        });
    }

    function cleanPromoFolderName(name) {
        return String(name || '').replace(/\s*\b20\d{2}\b\s*/g, ' ').replace(/\s{2,}/g, ' ').trim();
    }
    function realtimePromoFolderPath(path) {
        const yr = String(new Date().getFullYear());
        const raw = String(path || `/promo/${yr}`);
        return raw.replace(/\/20\d{2}(?=\/|$)/g, `/${yr}`);
    }

    function populatePromoSelects() {
        const cats = PROMO_STATE.categories || [];
        const folders = PROMO_STATE.folders || [];
        const archives = PROMO_STATE.archives || [];

        const catOpts = cats.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
        const sCat = document.getElementById('psearch-cat');
        if (sCat) { const cur = sCat.value || 'all'; sCat.innerHTML = `<option value="all">Semua Kategori</option>${catOpts}`; sCat.value = cur; }
        const colPkg = document.getElementById('prm-collection-package');
        if (colPkg) { const cur = colPkg.value || 'all'; colPkg.innerHTML = `<option value="all">Semua Paket</option>${catOpts}`; colPkg.value = cur; }
        const buktiPkg = document.getElementById('promo-bukti-package');
        if (buktiPkg) { const cur = buktiPkg.value || 'all'; buktiPkg.innerHTML = `<option value="all">Semua Paket</option>${catOpts}`; buktiPkg.value = cur; }
        const upCat = document.getElementById('pup-cat');
        if (upCat) { const cur = upCat.value || ''; upCat.innerHTML = `<option value="">-- Pilih Paket / Kategori --</option>${catOpts}`; upCat.value = cur; }
        const pmCat = document.getElementById('pm-category-id');
        if (pmCat) { const cur = pmCat.value || ''; pmCat.innerHTML = `<option value="">Promo Program (Umum)</option>${catOpts}`; pmCat.value = cur; }
        const upFol = document.getElementById('pup-folder');
        if (upFol) { const cur = upFol.value || ''; upFol.innerHTML = `<option value="">-- Root Promo --</option>` + folders.map(f => `<option value="${f.id}">${esc(f.name)} (${esc(f.path)})</option>`).join(''); upFol.value = cur; }
        const loanList = document.getElementById('ploan-archive-options');
        if (loanList) loanList.innerHTML = archives.map(a => `<option value="[${esc(a.archive_number)}] ${esc(a.title)}"></option>`).join('');
    }

    function initPromoRealtimeYears() {
        const currentYear = String(new Date().getFullYear());
        document.querySelectorAll('.promo-year-select').forEach(sel => {
            Array.from(sel.options).forEach(opt => {
                if (opt.value === currentYear && !opt.textContent.includes('Sekarang')) {
                    opt.textContent = `${currentYear} (Sekarang)`;
                }
            });
        });
    }

    function renderAllPromo() {
        applyPromoPermissions();
        populatePromoSelects();
        initPromoRealtimeYears();
        renderPromoDashboard();
        renderPromoProduksiFolders(document.getElementById('prm-collection-package')?.value || 'all');
        if (PROMO_COLLECTIONS[PROMO_ACTIVE_MOD]) renderPromoCollection();
        renderPromoTambahPaket();
        renderPromoSearch();
        renderPromoLoans();
        renderPromoBuktiTayang();
        renderPromoReport();
        renderPromoBuktiTayang();
        renderPromoMetadata();
    }

    function renderPromoDashboard() {
        const a = PROMO_STATE.analytics || {};
        document.getElementById('kpi-prm-video').textContent = a.total_video ?? 0;
        document.getElementById('kpi-prm-audio').textContent = a.total_audio ?? 0;
        document.getElementById('kpi-prm-foto').textContent = a.total_foto ?? 0;
        document.getElementById('kpi-prm-desain').textContent = a.total_desain ?? 0;
        document.getElementById('kpi-prm-produksi').textContent = a.total_produksi ?? 0;
        document.getElementById('kpi-prm-kampanye').textContent = a.total_kampanye ?? 0;
        document.getElementById('kpi-prm-recent').textContent = a.recent_added ?? 0;
        document.getElementById('kpi-prm-storage').textContent = fmtBytes(a.total_storage_bytes ?? 0);

        const logs = PROMO_STATE.logs || [];
        document.getElementById('prm-dashboard-logs').innerHTML = logs.length ? logs.slice(0, 10).map(l => `
            <tr>
                <td class="text-nowrap text-muted font-monospace" style="font-size:11px;">${esc(l.created_at)}</td>
                <td><div class="fw-semibold text-navy">${esc(l.user_name)}</div><span class="badge bg-light text-dark border" style="font-size:10px;">${esc(l.user_role)}</span></td>
                <td><span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span></td>
                <td class="text-secondary">${esc(l.details)}</td>
            </tr>
        `).join('') : `<tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas pengarsipan promo.</td></tr>`;

        renderPromoCharts();
    }

    function renderPromoCharts() {
        const a = PROMO_STATE.analytics || {};
        if (typeof Chart === 'undefined') return;

        const gRangeEl = document.getElementById('prm-chart-growth-range');
        if (gRangeEl && a.growth_series?.range_label) {
            gRangeEl.textContent = a.growth_series.range_label;
        }

        const g = document.getElementById('prm-chart-growth');
        if (g) {
            if (prmChartGrowth) prmChartGrowth.destroy();
            prmChartGrowth = new Chart(g, {
                type: 'line',
                data: {
                    labels: a.growth_series?.labels || [],
                    datasets: [{
                        label: 'Total Arsip Promo',
                        data: a.growth_series?.data || [],
                        borderColor: '#0b1f3a', backgroundColor: 'rgba(229,9,20,0.12)',
                        fill: true, tension: 0.35, pointBackgroundColor: '#e50914', pointRadius: 4,
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }

        const m = document.getElementById('prm-chart-materials');
        if (m) {
            if (prmChartMat) prmChartMat.destroy();
            const map = a.material_stats || {};
            prmChartMat = new Chart(m, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(map),
                    datasets: [{ data: Object.values(map), backgroundColor: ['#0b1f3a', '#e50914', '#0284c7', '#7c3aed', '#059669', '#d97706'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
            });
        }

        const t = document.getElementById('prm-chart-teams');
        if (t) {
            if (prmChartTeams) prmChartTeams.destroy();
            const map = a.creative_team_stats || {};
            prmChartTeams = new Chart(t, {
                type: 'bar',
                data: { labels: Object.keys(map), datasets: [{ label: 'Materi', data: Object.values(map), backgroundColor: '#005aa9', borderRadius: 6 }] },
                options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }

        const d = document.getElementById('prm-chart-distribution');
        if (d) {
            if (prmChartDist) prmChartDist.destroy();
            const map = a.distribution_stats || {};
            prmChartDist = new Chart(d, {
                type: 'bar',
                data: { labels: Object.keys(map), datasets: [{ label: 'Publikasi', data: Object.values(map), backgroundColor: '#e50914', borderRadius: 6 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }
    }

    function renderPromoProduksiFolders(activePkgId) {
        const container = document.getElementById('prm-produksi-folders');
        if (!container) return;
        const cats = PROMO_STATE.categories || [];
        const allArchives = PROMO_STATE.archives || [];
        const isAll = !activePkgId || activePkgId === 'all';
        const activeCat = !isAll ? cats.find(c => String(c.id) === String(activePkgId)) : null;

        const pathEl = document.getElementById('prm-produksi-folder-path');
        if (pathEl) pathEl.textContent = activeCat ? (activeCat.folder_path || `/Arsip Promo/${activeCat.name}`) : '/Arsip Promo/Semua Paket';

        const actEl = document.getElementById('prm-produksi-folder-action');
        if (actEl) {
            actEl.innerHTML = activeCat && hasPromoPerm('upload_archive')
                ? `<button type="button" onclick="openPromoUploadForPackage(${activeCat.id})" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-cloud-arrow-up me-1"></i> Upload ke ${esc(activeCat.name)}</button>`
                : `<small class="text-muted">Folder otomatis sinkron dari menu Tambah Paket</small>`;
        }

        const allCard = `
            <div class="col-6 col-md-4 col-xl-3">
                <button type="button" onclick="selectPromoProduksiFolder('all')" class="btn btn-sm w-100 text-start p-2 border rounded-3 d-flex align-items-center gap-2 ${isAll ? 'bg-navy text-white border-navy shadow-sm' : 'bg-white text-navy'}">
                    <span class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;background:rgba(229,9,20,0.12);"><i class="fas fa-folder-open text-danger"></i></span>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-truncate" style="font-size:12px;">Semua Paket</div>
                        <div class="${isAll ? 'text-white-50' : 'text-muted'}" style="font-size:10.5px;">${allArchives.length} arsip</div>
                    </div>
                </button>
            </div>
        `;

        const catCards = cats.map(c => {
            const count = allArchives.filter(a => String(a.promo_category_id || '') === String(c.id)).length;
            const isActive = String(activePkgId) === String(c.id);
            const col = c.color || '#0b3b75';
            return `
                <div class="col-6 col-md-4 col-xl-3">
                    <button type="button" onclick="selectPromoProduksiFolder(${c.id})" class="btn btn-sm w-100 text-start p-2 border rounded-3 d-flex align-items-center gap-2 ${isActive ? 'bg-navy text-white border-navy shadow-sm' : 'bg-white text-navy'}">
                        <span class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;background:${esc(col)}22;"><i class="fas ${isActive ? 'fa-folder-open' : 'fa-folder'}" style="color:${esc(col)};"></i></span>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-truncate" style="font-size:12px;" title="${esc(c.name)}">${esc(c.name)}</div>
                            <div class="${isActive ? 'text-white-50' : 'text-muted'}" style="font-size:10.5px;">${count} arsip</div>
                        </div>
                    </button>
                </div>
            `;
        }).join('');

        container.innerHTML = allCard + catCards;
    }

    function selectPromoProduksiFolder(catId) {
        const sel = document.getElementById('prm-collection-package');
        if (sel) sel.value = String(catId);
        renderPromoCollection();
    }

    function openPromoFolderInProduksi(catId) {
        const sel = document.getElementById('prm-collection-package');
        if (sel) sel.value = String(catId);
        switchPromoModule('produksi');
    }

    function renderPromoCollection() {
        const cfg = PROMO_COLLECTIONS[PROMO_ACTIVE_MOD];
        if (!cfg) return;
        document.getElementById('prm-collection-title').textContent = cfg.title;
        document.getElementById('prm-collection-subtitle').textContent = cfg.subtitle;
        const pkgId = document.getElementById('prm-collection-package')?.value || 'all';
        const q = (document.getElementById('prm-collection-search')?.value || '').trim().toLowerCase();

        renderPromoProduksiFolders(pkgId);

        let list = (PROMO_STATE.archives || []).filter(cfg.filter);
        if (pkgId !== 'all') list = list.filter(a => String(a.promo_category_id || '') === String(pkgId));
        if (q) list = list.filter(a => (a.title + ' ' + a.archive_number + ' ' + (a.category_name || '') + ' ' + a.campaign_name + ' ' + (a.keywords || '')).toLowerCase().includes(q));
        document.getElementById('prm-collection-grid').innerHTML = list.length ? list.map(a => buildPromoCard(a)).join('')
            : `<div class="col-12 text-center py-5 text-muted small">Belum ada materi promosi pada folder paket ini.</div>`;
    }

    function renderPromoTambahPaket() {
        const cats = PROMO_STATE.categories || [];
        const badge = document.getElementById('prm-paket-count-badge');
        if (badge) badge.textContent = `${cats.length} Paket`;
        const canDel = hasPromoPerm('manage_categories');
        const canUpload = hasPromoPerm('upload_archive');
        const tbody = document.getElementById('prm-paket-tbody');
        if (!tbody) return;

        tbody.innerHTML = cats.length ? cats.map((c, idx) => {
            const num = String(idx + 1).padStart(2, '0');
            const col = c.color || '#0b3b75';
            return `
                <tr>
                    <td class="font-monospace text-muted fw-semibold">${num}</td>
                    <td>
                        <button type="button" onclick="openPromoFolderInProduksi(${c.id})" class="btn btn-link p-0 text-start text-decoration-none d-flex align-items-center gap-2" title="Buka folder ${esc(c.name)} di Arsip Produksi Promo">
                            <span class="rounded-2 d-inline-block flex-shrink-0" style="width:16px;height:16px;background:${esc(col)};"></span>
                            <div>
                                <div class="fw-bold text-navy">${esc(c.name)}</div>
                                <div class="font-monospace text-muted" style="font-size:10px;"><i class="fas fa-folder text-warning me-1"></i>${esc(c.folder_path || '/Arsip Promo/' + c.name)}</div>
                            </div>
                        </button>
                    </td>
                    <td class="text-muted">${esc(c.description || '-')}</td>
                    <td class="text-center"><span class="badge text-bg-light border">${c.archives_count ?? 0} arsip</span></td>
                    <td class="text-end text-nowrap">
                        ${canUpload ? `<button type="button" onclick="openPromoUploadForPackage(${c.id})" class="btn btn-sm btn-tvri-red fw-bold me-1"><i class="fas fa-cloud-arrow-up me-1"></i> Upload</button>` : ''}
                        ${canDel ? `<button type="button" onclick="deletePromoCategory(${c.id})" class="btn btn-sm btn-outline-danger" title="Hapus Paket"><i class="fas fa-trash"></i></button>` : ''}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada nama paket promo. Tambahkan di form sebelah kiri.</td></tr>`;
    }

    function openPromoUploadForPackage(catId) {
        const cat = (PROMO_STATE.categories || []).find(c => String(c.id) === String(catId));
        switchPromoModule('upload');
        if (cat) {
            const catSel = document.getElementById('pup-cat');
            if (catSel) catSel.value = String(cat.id);
            const secSel = document.getElementById('pup-section');
            if (secSel) secSel.value = 'produksi';
            const campEl = document.getElementById('pup-campaign');
            if (campEl) campEl.value = cat.name;
            const matchFolder = (PROMO_STATE.folders || []).find(f => (f.name || '').toLowerCase() === (cat.name || '').toLowerCase());
            const folSel = document.getElementById('pup-folder');
            if (folSel && matchFolder) folSel.value = String(matchFolder.id);

            const banner = document.getElementById('promo-upload-pkg-banner');
            const bannerName = document.getElementById('promo-upload-pkg-name');
            if (banner && bannerName) {
                bannerName.textContent = cat.name;
                banner.classList.remove('d-none');
                banner.classList.add('d-flex');
            }
        }
    }

    function clearPromoUploadPackageBanner() {
        const banner = document.getElementById('promo-upload-pkg-banner');
        if (banner) {
            banner.classList.add('d-none');
            banner.classList.remove('d-flex');
        }
    }

    const PROMO_FALLBACK_THUMB = 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?q=80&w=600&auto=format&fit=crop';

    function isPromoImageArchive(a) {
        if (!a) return false;
        if (a.is_image_media) return true;
        if (/^image\//i.test(a.mime_type || '')) return true;
        const fmt = String(a.file_format || '').toUpperCase();
        if (['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'BMP', 'SVG'].includes(fmt)) return true;
        return /\.(jpe?g|png|gif|webp|bmp|svg)(\?.*)?$/i.test(a.media_url || a.original_filename || '');
    }

    function getPromoThumbUrl(a) {
        if (!a) return '';
        if (a.thumbnail_url) return a.thumbnail_url;
        if (isPromoImageArchive(a) && a.media_url) return a.media_url;
        return '';
    }

    function buildPromoCard(a) {
        const icon = a.media_type === 'video' ? 'fa-play-circle text-danger'
            : a.media_type === 'audio' ? 'fa-volume-high text-primary'
            : a.media_type === 'desain' ? 'fa-palette text-danger'
            : a.media_type === 'foto' ? 'fa-image text-success'
            : 'fa-file-pdf text-warning';
        const thumb = getPromoThumbUrl(a) || PROMO_FALLBACK_THUMB;
        const badgeCls = a.status === 'tayang_aktif' ? 'text-bg-danger' : a.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success';
        return `
            <div class="col-sm-6 col-xl-4">
                <div class="card border shadow-sm h-100 overflow-hidden" style="cursor:pointer;" onclick="openPromoDetail(${a.id})">
                    <div class="position-relative">
                        <img src="${esc(thumb)}" onerror="this.onerror=null;this.src='${PROMO_FALLBACK_THUMB}';" class="w-100 promo-thumb" alt="${esc(a.title)}">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 font-monospace">${esc(a.archive_number)}</span>
                        <span class="badge ${badgeCls} position-absolute top-0 end-0 m-2">${esc(a.status_label)}</span>
                        <span class="badge bg-navy position-absolute bottom-0 end-0 m-2">${esc(a.file_format)} • ${esc(a.media_duration || '-')}</span>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge text-bg-light border text-navy" style="font-size:10px;"><i class="fas ${icon} me-1"></i>${esc(a.media_type_label)}</span>
                            <small class="text-muted" style="font-size:10px;">${esc(a.distribution_channel)}</small>
                        </div>
                        <h6 class="fw-bold text-navy mb-1" style="font-size:13.5px;">${esc(a.title)}</h6>
                        <div class="text-danger fw-semibold mb-1" style="font-size:11px;"><i class="fas fa-bullhorn me-1"></i>${esc(a.campaign_name)}</div>
                        <p class="text-muted small mb-2" style="font-size:11.5px;">${esc((a.description || '').slice(0, 95))}...</p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-1" style="font-size:11px;">
                            <span class="text-secondary text-truncate">${esc(a.creative_team)}</span>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                ${hasPromoPerm('upload_archive') ? `<button type="button" onclick="event.stopPropagation(); openPromoMetadataModal(${a.id})" class="badge text-bg-light border text-navy" title="Edit Arsip Promo"><i class="fas fa-pen"></i></button>` : ''}
                                <span class="fw-bold text-danger">Pratinjau &amp; Detail <i class="fas fa-angle-right"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function openPromoDetail(id) {
        const a = (PROMO_STATE.archives || []).find(item => item.id === id);
        if (!a) return;
        document.getElementById('pdet-number').textContent = a.archive_number;
        document.getElementById('pdet-status').textContent = a.status_label;
        document.getElementById('pdet-title').textContent = a.title;
        document.getElementById('pdet-desc').textContent = a.description || '-';

        const kws = (a.keywords || '').split(',').map(s => s.trim()).filter(Boolean);
        document.getElementById('pdet-keywords').innerHTML = kws.length ? kws.map(k => `<span class="badge text-bg-secondary">#${esc(k)}</span>`).join('') : '-';

        const player = document.getElementById('pdet-player');
        const extLink = a.external_media_url || a.google_drive_url || '';
        const primaryUrl = a.media_url || extLink;
        const thumbUrl = getPromoThumbUrl(a);
        const isImage = isPromoImageArchive(a);
        const isDriveUrl = /drive\.google\.com/i.test(primaryUrl);
        const driveFileMatch = primaryUrl.match(/drive\.google\.com\/file\/d\/([^\/?#]+)/i);
        const ytMatch = primaryUrl.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/shorts\/)([A-Za-z0-9_-]{6,})/i);

        if (a.is_private_file && isImage && a.media_url) {
            player.innerHTML = `<img src="${esc(a.media_url)}" class="img-fluid w-100" style="max-height:360px; object-fit:contain;" alt="${esc(a.title)}">`;
        } else if (ytMatch) {
            player.innerHTML = `<iframe src="https://www.youtube.com/embed/${esc(ytMatch[1])}" class="w-100 border-0" style="height:340px;" allowfullscreen></iframe>`;
        } else if (driveFileMatch) {
            player.innerHTML = `<iframe src="https://drive.google.com/file/d/${esc(driveFileMatch[1])}/preview" class="w-100 border-0" style="height:340px;" allow="autoplay"></iframe>`;
        } else if (isDriveUrl && thumbUrl) {
            player.innerHTML = `
                <div class="w-100 text-center">
                    <img src="${esc(thumbUrl)}" class="img-fluid w-100" style="max-height:310px; object-fit:contain;" alt="${esc(a.title)}">
                    <div class="p-2 bg-black bg-opacity-75 d-flex justify-content-center"><a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Google Drive</a></div>
                </div>`;
        } else if (a.media_type === 'video' && primaryUrl && !isImage && !isDriveUrl) {
            player.innerHTML = `<video controls playsinline class="w-100" style="max-height:360px;" poster="${esc(thumbUrl)}"><source src="${esc(primaryUrl)}" type="${esc(a.mime_type || 'video/mp4')}"></video>`;
        } else if (a.media_type === 'audio' && primaryUrl && !isDriveUrl) {
            player.innerHTML = `<div class="p-4 text-center w-100"><i class="fas fa-waveform-lines fa-3x text-danger mb-3"></i><div class="fw-bold mb-1">${esc(a.original_filename || a.title)}</div><div class="small text-white-50 mb-3">HTML5 Audio Player • Spot ${esc(a.media_duration || '-')}</div><audio controls class="w-100"><source src="${esc(primaryUrl)}" type="${esc(a.mime_type || 'audio/mpeg')}"></audio></div>`;
        } else if ((a.media_type === 'foto' || a.media_type === 'desain' || isImage) && (primaryUrl || thumbUrl)) {
            player.innerHTML = `<img src="${esc(isImage ? (a.media_url || thumbUrl) : (thumbUrl || primaryUrl))}" class="img-fluid w-100" style="max-height:360px; object-fit:contain;" alt="${esc(a.title)}">`;
        } else if (thumbUrl) {
            player.innerHTML = `
                <div class="w-100 text-center">
                    <img src="${esc(thumbUrl)}" class="img-fluid w-100" style="max-height:310px; object-fit:contain;" alt="${esc(a.title)}">
                    ${primaryUrl ? `<div class="p-2 bg-black bg-opacity-75"><a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka / Unduh Media</a></div>` : ''}
                </div>`;
        } else {
            player.innerHTML = `<div class="p-4 text-center"><i class="fas fa-file-lines fa-3x text-warning mb-2"></i><div class="fw-bold">${esc(a.original_filename || a.title)}</div><div class="small text-white-50 mb-3">${esc(a.file_format)} • ${fmtBytes(a.file_size)}</div>${primaryUrl ? `<a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red">Buka / Unduh Dokumen</a>` : ''}</div>`;
        }

        const rows = [
            ['Nomor Arsip', esc(a.archive_number)],
            ['Kode Klasifikasi', `<span class="font-monospace fw-bold">${esc(a.classification_code || 'PM.01')}</span>`],
            ['Kategori Promo', esc(a.category_name)],
            ['Kampanye Promosi', esc(a.campaign_name)],
            ['Kanal Distribusi', esc(a.distribution_channel)],
            ['Tanggal Produksi', esc(a.production_date || '-')],
            ['Periode Tayang', esc(`${a.broadcast_start_date || '-'} s/d ${a.broadcast_end_date || '-'}`)],
            ['Tim Kreatif / Produser', esc(`${a.creative_team} • ${a.producer_name}`)],
            ['Penanggung Jawab', esc(a.responsible_person || a.producer_name || '-')],
            ['Editor / Kamerawan / Desainer', esc(`${a.editor_name || '-'} / ${a.cameraman_name || '-'} / ${a.designer_name || '-'}`)],
            ['Lokasi / Mitra', esc(`${a.production_location || '-'} • ${a.client_partner || '-'}`)],
            ['Format / Resolusi / Durasi', esc(`${a.file_format} • ${a.resolution || '1920 × 1080'} • ${a.media_duration || '-'} (${fmtBytes(a.file_size)})`)],
            ['Klasifikasi Keamanan', `<span class="badge ${a.security_classification === 'biasa' ? 'text-bg-success' : 'text-bg-danger'}">${esc(a.security_classification_label || 'Biasa / Terbuka')}</span>`],
            ['Retensi JRA (Aktif/Inaktif)', `${esc(a.active_retention_years ?? 1)} thn / ${esc(a.inactive_retention_years ?? 2)} thn (s/d ${esc(a.retention_until || '-')}) <span class="badge text-bg-${esc(a.retention_badge || 'success')} ms-1">${esc(a.retention_phase_label || 'Retensi Aktif')}</span>`],
            ['Nasib Akhir Arsip', `<span class="badge text-bg-secondary">${esc(a.final_disposition_label || 'Musnah')}</span>`],
            ['Hak Cipta / Lisensi', esc(a.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku')],
            ['Integritas SHA-256', a.file_checksum ? `<span class="font-monospace text-success" title="${esc(a.file_checksum)}">${esc(a.file_checksum_short)}</span>${a.checksum_verified_at ? ' <small class="text-muted">(' + esc(a.checksum_verified_at) + ')</small>' : ''}` : '<span class="text-muted">Tautan eksternal / belum dihitung</span>'],
            ['Catatan & Folder', esc(`${a.notes || '-'} (${a.folder_path})`)],
        ];
        document.getElementById('pdet-meta').innerHTML = rows.map(r => `<tr><th class="text-navy" style="width:42%;">${esc(r[0])}</th><td>${r[1]}</td></tr>`).join('');

        const auditBox = document.getElementById('pdet-integrity-audit-box');
        if (auditBox) {
            const itemLogs = (PROMO_STATE.logs || []).filter(l => l.target_label === a.archive_number).slice(0, 6);
            auditBox.classList.remove('d-none');
            auditBox.innerHTML = `
                <div class="p-2.5 bg-light rounded border small">
                    <div class="fw-bold text-navy mb-1"><i class="fas fa-shield-halved text-danger me-1"></i> Jejak Audit Arsip (${itemLogs.length})</div>
                    ${itemLogs.length ? itemLogs.map(l => `<div class="border-top pt-1 mt-1" style="font-size:11px;"><span class="font-monospace text-muted">${esc(l.created_at)}</span> • <strong>${esc(l.user_name)}</strong> <span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span> — ${esc(l.details)}</div>`).join('') : '<div class="text-muted" style="font-size:11px;">Belum ada riwayat akses spesifik untuk arsip ini.</div>'}
                </div>
            `;
        }

        let btns = '';
        if (a.google_drive_url) btns += `<a href="${esc(a.google_drive_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning text-dark fw-semibold"><i class="fab fa-google-drive me-1"></i> Google Drive</a>`;
        if (a.media_url) btns += `<a href="${esc(a.media_url)}?download=1" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy"><i class="fas fa-download me-1"></i> Unduh Media</a>`;
        btns += `<button type="button" onclick="verifyPromoArchiveIntegrity(${a.id})" class="btn btn-sm btn-outline-success"><i class="fas fa-fingerprint me-1"></i> Verifikasi SHA-256</button>`;
        if (hasPromoPerm('upload_archive')) btns += `<button onclick="bootstrap.Modal.getInstance(document.getElementById('modalPromoDetail'))?.hide(); openPromoMetadataModal(${a.id});" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen me-1"></i> Edit Metadata</button>`;
        if (hasPromoPerm('delete_archive') || (PROMO_STATE.user && PROMO_STATE.user.id === a.uploaded_by)) {
            btns += `<button onclick="deletePromoArchive(${a.id})" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i> Hapus</button>`;
        }
        document.getElementById('pdet-actions').innerHTML = btns;

        const m = document.getElementById('modalPromoDetail');
        m.addEventListener('hidden.bs.modal', () => { document.getElementById('pdet-player').innerHTML = ''; }, { once: true });
        bootstrap.Modal.getOrCreateInstance(m).show();
    }

    function renderPromoCategories() {
        const can = hasPromoPerm('manage_categories');
        document.getElementById('prm-categories-tbody').innerHTML = (PROMO_STATE.categories || []).map(c => `
            <tr>
                <td><span class="badge me-2" style="background:${esc(c.color)};">&nbsp;</span><strong>${esc(c.name)}</strong></td>
                <td class="text-muted">${esc(c.description || '-')}</td>
                <td class="text-center"><span class="badge text-bg-light border">${c.archives_count} arsip</span></td>
                <td class="text-end">${can ? `<button onclick="deletePromoCategory(${c.id})" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>` : '-'}</td>
            </tr>
        `).join('');
    }

    let PROMO_ACTIVE_PAKET_FOLDER = null;
    let PROMO_BUKTI_ACTIVE_FOLDER = 'all';

    function formatPromoPaketFolder(name) {
        const clean = String(name || 'Umum Promo').trim();
        return /^paket\s+/i.test(clean) ? clean : `Paket ${clean}`;
    }

    function renderPromoFolders() {
        const allArchives = PROMO_STATE.archives || [];
        const cats = [...(PROMO_STATE.categories || [])].sort((a, b) => String(a.name || '').localeCompare(String(b.name || ''), 'id', { numeric: true, sensitivity: 'base' }));
        const folders = PROMO_STATE.folders || [];
        const isAll = PROMO_ACTIVE_FOLDER === null && PROMO_ACTIVE_PAKET_FOLDER === null;
        let html = `<button onclick="selectPromoFolder(null)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${isAll ? 'active bg-navy border-navy' : ''}"><span><i class="fas fa-folder-open me-2 text-warning"></i>Semua Folder Paket Promo</span><span class="badge text-bg-light text-dark">${allArchives.length}</span></button>`;
        if (cats.length) {
            html += `<div class="list-group-item bg-light text-uppercase fw-bold text-muted py-1" style="font-size:10px;">Folder Berdasarkan Nama Paket</div>`;
            html += cats.map(c => {
                const cnt = allArchives.filter(a => String(a.promo_category_id) === String(c.id) || (a.category_name || '').toLowerCase() === (c.name || '').toLowerCase()).length;
                const active = PROMO_ACTIVE_PAKET_FOLDER === c.name;
                return `<button type="button" data-paket="${esc(c.name)}" onclick="selectPromoPaketFolder(this.dataset.paket)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${active ? 'active bg-navy border-navy' : ''}"><span class="text-truncate"><i class="fas fa-folder${active ? '-open' : ''} text-warning me-2"></i>${esc(formatPromoPaketFolder(c.name))}</span><span class="badge text-bg-light text-dark">${cnt}</span></button>`;
            }).join('');
        }
        const catNames = new Set(cats.flatMap(c => [String(c.name || '').toLowerCase(), formatPromoPaketFolder(c.name).toLowerCase()]));
        const extra = folders.filter(f => !catNames.has(String(f.name || '').toLowerCase()));
        if (extra.length) {
            html += `<div class="list-group-item bg-light text-uppercase fw-bold text-muted py-1" style="font-size:10px;">Folder Penyimpanan Lainnya</div>`;
            html += extra.map(f => `<button onclick="selectPromoFolder(${f.id})" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${PROMO_ACTIVE_FOLDER === f.id ? 'active bg-navy border-navy' : ''}"><span class="text-truncate"><i class="fas fa-folder text-warning me-2"></i>${esc(cleanPromoFolderName(f.name))}</span><span class="badge text-bg-light text-dark">${f.archives_count}</span></button>`).join('');
        }
        document.getElementById('prm-folder-tree').innerHTML = html;

        let list = allArchives;
        let titleText = 'Semua Folder Paket Promo';
        let pathText = `/promo/${new Date().getFullYear()}`;
        if (PROMO_ACTIVE_PAKET_FOLDER !== null) {
            const mc = cats.find(c => c.name === PROMO_ACTIVE_PAKET_FOLDER);
            titleText = formatPromoPaketFolder(PROMO_ACTIVE_PAKET_FOLDER);
            pathText = `/promo/${new Date().getFullYear()}/${PROMO_ACTIVE_PAKET_FOLDER.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`;
            list = allArchives.filter(a => (mc && String(a.promo_category_id) === String(mc.id)) || String(a.category_name || '').toLowerCase() === PROMO_ACTIVE_PAKET_FOLDER.toLowerCase());
        } else if (PROMO_ACTIVE_FOLDER !== null) {
            const active = folders.find(f => f.id === PROMO_ACTIVE_FOLDER);
            titleText = active ? cleanPromoFolderName(active.name) : 'Folder Arsip Promo';
            pathText = active ? realtimePromoFolderPath(active.path) : `/promo/${new Date().getFullYear()}`;
            list = allArchives.filter(a => a.promo_folder_id === PROMO_ACTIVE_FOLDER);
        }
        list = [...list].sort((x, y) => String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        document.getElementById('prm-folder-title').innerHTML = `<i class="fas fa-folder-open text-warning me-2"></i>${esc(titleText)}`;
        document.getElementById('prm-folder-path').textContent = pathText;
        document.getElementById('prm-folder-count').textContent = `${list.length} berkas`;
        document.getElementById('prm-folder-grid').innerHTML = list.length ? list.map(a => buildPromoCard(a)).join('') : `<div class="col-12 text-center py-4 text-muted small">Folder ini masih kosong.</div>`;
    }
    function selectPromoFolder(id) { PROMO_ACTIVE_PAKET_FOLDER = null; PROMO_ACTIVE_FOLDER = id; renderPromoFolders(); }
    function selectPromoPaketFolder(name) { PROMO_ACTIVE_FOLDER = null; PROMO_ACTIVE_PAKET_FOLDER = name; renderPromoFolders(); }

    function renderPromoSearch() {
        const q = (document.getElementById('psearch-q')?.value || '').trim().toLowerCase();
        const media = document.getElementById('psearch-media')?.value || 'all';
        const cat = document.getElementById('psearch-cat')?.value || 'all';
        const ch = document.getElementById('psearch-channel')?.value || 'all';
        const st = document.getElementById('psearch-status')?.value || 'all';

        let list = PROMO_STATE.archives || [];
        if (media !== 'all') list = list.filter(a => a.media_type === media);
        if (cat !== 'all') list = list.filter(a => String(a.promo_category_id) === String(cat));
        if (ch !== 'all') list = list.filter(a => a.distribution_channel === ch);
        if (st !== 'all') list = list.filter(a => a.status === st);
        if (q) list = list.filter(a => (a.archive_number + ' ' + a.title + ' ' + a.campaign_name + ' ' + (a.client_partner || '') + ' ' + (a.keywords || '')).toLowerCase().includes(q));

        document.getElementById('psearch-count').textContent = `${list.length} arsip`;
        document.getElementById('psearch-tbody').innerHTML = list.length ? list.map(a => `
            <tr>
                <td><div class="font-monospace fw-bold text-danger" style="font-size:11px;">${esc(a.archive_number)}</div><div class="fw-bold text-navy">${esc(a.title)}</div></td>
                <td><div>${esc(a.media_type_label)} (${esc(a.file_format)})</div><small class="text-muted">${esc(a.section_label)}</small></td>
                <td><div class="fw-semibold" style="font-size:11px;">${esc(a.campaign_name)}</div><small class="text-muted">${esc(a.distribution_channel)}</small></td>
                <td class="font-monospace" style="font-size:11px;">${esc(a.broadcast_start_date || '-')} s/d ${esc(a.broadcast_end_date || '-')}</td>
                <td style="font-size:11px;"><div>${esc(a.creative_team)}</div><small class="text-muted">${esc(a.producer_name)}</small></td>
                <td><span class="badge ${a.status === 'tayang_aktif' ? 'text-bg-danger' : a.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success'}">${esc(a.status_label)}</span></td>
                <td class="text-end text-nowrap">
                    ${hasPromoPerm('upload_archive') ? `<button type="button" onclick="openPromoMetadataModal(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Arsip Promo"><i class="fas fa-pen"></i></button>` : ''}
                    <button onclick="openPromoDetail(${a.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-play me-1"></i> Detail</button>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ditemukan materi promosi yang cocok.</td></tr>`;
    }

    function renderPromoLoans() {
        const can = hasPromoPerm('manage_loans');
        document.getElementById('prm-loans-tbody').innerHTML = (PROMO_STATE.loans || []).length ? PROMO_STATE.loans.map(l => `
            <tr>
                <td><div class="font-monospace fw-bold text-navy">${esc(l.loan_code)}</div><small class="text-muted">${esc(l.archive_number)} — ${esc(l.archive_title)}</small></td>
                <td><div class="fw-semibold">${esc(l.borrower_name)}</div><small class="text-muted">${esc(l.borrower_unit)}</small></td>
                <td class="font-monospace" style="font-size:11px;"><div>${esc(l.borrowed_at)}</div><div class="text-danger">Batas: ${esc(l.due_date)}</div></td>
                <td><span class="badge ${l.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success'} text-uppercase">${esc(l.status)}</span></td>
                <td class="text-end">
                    ${l.status === 'dipinjam' && can ? `<button onclick="openPromoReturn(${l.id}, '${esc(l.loan_code)}', '${esc(l.archive_title)}')" class="btn btn-sm btn-success fw-bold">Kembali</button>` : `<small class="text-muted">${l.returned_at || '-'}</small>`}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada catatan sirkulasi materi promo.</td></tr>`;
    }
    function openPromoReturn(id, code, title) {
        document.getElementById('pret-id').value = id;
        document.getElementById('pret-info').textContent = `${code} — ${title}`;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPromoReturn')).show();
    }

    function renderPromoBuktiFolders(activePkgId) {
        const container = document.getElementById('promo-bukti-folders');
        if (!container) return;
        const cats = PROMO_STATE.categories || [];
        const allArchives = PROMO_STATE.archives || [];
        const isAll = !activePkgId || activePkgId === 'all';
        const activeCat = !isAll ? cats.find(c => String(c.id) === String(activePkgId)) : null;

        const pathEl = document.getElementById('promo-bukti-folder-path');
        if (pathEl) pathEl.textContent = activeCat ? `/Bukti Tayang/${activeCat.name}` : '/Bukti Tayang/Semua Paket';

        const actEl = document.getElementById('promo-bukti-folder-action');
        if (actEl) {
            actEl.innerHTML = activeCat && hasPromoPerm('upload_archive')
                ? `<button type="button" onclick="openPromoUploadForPackage(${activeCat.id})" class="btn btn-sm btn-success fw-bold"><i class="fas fa-plus me-1"></i> Upload ke ${esc(activeCat.name)}</button>`
                : `<small class="text-muted">Folder otomatis sinkron dari menu Tambah Paket</small>`;
        }

        const allCard = `
            <div class="col-6 col-md-4 col-xl-3">
                <button type="button" onclick="selectPromoBuktiFolder('all')" class="btn btn-sm w-100 text-start p-2 border rounded-3 d-flex align-items-center gap-2 ${isAll ? 'bg-navy text-white border-navy shadow-sm' : 'bg-white text-navy'}">
                    <span class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;background:rgba(25,135,84,0.14);"><i class="fas fa-folder-open text-success"></i></span>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-truncate" style="font-size:12px;">Semua Paket</div>
                        <div class="${isAll ? 'text-white-50' : 'text-muted'}" style="font-size:10.5px;">${allArchives.length} bukti tayang</div>
                    </div>
                </button>
            </div>
        `;

        const catCards = cats.map(c => {
            const count = allArchives.filter(a => String(a.promo_category_id || '') === String(c.id)).length;
            const isActive = String(activePkgId) === String(c.id);
            const col = c.color || '#0b3b75';
            return `
                <div class="col-6 col-md-4 col-xl-3">
                    <button type="button" onclick="selectPromoBuktiFolder(${c.id})" class="btn btn-sm w-100 text-start p-2 border rounded-3 d-flex align-items-center gap-2 ${isActive ? 'bg-navy text-white border-navy shadow-sm' : 'bg-white text-navy'}">
                        <span class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;background:${esc(col)}22;"><i class="fas ${isActive ? 'fa-folder-open' : 'fa-folder'}" style="color:${esc(col)};"></i></span>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-truncate" style="font-size:12px;" title="${esc(c.name)}">${esc(c.name)}</div>
                            <div class="${isActive ? 'text-white-50' : 'text-muted'}" style="font-size:10.5px;">${count} bukti tayang</div>
                        </div>
                    </button>
                </div>
            `;
        }).join('');

        container.innerHTML = allCard + catCards;
    }

    function selectPromoBuktiFolder(catId) {
        const sel = document.getElementById('promo-bukti-package');
        if (sel) sel.value = String(catId);
        renderPromoBuktiTayang();
    }

    function renderPromoBuktiTayang() {
        const q = (document.getElementById('promo-bukti-search')?.value || '').trim().toLowerCase();
        const yr = document.getElementById('promo-bukti-year')?.value || 'all';
        const pkgId = document.getElementById('promo-bukti-package')?.value || 'all';
        let list = PROMO_STATE.archives || [];

        renderPromoBuktiFolders(pkgId);

        if (pkgId !== 'all') {
            list = list.filter(a => String(a.promo_category_id || '') === String(pkgId));
        }
        if (yr !== 'all') {
            list = list.filter(a => {
                const yStart = String(a.broadcast_start_date || '').slice(0, 4);
                const yEnd = String(a.broadcast_end_date || '').slice(0, 4);
                const yProd = String(a.production_date || '').slice(0, 4);
                return yStart === yr || yEnd === yr || yProd === yr;
            });
        }
        if (q) {
            list = list.filter(a => (
                (a.archive_number || '') + ' ' +
                (a.title || '') + ' ' +
                (a.category_name || '') + ' ' +
                (a.campaign_name || '') + ' ' +
                (a.distribution_channel || '') + ' ' +
                (a.producer_name || '') + ' ' +
                (a.creative_team || '')
            ).toLowerCase().includes(q));
        }

        const tbody = document.getElementById('promo-bukti-tbody');
        if (!tbody) return;

        tbody.innerHTML = list.length ? list.map(a => {
            const stCls = a.status === 'tayang_aktif' ? 'text-bg-success'
                : a.status === 'dipinjam' ? 'text-bg-warning'
                : a.status === 'arsip_final' ? 'text-bg-primary'
                : 'text-bg-secondary';
            const gdriveUrl = a.google_drive_url || a.external_media_url || '';
            const catBadge = a.category_name
                ? `<span class="badge text-bg-light border ms-1" style="font-size:10px;"><span class="d-inline-block rounded-1 me-1" style="width:7px;height:7px;background:${esc(a.category_color || '#0b3b75')};"></span>${esc(a.category_name)}</span>`
                : '';
            return `
                <tr>
                    <td class="font-monospace fw-bold text-danger">${esc(a.archive_number)}</td>
                    <td>
                        <div class="fw-bold text-navy">${esc(a.title)}${catBadge}</div>
                        <small class="text-muted">${esc(a.campaign_name || '-')}</small>
                    </td>
                    <td><span class="badge bg-navy-subtle text-navy">${esc(a.distribution_channel || '-')}</span></td>
                    <td class="font-monospace" style="font-size:11px;">
                        <div>${esc(a.broadcast_start_date || a.production_date || '-')}</div>
                        ${a.broadcast_end_date ? `<div class="text-muted">s/d ${esc(a.broadcast_end_date)}</div>` : ''}
                    </td>
                    <td>
                        <div class="fw-semibold">${esc(a.producer_name || '-')}</div>
                        <small class="text-muted">${esc(a.creative_team || '-')}</small>
                    </td>
                    <td>
                        <div>${esc(a.media_duration || '-')}</div>
                        <small class="text-muted">${esc(a.file_format || '-')}</small>
                    </td>
                    <td><span class="badge ${stCls}">${esc(a.status_label || a.status)}</span></td>
                    <td class="text-end text-nowrap">
                        ${gdriveUrl ? `<a href="${esc(gdriveUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger me-1" title="Buka Tautan Bukti Tayang"><i class="fas fa-external-link-alt"></i></a>` : ''}
                        <button onclick="openPromoDetail(${a.id})" class="btn btn-sm btn-tvri-navy" title="Lihat Detail &amp; Putar"><i class="fas fa-eye"></i></button>
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data bukti tayang promo pada folder paket ini.</td></tr>`;
    }

    function renderPromoReport() {
        const m = document.getElementById('prep-media')?.value || 'all';
        const s = document.getElementById('prep-section')?.value || 'all';
        let list = PROMO_STATE.archives || [];
        if (m !== 'all') list = list.filter(a => a.media_type === m);
        if (s !== 'all') list = list.filter(a => a.archive_section === s);
        document.getElementById('prep-count').textContent = `${list.length} Arsip`;
        document.getElementById('prep-tbody').innerHTML = list.length ? list.map(a => {
            const canDel = hasPromoPerm('delete_archive') || (PROMO_STATE.user && PROMO_STATE.user.id === a.uploaded_by);
            return `
            <tr>
                <td class="font-monospace fw-bold">${esc(a.archive_number)}</td>
                <td class="fw-semibold">${esc(a.title)}</td>
                <td>${esc(a.campaign_name)}</td>
                <td>${esc(a.media_type_label)} (${esc(a.file_format)})</td>
                <td>${esc(a.distribution_channel)}</td>
                <td class="font-monospace">${esc(a.broadcast_start_date || '-')} - ${esc(a.broadcast_end_date || '-')}</td>
                <td>${esc(a.status_label)}</td>
                <td class="text-center text-nowrap">
                    ${hasPromoPerm('upload_archive') ? `<button type="button" onclick="openPromoMetadataModal(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Arsip"><i class="fas fa-pen"></i></button>` : ''}
                    ${canDel ? `<button type="button" onclick="deletePromoArchive(${a.id})" class="btn btn-sm btn-danger" title="Hapus Arsip"><i class="fas fa-trash me-1"></i>Delete</button>` : `<span class="text-muted small">-</span>`}
                </td>
            </tr>
        `;
        }).join('') : `<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data arsip promo.</td></tr>`;
    }
    function openPromoPdfReport() {
        const m = document.getElementById('prep-media')?.value || 'all';
        const s = document.getElementById('prep-section')?.value || 'all';
        window.open(`${PROMO_ROUTES.reportPdf}?media_type=${encodeURIComponent(m)}&section=${encodeURIComponent(s)}`, '_blank');
    }

    function renderPromoMetadata() {
        const list = PROMO_STATE.archives || [];
        const a = PROMO_STATE.analytics || {};
        const totalEl = document.getElementById('pmeta-total-count');
        const sizeEl = document.getElementById('pmeta-total-size');
        if (totalEl) totalEl.textContent = `${list.length} Arsip`;
        if (sizeEl) sizeEl.textContent = fmtBytes(a.total_storage_bytes ?? 0);

        const q = (document.getElementById('pmeta-search')?.value || '').trim().toLowerCase();
        const filtered = q
            ? list.filter(item => (item.archive_number + ' ' + item.title + ' ' + item.campaign_name + ' ' + item.file_format + ' ' + (item.keywords || '')).toLowerCase().includes(q))
            : list;

        const canEdit = hasPromoPerm('upload_archive');
        const tbody = document.getElementById('pmeta-tbody');
        if (!tbody) return;
        tbody.innerHTML = filtered.length ? filtered.map(item => {
            const gdriveUrl = item.google_drive_url || 'https://drive.google.com/drive/folders/18Lv9eS9sqv17MATuiwZchftBy_E4tzP_';
            return `
            <tr>
                <td class="font-monospace fw-bold text-danger">${esc(item.archive_number)}</td>
                <td>
                    <div class="fw-bold text-navy">${esc(item.title)}</div>
                    <small class="text-muted">${esc(item.campaign_name)} • ${esc(item.distribution_channel)}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">
                    <div>${esc(item.file_format)} • ${esc(item.resolution || '1920 × 1080')}</div>
                    <small class="text-muted">${esc(item.media_duration || '-')} • ${fmtBytes(item.file_size)}</small>
                    <div class="mt-1"><span class="badge ${item.security_classification === 'biasa' ? 'text-bg-success' : 'text-bg-danger'}" style="font-size:9px;">${esc(item.security_classification_label || 'Biasa')}</span> <span class="badge text-bg-${esc(item.retention_badge || 'secondary')}" style="font-size:9px;">${esc(item.final_disposition_label || 'Musnah')}</span></div>
                </td>
                <td style="font-size:11px;">
                    <div>${esc(item.creative_team)}</div>
                    <small class="text-muted">${esc(item.producer_name)}${item.production_location ? ' • ' + esc(item.production_location) : ''}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">${esc(item.broadcast_start_date || '-')} s/d ${esc(item.broadcast_end_date || '-')}</td>
                <td class="text-end text-nowrap">
                    <a href="${esc(gdriveUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-warning text-dark me-1" title="Buka Tautan Google Drive"><i class="fab fa-google-drive"></i></a>
                    ${canEdit ? `<button onclick="openPromoMetadataModal(${item.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Metadata"><i class="fas fa-pen"></i></button>` : ''}
                    ${(hasPromoPerm('delete_archive') || (PROMO_STATE.user && PROMO_STATE.user.id === item.uploaded_by)) ? `<button onclick="deletePromoArchive(${item.id})" class="btn btn-sm btn-outline-danger me-1" title="Delete Arsip"><i class="fas fa-trash"></i></button>` : ''}
                    <button onclick="openPromoDetail(${item.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-circle-info me-1"></i> Detail</button>
                </td>
            </tr>
        `;
        }).join('') : `<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ditemukan data metadata yang cocok.</td></tr>`;
    }

    function openPromoMetadataModal(id = null) {
        const form = document.getElementById('form-promo-metadata');
        form.reset();
        document.getElementById('pm-id').value = '';
        const today = new Date().toISOString().slice(0, 10);
        document.getElementById('pm-prod-date').value = today;
        document.getElementById('pm-resolution').value = '1920 × 1080';
        document.getElementById('pm-format').value = 'MP4';
        document.getElementById('pm-channel').value = 'TVRI Maluku';
        document.getElementById('pm-status').value = 'tayang_aktif';
        if (PROMO_STATE.user) {
            document.getElementById('pm-producer').value = PROMO_STATE.user.name;
        }

        if (id) {
            const item = (PROMO_STATE.archives || []).find(a => a.id === id);
            if (!item) return;
            document.getElementById('pmeta-modal-title').textContent = `EDIT METADATA MATERI PROMOSI — ${item.archive_number}`;
            document.getElementById('pm-id').value = item.id;
            document.getElementById('pm-archive-number').value = item.archive_number || '';
            document.getElementById('pm-media-type').value = item.media_type || 'video';
            document.getElementById('pm-category-id').value = item.promo_category_id || '';
            document.getElementById('pm-title').value = item.title || '';
            document.getElementById('pm-campaign').value = item.campaign_name || '';
            document.getElementById('pm-description').value = item.description || '';
            document.getElementById('pm-format').value = item.file_format || 'MP4';
            document.getElementById('pm-duration').value = item.media_duration || '';
            document.getElementById('pm-file-size').value = item.file_size ? fmtBytes(item.file_size) : '';
            document.getElementById('pm-resolution').value = item.resolution || '1920 × 1080';
            document.getElementById('pm-producer').value = item.producer_name || '';
            document.getElementById('pm-creative-team').value = item.creative_team || '';
            document.getElementById('pm-cameraman').value = item.cameraman_name || '';
            document.getElementById('pm-editor').value = item.editor_name || '';
            document.getElementById('pm-designer').value = item.designer_name || '';
            document.getElementById('pm-location').value = item.production_location || '';
            document.getElementById('pm-prod-date').value = item.production_date || '';
            document.getElementById('pm-channel').value = item.distribution_channel || 'TVRI Maluku';
            document.getElementById('pm-start-date').value = item.broadcast_start_date || '';
            document.getElementById('pm-end-date').value = item.broadcast_end_date || '';
            document.getElementById('pm-gdrive-url').value = item.google_drive_url || '';
            document.getElementById('pm-preview-url').value = item.external_media_url || '';
            document.getElementById('pm-keywords').value = item.keywords || '';
            document.getElementById('pm-status').value = item.status || 'tayang_aktif';
            document.getElementById('pm-classification-code').value = item.classification_code || '';
            document.getElementById('pm-security-class').value = item.security_classification || 'biasa';
            document.getElementById('pm-final-disposition').value = item.final_disposition || 'musnah';
            document.getElementById('pm-retention-active').value = item.active_retention_years ?? 1;
            document.getElementById('pm-retention-inactive').value = item.inactive_retention_years ?? 2;
            document.getElementById('pm-copyright').value = item.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku';
            document.getElementById('pm-responsible').value = item.responsible_person || '';
            document.getElementById('pm-notes').value = item.notes || '';
        } else {
            document.getElementById('pmeta-modal-title').textContent = 'INPUT METADATA MATERI PROMOSI';
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPromoMetadataInput')).show();
    }

    async function handleSavePromoMetadata(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-pm-save');
        btn.disabled = true;

        const id = document.getElementById('pm-id').value;
        const mediaType = document.getElementById('pm-media-type').value;
        const sectionMap = { video: 'video', audio: 'audio', foto: 'foto', desain: 'desain', dokumen: 'produksi' };

        const payload = {
            archive_number: document.getElementById('pm-archive-number').value.trim() || null,
            media_type: mediaType,
            archive_section: sectionMap[mediaType] || 'video',
            promo_category_id: document.getElementById('pm-category-id').value || null,
            title: document.getElementById('pm-title').value.trim(),
            campaign_name: document.getElementById('pm-campaign').value.trim() || null,
            description: document.getElementById('pm-description').value.trim(),
            file_format: document.getElementById('pm-format').value,
            media_duration: document.getElementById('pm-duration').value.trim() || null,
            file_size_input: document.getElementById('pm-file-size').value.trim() || null,
            resolution: document.getElementById('pm-resolution').value,
            producer_name: document.getElementById('pm-producer').value.trim(),
            creative_team: document.getElementById('pm-creative-team').value.trim() || null,
            cameraman_name: document.getElementById('pm-cameraman').value.trim() || null,
            editor_name: document.getElementById('pm-editor').value.trim() || null,
            designer_name: document.getElementById('pm-designer').value.trim() || null,
            production_location: document.getElementById('pm-location').value.trim() || null,
            production_date: document.getElementById('pm-prod-date').value || null,
            distribution_channel: document.getElementById('pm-channel').value,
            broadcast_start_date: document.getElementById('pm-start-date').value || null,
            broadcast_end_date: document.getElementById('pm-end-date').value || null,
            google_drive_url: document.getElementById('pm-gdrive-url').value.trim() || null,
            external_media_url: document.getElementById('pm-preview-url').value.trim() || null,
            keywords: document.getElementById('pm-keywords').value.trim() || null,
            status: document.getElementById('pm-status').value,
            classification_code: document.getElementById('pm-classification-code')?.value.trim() || null,
            security_classification: document.getElementById('pm-security-class')?.value || 'biasa',
            final_disposition: document.getElementById('pm-final-disposition')?.value || 'musnah',
            active_retention_years: Number(document.getElementById('pm-retention-active')?.value || 1),
            inactive_retention_years: Number(document.getElementById('pm-retention-inactive')?.value || 2),
            copyright_license: document.getElementById('pm-copyright')?.value.trim() || null,
            responsible_person: document.getElementById('pm-responsible')?.value.trim() || null,
            notes: document.getElementById('pm-notes').value.trim() || null,
        };

        const url = id ? `${PROMO_ROUTES.archivesBase}/${id}` : PROMO_ROUTES.archivesStore;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan metadata materi promosi.');
            PROMO_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalPromoMetadataInput'))?.hide();
            renderAllPromo();
            notifyPromo(json.message);
        } catch (err) {
            notifyPromo(err.message, true);
        } finally {
            btn.disabled = false;
        }
    }

    function renderPromoUsers() {
        const can = hasPromoPerm('manage_users');
        document.getElementById('prm-users-denied').classList.toggle('d-none', can);
        document.getElementById('prm-users-table-wrap').classList.toggle('d-none', !can);
        if (!can) return;
        document.getElementById('prm-users-tbody').innerHTML = (PROMO_STATE.users || []).map(u => `
            <tr><td class="fw-bold text-navy">${esc(u.name)}</td><td class="font-monospace">${esc(u.username)}</td><td>${esc(u.email)}</td><td><span class="badge bg-navy">${esc(u.role_label)}</span></td></tr>
        `).join('');
    }

    // API HANDLERS
    async function handleUploadPromoArchive(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-promo-upload'); btn.disabled = true;
        const fd = new FormData();
        fd.append('title', document.getElementById('pup-title').value.trim());
        if (document.getElementById('pup-cat').value) fd.append('promo_category_id', document.getElementById('pup-cat').value);
        if (document.getElementById('pup-folder').value) fd.append('promo_folder_id', document.getElementById('pup-folder').value);
        fd.append('media_type', document.getElementById('pup-media-type').value);
        fd.append('archive_section', document.getElementById('pup-section').value);
        fd.append('status', document.getElementById('pup-status').value);
        fd.append('campaign_name', document.getElementById('pup-campaign').value.trim());
        fd.append('distribution_channel', document.getElementById('pup-channel').value);
        fd.append('production_date', document.getElementById('pup-prod-date').value);
        if (document.getElementById('pup-start-date').value) fd.append('broadcast_start_date', document.getElementById('pup-start-date').value);
        if (document.getElementById('pup-end-date').value) fd.append('broadcast_end_date', document.getElementById('pup-end-date').value);
        fd.append('producer_name', document.getElementById('pup-producer').value.trim());
        fd.append('creative_team', document.getElementById('pup-team').value.trim());
        fd.append('editor_name', document.getElementById('pup-editor').value.trim());
        fd.append('designer_name', document.getElementById('pup-designer').value.trim());
        fd.append('client_partner', document.getElementById('pup-client').value.trim());
        fd.append('media_duration', document.getElementById('pup-duration').value.trim());
        fd.append('file_format', document.getElementById('pup-format').value.trim());
        fd.append('classification_code', document.getElementById('pup-classification-code')?.value.trim() || '');
        fd.append('security_classification', document.getElementById('pup-security-class')?.value || 'biasa');
        fd.append('final_disposition', document.getElementById('pup-final-disposition')?.value || 'musnah');
        fd.append('active_retention_years', document.getElementById('pup-retention-active')?.value || '1');
        fd.append('inactive_retention_years', document.getElementById('pup-retention-inactive')?.value || '2');
        fd.append('copyright_license', document.getElementById('pup-copyright')?.value.trim() || '');
        fd.append('responsible_person', document.getElementById('pup-responsible')?.value.trim() || '');
        fd.append('keywords', document.getElementById('pup-keywords').value.trim());
        fd.append('description', document.getElementById('pup-desc').value.trim());
        if (document.getElementById('pup-external-url').value.trim()) fd.append('external_media_url', document.getElementById('pup-external-url').value.trim());
        if (document.getElementById('pup-thumb-url').value.trim()) fd.append('thumbnail_url', document.getElementById('pup-thumb-url').value.trim());
        if (document.getElementById('pup-media-file').files[0]) fd.append('media_file', document.getElementById('pup-media-file').files[0]);
        if (document.getElementById('pup-thumb-file').files[0]) fd.append('thumbnail_file', document.getElementById('pup-thumb-file').files[0]);

        try {
            const res = await fetch(PROMO_ROUTES.archivesStore, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() }, body: fd });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal mengunggah arsip promo.');
            PROMO_STATE = json.data;
            document.getElementById('form-promo-upload').reset();
            renderAllPromo();
            notifyPromo(json.message);
            switchPromoModule('dashboard');
        } catch (err) { notifyPromo(err.message, true); } finally { btn.disabled = false; }
    }

    async function verifyPromoArchiveIntegrity(id) {
        try {
            const res = await fetch(`${PROMO_ROUTES.archivesBase}/${id}/verify`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memverifikasi integritas file.');
            const idx = (PROMO_STATE.archives || []).findIndex(x => x.id === id);
            if (idx > -1 && json.archive) PROMO_STATE.archives[idx] = json.archive;
            notifyPromo(`Integritas: ${json.verification.label}`, json.verification.status === 'corrupted' || json.verification.status === 'missing');
            openPromoDetail(id);
            const auditBox = document.getElementById('pdet-integrity-audit-box');
            if (auditBox && Array.isArray(json.audit_logs)) {
                auditBox.innerHTML = `
                    <div class="p-2.5 bg-light rounded border small">
                        <div class="fw-bold text-navy mb-1"><i class="fas fa-shield-halved text-success me-1"></i> Hasil Verifikasi: ${esc(json.verification.label)}</div>
                        ${json.verification.actual ? `<div class="font-monospace text-muted mb-1" style="font-size:10px;">SHA-256: ${esc(json.verification.actual)}</div>` : ''}
                        <div class="fw-bold text-navy mt-2 mb-1">Jejak Audit Arsip (${json.audit_logs.length})</div>
                        ${json.audit_logs.map(l => `<div class="border-top pt-1 mt-1" style="font-size:11px;"><span class="font-monospace text-muted">${esc(l.created_at)}</span> • <strong>${esc(l.user_name)}</strong> <span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span> — ${esc(l.details)}</div>`).join('')}
                    </div>
                `;
            }
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function deletePromoArchive(id) {
        if (!confirm('Hapus arsip promo ini?')) return;
        try {
            const res = await fetch(`${PROMO_ROUTES.archivesBase}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() } });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            PROMO_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalPromoDetail'))?.hide();
            renderAllPromo(); notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handleCreatePromoCategory(e) {
        e.preventDefault();
        try {
            const res = await fetch(PROMO_ROUTES.categoriesStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
                body: JSON.stringify({ name: document.getElementById('pcat-name').value.trim(), color: document.getElementById('pcat-color').value, description: document.getElementById('pcat-desc').value.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            PROMO_STATE = json.data;
            e.target.reset();
            const colorEl = document.getElementById('pcat-color');
            if (colorEl) colorEl.value = '#0b3b75';
            renderAllPromo();
            notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function deletePromoCategory(id) {
        if (!confirm('Hapus paket promo ini?')) return;
        try {
            const res = await fetch(`${PROMO_ROUTES.categoriesBase}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() } });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            PROMO_STATE = json.data; renderAllPromo(); notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handleCreatePromoFolder(e) {
        e.preventDefault();
        try {
            const res = await fetch(PROMO_ROUTES.foldersStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
                body: JSON.stringify({ name: document.getElementById('pfol-name').value.trim(), description: document.getElementById('pfol-desc').value.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            PROMO_STATE = json.data; e.target.reset(); renderAllPromo(); notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handleCreatePromoLoan(e) {
        e.preventDefault();
        try {
            const typedArchive = document.getElementById('ploan-archive').value.trim();
            const matched = (PROMO_STATE.archives || []).find(a =>
                `[${a.archive_number}] ${a.title}`.toLowerCase() === typedArchive.toLowerCase() ||
                (a.title || '').toLowerCase() === typedArchive.toLowerCase() ||
                (a.archive_number || '').toLowerCase() === typedArchive.toLowerCase()
            );
            const res = await fetch(PROMO_ROUTES.loansStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
                body: JSON.stringify({
                    promo_archive_id: matched ? matched.id : null,
                    archive_title: typedArchive,
                    borrower_name: document.getElementById('ploan-borrower').value.trim(),
                    borrower_unit: document.getElementById('ploan-unit').value.trim(),
                    borrowed_at: document.getElementById('ploan-date').value,
                    due_date: document.getElementById('ploan-due').value,
                    purpose: document.getElementById('ploan-purpose').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal mencatat pengambilan video.');
            PROMO_STATE = json.data;
            e.target.reset();
            const today = new Date().toISOString().slice(0, 10);
            const dueDate = new Date(); dueDate.setDate(dueDate.getDate() + 5);
            document.getElementById('ploan-date').value = today;
            document.getElementById('ploan-due').value = dueDate.toISOString().slice(0, 10);
            renderAllPromo();
            notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handleConfirmPromoReturn(e) {
        e.preventDefault();
        const id = document.getElementById('pret-id').value;
        try {
            const res = await fetch(`${PROMO_ROUTES.loansBase}/${id}/return`, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
                body: JSON.stringify({
                    returned_at: document.getElementById('pret-date').value,
                    return_condition: document.getElementById('pret-cond').value,
                    return_notes: document.getElementById('pret-notes').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            PROMO_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalPromoReturn'))?.hide();
            renderAllPromo(); notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }

    async function handleCreatePromoUser(e) {
        e.preventDefault();
        try {
            const res = await fetch(PROMO_ROUTES.usersStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getPromoCsrf() },
                body: JSON.stringify({
                    name: document.getElementById('pusr-name').value.trim(),
                    username: document.getElementById('pusr-username').value.trim(),
                    email: document.getElementById('pusr-email').value.trim(),
                    role: document.getElementById('pusr-role').value,
                    password: document.getElementById('pusr-pass').value,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            PROMO_STATE = json.data; e.target.reset(); renderAllPromo(); notifyPromo(json.message);
        } catch (err) { notifyPromo(err.message, true); }
    }
</script>
