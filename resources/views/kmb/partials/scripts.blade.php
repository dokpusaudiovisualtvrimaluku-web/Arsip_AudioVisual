<script>
    let KMB_STATE = @json($initialData);
    let KMB_AUTH = @json($isAuthenticated);
    let KMB_ACTIVE_MOD = 'dashboard';
    let KMB_ACTIVE_FOLDER = null;

    const KMB_ROUTES = {
        login: @json(route('kmb.auth.login')),
        logout: @json(route('kmb.auth.logout')),
        archivesStore: @json(route('api.kmb.archives.store')),
        archivesBase: @json(url('/api/kmb/archives')),
        categoriesStore: @json(route('api.kmb.categories.store')),
        categoriesBase: @json(url('/api/kmb/categories')),
        foldersStore: @json(route('api.kmb.folders.store')),
        loansStore: @json(route('api.kmb.loans.store')),
        loansBase: @json(url('/api/kmb/loans')),
        usersStore: @json(route('api.kmb.users.store')),
        reportPdf: @json(route('kmb.report.pdf')),
    };

    const KMB_COLLECTIONS = {
        video: { title: 'Arsip Video KMB', subtitle: 'Koleksi video kegiatan dan produksi KMB (Shorts, Reels, Digital)', filter: a => a.media_type === 'video' },
        audio: { title: 'Arsip Audio', subtitle: 'Rekaman audio, podcast, jingle, dan dokumentasi suara KMB', filter: a => a.media_type === 'audio' },
        foto: { title: 'Arsip Foto', subtitle: 'Foto kegiatan dan dokumentasi produksi Bidang Unit Kerja KMB', filter: a => a.media_type === 'foto' },
        produksi: { title: 'Arsip Produksi KMB', subtitle: 'Dokumentasi hasil produksi konten digital dan dokumen produksi KMB', filter: a => a.archive_section === 'produksi' || a.media_type === 'dokumen' },
        kegiatan: { title: 'Arsip Kegiatan', subtitle: 'Dokumentasi kegiatan, workshop, dan kolaborasi bidang KMB', filter: a => a.archive_section === 'kegiatan' },
        live_production: { title: 'Arsip Live Production', subtitle: 'Dokumentasi produksi langsung dan live streaming TVRI Maluku', filter: a => a.archive_section === 'live_production' },
        wawancara: { title: 'Arsip Wawancara', subtitle: 'Rekaman wawancara dan dokumentasi narasumber digital', filter: a => a.archive_section === 'wawancara' },
        dokumenter: { title: 'Arsip Dokumenter', subtitle: 'Koleksi dokumentasi audiovisual dan mini dokumenter KMB', filter: a => a.archive_section === 'dokumenter' },
    };

    const KMB_MOD_TITLES = {
        dashboard: ['Dashboard Arsip Bidang Unit Kerja KMB', 'Statistik seluruh arsip, grafik pertumbuhan, kontribusi tim produksi, dan aktivitas terbaru'],
        kategori: ['Kategori Arsip KMB', 'Pengelompokan koleksi konten media baru & produksi KMB'],
        folder: ['Folder Explorer', 'Pengelolaan struktur folder dan penjelajahan koleksi KMB'],
        pencarian: ['Pencarian Arsip', 'Pencarian koleksi KMB berdasarkan metadata lengkap'],
        upload: ['Upload Arsip Baru', 'Unggah video, audio, foto dokumentasi, dan dokumen digital KMB'],
        sirkulasi: ['Peminjaman & Pengembalian Arsip', 'Sirkulasi peminjaman dan pengembalian arsip KMB'],
        laporan: ['Laporan Arsip KMB', 'Rekapitulasi inventaris, cetak PDF resmi, dan backup JSON'],
        bukti_tayang: ['Bukti Tayang Unit Kerja KMB', 'Dokumentasi verifikasi publikasi dan penayangan konten digital KMB'],
        metadata: ['MetaData Unit Kerja KMB', 'Indeks metadata produksi, publikasi, platform digital, dan kru KMB'],
        pengguna: ['Manajemen Pengguna KMB', 'Pengaturan akun dan jabatan Bidang Unit Kerja KMB'],
    };

    let kmbChartGrowth = null, kmbChartActivities = null, kmbChartTeams = null;

    function getKmbCsrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''; }
    function setKmbCsrf(t) { if (t) document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', t); }
    function esc(s) { return s == null ? '' : String(s).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m])); }
    function fmtBytes(b) {
        const n = Number(b || 0);
        if (n < 1024) return n + ' B';
        if (n < 1048576) return (n / 1024).toFixed(1) + ' KB';
        if (n < 1073741824) return (n / 1048576).toFixed(2) + ' MB';
        return (n / 1073741824).toFixed(2) + ' GB';
    }
    function hasKmbPerm(p) { return !!(KMB_STATE.user && KMB_STATE.user.permissions && KMB_STATE.user.permissions[p]); }
    function notifyKmb(msg, err = false) {
        const el = document.getElementById('kmbToast');
        el.className = `toast align-items-center border-0 ${err ? 'text-bg-danger' : 'text-bg-dark'}`;
        document.getElementById('kmbToastBody').textContent = msg;
        bootstrap.Toast.getOrCreateInstance(el, { delay: 3200 }).show();
    }

    window.addEventListener('DOMContentLoaded', () => {
        const today = new Date().toISOString().slice(0, 10);
        ['kup-activity-date', 'kup-prod-date', 'kloan-date', 'kret-date'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = today;
        });
        const due = document.getElementById('kloan-due');
        if (due) {
            const d = new Date(); d.setDate(d.getDate() + 5);
            due.value = d.toISOString().slice(0, 10);
        }
        if (KMB_AUTH) renderAllKmb();
    });

    function toggleKmbSidebar() {
        document.getElementById('kmb-sidebar').classList.toggle('show');
        document.getElementById('kmb-sidebar-backdrop').classList.toggle('d-none');
    }

    function switchKmbModule(mod) {
        KMB_ACTIVE_MOD = mod;
        document.querySelectorAll('.kmb-module').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.kmb-nav-item').forEach(b => b.classList.remove('active'));
        document.getElementById(`knav-${mod}`)?.classList.add('active');

        if (KMB_COLLECTIONS[mod]) {
            document.getElementById('kmb-mod-collection').classList.remove('d-none');
            document.getElementById('kmb-header-title').textContent = KMB_COLLECTIONS[mod].title;
            document.getElementById('kmb-header-subtitle').textContent = KMB_COLLECTIONS[mod].subtitle;
            renderKmbCollection();
        } else {
            document.getElementById(`kmb-mod-${mod}`)?.classList.remove('d-none');
            const m = KMB_MOD_TITLES[mod] || ['KMB Digital Archive', 'Bidang Unit Kerja KMB TVRI Maluku'];
            document.getElementById('kmb-header-title').textContent = m[0];
            document.getElementById('kmb-header-subtitle').textContent = m[1];
            if (mod === 'dashboard') renderKmbCharts();
            if (mod === 'bukti_tayang') renderKmbBuktiTayang();
            if (mod === 'metadata') renderKmbMetadata();
        }
        if (window.innerWidth < 992) {
            document.getElementById('kmb-sidebar').classList.remove('show');
            document.getElementById('kmb-sidebar-backdrop').classList.add('d-none');
        }
    }

    function quickFillKmbGate(u) { document.getElementById('kmb-gate-user').value = u; document.getElementById('kmb-gate-pass').value = 'tvri2026'; }
    function fillKmbRoleSwitch(u) { document.getElementById('kmb-switch-user').value = u; document.getElementById('kmb-switch-pass').value = 'tvri2026'; }

    async function doKmbLogin(username, password) {
        const res = await fetch(KMB_ROUTES.login, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
            body: JSON.stringify({ username, password }),
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Login gagal.');
        setKmbCsrf(json.csrf_token);
        KMB_STATE = json.data;
        KMB_AUTH = true;
        return json;
    }

    async function handleKmbGateLogin(e) {
        e.preventDefault();
        try {
            const json = await doKmbLogin(document.getElementById('kmb-gate-user').value.trim(), document.getElementById('kmb-gate-pass').value);
            document.getElementById('kmb-auth-gate').classList.add('d-none');
            document.getElementById('kmb-auth-gate').classList.remove('d-flex');
            document.getElementById('kmb-app-shell').classList.remove('d-none');
            document.getElementById('kmb-app-shell').classList.add('d-flex');
            renderAllKmb();
            notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleKmbRoleSwitch(e) {
        e.preventDefault();
        try {
            const json = await doKmbLogin(document.getElementById('kmb-switch-user').value.trim(), document.getElementById('kmb-switch-pass').value);
            bootstrap.Modal.getInstance(document.getElementById('modalKmbSwitchRole'))?.hide();
            renderAllKmb();
            notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleKmbLogout() {
        try {
            const res = await fetch(KMB_ROUTES.logout, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() } });
            const json = await res.json();
            if (json.csrf_token) setKmbCsrf(json.csrf_token);
        } catch {}
        KMB_AUTH = false;
        document.getElementById('kmb-app-shell').classList.add('d-none');
        document.getElementById('kmb-app-shell').classList.remove('d-flex');
        document.getElementById('kmb-auth-gate').classList.remove('d-none');
        document.getElementById('kmb-auth-gate').classList.add('d-flex');
        notifyKmb('Anda telah keluar dari KMB Digital Archive.');
    }

    function applyKmbPermissions() {
        if (KMB_STATE.user) {
            document.getElementById('kmb-user-name').textContent = KMB_STATE.user.name;
            document.getElementById('kmb-user-role').textContent = KMB_STATE.user.role_label;
            const prod = document.getElementById('kup-producer');
            if (prod && !prod.value) prod.value = KMB_STATE.user.name;
        }
        document.querySelectorAll('[data-kmb-perm]').forEach(el => {
            el.classList.toggle('d-none', !hasKmbPerm(el.getAttribute('data-kmb-perm')));
        });
    }

    function cleanKmbFolderName(name) {
        return String(name || '').replace(/\s*\b20\d{2}\b\s*/g, ' ').replace(/\s{2,}/g, ' ').trim();
    }
    function realtimeKmbFolderPath(path) {
        const yr = String(new Date().getFullYear());
        const raw = String(path || `/kmb/${yr}`);
        return raw.replace(/\/20\d{2}(?=\/|$)/g, `/${yr}`);
    }

    function populateKmbSelects() {
        const cats = KMB_STATE.categories || [];
        const folders = KMB_STATE.folders || [];
        const archives = KMB_STATE.archives || [];

        const catOpts = `<option value="">-- Pilih Kategori --</option>` + cats.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
        const sCat = document.getElementById('ksearch-cat');
        if (sCat) sCat.innerHTML = `<option value="all">Semua Kategori</option>` + cats.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
        const upCat = document.getElementById('kup-cat');
        if (upCat) upCat.innerHTML = catOpts;

        const upFol = document.getElementById('kup-folder');
        if (upFol) upFol.innerHTML = `<option value="">-- Root KMB --</option>` + folders.map(f => `<option value="${f.id}">${esc(cleanKmbFolderName(f.name))}</option>`).join('');

        const loanSel = document.getElementById('kloan-archive');
        if (loanSel) loanSel.innerHTML = archives.map(a => `<option value="${a.id}">[${esc(a.archive_number)}] ${esc(a.title)}</option>`).join('');
    }

    function renderAllKmb() {
        applyKmbPermissions();
        populateKmbSelects();
        renderKmbDashboard();
        if (KMB_COLLECTIONS[KMB_ACTIVE_MOD]) renderKmbCollection();
        renderKmbCategories();
        renderKmbFolders();
        renderKmbSearch();
        renderKmbLoans();
        renderKmbReport();
        renderKmbBuktiTayang();
        renderKmbMetadata();
        renderKmbUsers();
    }

    function renderKmbDashboard() {
        const a = KMB_STATE.analytics || {};
        document.getElementById('kpi-kmb-video').textContent = a.total_video ?? 0;
        document.getElementById('kpi-kmb-audio').textContent = a.total_audio ?? 0;
        document.getElementById('kpi-kmb-foto').textContent = a.total_foto ?? 0;
        document.getElementById('kpi-kmb-dokumen').textContent = a.total_dokumen ?? 0;
        document.getElementById('kpi-kmb-produksi').textContent = a.total_produksi ?? 0;
        document.getElementById('kpi-kmb-recent').textContent = a.recent_added ?? 0;
        document.getElementById('kpi-kmb-storage').textContent = fmtBytes(a.total_storage_bytes ?? 0);

        const logs = KMB_STATE.logs || [];
        document.getElementById('kmb-dashboard-logs').innerHTML = logs.length ? logs.slice(0, 10).map(l => `
            <tr>
                <td class="text-nowrap text-muted font-monospace" style="font-size:11px;">${esc(l.created_at)}</td>
                <td><div class="fw-semibold text-navy">${esc(l.user_name)}</div><span class="badge bg-light text-dark border" style="font-size:10px;">${esc(l.user_role)}</span></td>
                <td><span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span></td>
                <td class="text-secondary">${esc(l.details)}</td>
            </tr>
        `).join('') : `<tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas pengarsipan.</td></tr>`;

        renderKmbCharts();
    }

    function renderKmbCharts() {
        const a = KMB_STATE.analytics || {};
        if (typeof Chart === 'undefined') return;

        const gRangeEl = document.getElementById('kmb-chart-growth-range');
        if (gRangeEl && a.growth_series?.range_label) {
            gRangeEl.textContent = a.growth_series.range_label;
        }

        const g = document.getElementById('kmb-chart-growth');
        if (g) {
            if (kmbChartGrowth) kmbChartGrowth.destroy();
            kmbChartGrowth = new Chart(g, {
                type: 'line',
                data: {
                    labels: a.growth_series?.labels || [],
                    datasets: [{
                        label: 'Total Arsip KMB',
                        data: a.growth_series?.data || [],
                        borderColor: '#0b1f3a',
                        backgroundColor: 'rgba(0, 90, 169, 0.14)',
                        fill: true, tension: 0.35, pointBackgroundColor: '#e50914', pointRadius: 4,
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }

        const act = document.getElementById('kmb-chart-activities');
        if (act) {
            if (kmbChartActivities) kmbChartActivities.destroy();
            const map = a.activity_stats || {};
            kmbChartActivities = new Chart(act, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(map),
                    datasets: [{ data: Object.values(map), backgroundColor: ['#0b1f3a', '#e50914', '#0284c7', '#059669', '#d97706', '#7c3aed', '#475569'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
            });
        }

        const tm = document.getElementById('kmb-chart-teams');
        if (tm) {
            if (kmbChartTeams) kmbChartTeams.destroy();
            const map = a.team_stats || {};
            kmbChartTeams = new Chart(tm, {
                type: 'bar',
                data: {
                    labels: Object.keys(map),
                    datasets: [{ label: 'Jumlah Karya', data: Object.values(map), backgroundColor: '#005aa9', borderRadius: 6 }]
                },
                options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }
    }

    let KMB_COL_ACTIVE_FOLDER = 'all';

    function selectKmbColFolder(name) { KMB_COL_ACTIVE_FOLDER = (KMB_COL_ACTIVE_FOLDER === name) ? 'all' : (name || 'all'); renderKmbCollection(); }
    function openUploadFromKmbCollection() {
        switchKmbModule('upload');
        if (KMB_COL_ACTIVE_FOLDER && KMB_COL_ACTIVE_FOLDER !== 'all') {
            const cat = (KMB_STATE.categories || []).find(c => String(c.name || '').toLowerCase() === KMB_COL_ACTIVE_FOLDER.toLowerCase());
            if (cat && document.getElementById('kup-cat')) document.getElementById('kup-cat').value = cat.id;
        }
        document.getElementById('kup-title')?.focus();
    }

    function renderKmbCollection() {
        const cfg = KMB_COLLECTIONS[KMB_ACTIVE_MOD];
        if (!cfg) return;
        document.getElementById('kmb-collection-title').textContent = cfg.title;
        document.getElementById('kmb-collection-subtitle').textContent = cfg.subtitle;
        const q = (document.getElementById('kmb-collection-search')?.value || '').trim().toLowerCase();
        let list = (KMB_STATE.archives || []).filter(cfg.filter);
        if (q) list = list.filter(a => a.title.toLowerCase().includes(q) || a.archive_number.toLowerCase().includes(q) || (a.production_team || '').toLowerCase().includes(q) || (a.keywords || '').toLowerCase().includes(q));

        const fbar = document.getElementById('kmb-collection-folder-bar');
        if (fbar) {
            const counts = {};
            (KMB_STATE.categories || []).forEach(c => { const n = String(c.name || '').trim(); if (n && !/^(paket\s+)?umum(\s+kmb)?$/i.test(n)) counts[n] = 0; });
            list.forEach(a => { const p = (a.category_name || '').trim(); if (p && !/^(paket\s+)?umum(\s+kmb)?$/i.test(p)) counts[p] = (counts[p] || 0) + 1; });
            if (Object.keys(counts).length > 0) {
                if (KMB_COL_ACTIVE_FOLDER !== 'all' && !(KMB_COL_ACTIVE_FOLDER in counts)) KMB_COL_ACTIVE_FOLDER = 'all';
                const chips = Object.entries(counts)
                    .sort((a, b) => a[0].localeCompare(b[0], 'id', { numeric: true, sensitivity: 'base' }))
                    .map(([name, count]) => {
                        const active = KMB_COL_ACTIVE_FOLDER === name;
                        return `<button type="button" data-paket="${esc(name)}" onclick="selectKmbColFolder(this.dataset.paket)" class="btn btn-sm py-0 px-2 fw-semibold ${active ? 'btn-tvri-red' : 'btn-white bg-white border text-navy'}" style="font-size:11.5px;"><i class="fas fa-folder${active ? '-open' : ''} me-1 text-warning"></i>${esc(formatKmbPaketFolder(name))} <span class="badge ${active ? 'bg-light text-danger' : 'bg-navy-subtle text-navy'} ms-1">${count}</span></button>`;
                    }).join('');
                fbar.innerHTML = `
                    <span class="text-muted fw-semibold" style="font-size:11px;"><i class="fas fa-folder-tree me-1 text-navy"></i>Folder Paket:</span>
                    ${chips}
                `;
                fbar.classList.remove('d-none');
            } else {
                fbar.innerHTML = '';
                fbar.classList.add('d-none');
            }
        }
        if (KMB_COL_ACTIVE_FOLDER !== 'all') {
            list = list.filter(a => (a.category_name || 'Umum KMB').trim() === KMB_COL_ACTIVE_FOLDER);
        }
        list = [...list].sort((x, y) => String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        const emptyBtn = (KMB_COL_ACTIVE_FOLDER !== 'all' && hasKmbPerm('upload_archive'))
            ? `<div class="mt-2"><button type="button" onclick="openUploadFromKmbCollection()" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-cloud-arrow-up me-1"></i> Upload ke ${esc(formatKmbPaketFolder(KMB_COL_ACTIVE_FOLDER))}</button></div>`
            : '';
        document.getElementById('kmb-collection-grid').innerHTML = list.length ? list.map(a => buildKmbCard(a)).join('')
            : `<div class="col-12 text-center py-5 text-muted small"><i class="fas fa-folder-open fs-2 mb-2 d-block text-warning"></i>Belum ada koleksi pada ${KMB_COL_ACTIVE_FOLDER !== 'all' ? esc(formatKmbPaketFolder(KMB_COL_ACTIVE_FOLDER)) : 'menu ini'}.${emptyBtn}</div>`;
    }

    const KMB_FALLBACK_THUMB = 'https://images.unsplash.com/photo-1508344928928-7137b29de218?q=80&w=600&auto=format&fit=crop';

    function isKmbImageArchive(a) {
        if (!a) return false;
        if (a.is_image_media) return true;
        if (/^image\//i.test(a.mime_type || '')) return true;
        const fmt = String(a.file_format || '').toUpperCase();
        if (['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'BMP', 'SVG'].includes(fmt)) return true;
        return /\.(jpe?g|png|gif|webp|bmp|svg)(\?.*)?$/i.test(a.media_url || a.original_filename || '');
    }

    function getKmbThumbUrl(a) {
        if (!a) return '';
        if (a.thumbnail_url) return a.thumbnail_url;
        if (isKmbImageArchive(a) && a.media_url) return a.media_url;
        return '';
    }

    function canEditKmbArchive(a) {
        if (!a || !KMB_STATE.user) return false;
        return hasKmbPerm('upload_archive') || hasKmbPerm('delete_archive') || KMB_STATE.user.id === a.uploaded_by;
    }

    function openEditKmbArchive(id) {
        const a = (KMB_STATE.archives || []).find(item => item.id === id);
        if (!a) return;
        const catSel = document.getElementById('ked-cat');
        if (catSel) {
            catSel.innerHTML = `<option value="">-- Pilih Kategori --</option>` + (KMB_STATE.categories || []).map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
            catSel.value = a.kmb_category_id || '';
        }
        document.getElementById('kmb-edit-modal-title').innerHTML = `<i class="fas fa-pen me-2 text-warning"></i>Edit Arsip KMB — ${esc(a.archive_number)}`;
        document.getElementById('ked-id').value = a.id;
        document.getElementById('ked-title').value = a.title || '';
        document.getElementById('ked-media-type').value = a.media_type || 'video';
        document.getElementById('ked-section').value = a.archive_section || 'video';
        document.getElementById('ked-status').value = a.status || 'tersedia';
        document.getElementById('ked-platform').value = a.platform_target || '';
        document.getElementById('ked-activity-date').value = a.activity_date || '';
        document.getElementById('ked-prod-date').value = a.production_date || '';
        document.getElementById('ked-pub-date').value = a.publish_date || '';
        document.getElementById('ked-producer').value = a.producer_name || '';
        document.getElementById('ked-team').value = a.production_team || '';
        document.getElementById('ked-cameraman').value = a.cameraman_name || '';
        document.getElementById('ked-editor').value = a.editor_name || '';
        document.getElementById('ked-source').value = a.source_person || '';
        document.getElementById('ked-location').value = a.location || '';
        document.getElementById('ked-duration').value = a.media_duration || '';
        document.getElementById('ked-format').value = a.file_format || '';
        document.getElementById('ked-external-url').value = a.external_media_url || '';
        document.getElementById('ked-thumb-url').value = (a.thumbnail_url && /^https?:\/\//i.test(a.thumbnail_url)) ? a.thumbnail_url : '';
        document.getElementById('ked-keywords').value = a.keywords || '';
        document.getElementById('ked-desc').value = a.description || '';
        const mf = document.getElementById('ked-media-file'); if (mf) mf.value = '';
        const tf = document.getElementById('ked-thumb-file'); if (tf) tf.value = '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKmbEdit')).show();
    }

    async function handleUpdateKmbArchive(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-kmb-edit-submit');
        btn.disabled = true;
        const id = document.getElementById('ked-id').value;
        const fd = new FormData();
        fd.append('title', document.getElementById('ked-title').value.trim());
        if (document.getElementById('ked-cat').value) fd.append('kmb_category_id', document.getElementById('ked-cat').value);
        fd.append('media_type', document.getElementById('ked-media-type').value);
        fd.append('archive_section', document.getElementById('ked-section').value);
        fd.append('status', document.getElementById('ked-status').value);
        fd.append('platform_target', document.getElementById('ked-platform').value.trim());
        fd.append('activity_date', document.getElementById('ked-activity-date').value);
        if (document.getElementById('ked-prod-date').value) fd.append('production_date', document.getElementById('ked-prod-date').value);
        if (document.getElementById('ked-pub-date').value) fd.append('publish_date', document.getElementById('ked-pub-date').value);
        fd.append('producer_name', document.getElementById('ked-producer').value.trim());
        fd.append('production_team', document.getElementById('ked-team').value.trim());
        fd.append('cameraman_name', document.getElementById('ked-cameraman').value.trim());
        fd.append('editor_name', document.getElementById('ked-editor').value.trim());
        fd.append('source_person', document.getElementById('ked-source').value.trim());
        fd.append('location', document.getElementById('ked-location').value.trim());
        fd.append('media_duration', document.getElementById('ked-duration').value.trim());
        fd.append('file_format', document.getElementById('ked-format').value.trim());
        fd.append('keywords', document.getElementById('ked-keywords').value.trim());
        fd.append('description', document.getElementById('ked-desc').value.trim());
        let extUrl = document.getElementById('ked-external-url').value.trim();
        if (extUrl && !/^https?:\/\//i.test(extUrl)) extUrl = 'https://' + extUrl.replace(/^\/+/, '');
        fd.append('external_media_url', extUrl);
        if (document.getElementById('ked-thumb-url').value.trim()) fd.append('thumbnail_url', document.getElementById('ked-thumb-url').value.trim());
        if (document.getElementById('ked-media-file').files[0]) fd.append('media_file', document.getElementById('ked-media-file').files[0]);
        if (document.getElementById('ked-thumb-file').files[0]) fd.append('thumbnail_file', document.getElementById('ked-thumb-file').files[0]);

        try {
            const res = await fetch(`${KMB_ROUTES.archivesBase}/${id}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                throw new Error(firstErr || json.message || 'Gagal memperbarui arsip KMB.');
            }
            KMB_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalKmbEdit'))?.hide();
            renderAllKmb();
            notifyKmb(json.message);
        } catch (err) {
            notifyKmb(err.message, true);
        } finally {
            btn.disabled = false;
        }
    }

    function buildKmbCard(a) {
        const icon = a.media_type === 'video' ? 'fa-play-circle text-danger' : a.media_type === 'audio' ? 'fa-volume-high text-primary' : a.media_type === 'foto' ? 'fa-image text-success' : 'fa-file-pdf text-warning';
        const thumb = getKmbThumbUrl(a) || KMB_FALLBACK_THUMB;
        const badgeCls = a.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success';
        return `
            <div class="col-sm-6 col-xl-4">
                <div class="card border shadow-sm h-100 overflow-hidden" style="cursor:pointer;" onclick="openKmbDetail(${a.id})">
                    <div class="position-relative">
                        <img src="${esc(thumb)}" onerror="this.onerror=null;this.src='${KMB_FALLBACK_THUMB}';" class="w-100 kmb-thumb" alt="${esc(a.title)}">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 font-monospace">${esc(a.archive_number)}</span>
                        <span class="badge ${badgeCls} position-absolute top-0 end-0 m-2">${esc(a.status_label)}</span>
                        <span class="badge bg-navy position-absolute bottom-0 end-0 m-2">${esc(a.file_format)} • ${esc(a.media_duration || '-')}</span>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge text-bg-light border text-navy" style="font-size:10px;"><i class="fas ${icon} me-1"></i>${esc(a.media_type_label)}</span>
                            <small class="text-muted" style="font-size:10.5px;">${esc(a.activity_date || '-')}</small>
                        </div>
                        <h6 class="fw-bold text-navy mb-1" style="font-size:13.5px;">${esc(a.title)}</h6>
                        <p class="text-muted small mb-2" style="font-size:11.5px;">${esc((a.description || '').slice(0, 100))}...</p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2" style="font-size:11px;">
                            <span class="text-secondary text-truncate"><i class="fas fa-people-group me-1"></i>${esc(a.production_team)}</span>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                ${canEditKmbArchive(a) ? `<button type="button" onclick="event.stopPropagation(); openEditKmbArchive(${a.id})" class="badge text-bg-light border text-navy" title="Edit Arsip KMB"><i class="fas fa-pen"></i></button>` : ''}
                                ${a.external_media_url ? `<a href="${esc(a.external_media_url)}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" class="badge text-bg-primary text-decoration-none" title="Buka Tautan Media Eksternal"><i class="fas fa-link me-1"></i>Link</a>` : ''}
                                <span class="fw-bold text-danger">Putar &amp; Detail <i class="fas fa-angle-right"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function openKmbDetail(id) {
        const a = (KMB_STATE.archives || []).find(item => item.id === id);
        if (!a) return;
        document.getElementById('kdet-number').textContent = a.archive_number;
        document.getElementById('kdet-status').textContent = a.status_label;
        document.getElementById('kdet-title').textContent = a.title;
        document.getElementById('kdet-desc').textContent = a.description || '-';

        const kws = (a.keywords || '').split(',').map(s => s.trim()).filter(Boolean);
        document.getElementById('kdet-keywords').innerHTML = kws.length ? kws.map(k => `<span class="badge text-bg-secondary">#${esc(k)}</span>`).join('') : '-';

        const player = document.getElementById('kdet-player');
        const extLink = a.external_media_url || '';
        const primaryUrl = a.media_url || extLink;
        const thumbUrl = getKmbThumbUrl(a);
        const isImage = isKmbImageArchive(a);
        const isDriveUrl = /drive\.google\.com/i.test(primaryUrl);
        const driveFileMatch = primaryUrl.match(/drive\.google\.com\/file\/d\/([^\/?#]+)/i);
        const ytMatch = primaryUrl.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/shorts\/)([A-Za-z0-9_-]{6,})/i);
        const isDirectMedia = a.is_private_file || /\.(mp4|webm|ogg|mov|m4v|mp3|wav|m4a|aac|jpg|jpeg|png|gif|webp)(\?.*)?$/i.test(primaryUrl);

        if (a.is_private_file && isImage && a.media_url) {
            player.innerHTML = `
                <div class="w-100 text-center">
                    <img src="${esc(a.media_url)}" class="img-fluid w-100" style="max-height:360px; object-fit:contain;" alt="${esc(a.title)}">
                    ${extLink ? `<div class="p-2 bg-black bg-opacity-50 d-flex justify-content-center"><a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning text-dark fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Media Eksternal</a></div>` : ''}
                </div>`;
        } else if (ytMatch) {
            player.innerHTML = `<iframe src="https://www.youtube.com/embed/${esc(ytMatch[1])}" class="w-100 border-0" style="height:340px;" allowfullscreen></iframe>`;
        } else if (driveFileMatch) {
            player.innerHTML = `<iframe src="https://drive.google.com/file/d/${esc(driveFileMatch[1])}/preview" class="w-100 border-0" style="height:340px;" allow="autoplay"></iframe>`;
        } else if (isDriveUrl) {
            player.innerHTML = thumbUrl ? `
                <div class="w-100 text-center">
                    <img src="${esc(thumbUrl)}" class="img-fluid w-100" style="max-height:310px; object-fit:contain;" alt="${esc(a.title)}">
                    <div class="p-2 bg-black bg-opacity-75 d-flex flex-wrap align-items-center justify-content-between gap-2 px-3">
                        <span class="small text-white-50 text-truncate"><i class="fab fa-google-drive text-warning me-1"></i>${esc(a.title)}</span>
                        <a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Google Drive</a>
                    </div>
                </div>` : `
                <div class="p-4 text-center w-100">
                    <i class="fab fa-google-drive fa-3x text-warning mb-3"></i>
                    <div class="fw-bold mb-1">${esc(a.title)}</div>
                    <div class="small text-white-50 mb-3 text-break">${esc(primaryUrl)}</div>
                    <a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Google Drive</a>
                </div>`;
        } else if (primaryUrl && !isDirectMedia && extLink) {
            player.innerHTML = thumbUrl ? `
                <div class="w-100 text-center">
                    <img src="${esc(thumbUrl)}" class="img-fluid w-100" style="max-height:310px; object-fit:contain;" alt="${esc(a.title)}">
                    <div class="p-2 bg-black bg-opacity-75 d-flex flex-wrap align-items-center justify-content-between gap-2 px-3">
                        <span class="small text-white-50 text-truncate">${esc(a.title)}</span>
                        <a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Media Eksternal</a>
                    </div>
                </div>` : `
                <div class="p-4 text-center w-100">
                    <i class="fas fa-arrow-up-right-from-square fa-3x text-warning mb-3"></i>
                    <div class="fw-bold mb-1">${esc(a.title)}</div>
                    <div class="small text-white-50 mb-3 text-break">${esc(primaryUrl)}</div>
                    <a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Media Eksternal</a>
                </div>`;
        } else if (a.media_type === 'video' && primaryUrl && !isImage) {
            player.innerHTML = `<video controls playsinline class="w-100" style="max-height:360px;" poster="${esc(thumbUrl)}"><source src="${esc(primaryUrl)}" type="${esc(a.mime_type || 'video/mp4')}"></video>`;
        } else if (a.media_type === 'audio' && primaryUrl) {
            player.innerHTML = `<div class="p-4 text-center w-100"><i class="fas fa-waveform-lines fa-3x text-danger mb-3"></i><div class="fw-bold mb-1">${esc(a.original_filename || a.title)}</div><div class="small text-white-50 mb-3">HTML5 Audio Player • Durasi ${esc(a.media_duration || '-')}</div><audio controls class="w-100"><source src="${esc(primaryUrl)}" type="${esc(a.mime_type || 'audio/mpeg')}"></audio></div>`;
        } else if ((a.media_type === 'foto' || isImage) && (primaryUrl || thumbUrl)) {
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
            ['Kode Klasifikasi', `<span class="font-monospace fw-bold">${esc(a.classification_code || 'KMB.01')}</span>`],
            ['Kategori Arsip', esc(a.category_name)],
            ['Seksi Koleksi', esc(a.section_label)],
            ['Target Platform', esc(a.platform_target)],
            ['Tanggal Kegiatan / Publikasi', esc(`${a.activity_date || '-'} / ${a.publish_date || '-'}`)],
            ['Tanggal Produksi', esc(a.production_date || '-')],
            ['Produser / Penanggung Jawab', esc(`${a.producer_name}${a.responsible_person && a.responsible_person !== a.producer_name ? ' (PJ: ' + a.responsible_person + ')' : ''}`)],
            ['Tim Produksi', esc(a.production_team)],
            ['Kamerawan / Editor', esc(`${a.cameraman_name || '-'} / ${a.editor_name || '-'}`)],
            ['Narasumber / Lokasi', esc(`${a.source_person || '-'} • ${a.location || '-'}`)],
            ['Durasi / Format / Resolusi', esc(`${a.media_duration || '-'} • ${a.file_format} • ${a.resolution || '1920 × 1080'} (${fmtBytes(a.file_size)})`)],
            ['Klasifikasi Keamanan', `<span class="badge ${a.security_classification === 'biasa' ? 'text-bg-success' : 'text-bg-danger'}">${esc(a.security_classification_label || 'Biasa / Terbuka')}</span>`],
            ['Retensi JRA (Aktif/Inaktif)', `${esc(a.active_retention_years ?? 2)} thn / ${esc(a.inactive_retention_years ?? 3)} thn (s/d ${esc(a.retention_until || '-')}) <span class="badge text-bg-${esc(a.retention_badge || 'success')} ms-1">${esc(a.retention_phase_label || 'Retensi Aktif')}</span>`],
            ['Nasib Akhir Arsip', `<span class="badge text-bg-secondary">${esc(a.final_disposition_label || 'Dinilai Kembali')}</span>`],
            ['Hak Cipta / Lisensi', esc(a.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku')],
            ['Integritas SHA-256', a.file_checksum ? `<span class="font-monospace text-success" title="${esc(a.file_checksum)}">${esc(a.file_checksum_short)}</span>${a.checksum_verified_at ? ' <small class="text-muted">(' + esc(a.checksum_verified_at) + ')</small>' : ''}` : '<span class="text-muted">Tautan eksternal / belum dihitung</span>'],
            ['Tautan Eksternal', extLink ? `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="text-primary fw-semibold text-break"><i class="fas fa-external-link-alt me-1"></i>${esc(extLink)}</a>` : (a.is_private_file ? 'File Privat Server TVRI Maluku' : '-')],
            ['Folder Arsip', esc(a.folder_path)],
        ];
        document.getElementById('kdet-meta').innerHTML = rows.map(r => `<tr><th class="text-navy" style="width:42%;">${esc(r[0])}</th><td>${r[1]}</td></tr>`).join('');

        const auditBox = document.getElementById('kdet-integrity-audit-box');
        if (auditBox) {
            const itemLogs = (KMB_STATE.logs || []).filter(l => l.target_label === a.archive_number).slice(0, 6);
            auditBox.classList.remove('d-none');
            auditBox.innerHTML = `
                <div class="p-2.5 bg-light rounded border small">
                    <div class="fw-bold text-navy mb-1"><i class="fas fa-shield-halved text-danger me-1"></i> Jejak Audit Arsip (${itemLogs.length})</div>
                    ${itemLogs.length ? itemLogs.map(l => `<div class="border-top pt-1 mt-1" style="font-size:11px;"><span class="font-monospace text-muted">${esc(l.created_at)}</span> • <strong>${esc(l.user_name)}</strong> <span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span> — ${esc(l.details)}</div>`).join('') : '<div class="text-muted" style="font-size:11px;">Belum ada riwayat akses spesifik untuk arsip ini.</div>'}
                </div>
            `;
        }

        let btns = '';
        if (extLink) btns += `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning text-dark fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Eksternal</a>`;
        if (a.media_url && a.media_url !== extLink) btns += `<a href="${esc(a.media_url)}?download=1" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy"><i class="fas fa-download me-1"></i> Unduh Media</a>`;
        if (canEditKmbArchive(a)) {
            btns += `<button type="button" onclick="bootstrap.Modal.getInstance(document.getElementById('modalKmbDetail'))?.hide(); openEditKmbArchive(${a.id});" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen me-1"></i> Edit</button>`;
        }
        btns += `<button type="button" onclick="verifyKmbArchiveIntegrity(${a.id})" class="btn btn-sm btn-outline-success"><i class="fas fa-fingerprint me-1"></i> Verifikasi SHA-256</button>`;
        if (hasKmbPerm('delete_archive') || (KMB_STATE.user && KMB_STATE.user.id === a.uploaded_by)) {
            btns += `<button onclick="deleteKmbArchive(${a.id})" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i> Hapus</button>`;
        }
        document.getElementById('kdet-actions').innerHTML = btns;

        const m = document.getElementById('modalKmbDetail');
        m.addEventListener('hidden.bs.modal', () => { document.getElementById('kdet-player').innerHTML = ''; }, { once: true });
        bootstrap.Modal.getOrCreateInstance(m).show();
    }

    function renderKmbCategories() {
        const can = hasKmbPerm('manage_categories');
        document.getElementById('kmb-categories-tbody').innerHTML = (KMB_STATE.categories || []).map(c => `
            <tr>
                <td><span class="badge me-2" style="background:${esc(c.color)};">&nbsp;</span><strong>${esc(c.name)}</strong></td>
                <td class="text-muted">${esc(c.description || '-')}</td>
                <td class="text-center"><span class="badge text-bg-light border">${c.archives_count} arsip</span></td>
                <td class="text-end">${can ? `<button onclick="deleteKmbCategory(${c.id})" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>` : '-'}</td>
            </tr>
        `).join('');
    }

    let KMB_ACTIVE_PAKET_FOLDER = null;
    let KMB_BUKTI_ACTIVE_FOLDER = 'all';

    function formatKmbPaketFolder(name) {
        const clean = String(name || 'Umum KMB').trim();
        return /^paket\s+/i.test(clean) ? clean : `Paket ${clean}`;
    }

    function renderKmbFolders() {
        const allArchives = KMB_STATE.archives || [];
        const cats = [...(KMB_STATE.categories || [])].sort((a, b) => String(a.name || '').localeCompare(String(b.name || ''), 'id', { numeric: true, sensitivity: 'base' }));
        const folders = KMB_STATE.folders || [];
        const isAll = KMB_ACTIVE_FOLDER === null && KMB_ACTIVE_PAKET_FOLDER === null;
        let html = `<button onclick="selectKmbFolder(null)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${isAll ? 'active bg-navy border-navy' : ''}"><span><i class="fas fa-folder-open me-2 text-warning"></i>Semua Folder Paket KMB</span><span class="badge text-bg-light text-dark">${allArchives.length}</span></button>`;
        if (cats.length) {
            html += `<div class="list-group-item bg-light text-uppercase fw-bold text-muted py-1" style="font-size:10px;">Folder Berdasarkan Nama Paket</div>`;
            html += cats.map(c => {
                const cnt = allArchives.filter(a => String(a.kmb_category_id) === String(c.id) || (a.category_name || '').toLowerCase() === (c.name || '').toLowerCase()).length;
                const active = KMB_ACTIVE_PAKET_FOLDER === c.name;
                return `<button type="button" data-paket="${esc(c.name)}" onclick="selectKmbPaketFolder(this.dataset.paket)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${active ? 'active bg-navy border-navy' : ''}"><span class="text-truncate"><i class="fas fa-folder${active ? '-open' : ''} text-warning me-2"></i>${esc(formatKmbPaketFolder(c.name))}</span><span class="badge text-bg-light text-dark">${cnt}</span></button>`;
            }).join('');
        }
        const catNames = new Set(cats.flatMap(c => [String(c.name || '').toLowerCase(), formatKmbPaketFolder(c.name).toLowerCase()]));
        const extra = folders.filter(f => !catNames.has(String(f.name || '').toLowerCase()));
        if (extra.length) {
            html += `<div class="list-group-item bg-light text-uppercase fw-bold text-muted py-1" style="font-size:10px;">Folder Penyimpanan Lainnya</div>`;
            html += extra.map(f => `<button onclick="selectKmbFolder(${f.id})" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${KMB_ACTIVE_FOLDER === f.id ? 'active bg-navy border-navy' : ''}"><span class="text-truncate"><i class="fas fa-folder text-warning me-2"></i>${esc(cleanKmbFolderName(f.name))}</span><span class="badge text-bg-light text-dark">${f.archives_count}</span></button>`).join('');
        }
        document.getElementById('kmb-folder-tree').innerHTML = html;

        let list = allArchives;
        let titleText = 'Semua Folder Paket KMB';
        let pathText = `/kmb/${new Date().getFullYear()}`;
        if (KMB_ACTIVE_PAKET_FOLDER !== null) {
            const mc = cats.find(c => c.name === KMB_ACTIVE_PAKET_FOLDER);
            titleText = formatKmbPaketFolder(KMB_ACTIVE_PAKET_FOLDER);
            pathText = `/kmb/${new Date().getFullYear()}/${KMB_ACTIVE_PAKET_FOLDER.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`;
            list = allArchives.filter(a => (mc && String(a.kmb_category_id) === String(mc.id)) || String(a.category_name || '').toLowerCase() === KMB_ACTIVE_PAKET_FOLDER.toLowerCase());
        } else if (KMB_ACTIVE_FOLDER !== null) {
            const active = folders.find(f => f.id === KMB_ACTIVE_FOLDER);
            titleText = active ? cleanKmbFolderName(active.name) : 'Folder Arsip KMB';
            pathText = active ? realtimeKmbFolderPath(active.path) : `/kmb/${new Date().getFullYear()}`;
            list = allArchives.filter(a => a.kmb_folder_id === KMB_ACTIVE_FOLDER);
        }
        list = [...list].sort((x, y) => String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        document.getElementById('kmb-folder-title').innerHTML = `<i class="fas fa-folder-open text-warning me-2"></i>${esc(titleText)}`;
        document.getElementById('kmb-folder-path').textContent = pathText;
        document.getElementById('kmb-folder-count').textContent = `${list.length} berkas`;
        document.getElementById('kmb-folder-grid').innerHTML = list.length ? list.map(a => buildKmbCard(a)).join('') : `<div class="col-12 text-center py-4 text-muted small">Folder ini masih kosong.</div>`;
    }
    function selectKmbFolder(id) { KMB_ACTIVE_PAKET_FOLDER = null; KMB_ACTIVE_FOLDER = id; renderKmbFolders(); }
    function selectKmbPaketFolder(name) { KMB_ACTIVE_FOLDER = null; KMB_ACTIVE_PAKET_FOLDER = name; renderKmbFolders(); }
    function selectKmbBuktiFolder(name) { KMB_BUKTI_ACTIVE_FOLDER = (KMB_BUKTI_ACTIVE_FOLDER === name) ? 'all' : (name || 'all'); renderKmbBuktiTayang(); }
    function openUploadFromKmbBukti() {
        switchKmbModule('upload');
        if (KMB_BUKTI_ACTIVE_FOLDER && KMB_BUKTI_ACTIVE_FOLDER !== 'all') {
            const cat = (KMB_STATE.categories || []).find(c => String(c.name || '').toLowerCase() === KMB_BUKTI_ACTIVE_FOLDER.toLowerCase());
            if (cat && document.getElementById('kup-cat')) document.getElementById('kup-cat').value = cat.id;
        }
        document.getElementById('kup-title')?.focus();
    }

    function renderKmbSearch() {
        const q = (document.getElementById('ksearch-q')?.value || '').trim().toLowerCase();
        const media = document.getElementById('ksearch-media')?.value || 'all';
        const cat = document.getElementById('ksearch-cat')?.value || 'all';
        const team = (document.getElementById('ksearch-team')?.value || '').trim().toLowerCase();
        const status = document.getElementById('ksearch-status')?.value || 'all';

        let list = KMB_STATE.archives || [];
        if (media !== 'all') list = list.filter(a => a.media_type === media);
        if (cat !== 'all') list = list.filter(a => String(a.kmb_category_id) === String(cat));
        if (status !== 'all') list = list.filter(a => a.status === status);
        if (team) list = list.filter(a => (a.producer_name || '').toLowerCase().includes(team) || (a.production_team || '').toLowerCase().includes(team));
        if (q) list = list.filter(a => (a.archive_number + ' ' + a.title + ' ' + (a.keywords || '') + ' ' + (a.platform_target || '') + ' ' + (a.location || '')).toLowerCase().includes(q));

        document.getElementById('ksearch-count').textContent = `${list.length} arsip`;
        document.getElementById('ksearch-tbody').innerHTML = list.length ? list.map(a => `
            <tr>
                <td><div class="font-monospace fw-bold text-danger" style="font-size:11px;">${esc(a.archive_number)}</div><div class="fw-bold text-navy">${esc(a.title)}</div></td>
                <td><div>${esc(a.media_type_label)} (${esc(a.file_format)})</div><small class="text-muted">${esc(a.section_label)}</small></td>
                <td><div style="font-size:11px;">${esc(a.platform_target)}</div><small class="font-monospace text-muted">${esc(a.activity_date || '-')}</small></td>
                <td><div style="font-size:11px;">${esc(a.producer_name)}</div><small class="text-muted">${esc(a.production_team)}</small></td>
                <td style="font-size:11px;"><div>${esc(a.location || '-')}</div><small class="text-muted">${esc(a.media_duration || '-')}</small></td>
                <td><span class="badge ${a.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success'}">${esc(a.status_label)}</span></td>
                <td class="text-end text-nowrap">
                    ${a.external_media_url ? `<a href="${esc(a.external_media_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary me-1" title="Buka Tautan Media Eksternal"><i class="fas fa-link"></i></a>` : ''}
                    ${canEditKmbArchive(a) ? `<button type="button" onclick="openEditKmbArchive(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Arsip KMB"><i class="fas fa-pen"></i></button>` : ''}
                    <button onclick="openKmbDetail(${a.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-play me-1"></i> Detail</button>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ditemukan arsip yang cocok.</td></tr>`;
    }

    function renderKmbLoans() {
        const can = hasKmbPerm('manage_loans');
        document.getElementById('kmb-loans-tbody').innerHTML = (KMB_STATE.loans || []).length ? KMB_STATE.loans.map(l => `
            <tr>
                <td><div class="font-monospace fw-bold text-navy">${esc(l.loan_code)}</div><small class="text-muted">${esc(l.archive_number)} — ${esc(l.archive_title)}</small></td>
                <td><div class="fw-semibold">${esc(l.borrower_name)}</div><small class="text-muted">${esc(l.borrower_unit)}</small></td>
                <td class="font-monospace" style="font-size:11px;"><div>${esc(l.borrowed_at)}</div><div class="text-danger">Batas: ${esc(l.due_date)}</div></td>
                <td><span class="badge ${l.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success'} text-uppercase">${esc(l.status)}</span></td>
                <td class="text-end">
                    ${l.status === 'dipinjam' && can ? `<button onclick="openKmbReturn(${l.id}, '${esc(l.loan_code)}', '${esc(l.archive_title)}')" class="btn btn-sm btn-success fw-bold">Kembali</button>` : `<small class="text-muted">${l.returned_at || '-'}</small>`}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada catatan sirkulasi arsip KMB.</td></tr>`;
    }
    function openKmbReturn(id, code, title) {
        document.getElementById('kret-id').value = id;
        document.getElementById('kret-info').textContent = `${code} — ${title}`;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKmbReturn')).show();
    }

    function renderKmbReport() {
        const m = document.getElementById('krep-media')?.value || 'all';
        const s = document.getElementById('krep-section')?.value || 'all';
        let list = KMB_STATE.archives || [];
        if (m !== 'all') list = list.filter(a => a.media_type === m);
        if (s !== 'all') list = list.filter(a => a.archive_section === s);
        document.getElementById('krep-count').textContent = `${list.length} Arsip`;
        document.getElementById('krep-tbody').innerHTML = list.map(a => `
            <tr>
                <td class="font-monospace fw-bold">${esc(a.archive_number)}</td>
                <td class="fw-semibold">${esc(a.title)}</td>
                <td>${esc(a.category_name)}</td>
                <td>${esc(a.media_type_label)} (${esc(a.file_format)})</td>
                <td>${esc(a.production_team)}</td>
                <td class="font-monospace">${esc(a.activity_date || '-')}</td>
                <td class="font-monospace">${fmtBytes(a.file_size)}</td>
                <td>${esc(a.status_label)}</td>
            </tr>
        `).join('');
    }
    function openKmbPdfReport() {
        const m = document.getElementById('krep-media')?.value || 'all';
        const s = document.getElementById('krep-section')?.value || 'all';
        window.open(`${KMB_ROUTES.reportPdf}?media_type=${encodeURIComponent(m)}&section=${encodeURIComponent(s)}`, '_blank');
    }

    function getKmbArchiveYear(a) {
        const raw = a.publish_date || a.production_date || a.activity_date || a.created_at || '';
        const match = String(raw).match(/^(\d{4})/);
        return match ? match[1] : '';
    }

    function renderKmbBuktiTayang() {
        const tbody = document.getElementById('kmb-bukti-tbody');
        if (!tbody) return;
        const yr = document.getElementById('kmb-bukti-year')?.value || 'all';
        const q = (document.getElementById('kmb-bukti-search')?.value || '').trim().toLowerCase();
        let list = KMB_STATE.archives || [];
        if (yr !== 'all') list = list.filter(a => getKmbArchiveYear(a) === yr);
        if (q) {
            list = list.filter(a => (
                (a.archive_number || '') + ' ' + (a.title || '') + ' ' + (a.platform_target || '') + ' ' +
                (a.producer_name || '') + ' ' + (a.production_team || '') + ' ' + (a.category_name || '')
            ).toLowerCase().includes(q));
        }

        const fbar = document.getElementById('kmb-bukti-folder-bar');
        if (fbar) {
            const counts = {};
            (KMB_STATE.categories || []).forEach(c => { const n = String(c.name || '').trim(); if (n && !/^(paket\s+)?umum(\s+kmb)?$/i.test(n)) counts[n] = 0; });
            list.forEach(a => {
                const p = (a.category_name || '').trim();
                if (p && !/^(paket\s+)?umum(\s+kmb)?$/i.test(p)) counts[p] = (counts[p] || 0) + 1;
            });
            if (Object.keys(counts).length > 0) {
                if (KMB_BUKTI_ACTIVE_FOLDER !== 'all' && !(KMB_BUKTI_ACTIVE_FOLDER in counts)) KMB_BUKTI_ACTIVE_FOLDER = 'all';
                const chips = Object.entries(counts)
                    .sort((a, b) => a[0].localeCompare(b[0], 'id', { numeric: true, sensitivity: 'base' }))
                    .map(([name, count]) => {
                        const active = KMB_BUKTI_ACTIVE_FOLDER === name;
                        return `<button type="button" data-paket="${esc(name)}" onclick="selectKmbBuktiFolder(this.dataset.paket)" class="btn btn-sm py-0 px-2 fw-semibold ${active ? 'btn-tvri-red' : 'btn-white bg-white border text-navy'}" style="font-size:11.5px;"><i class="fas fa-folder${active ? '-open' : ''} me-1 text-warning"></i>${esc(formatKmbPaketFolder(name))} <span class="badge ${active ? 'bg-light text-danger' : 'bg-navy-subtle text-navy'} ms-1">${count}</span></button>`;
                    }).join('');
                fbar.innerHTML = `
                    <span class="text-muted fw-semibold" style="font-size:11px;"><i class="fas fa-folder-tree me-1 text-navy"></i>Folder Paket:</span>
                    ${chips}
                `;
                fbar.classList.remove('d-none');
            } else {
                fbar.innerHTML = '';
                fbar.classList.add('d-none');
            }
        }
        if (KMB_BUKTI_ACTIVE_FOLDER !== 'all') {
            list = list.filter(a => (a.category_name || 'Umum KMB').trim() === KMB_BUKTI_ACTIVE_FOLDER);
        }
        list = [...list].sort((x, y) => String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        tbody.innerHTML = list.length ? list.map(a => `
            <tr>
                <td class="font-monospace fw-bold text-danger">${esc(a.archive_number)}</td>
                <td><div class="fw-bold text-navy">${esc(a.title)}</div><small class="text-muted">${esc(a.category_name)} • ${esc(a.section_label)}</small></td>
                <td><span class="badge text-bg-light border text-navy">${esc(a.platform_target || '-')}</span></td>
                <td class="font-monospace" style="font-size:11px;"><div>Keg: ${esc(a.activity_date || '-')}</div><div class="text-success">Pub: ${esc(a.publish_date || a.activity_date || '-')}</div></td>
                <td style="font-size:11px;"><div class="fw-semibold">${esc(a.producer_name || '-')}</div><small class="text-muted">${esc(a.production_team || '-')}</small></td>
                <td style="font-size:11px;"><div>${esc(a.media_duration || '-')}</div><small class="text-muted">${esc(a.file_format)}</small></td>
                <td><span class="badge ${a.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success'}">${esc(a.status_label)}</span></td>
                <td class="text-end text-nowrap">
                    ${a.external_media_url ? `<a href="${esc(a.external_media_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary me-1" title="Buka Tautan Media Eksternal"><i class="fas fa-link"></i></a>` : ''}
                    ${canEditKmbArchive(a) ? `<button type="button" onclick="openEditKmbArchive(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Bukti Tayang KMB"><i class="fas fa-pen"></i></button>` : ''}
                    <button onclick="openKmbDetail(${a.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-eye me-1"></i> Detail</button>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data bukti tayang KMB sesuai filter.</td></tr>`;
    }

    function renderKmbMetadata() {
        const tbody = document.getElementById('kmeta-tbody');
        if (!tbody) return;
        const all = KMB_STATE.archives || [];
        const yr = document.getElementById('kmeta-year')?.value || 'all';
        const q = (document.getElementById('kmeta-search')?.value || '').trim().toLowerCase();

        const liveYearEl = document.getElementById('kmeta-live-year');
        if (liveYearEl) liveYearEl.textContent = String(new Date().getFullYear());

        let list = all;
        if (yr !== 'all') list = list.filter(a => getKmbArchiveYear(a) === yr);
        if (q) {
            list = list.filter(a => (
                (a.archive_number || '') + ' ' + (a.title || '') + ' ' + (a.location || '') + ' ' +
                (a.source_person || '') + ' ' + (a.producer_name || '') + ' ' + (a.cameraman_name || '') + ' ' +
                (a.editor_name || '') + ' ' + (a.keywords || '') + ' ' + (a.platform_target || '')
            ).toLowerCase().includes(q));
        }

        const totalBytes = list.reduce((sum, item) => sum + Number(item.file_size || 0), 0);
        const countEl = document.getElementById('kmeta-total-count');
        const sizeEl = document.getElementById('kmeta-total-size');
        if (countEl) countEl.textContent = `${list.length} Arsip`;
        if (sizeEl) sizeEl.textContent = fmtBytes(totalBytes);

        const canDelete = hasKmbPerm('delete_archive');
        tbody.innerHTML = list.length ? list.map(a => `
            <tr>
                <td class="font-monospace fw-bold text-danger">${esc(a.archive_number)}</td>
                <td>
                    <div class="fw-bold text-navy">${esc(a.title)}</div>
                    <small class="text-muted">${esc(a.section_label)} • ${esc(a.category_name)}${a.location ? ' • ' + esc(a.location) : ''}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">
                    <div>Keg: ${esc(a.activity_date || '-')}</div>
                    <div class="text-primary">Pub: ${esc(a.publish_date || '-')}</div>
                </td>
                <td style="font-size:11px;">
                    <div><strong>Prod:</strong> ${esc(a.producer_name || '-')}</div>
                    <div class="text-muted">Kam: ${esc(a.cameraman_name || '-')} • Ed: ${esc(a.editor_name || '-')}</div>
                </td>
                <td style="font-size:11px;">
                    <div class="fw-semibold text-navy">${esc(a.platform_target || '-')}</div>
                    <div class="text-muted">${esc(a.file_format)} • ${esc(a.media_duration || '-')} • ${fmtBytes(a.file_size)}</div>
                    <div class="mt-1"><span class="badge ${a.security_classification === 'biasa' ? 'text-bg-success' : 'text-bg-danger'}" style="font-size:9px;">${esc(a.security_classification_label || 'Biasa')}</span> <span class="badge text-bg-${esc(a.retention_badge || 'secondary')}" style="font-size:9px;">${esc(a.final_disposition_label || 'Dinilai Kembali')}</span></div>
                </td>
                <td class="text-end text-nowrap">
                    ${a.external_media_url ? `<a href="${esc(a.external_media_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary me-1" title="Buka Tautan Media Eksternal"><i class="fas fa-link"></i></a>` : ''}
                    ${canEditKmbArchive(a) ? `<button type="button" onclick="openEditKmbArchive(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Arsip KMB"><i class="fas fa-pen"></i></button>` : ''}
                    <button onclick="openKmbDetail(${a.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-circle-info me-1"></i> Detail</button>
                    ${canDelete || (KMB_STATE.user && KMB_STATE.user.id === a.uploaded_by) ? `<button onclick="deleteKmbArchive(${a.id})" class="btn btn-sm btn-outline-danger ms-1" title="Hapus Arsip"><i class="fas fa-trash"></i></button>` : ''}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data metadata KMB sesuai filter.</td></tr>`;
    }

    function renderKmbUsers() {
        const can = hasKmbPerm('manage_users');
        document.getElementById('kmb-users-denied').classList.toggle('d-none', can);
        document.getElementById('kmb-users-table-wrap').classList.toggle('d-none', !can);
        if (!can) return;
        document.getElementById('kmb-users-tbody').innerHTML = (KMB_STATE.users || []).map(u => `
            <tr><td class="fw-bold text-navy">${esc(u.name)}</td><td class="font-monospace">${esc(u.username)}</td><td>${esc(u.email)}</td><td><span class="badge bg-navy">${esc(u.role_label)}</span></td></tr>
        `).join('');
    }

    // API HANDLERS
    async function handleUploadKmbArchive(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-kmb-upload'); btn.disabled = true;
        const fd = new FormData();
        fd.append('title', document.getElementById('kup-title').value.trim());
        if (document.getElementById('kup-cat').value) fd.append('kmb_category_id', document.getElementById('kup-cat').value);
        if (document.getElementById('kup-folder').value) fd.append('kmb_folder_id', document.getElementById('kup-folder').value);
        fd.append('media_type', document.getElementById('kup-media-type').value);
        fd.append('archive_section', document.getElementById('kup-section').value);
        fd.append('platform_target', document.getElementById('kup-platform').value.trim());
        fd.append('activity_date', document.getElementById('kup-activity-date').value);
        if (document.getElementById('kup-prod-date').value) fd.append('production_date', document.getElementById('kup-prod-date').value);
        if (document.getElementById('kup-pub-date').value) fd.append('publish_date', document.getElementById('kup-pub-date').value);
        fd.append('producer_name', document.getElementById('kup-producer').value.trim());
        fd.append('production_team', document.getElementById('kup-team').value.trim());
        fd.append('cameraman_name', document.getElementById('kup-cameraman').value.trim());
        fd.append('editor_name', document.getElementById('kup-editor').value.trim());
        fd.append('source_person', document.getElementById('kup-source').value.trim());
        fd.append('location', document.getElementById('kup-location').value.trim());
        fd.append('media_duration', document.getElementById('kup-duration').value.trim());
        fd.append('file_format', document.getElementById('kup-format').value.trim());
        fd.append('classification_code', document.getElementById('kup-classification-code')?.value.trim() || '');
        fd.append('resolution', document.getElementById('kup-resolution')?.value.trim() || '');
        fd.append('security_classification', document.getElementById('kup-security-class')?.value || 'biasa');
        fd.append('final_disposition', document.getElementById('kup-final-disposition')?.value || 'dinilai_kembali');
        fd.append('active_retention_years', document.getElementById('kup-retention-active')?.value || '2');
        fd.append('inactive_retention_years', document.getElementById('kup-retention-inactive')?.value || '3');
        fd.append('copyright_license', document.getElementById('kup-copyright')?.value.trim() || '');
        fd.append('responsible_person', document.getElementById('kup-responsible')?.value.trim() || '');
        fd.append('keywords', document.getElementById('kup-keywords').value.trim());
        fd.append('description', document.getElementById('kup-desc').value.trim());
        let extUrl = document.getElementById('kup-external-url').value.trim();
        if (extUrl && !/^https?:\/\//i.test(extUrl)) extUrl = 'https://' + extUrl.replace(/^\/+/, '');
        if (extUrl) fd.append('external_media_url', extUrl);
        if (document.getElementById('kup-thumb-url').value.trim()) fd.append('thumbnail_url', document.getElementById('kup-thumb-url').value.trim());
        if (document.getElementById('kup-media-file').files[0]) fd.append('media_file', document.getElementById('kup-media-file').files[0]);
        if (document.getElementById('kup-thumb-file').files[0]) fd.append('thumbnail_file', document.getElementById('kup-thumb-file').files[0]);

        try {
            const res = await fetch(KMB_ROUTES.archivesStore, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() }, body: fd });
            const json = await res.json();
            if (!res.ok || !json.success) {
                const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                throw new Error(firstErr || json.message || 'Gagal mengunggah arsip KMB.');
            }
            KMB_STATE = json.data;
            document.getElementById('form-kmb-upload').reset();
            renderAllKmb();
            notifyKmb(json.message);
            switchKmbModule('dashboard');
        } catch (err) { notifyKmb(err.message, true); } finally { btn.disabled = false; }
    }

    async function verifyKmbArchiveIntegrity(id) {
        try {
            const res = await fetch(`${KMB_ROUTES.archivesBase}/${id}/verify`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memverifikasi integritas file.');
            const idx = (KMB_STATE.archives || []).findIndex(x => x.id === id);
            if (idx > -1 && json.archive) KMB_STATE.archives[idx] = json.archive;
            notifyKmb(`Integritas: ${json.verification.label}`, json.verification.status === 'corrupted' || json.verification.status === 'missing');
            openKmbDetail(id);
            const auditBox = document.getElementById('kdet-integrity-audit-box');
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
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function deleteKmbArchive(id) {
        if (!confirm('Hapus arsip KMB ini?')) return;
        try {
            const res = await fetch(`${KMB_ROUTES.archivesBase}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() } });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus.');
            KMB_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalKmbDetail'))?.hide();
            renderAllKmb();
            notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleCreateKmbCategory(e) {
        e.preventDefault();
        try {
            const res = await fetch(KMB_ROUTES.categoriesStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
                body: JSON.stringify({ name: document.getElementById('kcat-name').value.trim(), color: document.getElementById('kcat-color').value, description: document.getElementById('kcat-desc').value.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            KMB_STATE = json.data; e.target.reset(); renderAllKmb(); notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function deleteKmbCategory(id) {
        if (!confirm('Hapus kategori KMB ini?')) return;
        try {
            const res = await fetch(`${KMB_ROUTES.categoriesBase}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() } });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            KMB_STATE = json.data; renderAllKmb(); notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleCreateKmbFolder(e) {
        e.preventDefault();
        try {
            const res = await fetch(KMB_ROUTES.foldersStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
                body: JSON.stringify({ name: document.getElementById('kfol-name').value.trim(), description: document.getElementById('kfol-desc').value.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            KMB_STATE = json.data; e.target.reset(); renderAllKmb(); notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleCreateKmbLoan(e) {
        e.preventDefault();
        try {
            const res = await fetch(KMB_ROUTES.loansStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
                body: JSON.stringify({
                    kmb_archive_id: Number(document.getElementById('kloan-archive').value),
                    borrower_name: document.getElementById('kloan-borrower').value.trim(),
                    borrower_unit: document.getElementById('kloan-unit').value.trim(),
                    borrowed_at: document.getElementById('kloan-date').value,
                    due_date: document.getElementById('kloan-due').value,
                    purpose: document.getElementById('kloan-purpose').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            KMB_STATE = json.data; e.target.reset(); renderAllKmb(); notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleConfirmKmbReturn(e) {
        e.preventDefault();
        const id = document.getElementById('kret-id').value;
        try {
            const res = await fetch(`${KMB_ROUTES.loansBase}/${id}/return`, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
                body: JSON.stringify({
                    returned_at: document.getElementById('kret-date').value,
                    return_condition: document.getElementById('kret-cond').value,
                    return_notes: document.getElementById('kret-notes').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            KMB_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalKmbReturn'))?.hide();
            renderAllKmb(); notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }

    async function handleCreateKmbUser(e) {
        e.preventDefault();
        try {
            const res = await fetch(KMB_ROUTES.usersStore, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getKmbCsrf() },
                body: JSON.stringify({
                    name: document.getElementById('kusr-name').value.trim(),
                    username: document.getElementById('kusr-username').value.trim(),
                    email: document.getElementById('kusr-email').value.trim(),
                    role: document.getElementById('kusr-role').value,
                    password: document.getElementById('kusr-pass').value,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message);
            KMB_STATE = json.data; e.target.reset(); renderAllKmb(); notifyKmb(json.message);
        } catch (err) { notifyKmb(err.message, true); }
    }
</script>
