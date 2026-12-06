<script>
    let NEWS_STATE = @json($initialData);
    let NEWS_AUTH = @json($isAuthenticated);
    let ACTIVE_MODULE = 'dashboard';
    let ACTIVE_FOLDER_ID = null;
    let ACTIVE_FOLDER_PAKET = null;
    let ACTIVE_COLLECTION_PAKET = 'all';
    let ACTIVE_BUKTI_PAKET = 'all';

    const NEWS_ROUTES = {
        login: @json(route('berita.auth.login')),
        logout: @json(route('berita.auth.logout')),
        archivesStore: @json(route('api.berita.archives.store')),
        archivesBase: @json(url('/api/berita/archives')),
        categoriesStore: @json(route('api.berita.categories.store')),
        categoriesBase: @json(url('/api/berita/categories')),
        foldersStore: @json(route('api.berita.folders.store')),
        loansStore: @json(route('api.berita.loans.store')),
        loansBase: @json(url('/api/berita/loans')),
        usersStore: @json(route('api.berita.users.store')),
        usersBase: @json(url('/api/berita/users')),
        reportPdf: @json(route('berita.report.pdf')),
    };

    const NEWS_ROLES_MAP = @json($newsRoles);

    const COLLECTION_CONFIG = {
        video: { title: 'Arsip Video Berita', subtitle: 'Koleksi video hasil peliputan Unit Kerja Berita TVRI Maluku (HTML5 Video Player)', filter: a => a.media_type === 'video' },
        audio: { title: 'Arsip Audio', subtitle: 'Rekaman wawancara dan audio berita (HTML5 Audio Player)', filter: a => a.media_type === 'audio' },
        foto: { title: 'Arsip Foto Jurnalistik', subtitle: 'Dokumentasi foto liputan reporter dan kamerawan TVRI Maluku', filter: a => a.media_type === 'foto' },
        berita: { title: 'Arsip Berita', subtitle: 'Dokumentasi berita yang diproduksi dan ditayangkan', filter: a => a.archive_section === 'berita' || a.media_type === 'dokumen' },
        live_report: { title: 'Arsip Live Report', subtitle: 'Dokumentasi siaran langsung dan breaking news lapangan', filter: a => a.archive_section === 'live_report' },
        konferensi_pers: { title: 'Arsip Kunjungan Kepala Negara dan Pejabat Negara', subtitle: 'Dokumentasi liputan kunjungan Kepala Negara, Wakil Presiden, Menteri, dan Pejabat Negara di Maluku', filter: a => a.archive_section === 'konferensi_pers' },
        wawancara: { title: 'Arsip Wawancara', subtitle: 'Rekaman wawancara narasumber eksklusif', filter: a => a.archive_section === 'wawancara' },
        investigasi: { title: 'Arsip Investigasi (Akses Terbatas)', subtitle: 'Dokumentasi liputan investigatif dengan pembatasan hak akses redaksi', filter: a => a.archive_section === 'investigasi' || a.is_restricted, restricted: true },
    };

    const MODULE_TITLES = {
        dashboard: ['Dashboard Arsip Unit Kerja Berita', 'Statistik, grafik pertumbuhan, kontribusi reporter, dan aktivitas pengarsipan terbaru'],
        kategori: ['Tambah Paket Berita', 'Kelola daftar nama paket berita dan unggah arsip langsung sesuai nama paket'],
        folder: ['Folder Paket Berita', 'Kelompokkan dan telusuri arsip otomatis dalam folder sesuai nama paket (mis. Paket Inspirasi Indonesia)'],
        pencarian: ['Pencarian Arsip', 'Pencarian lanjutan berdasarkan 18 metadata arsip audio visual'],
        upload: ['Upload Arsip Baru', 'Unggah video, audio, foto jurnalistik, dan dokumen berita ke penyimpanan privat'],
        bukti_tayang: ['Bukti Tayang Berita', 'Verifikasi dan dokumentasi bukti penayangan berita Unit Kerja Berita TVRI Maluku'],
        metadata: ['Meta Data Unit Kerja Berita', 'Indeks 18 metadata teknis dan jurnalistik arsip berita TVRI Maluku'],
        peminjaman: ['Peminjaman Arsip', 'Pengelolaan dan pencatatan peminjaman arsip berita antar unit'],
        pengembalian: ['Pengembalian Arsip', 'Verifikasi dan pencatatan pengembalian arsip yang dipinjam'],
        laporan: ['Laporan Arsip', 'Rekapitulasi data, cetak PDF resmi, dan backup database keamanan'],
        pengguna: ['Manajemen Pengguna', 'Pengaturan akun pengguna dan 9 hak akses jabatan Unit Kerja Berita'],
    };

    let chartGrowth = null;
    let chartProduction = null;
    let chartReporters = null;

    function getNewsCsrf() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }
    function setNewsCsrf(t) {
        if (t) document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', t);
    }
    function esc(s) {
        if (s === null || s === undefined) return '';
        return String(s).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }
    function fmtBytes(bytes) {
        const b = Number(bytes || 0);
        if (b < 1024) return b + ' B';
        if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
        if (b < 1024 * 1024 * 1024) return (b / (1024 * 1024)).toFixed(2) + ' MB';
        return (b / (1024 * 1024 * 1024)).toFixed(2) + ' GB';
    }
    function hasNewsPerm(perm) {
        return !!(NEWS_STATE.user && NEWS_STATE.user.permissions && NEWS_STATE.user.permissions[perm]);
    }
    function notifyNews(msg, isError = false) {
        const toastEl = document.getElementById('newsToast');
        const body = document.getElementById('newsToastBody');
        toastEl.className = `toast align-items-center border-0 ${isError ? 'text-bg-danger' : 'text-bg-dark'}`;
        body.textContent = msg;
        bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3200 }).show();
    }

    window.addEventListener('DOMContentLoaded', () => {
        const today = new Date().toISOString().slice(0, 10);
        ['up-coverage-date', 'up-production-date', 'loan-date', 'ret-date'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = today;
        });
        const dueEl = document.getElementById('loan-due');
        if (dueEl) {
            const d = new Date();
            d.setDate(d.getDate() + 7);
            dueEl.value = d.toISOString().slice(0, 10);
        }
        initRealtimeNewsYears();
        setInterval(initRealtimeNewsYears, 60000);
        if (NEWS_AUTH) {
            renderAllNewsroom();
        }
    });

    function toggleNewsSidebar() {
        document.getElementById('news-sidebar').classList.toggle('show');
        document.getElementById('news-sidebar-backdrop').classList.toggle('d-none');
    }

    function switchNewsModule(mod) {
        ACTIVE_MODULE = mod;
        document.querySelectorAll('.news-module').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.news-nav-item').forEach(btn => btn.classList.remove('active'));
        document.getElementById(`nnav-${mod}`)?.classList.add('active');

        if (COLLECTION_CONFIG[mod]) {
            ACTIVE_COLLECTION_PAKET = 'all';
            document.getElementById('news-mod-collection').classList.remove('d-none');
            document.getElementById('news-header-title').textContent = COLLECTION_CONFIG[mod].title;
            document.getElementById('news-header-subtitle').textContent = COLLECTION_CONFIG[mod].subtitle;
            renderActiveCollection();
        } else {
            document.getElementById(`news-mod-${mod}`)?.classList.remove('d-none');
            const meta = MODULE_TITLES[mod] || ['Newsroom Archive', 'Unit Kerja Berita TVRI Maluku'];
            document.getElementById('news-header-title').textContent = meta[0];
            document.getElementById('news-header-subtitle').textContent = meta[1];
            if (mod === 'dashboard') renderDashboardCharts();
        }

        if (window.innerWidth < 992) {
            document.getElementById('news-sidebar').classList.remove('show');
            document.getElementById('news-sidebar-backdrop').classList.add('d-none');
        }
    }

    function quickFillNewsGate(u) {
        document.getElementById('news-gate-user').value = u;
        document.getElementById('news-gate-pass').value = 'tvri2026';
    }
    function fillNewsRoleSwitch(u) {
        document.getElementById('news-switch-user').value = u;
        document.getElementById('news-switch-pass').value = 'tvri2026';
    }

    async function doNewsLogin(username, password) {
        const res = await fetch(NEWS_ROUTES.login, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
            body: JSON.stringify({ username, password }),
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Login gagal.');
        setNewsCsrf(json.csrf_token);
        NEWS_STATE = json.data;
        NEWS_AUTH = true;
        return json;
    }

    async function handleNewsGateLogin(e) {
        e.preventDefault();
        try {
            const json = await doNewsLogin(document.getElementById('news-gate-user').value.trim(), document.getElementById('news-gate-pass').value);
            document.getElementById('news-auth-gate').classList.add('d-none');
            document.getElementById('news-auth-gate').classList.remove('d-flex');
            document.getElementById('news-app-shell').classList.remove('d-none');
            document.getElementById('news-app-shell').classList.add('d-flex');
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleNewsRoleSwitch(e) {
        e.preventDefault();
        try {
            const json = await doNewsLogin(document.getElementById('news-switch-user').value.trim(), document.getElementById('news-switch-pass').value);
            bootstrap.Modal.getInstance(document.getElementById('modalNewsSwitchRole'))?.hide();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleNewsLogout() {
        try {
            const res = await fetch(NEWS_ROUTES.logout, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
            });
            const json = await res.json();
            if (json.csrf_token) setNewsCsrf(json.csrf_token);
        } catch {}
        NEWS_AUTH = false;
        document.getElementById('news-app-shell').classList.add('d-none');
        document.getElementById('news-app-shell').classList.remove('d-flex');
        document.getElementById('news-auth-gate').classList.remove('d-none');
        document.getElementById('news-auth-gate').classList.add('d-flex');
        notifyNews('Anda telah keluar dari Newsroom Archive.');
    }

    function applyNewsPermissions() {
        if (NEWS_STATE.user) {
            document.getElementById('news-user-name').textContent = NEWS_STATE.user.name;
            document.getElementById('news-user-role').textContent = NEWS_STATE.user.role_label;
            const upRep = document.getElementById('up-reporter');
            if (upRep && !upRep.value) upRep.value = NEWS_STATE.user.name;
        }
        document.querySelectorAll('[data-news-perm]').forEach(el => {
            const p = el.getAttribute('data-news-perm');
            el.classList.toggle('d-none', !hasNewsPerm(p));
        });
    }

    function cleanNewsFolderName(name) {
        return String(name || '').replace(/\s*\b20\d{2}\b\s*/g, ' ').replace(/\s{2,}/g, ' ').trim();
    }
    function realtimeNewsFolderPath(path) {
        const yr = String(new Date().getFullYear());
        const raw = String(path || `/${yr}`);
        return raw.replace(/\/20\d{2}(?=\/|$)/g, `/${yr}`);
    }

    function populateNewsSelects() {
        const cats = NEWS_STATE.categories || [];
        const folders = NEWS_STATE.folders || [];
        const archives = NEWS_STATE.archives || [];

        const searchCat = document.getElementById('search-meta-category');
        if (searchCat) searchCat.innerHTML = `<option value="all">Semua Kategori</option>` + cats.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
        const upCatList = document.getElementById('up-category-list');
        if (upCatList) upCatList.innerHTML = cats.map(c => `<option value="${esc(c.name)}"></option>`).join('');

        const upFol = document.getElementById('up-folder');
        if (upFol) upFol.innerHTML = `<option value="">-- Root Arsip --</option>` + folders.map(f => `<option value="${f.id}">${esc(cleanNewsFolderName(f.name))}</option>`).join('');

        const loanSel = document.getElementById('loan-archive-id');
        if (loanSel) loanSel.innerHTML = archives.map(a => `<option value="${a.id}">[${esc(a.archive_number)}] ${esc(a.title)}</option>`).join('');
    }

    function renderAllNewsroom() {
        applyNewsPermissions();
        populateNewsSelects();
        renderDashboardNews();
        if (COLLECTION_CONFIG[ACTIVE_MODULE]) renderActiveCollection();
        renderCategoriesTable();
        renderFolderExplorer();
        renderMetadataSearch();
        initRealtimeNewsYears();
        renderLoansAndReturns();
        renderNewsBuktiTayang();
        renderNewsMetadata();
        renderNewsReportTable();
        renderUsersTable();
    }

    // 1. DASHBOARD
    function renderDashboardNews() {
        const a = NEWS_STATE.analytics || {};
        document.getElementById('kpi-news-video').textContent = a.total_video ?? 0;
        document.getElementById('kpi-news-audio').textContent = a.total_audio ?? 0;
        document.getElementById('kpi-news-foto').textContent = a.total_foto ?? 0;
        document.getElementById('kpi-news-dokumen').textContent = a.total_dokumen ?? 0;
        document.getElementById('kpi-news-peliputan').textContent = a.total_peliputan ?? 0;
        document.getElementById('kpi-news-recent').textContent = a.recent_added ?? 0;
        document.getElementById('kpi-news-storage').textContent = fmtBytes(a.total_storage_bytes ?? 0);

        const logsEl = document.getElementById('news-dashboard-logs');
        if (logsEl) {
            const logs = NEWS_STATE.logs || [];
            logsEl.innerHTML = logs.length ? logs.slice(0, 12).map(l => `
                <tr>
                    <td class="text-nowrap text-muted font-monospace" style="font-size:11px;">${esc(l.created_at)}</td>
                    <td>
                        <div class="fw-semibold text-navy">${esc(l.user_name)}</div>
                        <span class="badge bg-light text-dark border" style="font-size:10px;">${esc(l.user_role)}</span>
                    </td>
                    <td><span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span></td>
                    <td class="text-secondary">${esc(l.details)}</td>
                </tr>
            `).join('') : `<tr><td colspan="4" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>`;
        }

        renderDashboardCharts();
    }

    function renderDashboardCharts() {
        const a = NEWS_STATE.analytics || {};
        if (typeof Chart === 'undefined') return;

        const gRangeEl = document.getElementById('news-chart-growth-range');
        if (gRangeEl && a.growth_series?.range_label) {
            gRangeEl.textContent = a.growth_series.range_label;
        }

        const gCanvas = document.getElementById('news-chart-growth');
        if (gCanvas) {
            if (chartGrowth) chartGrowth.destroy();
            chartGrowth = new Chart(gCanvas, {
                type: 'line',
                data: {
                    labels: a.growth_series?.labels || [],
                    datasets: [{
                        label: 'Total Arsip Kumulatif',
                        data: a.growth_series?.data || [],
                        borderColor: '#0b1f3a',
                        backgroundColor: 'rgba(0, 90, 169, 0.14)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#e50914',
                        pointRadius: 4,
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }

        const pCanvas = document.getElementById('news-chart-production');
        if (pCanvas) {
            if (chartProduction) chartProduction.destroy();
            const prod = a.production_stats || {};
            chartProduction = new Chart(pCanvas, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(prod),
                    datasets: [{
                        data: Object.values(prod),
                        backgroundColor: ['#0b1f3a', '#e50914', '#0284c7', '#059669', '#d97706', '#7c3aed', '#475569'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
            });
        }

        const rCanvas = document.getElementById('news-chart-reporters');
        if (rCanvas) {
            if (chartReporters) chartReporters.destroy();
            const rep = a.reporter_stats || {};
            chartReporters = new Chart(rCanvas, {
                type: 'bar',
                data: {
                    labels: Object.keys(rep),
                    datasets: [{
                        label: 'Jumlah Liputan',
                        data: Object.values(rep),
                        backgroundColor: '#005aa9',
                        borderRadius: 6,
                    }]
                },
                options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });
        }
    }

    // 2-9. COLLECTIONS
    function renderActiveCollection() {
        const cfg = COLLECTION_CONFIG[ACTIVE_MODULE];
        if (!cfg) return;
        document.getElementById('collection-title').textContent = cfg.title;
        document.getElementById('collection-subtitle').textContent = cfg.subtitle;

        const deniedBox = document.getElementById('restricted-denied-box');
        const grid = document.getElementById('collection-grid');

        if (cfg.restricted && !hasNewsPerm('view_restricted')) {
            deniedBox.classList.remove('d-none');
            deniedBox.classList.add('d-flex');
            grid.innerHTML = '';
            return;
        }
        deniedBox.classList.add('d-none');
        deniedBox.classList.remove('d-flex');

        const q = (document.getElementById('collection-quick-search')?.value || '').trim().toLowerCase();
        let list = (NEWS_STATE.archives || []).filter(cfg.filter);
        if (q) {
            list = list.filter(a =>
                a.title.toLowerCase().includes(q) ||
                a.archive_number.toLowerCase().includes(q) ||
                a.reporter_name.toLowerCase().includes(q) ||
                (a.category_name || '').toLowerCase().includes(q) ||
                (a.keywords || '').toLowerCase().includes(q)
            );
        }

        // Urutkan otomatis berdasarkan penginputan Judul Berita (A-Z, numerik alami)
        list = [...list].sort((x, y) =>
            String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' })
        );

        // Ringkasan Nama Paket & Jumlah Paket (otomatis memasukkan semua paket dari Tambah Paket)
        const allForSummary = list;
        const summaryEl = document.getElementById('collection-paket-summary');
        if (summaryEl) {
            const paketCounts = {};
            (NEWS_STATE.categories || []).forEach(c => {
                const n = String(c.name || '').trim();
                if (n) paketCounts[n] = 0;
            });
            allForSummary.forEach(item => {
                const paketName = (item.category_name || '').trim();
                if (paketName && paketName.toLowerCase() !== 'umum' && paketName.toLowerCase() !== 'paket umum') {
                    paketCounts[paketName] = (paketCounts[paketName] || 0) + 1;
                }
            });
            delete paketCounts['Umum'];
            delete paketCounts['Paket Umum'];
            const hasAny = Object.keys(paketCounts).length > 0;
            if (hasAny) {
                if (ACTIVE_COLLECTION_PAKET !== 'all' && !(ACTIVE_COLLECTION_PAKET in paketCounts)) {
                    ACTIVE_COLLECTION_PAKET = 'all';
                }
                const paketBadges = Object.entries(paketCounts)
                    .sort((a, b) => a[0].localeCompare(b[0], 'id', { numeric: true, sensitivity: 'base' }))
                    .map(([name, count]) => {
                        const isActive = ACTIVE_COLLECTION_PAKET === name;
                        return `<button type="button" data-paket="${esc(name)}" onclick="filterCollectionPaket(this.dataset.paket)" class="badge border fw-semibold ${isActive ? 'bg-danger text-white border-danger' : 'bg-white text-navy'}" style="cursor:pointer;" title="Buka folder ${esc(formatPaketFolderLabel(name))}"><i class="fas fa-folder${isActive ? '-open' : ''} me-1 text-warning"></i>${esc(formatPaketFolderLabel(name))}: <span class="${isActive ? 'text-white' : 'text-danger'}">${count}</span></button>`;
                    })
                    .join('');
                summaryEl.innerHTML = `
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        ${paketBadges}
                    </div>
                    <span class="text-muted" style="font-size:11px;"><i class="fas fa-arrow-down-a-z me-1 text-primary"></i>Urutan Nama File: Judul Berita (A–Z)</span>
                `;
                summaryEl.classList.remove('d-none');
            } else {
                summaryEl.innerHTML = '';
                summaryEl.classList.add('d-none');
            }
        }

        if (ACTIVE_COLLECTION_PAKET !== 'all') {
            list = list.filter(item => (item.category_name || 'Umum').trim() === ACTIVE_COLLECTION_PAKET);
        }

        const emptyBtn = (ACTIVE_COLLECTION_PAKET !== 'all' && hasNewsPerm('upload_archive'))
            ? `<div class="mt-2"><button type="button" data-paket="${esc(ACTIVE_COLLECTION_PAKET)}" onclick="uploadToNewsPaket(this.dataset.paket)" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-cloud-arrow-up me-1"></i> Upload ke ${esc(formatPaketFolderLabel(ACTIVE_COLLECTION_PAKET))}</button></div>`
            : '';

        grid.innerHTML = list.length ? list.map((a, idx) => buildArchiveCard(a, idx)).join('')
            : `<div class="col-12 text-center py-5 text-muted small"><i class="fas fa-folder-open fs-2 mb-2 d-block text-warning"></i>Belum ada arsip pada ${ACTIVE_COLLECTION_PAKET !== 'all' ? esc(formatPaketFolderLabel(ACTIVE_COLLECTION_PAKET)) : 'koleksi ini'}.${emptyBtn}</div>`;
    }

    function filterCollectionPaket(paketName) {
        ACTIVE_COLLECTION_PAKET = (ACTIVE_COLLECTION_PAKET === paketName) ? 'all' : (paketName || 'all');
        renderActiveCollection();
    }

    function openUploadFromNewsCollection() {
        if (ACTIVE_COLLECTION_PAKET && ACTIVE_COLLECTION_PAKET !== 'all' && ACTIVE_COLLECTION_PAKET !== 'Umum') {
            uploadToNewsPaket(ACTIVE_COLLECTION_PAKET);
        } else {
            switchNewsModule('upload');
            document.getElementById('up-title')?.focus();
        }
    }

    const NEWS_FALLBACK_THUMB = 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=600&auto=format&fit=crop';

    function isNewsImageArchive(a) {
        if (!a) return false;
        if (a.is_image_media) return true;
        if (/^image\//i.test(a.mime_type || '')) return true;
        const fmt = String(a.file_format || '').toUpperCase();
        if (['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'BMP', 'SVG'].includes(fmt)) return true;
        return /\.(jpe?g|png|gif|webp|bmp|svg)(\?.*)?$/i.test(a.media_url || a.original_filename || '');
    }

    function getNewsThumbUrl(a) {
        if (!a) return '';
        if (a.thumbnail_url) return a.thumbnail_url;
        if (isNewsImageArchive(a) && a.media_url) return a.media_url;
        return '';
    }

    function buildOrderedNewsFileName(a, idx) {
        const seq = String((idx ?? 0) + 1).padStart(2, '0');
        const cleanTitle = String(a.title || 'Tanpa_Judul')
            .trim()
            .replace(/\s+/g, '_')
            .replace(/[^A-Za-z0-9_\-]/g, '');
        const ext = String(a.file_format || 'file').toLowerCase().replace(/[^a-z0-9]/g, '') || 'file';
        return `${seq}_${cleanTitle || 'Arsip'}.${ext}`;
    }

    function canEditNewsArchive(a) {
        if (!a || !NEWS_STATE.user) return false;
        if (hasNewsPerm('edit_any_archive')) return true;
        return hasNewsPerm('edit_own_archive') && NEWS_STATE.user.id === a.uploaded_by;
    }

    function openEditNewsArchive(id) {
        const a = (NEWS_STATE.archives || []).find(item => item.id === id);
        if (!a) return;
        const folSel = document.getElementById('ed-folder');
        if (folSel) {
            folSel.innerHTML = `<option value="">-- Root Arsip --</option>` + (NEWS_STATE.folders || []).map(f => `<option value="${f.id}">${esc(cleanNewsFolderName(f.name))}</option>`).join('');
            folSel.value = a.news_folder_id || '';
        }
        document.getElementById('news-edit-modal-title').innerHTML = `<i class="fas fa-pen me-2 text-warning"></i>Edit Arsip Berita — ${esc(a.archive_number)}`;
        document.getElementById('ed-id').value = a.id;
        document.getElementById('ed-title').value = a.title || '';
        document.getElementById('ed-category').value = (a.category_name && a.category_name !== 'Umum') ? a.category_name : '';
        document.getElementById('ed-media-type').value = a.media_type || 'video';
        document.getElementById('ed-section').value = a.archive_section || 'berita';
        document.getElementById('ed-status').value = a.status || 'tersedia';
        document.getElementById('ed-coverage-date').value = a.coverage_date || '';
        document.getElementById('ed-production-date').value = a.production_date || '';
        document.getElementById('ed-broadcast-date').value = a.broadcast_date || '';
        document.getElementById('ed-reporter').value = a.reporter_name || '';
        document.getElementById('ed-cameraman').value = a.cameraman_name || '';
        document.getElementById('ed-editor').value = a.editor_name || '';
        document.getElementById('ed-source').value = a.source_person || '';
        document.getElementById('ed-location').value = a.location || '';
        document.getElementById('ed-duration').value = a.media_duration || '';
        document.getElementById('ed-format').value = a.file_format || '';
        document.getElementById('ed-external-url').value = a.external_media_url || '';
        document.getElementById('ed-keywords').value = a.keywords || '';
        document.getElementById('ed-description').value = a.description || '';
        document.getElementById('ed-restricted').checked = !!a.is_restricted;
        const mf = document.getElementById('ed-media-file'); if (mf) mf.value = '';
        const tf = document.getElementById('ed-thumb-file'); if (tf) tf.value = '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalNewsEdit')).show();
    }

    async function handleUpdateNewsArchive(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-news-edit-submit');
        btn.disabled = true;
        const id = document.getElementById('ed-id').value;
        const fd = new FormData();
        fd.append('title', document.getElementById('ed-title').value.trim());
        const catInput = (document.getElementById('ed-category')?.value || '').trim();
        if (catInput) {
            const matchedCat = (NEWS_STATE.categories || []).find(c => String(c.name || '').trim().toLowerCase() === catInput.toLowerCase());
            if (matchedCat) fd.append('news_category_id', matchedCat.id);
            else fd.append('category_name', catInput);
        }
        const folId = document.getElementById('ed-folder').value;
        if (folId) fd.append('news_folder_id', folId);
        fd.append('media_type', document.getElementById('ed-media-type').value);
        fd.append('archive_section', document.getElementById('ed-section').value);
        fd.append('status', document.getElementById('ed-status').value);
        fd.append('coverage_date', document.getElementById('ed-coverage-date').value);
        if (document.getElementById('ed-production-date').value) fd.append('production_date', document.getElementById('ed-production-date').value);
        if (document.getElementById('ed-broadcast-date').value) fd.append('broadcast_date', document.getElementById('ed-broadcast-date').value);
        fd.append('reporter_name', document.getElementById('ed-reporter').value.trim());
        fd.append('cameraman_name', document.getElementById('ed-cameraman').value.trim());
        fd.append('editor_name', document.getElementById('ed-editor').value.trim());
        fd.append('source_person', document.getElementById('ed-source').value.trim());
        fd.append('location', document.getElementById('ed-location').value.trim());
        fd.append('media_duration', document.getElementById('ed-duration').value.trim());
        fd.append('file_format', document.getElementById('ed-format').value.trim());
        fd.append('keywords', document.getElementById('ed-keywords').value.trim());
        fd.append('description', document.getElementById('ed-description').value.trim());
        fd.append('is_restricted', document.getElementById('ed-restricted').checked ? '1' : '0');
        const extUrl = (document.getElementById('ed-external-url')?.value || '').trim();
        if (extUrl) fd.append('external_media_url', extUrl);
        const mediaFile = document.getElementById('ed-media-file')?.files?.[0];
        if (mediaFile) fd.append('media_file', mediaFile);
        const thumbFile = document.getElementById('ed-thumb-file')?.files?.[0];
        if (thumbFile) fd.append('thumbnail_file', thumbFile);

        try {
            const res = await fetch(`${NEWS_ROUTES.archivesBase}/${id}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                throw new Error(firstErr || json.message || 'Gagal memperbarui arsip.');
            }
            NEWS_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalNewsEdit'))?.hide();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        } finally {
            btn.disabled = false;
        }
    }

    function buildArchiveCard(a, idx = 0) {
        const mediaIcon = a.media_type === 'video' ? 'fa-play-circle text-danger'
            : a.media_type === 'audio' ? 'fa-volume-high text-primary'
            : a.media_type === 'foto' ? 'fa-image text-success'
            : 'fa-file-pdf text-warning';
        const thumb = getNewsThumbUrl(a) || NEWS_FALLBACK_THUMB;
        const statusCls = a.status === 'dipinjam' ? 'text-bg-warning' : a.status === 'terbatas' ? 'text-bg-danger' : 'text-bg-success';
        const seqLabel = String(idx + 1).padStart(2, '0');
        const paketName = a.category_name || 'Paket Umum';
        const orderedFileName = buildOrderedNewsFileName(a, idx);

        return `
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card border shadow-sm h-100 overflow-hidden" style="cursor:pointer;" onclick="openArchiveDetail(${a.id})">
                    <div class="position-relative archive-card-thumb-wrap">
                        <img src="${esc(thumb)}" onerror="this.onerror=null;this.src='${NEWS_FALLBACK_THUMB}';" class="archive-card-thumb" alt="${esc(a.title)}">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-1 font-monospace" style="font-size:9.5px;">#${seqLabel} • ${esc(a.archive_number)}</span>
                        <span class="badge ${statusCls} position-absolute top-0 end-0 m-1" style="font-size:9.5px;">${esc(a.status_label)}</span>
                        <span class="badge bg-navy position-absolute bottom-0 end-0 m-1" style="font-size:9.5px;">${esc(a.file_format)} • ${esc(a.media_duration || '-')}</span>
                    </div>
                    <div class="card-body d-flex flex-column" style="padding:10px 12px;">
                        <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
                            <span class="badge text-bg-light border text-navy text-truncate" style="font-size:9.5px;"><i class="fas ${mediaIcon} me-1"></i>${esc(a.media_type_label)}</span>
                            <small class="text-muted flex-shrink-0" style="font-size:10px;">${esc(a.coverage_date || '-')}</small>
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1" style="font-size:10.5px;">
                            <span class="badge bg-navy-subtle text-navy border" style="font-size:9.5px;"><i class="fas fa-box-archive me-1 text-danger"></i>Paket: ${esc(paketName)}</span>
                        </div>
                        <h6 class="fw-bold text-navy mb-1" style="font-size:12.5px; line-height:1.3;">${esc(a.title)}</h6>
                        <div class="font-monospace text-primary bg-light border rounded px-2 py-1 mb-1 text-truncate" style="font-size:10px;" title="Nama File: ${esc(orderedFileName)}">
                            <i class="fas fa-file-signature me-1 text-muted"></i>${esc(orderedFileName)}
                        </div>
                        <p class="text-muted small mb-2" style="font-size:11px; line-height:1.35;">${esc((a.description || '').slice(0, 85))}${(a.description || '').length > 85 ? '...' : ''}</p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-1" style="font-size:10.5px;">
                            <span class="text-secondary text-truncate"><i class="fas fa-user-pen me-1"></i>${esc(a.reporter_name)}</span>
                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                ${canEditNewsArchive(a) ? `<button type="button" onclick="event.stopPropagation(); openEditNewsArchive(${a.id})" class="badge text-bg-light border text-navy" title="Edit Arsip"><i class="fas fa-pen"></i></button>` : ''}
                                ${a.external_media_url ? `<a href="${esc(a.external_media_url)}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" class="badge text-bg-primary text-decoration-none" title="Buka Tautan Media Eksternal"><i class="fas fa-link me-1"></i>Link</a>` : ''}
                                <span class="fw-bold text-danger">Putar &amp; Detail <i class="fas fa-angle-right"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // DETAIL MODAL WITH HTML5 VIDEO & AUDIO PLAYER + 18 METADATA
    function openArchiveDetail(id) {
        const a = (NEWS_STATE.archives || []).find(item => item.id === id);
        if (!a) return;

        document.getElementById('det-archive-number').textContent = a.archive_number;
        document.getElementById('det-status-badge').textContent = a.status_label;
        document.getElementById('det-title').textContent = a.title;
        document.getElementById('det-description').textContent = a.description || '-';

        const kwBox = document.getElementById('det-keywords');
        const kws = (a.keywords || '').split(',').map(s => s.trim()).filter(Boolean);
        kwBox.innerHTML = kws.length ? kws.map(k => `<span class="badge text-bg-secondary">#${esc(k)}</span>`).join('') : '<span class="text-muted">-</span>';

        const playerBox = document.getElementById('det-media-player-box');
        const extLink = a.external_media_url || '';
        const primaryUrl = a.media_url || extLink;
        const thumbUrl = getNewsThumbUrl(a);
        const isImage = isNewsImageArchive(a);
        const isDriveUrl = /drive\.google\.com/i.test(primaryUrl);
        const driveFileMatch = primaryUrl.match(/drive\.google\.com\/file\/d\/([^\/?#]+)/i);
        const ytMatch = primaryUrl.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/shorts\/)([A-Za-z0-9_-]{6,})/i);

        if (a.is_private_file && isImage && a.media_url) {
            playerBox.innerHTML = `
                <div class="w-100 text-center">
                    <img src="${esc(a.media_url)}" class="img-fluid w-100" style="max-height:360px; object-fit:contain;" alt="${esc(a.title)}">
                    ${extLink ? `<div class="p-2 bg-black bg-opacity-50 d-flex justify-content-center"><a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning text-dark fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Media Eksternal</a></div>` : ''}
                </div>`;
        } else if (ytMatch) {
            playerBox.innerHTML = `<iframe src="https://www.youtube.com/embed/${esc(ytMatch[1])}" class="w-100 border-0" style="height:340px;" allowfullscreen></iframe>`;
        } else if (driveFileMatch) {
            playerBox.innerHTML = `<iframe src="https://drive.google.com/file/d/${esc(driveFileMatch[1])}/preview" class="w-100 border-0" style="height:340px;" allow="autoplay"></iframe>`;
        } else if (isDriveUrl) {
            playerBox.innerHTML = thumbUrl ? `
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
        } else if (a.media_type === 'video' && primaryUrl && !isImage) {
            playerBox.innerHTML = `<video controls playsinline class="w-100" style="max-height:360px;" poster="${esc(thumbUrl)}"><source src="${esc(primaryUrl)}" type="${esc(a.mime_type || 'video/mp4')}">Browser Anda tidak mendukung HTML5 Video Player.</video>`;
        } else if (a.media_type === 'audio' && primaryUrl) {
            playerBox.innerHTML = `
                <div class="p-4 text-center w-100">
                    <i class="fas fa-waveform-lines fa-3x text-danger mb-3"></i>
                    <div class="fw-bold mb-1">${esc(a.original_filename || a.title)}</div>
                    <div class="small text-white-50 mb-3">HTML5 Audio Player • Durasi ${esc(a.media_duration || '-')}</div>
                    <audio controls class="w-100"><source src="${esc(primaryUrl)}" type="${esc(a.mime_type || 'audio/mpeg')}">Browser tidak mendukung HTML5 Audio Player.</audio>
                </div>`;
        } else if ((a.media_type === 'foto' || isImage) && (primaryUrl || thumbUrl)) {
            playerBox.innerHTML = `<img src="${esc(isImage ? (a.media_url || thumbUrl) : (thumbUrl || primaryUrl))}" class="img-fluid w-100" style="max-height:360px; object-fit:contain;" alt="${esc(a.title)}">`;
        } else if (thumbUrl) {
            playerBox.innerHTML = `
                <div class="w-100 text-center">
                    <img src="${esc(thumbUrl)}" class="img-fluid w-100" style="max-height:310px; object-fit:contain;" alt="${esc(a.title)}">
                    ${primaryUrl ? `<div class="p-2 bg-black bg-opacity-75"><a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka / Unduh Media</a></div>` : ''}
                </div>`;
        } else {
            playerBox.innerHTML = `
                <div class="p-4 text-center">
                    <i class="fas fa-file-lines fa-3x text-warning mb-2"></i>
                    <div class="fw-bold">${esc(a.original_filename || a.title)}</div>
                    <div class="small text-white-50 mb-3">${esc(a.file_format)} • ${fmtBytes(a.file_size)}</div>
                    ${primaryUrl ? `<a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red"><i class="fas fa-external-link-alt me-1"></i> Buka / Unduh Dokumen</a>` : ''}
                </div>`;
        }

        const metaRows = [
            ['1. Nomor Arsip', esc(a.archive_number)],
            ['2. Kode Klasifikasi', `<span class="font-monospace fw-bold">${esc(a.classification_code || 'BR.01')}</span>`],
            ['3. Judul Berita', esc(a.title)],
            ['4. Kategori Berita', esc(a.category_name)],
            ['5. Tanggal Peliputan', esc(a.coverage_date || '-')],
            ['6. Tanggal Produksi', esc(a.production_date || '-')],
            ['7. Tanggal Penayangan', esc(a.broadcast_date || '-')],
            ['8. Nama Reporter / PJ', esc(`${a.reporter_name}${a.responsible_person && a.responsible_person !== a.reporter_name ? ' (PJ: ' + a.responsible_person + ')' : ''}`)],
            ['9. Nama Kamerawan / Editor', esc(`${a.cameraman_name || '-'} / ${a.editor_name || '-'}`)],
            ['10. Narasumber / Lokasi', esc(`${a.source_person || '-'} • ${a.location || '-'}`)],
            ['11. Durasi / Format / Resolusi', esc(`${a.media_duration || '-'} • ${a.file_format} • ${a.resolution || '1920 × 1080'} (${fmtBytes(a.file_size)})`)],
            ['12. Klasifikasi Keamanan', `<span class="badge ${a.security_classification === 'biasa' ? 'text-bg-success' : 'text-bg-danger'}">${esc(a.security_classification_label || 'Biasa / Terbuka')}</span>`],
            ['13. Retensi JRA (Aktif/Inaktif)', `${esc(a.active_retention_years ?? 2)} thn / ${esc(a.inactive_retention_years ?? 3)} thn (s/d ${esc(a.retention_until || '-')}) <span class="badge text-bg-${esc(a.retention_badge || 'success')} ms-1">${esc(a.retention_phase_label || 'Retensi Aktif')}</span>`],
            ['14. Nasib Akhir Arsip', `<span class="badge text-bg-secondary">${esc(a.final_disposition_label || 'Permanen')}</span>`],
            ['15. Hak Cipta / Lisensi', esc(a.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku')],
            ['16. Integritas SHA-256', a.file_checksum ? `<span class="font-monospace text-success" title="${esc(a.file_checksum)}">${esc(a.file_checksum_short)}</span>${a.checksum_verified_at ? ' <small class="text-muted">(' + esc(a.checksum_verified_at) + ')</small>' : ''}` : '<span class="text-muted">Tautan eksternal / belum dihitung</span>'],
            ['17. Folder & Status', esc(`${a.folder_path} • ${a.status_label}`)],
            ['18. Tautan & Seksi', extLink ? `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="text-primary fw-semibold text-break"><i class="fas fa-external-link-alt me-1"></i>${esc(extLink)}</a> (${esc(a.section_label)})` : `${a.is_private_file ? 'File Privat Server TVRI Maluku' : '-'} (${esc(a.section_label)})`],
        ];
        document.getElementById('det-metadata-table').innerHTML = metaRows.map(r => `<tr><th class="text-navy" style="width:42%;">${esc(r[0])}</th><td>${r[1]}</td></tr>`).join('');

        const auditBox = document.getElementById('det-integrity-audit-box');
        if (auditBox) {
            const itemLogs = (NEWS_STATE.logs || []).filter(l => l.target_label === a.archive_number).slice(0, 6);
            auditBox.classList.remove('d-none');
            auditBox.innerHTML = `
                <div class="p-2.5 bg-light rounded border small">
                    <div class="fw-bold text-navy mb-1"><i class="fas fa-shield-halved text-danger me-1"></i> Jejak Audit Arsip (${itemLogs.length})</div>
                    ${itemLogs.length ? itemLogs.map(l => `<div class="border-top pt-1 mt-1" style="font-size:11px;"><span class="font-monospace text-muted">${esc(l.created_at)}</span> • <strong>${esc(l.user_name)}</strong> <span class="badge bg-navy-subtle text-navy border">${esc(l.action)}</span> — ${esc(l.details)}</div>`).join('') : '<div class="text-muted" style="font-size:11px;">Belum ada riwayat akses spesifik untuk arsip ini.</div>'}
                </div>
            `;
        }

        const actionsEl = document.getElementById('det-action-buttons');
        let btns = '';
        if (extLink) {
            btns += `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning text-dark fw-bold"><i class="fas fa-external-link-alt me-1"></i> Buka Tautan Eksternal</a>`;
        }
        if (a.media_url && a.media_url !== extLink) {
            btns += `<a href="${esc(a.media_url)}?download=1" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy"><i class="fas fa-download me-1"></i> Unduh Media</a>`;
        }
        if (canEditNewsArchive(a)) {
            btns += `<button type="button" onclick="bootstrap.Modal.getInstance(document.getElementById('modalNewsDetail'))?.hide(); openEditNewsArchive(${a.id});" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen me-1"></i> Edit Arsip</button>`;
        }
        btns += `<button type="button" onclick="verifyNewsArchiveIntegrity(${a.id})" class="btn btn-sm btn-outline-success"><i class="fas fa-fingerprint me-1"></i> Verifikasi SHA-256</button>`;
        if (hasNewsPerm('delete_archive')) {
            btns += `<button onclick="deleteNewsArchive(${a.id})" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i> Hapus Arsip</button>`;
        }
        actionsEl.innerHTML = btns;

        const modalEl = document.getElementById('modalNewsDetail');
        modalEl.addEventListener('hidden.bs.modal', () => {
            document.getElementById('det-media-player-box').innerHTML = '';
        }, { once: true });
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    // 10. TAMBAH PAKET / KATEGORI BERITA
    function uploadToNewsPaket(paketName) {
        switchNewsModule('upload');
        const catInput = document.getElementById('up-category');
        if (catInput) catInput.value = paketName || '';
        document.getElementById('up-title')?.focus();
        notifyNews(`Form upload siap untuk paket "${paketName}".`);
    }

    function renderCategoriesTable() {
        const cats = [...(NEWS_STATE.categories || [])].sort((a, b) =>
            String(a.name || '').localeCompare(String(b.name || ''), 'id', { numeric: true, sensitivity: 'base' })
        );
        const canManage = hasNewsPerm('manage_categories');
        const canUpload = hasNewsPerm('upload_archive');
        const badge = document.getElementById('news-paket-total-badge');
        if (badge) badge.textContent = `${cats.length} Paket`;

        const tbody = document.getElementById('news-categories-table');
        if (!tbody) return;
        tbody.innerHTML = cats.length ? cats.map((c, idx) => `
            <tr>
                <td class="font-monospace text-muted fw-semibold">${String(idx + 1).padStart(2, '0')}</td>
                <td><span class="badge me-2" style="background:${esc(c.color)};">&nbsp;</span><strong>${esc(c.name)}</strong></td>
                <td class="text-muted">${esc(c.description || '-')}</td>
                <td class="text-center"><span class="badge text-bg-light border">${c.archives_count} arsip</span></td>
                <td class="text-end text-nowrap">
                    ${canUpload ? `<button type="button" data-paket="${esc(c.name)}" onclick="uploadToNewsPaket(this.dataset.paket)" class="btn btn-sm btn-tvri-red me-1" title="Upload arsip ke paket ini"><i class="fas fa-cloud-arrow-up me-1"></i> Upload</button>` : ''}
                    ${canManage ? `<button type="button" onclick="deleteCategory(${c.id})" class="btn btn-sm btn-outline-danger" title="Hapus paket"><i class="fas fa-trash"></i></button>` : ''}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada nama paket berita. Tambahkan paket baru di formulir sebelah kiri.</td></tr>`;
    }

    // 11. FOLDER PAKET EXPLORER
    function formatPaketFolderLabel(name) {
        const clean = String(name || 'Umum').trim();
        return /^paket\s+/i.test(clean) ? clean : `Paket ${clean}`;
    }

    function renderFolderExplorer() {
        const allArchives = NEWS_STATE.archives || [];
        const cats = [...(NEWS_STATE.categories || [])].sort((a, b) =>
            String(a.name || '').localeCompare(String(b.name || ''), 'id', { numeric: true, sensitivity: 'base' })
        );
        const folders = NEWS_STATE.folders || [];
        const tree = document.getElementById('news-folder-tree');
        if (!tree) return;

        const isAllActive = ACTIVE_FOLDER_ID === null && ACTIVE_FOLDER_PAKET === null;
        let html = `<button onclick="selectFolder(null)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${isAllActive ? 'active bg-navy border-navy' : ''}">
            <span><i class="fas fa-folder-open me-2 text-warning"></i>Semua Folder Paket</span>
            <span class="badge text-bg-light text-dark">${allArchives.length}</span>
        </button>`;

        // Folder otomatis berdasarkan Nama Paket / Kategori (seperti Paket Inspirasi Indonesia)
        if (cats.length) {
            html += `<div class="list-group-item bg-light text-uppercase fw-bold text-muted py-1" style="font-size:10px; letter-spacing:0.06em;">Folder Berdasarkan Nama Paket</div>`;
            html += cats.map(c => {
                const count = allArchives.filter(a => String(a.news_category_id) === String(c.id) || (a.category_name || '').toLowerCase() === (c.name || '').toLowerCase()).length;
                const active = ACTIVE_FOLDER_PAKET === c.name;
                return `<button type="button" data-paket="${esc(c.name)}" onclick="selectPaketFolder(this.dataset.paket)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${active ? 'active bg-navy border-navy' : ''}">
                    <span class="text-truncate"><i class="fas fa-folder${active ? '-open' : ''} me-2 text-warning"></i>${esc(formatPaketFolderLabel(c.name))}</span>
                    <span class="badge text-bg-light text-dark">${count}</span>
                </button>`;
            }).join('');
        }

        // Folder tambahan manual yang tidak duplikat dengan nama paket
        const catFolderNames = new Set(cats.flatMap(c => [String(c.name || '').toLowerCase(), formatPaketFolderLabel(c.name).toLowerCase()]));
        const extraFolders = folders.filter(f => !catFolderNames.has(String(f.name || '').toLowerCase()));
        if (extraFolders.length) {
            html += `<div class="list-group-item bg-light text-uppercase fw-bold text-muted py-1" style="font-size:10px; letter-spacing:0.06em;">Folder Penyimpanan Lainnya</div>`;
            html += extraFolders.map(f => `
                <button onclick="selectFolder(${f.id})" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${ACTIVE_FOLDER_ID === f.id ? 'active bg-navy border-navy' : ''}">
                    <span class="text-truncate"><i class="fas ${f.is_restricted ? 'fa-folder-minus text-danger' : 'fa-folder text-warning'} me-2"></i>${esc(f.name)}</span>
                    <span class="badge text-bg-light text-dark">${f.archives_count}</span>
                </button>
            `).join('');
        }
        tree.innerHTML = html;

        let list = allArchives;
        let titleText = 'Semua Folder Paket';
        let pathText = `/${new Date().getFullYear()}`;

        if (ACTIVE_FOLDER_PAKET !== null) {
            const matchedCat = cats.find(c => c.name === ACTIVE_FOLDER_PAKET);
            titleText = formatPaketFolderLabel(ACTIVE_FOLDER_PAKET);
            pathText = `/${new Date().getFullYear()}/${ACTIVE_FOLDER_PAKET.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')}`;
            list = allArchives.filter(a =>
                (matchedCat && String(a.news_category_id) === String(matchedCat.id)) ||
                String(a.category_name || '').toLowerCase() === ACTIVE_FOLDER_PAKET.toLowerCase()
            );
        } else if (ACTIVE_FOLDER_ID !== null) {
            const activeFolder = folders.find(f => f.id === ACTIVE_FOLDER_ID);
            titleText = activeFolder ? cleanNewsFolderName(activeFolder.name) : 'Folder Arsip';
            pathText = activeFolder ? realtimeNewsFolderPath(activeFolder.path) : `/${new Date().getFullYear()}`;
            list = allArchives.filter(a => a.news_folder_id === ACTIVE_FOLDER_ID);
        }

        const q = (document.getElementById('folder-quick-search')?.value || '').trim().toLowerCase();
        if (q) {
            list = list.filter(a =>
                (a.title || '').toLowerCase().includes(q) ||
                (a.archive_number || '').toLowerCase().includes(q) ||
                (a.reporter_name || '').toLowerCase().includes(q) ||
                (a.category_name || '').toLowerCase().includes(q)
            );
        }

        list = [...list].sort((x, y) =>
            String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' })
        );

        document.getElementById('folder-active-title').innerHTML = `<i class="fas fa-folder-open text-warning me-2"></i>${esc(titleText)}`;
        document.getElementById('folder-active-path').textContent = pathText;
        document.getElementById('folder-items-count').textContent = `${list.length} berkas`;
        document.getElementById('folder-archives-list').innerHTML = list.length ? list.map((a, idx) => buildArchiveCard(a, idx)).join('')
            : `<div class="col-12 text-center py-4 text-muted small"><i class="fas fa-folder-open fs-3 mb-2 d-block text-warning"></i>Folder ini masih kosong. Klik <strong>Upload ke Folder</strong> untuk menambahkan file.</div>`;
    }

    function selectFolder(id) {
        ACTIVE_FOLDER_PAKET = null;
        ACTIVE_FOLDER_ID = id;
        renderFolderExplorer();
    }

    function selectPaketFolder(paketName) {
        ACTIVE_FOLDER_ID = null;
        ACTIVE_FOLDER_PAKET = paketName;
        renderFolderExplorer();
    }

    function uploadToActiveFolder() {
        switchNewsModule('upload');
        if (ACTIVE_FOLDER_PAKET) {
            const catInput = document.getElementById('up-category');
            if (catInput) catInput.value = ACTIVE_FOLDER_PAKET;
            notifyNews(`Siap upload file ke ${formatPaketFolderLabel(ACTIVE_FOLDER_PAKET)}.`);
        } else if (ACTIVE_FOLDER_ID) {
            const folSel = document.getElementById('up-folder');
            if (folSel) folSel.value = ACTIVE_FOLDER_ID;
            notifyNews('Siap upload file ke folder yang dipilih.');
        }
        document.getElementById('up-title')?.focus();
    }

    // 12. PENCARIAN METADATA
    function renderMetadataSearch() {
        const q = (document.getElementById('search-meta-q')?.value || '').trim().toLowerCase();
        const media = document.getElementById('search-meta-media')?.value || 'all';
        const cat = document.getElementById('search-meta-category')?.value || 'all';
        const crew = (document.getElementById('search-meta-crew')?.value || '').trim().toLowerCase();
        const status = document.getElementById('search-meta-status')?.value || 'all';

        let list = NEWS_STATE.archives || [];
        if (media !== 'all') list = list.filter(a => a.media_type === media);
        if (cat !== 'all') list = list.filter(a => String(a.news_category_id) === String(cat));
        if (status !== 'all') list = list.filter(a => a.status === status);
        if (crew) {
            list = list.filter(a =>
                (a.reporter_name || '').toLowerCase().includes(crew) ||
                (a.cameraman_name || '').toLowerCase().includes(crew) ||
                (a.editor_name || '').toLowerCase().includes(crew)
            );
        }
        if (q) {
            list = list.filter(a =>
                (a.archive_number || '').toLowerCase().includes(q) ||
                (a.title || '').toLowerCase().includes(q) ||
                (a.keywords || '').toLowerCase().includes(q) ||
                (a.location || '').toLowerCase().includes(q) ||
                (a.source_person || '').toLowerCase().includes(q) ||
                (a.description || '').toLowerCase().includes(q)
            );
        }

        document.getElementById('search-result-count').textContent = `${list.length} arsip`;
        document.getElementById('search-results-tbody').innerHTML = list.length ? list.map(a => `
            <tr>
                <td>
                    <div class="font-monospace fw-bold text-danger" style="font-size:11px;">${esc(a.archive_number)}</div>
                    <div class="fw-bold text-navy">${esc(a.title)}</div>
                </td>
                <td>
                    <div>${esc(a.media_type_label)} (${esc(a.file_format)})</div>
                    <small class="text-muted">${esc(a.section_label)}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">
                    <div>Liput: ${esc(a.coverage_date || '-')}</div>
                    <div>Tayang: ${esc(a.broadcast_date || '-')}</div>
                </td>
                <td style="font-size:11px;">
                    <div>Rep: ${esc(a.reporter_name)}</div>
                    <div class="text-muted">Cam: ${esc(a.cameraman_name || '-')} | Ed: ${esc(a.editor_name || '-')}</div>
                </td>
                <td style="font-size:11px;">
                    <div>${esc(a.location || '-')}</div>
                    <div class="text-muted">${esc(a.source_person || '-')}</div>
                </td>
                <td><span class="badge ${a.status === 'dipinjam' ? 'text-bg-warning' : a.status === 'terbatas' ? 'text-bg-danger' : 'text-bg-success'}">${esc(a.status_label)}</span></td>
                <td class="text-end text-nowrap">
                    ${canEditNewsArchive(a) ? `<button type="button" onclick="openEditNewsArchive(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Arsip"><i class="fas fa-pen"></i></button>` : ''}
                    <button onclick="openArchiveDetail(${a.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-play me-1"></i> Detail</button>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ditemukan arsip yang cocok dengan filter metadata.</td></tr>`;
    }

    // 14 & 15. PEMINJAMAN & PENGEMBALIAN
    function renderLoansAndReturns() {
        const loans = NEWS_STATE.loans || [];
        const canLoans = hasNewsPerm('manage_loans');

        document.getElementById('news-loans-tbody').innerHTML = loans.length ? loans.map(l => `
            <tr>
                <td>
                    <div class="font-monospace fw-bold text-navy">${esc(l.loan_code)}</div>
                    <div class="text-muted">${esc(l.archive_number)} — ${esc(l.archive_title)}</div>
                </td>
                <td>
                    <div class="fw-semibold">${esc(l.borrower_name)}</div>
                    <small class="text-muted">${esc(l.borrower_unit)}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">
                    <div>Pinjam: ${esc(l.borrowed_at)}</div>
                    <div class="text-danger">Batas: ${esc(l.due_date)}</div>
                </td>
                <td>${esc(l.purpose)}</td>
                <td><span class="badge ${l.status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success'} text-uppercase">${esc(l.status)}</span></td>
            </tr>
        `).join('') : `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada catatan peminjaman.</td></tr>`;

        document.getElementById('news-returns-tbody').innerHTML = loans.length ? loans.map(l => `
            <tr>
                <td class="font-monospace fw-bold text-navy">${esc(l.loan_code)}</td>
                <td>
                    <div class="fw-semibold">${esc(l.archive_title)}</div>
                    <small class="text-muted font-monospace">${esc(l.archive_number)}</small>
                </td>
                <td>${esc(l.borrower_name)} <span class="text-muted">(${esc(l.borrower_unit)})</span></td>
                <td class="font-monospace">${esc(l.due_date)}</td>
                <td>
                    ${l.returned_at
                        ? `<div class="text-success fw-semibold">${esc(l.returned_at)} • ${esc(l.return_condition)}</div><small class="text-muted">${esc(l.return_notes || '')}</small>`
                        : `<span class="badge text-bg-warning">Masih Dipinjam</span>`}
                </td>
                <td class="text-end">
                    ${l.status === 'dipinjam' && canLoans
                        ? `<button onclick="openReturnModal(${l.id}, '${esc(l.loan_code)}', '${esc(l.archive_title)}')" class="btn btn-sm btn-success fw-bold"><i class="fas fa-check me-1"></i> Catat Kembali</button>`
                        : `<span class="text-muted small">${l.status === 'dikembalikan' ? 'Selesai' : 'Read-Only'}</span>`}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data pengembalian.</td></tr>`;
    }

    function openReturnModal(id, code, title) {
        document.getElementById('ret-loan-id').value = id;
        document.getElementById('ret-loan-info').textContent = `${code} — ${title}`;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalNewsReturn')).show();
    }

    // 16. LAPORAN
    function extractArchiveYear(a) {
        const d = a.broadcast_date || a.coverage_date || a.production_date || a.created_at || '';
        const m = String(d).match(/^(\d{4})/);
        return m ? m[1] : '';
    }

    function initRealtimeNewsYears() {
        const currentYear = String(new Date().getFullYear());
        document.querySelectorAll('.news-realtime-year-pill').forEach(el => {
            el.textContent = currentYear;
        });
        document.querySelectorAll('.news-year-select').forEach(sel => {
            Array.from(sel.options).forEach(opt => {
                if (opt.value === currentYear && !opt.textContent.includes('Sekarang')) {
                    opt.textContent = `${currentYear} (Sekarang)`;
                }
            });
        });
        const tag = document.getElementById('news-digital-year-tag');
        if (tag) {
            const selVal = document.getElementById('news-bukti-year')?.value || 'all';
            tag.textContent = selVal === 'all' ? currentYear : selVal;
        }
    }

    function renderNewsReportTable() {
        const media = document.getElementById('rep-news-media')?.value || 'all';
        const sec = document.getElementById('rep-news-section')?.value || 'all';
        const yr = document.getElementById('rep-news-year')?.value || 'all';
        let list = NEWS_STATE.archives || [];
        if (media !== 'all') list = list.filter(a => a.media_type === media);
        if (sec !== 'all') list = list.filter(a => a.archive_section === sec);
        if (yr !== 'all') list = list.filter(a => extractArchiveYear(a) === yr);

        document.getElementById('rep-news-count').textContent = `${list.length} Arsip`;
        document.getElementById('rep-news-tbody').innerHTML = list.length ? list.map(a => `
            <tr>
                <td class="font-monospace fw-bold">${esc(a.archive_number)}</td>
                <td class="fw-semibold">${esc(a.title)}</td>
                <td>${esc(a.category_name)}</td>
                <td>${esc(a.media_type_label)} (${esc(a.file_format)})</td>
                <td>${esc(a.reporter_name)}</td>
                <td class="font-monospace">${esc(a.coverage_date || '-')}</td>
                <td class="font-monospace">${fmtBytes(a.file_size)}</td>
                <td>${esc(a.status_label)}</td>
            </tr>
        `).join('') : `<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data arsip pada tahun/filter ini.</td></tr>`;
    }

    function openNewsPdfReport() {
        const m = document.getElementById('rep-news-media')?.value || 'all';
        const s = document.getElementById('rep-news-section')?.value || 'all';
        window.open(`${NEWS_ROUTES.reportPdf}?media_type=${encodeURIComponent(m)}&section=${encodeURIComponent(s)}`, '_blank');
    }

    // 16B. BUKTI TAYANG & 16C. META DATA
    function selectNewsBuktiFolder(paketName) {
        ACTIVE_BUKTI_PAKET = (ACTIVE_BUKTI_PAKET === paketName) ? 'all' : (paketName || 'all');
        renderNewsBuktiTayang();
    }

    function openUploadFromNewsBukti() {
        switchNewsModule('upload');
        if (ACTIVE_BUKTI_PAKET && ACTIVE_BUKTI_PAKET !== 'all' && ACTIVE_BUKTI_PAKET !== 'Umum') {
            const catInput = document.getElementById('up-category');
            if (catInput) catInput.value = ACTIVE_BUKTI_PAKET;
            notifyNews(`Form upload siap untuk ${formatPaketFolderLabel(ACTIVE_BUKTI_PAKET)}.`);
        }
        document.getElementById('up-title')?.focus();
    }

    function renderNewsBuktiTayang() {
        const q = (document.getElementById('news-bukti-search')?.value || '').trim().toLowerCase();
        const yr = document.getElementById('news-bukti-year')?.value || 'all';
        const tag = document.getElementById('news-digital-year-tag');
        if (tag) tag.textContent = yr === 'all' ? String(new Date().getFullYear()) : yr;

        let list = (NEWS_STATE.archives || []).filter(a => !!a.broadcast_date || a.status === 'arsip_final' || a.status === 'tersedia');
        if (yr !== 'all') {
            list = list.filter(a => extractArchiveYear(a) === yr);
        }
        if (q) {
            list = list.filter(a => (a.archive_number + ' ' + a.title + ' ' + a.reporter_name + ' ' + (a.category_name || '') + ' ' + (a.location || '')).toLowerCase().includes(q));
        }

        // Folder Paket Bar di Bukti Tayang (otomatis memasukkan semua paket dari Tambah Paket)
        const folderBar = document.getElementById('news-bukti-folder-bar');
        if (folderBar) {
            const counts = {};
            (NEWS_STATE.categories || []).forEach(c => {
                const n = String(c.name || '').trim();
                if (n && n.toLowerCase() !== 'umum' && n.toLowerCase() !== 'paket umum') counts[n] = 0;
            });
            list.forEach(a => {
                const p = (a.category_name || '').trim();
                if (p && p.toLowerCase() !== 'umum' && p.toLowerCase() !== 'paket umum') {
                    counts[p] = (counts[p] || 0) + 1;
                }
            });
            if (Object.keys(counts).length > 0) {
                if (ACTIVE_BUKTI_PAKET !== 'all' && !(ACTIVE_BUKTI_PAKET in counts)) {
                    ACTIVE_BUKTI_PAKET = 'all';
                }
                const chips = Object.entries(counts)
                    .sort((a, b) => a[0].localeCompare(b[0], 'id', { numeric: true, sensitivity: 'base' }))
                    .map(([name, count]) => {
                        const active = ACTIVE_BUKTI_PAKET === name;
                        return `<button type="button" data-paket="${esc(name)}" onclick="selectNewsBuktiFolder(this.dataset.paket)" class="btn btn-sm py-0 px-2 fw-semibold ${active ? 'btn-tvri-red' : 'btn-white bg-white border text-navy'}" style="font-size:11.5px;"><i class="fas fa-folder${active ? '-open' : ''} me-1 text-warning"></i>${esc(formatPaketFolderLabel(name))} <span class="badge ${active ? 'bg-light text-danger' : 'bg-navy-subtle text-navy'} ms-1">${count}</span></button>`;
                    }).join('');
                folderBar.innerHTML = `
                    <span class="text-muted fw-semibold" style="font-size:11px;"><i class="fas fa-folder-tree me-1 text-navy"></i>Folder Paket:</span>
                    ${chips}
                `;
                folderBar.classList.remove('d-none');
            } else {
                folderBar.innerHTML = '';
                folderBar.classList.add('d-none');
            }
        }

        if (ACTIVE_BUKTI_PAKET !== 'all') {
            list = list.filter(a => (a.category_name || 'Umum').trim() === ACTIVE_BUKTI_PAKET);
        }
        list = [...list].sort((x, y) => String(x.title || '').localeCompare(String(y.title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        const tbody = document.getElementById('news-bukti-tbody');
        if (!tbody) return;
        const emptyBuktiBtn = (ACTIVE_BUKTI_PAKET !== 'all' && hasNewsPerm('upload_archive'))
            ? `<div class="mt-2"><button type="button" onclick="openUploadFromNewsBukti()" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-cloud-arrow-up me-1"></i> Upload ke ${esc(formatPaketFolderLabel(ACTIVE_BUKTI_PAKET))}</button></div>`
            : '';
        tbody.innerHTML = list.length ? list.map(a => `
            <tr>
                <td class="font-monospace fw-bold text-danger">${esc(a.archive_number)}</td>
                <td>
                    <div class="fw-bold text-navy">${esc(a.title)}</div>
                    <small class="text-muted">${esc(a.category_name)} • ${esc(a.section_label)}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">${esc(a.coverage_date || '-')}</td>
                <td class="font-monospace fw-semibold text-success" style="font-size:11px;">${esc(a.broadcast_date || 'Terjadwal')}</td>
                <td style="font-size:11px;">
                    <div>${esc(a.reporter_name)}</div>
                    <small class="text-muted">Ed: ${esc(a.editor_name || '-')}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">${esc(a.media_duration || '-')} • ${esc(a.file_format)}</td>
                <td><span class="badge ${a.status === 'dipinjam' ? 'text-bg-warning' : a.status === 'terbatas' ? 'text-bg-danger' : 'text-bg-success'}">${esc(a.status_label)}</span></td>
                <td class="text-end text-nowrap">
                    ${a.external_media_url ? `<a href="${esc(a.external_media_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-warning text-dark me-1" title="Buka Tautan Media Eksternal"><i class="fas fa-external-link-alt"></i></a>` : ''}
                    ${canEditNewsArchive(a) ? `<button type="button" onclick="openEditNewsArchive(${a.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Bukti Tayang"><i class="fas fa-pen"></i></button>` : ''}
                    <button onclick="openArchiveDetail(${a.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-play me-1"></i> Bukti / Detail</button>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada catatan bukti tayang pada ${ACTIVE_BUKTI_PAKET !== 'all' ? esc(formatPaketFolderLabel(ACTIVE_BUKTI_PAKET)) : ('tahun ' + (yr === 'all' ? 'ini' : esc(yr)))}.${emptyBuktiBtn}</td></tr>`;
    }

    function renderNewsMetadata() {
        const list = NEWS_STATE.archives || [];
        const yr = document.getElementById('nmeta-year')?.value || 'all';
        const q = (document.getElementById('nmeta-search')?.value || '').trim().toLowerCase();

        let filtered = list;
        if (yr !== 'all') {
            filtered = filtered.filter(item => extractArchiveYear(item) === yr);
        }
        if (q) {
            filtered = filtered.filter(item => (item.archive_number + ' ' + item.title + ' ' + (item.location || '') + ' ' + (item.source_person || '') + ' ' + (item.keywords || '')).toLowerCase().includes(q));
        }

        const totalEl = document.getElementById('nmeta-total-count');
        const sizeEl = document.getElementById('nmeta-total-size');
        const totalBytes = filtered.reduce((acc, item) => acc + Number(item.file_size || 0), 0);
        if (totalEl) totalEl.textContent = `${filtered.length} Arsip`;
        if (sizeEl) sizeEl.textContent = fmtBytes(totalBytes);

        const canDelete = hasNewsPerm('delete_archive');
        const tbody = document.getElementById('nmeta-tbody');
        if (!tbody) return;
        tbody.innerHTML = filtered.length ? filtered.map(item => `
            <tr>
                <td class="font-monospace fw-bold text-danger">${esc(item.archive_number)}</td>
                <td>
                    <div class="fw-bold text-navy">${esc(item.title)}</div>
                    <small class="text-muted">${esc(item.section_label)} • ${esc(item.location || '-')}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">
                    <div>Liput: ${esc(item.coverage_date || '-')}</div>
                    <div>Tayang: ${esc(item.broadcast_date || '-')}</div>
                </td>
                <td style="font-size:11px;">
                    <div>Rep: ${esc(item.reporter_name)}</div>
                    <small class="text-muted">Cam: ${esc(item.cameraman_name || '-')} | Ed: ${esc(item.editor_name || '-')}</small>
                </td>
                <td class="font-monospace" style="font-size:11px;">
                    <div>${esc(item.file_format)} • ${esc(item.media_duration || '-')}</div>
                    <small class="text-muted">${fmtBytes(item.file_size)} • <span class="badge ${item.security_classification === 'biasa' ? 'text-bg-success' : 'text-bg-danger'}" style="font-size:9px;">${esc(item.security_classification_label || 'Biasa')}</span> <span class="badge text-bg-${esc(item.retention_badge || 'secondary')}" style="font-size:9px;">${esc(item.final_disposition_label || 'Permanen')}</span></small>
                </td>
                <td class="text-end text-nowrap">
                    ${item.external_media_url ? `<a href="${esc(item.external_media_url)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-warning text-dark me-1" title="Buka Tautan Media Eksternal"><i class="fas fa-external-link-alt"></i></a>` : ''}
                    ${canEditNewsArchive(item) ? `<button type="button" onclick="openEditNewsArchive(${item.id})" class="btn btn-sm btn-outline-primary me-1" title="Edit Arsip"><i class="fas fa-pen"></i></button>` : ''}
                    ${canDelete ? `<button onclick="deleteNewsArchive(${item.id})" class="btn btn-sm btn-outline-danger me-1" title="Hapus"><i class="fas fa-trash"></i></button>` : ''}
                    <button onclick="openArchiveDetail(${item.id})" class="btn btn-sm btn-tvri-navy"><i class="fas fa-circle-info me-1"></i> Detail</button>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ditemukan metadata pada tahun ${yr === 'all' ? 'ini' : esc(yr)}.</td></tr>`;
    }

    // 17. MANAJEMEN PENGGUNA
    function renderUsersTable() {
        const canUsers = hasNewsPerm('manage_users');
        document.getElementById('users-nonadmin-notice').classList.toggle('d-none', canUsers);
        document.getElementById('users-table-wrapper').classList.toggle('d-none', !canUsers);
        if (!canUsers) {
            document.getElementById('users-current-role-label').textContent = NEWS_STATE.user?.role_label || '-';
            return;
        }
        const users = NEWS_STATE.users || [];
        document.getElementById('news-users-tbody').innerHTML = users.map(u => {
            const opts = Object.entries(NEWS_ROLES_MAP).map(([k, lbl]) => `<option value="${k}" ${u.role === k ? 'selected' : ''}>${esc(lbl)}</option>`).join('');
            return `
                <tr>
                    <td>
                        <div class="fw-bold text-navy">${esc(u.name)}</div>
                        <small class="text-muted">${esc(u.email)}</small>
                    </td>
                    <td class="font-monospace">${esc(u.username)}</td>
                    <td><span class="badge bg-navy">${esc(u.role_label)}</span></td>
                    <td class="text-end">
                        <select onchange="handleUpdateUserRole(${u.id}, this.value)" class="form-select form-select-sm d-inline-block w-auto">${opts}</select>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // ================= API SUBMIT HANDLERS =================
    async function handleUploadNewsArchive(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-news-upload-submit');
        btn.disabled = true;

        const fd = new FormData();
        fd.append('title', document.getElementById('up-title').value.trim());
        const catInput = (document.getElementById('up-category')?.value || '').trim();
        if (catInput) {
            const matchedCat = (NEWS_STATE.categories || []).find(c => String(c.name || '').trim().toLowerCase() === catInput.toLowerCase());
            if (matchedCat) {
                fd.append('news_category_id', matchedCat.id);
            } else {
                fd.append('category_name', catInput);
            }
        }
        const folId = document.getElementById('up-folder').value;
        if (folId) fd.append('news_folder_id', folId);
        fd.append('media_type', document.getElementById('up-media-type').value);
        fd.append('archive_section', document.getElementById('up-section').value);
        fd.append('status', document.getElementById('up-status').value);
        fd.append('coverage_date', document.getElementById('up-coverage-date').value);
        const prodD = document.getElementById('up-production-date').value;
        if (prodD) fd.append('production_date', prodD);
        const broadD = document.getElementById('up-broadcast-date').value;
        if (broadD) fd.append('broadcast_date', broadD);
        fd.append('reporter_name', document.getElementById('up-reporter').value.trim());
        fd.append('cameraman_name', document.getElementById('up-cameraman').value.trim());
        fd.append('editor_name', document.getElementById('up-editor').value.trim());
        fd.append('source_person', document.getElementById('up-source').value.trim());
        fd.append('location', document.getElementById('up-location').value.trim());
        fd.append('media_duration', document.getElementById('up-duration').value.trim());
        fd.append('file_format', document.getElementById('up-format').value.trim());
        fd.append('classification_code', document.getElementById('up-classification-code')?.value.trim() || '');
        fd.append('resolution', document.getElementById('up-resolution')?.value.trim() || '');
        fd.append('security_classification', document.getElementById('up-security-class')?.value || 'biasa');
        fd.append('final_disposition', document.getElementById('up-final-disposition')?.value || 'permanen');
        fd.append('active_retention_years', document.getElementById('up-retention-active')?.value || '2');
        fd.append('inactive_retention_years', document.getElementById('up-retention-inactive')?.value || '3');
        fd.append('copyright_license', document.getElementById('up-copyright')?.value.trim() || '');
        fd.append('responsible_person', document.getElementById('up-responsible')?.value.trim() || '');
        fd.append('keywords', document.getElementById('up-keywords').value.trim());
        fd.append('description', document.getElementById('up-description').value.trim());
        fd.append('is_restricted', document.getElementById('up-restricted').checked ? '1' : '0');

        const extUrl = document.getElementById('up-external-url')?.value.trim() || '';
        if (extUrl) fd.append('external_media_url', extUrl);

        const mediaFile = document.getElementById('up-media-file')?.files?.[0];
        if (mediaFile) fd.append('media_file', mediaFile);

        try {
            const res = await fetch(NEWS_ROUTES.archivesStore, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                throw new Error(firstErr || json.message || 'Gagal mengunggah arsip.');
            }
            NEWS_STATE = json.data;
            document.getElementById('form-news-upload').reset();
            renderAllNewsroom();
            notifyNews(json.message);
            switchNewsModule('dashboard');
        } catch (err) {
            notifyNews(err.message, true);
        } finally {
            btn.disabled = false;
        }
    }

    async function verifyNewsArchiveIntegrity(id) {
        try {
            const res = await fetch(`${NEWS_ROUTES.archivesBase}/${id}/verify`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memverifikasi integritas file.');
            const idx = (NEWS_STATE.archives || []).findIndex(x => x.id === id);
            if (idx > -1 && json.archive) NEWS_STATE.archives[idx] = json.archive;
            notifyNews(`Integritas: ${json.verification.label}`, json.verification.status === 'corrupted' || json.verification.status === 'missing');
            openArchiveDetail(id);
            const auditBox = document.getElementById('det-integrity-audit-box');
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
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function deleteNewsArchive(id) {
        if (!confirm('Hapus arsip berita ini secara permanen?')) return;
        try {
            const res = await fetch(`${NEWS_ROUTES.archivesBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus arsip.');
            NEWS_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalNewsDetail'))?.hide();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleCreateCategory(e) {
        e.preventDefault();
        try {
            const res = await fetch(NEWS_ROUTES.categoriesStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: JSON.stringify({
                    name: document.getElementById('cat-name').value.trim(),
                    color: document.getElementById('cat-color').value,
                    description: document.getElementById('cat-desc').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menambah kategori.');
            NEWS_STATE = json.data;
            e.target.reset();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function deleteCategory(id) {
        if (!confirm('Hapus kategori berita ini?')) return;
        try {
            const res = await fetch(`${NEWS_ROUTES.categoriesBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus kategori.');
            NEWS_STATE = json.data;
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleCreateFolder(e) {
        e.preventDefault();
        try {
            const res = await fetch(NEWS_ROUTES.foldersStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: JSON.stringify({
                    name: document.getElementById('folder-name').value.trim(),
                    description: document.getElementById('folder-desc').value.trim(),
                    is_restricted: document.getElementById('folder-restricted').checked,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal membuat folder.');
            NEWS_STATE = json.data;
            e.target.reset();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleCreateLoan(e) {
        e.preventDefault();
        try {
            const res = await fetch(NEWS_ROUTES.loansStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: JSON.stringify({
                    news_archive_id: Number(document.getElementById('loan-archive-id').value),
                    borrower_name: document.getElementById('loan-borrower').value.trim(),
                    borrower_unit: document.getElementById('loan-unit').value.trim(),
                    borrower_contact: document.getElementById('loan-contact').value.trim(),
                    borrowed_at: document.getElementById('loan-date').value,
                    due_date: document.getElementById('loan-due').value,
                    purpose: document.getElementById('loan-purpose').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal mencatat peminjaman.');
            NEWS_STATE = json.data;
            e.target.reset();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleConfirmReturn(e) {
        e.preventDefault();
        const id = document.getElementById('ret-loan-id').value;
        try {
            const res = await fetch(`${NEWS_ROUTES.loansBase}/${id}/return`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: JSON.stringify({
                    returned_at: document.getElementById('ret-date').value,
                    return_condition: document.getElementById('ret-condition').value,
                    return_notes: document.getElementById('ret-notes').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal mencatat pengembalian.');
            NEWS_STATE = json.data;
            bootstrap.Modal.getInstance(document.getElementById('modalNewsReturn'))?.hide();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleCreateNewsUser(e) {
        e.preventDefault();
        try {
            const res = await fetch(NEWS_ROUTES.usersStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: JSON.stringify({
                    name: document.getElementById('usr-name').value.trim(),
                    username: document.getElementById('usr-username').value.trim(),
                    email: document.getElementById('usr-email').value.trim(),
                    role: document.getElementById('usr-role').value,
                    password: document.getElementById('usr-password').value,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal membuat pengguna.');
            NEWS_STATE = json.data;
            e.target.reset();
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }

    async function handleUpdateUserRole(userId, newRole) {
        try {
            const res = await fetch(`${NEWS_ROUTES.usersBase}/${userId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getNewsCsrf() },
                body: JSON.stringify({ role: newRole }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memperbarui jabatan.');
            NEWS_STATE = json.data;
            renderAllNewsroom();
            notifyNews(json.message);
        } catch (err) {
            notifyNews(err.message, true);
        }
    }
</script>
