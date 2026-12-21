{{-- 1. DASHBOARD PROGRAM (UNIFIED ARCHIVE LAYOUT MATCHING BERITA) --}}
<section id="mod-dashboard" class="ecc-module space-y-5">
    <!-- Top 4 Media Archive KPI Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Arsip Video Program</p>
                <h3 id="kpi-prog-video" class="text-3xl font-extrabold text-[#0b1f3a] mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Koleksi video &amp; master program</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#0b1f3a]/10 flex items-center justify-center text-[#0b1f3a] text-lg shrink-0">
                <i class="fas fa-film"></i>
            </div>
        </div>

        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Program Siaran</p>
                <h3 id="kpi-total-programs" class="text-3xl font-extrabold text-[#005aa9] mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Program aktif &amp; arsip siaran</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center text-[#005aa9] text-lg shrink-0">
                <i class="fas fa-tv"></i>
            </div>
        </div>

        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Foto Dokumentasi</p>
                <h3 id="kpi-prog-foto" class="text-3xl font-extrabold text-emerald-600 mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Dokumentasi foto produksi &amp; BTS</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-lg shrink-0">
                <i class="fas fa-camera"></i>
            </div>
        </div>

        <div class="kpi-card-light bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Dokumen Program</p>
                <h3 id="kpi-prog-dokumen" class="text-3xl font-extrabold text-amber-500 mt-1">0</h3>
                <p class="text-[11px] text-slate-500 mt-1">Naskah, rundown &amp; PDF</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 text-lg shrink-0">
                <i class="fas fa-file-lines"></i>
            </div>
        </div>
    </div>

    <!-- Secondary 3 Accent-Border Strip Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 border-l-4 border-l-[#e50914] rounded-xl px-4 py-3 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase text-slate-500">Total Arsip Program</div>
                <div id="kpi-prog-total-arsip" class="text-2xl font-extrabold text-[#0b1f3a] mt-0.5">0</div>
            </div>
            <span class="px-3 py-1.5 rounded-lg bg-red-50 text-[#e50914] text-xs font-bold"><i class="fas fa-folder-open mr-1"></i> Terindeks</span>
        </div>

        <div class="bg-white border border-slate-200/80 border-l-4 border-l-[#005aa9] rounded-xl px-4 py-3 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase text-slate-500">Arsip Baru Ditambahkan (7 Hari)</div>
                <div id="kpi-prog-recent" class="text-2xl font-extrabold text-[#005aa9] mt-0.5">0</div>
            </div>
            <span class="px-3 py-1.5 rounded-lg bg-blue-50 text-[#005aa9] text-xs font-bold"><i class="fas fa-sparkles mr-1"></i> Terbaru</span>
        </div>

        <div class="bg-white border border-slate-200/80 border-l-4 border-l-[#0b1f3a] rounded-xl px-4 py-3 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase text-slate-500">Total Kapasitas Penyimpanan</div>
                <div id="kpi-prog-storage" class="text-2xl font-extrabold text-[#0b1f3a] mt-0.5">0 B</div>
            </div>
            <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-[#0b1f3a] text-xs font-bold"><i class="fas fa-hard-drive mr-1"></i> Private Storage</span>
        </div>
    </div>

    <!-- Charts Row: Grafik Pertumbuhan Arsip & Statistik Produksi Program -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-chart-area text-[#e50914] mr-2"></i>Grafik Pertumbuhan Arsip</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Akumulasi penambahan arsip audio visual program</p>
                </div>
                <span id="prog-chart-growth-range" class="text-[11px] font-semibold px-2.5 py-1 rounded bg-slate-50 text-slate-600 border border-slate-200">Database Real-time</span>
            </div>
            <div class="p-4 h-64">
                <canvas id="chart-prog-growth"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-chart-pie text-[#005aa9] mr-2"></i>Statistik Produksi Program</h3>
                <p class="text-xs text-slate-500 mt-0.5">Distribusi berdasarkan kategori program</p>
            </div>
            <div class="p-4 h-64 flex items-center justify-center">
                <canvas id="chart-category-distribution"></canvas>
            </div>
        </div>
    </div>

    <!-- Full-Width Row: Statistik Kontribusi Produser & Tim Program -->
    <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-user-pen text-[#e50914] mr-2"></i>Statistik Kontribusi Produser &amp; Tim Program</h3>
                <p class="text-xs text-slate-500 mt-0.5">Jumlah program &amp; arsip terindeks per produser</p>
            </div>
            <button onclick="switchEccModule('unggah')" class="tvri-keep-white px-3.5 py-1.5 rounded bg-[#e50914] hover:bg-[#c20812] text-white text-xs font-bold shadow-sm transition-colors flex items-center gap-1.5">
                <i class="fas fa-cloud-arrow-up"></i> Upload Baru
            </button>
        </div>
        <div class="p-4 h-64">
            <canvas id="chart-prog-contributors"></canvas>
        </div>
    </div>

    <!-- Additional Program Overview: Ringkasan Program Terbaru & Jadwal Siaran Terdekat -->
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

{{-- 2. ARSIP PROGRAM (BERITA-STYLE GALLERY + PIPELINE DATA PRESERVED) --}}
<section id="mod-monitoring" class="ecc-module hidden space-y-6">
    <!-- Arsip Program Gallery Card (Matching Arsip Berita) -->
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h3 class="text-base font-bold text-[#0b1f3a]">Arsip Program</h3>
                <p class="text-xs text-slate-500 mt-0.5">Dokumentasi program yang diproduksi dan ditayangkan</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="text" id="prog-arsip-search" oninput="renderArsipProgramGallery()" placeholder="Filter judul / paket / produser..." class="border border-slate-300 rounded-md px-3 py-1.5 text-xs text-slate-900 outline-none focus:border-[#005aa9] w-56">
                <button type="button" onclick="openUploadFromProgramArsip()" class="tvri-keep-white bg-[#0b1f3a] hover:bg-[#122d54] text-white text-xs font-bold px-3.5 py-1.5 rounded-md shadow-sm transition-colors flex items-center gap-1.5">
                    <i class="fas fa-plus"></i> Upload Arsip
                </button>
            </div>
        </div>

        <div class="p-5 space-y-4">
            <!-- Folder Paket Bar & A-Z Sort Info -->
            <div id="prog-arsip-paket-bar" class="hidden px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 flex-wrap items-center justify-between gap-2 text-xs"></div>

            <!-- Cards Grid -->
            <div id="prog-arsip-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4"></div>
        </div>
    </div>

    <!-- Existing Pipeline Monitoring Data (Preserved Intact) -->
    <details class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
        <summary class="px-5 py-3.5 cursor-pointer flex flex-wrap items-center justify-between gap-2 select-none hover:bg-slate-50">
            <div class="flex items-center gap-2">
                <i class="fas fa-satellite-dish text-[#005aa9]"></i>
                <span class="text-sm font-bold text-[#0b1f3a]">Status Pipeline &amp; Monitoring Program Aktif</span>
                <span class="text-[11px] text-slate-500">(MCR &amp; Transmisi, SLA On-Track, QC, Anggaran)</span>
            </div>
            <span class="text-xs font-semibold text-[#005aa9]">Klik untuk tampilkan / sembunyikan</span>
        </summary>
        <div class="p-5 border-t border-slate-200 space-y-5">
            <!-- Telemetry Command Strip -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#005aa9]">MCR &amp; Transmisi</span>
                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>ONLINE</span>
                    </div>
                    <p class="text-lg font-extrabold text-[#0b1f3a]">TVRI Maluku HD</p>
                    <p class="text-[11px] text-slate-500 mt-1">Bitrate 18.4 Mbps • Audio -14 LUFS</p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pipeline SLA On-Track</span>
                        <i class="fas fa-gauge-high text-[#005aa9]"></i>
                    </div>
                    <p id="ecc-ontrack-rate" class="text-2xl font-extrabold text-emerald-600">0%</p>
                    <p class="text-[11px] text-slate-500 mt-1">Program siap tayang / lulus QC</p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Perlu Revisi QC</span>
                        <i class="fas fa-triangle-exclamation text-amber-500"></i>
                    </div>
                    <p id="ecc-qc-revision-count" class="text-2xl font-extrabold text-amber-500">0</p>
                    <p class="text-[11px] text-slate-500 mt-1">Memerlukan tindakan ruang editing</p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Anggaran Aktif</span>
                        <i class="fas fa-wallet text-purple-600"></i>
                    </div>
                    <p id="ecc-total-budget" class="text-xl font-extrabold text-[#0b1f3a]">Rp 0</p>
                    <p class="text-[11px] text-slate-500 mt-1">Akumulasi estimasi produksi</p>
                </div>
            </div>

            <!-- Pipeline Stage Tracker -->
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h4 class="text-sm font-bold text-[#0b1f3a]">Daftar Pipeline Produksi Program</h4>
                        <p class="text-xs text-slate-500">Pantau status pipeline setiap program dari perencanaan hingga on-air secara real-time</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select id="ecc-filter-stage" onchange="renderMonitoringEcc()" class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 outline-none focus:border-[#005aa9]">
                            <option value="all">Semua Tahapan</option>
                            @foreach($stagesList as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="ecc-monitoring-cards" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
            </div>
        </div>
    </details>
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
