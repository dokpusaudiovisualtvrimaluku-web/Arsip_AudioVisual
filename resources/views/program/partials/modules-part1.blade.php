{{-- 1. DASHBOARD PROGRAM (UNIFIED TVRI LIGHT LAYOUT) --}}
<section id="mod-dashboard" class="ecc-module space-y-5">
    <!-- Top 4 KPI Cards Row (Matching KMB / Berita / Promo) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Program</p>
                <h3 id="kpi-total-programs" class="text-3xl font-extrabold text-[#0b1f3a] mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Tersimpan di database</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#0b1f3a]/10 flex items-center justify-center text-[#0b1f3a] text-lg shrink-0">
                <i class="fas fa-tv"></i>
            </div>
        </div>

        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Dalam Produksi</p>
                <h3 id="kpi-in-production" class="text-3xl font-extrabold text-[#005aa9] mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Pra, produksi &amp; pasca</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center text-[#005aa9] text-lg shrink-0">
                <i class="fas fa-video"></i>
            </div>
        </div>

        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Lulus QC</p>
                <h3 id="kpi-qc-passed" class="text-3xl font-extrabold text-emerald-600 mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Standar siaran TVRI HD</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-lg shrink-0">
                <i class="fas fa-check-double"></i>
            </div>
        </div>

        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sudah Tayang</p>
                <h3 id="kpi-aired" class="text-3xl font-extrabold text-amber-500 mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Rata-rata progres <span id="kpi-avg-progress" class="font-bold text-[#0b1f3a]">0%</span></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 text-lg shrink-0">
                <i class="fas fa-broadcast-tower"></i>
            </div>
        </div>
    </div>

    <!-- Secondary 3 Accent-Border Strip Cards (Matching KMB / Berita / Promo) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 border-l-4 border-l-[#e50914] rounded-xl px-4 py-3 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase text-slate-500">Skor Evaluasi Rata-Rata</div>
                <div id="kpi-avg-eval" class="text-2xl font-extrabold text-[#0b1f3a] mt-0.5">0</div>
            </div>
            <span class="px-3 py-1.5 rounded-lg bg-red-50 text-[#e50914] text-xs font-bold"><i class="fas fa-star mr-1"></i> Kualitas Siar</span>
        </div>

        <div class="bg-white border border-slate-200/80 border-l-4 border-l-[#005aa9] rounded-xl px-4 py-3 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase text-slate-500">Total Jangkauan Pemirsa</div>
                <div id="kpi-total-reach" class="text-2xl font-extrabold text-[#005aa9] mt-0.5">0</div>
            </div>
            <span class="px-3 py-1.5 rounded-lg bg-blue-50 text-[#005aa9] text-xs font-bold"><i class="fas fa-users mr-1"></i> Audiens</span>
        </div>

        <div class="bg-white border border-slate-200/80 border-l-4 border-l-[#0b1f3a] rounded-xl px-4 py-3 shadow-sm flex items-center justify-between gap-2">
            <div>
                <div class="text-[11px] font-bold uppercase text-slate-500">Aksi Cepat Penginputan</div>
                <div class="text-xs text-slate-500 mt-0.5">Input program atau bukti tayang</div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button data-perm="manage_planning" onclick="openProgramModal()" class="tvri-keep-white px-3 py-1.5 rounded-lg bg-[#e50914] hover:bg-[#c20812] text-white text-xs font-bold shadow-sm transition-colors"><i class="fas fa-plus mr-1"></i> Program</button>
                <button onclick="switchEccModule('unggah')" class="tvri-keep-white px-3 py-1.5 rounded-lg bg-[#0b1f3a] hover:bg-[#122d54] text-white text-xs font-bold shadow-sm transition-colors"><i class="fas fa-cloud-arrow-up mr-1"></i> Upload</button>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-chart-column text-[#e50914] mr-2"></i>Distribusi Tahapan Produksi Program</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Grafik otomatis berdasarkan data real-time dari database</p>
                </div>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded bg-slate-50 text-slate-600 border border-slate-200">Database Live</span>
            </div>
            <div class="p-4 h-64">
                <canvas id="chart-stage-distribution"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-chart-pie text-[#005aa9] mr-2"></i>Komposisi Kategori Program</h3>
                <p class="text-xs text-slate-500 mt-0.5">Sebaran genre tayangan &amp; talkshow</p>
            </div>
            <div class="p-4 h-64 flex items-center justify-center">
                <canvas id="chart-category-distribution"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Active Programs & Upcoming Broadcasts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-list-check text-[#e50914] mr-2"></i>Ringkasan Program Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar program aktif dan progres penayangan</p>
                </div>
                <button onclick="switchEccModule('perencanaan')" class="tvri-keep-white px-3 py-1.5 rounded bg-[#e50914] hover:bg-[#c20812] text-white text-xs font-bold transition-colors"><i class="fas fa-plus mr-1"></i> Kelola Program</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-[11px] font-bold text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5">Kode / Judul Program</th>
                            <th class="px-4 py-2.5">Kategori</th>
                            <th class="px-4 py-2.5">Tahap</th>
                            <th class="px-4 py-2.5">Progres</th>
                            <th class="px-4 py-2.5 text-right">Target Tayang</th>
                        </tr>
                    </thead>
                    <tbody id="dash-recent-programs" class="divide-y divide-slate-200 text-slate-700"></tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-clock text-[#005aa9] mr-2"></i>Jadwal Siaran Terdekat</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Agenda tayang MCR TVRI Maluku</p>
                </div>
                <button onclick="switchEccModule('penayangan')" class="text-xs font-bold text-[#005aa9] hover:underline">Kelola</button>
            </div>
            <div id="dash-upcoming-schedules" class="p-4 space-y-3"></div>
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
