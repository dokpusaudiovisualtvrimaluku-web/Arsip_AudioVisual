<script>
    let ECC_STATE = @json($initialData);
    let IS_AUTHENTICATED = @json($isAuthenticated);

    const ECC_ROUTES = {
        login: @json(route('program.auth.login')),
        logout: @json(route('program.auth.logout')),
        bootstrap: @json(route('api.program.bootstrap')),
        itemsStore: @json(route('api.program.items.store')),
        itemsBase: @json(url('/api/program/items')),
        schedulesStore: @json(route('api.program.schedules.store')),
        schedulesBase: @json(url('/api/program/schedules')),
        evaluationsStore: @json(route('api.program.evaluations.store')),
        evaluationsBase: @json(url('/api/program/evaluations')),
        documentsStore: @json(route('api.program.documents.store')),
        documentsBase: @json(url('/api/program/documents')),
        reportPdf: @json(route('program.report.pdf')),
    };

    const MODULE_META = {
        'dashboard': ['Dashboard Program', 'Ringkasan seluruh kegiatan Bidang Program & Siaran TVRI Maluku'],
        'monitoring': ['Monitoring ECC', 'Executive Command Center — Monitoring kinerja dan status pipeline program'],
        'perencanaan': ['Perencanaan Program', 'Input rencana program, pengelolaan anggaran, dan target penayangan'],
        'produksi': ['Pra Produksi & Produksi', 'Pengelolaan proses produksi studio, lapangan, naskah, dan kru'],
        'pasca-qc': ['Pasca Produksi & QC', 'Editing, pemeriksaan kualitas siaran, dan persetujuan layak tayang'],
        'penayangan': ['Penayangan & Jadwal', 'Jadwal siaran MCR, slot penayangan, dan status on-air'],
        'evaluasi': ['Evaluasi Program', 'Evaluasi hasil penayangan, rating/jangkauan, dan rekomendasi'],
        'kalender': ['Kalender Program', 'Kalender terpadu kegiatan produksi dan jadwal penayangan'],
        'laporan': ['Arsip & Laporan', 'Dokumentasi program dan ekspor laporan resmi format PDF'],
        'metadata': ['MetaData Program', 'Indeks metadata lengkap program, kru, durasi, dan filter tahun real-time (2024–2045)'],
        'bukti-tayang': ['Bukti Tayang Program', 'Dokumentasi dan verifikasi bukti penayangan siaran Bidang Program TVRI Maluku'],
        'kearsipan': ['Dashboard Kearsipan', 'Monitoring statistik repositori dokumen, foto, dan video program'],
        'unggah': ['Unggah Dokumen', 'Upload dokumen naskah, foto dokumentasi, dan video program'],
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
    let categoryChart = null;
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
        if (docSel) docSel.innerHTML = `<option value="">-- Umum / Bidang Program --</option>${options}`;
    }

    function renderAllEcc() {
        applyRolePermissionsUI();
        populateProgramDropdowns();
        initEccRealtimeYears();
        renderDashboardProgram();
        renderMonitoringEcc();
        renderPerencanaan();
        renderProduksi();
        renderPascaQc();
        renderPenayangan();
        renderEvaluasi();
        renderKalender();
        renderLaporanPreview();
        renderEccMetadata();
        renderEccBuktiTayang();
        renderDashboardKearsipan();
        renderUnggahList();
    }

    // 1. DASHBOARD PROGRAM
    function renderDashboardProgram() {
        const a = ECC_STATE.analytics || {};
        document.getElementById('kpi-total-programs').textContent = a.total_programs ?? 0;
        document.getElementById('kpi-in-production').textContent = a.in_production ?? 0;
        document.getElementById('kpi-qc-passed').textContent = a.qc_passed ?? 0;
        document.getElementById('kpi-aired').textContent = a.aired_count ?? 0;
        document.getElementById('kpi-avg-progress').textContent = `${a.avg_progress ?? 0}%`;
        document.getElementById('kpi-avg-eval').textContent = a.avg_evaluation_score ?? 0;
        document.getElementById('kpi-total-reach').textContent = Number(a.total_reach ?? 0).toLocaleString('id-ID');

        const recentEl = document.getElementById('dash-recent-programs');
        const programs = (ECC_STATE.programs || []).slice(0, 6);
        recentEl.innerHTML = programs.length ? programs.map(p => `
            <tr class="hover:bg-blue-900/30 transition-colors">
                <td class="py-3 pr-3">
                    <div class="font-bold text-white">${esc(p.title)}</div>
                    <div class="text-[10px] font-mono text-cyan-300">${esc(p.code)} • ${esc(p.producer_name)}</div>
                </td>
                <td class="py-3 pr-3 text-blue-200">${esc(p.category)}</td>
                <td class="py-3 pr-3">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span>
                </td>
                <td class="py-3 pr-3">
                    <div class="flex items-center gap-2">
                        <div class="w-16 h-1.5 bg-[#071633] rounded-full overflow-hidden">
                            <div class="h-full bg-cyan-400" style="width:${p.progress}%"></div>
                        </div>
                        <span class="font-mono text-[10px] text-cyan-300">${p.progress}%</span>
                    </div>
                </td>
                <td class="py-3 text-right font-mono text-blue-200">${esc(p.target_air_date || '-')}</td>
            </tr>
        `).join('') : `<tr><td colspan="5" class="py-6 text-center text-blue-300">Belum ada data program.</td></tr>`;

        const upEl = document.getElementById('dash-upcoming-schedules');
        const schedules = (ECC_STATE.schedules || []).slice(0, 5);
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

        renderDashboardCharts();
    }

    function renderDashboardCharts() {
        const a = ECC_STATE.analytics || {};
        const stageCanvas = document.getElementById('chart-stage-distribution');
        if (stageCanvas && typeof Chart !== 'undefined') {
            if (stageChart) stageChart.destroy();
            const stageKeys = Object.keys(STAGE_LABELS);
            stageChart = new Chart(stageCanvas, {
                type: 'bar',
                data: {
                    labels: stageKeys.map(k => STAGE_LABELS[k]),
                    datasets: [{
                        label: 'Jumlah Program',
                        data: stageKeys.map(k => (a.stage_counts && a.stage_counts[k]) || 0),
                        backgroundColor: ['#64748b', '#3b82f6', '#f59e0b', '#a855f7', '#10b981', '#06b6d4'],
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#334155', font: { size: 10 } }, grid: { display: false } },
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(15,23,42,0.08)' } }
                    }
                }
            });
        }

        const catCanvas = document.getElementById('chart-category-distribution');
        if (catCanvas && typeof Chart !== 'undefined') {
            if (categoryChart) categoryChart.destroy();
            const catCounts = a.category_counts || {};
            const labels = Object.keys(catCounts);
            categoryChart = new Chart(catCanvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: labels.map(l => catCounts[l]),
                        backgroundColor: ['#0b1f3a', '#005aa9', '#e50914', '#10b981', '#f59e0b', '#6366f1'],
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
    }

    // 2. MONITORING ECC
    function renderMonitoringEcc() {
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

    // 4. PRA PRODUKSI & PRODUKSI
    function renderProduksi() {
        const list = (ECC_STATE.programs || []).filter(p => ['perencanaan', 'pra_produksi', 'produksi'].includes(p.stage));
        const canProd = hasPerm('manage_production');
        const grid = document.getElementById('produksi-cards-grid');
        grid.innerHTML = list.length ? list.map(p => `
            <div class="bg-[#081734] border border-blue-800/80 rounded-xl p-4 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-mono text-cyan-300 font-bold">${esc(p.code)}</span>
                        <h4 class="text-sm font-bold text-white">${esc(p.title)}</h4>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border shrink-0 ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-[11px] text-blue-200 bg-[#06132b] p-3 rounded-lg border border-blue-900/70">
                    <div><span class="text-blue-400">Produser:</span> ${esc(p.producer_name)}</div>
                    <div><span class="text-blue-400">Tgl Produksi:</span> ${esc(p.production_date || '-')}</div>
                    <div class="col-span-2"><span class="text-blue-400">Lokasi/Studio:</span> ${esc(p.studio_location || '-')}</div>
                    <div class="col-span-2"><span class="text-blue-400">Kru &amp; Teknis:</span> ${esc(p.crew_notes || '-')}</div>
                </div>
                <div class="flex items-center justify-between gap-2 pt-1">
                    <div class="text-xs font-mono text-amber-300">Progres: ${p.progress}%</div>
                    ${canProd ? `
                        <div class="flex flex-wrap gap-1.5">
                            <button onclick="openProgramModal(${p.id})" class="px-3 py-1.5 rounded-lg bg-blue-600/30 hover:bg-blue-600/50 border border-blue-500/40 text-xs font-semibold text-blue-100">Edit Detail</button>
                            ${p.stage !== 'produksi' ? `<button onclick="advanceStage(${p.id}, 'produksi', 60)" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-[#051229] text-xs font-bold">Mulai Produksi</button>` : ''}
                            <button onclick="advanceStage(${p.id}, 'pasca_produksi', 80)" class="px-3 py-1.5 rounded-lg bg-purple-500 hover:bg-purple-400 text-white text-xs font-bold">Kirim ke Pasca &amp; QC</button>
                        </div>
                    ` : `<span class="text-[10px] text-blue-400">Akses baca saja</span>`}
                </div>
            </div>
        `).join('') : `<div class="col-span-full text-center py-8 text-xs text-blue-300">Seluruh program telah memasuki tahap pasca produksi atau selesai tayang.</div>`;
    }

    // 5. PASCA PRODUKSI & QC
    function renderPascaQc() {
        const list = ECC_STATE.programs || [];
        const canQc = hasPerm('manage_qc');
        const tbody = document.getElementById('qc-table-body');
        tbody.innerHTML = list.map(p => {
            const qcBadge = p.qc_status === 'lulus'
                ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
                : p.qc_status === 'revisi'
                    ? 'bg-amber-500/20 text-amber-300 border-amber-500/40'
                    : 'bg-slate-500/20 text-slate-300 border-slate-500/40';
            return `
                <tr class="hover:bg-blue-900/30">
                    <td class="p-3">
                        <div class="font-bold text-white">${esc(p.title)}</div>
                        <div class="text-[10px] font-mono text-cyan-300">${esc(p.code)} • ${p.progress}%</div>
                    </td>
                    <td class="p-3 text-blue-200">${esc(p.editor_name || 'Belum ditugaskan')}</td>
                    <td class="p-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span></td>
                    <td class="p-3"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border ${qcBadge}">${esc(p.qc_status)}</span></td>
                    <td class="p-3 text-blue-200 max-w-xs">${esc(p.qc_notes || 'Belum ada catatan QC.')}</td>
                    <td class="p-3 text-right">
                        ${canQc ? `<button onclick="openQcModal(${p.id})" class="px-3 py-1.5 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/40 border border-emerald-400/40 text-emerald-200 text-xs font-bold"><i class="fas fa-check-to-slot mr-1"></i> Update QC</button>` : `<span class="text-[10px] text-blue-400">Read-Only</span>`}
                    </td>
                </tr>
            `;
        }).join('');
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

    // 9. ARSIP & LAPORAN
    function renderLaporanPreview() {
        const stage = document.getElementById('report-filter-stage')?.value || 'all';
        const cat = document.getElementById('report-filter-category')?.value || 'all';
        let list = ECC_STATE.programs || [];
        if (stage !== 'all') list = list.filter(p => p.stage === stage);
        if (cat !== 'all') list = list.filter(p => p.category === cat);

        document.getElementById('report-preview-count').textContent = `${list.length} Program`;
        document.getElementById('laporan-table-body').innerHTML = list.length ? list.map(p => `
            <tr class="hover:bg-blue-900/30">
                <td class="p-3 font-mono text-cyan-300 font-bold">${esc(p.code)}</td>
                <td class="p-3 font-bold text-white">${esc(p.title)}</td>
                <td class="p-3 text-blue-200">${esc(p.category)}</td>
                <td class="p-3 text-blue-200">${esc(p.producer_name)}</td>
                <td class="p-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold border ${STAGE_BADGES[p.stage] || ''}">${esc(p.stage_label)}</span></td>
                <td class="p-3 uppercase text-[10px] font-bold text-blue-200">${esc(p.qc_status)}</td>
                <td class="p-3 text-right font-mono text-cyan-300">${p.progress}%</td>
            </tr>
        `).join('') : `<tr><td colspan="7" class="p-6 text-center text-blue-300">Tidak ada data untuk filter laporan ini.</td></tr>`;
    }

    function openPdfReport() {
        const stage = document.getElementById('report-filter-stage')?.value || 'all';
        const cat = document.getElementById('report-filter-category')?.value || 'all';
        const url = `${ECC_ROUTES.reportPdf}?stage=${encodeURIComponent(stage)}&category=${encodeURIComponent(cat)}`;
        window.open(url, '_blank');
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

    let ECC_ACTIVE_BUKTI_FOLDER = 'all';

    function formatEccFolderLabel(name) {
        const clean = String(name || 'Program Umum').trim();
        return /^paket\s+/i.test(clean) ? clean : `Paket ${clean}`;
    }

    function selectEccBuktiFolder(folderName) {
        ECC_ACTIVE_BUKTI_FOLDER = (ECC_ACTIVE_BUKTI_FOLDER === folderName) ? 'all' : (folderName || 'all');
        renderEccBuktiTayang();
    }

    function openScheduleFromBuktiFolder() {
        openScheduleModal();
        if (ECC_ACTIVE_BUKTI_FOLDER && ECC_ACTIVE_BUKTI_FOLDER !== 'all') {
            const titleEl = document.getElementById('sch-program-title');
            if (titleEl) titleEl.value = ECC_ACTIVE_BUKTI_FOLDER;
        }
    }

    function renderEccBuktiTayang() {
        const q = (document.getElementById('ecc-bukti-search')?.value || '').trim().toLowerCase();
        const yr = document.getElementById('ecc-bukti-year')?.value || 'all';
        let list = ECC_STATE.schedules || [];

        if (yr !== 'all') {
            list = list.filter(s => extractEccYear(s.air_date) === yr);
        }
        if (q) {
            list = list.filter(s => ((s.program_code || '') + ' ' + (s.program_title || '') + ' ' + (s.operator_name || '') + ' ' + (s.channel || '') + ' ' + (s.slot_type || '')).toLowerCase().includes(q));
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
                        <div class="text-[10px] font-mono text-cyan-300 font-bold">${esc(s.program_code || '-')}</div>
                        <div class="font-bold text-white">${esc(s.program_title || '-')}</div>
                    </td>
                    <td class="p-3">
                        <div class="text-white font-semibold">${esc(s.channel)}</div>
                        <div class="text-[10px] text-amber-300">${esc(s.slot_type)}</div>
                    </td>
                    <td class="p-3 text-blue-200">${esc(s.operator_name)}</td>
                    <td class="p-3"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border ${stBadge}">${esc(s.status_label)}</span></td>
                    <td class="p-3 text-blue-200 max-w-xs">${esc(s.notes || '-')}</td>
                    <td class="p-3 text-right whitespace-nowrap">
                        ${s.link ? `<a href="${esc(s.link)}" target="_blank" rel="noopener noreferrer" class="inline-block px-2.5 py-1 rounded bg-amber-500/20 hover:bg-amber-500/40 text-amber-300 border border-amber-500/30 mr-1" title="Buka Link Bukti Tayang"><i class="fas fa-external-link-alt"></i></a>` : ''}
                        ${canSch ? `<button onclick="openScheduleModal(${s.id})" class="px-2.5 py-1 rounded bg-blue-500/20 hover:bg-blue-500/40 text-cyan-300 border border-blue-500/30 mr-1" title="Edit Bukti Tayang"><i class="fas fa-pen"></i></button>` : ''}
                        ${canSch ? `<button onclick="deleteSchedule(${s.id})" class="px-2.5 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 border border-red-500/30" title="Hapus"><i class="fas fa-trash"></i></button>` : ''}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="7" class="p-6 text-center text-blue-300">Belum ada bukti tayang program pada tahun ${yr === 'all' ? 'ini' : esc(yr)}.</td></tr>`;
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

    function openScheduleModal(id = null) {
        document.getElementById('form-schedule').reset();
        document.getElementById('sch-id').value = '';
        if (id) {
            const s = (ECC_STATE.schedules || []).find(item => item.id === id);
            if (!s) return;
            document.getElementById('modal-schedule-title').textContent = 'Edit Jadwal Penayangan';
            document.getElementById('sch-id').value = s.id;
            document.getElementById('sch-program-name').value = s.program_code ? `[${s.program_code}] ${s.program_title}` : (s.program_title || '');
            document.getElementById('sch-date').value = s.air_date;
            document.getElementById('sch-start').value = s.start_time;
            document.getElementById('sch-end').value = s.end_time;
            document.getElementById('sch-channel').value = s.channel;
            document.getElementById('sch-slot').value = s.slot_type;
            document.getElementById('sch-operator').value = s.operator_name;
            document.getElementById('sch-status').value = s.status;
            document.getElementById('sch-link').value = s.link || '';
            document.getElementById('sch-notes').value = s.notes || '';
        } else {
            document.getElementById('modal-schedule-title').textContent = 'Tambah Jadwal Siaran Baru';
            document.getElementById('sch-date').value = new Date().toISOString().slice(0, 10);
        }
        openModal('modal-schedule');
    }

    async function handleSaveSchedule(e) {
        e.preventDefault();
        const id = document.getElementById('sch-id').value;
        const typedProgram = document.getElementById('sch-program-name').value.trim();
        const matchedProgram = (ECC_STATE.programs || []).find(p =>
            `[${p.code}] ${p.title}`.toLowerCase() === typedProgram.toLowerCase() ||
            p.title.toLowerCase() === typedProgram.toLowerCase()
        );
        const payload = {
            broadcast_program_id: matchedProgram ? matchedProgram.id : null,
            program_title: typedProgram,
            air_date: document.getElementById('sch-date').value,
            start_time: document.getElementById('sch-start').value,
            end_time: document.getElementById('sch-end').value,
            channel: document.getElementById('sch-channel').value.trim(),
            slot_type: document.getElementById('sch-slot').value,
            operator_name: document.getElementById('sch-operator').value.trim(),
            status: document.getElementById('sch-status').value,
            link: document.getElementById('sch-link').value.trim() || null,
            notes: document.getElementById('sch-notes').value.trim() || null,
        };
        const url = id ? `${ECC_ROUTES.schedulesBase}/${id}` : ECC_ROUTES.schedulesStore;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan jadwal.');
            if (json.created_program && !ECC_STATE.programs.some(p => p.id === json.created_program.id)) {
                ECC_STATE.programs.unshift(json.created_program);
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
        btn.disabled = true;

        const formData = new FormData();
        const prgId = document.getElementById('doc-program-id').value;
        if (prgId) formData.append('broadcast_program_id', prgId);
        formData.append('title', document.getElementById('doc-title').value.trim());
        formData.append('doc_type', document.getElementById('doc-type').value);
        formData.append('category', document.getElementById('doc-category').value);
        formData.append('classification_code', document.getElementById('doc-classification-code')?.value.trim() || '');
        formData.append('security_classification', document.getElementById('doc-security-class')?.value || 'biasa');
        formData.append('active_retention_years', document.getElementById('doc-retention-active')?.value || '2');
        formData.append('inactive_retention_years', document.getElementById('doc-retention-inactive')?.value || '3');
        formData.append('final_disposition', document.getElementById('doc-final-disposition')?.value || 'dinilai_kembali');
        const extUrl = document.getElementById('doc-external-url').value.trim();
        if (extUrl) formData.append('external_url', extUrl);
        const notes = document.getElementById('doc-notes').value.trim();
        if (notes) formData.append('notes', notes);
        const fileInput = document.getElementById('doc-file');
        if (fileInput.files && fileInput.files[0]) {
            formData.append('file', fileInput.files[0]);
        }

        try {
            const res = await fetch(ECC_ROUTES.documentsStore, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrf() },
                body: formData,
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.message || 'Gagal mengunggah berkas.');
            ECC_STATE.documents.unshift(json.document);
            ECC_STATE.analytics = json.analytics;
            document.getElementById('upload-document-form').reset();
            renderAllEcc();
            showEccToast(json.message, 'success');
        } catch (err) {
            showEccToast(err.message, 'error');
        } finally {
            btn.disabled = false;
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
