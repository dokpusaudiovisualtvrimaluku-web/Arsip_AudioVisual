<script>
    let ECC_STATE = @json($initialData);
    let IS_AUTHENTICATED = @json($isAuthenticated);

    const ECC_ROUTES = {
        login: @json(route('program.auth.login', [], false)),
        logout: @json(route('program.auth.logout', [], false)),
        bootstrap: @json(route('api.program.bootstrap', [], false)),
        itemsStore: @json(route('api.program.items.store', [], false)),
        itemsBase: '/api/program/items',
        schedulesStore: @json(route('api.program.schedules.store', [], false)),
        schedulesBase: '/api/program/schedules',
        evaluationsStore: @json(route('api.program.evaluations.store', [], false)),
        evaluationsBase: '/api/program/evaluations',
        documentsStore: @json(route('api.program.documents.store', [], false)),
        documentsBase: '/api/program/documents',
        packageNamesStore: @json(route('api.program.package-names.store', [], false)),
        packageNamesBase: '/api/program/package-names',
        packagesStore: @json(route('api.program.packages.store', [], false)),
        packagesBase: '/api/program/packages',
    };

    const MODULE_META = {
        'dashboard': ['Dashboard Arsip Bidang Program', 'Program Digital Archive Management System'],
        'monitoring': ['Arsip Program', 'Dokumentasi program yang diproduksi dan ditayangkan'],
        'perencanaan': ['Produksi Paket Program', 'Input rencana program, pengelolaan produksi paket, dan target penayangan'],
        'produksi': ['Pra Produksi & Produksi', 'Pengelolaan proses produksi studio, lapangan, naskah, dan kru'],
        'pasca-qc': ['Pasca Produksi & QC', 'Editing, pemeriksaan kualitas siaran, dan persetujuan layak tayang'],
        'penayangan': ['Penayangan & Jadwal', 'Jadwal siaran MCR, slot penayangan, dan status on-air'],
        'evaluasi': ['Evaluasi Program', 'Evaluasi hasil penayangan, rating/jangkauan, dan rekomendasi'],
        'kalender': ['Kalender Program', 'Kalender terpadu kegiatan produksi dan jadwal penayangan'],
        'arsip-program': ['Arsip Paket Siaran', 'Koleksi arsip paket program, master siaran, dan episode Bidang Program TVRI Maluku'],
        'tambah-paket': ['Tambah Paket Program', 'Kelola daftar nama paket program dan unggah file langsung sesuai nama paket ke Bukti Tayang'],
        'metadata': ['MetaData Program', 'Indeks metadata lengkap program, kru, durasi, dan filter tahun real-time (2024–2045)'],
        'bukti-tayang': ['Bukti Tayang Program', 'Dokumentasi dan verifikasi bukti penayangan siaran Bidang Program TVRI Maluku'],
        'kearsipan': ['Dashboard Kearsipan', 'Monitoring statistik repositori dokumen, foto, dan video program'],
        'unggah': ['Upload Arsip Baru', 'Unggah video, audio, foto dokumentasi, dan dokumen program ke penyimpanan privat'],
    };

    const STAGE_LABELS = {
        perencanaan: 'Perencanaan',
        pra_produksi: 'Pra Produksi',
        produksi: 'Produksi',
        pasca_produksi: 'Pasca Produksi & QC',
        siap_tayang: 'Siap Tayang',
        tayang: 'Sudah Tayang',
    };

    const STAGE_BADGES = {
        perencanaan: 'bg-slate-500/20 text-slate-200 border-slate-400/40',
        pra_produksi: 'bg-blue-500/20 text-blue-200 border-blue-400/40',
        produksi: 'bg-amber-500/20 text-amber-200 border-amber-400/40',
        pasca_produksi: 'bg-purple-500/20 text-purple-200 border-purple-400/40',
        siap_tayang: 'bg-emerald-500/20 text-emerald-200 border-emerald-400/40',
        tayang: 'bg-cyan-500/20 text-cyan-200 border-cyan-400/40',
    };

    let stageChart = null;
    let growthChart = null;
    let categoryChart = null;
    let contributorChart = null;
    let evalChart = null;
    let archiveChart = null;

    let calendarDate = new Date();

    function getCsrf() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function setCsrf(token) {
        if (!token) return;
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', token);
    }

    function esc(str) {
        if (str === null || str === undefined) return '';
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    function formatRupiah(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function formatBytes(bytes) {
        const b = Number(bytes || 0);
        if (b < 1024) return b + ' B';
        if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
        return (b / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function hasPerm(perm) {
        return !!(ECC_STATE.user && ECC_STATE.user.permissions && ECC_STATE.user.permissions[perm]);
    }

    function showEccToast(message, type = 'info') {
        const box = document.getElementById('ecc-toast');
        const icon = document.getElementById('ecc-toast-icon');
        const msg = document.getElementById('ecc-toast-msg');
        msg.textContent = message;
        if (type === 'success') icon.className = 'fas fa-check-circle text-emerald-400';
        else if (type === 'error') icon.className = 'fas fa-exclamation-triangle text-red-400';
        else icon.className = 'fas fa-circle-info text-cyan-400';

        box.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
        setTimeout(() => box.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none'), 3200);
    }

    function updateWitClock() {
        const el = document.getElementById('ecc-live-clock');
        if (!el) return;
        try {
            const now = new Date();
            const wit = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jayapura',
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            }).format(now);
            el.textContent = `${wit} WIT`;
        } catch {
            el.textContent = new Date().toLocaleTimeString('id-ID') + ' WIT';
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        updateWitClock();
        initEccRealtimeYears();
        setInterval(updateWitClock, 1000);
        setInterval(initEccRealtimeYears, 60000);
        if (IS_AUTHENTICATED) {
            renderAllEcc();
        }
    });

    function toggleEccSidebar() {
        const sb = document.getElementById('ecc-sidebar');
        const bd = document.getElementById('ecc-sidebar-backdrop');
        sb.classList.toggle('-translate-x-full');
        bd.classList.toggle('hidden');
    }

    function switchEccModule(modKey) {
        document.querySelectorAll('.ecc-module').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.ecc-nav-btn').forEach(btn => btn.classList.remove('ecc-nav-active'));

        const target = document.getElementById(`mod-${modKey}`);
        if (target) target.classList.remove('hidden');

        const navBtn = document.getElementById(`nav-ecc-${modKey}`);
        if (navBtn) navBtn.classList.add('ecc-nav-active');

        const meta = MODULE_META[modKey] || ['Command Center', 'Bidang Program & Siaran TVRI Maluku'];
        document.getElementById('ecc-header-title').textContent = meta[0];
        document.getElementById('ecc-header-subtitle').textContent = meta[1];

        // Close mobile sidebar if open
        if (window.innerWidth < 1024) {
            document.getElementById('ecc-sidebar').classList.add('-translate-x-full');
            document.getElementById('ecc-sidebar-backdrop').classList.add('hidden');
        }

        if (modKey === 'dashboard') renderDashboardCharts();
        if (modKey === 'evaluasi') renderEvaluationChart();
        if (modKey === 'kearsipan') renderArchiveChart();
        if (modKey === 'kalender') renderKalender();
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function quickFillGate(username) {
        document.getElementById('ecc-gate-user').value = username;
        document.getElementById('ecc-gate-pass').value = 'tvri2026';
    }

    function fillSwitchLogin(username) {
        document.getElementById('switch-username').value = username;
        document.getElementById('switch-password').value = 'tvri2026';
    }

    async function performEccLogin(username, password) {
        const res = await fetch(ECC_ROUTES.login, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrf(),
            },
            body: JSON.stringify({ username, password }),
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            throw new Error(json.message || 'Autentikasi gagal.');
        }
        setCsrf(json.csrf_token);
        ECC_STATE = json.data;
        IS_AUTHENTICATED = true;
        return json;
    }

    async function handleEccGateLogin(e) {
        e.preventDefault();
        const btn = document.getElementById('ecc-gate-submit');
        btn.disabled = true;
        try {
            const json = await performEccLogin(
                document.getElementById('ecc-gate-user').value.trim(),
                document.getElementById('ecc-gate-pass').value
            );
            document.getElementById('ecc-auth-screen').classList.add('hidden');
            document.getElementById('ecc-auth-screen').classList.remove('flex');
            document.getElementById('ecc-app-shell').classList.remove('hidden');
            document.getElementById('ecc-app-shell').classList.add('flex');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    }

    async function handleSwitchRoleLogin(e) {
        e.preventDefault();
        try {
            const json = await performEccLogin(
                document.getElementById('switch-username').value.trim(),
                document.getElementById('switch-password').value
            );
            closeModal('modal-switch-role');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function handleEccLogout() {
        try {
            const res = await fetch(ECC_ROUTES.logout, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() }
            });
            const json = await res.json();
            if (json.csrf_token) setCsrf(json.csrf_token);
        } catch {}
        IS_AUTHENTICATED = false;
        document.getElementById('ecc-app-shell').classList.add('hidden');
        document.getElementById('ecc-app-shell').classList.remove('flex');
        document.getElementById('ecc-auth-screen').classList.remove('hidden');
        document.getElementById('ecc-auth-screen').classList.add('flex');
        showEccToast('Anda telah keluar dari Command Center.', 'info');
    }

    function applyRolePermissionsUI() {
        if (ECC_STATE.user) {
            document.getElementById('ecc-user-name').textContent = ECC_STATE.user.name;
            document.getElementById('ecc-user-role').textContent = ECC_STATE.user.role_label;
        }
        document.querySelectorAll('[data-perm]').forEach(el => {
            const perm = el.getAttribute('data-perm');
            if (hasPerm(perm)) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });
    }

    function populateProgramDropdowns() {
        const programs = ECC_STATE.programs || [];
        const options = programs.map(p => `<option value="${p.id}">[${esc(p.code)}] ${esc(p.title)}</option>`).join('');
        const schList = document.getElementById('sch-program-options');
        if (schList) schList.innerHTML = programs.map(p => `<option value="[${esc(p.code)}] ${esc(p.title)}"></option>`).join('');
        const evalSel = document.getElementById('eval-program-id');
        if (evalSel) evalSel.innerHTML = options;
        const docSel = document.getElementById('doc-program-id');
        if (docSel) {
            const pkgNames = ECC_STATE.package_names || [];
            const pkgOpts = pkgNames.map(pn => `<option value="pkg:${pn.id}">📁 ${esc(formatEccFolderLabel(pn.name))}</option>`).join('');
            let html = `<option value="">-- Root Arsip Program --</option>`;
            if (pkgOpts) html += `<optgroup label="Folder Paket (Tambah Paket)">${pkgOpts}</optgroup>`;
            if (options) html += `<optgroup label="Program Siaran">${options}</optgroup>`;
            docSel.innerHTML = html;
        }
        const pkgSel = document.getElementById('pkg-program-id');
        if (pkgSel) pkgSel.innerHTML = `<option value="">-- Paket Mandiri Bidang Program --</option>${options}`;
        const catDatalist = document.getElementById('doc-category-list');
        if (catDatalist) {
            const presetCats = @json(array_values(array_unique(array_merge($docCategoriesList, $categoriesList))));
            const pkgTitles = (ECC_STATE.package_names || []).map(pn => pn.name);
            const allNames = [...new Set([...pkgTitles, ...programs.map(p => p.title), ...presetCats])].filter(Boolean);
            catDatalist.innerHTML = allNames.map(n => `<option value="${esc(n)}"></option>`).join('');
        }
        const docProducer = document.getElementById('doc-producer');
        if (docProducer && !docProducer.value && ECC_STATE.user) {
            docProducer.value = ECC_STATE.user.name;
        }

        populatePackageNameSelects();
    }

    function populatePackageNameSelects() {
        const pkgNames = ECC_STATE.package_names || [];
        const optHtml = pkgNames.map(pn => `<option value="${pn.id}">${esc(pn.name)}</option>`).join('');

        const arsipFilter = document.getElementById('arsip-prg-package-name');
        if (arsipFilter) {
            const cur = arsipFilter.value || 'all';
            arsipFilter.innerHTML = `<option value="all">Semua Nama Paket</option>${optHtml}`;
            arsipFilter.value = cur;
        }

        const buktiFilter = document.getElementById('ecc-bukti-package');
        if (buktiFilter) {
            const cur = buktiFilter.value || 'all';
            buktiFilter.innerHTML = `<option value="all">Semua Paket</option>${optHtml}`;
            buktiFilter.value = cur;
        }

        const schSel = document.getElementById('sch-package-name-id');
        if (schSel) {
            const cur = schSel.value || '';
            schSel.innerHTML = `<option value="">-- Pilih Nama Paket (Opsional) --</option>${optHtml}`;
            schSel.value = cur;
        }

        const upSel = document.getElementById('pkg-package-name-id');
        if (upSel) {
            const cur = upSel.value || '';
            upSel.innerHTML = `<option value="">-- Paket Mandiri Bidang Program --</option>${optHtml}`;
            upSel.value = cur;
        }
    }

    function renderAllEcc() {
        applyRolePermissionsUI();
        populateProgramDropdowns();
        initEccRealtimeYears();
        renderDashboardProgram();
        renderMonitoringEcc();
        renderPerencanaan();
        renderPenayangan();
        renderEvaluasi();
        renderKalender();
        renderArsipProgram();
        renderTambahPaketTable();
        renderEccMetadata();
        renderEccBuktiTayang();
        renderDashboardKearsipan();
        renderTambahPaketProgram();
        renderUnggahList();
    }

    // 1. DASHBOARD PROGRAM
    function renderDashboardProgram() {
        const a = ECC_STATE.analytics || {};
        const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
        setTxt('kpi-prog-video', a.total_video ?? (a.doc_type_counts?.video ?? 0));
        setTxt('kpi-total-programs', a.total_programs ?? 0);
        setTxt('kpi-prog-foto', a.total_foto ?? (a.doc_type_counts?.foto ?? 0));
        setTxt('kpi-prog-dokumen', a.total_dokumen ?? (a.doc_type_counts?.dokumen ?? 0));
        setTxt('kpi-prog-total-arsip', a.total_arsip_program ?? ((a.total_programs ?? 0) + (a.total_documents ?? 0)));
        setTxt('kpi-prog-recent', a.recent_added ?? 0);
        setTxt('kpi-prog-storage', formatBytes(a.total_storage_bytes ?? 0));
        setTxt('kpi-in-production', a.in_production ?? 0);
        setTxt('kpi-qc-passed', a.qc_passed ?? 0);
        setTxt('kpi-aired', a.aired_count ?? 0);
        setTxt('kpi-avg-progress', `${a.avg_progress ?? 0}%`);
        setTxt('kpi-avg-eval', a.avg_evaluation_score ?? 0);
        setTxt('kpi-total-reach', Number(a.total_reach ?? 0).toLocaleString('id-ID'));

        const recentEl = document.getElementById('dash-recent-programs');
        const programs = (ECC_STATE.programs || []).slice(0, 6);
        if (recentEl) {
            recentEl.innerHTML = programs.length ? programs.map(p => `
                <tr class="hover:bg-blue-900/30 transition-colors">
                    <td class="px-4 py-3">
                        <div class="font-bold text-white">${esc(p.title)}</div>
                        <div class="text-[10px] font-mono text-cyan-300">${esc(p.code)} • ${esc(p.producer_name)}</div>
                    </td>
                    <td class="px-4 py-3 text-blue-200">${esc(p.category)}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-16 h-1.5 bg-[#071633] rounded-full overflow-hidden">
                                <div class="h-full bg-cyan-400" style="width:${p.progress}%"></div>
                            </div>
                            <span class="font-mono text-[10px] text-cyan-300">${p.progress}%</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-right font-mono text-blue-200">${esc(p.target_air_date || '-')}</td>
                </tr>
            `).join('') : `<tr><td colspan="5" class="py-6 text-center text-blue-300">Belum ada data program.</td></tr>`;
        }

        const upEl = document.getElementById('dash-upcoming-schedules');
        const schedules = (ECC_STATE.schedules || []).slice(0, 5);
        if (upEl) {
            upEl.innerHTML = schedules.length ? schedules.map(s => {
                const stColor = s.status === 'on_air' ? 'bg-red-500/20 text-red-300 border-red-500/40'
                    : s.status === 'selesai' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
                    : 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40';
                return `
                    <div class="p-3 rounded-lg bg-[#081734] border border-blue-800/70">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-[10px] font-mono text-cyan-300">${esc(s.air_date)} • ${esc(s.start_time)}-${esc(s.end_time)} WIT</span>
                            <span class="text-[9px] font-bold uppercase px-2 py-0.5 rounded-full border ${stColor}">${esc(s.status_label)}</span>
                        </div>
                        <div class="text-xs font-bold text-white line-clamp-1">${esc(s.program_title)}</div>
                        <div class="text-[10px] text-blue-300 mt-0.5">${esc(s.channel)} (${esc(s.slot_type)}) • Op: ${esc(s.operator_name)}</div>
                    </div>
                `;
            }).join('') : `<p class="text-xs text-blue-300 text-center py-4">Belum ada jadwal siaran.</p>`;
        }

        renderDashboardCharts();
    }

    function renderDashboardCharts() {
        const a = ECC_STATE.analytics || {};
        if (typeof Chart === 'undefined') return;

        const gRangeEl = document.getElementById('prog-chart-growth-range');
        if (gRangeEl && a.growth_series?.range_label) {
            gRangeEl.textContent = a.growth_series.range_label;
        }

        const gCanvas = document.getElementById('chart-prog-growth');
        if (gCanvas) {
            if (growthChart) growthChart.destroy();
            growthChart = new Chart(gCanvas, {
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
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#475569', font: { size: 10 } }, grid: { color: 'rgba(15,23,42,0.05)' } },
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(15,23,42,0.08)' } }
                    }
                }
            });
        }

        const catCanvas = document.getElementById('chart-category-distribution');
        if (catCanvas) {
            if (categoryChart) categoryChart.destroy();
            const prodStats = a.production_stats && Object.keys(a.production_stats).length ? a.production_stats : (a.category_counts || {});
            const labels = Object.keys(prodStats);
            categoryChart = new Chart(catCanvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: labels.map(l => prodStats[l]),
                        backgroundColor: ['#0b1f3a', '#e50914', '#0284c7', '#059669', '#d97706', '#7c3aed', '#475569'],
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#334155', font: { size: 10 }, boxWidth: 10 } }
                    }
                }
            });
        }

        const contribCanvas = document.getElementById('chart-prog-contributors');
        if (contribCanvas) {
            if (contributorChart) contributorChart.destroy();
            const contrib = a.contributor_stats || {};
            contributorChart = new Chart(contribCanvas, {
                type: 'bar',
                data: {
                    labels: Object.keys(contrib),
                    datasets: [{
                        label: 'Jumlah Program & Arsip',
                        data: Object.values(contrib),
                        backgroundColor: '#005aa9',
                        borderRadius: 6,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1, color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(15,23,42,0.08)' } },
                        y: { ticks: { color: '#334155', font: { size: 11 } }, grid: { display: false } }
                    }
                }
            });
        }
    }

    let ACTIVE_PROGRAM_ARSIP_PAKET = 'all';

    function isProgramImageDoc(d) {
        if (!d) return false;
        if (/^image\//i.test(d.mime_type || '')) return true;
        return /\.(jpe?g|png|gif|webp|bmp|svg)(\?.*)?$/i.test(d.file_name || d.file_path || d.url || '');
    }

    function isProgramVideoDoc(d) {
        if (!d) return false;
        if (/^video\//i.test(d.mime_type || '')) return true;
        return /\.(mp4|webm|ogg|mov|m4v)(\?.*)?$/i.test(d.file_name || d.file_path || d.url || '');
    }

    function getProgramDocExt(d) {
        const src = String(d.file_name || d.file_path || d.url || '').split('?')[0];
        const m = src.match(/\.([A-Za-z0-9]{2,5})$/);
        if (m) return m[1].toUpperCase();
        if (d.doc_type === 'video') return 'MP4';
        if (d.doc_type === 'foto') return 'JPG';
        return 'DOC';
    }

    function buildOrderedProgramFileName(d, idx) {
        const seq = String((idx ?? 0) + 1).padStart(2, '0');
        const cleanTitle = String(d.title || 'Tanpa_Judul')
            .trim()
            .replace(/\s+/g, '_')
            .replace(/[^A-Za-z0-9_\-]/g, '');
        const ext = getProgramDocExt(d).toLowerCase();
        return `${seq}_${cleanTitle || 'Arsip_Program'}.${ext}`;
    }

    function getProgramDocPaketName(d) {
        const pTitle = String(d.program_title || '').trim();
        if (pTitle && !/^(umum|paket umum|umum\s*\/\s*bidang program)$/i.test(pTitle)) {
            return pTitle;
        }
        const cat = String(d.category || '').trim();
        if (cat && !/^(umum|paket umum|arsip program)$/i.test(cat)) {
            return cat;
        }
        return 'Umum';
    }

    function filterProgramArsipPaket(paketName) {
        ACTIVE_PROGRAM_ARSIP_PAKET = (ACTIVE_PROGRAM_ARSIP_PAKET === paketName) ? 'all' : (paketName || 'all');
        renderArsipProgramGallery();
    }

    function openUploadFromProgramArsip() {
        if (ACTIVE_PROGRAM_ARSIP_PAKET && ACTIVE_PROGRAM_ARSIP_PAKET !== 'all') {
            const matched = (ECC_STATE.programs || []).find(p => String(p.title || '').trim().toLowerCase() === ACTIVE_PROGRAM_ARSIP_PAKET.toLowerCase());
            uploadToProgramPaket(matched ? matched.id : null, ACTIVE_PROGRAM_ARSIP_PAKET);
        } else {
            switchEccModule('unggah');
            document.getElementById('doc-title')?.focus();
        }
    }

    function renderArsipProgramGallery() {
        const grid = document.getElementById('prog-arsip-grid');
        if (!grid) return;

        const q = (document.getElementById('prog-arsip-search')?.value || '').trim().toLowerCase();
        let list = [...(ECC_STATE.documents || [])];
        if (q) {
            list = list.filter(d =>
                String(d.title || '').toLowerCase().includes(q) ||
                String(d.program_title || '').toLowerCase().includes(q) ||
                String(d.category || '').toLowerCase().includes(q) ||
                String(d.uploader_name || '').toLowerCase().includes(q) ||
                String(d.notes || '').toLowerCase().includes(q) ||
                String(d.classification_code || '').toLowerCase().includes(q)
            );
        }

        // Urutkan otomatis berdasarkan Judul Program (A-Z, numerik alami)
        list.sort((a, b) => String(a.title || '').localeCompare(String(b.title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        // Folder Paket Bar (otomatis memasukkan semua paket dari Tambah Paket & Program, tanpa "Semua Folder" & "Paket Umum")
        const bar = document.getElementById('prog-arsip-paket-bar');
        if (bar) {
            const counts = {};
            (ECC_STATE.package_names || []).forEach(pn => {
                const n = String(pn.name || '').trim();
                if (n && !/^(paket\s+)?(program\s+)?umum$/i.test(n)) counts[n] = 0;
            });
            (ECC_STATE.programs || []).forEach(p => {
                const n = String(p.title || '').trim();
                if (n && !/^(paket\s+)?(program\s+)?umum$/i.test(n)) counts[n] = counts[n] || 0;
            });
            list.forEach(d => {
                const pkt = getProgramDocPaketName(d);
                if (pkt && !/^(paket\s+)?(program\s+)?umum$/i.test(pkt)) {
                    counts[pkt] = (counts[pkt] || 0) + 1;
                }
            });
            const keys = Object.keys(counts);
            if (keys.length > 0) {
                if (ACTIVE_PROGRAM_ARSIP_PAKET !== 'all' && !(ACTIVE_PROGRAM_ARSIP_PAKET in counts)) {
                    ACTIVE_PROGRAM_ARSIP_PAKET = 'all';
                }
                const chips = Object.entries(counts)
                    .sort((a, b) => a[0].localeCompare(b[0], 'id', { numeric: true, sensitivity: 'base' }))
                    .map(([name, count]) => {
                        const active = ACTIVE_PROGRAM_ARSIP_PAKET === name;
                        return `<button type="button" data-paket="${esc(name)}" onclick="filterProgramArsipPaket(this.dataset.paket)" class="${active ? 'tvri-keep-white bg-[#e50914] text-white border-[#e50914]' : 'bg-white text-[#0b1f3a] border-slate-300 hover:border-[#005aa9]'} inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border font-semibold transition-all"><i class="fas fa-folder${active ? '-open' : ''} text-amber-500"></i><span>${esc(formatEccFolderLabel(name))}:</span><span class="${active ? 'tvri-keep-white text-white' : 'text-[#e50914]'} font-bold">${count}</span></button>`;
                    }).join('');
                bar.innerHTML = `
                    <div class="flex flex-wrap items-center gap-2">${chips}</div>
                    <span class="text-slate-500 text-[11px]"><i class="fas fa-arrow-down-a-z text-[#005aa9] mr-1"></i>Urutan Nama File: Judul Program (A–Z)</span>
                `;
                bar.classList.remove('hidden');
                bar.classList.add('flex');
            } else {
                bar.innerHTML = '';
                bar.classList.add('hidden');
                bar.classList.remove('flex');
            }
        }

        if (ACTIVE_PROGRAM_ARSIP_PAKET !== 'all') {
            list = list.filter(d => getProgramDocPaketName(d).toLowerCase() === ACTIVE_PROGRAM_ARSIP_PAKET.toLowerCase());
        }

        if (!list.length) {
            const uploadBtn = ACTIVE_PROGRAM_ARSIP_PAKET !== 'all'
                ? `<div class="mt-3"><button type="button" onclick="openUploadFromProgramArsip()" class="tvri-keep-white bg-[#e50914] hover:bg-[#c20812] text-white text-xs font-bold px-3.5 py-1.5 rounded-md"><i class="fas fa-cloud-arrow-up mr-1"></i> Upload ke ${esc(formatEccFolderLabel(ACTIVE_PROGRAM_ARSIP_PAKET))}</button></div>`
                : `<div class="mt-3"><button type="button" onclick="switchEccModule('unggah')" class="tvri-keep-white bg-[#e50914] hover:bg-[#c20812] text-white text-xs font-bold px-3.5 py-1.5 rounded-md"><i class="fas fa-cloud-arrow-up mr-1"></i> Upload Arsip Program</button></div>`;
            grid.innerHTML = `<div class="col-span-full text-center py-10 text-slate-500 text-xs"><i class="fas fa-folder-open text-3xl text-amber-400 mb-2 block"></i>Belum ada arsip pada ${ACTIVE_PROGRAM_ARSIP_PAKET !== 'all' ? esc(formatEccFolderLabel(ACTIVE_PROGRAM_ARSIP_PAKET)) : 'Arsip Program ini'}.${uploadBtn}</div>`;
            return;
        }

        grid.innerHTML = list.map((d, idx) => {
            const seq = String(idx + 1).padStart(2, '0');
            const ext = getProgramDocExt(d);
            const orderedFile = buildOrderedProgramFileName(d, idx);
            const paketName = getProgramDocPaketName(d);
            const isImg = isProgramImageDoc(d);
            const isVid = isProgramVideoDoc(d);
            const mediaIcon = d.doc_type === 'video' ? 'fa-play-circle text-[#e50914]'
                : d.doc_type === 'foto' ? 'fa-image text-emerald-600'
                : 'fa-file-lines text-amber-500';
            const mediaLabel = d.doc_type === 'video' ? 'Video Program'
                : d.doc_type === 'foto' ? 'Foto Dokumentasi'
                : 'Dokumen Program';
            const statusText = d.security_classification === 'biasa' || !d.security_classification ? 'Tersedia' : (d.security_classification_label || 'Terbatas');
            const statusCls = statusText === 'Tersedia' ? 'bg-emerald-600' : 'bg-[#e50914]';
            const dateText = (d.created_at || '').slice(0, 10) || '-';
            const cleanNotes = String(d.notes || '').split('[Metadata Program]')[0].trim() || '-';
            const codeTag = d.program_code || d.classification_code || `PRG-DOC-${d.id}`;

            const thumbHtml = isImg && d.url
                ? `<img src="${esc(d.url)}" alt="${esc(d.title)}" class="w-full h-full object-contain">`
                : `<div class="flex flex-col items-center justify-center text-white/80 gap-1"><i class="fas ${isVid ? 'fa-circle-play text-3xl text-[#e50914]' : 'fa-file-lines text-3xl text-amber-400'}"></i><span class="tvri-keep-white text-[10px] font-mono uppercase text-white/75">${esc(ext)}</span></div>`;

            return `
                <div onclick="openProgramDocDetail(${d.id})" class="bg-white border border-slate-200 hover:border-[#005aa9] rounded-xl shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col cursor-pointer">
                    <div class="relative h-[112px] bg-[#091a32] flex items-center justify-center overflow-hidden">
                        ${thumbHtml}
                        <span class="tvri-keep-white absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-black/70 text-white font-mono text-[9.5px] font-semibold">#${seq} • ${esc(codeTag)}</span>
                        <span class="tvri-keep-white absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded ${statusCls} text-white text-[9.5px] font-bold">${esc(statusText)}</span>
                        <span class="tvri-keep-white absolute bottom-1.5 right-1.5 px-1.5 py-0.5 rounded bg-[#0b1f3a]/90 text-white font-mono text-[9.5px] font-semibold">${esc(ext)} • ${esc(formatBytes(d.file_size))}</span>
                    </div>
                    <div class="p-3 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-1 mb-1">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 border border-slate-200 text-[#0b1f3a] text-[10px] font-semibold truncate"><i class="fas ${mediaIcon}"></i>${esc(mediaLabel)}</span>
                            <span class="text-[10px] text-slate-400 shrink-0">${esc(dateText)}</span>
                        </div>
                        <div class="mb-1.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 border border-slate-200 text-[#0b1f3a] text-[10px] font-semibold"><i class="fas fa-box-archive text-[#e50914]"></i>Paket: ${esc(paketName)}</span>
                        </div>
                        <h4 class="font-bold text-[#0b1f3a] text-[12.5px] leading-snug mb-1.5 line-clamp-2">${esc(d.title)}</h4>
                        <div class="font-mono text-[#005aa9] bg-slate-50 border border-slate-200 rounded px-2 py-1 mb-1.5 text-[10px] truncate" title="Nama File: ${esc(orderedFile)}">
                            <i class="fas fa-file-signature text-slate-400 mr-1"></i>${esc(orderedFile)}
                        </div>
                        <p class="text-[11px] text-slate-500 leading-snug mb-2 line-clamp-2">${esc(cleanNotes.slice(0, 90))}${cleanNotes.length > 90 ? '...' : ''}</p>
                        <div class="mt-auto pt-2 border-t border-slate-200 flex items-center justify-between gap-1 text-[10.5px]">
                            <span class="text-slate-500 truncate"><i class="fas fa-user-pen mr-1"></i>${esc(d.uploader_name || 'Admin TVRI Maluku')}</span>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="event.stopPropagation(); openEditDocumentModal(${d.id})" class="px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[#0b1f3a] hover:bg-slate-200" title="Edit Arsip"><i class="fas fa-pen"></i></button>
                                ${d.external_url ? `<a href="${esc(d.external_url)}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" class="tvri-keep-white px-1.5 py-0.5 rounded bg-[#005aa9] text-white font-semibold" title="Buka Tautan"><i class="fas fa-link mr-0.5"></i>Link</a>` : ''}
                                <span class="font-bold text-[#e50914]">Putar &amp; Detail <i class="fas fa-angle-right"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function openProgramDocDetail(id) {
        const d = (ECC_STATE.documents || []).find(item => item.id === id);
        if (!d) return;
        const parsed = parseProgramScheduleNotes(d.notes);
        const m = parsed.meta || {};
        const setTxt = (elId, val) => { const el = document.getElementById(elId); if (el) el.textContent = val; };

        const nomorArsip = d.program_code || `PRG-DOC-${String(d.id).padStart(4, '0')}`;
        const statusText = m['Status'] || (d.security_classification === 'biasa' || !d.security_classification ? 'Tersedia' : (d.security_classification_label || 'Terbatas'));
        setTxt('pdet-code', nomorArsip);
        setTxt('pdet-status-badge', statusText);
        setTxt('pdet-title', d.title || 'Detail Arsip Program');
        setTxt('pdet-notes', parsed.desc || '-');

        const kwBox = document.getElementById('pdet-keywords');
        if (kwBox) {
            const kws = String(m['Kata Kunci'] || '').split(',').map(s => s.trim()).filter(Boolean);
            kwBox.innerHTML = kws.length
                ? kws.map(k => `<span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 font-semibold">#${esc(k)}</span>`).join('')
                : '<span class="text-slate-400">-</span>';
        }

        const previewBox = document.getElementById('pdet-preview-box');
        const extLink = d.external_url || '';
        const primaryUrl = d.file_path || d.url || extLink;
        if (previewBox) {
            if (isProgramImageDoc(d) && primaryUrl) {
                previewBox.innerHTML = `<img src="${esc(primaryUrl)}" alt="${esc(d.title)}" class="max-h-[380px] w-full object-contain">`;
            } else if (isProgramVideoDoc(d) && primaryUrl) {
                previewBox.innerHTML = `<video controls class="w-full max-h-[380px] bg-black"><source src="${esc(primaryUrl)}"></video>`;
            } else if (primaryUrl) {
                previewBox.innerHTML = `<div class="p-8 text-center space-y-2"><i class="fas fa-file-lines text-5xl text-amber-400"></i><div class="tvri-keep-white text-white font-bold text-xs">${esc(d.file_name || d.title)}</div><a href="${esc(primaryUrl)}" target="_blank" rel="noopener noreferrer" class="tvri-keep-white inline-flex items-center gap-1.5 px-4 py-2 rounded bg-[#e50914] text-white font-bold text-xs"><i class="fas fa-external-link-alt"></i> Buka / Unduh Berkas</a></div>`;
            } else {
                previewBox.innerHTML = `<div class="p-8 text-center text-white/70 text-xs">Tidak ada berkas pratinjau.</div>`;
            }
        }

        const extBanner = document.getElementById('pdet-ext-banner');
        if (extBanner) {
            if (extLink) {
                extBanner.innerHTML = `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded bg-amber-400 hover:bg-amber-300 text-[#0b1f3a] font-bold text-xs shadow-sm"><i class="fas fa-external-link-alt"></i> Buka Tautan Media Eksternal</a>`;
                extBanner.classList.remove('hidden');
            } else {
                extBanner.innerHTML = '';
                extBanner.classList.add('hidden');
            }
        }

        const metaTable = document.getElementById('pdet-meta-table');
        if (metaTable) {
            const paketName = getProgramDocPaketName(d);
            const ext = getProgramDocExt(d);
            const tglRekam = m['Tgl Rekam'] || (d.created_at || '').slice(0, 10) || '-';
            const tglProd = m['Tgl Produksi'] || (d.created_at || '').slice(0, 10) || '-';
            const tglTayang = m['Tgl Tayang'] || '-';
            const produser = m['Produser'] || d.uploader_name || '-';
            const kamEd = `${m['Kamerawan'] || '-'} / ${m['Editor'] || '-'}`;
            const narLok = `${m['Narasumber'] || '-'} • ${m['Lokasi'] || '-'}`;
            const durFmtRes = `${m['Durasi'] || '00:00'} • ${m['Format'] || ext} • ${m['Resolusi'] || '1920 × 1080'} (${formatBytes(d.file_size)})`;
            const secLabel = d.security_classification_label || 'Biasa / Terbuka';
            const secCls = (d.security_classification || 'biasa') === 'biasa' ? 'bg-emerald-600' : 'bg-[#e50914]';
            const activeY = d.active_retention_years ?? 2;
            const inactiveY = d.inactive_retention_years ?? 3;
            const retUntil = d.retention_until || '-';
            const retBadge = d.retention_status_label || 'Retensi Aktif';
            const dispLabel = d.final_disposition_label || 'Permanen';
            const copyright = d.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku';
            const shaText = d.file_checksum_short ? `<span class="font-mono text-[#0b1f3a]">${esc(d.file_checksum_short)}</span>` : '<span class="text-slate-400">Tautan eksternal / belum dihitung</span>';
            const seksi = m['Seksi'] || 'Arsip Program';
            const tautanHtml = extLink
                ? `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="text-[#005aa9] hover:underline break-all"><i class="fas fa-external-link-alt mr-1"></i>${esc(extLink)}</a> <span class="text-slate-500">(${esc(seksi)})</span>`
                : `<span class="text-slate-600">Penyimpanan Server (${esc(seksi)})</span>`;

            const rows = [
                ['1. Nomor Arsip', `<span class="font-mono font-semibold text-[#0b1f3a]">${esc(nomorArsip)}</span>`],
                ['2. Kode Klasifikasi', `<span class="font-mono font-semibold text-[#0b1f3a]">${esc(d.classification_code || 'PR.02.01')}</span>`],
                ['3. Judul Program', `<span class="font-semibold text-[#0b1f3a]">${esc(d.title || '-')}</span>`],
                ['4. Kategori / Paket', esc(paketName)],
                ['5. Tanggal Peliputan', esc(tglRekam)],
                ['6. Tanggal Produksi', esc(tglProd)],
                ['7. Tanggal Penayangan', esc(tglTayang)],
                ['8. Nama Produser / PJ', esc(produser)],
                ['9. Nama Kamerawan / Editor', esc(kamEd)],
                ['10. Narasumber / Lokasi', esc(narLok)],
                ['11. Durasi / Format / Resolusi', esc(durFmtRes)],
                ['12. Klasifikasi Keamanan', `<span class="tvri-keep-white inline-block px-2 py-0.5 rounded ${secCls} text-white text-[10px] font-bold">${esc(secLabel)}</span>`],
                ['13. Retensi JRA (Aktif/Inaktif)', `<div>${activeY} thn / ${inactiveY} thn (s/d ${esc(retUntil)})</div><span class="tvri-keep-white inline-block mt-1 px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-bold">${esc(retBadge)}</span>`],
                ['14. Nasib Akhir Arsip', `<span class="tvri-keep-white inline-block px-2 py-0.5 rounded bg-slate-600 text-white text-[10px] font-bold">${esc(dispLabel)}</span>`],
                ['15. Hak Cipta / Lisensi', esc(copyright)],
                ['16. Integritas SHA-256', shaText],
                ['17. Folder & Status', `${esc('/' + paketName)} • ${esc(statusText)}`],
                ['18. Tautan & Seksi', tautanHtml],
            ];

            metaTable.innerHTML = rows.map(([label, val], idx) => `
                <tr class="${idx % 2 === 1 ? 'bg-slate-50/70' : 'bg-white'}">
                    <td class="px-3 py-1.5 font-bold text-[#0b1f3a] align-top w-[44%]">${label}</td>
                    <td class="px-3 py-1.5 text-slate-700 align-top break-words">${val}</td>
                </tr>
            `).join('');
        }

        const actEl = document.getElementById('pdet-actions');
        if (actEl) {
            let btns = '';
            if (extLink) btns += `<a href="${esc(extLink)}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded bg-amber-400 hover:bg-amber-300 text-[#0b1f3a] font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-external-link-alt"></i> Buka Tautan Eksternal</a>`;
            if (d.file_path || d.url) btns += `<a href="${esc(d.file_path || d.url)}" target="_blank" rel="noopener noreferrer" class="tvri-keep-white px-3 py-1.5 rounded bg-[#0b1f3a] hover:bg-[#122d54] text-white font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-download"></i> Unduh Media</a>`;
            btns += `<button type="button" onclick="closeProgramDocDetail(); openEditDocumentModal(${d.id});" class="px-3 py-1.5 rounded border border-[#005aa9] text-[#005aa9] hover:bg-blue-50 font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-pen"></i> Edit Arsip</button>`;
            btns += `<button type="button" onclick="verifyProgramDocument(${d.id})" class="px-3 py-1.5 rounded border border-emerald-600 text-emerald-700 hover:bg-emerald-50 font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-fingerprint"></i> Verifikasi SHA-256</button>`;
            btns += `<button type="button" onclick="closeProgramDocDetail(); deleteDocument(${d.id});" class="px-3 py-1.5 rounded border border-red-300 text-[#e50914] hover:bg-red-50 font-bold text-xs inline-flex items-center gap-1"><i class="fas fa-trash"></i> Hapus Arsip</button>`;
            actEl.innerHTML = btns;
        }

        openModal('modal-program-doc-detail');
    }

    function closeProgramDocDetail() {
        const previewBox = document.getElementById('pdet-preview-box');
        if (previewBox) previewBox.innerHTML = '';
        closeModal('modal-program-doc-detail');
    }

    // 2. ARSIP PROGRAM & MONITORING PIPELINE
    function renderMonitoringEcc() {
        renderArsipProgramGallery();
        const programs = ECC_STATE.programs || [];
        const filterStage = document.getElementById('ecc-filter-stage')?.value || 'all';
        const filtered = filterStage === 'all' ? programs : programs.filter(p => p.stage === filterStage);

        const readyCount = programs.filter(p => p.qc_status === 'lulus' || p.stage === 'tayang').length;
        const ontrackPct = programs.length ? Math.round((readyCount / programs.length) * 100) : 0;
        const revCount = programs.filter(p => p.qc_status === 'revisi').length;
        const totalBudget = programs.reduce((acc, p) => acc + Number(p.budget_estimate || 0), 0);

        document.getElementById('ecc-ontrack-rate').textContent = `${ontrackPct}%`;
        document.getElementById('ecc-qc-revision-count').textContent = revCount;
        document.getElementById('ecc-total-budget').textContent = formatRupiah(totalBudget);

        const container = document.getElementById('ecc-monitoring-cards');
        container.innerHTML = filtered.length ? filtered.map(p => {
            const prioColor = p.priority === 'tinggi' ? 'text-red-300 bg-red-500/15 border-red-500/30'
                : p.priority === 'normal' ? 'text-cyan-300 bg-cyan-500/15 border-cyan-500/30'
                : 'text-slate-300 bg-slate-500/15 border-slate-500/30';
            const qcColor = p.qc_status === 'lulus' ? 'text-emerald-300' : p.qc_status === 'revisi' ? 'text-amber-300' : 'text-blue-300';

            return `
                <div class="bg-[#081734] border border-blue-800/80 hover:border-cyan-500/60 rounded-xl p-4 transition-all flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[10px] font-mono font-bold text-cyan-300">${esc(p.code)}</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded border ${prioColor}">${esc(p.priority)}</span>
                        </div>
                        <h4 class="text-sm font-bold text-white leading-snug mb-1">${esc(p.title)}</h4>
                        <p class="text-[11px] text-blue-300/90">${esc(p.category)} • ${esc(p.format_type)} • ${p.duration_minutes} Menit</p>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between text-[11px]">
                            <span class="px-2 py-0.5 rounded border text-[10px] font-bold ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span>
                            <span class="font-mono font-bold text-white">${p.progress}%</span>
                        </div>
                        <div class="w-full h-2 bg-[#06132b] rounded-full overflow-hidden border border-blue-900">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-400 transition-all" style="width:${p.progress}%"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-blue-900/70 text-[10px] text-blue-200">
                            <div><span class="text-blue-400">Produser:</span> ${esc(p.producer_name)}</div>
                            <div><span class="text-blue-400">QC:</span> <span class="font-bold uppercase ${qcColor}">${esc(p.qc_status)}</span></div>
                            <div><span class="text-blue-400">Target:</span> ${esc(p.target_air_date || '-')}</div>
                            <div><span class="text-blue-400">Dokumen:</span> ${p.documents_count} berkas</div>
                        </div>
                    </div>
                </div>
            `;
        }).join('') : `<div class="col-span-full text-center py-10 text-blue-300 text-xs">Tidak ada program pada tahapan ini.</div>`;
    }

    // 3. PERENCANAAN
    function renderPerencanaan() {
        const q = (document.getElementById('plan-search')?.value || '').trim().toLowerCase();
        const cat = document.getElementById('plan-filter-category')?.value || 'all';
        let list = ECC_STATE.programs || [];
        if (cat !== 'all') list = list.filter(p => p.category === cat);
        if (q) list = list.filter(p => p.title.toLowerCase().includes(q) || p.code.toLowerCase().includes(q) || p.producer_name.toLowerCase().includes(q));

        const canEdit = hasPerm('manage_planning');
        const canDelete = hasPerm('delete_records');

        const tbody = document.getElementById('perencanaan-table-body');
        tbody.innerHTML = list.length ? list.map(p => `
            <tr class="hover:bg-blue-900/30 transition-colors">
                <td class="p-3">
                    <div class="font-mono text-[10px] text-cyan-300 font-bold">${esc(p.code)}</div>
                    <div class="font-bold text-white">${esc(p.title)}</div>
                    <div class="text-[10px] text-blue-300/80 line-clamp-1">${esc(p.concept_notes || '-')}</div>
                </td>
                <td class="p-3">
                    <div class="font-semibold text-white">${esc(p.category)}</div>
                    <div class="text-[10px] text-blue-300">${esc(p.format_type)} • ${p.duration_minutes} mnt</div>
                </td>
                <td class="p-3">
                    <div class="text-white">${esc(p.producer_name)}</div>
                    <div class="text-[10px] text-blue-300">${esc(p.studio_location || '-')}</div>
                </td>
                <td class="p-3">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span>
                    <div class="text-[10px] font-mono text-cyan-300 mt-1">${p.progress}% • ${formatRupiah(p.budget_estimate)}</div>
                </td>
                <td class="p-3 font-mono text-blue-200">${esc(p.target_air_date || '-')}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    ${canEdit ? `<button onclick="openProgramModal(${p.id})" class="px-2.5 py-1 rounded bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 mr-1" title="Edit"><i class="fas fa-pen"></i></button>` : ''}
                    ${canDelete ? `<button onclick="deleteProgram(${p.id})" class="px-2.5 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30" title="Hapus"><i class="fas fa-trash"></i></button>` : ''}
                    ${(!canEdit && !canDelete) ? `<span class="text-[10px] text-blue-400">Read-Only</span>` : ''}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6" class="p-6 text-center text-blue-300">Data program tidak ditemukan.</td></tr>`;
    }

    // 6. PENAYANGAN & JADWAL
    function renderPenayangan() {
        const list = ECC_STATE.schedules || [];
        const canSch = hasPerm('manage_schedule');
        const tbody = document.getElementById('schedule-table-body');
        tbody.innerHTML = list.length ? list.map(s => {
            const stBadge = s.status === 'on_air' ? 'bg-red-500/20 text-red-300 border-red-500/40'
                : s.status === 'selesai' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
                : s.status === 'ditunda' ? 'bg-amber-500/20 text-amber-300 border-amber-500/40'
                : 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40';
            return `
                <tr class="hover:bg-blue-900/30">
                    <td class="p-3 font-mono">
                        <div class="font-bold text-white">${esc(s.air_date)}</div>
                        <div class="text-[10px] text-cyan-300">${esc(s.start_time)} - ${esc(s.end_time)} WIT</div>
                    </td>
                    <td class="p-3">
                        <div class="font-bold text-white">${esc(s.program_title)}</div>
                        <div class="text-[10px] text-blue-300">${esc(s.program_code)} • ${esc(s.notes || '-')}</div>
                    </td>
                    <td class="p-3">
                        <div class="text-white font-semibold">${esc(s.channel)}</div>
                        <div class="text-[10px] text-amber-300">${esc(s.slot_type)}</div>
                    </td>
                    <td class="p-3 text-blue-200">${esc(s.operator_name)}</td>
                    <td class="p-3"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border ${stBadge}">${esc(s.status_label)}</span></td>
                    <td class="p-3 text-right whitespace-nowrap">
                        ${s.link ? `<a href="${esc(s.link)}" target="_blank" rel="noopener noreferrer" class="inline-block px-2.5 py-1 rounded bg-amber-500/20 hover:bg-amber-500/40 text-amber-300 border border-amber-500/30 mr-1" title="Buka Link"><i class="fas fa-external-link-alt"></i></a>` : ''}
                        ${canSch ? `
                            <button onclick="openScheduleModal(${s.id})" class="px-2.5 py-1 rounded bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 mr-1"><i class="fas fa-pen"></i></button>
                            <button onclick="deleteSchedule(${s.id})" class="px-2.5 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30"><i class="fas fa-trash"></i></button>
                        ` : `<span class="text-[10px] text-blue-400">Read-Only</span>`}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="6" class="p-6 text-center text-blue-300">Belum ada jadwal siaran terdaftar.</td></tr>`;
    }

    // 7. EVALUASI PROGRAM
    function renderEvaluasi() {
        const list = ECC_STATE.evaluations || [];
        const canDelete = hasPerm('delete_records');
        const container = document.getElementById('evaluations-list');
        container.innerHTML = list.length ? list.map(ev => `
            <div class="bg-[#081734] border border-blue-800/80 rounded-xl p-4 space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-mono text-cyan-300">${esc(ev.program_code)} • Evaluasi: ${esc(ev.evaluated_at)}</span>
                        <h4 class="text-sm font-bold text-white">${esc(ev.program_title)}</h4>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-cyan-500/20 border border-cyan-400/40 text-cyan-300 font-extrabold text-xs">Skor ${ev.average_score}</span>
                        ${canDelete ? `<button onclick="deleteEvaluation(${ev.id})" class="text-red-400 hover:text-red-300 p-1"><i class="fas fa-trash text-xs"></i></button>` : ''}
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 text-[11px] text-blue-200">
                    <span><i class="fas fa-user-tie text-cyan-400 mr-1"></i> ${esc(ev.evaluator_name)}</span>
                    <span>Konten: <strong class="text-white">${ev.content_score}</strong></span>
                    <span>Teknis: <strong class="text-white">${ev.technical_score}</strong></span>
                    <span>Pemirsa: <strong class="text-emerald-300">${Number(ev.audience_reach || 0).toLocaleString('id-ID')}</strong></span>
                    <span>Share: <strong class="text-amber-300">${ev.rating_share}%</strong></span>
                </div>
                <p class="text-xs text-blue-100 leading-relaxed">${esc(ev.summary)}</p>
                ${ev.recommendation ? `<p class="text-[11px] text-amber-200/90 bg-amber-500/10 border border-amber-500/20 rounded-lg px-3 py-2"><i class="fas fa-lightbulb mr-1"></i> <strong>Rekomendasi:</strong> ${esc(ev.recommendation)}</p>` : ''}
            </div>
        `).join('') : `<p class="text-xs text-blue-300 text-center py-6">Belum ada data evaluasi program.</p>`;

        renderEvaluationChart();
    }

    function renderEvaluationChart() {
        const canvas = document.getElementById('chart-evaluation-scores');
        if (!canvas || typeof Chart === 'undefined') return;
        if (evalChart) evalChart.destroy();
        const list = ECC_STATE.evaluations || [];
        evalChart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: list.map(e => e.program_code || 'PRG'),
                datasets: [
                    { label: 'Skor Konten', data: list.map(e => e.content_score), backgroundColor: '#06b6d4', borderRadius: 4 },
                    { label: 'Skor Teknis', data: list.map(e => e.technical_score), backgroundColor: '#f59e0b', borderRadius: 4 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { color: '#334155', font: { size: 10 } }, grid: { display: false } },
                    y: { beginAtZero: true, max: 100, ticks: { color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(15,23,42,0.08)' } }
                },
                plugins: { legend: { labels: { color: '#334155', font: { size: 10 } } } }
            }
        });
    }

    // 8. KALENDER PROGRAM
    function changeCalendarMonth(delta) {
        calendarDate = new Date(calendarDate.getFullYear(), calendarDate.getMonth() + delta, 1);
        renderKalender();
    }

    function renderKalender() {
        const year = calendarDate.getFullYear();
        const month = calendarDate.getMonth();
        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        document.getElementById('calendar-month-label').textContent = `${monthNames[month]} ${year}`;

        const events = [];
        (ECC_STATE.programs || []).forEach(p => {
            if (p.production_date) events.push({ date: p.production_date, type: 'produksi', title: `Produksi: ${p.title}`, code: p.code });
            if (p.target_air_date) events.push({ date: p.target_air_date, type: 'target', title: `Target Tayang: ${p.title}`, code: p.code });
        });
        (ECC_STATE.schedules || []).forEach(s => {
            if (s.air_date) events.push({ date: s.air_date, type: 'siaran', title: `Siaran ${s.start_time}: ${s.program_title}`, code: s.program_code });
        });

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const grid = document.getElementById('calendar-grid');
        let cells = '';

        for (let i = 0; i < firstDay; i++) {
            cells += `<div class="min-h-[68px] rounded-lg bg-[#071633]/40 border border-blue-950/60"></div>`;
        }

        const monthStr = String(month + 1).padStart(2, '0');
        const monthEvents = [];

        for (let day = 1; day <= daysInMonth; day++) {
            const iso = `${year}-${monthStr}-${String(day).padStart(2, '0')}`;
            const dayEvs = events.filter(ev => ev.date === iso);
            dayEvs.forEach(ev => monthEvents.push(ev));

            const dots = dayEvs.slice(0, 3).map(ev => {
                const bg = ev.type === 'produksi' ? 'bg-amber-400/20 text-amber-200 border-amber-400/40'
                    : ev.type === 'siaran' ? 'bg-cyan-400/20 text-cyan-200 border-cyan-400/40'
                    : 'bg-emerald-400/20 text-emerald-200 border-emerald-400/40';
                return `<div class="truncate text-[9px] px-1 py-0.5 rounded border ${bg}" title="${esc(ev.title)}">${esc(ev.code || '')}</div>`;
            }).join('');

            cells += `
                <div class="min-h-[68px] p-1.5 rounded-lg bg-[#081734] border border-blue-900/70 flex flex-col gap-1">
                    <span class="text-[11px] font-bold text-blue-200">${day}</span>
                    ${dots}
                </div>
            `;
        }
        grid.innerHTML = cells;

        monthEvents.sort((a, b) => a.date.localeCompare(b.date));
        const agendaEl = document.getElementById('calendar-agenda-list');
        agendaEl.innerHTML = monthEvents.length ? monthEvents.map(ev => {
            const dot = ev.type === 'produksi' ? 'bg-amber-400' : ev.type === 'siaran' ? 'bg-cyan-400' : 'bg-emerald-400';
            return `
                <div class="p-2.5 rounded-lg bg-[#081734] border border-blue-800/70 flex items-start gap-2.5">
                    <span class="w-2 h-2 rounded-full ${dot} mt-1.5 shrink-0"></span>
                    <div class="min-w-0">
                        <div class="text-[10px] font-mono text-cyan-300">${esc(ev.date)}</div>
                        <div class="text-xs font-semibold text-white leading-snug">${esc(ev.title)}</div>
                    </div>
                </div>
            `;
        }).join('') : `<p class="text-xs text-blue-300 text-center py-6">Tidak ada agenda di bulan ini.</p>`;
    }

    // 9. ARSIP PROGRAM & TAMBAH PAKET (SINKRON BUKTI TAYANG)
    const PACKAGE_STATUS_BADGES = {
        tersedia: 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40',
        siap_tayang: 'bg-blue-500/20 text-blue-200 border-blue-500/40',
        sudah_tayang: 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
        revisi: 'bg-amber-500/20 text-amber-300 border-amber-500/40',
    };

    function renderArsipPackageFolders(activePkgId) {
        const container = document.getElementById('arsip-package-folders');
        if (!container) return;
        const pkgNames = ECC_STATE.package_names || [];
        const allPackages = ECC_STATE.packages || [];

        const isAll = !activePkgId || activePkgId === 'all';
        const activePn = !isAll ? pkgNames.find(pn => String(pn.id) === String(activePkgId)) : null;

        const pathEl = document.getElementById('arsip-folder-active-path');
        if (pathEl) {
            pathEl.textContent = activePn ? (activePn.folder_path || `/Arsip Program/${activePn.name}`) : '/Arsip Program/Semua Paket';
        }

        const quickEl = document.getElementById('arsip-folder-quick-action');
        if (quickEl) {
            quickEl.innerHTML = activePn
                ? `<button onclick="openUploadForPackage(${activePn.id})" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-red-600 hover:bg-red-500 text-white font-bold text-[11px] shadow transition-colors"><i class="fas fa-cloud-arrow-up"></i> Upload ke ${esc(activePn.name)}</button>`
                : `<span class="text-[10px] text-blue-300/80">Klik folder untuk membuka &amp; mengarsipkan sesuai paket</span>`;
        }

        const allBtn = `
            <button type="button" onclick="selectArsipPackageFolder('all')" class="text-left p-2.5 rounded-lg border transition-all flex items-center gap-2.5 ${isAll ? 'bg-cyan-500/15 border-cyan-400 text-white shadow' : 'bg-[#071633] border-blue-800/80 text-blue-200 hover:border-cyan-500/60'}">
                <div class="w-8 h-8 rounded-lg bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center text-cyan-300 shrink-0">
                    <i class="fas fa-folder-open text-sm"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold truncate">Semua Paket</div>
                    <div class="text-[10px] text-blue-300">${allPackages.length} arsip</div>
                </div>
            </button>
        `;

        const folderCards = pkgNames.map(pn => {
            const count = allPackages.filter(p => String(p.program_package_name_id || '') === String(pn.id)).length;
            const isActive = String(activePkgId) === String(pn.id);
            const color = pn.color || '#0b3b75';
            return `
                <button type="button" onclick="selectArsipPackageFolder(${pn.id})" class="text-left p-2.5 rounded-lg border transition-all flex items-center gap-2.5 ${isActive ? 'bg-cyan-500/15 border-cyan-400 text-white shadow' : 'bg-[#071633] border-blue-800/80 text-blue-200 hover:border-cyan-500/60'}">
                    <div class="w-8 h-8 rounded-lg border border-white/15 flex items-center justify-center shrink-0" style="background:${esc(color)}26; color:${esc(color)}">
                        <i class="fas ${isActive ? 'fa-folder-open' : 'fa-folder'} text-sm" style="color:${esc(color)}; filter: brightness(1.45);"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold text-white truncate" title="${esc(pn.name)}">${esc(pn.name)}</div>
                        <div class="text-[10px] text-cyan-300">${count} arsip</div>
                    </div>
                </button>
            `;
        }).join('');

        container.innerHTML = allBtn + folderCards;
    }

    function selectArsipPackageFolder(pkgId) {
        const sel = document.getElementById('arsip-prg-package-name');
        if (sel) sel.value = String(pkgId);
        renderArsipProgram();
    }

    function openPackageFolderInArsip(pkgId) {
        const sel = document.getElementById('arsip-prg-package-name');
        if (sel) sel.value = String(pkgId);
        switchEccModule('arsip-program');
        renderArsipProgram();
    }

    function renderArsipProgram() {
        const allPackages = ECC_STATE.packages || [];
        const q = (document.getElementById('arsip-prg-search')?.value || '').trim().toLowerCase();
        const pkgNameId = document.getElementById('arsip-prg-package-name')?.value || 'all';
        const cat = document.getElementById('arsip-prg-category')?.value || 'all';
        const ptype = document.getElementById('arsip-prg-type')?.value || 'all';
        const yr = document.getElementById('arsip-prg-year')?.value || 'all';

        renderArsipPackageFolders(pkgNameId);

        const totalEl = document.getElementById('pkg-kpi-total');
        const readyEl = document.getElementById('pkg-kpi-ready');
        const availEl = document.getElementById('pkg-kpi-available');
        const sizeEl = document.getElementById('pkg-kpi-size');
        if (totalEl) totalEl.textContent = allPackages.length;
        if (readyEl) readyEl.textContent = allPackages.filter(p => p.status === 'siap_tayang' || p.status === 'sudah_tayang').length;
        if (availEl) availEl.textContent = allPackages.filter(p => p.status === 'tersedia').length;
        if (sizeEl) sizeEl.textContent = formatBytes(allPackages.reduce((acc, p) => acc + Number(p.file_size || 0), 0));

        let list = allPackages;
        if (pkgNameId !== 'all') list = list.filter(p => String(p.program_package_name_id || '') === String(pkgNameId));
        if (cat !== 'all') list = list.filter(p => p.category === cat);
        if (ptype !== 'all') list = list.filter(p => p.package_type === ptype);
        if (yr !== 'all') {
            list = list.filter(p => {
                const yB = extractEccYear(p.broadcast_date);
                const yP = extractEccYear(p.production_date);
                const yC = extractEccYear(p.created_at);
                return yB === yr || yP === yr || yC === yr;
            });
        }
        if (q) {
            list = list.filter(p => (
                (p.package_code || '') + ' ' +
                (p.package_name || '') + ' ' +
                (p.title || '') + ' ' +
                (p.program_title || '') + ' ' +
                (p.episode_info || '') + ' ' +
                (p.category || '') + ' ' +
                (p.package_type || '') + ' ' +
                (p.producer_name || '') + ' ' +
                (p.editor_name || '')
            ).toLowerCase().includes(q));
        }

        const canEdit = hasPerm('manage_planning') || hasPerm('manage_production');
        const canDel = hasPerm('delete_records');
        const tbody = document.getElementById('arsip-program-tbody');
        if (!tbody) return;

        tbody.innerHTML = list.length ? list.map(p => `
            <tr class="hover:bg-blue-900/30 transition-colors">
                <td class="p-3">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="font-mono text-[10px] text-amber-300 font-bold">${esc(p.package_code)} • ${esc(p.classification_code || 'PR.03')}</span>
                        ${p.package_name ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#081734] border border-blue-700/80 text-white"><span class="w-2 h-2 rounded-sm inline-block" style="background:${esc(p.package_color || '#0b3b75')}"></span>${esc(p.package_name)}</span>` : ''}
                    </div>
                    <div class="font-bold text-white mt-0.5">${esc(p.title)}</div>
                    <div class="text-[10px] text-blue-300 mt-0.5">${esc(p.program_title)}</div>
                </td>
                <td class="p-3">
                    <div class="text-white font-semibold">${esc(p.category)}</div>
                    <div class="text-[10px] text-cyan-300">${esc(p.package_type)}</div>
                </td>
                <td class="p-3">
                    <div class="text-white">${esc(p.episode_info || '-')}</div>
                    <div class="text-[10px] text-blue-300">${esc(p.duration || '-')} • ${esc(p.format_file || '-')}</div>
                </td>
                <td class="p-3">
                    <div class="text-white">${esc(p.producer_name)}</div>
                    <div class="text-[10px] font-mono text-blue-300">Prod: ${esc(p.production_date || '-')} | Tayang: ${esc(p.broadcast_date || '-')}</div>
                </td>
                <td class="p-3">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${PACKAGE_STATUS_BADGES[p.status] || 'bg-slate-500/20 text-slate-200 border-slate-500/40'}">${esc(p.status_label)}</span>
                    <div class="text-[10px] text-blue-300 mt-1">${esc(p.security_classification_label || 'Biasa')} • ${esc(p.final_disposition_label || 'Permanen')}</div>
                </td>
                <td class="p-3 text-right whitespace-nowrap">
                    <button onclick="openPackageDetail(${p.id})" class="px-2.5 py-1 rounded bg-slate-500/20 hover:bg-slate-500/40 text-blue-200 border border-blue-500/30 mr-1" title="Detail Paket"><i class="fas fa-eye"></i></button>
                    ${p.url ? `<a href="${esc(p.url)}" target="_blank" rel="noopener noreferrer" class="inline-block px-2.5 py-1 rounded bg-cyan-500/20 hover:bg-cyan-500/40 text-cyan-300 border border-cyan-500/30 mr-1" title="Buka / Unduh Paket"><i class="fas fa-external-link-alt"></i></a>` : ''}
                    <button onclick="verifyProgramPackage(${p.id})" class="px-2.5 py-1 rounded bg-emerald-500/20 hover:bg-emerald-500/40 text-emerald-300 border border-emerald-500/30 mr-1" title="Verifikasi SHA-256"><i class="fas fa-fingerprint"></i></button>
                    ${canEdit ? `<button onclick="editProgramPackage(${p.id})" class="px-2.5 py-1 rounded bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 mr-1" title="Edit Paket"><i class="fas fa-pen"></i></button>` : ''}
                    ${canDel ? `<button onclick="deleteProgramPackage(${p.id})" class="px-2.5 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30" title="Hapus Paket"><i class="fas fa-trash"></i></button>` : ''}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6" class="p-6 text-center text-blue-300">Belum ada data paket pada Arsip Program untuk filter ini.</td></tr>`;
    }

    function renderTambahPaketTable() {
        const list = ECC_STATE.package_names || [];
        const badge = document.getElementById('pkg-names-count-badge');
        if (badge) badge.textContent = `${list.length} Paket`;

        const canDel = hasPerm('delete_records');
        const tbody = document.getElementById('pkg-names-tbody');
        if (!tbody) return;

        tbody.innerHTML = list.length ? list.map((pn, idx) => {
            const num = String(idx + 1).padStart(2, '0');
            return `
                <tr class="hover:bg-blue-900/30 transition-colors">
                    <td class="p-3 font-mono text-blue-300 font-semibold">${num}</td>
                    <td class="p-3">
                        <button type="button" onclick="openPackageFolderInArsip(${pn.id})" class="flex items-center gap-2.5 text-left group" title="Buka folder ${esc(pn.name)} di Arsip Program">
                            <span class="w-4 h-4 rounded shrink-0 border border-white/20 shadow-sm" style="background:${esc(pn.color || '#0b3b75')}"></span>
                            <div>
                                <div class="font-bold text-white group-hover:text-cyan-300 transition-colors">${esc(pn.name)}</div>
                                <div class="text-[10px] font-mono text-blue-300/80"><i class="fas fa-folder text-amber-400/80 mr-1"></i>${esc(pn.folder_path || '/Arsip Program/' + pn.name)}</div>
                            </div>
                        </button>
                    </td>
                    <td class="p-3 text-blue-200 max-w-xs">${esc(pn.description || '-')}</td>
                    <td class="p-3 text-center">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#081734] border border-blue-700/80 text-cyan-300">${pn.archives_count ?? 0} arsip</span>
                    </td>
                    <td class="p-3 text-right whitespace-nowrap">
                        <button onclick="openUploadForPackage(${pn.id})" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-500 text-white font-bold text-[11px] shadow transition-colors mr-1" title="Upload file sesuai paket ${esc(pn.name)} dan sinkronkan ke Bukti Tayang">
                            <i class="fas fa-cloud-arrow-up"></i> Upload
                        </button>
                        ${canDel ? `<button onclick="deletePackageName(${pn.id})" class="px-2.5 py-1.5 rounded-lg bg-red-500/15 hover:bg-red-500/35 text-red-300 border border-red-500/30 transition-colors" title="Hapus Nama Paket"><i class="fas fa-trash"></i></button>` : ''}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="5" class="p-6 text-center text-blue-300">Belum ada nama paket program. Tambahkan nama paket di form sebelah kiri.</td></tr>`;
    }

    function openTambahPaketMenu() {
        switchEccModule('tambah-paket');
    }

    async function handleCreatePackageName(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-pkg-name');
        btn.disabled = true;
        try {
            const payload = {
                name: document.getElementById('pkg-name-input').value.trim(),
                color: document.getElementById('pkg-name-color').value || '#0b3b75',
                description: document.getElementById('pkg-name-desc').value.trim() || null,
            };
            const res = await fetch(ECC_ROUTES.packageNamesStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan nama paket.');

            ECC_STATE.package_names = json.package_names || [...(ECC_STATE.package_names || []), json.package_name];
            document.getElementById('form-package-name').reset();
            document.getElementById('pkg-name-color').value = '#0b3b75';
            populatePackageNameSelects();
            renderTambahPaketTable();
            renderArsipProgram();
            renderEccBuktiTayang();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    }

    async function deletePackageName(id) {
        const pn = (ECC_STATE.package_names || []).find(item => item.id === id);
        if (!confirm(`Hapus nama paket "${pn ? pn.name : ''}" dari daftar?`)) return;
        try {
            const res = await fetch(`${ECC_ROUTES.packageNamesBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus nama paket.');
            ECC_STATE.package_names = json.package_names || (ECC_STATE.package_names || []).filter(item => item.id !== id);
            populatePackageNameSelects();
            renderTambahPaketTable();
            renderArsipProgram();
            renderEccBuktiTayang();
            showEccToast(json.message, 'info');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    function openUploadForPackage(packageNameId = null) {
        resetPackageForm();
        const today = new Date().toISOString().slice(0, 10);
        document.getElementById('pkg-prod-date').value = today;
        document.getElementById('pkg-broadcast-date').value = today;
        document.getElementById('pkg-sync-bukti-box').classList.remove('hidden');
        document.getElementById('pkg-sync-bukti').checked = true;

        if (packageNameId) {
            const pn = (ECC_STATE.package_names || []).find(item => item.id === Number(packageNameId));
            if (pn) {
                document.getElementById('pkg-package-name-id').value = pn.id;
                document.getElementById('pkg-title').value = `${pn.name} — `;
                document.getElementById('modal-upload-pkg-title').textContent = `Upload File Paket: ${pn.name}`;
                document.getElementById('modal-upload-pkg-swatch').style.background = pn.color || '#0b3b75';
            }
        }
        openModal('modal-upload-paket');
    }

    function onUploadModalPackageChange() {
        const selId = document.getElementById('pkg-package-name-id')?.value;
        const pn = (ECC_STATE.package_names || []).find(item => String(item.id) === String(selId));
        if (pn) {
            document.getElementById('modal-upload-pkg-title').textContent = `Upload File Paket: ${pn.name}`;
            document.getElementById('modal-upload-pkg-swatch').style.background = pn.color || '#0b3b75';
            const titleEl = document.getElementById('pkg-title');
            if (titleEl && (!titleEl.value.trim() || titleEl.value.trim().endsWith('—'))) {
                titleEl.value = `${pn.name} — `;
            }
        } else {
            document.getElementById('modal-upload-pkg-title').textContent = 'Upload File Paket Program';
            document.getElementById('modal-upload-pkg-swatch').style.background = '#22d3ee';
        }
    }

    function resetPackageForm() {
        const form = document.getElementById('form-program-package');
        if (form) form.reset();
        const idEl = document.getElementById('pkg-id');
        if (idEl) idEl.value = '';
        const titleEl = document.getElementById('modal-upload-pkg-title');
        if (titleEl) titleEl.textContent = 'Upload File Paket Program';
        const swatch = document.getElementById('modal-upload-pkg-swatch');
        if (swatch) swatch.style.background = '#22d3ee';
        const btnLbl = document.getElementById('btn-submit-pkg-label');
        if (btnLbl) btnLbl.textContent = 'Upload & Sinkronkan';
    }

    function editProgramPackage(id) {
        const p = (ECC_STATE.packages || []).find(item => item.id === id);
        if (!p) return;
        resetPackageForm();
        document.getElementById('pkg-id').value = p.id;
        document.getElementById('pkg-package-name-id').value = p.program_package_name_id || '';
        document.getElementById('pkg-title').value = p.title || '';
        document.getElementById('pkg-program-id').value = p.broadcast_program_id || '';
        document.getElementById('pkg-category').value = p.category || 'Full Tayangan';
        document.getElementById('pkg-type').value = p.package_type || 'Paket Siaran';
        document.getElementById('pkg-episode').value = p.episode_info || '';
        document.getElementById('pkg-duration').value = p.duration || '';
        document.getElementById('pkg-status').value = p.status || 'tersedia';
        document.getElementById('pkg-producer').value = p.producer_name || '';
        document.getElementById('pkg-editor').value = p.editor_name || '';
        document.getElementById('pkg-prod-date').value = p.production_date || '';
        document.getElementById('pkg-broadcast-date').value = p.broadcast_date || '';
        document.getElementById('pkg-format').value = p.format_file || 'MP4 / HD 1080p';
        document.getElementById('pkg-classification-code').value = p.classification_code || '';
        document.getElementById('pkg-external-url').value = p.external_url || '';
        document.getElementById('pkg-security-class').value = p.security_classification || 'biasa';
        document.getElementById('pkg-retention-active').value = p.active_retention_years ?? 2;
        document.getElementById('pkg-retention-inactive').value = p.inactive_retention_years ?? 3;
        document.getElementById('pkg-final-disposition').value = p.final_disposition || 'permanen';
        document.getElementById('pkg-copyright').value = p.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku';
        document.getElementById('pkg-notes').value = p.notes || '';
        document.getElementById('pkg-sync-bukti-box').classList.add('hidden');
        document.getElementById('pkg-sync-bukti').checked = false;

        document.getElementById('modal-upload-pkg-title').textContent = `Edit Paket — ${p.package_code}`;
        document.getElementById('modal-upload-pkg-swatch').style.background = p.package_color || '#f59e0b';
        document.getElementById('btn-submit-pkg-label').textContent = 'Perbarui Paket Program';

        openModal('modal-upload-paket');
    }

    function openPackageDetail(id) {
        const p = (ECC_STATE.packages || []).find(item => item.id === id);
        if (!p) return;
        document.getElementById('modal-pkg-detail-title').textContent = `Detail Paket — ${p.package_code}`;
        document.getElementById('modal-pkg-detail-body').innerHTML = `
            <div class="p-3.5 rounded-xl bg-[#081734] border border-blue-800/80">
                <div class="flex items-center justify-between gap-2 mb-1.5 flex-wrap">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-[11px] font-bold text-amber-300">${esc(p.package_code)} • ${esc(p.classification_code || 'PR.03')}</span>
                        ${p.package_name ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#071633] border border-blue-700/80 text-white"><span class="w-2 h-2 rounded-sm" style="background:${esc(p.package_color || '#0b3b75')}"></span>${esc(p.package_name)}</span>` : ''}
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${PACKAGE_STATUS_BADGES[p.status] || ''}">${esc(p.status_label)}</span>
                </div>
                <h4 class="text-sm font-bold text-white">${esc(p.title)}</h4>
                <p class="text-[11px] text-cyan-300 mt-1">${esc(p.program_title)}</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                    <div class="text-[10px] uppercase text-blue-400 font-bold">Kategori &amp; Jenis</div>
                    <div class="font-semibold text-white mt-0.5">${esc(p.category)} — ${esc(p.package_type)}</div>
                </div>
                <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                    <div class="text-[10px] uppercase text-blue-400 font-bold">Episode &amp; Durasi</div>
                    <div class="font-semibold text-white mt-0.5">${esc(p.episode_info || '-')} (${esc(p.duration || '-')})</div>
                </div>
                <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                    <div class="text-[10px] uppercase text-blue-400 font-bold">Produser &amp; Editor</div>
                    <div class="font-semibold text-white mt-0.5">${esc(p.producer_name)} / ${esc(p.editor_name || '-')}</div>
                </div>
                <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                    <div class="text-[10px] uppercase text-blue-400 font-bold">Tanggal Produksi / Tayang</div>
                    <div class="font-mono text-white mt-0.5">${esc(p.production_date || '-')} / ${esc(p.broadcast_date || '-')}</div>
                </div>
                <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                    <div class="text-[10px] uppercase text-blue-400 font-bold">Format &amp; Berkas</div>
                    <div class="font-semibold text-white mt-0.5">${esc(p.format_file || '-')}</div>
                    <div class="text-[10px] text-blue-300 truncate">${esc(p.file_name || 'Tanpa file')} (${formatBytes(p.file_size)})</div>
                </div>
                <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                    <div class="text-[10px] uppercase text-blue-400 font-bold">Kearsipan &amp; JRA</div>
                    <div class="font-semibold text-white mt-0.5">${esc(p.security_classification_label || 'Biasa')} • ${esc(p.final_disposition_label || 'Permanen')}</div>
                    <div class="text-[10px] text-blue-300">Retensi s/d ${esc(p.retention_until || '-')}</div>
                </div>
            </div>
            ${p.file_checksum_short ? `<div class="p-2.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 font-mono text-[10px] text-emerald-300"><i class="fas fa-fingerprint mr-1"></i> SHA-256: ${esc(p.file_checksum)}</div>` : ''}
            <div class="p-3 rounded-lg bg-[#071633] border border-blue-900/70">
                <div class="text-[10px] uppercase text-blue-400 font-bold mb-1">Sinopsis / Catatan Paket</div>
                <p class="text-blue-100 leading-relaxed">${esc(p.notes || 'Tidak ada catatan tambahan.')}</p>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-blue-800/70">
                ${p.url ? `<a href="${esc(p.url)}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold"><i class="fas fa-external-link-alt mr-1"></i> Buka / Unduh Paket</a>` : ''}
                <button type="button" onclick="closeModal('modal-package-detail')" class="px-4 py-2 rounded-lg border border-blue-700 text-blue-200 hover:bg-blue-900/50">Tutup</button>
            </div>
        `;
        openModal('modal-package-detail');
    }

    async function handleSaveProgramPackage(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-pkg');
        btn.disabled = true;

        const id = document.getElementById('pkg-id').value;
        const formData = new FormData();
        const pkgNameId = document.getElementById('pkg-package-name-id')?.value;
        if (pkgNameId) formData.append('program_package_name_id', pkgNameId);
        const prgId = document.getElementById('pkg-program-id').value;
        if (prgId) formData.append('broadcast_program_id', prgId);
        formData.append('title', document.getElementById('pkg-title').value.trim());
        formData.append('category', document.getElementById('pkg-category').value);
        formData.append('package_type', document.getElementById('pkg-type').value);
        formData.append('episode_info', document.getElementById('pkg-episode').value.trim());
        formData.append('duration', document.getElementById('pkg-duration').value.trim());
        formData.append('status', document.getElementById('pkg-status').value);
        formData.append('producer_name', document.getElementById('pkg-producer').value.trim());
        formData.append('editor_name', document.getElementById('pkg-editor').value.trim());
        const prodDate = document.getElementById('pkg-prod-date').value;
        if (prodDate) formData.append('production_date', prodDate);
        const bcDate = document.getElementById('pkg-broadcast-date').value;
        if (bcDate) formData.append('broadcast_date', bcDate);
        formData.append('format_file', document.getElementById('pkg-format').value);
        formData.append('classification_code', document.getElementById('pkg-classification-code').value.trim());
        formData.append('security_classification', document.getElementById('pkg-security-class').value);
        formData.append('active_retention_years', document.getElementById('pkg-retention-active').value || '2');
        formData.append('inactive_retention_years', document.getElementById('pkg-retention-inactive').value || '3');
        formData.append('final_disposition', document.getElementById('pkg-final-disposition').value);
        formData.append('copyright_license', document.getElementById('pkg-copyright').value.trim());
        const extUrl = document.getElementById('pkg-external-url').value.trim();
        if (extUrl) formData.append('external_url', extUrl);
        const notes = document.getElementById('pkg-notes').value.trim();
        if (notes) formData.append('notes', notes);

        if (!id && document.getElementById('pkg-sync-bukti')?.checked) {
            formData.append('sync_bukti_tayang', '1');
            formData.append('start_time', document.getElementById('pkg-start-time')?.value || '19:00');
            formData.append('end_time', document.getElementById('pkg-end-time')?.value || '20:00');
            formData.append('channel', document.getElementById('pkg-channel')?.value.trim() || 'TVRI Maluku HD');
            formData.append('slot_type', document.getElementById('pkg-slot-type')?.value || 'Prime Time');
            formData.append('operator_name', document.getElementById('pkg-operator')?.value.trim() || 'Fajar Tuhuteru');
            formData.append('schedule_status', document.getElementById('pkg-schedule-status')?.value || 'selesai');
        }

        const fileInput = document.getElementById('pkg-file');
        if (fileInput.files && fileInput.files[0]) {
            formData.append('file', fileInput.files[0]);
        }

        const url = id ? `${ECC_ROUTES.packagesBase}/${id}` : ECC_ROUTES.packagesStore;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: formData,
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan paket program.');

            if (!ECC_STATE.packages) ECC_STATE.packages = [];
            if (id) {
                const idx = ECC_STATE.packages.findIndex(p => p.id === Number(id));
                if (idx >= 0) ECC_STATE.packages[idx] = json.package;
            } else {
                ECC_STATE.packages.unshift(json.package);
            }
            if (json.created_program && !ECC_STATE.programs.some(p => p.id === json.created_program.id)) {
                ECC_STATE.programs.unshift(json.created_program);
            }
            if (json.schedule) {
                ECC_STATE.schedules.unshift(json.schedule);
            }
            if (json.package_names) {
                ECC_STATE.package_names = json.package_names;
            }
            ECC_STATE.analytics = json.analytics;
            closeModal('modal-upload-paket');
            resetPackageForm();
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    }

    async function verifyProgramPackage(id) {
        try {
            const res = await fetch(`${ECC_ROUTES.packagesBase}/${id}/verify`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memverifikasi integritas paket.');
            const idx = (ECC_STATE.packages || []).findIndex(p => p.id === id);
            if (idx >= 0 && json.package) ECC_STATE.packages[idx] = json.package;
            renderAllEcc();
            showEccToast(`Integritas Paket: ${json.verification.label}`, json.verification.status === 'corrupted' || json.verification.status === 'missing' ? 'error' : 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function deleteProgramPackage(id) {
        if (!confirm('Hapus paket program ini dari Arsip Program?')) return;
        try {
            const res = await fetch(`${ECC_ROUTES.packagesBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus paket program.');
            ECC_STATE.packages = (ECC_STATE.packages || []).filter(p => p.id !== id);
            if (json.package_names) ECC_STATE.package_names = json.package_names;
            ECC_STATE.analytics = json.analytics;
            renderAllEcc();
            showEccToast(json.message, 'info');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    // 12. METADATA & 13. BUKTI TAYANG (REAL-TIME YEAR 2024-2045)
    function extractEccYear(dateStr) {
        const m = String(dateStr || '').match(/^(\d{4})/);
        return m ? m[1] : '';
    }

    function initEccRealtimeYears() {
        const currentYear = String(new Date().getFullYear());
        const liveYearEl = document.getElementById('ecc-meta-live-year');
        if (liveYearEl) liveYearEl.textContent = currentYear;

        document.querySelectorAll('.ecc-year-select').forEach(sel => {
            Array.from(sel.options).forEach(opt => {
                if (opt.value === currentYear && !opt.textContent.includes('Sekarang')) {
                    opt.textContent = `${currentYear} (Sekarang)`;
                }
            });
        });
    }

    function renderEccMetadata() {
        const q = (document.getElementById('ecc-meta-search')?.value || '').trim().toLowerCase();
        const yr = document.getElementById('ecc-meta-year')?.value || 'all';
        let list = ECC_STATE.programs || [];

        if (yr !== 'all') {
            list = list.filter(p => {
                const yTarget = extractEccYear(p.target_air_date);
                const yProd = extractEccYear(p.production_date);
                const yUpd = extractEccYear(p.updated_at);
                return yTarget === yr || yProd === yr || yUpd === yr;
            });
        }
        if (q) {
            list = list.filter(p => (p.code + ' ' + p.title + ' ' + p.category + ' ' + p.producer_name + ' ' + (p.editor_name || '') + ' ' + (p.studio_location || '')).toLowerCase().includes(q));
        }

        const countEl = document.getElementById('ecc-meta-count');
        const docsEl = document.getElementById('ecc-meta-docs');
        if (countEl) countEl.textContent = list.length;
        if (docsEl) docsEl.textContent = list.reduce((acc, p) => acc + Number(p.documents_count || 0), 0);

        const canEdit = hasPerm('manage_planning');
        const canDel = hasPerm('delete_records');
        const tbody = document.getElementById('ecc-metadata-tbody');
        if (!tbody) return;

        tbody.innerHTML = list.length ? list.map(p => `
            <tr class="hover:bg-blue-900/30 transition-colors">
                <td class="p-3">
                    <div class="font-mono text-[10px] text-cyan-300 font-bold">${esc(p.code)} • ${esc(p.classification_code || 'PR.01')}</div>
                    <div class="font-bold text-white">${esc(p.title)}</div>
                    <div class="text-[10px] text-blue-300 mt-0.5">${esc(p.security_classification_label || 'Biasa')} • JRA: ${esc(p.final_disposition_label || 'Permanen')} (s/d ${esc(p.retention_until || '-')})</div>
                </td>
                <td class="p-3">
                    <div class="text-white font-semibold">${esc(p.category)}</div>
                    <div class="text-[10px] text-blue-300">${esc(p.format_type)} • ${p.duration_minutes} Menit</div>
                </td>
                <td class="p-3">
                    <div class="text-white">Prod: ${esc(p.producer_name)}</div>
                    <div class="text-[10px] text-blue-300">Ed: ${esc(p.editor_name || '-')} • ${esc(p.studio_location || '-')}</div>
                </td>
                <td class="p-3 font-mono text-[11px] text-blue-200">
                    <div>Prod: ${esc(p.production_date || '-')}</div>
                    <div class="text-cyan-300">Tayang: ${esc(p.target_air_date || '-')}</div>
                </td>
                <td class="p-3">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span>
                    <div class="text-[10px] font-mono text-emerald-300 mt-1 uppercase">QC: ${esc(p.qc_status)} (${p.progress}%)</div>
                </td>
                <td class="p-3 text-right whitespace-nowrap">
                    ${canEdit ? `<button onclick="openProgramModal(${p.id})" class="px-2.5 py-1 rounded bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 mr-1" title="Edit MetaData"><i class="fas fa-pen"></i></button>` : ''}
                    ${canDel ? `<button onclick="deleteProgram(${p.id})" class="px-2.5 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30" title="Hapus"><i class="fas fa-trash"></i></button>` : ''}
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6" class="p-6 text-center text-blue-300">Tidak ditemukan metadata program pada tahun ${yr === 'all' ? 'ini' : esc(yr)}.</td></tr>`;
    }

    function renderBuktiPackageFolders(activePkgId) {
        const container = document.getElementById('bukti-package-folders');
        if (!container) return;
        const pkgNames = ECC_STATE.package_names || [];
        const allSchedules = ECC_STATE.schedules || [];
        const canSch = hasPerm('manage_schedule');

        const isAll = !activePkgId || activePkgId === 'all';
        const activePn = !isAll ? pkgNames.find(pn => String(pn.id) === String(activePkgId)) : null;

        const pathEl = document.getElementById('bukti-folder-active-path');
        if (pathEl) {
            pathEl.textContent = activePn ? `/Bukti Tayang/${activePn.name}` : '/Bukti Tayang/Semua Paket';
        }

        const quickEl = document.getElementById('bukti-folder-quick-action');
        if (quickEl) {
            quickEl.innerHTML = activePn && canSch
                ? `<button onclick="openScheduleModal(null, ${activePn.id})" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-[#051229] font-bold text-[11px] shadow transition-colors"><i class="fas fa-plus"></i> Catat ke Folder ${esc(activePn.name)}</button>`
                : `<span class="text-[10px] text-blue-300/80">Folder otomatis sinkron dari menu Tambah Paket</span>`;
        }

        const allBtn = `
            <button type="button" onclick="selectBuktiPackageFolder('all')" class="text-left p-2.5 rounded-lg border transition-all flex items-center gap-2.5 ${isAll ? 'bg-emerald-500/15 border-emerald-400 text-white shadow' : 'bg-[#071633] border-blue-800/80 text-blue-200 hover:border-emerald-500/60'}">
                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 shrink-0">
                    <i class="fas fa-folder-open text-sm"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold truncate">Semua Paket</div>
                    <div class="text-[10px] text-blue-300">${allSchedules.length} bukti tayang</div>
                </div>
            </button>
        `;

        const folderCards = pkgNames.map(pn => {
            const count = allSchedules.filter(s => String(s.program_package_name_id || '') === String(pn.id)).length;
            const isActive = String(activePkgId) === String(pn.id);
            const color = pn.color || '#0b3b75';
            return `
                <button type="button" onclick="selectBuktiPackageFolder(${pn.id})" class="text-left p-2.5 rounded-lg border transition-all flex items-center gap-2.5 ${isActive ? 'bg-emerald-500/15 border-emerald-400 text-white shadow' : 'bg-[#071633] border-blue-800/80 text-blue-200 hover:border-emerald-500/60'}">
                    <div class="w-8 h-8 rounded-lg border border-white/15 flex items-center justify-center shrink-0" style="background:${esc(color)}26;">
                        <i class="fas ${isActive ? 'fa-folder-open' : 'fa-folder'} text-sm" style="color:${esc(color)}; filter: brightness(1.45);"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold text-white truncate" title="${esc(pn.name)}">${esc(pn.name)}</div>
                        <div class="text-[10px] text-emerald-300">${count} bukti tayang</div>
                    </div>
                </button>
            `;
        }).join('');

        container.innerHTML = allBtn + folderCards;
    }

    let ECC_ACTIVE_BUKTI_FOLDER = 'all';

    function formatEccFolderLabel(name) {
        const clean = String(name || 'Program Umum').trim();
        return /^paket\s+/i.test(clean) ? clean : `Paket ${clean}`;
    }

    function selectEccBuktiFolder(folderName) {
        ECC_ACTIVE_BUKTI_FOLDER = (ECC_ACTIVE_BUKTI_FOLDER === folderName) ? 'all' : (folderName || 'all');
        renderEccBuktiTayang();
    }

    function selectBuktiPackageFolder(pkgId) {
        const sel = document.getElementById('ecc-bukti-package');
        if (sel) sel.value = String(pkgId);
        renderEccBuktiTayang();
    }
    function openScheduleFromBuktiFolder() {
        const selPkg = document.getElementById('ecc-bukti-package')?.value;
        openScheduleModal(null, selPkg && selPkg !== 'all' ? selPkg : null);
        if (ECC_ACTIVE_BUKTI_FOLDER && ECC_ACTIVE_BUKTI_FOLDER !== 'all') {
            const titleEl = document.getElementById('sch-program-name');
            if (titleEl) titleEl.value = ECC_ACTIVE_BUKTI_FOLDER;
            const catEl = document.getElementById('sch-category');
            if (catEl) catEl.value = ECC_ACTIVE_BUKTI_FOLDER;
        }
    }
    function renderEccBuktiTayang() {
        const q = (document.getElementById('ecc-bukti-search')?.value || '').trim().toLowerCase();
        const yr = document.getElementById('ecc-bukti-year')?.value || 'all';
        const pkgId = document.getElementById('ecc-bukti-package')?.value || 'all';
        let list = ECC_STATE.schedules || [];

        renderBuktiPackageFolders(pkgId);

        if (pkgId !== 'all') {
            list = list.filter(s => String(s.program_package_name_id || '') === String(pkgId));
        }
        if (yr !== 'all') {
            list = list.filter(s => extractEccYear(s.air_date) === yr);
        }
        if (q) {
            list = list.filter(s => ((s.program_code || '') + ' ' + (s.program_title || '') + ' ' + (s.package_name || '') + ' ' + (s.operator_name || '') + ' ' + (s.channel || '') + ' ' + (s.slot_type || '') + ' ' + (s.file_name || '')).toLowerCase().includes(q));
        }

        const fbar = document.getElementById('ecc-bukti-folder-bar');
        if (fbar) {
            const counts = {};
            (ECC_STATE.programs || []).forEach(p => {
                const n = String(p.title || '').trim();
                if (n && !/^(paket\s+)?(program\s+)?umum$/i.test(n)) counts[n] = 0;
            });
            list.forEach(s => {
                const p = (s.program_title || '').trim();
                if (p && !/^(paket\s+)?(program\s+)?umum$/i.test(p)) counts[p] = (counts[p] || 0) + 1;
            });
            if (Object.keys(counts).length > 0) {
                if (ECC_ACTIVE_BUKTI_FOLDER !== 'all' && !(ECC_ACTIVE_BUKTI_FOLDER in counts)) ECC_ACTIVE_BUKTI_FOLDER = 'all';
                const chips = Object.entries(counts)
                    .sort((a, b) => a[0].localeCompare(b[0], 'id', { numeric: true, sensitivity: 'base' }))
                    .map(([name, count]) => {
                        const active = ECC_ACTIVE_BUKTI_FOLDER === name;
                        return `<button type="button" data-folder="${esc(name)}" onclick="selectEccBuktiFolder(this.dataset.folder)" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border font-semibold transition-all ${active ? 'bg-emerald-500 text-[#051229] border-emerald-400' : 'bg-[#071633] text-blue-100 border-blue-700/70 hover:border-cyan-400'}"><i class="fas fa-folder${active ? '-open' : ''} ${active ? 'text-[#051229]' : 'text-amber-400'}"></i><span>${esc(formatEccFolderLabel(name))}</span><span class="px-1.5 py-0.2 rounded text-[10px] ${active ? 'bg-black/20 text-[#051229]' : 'bg-blue-900/80 text-cyan-300'}">${count}</span></button>`;
                    }).join('');
                fbar.innerHTML = `
                    <span class="text-blue-300 font-semibold mr-1"><i class="fas fa-folder-tree text-cyan-400 mr-1"></i>Folder Paket:</span>
                    ${chips}
                `;
                fbar.classList.remove('hidden');
                fbar.classList.add('flex');
            } else {
                fbar.innerHTML = '';
                fbar.classList.add('hidden');
                fbar.classList.remove('flex');
            }
        }
        if (ECC_ACTIVE_BUKTI_FOLDER !== 'all') {
            list = list.filter(s => (s.program_title || 'Program Umum').trim() === ECC_ACTIVE_BUKTI_FOLDER);
        }
        list = [...list].sort((x, y) => String(x.program_title || '').localeCompare(String(y.program_title || ''), 'id', { numeric: true, sensitivity: 'base' }));

        const canSch = hasPerm('manage_schedule');
        const tbody = document.getElementById('ecc-bukti-tbody');
        if (!tbody) return;

        tbody.innerHTML = list.length ? list.map(s => {
            const stBadge = s.status === 'selesai' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
                : s.status === 'on_air' ? 'bg-red-500/20 text-red-300 border-red-500/40'
                : s.status === 'ditunda' ? 'bg-amber-500/20 text-amber-300 border-amber-500/40'
                : 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40';
            return `
                <tr class="hover:bg-blue-900/30 transition-colors">
                    <td class="p-3 font-mono">
                        <div class="font-bold text-white">${esc(s.air_date)}</div>
                        <div class="text-[10px] text-cyan-300">${esc(s.start_time)} - ${esc(s.end_time)} WIT</div>
                    </td>
                    <td class="p-3">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-[10px] font-mono text-cyan-300 font-bold">${esc(s.program_code || '-')}</span>
                            ${s.package_name ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#081734] border border-blue-700/80 text-white"><span class="w-2 h-2 rounded-sm inline-block" style="background:${esc(s.package_color || '#0b3b75')}"></span>${esc(s.package_name)}</span>` : ''}
                        </div>
                        <div class="font-bold text-white mt-0.5">${esc(s.program_title || '-')}</div>
                        ${s.file_name ? `<div class="text-[10px] text-emerald-300 mt-0.5"><i class="fas fa-paperclip mr-1"></i>${esc(s.file_name)} (${formatBytes(s.file_size)})</div>` : ''}
                    </td>
                    <td class="p-3">
                        <div class="text-white font-semibold">${esc(s.channel)}</div>
                        <div class="text-[10px] text-amber-300">${esc(s.slot_type)}</div>
                    </td>
                    <td class="p-3 text-blue-200">${esc(s.operator_name)}</td>
                    <td class="p-3"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border ${stBadge}">${esc(s.status_label)}</span></td>
                    <td class="p-3 text-blue-200 max-w-xs">${esc(String(s.notes || '-').split('[Metadata Program]')[0].trim() || '-')}</td>
                    <td class="p-3 text-right whitespace-nowrap">
                        ${s.file_path ? `<a href="${esc(s.file_path)}" target="_blank" rel="noopener noreferrer" class="inline-block px-2.5 py-1 rounded bg-emerald-500/20 hover:bg-emerald-500/40 text-emerald-300 border border-emerald-500/30 mr-1" title="Unduh / Lihat File Bukti Tayang"><i class="fas fa-file-arrow-down"></i></a>` : ''}
                        ${s.link ? `<a href="${esc(s.link)}" target="_blank" rel="noopener noreferrer" class="inline-block px-2.5 py-1 rounded bg-amber-500/20 hover:bg-amber-500/40 text-amber-300 border border-amber-500/30 mr-1" title="Buka Link Bukti Tayang"><i class="fas fa-external-link-alt"></i></a>` : ''}
                        ${canSch ? `<button onclick="openScheduleModal(${s.id})" class="px-2.5 py-1 rounded bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 mr-1" title="Edit Bukti Tayang"><i class="fas fa-pen"></i></button>` : ''}
                        ${canSch ? `<button onclick="deleteSchedule(${s.id})" class="px-2.5 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30" title="Hapus"><i class="fas fa-trash"></i></button>` : ''}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="7" class="p-6 text-center text-blue-300">Belum ada bukti tayang program untuk filter ini.</td></tr>`;
    }

    function renderTambahPaketProgram() {
        const tbody = document.getElementById('ecc-paket-table-body');
        if (!tbody) return;
        const programs = [...(ECC_STATE.programs || [])].sort((a, b) =>
            String(a.title || '').localeCompare(String(b.title || ''), 'id', { numeric: true, sensitivity: 'base' })
        );
        const docs = ECC_STATE.documents || [];
        const schedules = ECC_STATE.schedules || [];
        const badge = document.getElementById('ecc-paket-total-badge');
        if (badge) badge.textContent = `${programs.length} Paket`;

        const canEdit = hasPerm('manage_planning');
        const canDel = hasPerm('delete_records');

        tbody.innerHTML = programs.length ? programs.map((p, idx) => {
            const docCount = docs.filter(d => d.broadcast_program_id === p.id || String(d.category || '').trim().toLowerCase() === String(p.title || '').trim().toLowerCase()).length;
            const schCount = schedules.filter(s => s.broadcast_program_id === p.id || String(s.program_title || '').trim().toLowerCase() === String(p.title || '').trim().toLowerCase()).length;
            const totalItems = docCount + schCount;
            return `
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 font-mono text-slate-500">${idx + 1}</td>
                    <td class="px-4 py-3">
                        <div class="font-bold text-[#0b1f3a]"><i class="fas fa-folder text-amber-500 mr-1.5"></i>${esc(formatEccFolderLabel(p.title))}</div>
                        <div class="text-[10px] font-mono text-slate-500">${esc(p.code)} • ${esc(p.concept_notes || p.producer_name || '-')}</div>
                    </td>
                    <td class="px-4 py-3 text-slate-700">${esc(p.category || '-')}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 border border-slate-200 font-bold text-[#0b1f3a]">${totalItems}</span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                        <button type="button" data-pid="${p.id}" data-ptitle="${esc(p.title)}" onclick="uploadToProgramPaket(Number(this.dataset.pid), this.dataset.ptitle)" class="tvri-keep-white inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#e50914] hover:bg-[#c20812] text-white text-[11px] font-bold" title="Upload ke paket ini"><i class="fas fa-cloud-arrow-up"></i> Upload</button>
                        ${canEdit ? `<button type="button" onclick="openProgramModal(${p.id})" class="px-2 py-1 rounded border border-slate-300 hover:bg-slate-100 text-[#005aa9]" title="Edit Paket"><i class="fas fa-pen"></i></button>` : ''}
                        ${canDel ? `<button type="button" onclick="deleteProgram(${p.id})" class="px-2 py-1 rounded border border-red-200 hover:bg-red-50 text-[#e50914]" title="Hapus Paket"><i class="fas fa-trash"></i></button>` : ''}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada paket program. Tambahkan paket baru melalui formulir di sebelah kiri.</td></tr>`;
    }

    function uploadToProgramPaket(programId, programTitle) {
        switchEccModule('unggah');
        const sel = document.getElementById('doc-program-id');
        if (sel && programId) sel.value = String(programId);
        const cat = document.getElementById('doc-category');
        if (cat && programTitle) cat.value = programTitle;
        document.getElementById('doc-title')?.focus();
    }

    async function handleCreateProgramPaket(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-pkt');
        if (btn) btn.disabled = true;
        const name = (document.getElementById('pkt-name')?.value || '').trim();
        const category = document.getElementById('pkt-category')?.value || 'Full Tayangan';
        const desc = (document.getElementById('pkt-desc')?.value || '').trim();
        try {
            const res = await fetch(ECC_ROUTES.itemsStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify({
                    title: name,
                    category: category,
                    format_type: 'Live',
                    stage: 'siap_tayang',
                    priority: 'normal',
                    progress: 100,
                    producer_name: (ECC_STATE.user && ECC_STATE.user.name) ? ECC_STATE.user.name : 'Admin TVRI Maluku',
                    studio_location: 'Studio TVRI Maluku',
                    duration_minutes: 60,
                    target_air_date: new Date().toISOString().slice(0, 10),
                    qc_status: 'lulus',
                    concept_notes: desc || 'Paket arsip Bidang Program TVRI Maluku.',
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan paket program.');
            ECC_STATE.programs.unshift(json.program);
            ECC_STATE.analytics = json.analytics;
            document.getElementById('form-program-paket')?.reset();
            renderAllEcc();
            showEccToast(`Paket "${name}" berhasil ditambahkan dan tersedia di Upload Arsip & Bukti Tayang.`, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    // 10. DASHBOARD KEARSIPAN & 11. UNGGAH DOKUMEN
    function renderDashboardKearsipan() {
        const docs = ECC_STATE.documents || [];
        const a = ECC_STATE.analytics || {};
        const counts = a.doc_type_counts || {};

        document.getElementById('arch-kpi-total').textContent = a.total_documents ?? docs.length;
        document.getElementById('arch-kpi-doc').textContent = counts.dokumen ?? 0;
        document.getElementById('arch-kpi-photo').textContent = counts.foto ?? 0;
        document.getElementById('arch-kpi-video').textContent = counts.video ?? 0;
        document.getElementById('arch-kpi-size').textContent = formatBytes(a.total_storage_bytes ?? 0);

        const filterType = document.getElementById('arch-filter-type')?.value || 'all';
        const filtered = filterType === 'all' ? docs : docs.filter(d => d.doc_type === filterType);

        document.getElementById('archive-documents-list').innerHTML = renderDocCardsHtml(filtered);
        renderArchiveChart();
    }

    function renderUnggahList() {
        document.getElementById('upload-recent-list').innerHTML = renderDocCardsHtml(ECC_STATE.documents || []);
    }

    function renderDocCardsHtml(docs) {
        if (!docs.length) return `<p class="text-xs text-blue-300 text-center py-6">Belum ada dokumen atau media program tersimpan.</p>`;
        return docs.map(d => {
            const icon = d.doc_type === 'foto' ? 'fa-image text-emerald-400'
                : d.doc_type === 'video' ? 'fa-film text-amber-400'
                : 'fa-file-lines text-cyan-400';
            return `
                <div class="p-3 rounded-xl bg-[#081734] border border-blue-800/80 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-[#06132b] border border-blue-800 flex items-center justify-center text-lg shrink-0">
                            <i class="fas ${icon}"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate">${esc(d.title)}</div>
                            <div class="text-[10px] text-cyan-300 truncate">${esc(d.program_title)} • ${esc(d.category)} • <span class="font-mono">${esc(d.classification_code || 'PR.02')}</span></div>
                            <div class="text-[10px] text-blue-300/80">${esc(d.file_name || 'Tautan')} (${formatBytes(d.file_size)}) • ${esc(d.security_classification_label || 'Biasa')} • ${esc(d.final_disposition_label || 'Dinilai Kembali')}${d.file_checksum_short ? ' • SHA-256: ' + esc(d.file_checksum_short) : ''}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button onclick="verifyProgramDocument(${d.id})" class="px-2.5 py-1.5 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/40 text-emerald-300 border border-emerald-500/30 text-xs" title="Verifikasi SHA-256"><i class="fas fa-fingerprint"></i></button>
                        ${d.url ? `<a href="${esc(d.url)}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1.5 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/40 text-cyan-300 border border-cyan-500/30 text-xs" title="Buka / Unduh"><i class="fas fa-external-link-alt"></i></a>` : ''}
                        <button onclick="openEditDocumentModal(${d.id})" class="px-2.5 py-1.5 rounded-lg bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 text-xs" title="Edit Dokumen"><i class="fas fa-pen"></i></button>
                        <button onclick="deleteDocument(${d.id})" class="px-2.5 py-1.5 rounded-lg bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30 text-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderArchiveChart() {
        const canvas = document.getElementById('chart-archive-types');
        if (!canvas || typeof Chart === 'undefined') return;
        if (archiveChart) archiveChart.destroy();
        const counts = (ECC_STATE.analytics && ECC_STATE.analytics.doc_type_counts) || {};
        archiveChart = new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Dokumen', 'Foto', 'Video'],
                datasets: [{
                    data: [counts.dokumen || 0, counts.foto || 0, counts.video || 0],
                    backgroundColor: ['#005aa9', '#10b981', '#e50914'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: '#334155', font: { size: 11 } } } }
            }
        });
    }

    // ================= CRUD HANDLERS =================
    function openProgramModal(id = null, defaultStage = 'perencanaan') {
        const form = document.getElementById('form-program');
        form.reset();
        document.getElementById('prg-id').value = '';
        document.getElementById('prg-stage').value = defaultStage;

        if (id) {
            const p = (ECC_STATE.programs || []).find(item => item.id === id);
            if (!p) return;
            document.getElementById('modal-program-title').textContent = `Edit Program — ${p.code}`;
            document.getElementById('prg-id').value = p.id;
            document.getElementById('prg-title').value = p.title;
            document.getElementById('prg-category').value = p.category;
            document.getElementById('prg-format').value = p.format_type;
            document.getElementById('prg-stage').value = p.stage;
            document.getElementById('prg-priority').value = p.priority;
            document.getElementById('prg-producer').value = p.producer_name || '';
            document.getElementById('prg-editor').value = p.editor_name || '';
            document.getElementById('prg-location').value = p.studio_location || '';
            document.getElementById('prg-duration').value = p.duration_minutes || 60;
            document.getElementById('prg-progress').value = p.progress || 0;
            document.getElementById('prg-prod-date').value = p.production_date || '';
            document.getElementById('prg-air-date').value = p.target_air_date || '';
            document.getElementById('prg-budget').value = p.budget_estimate || 0;
            document.getElementById('prg-team-lead').value = p.team_lead_name || '';
            document.getElementById('prg-classification-code').value = p.classification_code || '';
            document.getElementById('prg-security-class').value = p.security_classification || 'biasa';
            document.getElementById('prg-retention-active').value = p.active_retention_years ?? 2;
            document.getElementById('prg-retention-inactive').value = p.inactive_retention_years ?? 3;
            document.getElementById('prg-final-disposition').value = p.final_disposition || 'permanen';
            document.getElementById('prg-copyright').value = p.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku';
            document.getElementById('prg-concept').value = p.concept_notes || '';
            document.getElementById('prg-crew').value = p.crew_notes || '';
        } else {
            document.getElementById('modal-program-title').textContent = 'Tambah Rencana Program Baru';
        }
        openModal('modal-program');
    }

    async function handleSaveProgram(e) {
        e.preventDefault();
        const id = document.getElementById('prg-id').value;
        const payload = {
            title: document.getElementById('prg-title').value.trim(),
            category: document.getElementById('prg-category').value,
            format_type: document.getElementById('prg-format').value,
            stage: document.getElementById('prg-stage').value,
            priority: document.getElementById('prg-priority').value,
            producer_name: document.getElementById('prg-producer').value.trim(),
            editor_name: document.getElementById('prg-editor').value.trim() || null,
            studio_location: document.getElementById('prg-location').value.trim() || null,
            duration_minutes: Number(document.getElementById('prg-duration').value || 60),
            progress: Number(document.getElementById('prg-progress').value || 15),
            production_date: document.getElementById('prg-prod-date').value || null,
            target_air_date: document.getElementById('prg-air-date').value || null,
            budget_estimate: Number(document.getElementById('prg-budget').value || 0),
            team_lead_name: document.getElementById('prg-team-lead').value.trim() || null,
            classification_code: document.getElementById('prg-classification-code')?.value.trim() || null,
            security_classification: document.getElementById('prg-security-class')?.value || 'biasa',
            active_retention_years: Number(document.getElementById('prg-retention-active')?.value || 2),
            inactive_retention_years: Number(document.getElementById('prg-retention-inactive')?.value || 3),
            final_disposition: document.getElementById('prg-final-disposition')?.value || 'permanen',
            copyright_license: document.getElementById('prg-copyright')?.value.trim() || null,
            concept_notes: document.getElementById('prg-concept').value.trim() || null,
            crew_notes: document.getElementById('prg-crew').value.trim() || null,
        };

        const url = id ? `${ECC_ROUTES.itemsBase}/${id}` : ECC_ROUTES.itemsStore;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan program.');

            if (id) {
                const idx = ECC_STATE.programs.findIndex(p => p.id === Number(id));
                if (idx >= 0) ECC_STATE.programs[idx] = json.program;
            } else {
                ECC_STATE.programs.unshift(json.program);
            }
            ECC_STATE.analytics = json.analytics;
            closeModal('modal-program');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function advanceStage(id, nextStage, nextProgress) {
        try {
            const res = await fetch(`${ECC_ROUTES.itemsBase}/${id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify({ stage: nextStage, progress: nextProgress }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memperbarui tahapan.');
            const idx = ECC_STATE.programs.findIndex(p => p.id === id);
            if (idx >= 0) ECC_STATE.programs[idx] = json.program;
            ECC_STATE.analytics = json.analytics;
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function deleteProgram(id) {
        if (!confirm('Hapus program ini beserta jadwal dan evaluasinya dari database?')) return;
        try {
            const res = await fetch(`${ECC_ROUTES.itemsBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus program.');
            ECC_STATE.programs = ECC_STATE.programs.filter(p => p.id !== id);
            ECC_STATE.schedules = ECC_STATE.schedules.filter(s => s.broadcast_program_id !== id);
            ECC_STATE.evaluations = ECC_STATE.evaluations.filter(e => e.broadcast_program_id !== id);
            ECC_STATE.analytics = json.analytics;
            renderAllEcc();
            showEccToast(json.message, 'info');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    function openQcModal(id) {
        const p = (ECC_STATE.programs || []).find(item => item.id === id);
        if (!p) return;
        document.getElementById('qc-prg-id').value = p.id;
        document.getElementById('qc-prg-name').textContent = `[${p.code}] ${p.title}`;
        document.getElementById('qc-editor').value = p.editor_name || (ECC_STATE.user ? ECC_STATE.user.name : 'Nadia Soumokil');
        document.getElementById('qc-status').value = p.qc_status || 'menunggu';
        document.getElementById('qc-progress').value = p.progress || 80;
        document.getElementById('qc-notes').value = p.qc_notes || '';
        openModal('modal-qc');
    }

    async function handleSaveQc(e) {
        e.preventDefault();
        const id = Number(document.getElementById('qc-prg-id').value);
        try {
            const res = await fetch(`${ECC_ROUTES.itemsBase}/${id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify({
                    qc_update_only: true,
                    editor_name: document.getElementById('qc-editor').value.trim(),
                    qc_status: document.getElementById('qc-status').value,
                    progress: Number(document.getElementById('qc-progress').value || 80),
                    qc_notes: document.getElementById('qc-notes').value.trim() || null,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memperbarui QC.');
            const idx = ECC_STATE.programs.findIndex(p => p.id === id);
            if (idx >= 0) ECC_STATE.programs[idx] = json.program;
            ECC_STATE.analytics = json.analytics;
            closeModal('modal-qc');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    function parseProgramScheduleNotes(rawNotes) {
        const text = String(rawNotes || '');
        const marker = '[Metadata Program]';
        const idx = text.indexOf(marker);
        if (idx === -1) return { desc: text.trim(), meta: {} };
        const desc = text.slice(0, idx).trim();
        const metaPart = text.slice(idx + marker.length).trim();
        const meta = {};
        metaPart.split('|').forEach(pair => {
            const sep = pair.indexOf(':');
            if (sep > 0) {
                const k = pair.slice(0, sep).trim();
                const v = pair.slice(sep + 1).trim();
                if (k) meta[k] = v;
            }
        });
        return { desc, meta };
    }

    function onSchedulePackageSelect() {
        const selId = document.getElementById('sch-package-name-id')?.value;
        const pn = (ECC_STATE.package_names || []).find(item => String(item.id) === String(selId));
        const progInput = document.getElementById('sch-program-name');
        const catInput = document.getElementById('sch-category');
        if (pn && progInput && !progInput.value.trim()) {
            progInput.value = pn.name;
        }
        if (pn && catInput) {
            catInput.value = pn.name;
        }
    }

    function openScheduleModal(id = null, defaultPackageNameId = null) {
        document.getElementById('form-schedule').reset();
        document.getElementById('sch-id').value = '';
        const pkgSel = document.getElementById('sch-package-name-id');
        if (pkgSel) pkgSel.value = '';
        const folderSel = document.getElementById('sch-folder');
        if (folderSel) {
            folderSel.innerHTML = `<option value="">-- Root Arsip Program --</option>` + (ECC_STATE.programs || []).map(p => `<option value="${p.id}">[${esc(p.code)}] ${esc(p.title)}</option>`).join('');
        }
        const curFileEl = document.getElementById('sch-current-file');
        if (curFileEl) {
            curFileEl.textContent = '';
            curFileEl.classList.add('hidden');
        }
        const today = new Date().toISOString().slice(0, 10);
        const titleEl = document.getElementById('modal-schedule-title');

        if (id) {
            const s = (ECC_STATE.schedules || []).find(item => item.id === id);
            if (!s) return;
            const linkedPrg = (ECC_STATE.programs || []).find(p => p.id === s.broadcast_program_id);
            const parsed = parseProgramScheduleNotes(s.notes);
            const m = parsed.meta || {};
            const codeLabel = s.program_code || (linkedPrg ? linkedPrg.code : `PRG-${s.id}`);

            if (titleEl) titleEl.innerHTML = `<i class="fas fa-pen text-amber-400"></i><span>Edit Arsip Program — ${esc(codeLabel)}</span>`;
            document.getElementById('sch-id').value = s.id;
            if (pkgSel) pkgSel.value = s.program_package_name_id || '';
            document.getElementById('sch-program-name').value = s.program_code ? `[${s.program_code}] ${s.program_title}` : (s.program_title || '');
            document.getElementById('sch-category').value = m['Kategori'] || s.package_name || (linkedPrg ? linkedPrg.category : '') || '';
            document.getElementById('sch-media-type').value = m['Jenis Media'] || 'video';
            document.getElementById('sch-section').value = m['Seksi'] || 'Arsip Program';
            if (folderSel) folderSel.value = s.broadcast_program_id ? String(s.broadcast_program_id) : '';
            document.getElementById('sch-status').value = s.status || 'terjadwal';
            document.getElementById('sch-coverage-date').value = m['Tgl Peliputan'] || (linkedPrg?.production_date) || s.air_date || today;
            document.getElementById('sch-production-date').value = m['Tgl Produksi'] || (linkedPrg?.production_date) || s.air_date || today;
            document.getElementById('sch-date').value = s.air_date || today;
            document.getElementById('sch-operator').value = s.operator_name || (linkedPrg?.producer_name) || (ECC_STATE.user ? ECC_STATE.user.name : 'Admin TVRI Maluku');
            document.getElementById('sch-cameraman').value = m['Kamerawan'] || '';
            document.getElementById('sch-editor').value = m['Editor'] || (linkedPrg?.editor_name || '');
            document.getElementById('sch-source').value = m['Narasumber'] || '';
            document.getElementById('sch-location').value = m['Lokasi'] || (linkedPrg?.studio_location || '');
            document.getElementById('sch-duration').value = m['Durasi'] || (linkedPrg?.duration_minutes ? `${String(linkedPrg.duration_minutes).padStart(2, '0')}:00` : '00:00');
            document.getElementById('sch-format').value = m['Format'] || 'MP4';
            document.getElementById('sch-link').value = s.link || '';
            document.getElementById('sch-keywords').value = m['Kata Kunci'] || '';
            document.getElementById('sch-notes').value = parsed.desc || '-';
            document.getElementById('sch-restricted').checked = m['Akses Terbatas'] === 'Ya';

            document.getElementById('sch-start').value = s.start_time || '19:00';
            document.getElementById('sch-end').value = s.end_time || '20:00';
            document.getElementById('sch-channel').value = s.channel || 'TVRI Maluku HD';
            document.getElementById('sch-slot').value = s.slot_type || 'Prime Time';
            if (curFileEl && s.file_name) {
                curFileEl.textContent = `File tersimpan: ${s.file_name} (${formatBytes(s.file_size)})`;
                curFileEl.classList.remove('hidden');
            }
        } else {
            if (titleEl) titleEl.innerHTML = `<i class="fas fa-plus text-amber-400"></i><span>Tambah Arsip &amp; Bukti Tayang Program</span>`;
            document.getElementById('sch-coverage-date').value = today;
            document.getElementById('sch-production-date').value = today;
            document.getElementById('sch-date').value = today;
            document.getElementById('sch-operator').value = ECC_STATE.user ? ECC_STATE.user.name : 'Admin TVRI Maluku';
            document.getElementById('sch-duration').value = '00:00';
            document.getElementById('sch-format').value = 'MP4';
            document.getElementById('sch-start').value = '19:00';
            document.getElementById('sch-end').value = '20:00';
            document.getElementById('sch-channel').value = 'TVRI Maluku HD';
            document.getElementById('sch-slot').value = 'Prime Time';
            if (defaultPackageNameId && pkgSel) {
                pkgSel.value = String(defaultPackageNameId);
                onSchedulePackageSelect();
            }
        }
        openModal('modal-schedule');
    }

    async function handleSaveSchedule(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-sch-save');
        if (btn) btn.disabled = true;

        const id = document.getElementById('sch-id').value;
        const typedProgram = document.getElementById('sch-program-name').value.trim();
        const folderId = document.getElementById('sch-folder')?.value || '';
        const matchedProgram = (ECC_STATE.programs || []).find(p =>
            `[${p.code}] ${p.title}`.toLowerCase() === typedProgram.toLowerCase() ||
            p.title.toLowerCase() === typedProgram.toLowerCase()
        );
        const resolvedProgramId = matchedProgram ? matchedProgram.id : (folderId ? Number(folderId) : null);

        const metaPairs = [
            ['Kategori', (document.getElementById('sch-category')?.value || '').trim()],
            ['Jenis Media', document.getElementById('sch-media-type')?.value || ''],
            ['Seksi', document.getElementById('sch-section')?.value || ''],
            ['Tgl Peliputan', document.getElementById('sch-coverage-date')?.value || ''],
            ['Tgl Produksi', document.getElementById('sch-production-date')?.value || ''],
            ['Kamerawan', (document.getElementById('sch-cameraman')?.value || '').trim()],
            ['Editor', (document.getElementById('sch-editor')?.value || '').trim()],
            ['Narasumber', (document.getElementById('sch-source')?.value || '').trim()],
            ['Lokasi', (document.getElementById('sch-location')?.value || '').trim()],
            ['Durasi', (document.getElementById('sch-duration')?.value || '').trim()],
            ['Format', (document.getElementById('sch-format')?.value || '').trim()],
            ['Kata Kunci', (document.getElementById('sch-keywords')?.value || '').trim()],
            ['Akses Terbatas', document.getElementById('sch-restricted')?.checked ? 'Ya' : ''],
        ].filter(([, v]) => v !== '');

        const baseDesc = (document.getElementById('sch-notes')?.value || '').trim();
        const combinedNotes = metaPairs.length
            ? `${baseDesc}\n\n[Metadata Program] ${metaPairs.map(([k, v]) => `${k}: ${v}`).join(' | ')}`
            : baseDesc;

        const fd = new FormData();
        if (resolvedProgramId) fd.append('broadcast_program_id', String(resolvedProgramId));
        const pkgNameId = document.getElementById('sch-package-name-id')?.value;
        if (pkgNameId) fd.append('program_package_name_id', pkgNameId);
        fd.append('program_title', typedProgram);
        fd.append('air_date', document.getElementById('sch-date').value);
        fd.append('start_time', document.getElementById('sch-start')?.value || '19:00');
        fd.append('end_time', document.getElementById('sch-end')?.value || '20:00');
        fd.append('channel', document.getElementById('sch-channel')?.value || 'TVRI Maluku HD');
        fd.append('slot_type', document.getElementById('sch-slot')?.value || 'Prime Time');
        fd.append('operator_name', document.getElementById('sch-operator').value.trim());
        fd.append('status', document.getElementById('sch-status').value);
        fd.append('doc_type', document.getElementById('sch-media-type')?.value || 'video');
        const catVal = (document.getElementById('sch-category')?.value || '').trim();
        if (catVal) fd.append('category', catVal);
        const linkVal = (document.getElementById('sch-link')?.value || '').trim();
        if (linkVal) fd.append('link', linkVal);
        if (combinedNotes) fd.append('notes', combinedNotes);

        const mediaEl = document.getElementById('sch-media-file');
        if (mediaEl && mediaEl.files && mediaEl.files[0]) {
            fd.append('media_file', mediaEl.files[0]);
        }
        const thumbEl = document.getElementById('sch-thumb-file');
        if (thumbEl && thumbEl.files && thumbEl.files[0]) {
            fd.append('thumbnail_file', thumbEl.files[0]);
        }

        const url = id ? `${ECC_ROUTES.schedulesBase}/${id}` : ECC_ROUTES.schedulesStore;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan perubahan arsip program.');
            if (json.created_program && !ECC_STATE.programs.some(p => p.id === json.created_program.id)) {
                ECC_STATE.programs.unshift(json.created_program);
            }
            if (json.created_document) {
                ECC_STATE.documents.unshift(json.created_document);
            }
            if (json.synced_package) {
                if (!ECC_STATE.packages) ECC_STATE.packages = [];
                const pIdx = ECC_STATE.packages.findIndex(p => p.id === json.synced_package.id);
                if (pIdx >= 0) ECC_STATE.packages[pIdx] = json.synced_package;
                else ECC_STATE.packages.unshift(json.synced_package);
            }
            if (json.package_names) {
                ECC_STATE.package_names = json.package_names;
            }
            if (id) {
                const idx = ECC_STATE.schedules.findIndex(s => s.id === Number(id));
                if (idx >= 0) ECC_STATE.schedules[idx] = json.schedule;
            } else {
                ECC_STATE.schedules.push(json.schedule);
            }
            ECC_STATE.analytics = json.analytics;
            closeModal('modal-schedule');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    async function deleteSchedule(id) {
        if (!confirm('Hapus jadwal siaran ini?')) return;
        try {
            const res = await fetch(`${ECC_ROUTES.schedulesBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus jadwal.');
            ECC_STATE.schedules = ECC_STATE.schedules.filter(s => s.id !== id);
            if (json.package_names) ECC_STATE.package_names = json.package_names;
            ECC_STATE.analytics = json.analytics;
            renderAllEcc();
            showEccToast(json.message, 'info');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    function openEvaluationModal() {
        document.getElementById('form-evaluation').reset();
        document.getElementById('eval-date').value = new Date().toISOString().slice(0, 10);
        document.getElementById('eval-evaluator').value = ECC_STATE.user ? ECC_STATE.user.name : 'Drs. Hendra Pattinama';
        openModal('modal-evaluation');
    }

    async function handleSaveEvaluation(e) {
        e.preventDefault();
        const payload = {
            broadcast_program_id: Number(document.getElementById('eval-program-id').value),
            evaluated_at: document.getElementById('eval-date').value,
            evaluator_name: document.getElementById('eval-evaluator').value.trim(),
            content_score: Number(document.getElementById('eval-content-score').value),
            technical_score: Number(document.getElementById('eval-tech-score').value),
            audience_reach: Number(document.getElementById('eval-reach').value || 0),
            rating_share: Number(document.getElementById('eval-share').value || 0),
            status: document.getElementById('eval-status').value,
            summary: document.getElementById('eval-summary').value.trim(),
            recommendation: document.getElementById('eval-recommendation').value.trim() || null,
        };
        try {
            const res = await fetch(ECC_ROUTES.evaluationsStore, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan evaluasi.');
            ECC_STATE.evaluations.unshift(json.evaluation);
            ECC_STATE.analytics = json.analytics;
            closeModal('modal-evaluation');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function deleteEvaluation(id) {
        if (!confirm('Hapus catatan evaluasi ini?')) return;
        try {
            const res = await fetch(`${ECC_ROUTES.evaluationsBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus evaluasi.');
            ECC_STATE.evaluations = ECC_STATE.evaluations.filter(e => e.id !== id);
            ECC_STATE.analytics = json.analytics;
            renderAllEcc();
            showEccToast(json.message, 'info');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function handleUploadDocument(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-doc');
        if (btn) btn.disabled = true;

        const formData = new FormData();
        const rawFolderVal = document.getElementById('doc-program-id')?.value || '';
        let selectedPkgNameId = '';
        if (rawFolderVal.startsWith('pkg:')) {
            selectedPkgNameId = rawFolderVal.slice(4);
            formData.append('program_package_name_id', selectedPkgNameId);
        } else if (rawFolderVal) {
            formData.append('broadcast_program_id', rawFolderVal);
        }

        const titleVal = (document.getElementById('doc-title')?.value || '').trim();
        const docTypeVal = document.getElementById('doc-type')?.value || 'video';
        formData.append('title', titleVal);
        formData.append('doc_type', docTypeVal);

        let rawCategory = (document.getElementById('doc-category')?.value || '').trim();
        if (!rawCategory && selectedPkgNameId) {
            const pn = (ECC_STATE.package_names || []).find(item => String(item.id) === String(selectedPkgNameId));
            if (pn) rawCategory = pn.name;
        }
        const sectionVal = (document.getElementById('doc-section')?.value || 'Arsip Program').trim();
        formData.append('category', rawCategory || sectionVal || 'Arsip Program');

        formData.append('classification_code', document.getElementById('doc-classification-code')?.value.trim() || '');
        const isRestricted = !!document.getElementById('doc-restricted')?.checked;
        let secClass = document.getElementById('doc-security-class')?.value || 'biasa';
        if (isRestricted && secClass === 'biasa') secClass = 'terbatas';
        formData.append('security_classification', secClass);
        formData.append('active_retention_years', document.getElementById('doc-retention-active')?.value || '2');
        formData.append('inactive_retention_years', document.getElementById('doc-retention-inactive')?.value || '3');
        formData.append('final_disposition', document.getElementById('doc-final-disposition')?.value || 'permanen');

        const copyrightVal = (document.getElementById('doc-copyright')?.value || '').trim();
        if (copyrightVal) formData.append('copyright_license', copyrightVal);

        const producerVal = (document.getElementById('doc-producer')?.value || '').trim();
        const responsibleVal = (document.getElementById('doc-responsible')?.value || '').trim() || producerVal;
        if (responsibleVal) formData.append('responsible_person', responsibleVal);

        const covDate = document.getElementById('doc-date')?.value || '';
        const prodDate = document.getElementById('doc-production-date')?.value || '';
        const airDate = document.getElementById('doc-broadcast-date')?.value || '';
        const statusVal = document.getElementById('doc-status')?.value || 'Tersedia';
        const editorVal = (document.getElementById('doc-editor')?.value || '').trim();
        const durVal = (document.getElementById('doc-duration')?.value || '').trim();
        const fmtVal = (document.getElementById('doc-format')?.value || '').trim();
        if (covDate) formData.append('coverage_date', covDate);
        if (prodDate) formData.append('production_date', prodDate);
        if (airDate) formData.append('broadcast_date', airDate);
        if (statusVal) formData.append('status_label', statusVal);
        if (editorVal) formData.append('editor_name', editorVal);
        if (durVal) formData.append('duration', durVal);
        if (fmtVal) formData.append('format_file', fmtVal);

        const extUrl = (document.getElementById('doc-external-url')?.value || '').trim();
        if (extUrl) formData.append('external_url', extUrl);

        const metaPairs = [
            ['Seksi', sectionVal],
            ['Status', statusVal],
            ['Tgl Rekam', covDate],
            ['Tgl Produksi', prodDate],
            ['Tgl Tayang', airDate],
            ['Produser', producerVal],
            ['Kamerawan', (document.getElementById('doc-cameraman')?.value || '').trim()],
            ['Editor', editorVal],
            ['Narasumber', (document.getElementById('doc-source')?.value || '').trim()],
            ['Lokasi', (document.getElementById('doc-location')?.value || '').trim()],
            ['Durasi', durVal],
            ['Format', fmtVal],
            ['Resolusi', (document.getElementById('doc-resolution')?.value || '').trim()],
            ['Kata Kunci', (document.getElementById('doc-keywords')?.value || '').trim()],
        ].filter(([, v]) => v !== '');

        const baseNotes = (document.getElementById('doc-notes')?.value || '').trim();
        const metaSummary = metaPairs.length ? `[Metadata Program] ${metaPairs.map(([k, v]) => `${k}: ${v}`).join(' | ')}` : '';
        const combinedNotes = [baseNotes, metaSummary].filter(Boolean).join('\n\n');
        if (combinedNotes) formData.append('notes', combinedNotes);

        const fileInput = document.getElementById('doc-file');
        const hasFile = !!(fileInput && fileInput.files && fileInput.files[0]);
        if (hasFile) {
            formData.append('file', fileInput.files[0]);
        }
        if (!hasFile && !extUrl) {
            showEccToast('Harap pilih file media atau masukkan Tautan Media Eksternal terlebih dahulu.', 'error');
            if (btn) btn.disabled = false;
            return;
        }

        try {
            const res = await fetch(ECC_ROUTES.documentsStore, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: formData,
            });
            const rawText = await res.text();
            let json = {};
            try { json = JSON.parse(rawText); } catch {
                if (res.status === 413) throw new Error('Ukuran file terlalu besar untuk batas server hosting (HTTP 413).');
                if (res.status === 419) throw new Error('Sesi berakhir (CSRF 419). Silakan refresh halaman lalu coba lagi.');
                throw new Error(`Server mengembalikan respons tidak valid (HTTP ${res.status}).`);
            }
            if (!res.ok || !json.success) {
                const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                throw new Error(firstErr || json.message || 'Gagal mengunggah berkas.');
            }
            if (!ECC_STATE.documents) ECC_STATE.documents = [];
            if (json.document) ECC_STATE.documents.unshift(json.document);
            if (json.created_program && !ECC_STATE.programs.some(p => p.id === json.created_program.id)) {
                ECC_STATE.programs.unshift(json.created_program);
            }
            if (json.synced_package) {
                if (!ECC_STATE.packages) ECC_STATE.packages = [];
                ECC_STATE.packages.unshift(json.synced_package);
            }
            if (json.synced_schedule) {
                if (!ECC_STATE.schedules) ECC_STATE.schedules = [];
                ECC_STATE.schedules.unshift(json.synced_schedule);
            }
            if (json.package_names) ECC_STATE.package_names = json.package_names;
            if (json.analytics) ECC_STATE.analytics = json.analytics;

            document.getElementById('upload-document-form').reset();
            const today = new Date().toISOString().slice(0, 10);
            const dDate = document.getElementById('doc-date'); if (dDate) dDate.value = today;
            const pDate = document.getElementById('doc-production-date'); if (pDate) pDate.value = today;
            const cRight = document.getElementById('doc-copyright'); if (cRight) cRight.value = 'Hak Cipta LPP TVRI Stasiun Maluku';
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    function openEditDocumentModal(id) {
        const doc = (ECC_STATE.documents || []).find(d => d.id === id);
        if (!doc) return;
        const sel = document.getElementById('edoc-program-id');
        if (sel) {
            sel.innerHTML = `<option value="">-- Umum / Bidang Program --</option>` + (ECC_STATE.programs || []).map(p => `<option value="${p.id}">[${esc(p.code)}] ${esc(p.title)}</option>`).join('');
            sel.value = doc.broadcast_program_id || '';
        }
        document.getElementById('edoc-id').value = doc.id;
        document.getElementById('edoc-title').value = doc.title || '';
        document.getElementById('edoc-type').value = doc.doc_type || 'dokumen';
        document.getElementById('edoc-category').value = doc.category || 'Naskah / Rundown';
        document.getElementById('edoc-url').value = doc.external_url || '';
        document.getElementById('edoc-notes').value = doc.notes || '';
        const fileEl = document.getElementById('edoc-file');
        if (fileEl) fileEl.value = '';
        openModal('modal-edit-document');
    }

    async function handleUpdateDocument(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-edoc-save');
        btn.disabled = true;
        const id = document.getElementById('edoc-id').value;
        const fd = new FormData();
        const prgId = document.getElementById('edoc-program-id').value;
        if (prgId) fd.append('broadcast_program_id', prgId);
        fd.append('title', document.getElementById('edoc-title').value.trim());
        fd.append('doc_type', document.getElementById('edoc-type').value);
        fd.append('category', document.getElementById('edoc-category').value);
        const extUrl = document.getElementById('edoc-url').value.trim();
        if (extUrl) fd.append('external_url', extUrl);
        fd.append('notes', document.getElementById('edoc-notes').value.trim());
        const fileEl = document.getElementById('edoc-file');
        if (fileEl && fileEl.files && fileEl.files[0]) {
            fd.append('file', fileEl.files[0]);
        }
        try {
            const res = await fetch(`${ECC_ROUTES.documentsBase}/${id}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memperbarui dokumen.');
            ECC_STATE.documents = (ECC_STATE.documents || []).map(d => d.id === Number(id) ? json.document : d);
            ECC_STATE.analytics = json.analytics;
            closeModal('modal-edit-document');
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    }

    async function verifyProgramDocument(id) {
        try {
            const res = await fetch(`${ECC_ROUTES.documentsBase}/${id}/verify`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memverifikasi integritas dokumen.');
            const idx = (ECC_STATE.documents || []).findIndex(d => d.id === id);
            if (idx >= 0 && json.document) ECC_STATE.documents[idx] = json.document;
            renderAllEcc();
            showEccToast(`Integritas: ${json.verification.label}`, json.verification.status === 'corrupted' || json.verification.status === 'missing' ? 'error' : 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }

    async function deleteDocument(id) {
        if (!confirm('Hapus dokumen/media ini dari arsip program?')) return;
        try {
            const res = await fetch(`${ECC_ROUTES.documentsBase}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus dokumen.');
            ECC_STATE.documents = ECC_STATE.documents.filter(d => d.id !== id);
            ECC_STATE.analytics = json.analytics;
            renderAllEcc();
            showEccToast(json.message, 'info');
        } catch (err) {
            showEccToast(err.message, 'error');
        }
    }
</script>
