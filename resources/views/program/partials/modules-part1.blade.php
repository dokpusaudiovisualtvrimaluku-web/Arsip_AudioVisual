{{-- 1. DASHBOARD PROGRAM --}}
<section id="mod-dashboard" class="ecc-module space-y-6">
    <!-- Top Executive KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Total Program</p>
                    <h3 id="kpi-total-programs" class="text-3xl font-extrabold text-white mt-1">0</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-cyan-300 text-lg">
                    <i class="fas fa-tv"></i>
                </div>
            </div>
            <p class="text-[11px] text-blue-300/80 mt-3"><i class="fas fa-database mr-1 text-cyan-400"></i> Tersimpan di Database</p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Dalam Produksi</p>
                    <h3 id="kpi-in-production" class="text-3xl font-extrabold text-amber-300 mt-1">0</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-400/30 flex items-center justify-center text-amber-300 text-lg">
                    <i class="fas fa-video"></i>
                </div>
            </div>
            <p class="text-[11px] text-blue-300/80 mt-3">Pra, Produksi &amp; Pasca</p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Lulus QC</p>
                    <h3 id="kpi-qc-passed" class="text-3xl font-extrabold text-emerald-400 mt-1">0</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 text-lg">
                    <i class="fas fa-check-double"></i>
                </div>
            </div>
            <p class="text-[11px] text-blue-300/80 mt-3">Standar Siaran TVRI HD</p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Sudah Tayang</p>
                    <h3 id="kpi-aired" class="text-3xl font-extrabold text-cyan-300 mt-1">0</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center text-cyan-300 text-lg">
                    <i class="fas fa-broadcast-tower"></i>
                </div>
            </div>
            <p class="text-[11px] text-blue-300/80 mt-3">Rata-rata Progres <span id="kpi-avg-progress" class="font-bold text-white">0%</span></p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Skor Evaluasi</p>
                    <h3 id="kpi-avg-eval" class="text-3xl font-extrabold text-white mt-1">0</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-purple-500/20 border border-purple-400/30 flex items-center justify-center text-purple-300 text-lg">
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <p class="text-[11px] text-blue-300/80 mt-3">Jangkauan: <span id="kpi-total-reach" class="font-bold text-white">0</span></p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-chart-column text-cyan-400 mr-2"></i>Distribusi Tahapan Produksi Program</h3>
                    <p class="text-xs text-blue-300/80 mt-0.5">Grafik otomatis berdasarkan data real-time dari database</p>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-cyan-500/15 text-cyan-300 border border-cyan-400/30">Live DB</span>
            </div>
            <div class="h-64">
                <canvas id="chart-stage-distribution"></canvas>
            </div>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-chart-pie text-amber-400 mr-2"></i>Komposisi Kategori Program</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Sebaran genre tayangan &amp; talkshow</p>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="chart-category-distribution"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Active Programs & Upcoming Broadcasts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-list-check text-cyan-400 mr-2"></i>Ringkasan Program Terbaru</h3>
                <button onclick="switchEccModule('perencanaan')" class="text-xs font-semibold text-cyan-300 hover:text-white transition-colors">Lihat Semua <i class="fas fa-arrow-right ml-1"></i></button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[10px] uppercase tracking-wider text-blue-300 border-b border-blue-800/70">
                        <tr>
                            <th class="pb-3 pr-3">Kode / Judul Program</th>
                            <th class="pb-3 pr-3">Kategori</th>
                            <th class="pb-3 pr-3">Tahap</th>
                            <th class="pb-3 pr-3">Progres</th>
                            <th class="pb-3 text-right">Target Tayang</th>
                        </tr>
                    </thead>
                    <tbody id="dash-recent-programs" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
                </table>
            </div>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-clock text-emerald-400 mr-2"></i>Jadwal Siaran Terdekat</h3>
                <button onclick="switchEccModule('penayangan')" class="text-xs font-semibold text-cyan-300 hover:text-white transition-colors">Kelola</button>
            </div>
            <div id="dash-upcoming-schedules" class="space-y-3"></div>
        </div>
    </div>
</section>

{{-- 2. MONITORING ECC --}}
<section id="mod-monitoring" class="ecc-module hidden space-y-6">
    <!-- Telemetry Command Strip -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-[#0d2858] to-[#081a3a] border border-cyan-500/40 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-widest text-cyan-300">MCR &amp; Transmisi</span>
                <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-400"><span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>ONLINE</span>
            </div>
            <p class="text-lg font-extrabold text-white">TVRI Maluku HD</p>
            <p class="text-[11px] text-blue-300 mt-1">Bitrate 18.4 Mbps • Audio -14 LUFS</p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-widest text-blue-300">Pipeline SLA On-Track</span>
                <i class="fas fa-gauge-high text-cyan-400"></i>
            </div>
            <p id="ecc-ontrack-rate" class="text-2xl font-extrabold text-emerald-400">0%</p>
            <p class="text-[11px] text-blue-300 mt-1">Program siap tayang / lulus QC</p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-widest text-blue-300">Perlu Revisi QC</span>
                <i class="fas fa-triangle-exclamation text-amber-400"></i>
            </div>
            <p id="ecc-qc-revision-count" class="text-2xl font-extrabold text-amber-300">0</p>
            <p class="text-[11px] text-blue-300 mt-1">Memerlukan tindakan ruang editing</p>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-widest text-blue-300">Total Anggaran Aktif</span>
                <i class="fas fa-wallet text-purple-400"></i>
            </div>
            <p id="ecc-total-budget" class="text-xl font-extrabold text-white">Rp 0</p>
            <p class="text-[11px] text-blue-300 mt-1">Akumulasi estimasi produksi</p>
        </div>
    </div>

    <!-- Pipeline Stage Tracker -->
    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-satellite-dish text-cyan-400 mr-2"></i>Executive Command Center — Monitoring Kinerja Program</h3>
                <p class="text-xs text-blue-300/80">Pantau status pipeline setiap program dari perencanaan hingga on-air secara real-time</p>
            </div>
            <div class="flex items-center gap-2">
                <select id="ecc-filter-stage" onchange="renderMonitoringEcc()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-1.5 text-xs text-white outline-none focus:border-cyan-400">
                    <option value="all">Semua Tahapan</option>
                    @foreach($stagesList as $k => $label)
                        <option value="{{ $k }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="ecc-monitoring-cards" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
    </div>
</section>

{{-- 3. PERENCANAAN --}}
<section id="mod-perencanaan" class="ecc-module hidden space-y-6">
    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-clipboard-list text-cyan-400 mr-2"></i>Perencanaan &amp; Master Data Program</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Input rencana program baru, perbarui detail produksi, dan kelola target penayangan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="text" id="plan-search" oninput="renderPerencanaan()" placeholder="Cari kode / judul program..." class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white placeholder-blue-400/70 outline-none focus:border-cyan-400 w-52">
                <select id="plan-filter-category" onchange="renderPerencanaan()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400">
                    <option value="all">Semua Kategori</option>
                    @foreach($categoriesList as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <button data-perm="manage_planning" onclick="openProgramModal()" class="bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Program
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-y border-blue-800/70">
                    <tr>
                        <th class="p-3">Kode &amp; Program</th>
                        <th class="p-3">Kategori / Format</th>
                        <th class="p-3">Produser &amp; Lokasi</th>
                        <th class="p-3">Tahapan &amp; Progres</th>
                        <th class="p-3">Target Tayang</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="perencanaan-table-body" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
            </table>
        </div>
    </div>
</section>

{{-- 4. PRA PRODUKSI & PRODUKSI --}}
<section id="mod-produksi" class="ecc-module hidden space-y-6">
    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-clapperboard text-amber-400 mr-2"></i>Pra Produksi &amp; Produksi</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Pengelolaan proses produksi studio/lapangan, kru, naskah, dan eskalasi ke Pasca Produksi.</p>
            </div>
            <button data-perm="manage_production" onclick="openProgramModal(null, 'pra_produksi')" class="bg-amber-500 hover:bg-amber-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2 self-start">
                <i class="fas fa-plus"></i> Input Produksi Baru
            </button>
        </div>

        <div id="produksi-cards-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-4"></div>
    </div>
</section>

{{-- 5. PASCA PRODUKSI & QC --}}
<section id="mod-pasca-qc" class="ecc-module hidden space-y-6">
    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-sliders text-emerald-400 mr-2"></i>Pasca Produksi &amp; Quality Control (QC)</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Pemeriksaan kualitas video, level audio, grafis/subtitle, dan persetujuan layak siar TVRI Maluku.</p>
            </div>
            <div class="flex gap-2 text-[11px] font-semibold">
                <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">Lulus QC</span>
                <span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30">Revisi</span>
                <span class="px-2.5 py-1 rounded-full bg-slate-500/20 text-slate-300 border border-slate-500/30">Menunggu</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-y border-blue-800/70">
                    <tr>
                        <th class="p-3">Program</th>
                        <th class="p-3">Editor</th>
                        <th class="p-3">Tahap</th>
                        <th class="p-3">Status QC</th>
                        <th class="p-3">Catatan Teknis QC</th>
                        <th class="p-3 text-right">Tindakan QC</th>
                    </tr>
                </thead>
                <tbody id="qc-table-body" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
            </table>
        </div>
    </div>
</section>

{{-- 6. PENAYANGAN & JADWAL --}}
<section id="mod-penayangan" class="ecc-module hidden space-y-6">
    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-tower-broadcast text-red-400 mr-2"></i>Penayangan &amp; Jadwal Siaran</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Pengaturan slot jam tayang MCR, saluran siaran, operator bertugas, dan status on-air.</p>
            </div>
            <button data-perm="manage_schedule" onclick="openScheduleModal()" class="bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2 self-start">
                <i class="fas fa-calendar-plus"></i> Tambah Jadwal Siaran
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-y border-blue-800/70">
                    <tr>
                        <th class="p-3">Tanggal &amp; Jam (WIT)</th>
                        <th class="p-3">Program Siaran</th>
                        <th class="p-3">Saluran &amp; Slot</th>
                        <th class="p-3">Operator MCR</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="schedule-table-body" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
            </table>
        </div>
    </div>
</section>
