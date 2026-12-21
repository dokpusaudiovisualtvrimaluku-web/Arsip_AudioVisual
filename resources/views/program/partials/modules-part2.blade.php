{{-- 7. EVALUASI PROGRAM --}}
<section id="mod-evaluasi" class="ecc-module hidden space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-white"><i class="fas fa-award text-amber-400 mr-2"></i>Evaluasi Hasil Penayangan</h3>
                    <p class="text-xs text-blue-300/80 mt-0.5">Penilaian kualitas konten, standar teknis, jangkauan pemirsa, dan rekomendasi perbaikan.</p>
                </div>
                <button data-perm="manage_evaluation" onclick="openEvaluationModal()" class="bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2 self-start">
                    <i class="fas fa-plus"></i> Input Evaluasi
                </button>
            </div>
            <div id="evaluations-list" class="space-y-3"></div>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-1"><i class="fas fa-chart-bar text-cyan-400 mr-2"></i>Grafik Skor Evaluasi</h3>
            <p class="text-xs text-blue-300/80 mb-4">Perbandingan skor konten vs skor teknis</p>
            <div class="h-72">
                <canvas id="chart-evaluation-scores"></canvas>
            </div>
        </div>
    </div>
</section>

{{-- 8. KALENDER PROGRAM --}}
<section id="mod-kalender" class="ecc-module hidden space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-white"><i class="fas fa-calendar-days text-cyan-400 mr-2"></i>Kalender Kegiatan Produksi &amp; Siaran</h3>
                    <p class="text-xs text-blue-300/80">Sinkron otomatis dengan jadwal produksi, target tayang, dan slot MCR</p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="changeCalendarMonth(-1)" class="w-8 h-8 rounded-lg bg-[#071633] border border-blue-700/70 text-blue-200 hover:text-white hover:border-cyan-400"><i class="fas fa-chevron-left text-xs"></i></button>
                    <span id="calendar-month-label" class="text-xs font-bold text-white min-w-[130px] text-center uppercase tracking-wider"></span>
                    <button onclick="changeCalendarMonth(1)" class="w-8 h-8 rounded-lg bg-[#071633] border border-blue-700/70 text-blue-200 hover:text-white hover:border-cyan-400"><i class="fas fa-chevron-right text-xs"></i></button>
                </div>
            </div>
            <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold uppercase text-blue-300 mb-2">
                <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
            </div>
            <div id="calendar-grid" class="grid grid-cols-7 gap-1.5"></div>
            <div class="flex flex-wrap gap-4 mt-4 pt-3 border-t border-blue-800/60 text-[11px] text-blue-200">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Jadwal Produksi</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span> Jadwal Penayangan</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span> Target Tayang Program</span>
            </div>
        </div>

        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-1"><i class="fas fa-clock-rotate-left text-amber-400 mr-2"></i>Agenda Bulan Ini</h3>
            <p class="text-xs text-blue-300/80 mb-4">Daftar kronologis kegiatan bidang program</p>
            <div id="calendar-agenda-list" class="space-y-2.5 max-h-[430px] overflow-y-auto pr-1 ecc-scroll"></div>
        </div>
    </div>
</section>

{{-- 9. ARSIP PROGRAM --}}
<section id="mod-arsip-program" class="ecc-module hidden space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Total Arsip Program</p>
            <h3 id="pkg-kpi-total" class="text-3xl font-extrabold text-white mt-1">0</h3>
            <p class="text-[11px] text-cyan-300 mt-2">Paket siaran &amp; produksi tersimpan</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Siap / Sudah Tayang</p>
            <h3 id="pkg-kpi-ready" class="text-3xl font-extrabold text-emerald-400 mt-1">0</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Paket terverifikasi siap/sudah siar</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Tersedia di Arsip</p>
            <h3 id="pkg-kpi-available" class="text-3xl font-extrabold text-cyan-300 mt-1">0</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Koleksi paket aktif Bidang Program</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Kapasitas Arsip Paket</p>
            <h3 id="pkg-kpi-size" class="text-2xl font-extrabold text-amber-300 mt-1">0 MB</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Akumulasi berkas paket program</p>
        </div>
    </div>

    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-box-archive text-amber-400 mr-2"></i>Arsip Program TVRI Maluku</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Daftar lengkap arsip paket program, episode, master siaran, dan berkas produksi Bidang Program.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="text" id="arsip-prg-search" oninput="renderArsipProgram()" placeholder="Cari kode / judul / episode / produser..." class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white placeholder-blue-400/70 outline-none focus:border-cyan-400 w-52">
                <select id="arsip-prg-package-name" onchange="renderArsipProgram()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400">
                    <option value="all">Semua Nama Paket</option>
                </select>
                <select id="arsip-prg-category" onchange="renderArsipProgram()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400">
                    <option value="all">Semua Kategori</option>
                    @foreach($categoriesList as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <select id="arsip-prg-type" onchange="renderArsipProgram()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400">
                    <option value="all">Semua Jenis Paket</option>
                    @foreach($packageTypesList as $ptype)
                        <option value="{{ $ptype }}">{{ $ptype }}</option>
                    @endforeach
                </select>
                <select id="arsip-prg-year" onchange="renderArsipProgram()" class="ecc-year-select bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400" title="Filter Tahun Arsip (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <button data-perm="upload_document" onclick="openTambahPaketMenu()" class="bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2">
                    <i class="fas fa-folder-plus"></i> Tambah Paket
                </button>
            </div>
        </div>

        <!-- Folder Paket Otomatis (Sinkron dari Tambah Paket) -->
        <div class="mb-5 p-3.5 rounded-xl bg-[#081734] border border-blue-800/70">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-blue-300">
                    <i class="fas fa-folder-tree text-amber-400"></i>
                    <span>Folder Paket Program</span>
                    <span id="arsip-folder-active-path" class="font-mono text-[10px] normal-case tracking-normal text-cyan-300 bg-[#071633] border border-blue-800/80 px-2 py-0.5 rounded">/Arsip Program/Semua Paket</span>
                </div>
                <div id="arsip-folder-quick-action"></div>
            </div>
            <div id="arsip-package-folders" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5"></div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-y border-blue-800/70">
                    <tr>
                        <th class="p-3">Kode &amp; Nama Paket Program</th>
                        <th class="p-3">Kategori &amp; Jenis Paket</th>
                        <th class="p-3">Episode / Durasi / Format</th>
                        <th class="p-3">Produser &amp; Tanggal</th>
                        <th class="p-3">Status &amp; Keamanan</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="arsip-program-tbody" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
            </table>
        </div>
    </div>
</section>

{{-- 9B. TAMBAH PAKET PROGRAM --}}
<section id="mod-tambah-paket" class="ecc-module hidden space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Card: Form Tambah Nama Paket -->
        <div class="lg:col-span-4 bg-[#0d2247] border border-blue-800/60 rounded-xl shadow-lg overflow-hidden">
            <div class="bg-[#081734] border-b border-blue-800/70 px-5 py-3.5 flex items-center gap-2">
                <i class="fas fa-box-archive text-amber-400"></i>
                <h3 class="text-sm font-bold text-white">Tambah Paket Program</h3>
            </div>
            <div class="p-5">
                <form id="form-package-name" onsubmit="handleCreatePackageName(event)" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1.5">Nama Paket / Kategori *</label>
                        <input type="text" id="pkg-name-input" required placeholder="Contoh: Pesona Indonesia, Dialog Maluku..." class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2.5 text-white placeholder-blue-400/70 outline-none focus:border-cyan-400">
                    </div>

                    <div>
                        <label class="block font-semibold text-blue-200 mb-1.5">Warna Penanda</label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="pkg-name-color" value="#0b3b75" class="h-9 w-14 rounded-lg bg-[#071633] border border-blue-700/70 p-1 cursor-pointer">
                            <span class="text-[11px] text-blue-300/80">Warna penanda di Daftar Paket &amp; Bukti Tayang</span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-blue-200 mb-1.5">Deskripsi Paket</label>
                        <textarea id="pkg-name-desc" rows="3" placeholder="Keterangan singkat isi paket program..." class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white placeholder-blue-400/70 outline-none focus:border-cyan-400"></textarea>
                    </div>

                    <button type="submit" id="btn-submit-pkg-name" class="w-full bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold py-2.5 rounded-lg transition-all shadow-lg flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Simpan Paket
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Card: Daftar Nama Paket Program -->
        <div class="lg:col-span-8 bg-[#0d2247] border border-blue-800/60 rounded-xl shadow-lg overflow-hidden">
            <div class="px-5 py-3.5 border-b border-blue-800/70 flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <i class="fas fa-layer-group text-red-400"></i>
                    <span>Daftar Nama Paket Program Bidang Program</span>
                </h3>
                <span id="pkg-names-count-badge" class="bg-[#081734] border border-blue-700/80 text-white text-[11px] font-bold px-3 py-1 rounded-full">0 Paket</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-b border-blue-800/70">
                        <tr>
                            <th class="p-3 w-14">No.</th>
                            <th class="p-3">Nama Paket</th>
                            <th class="p-3">Deskripsi</th>
                            <th class="p-3 text-center">Jumlah Arsip</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pkg-names-tbody" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- 10. DASHBOARD KEARSIPAN --}}
<section id="mod-kearsipan" class="ecc-module hidden space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Total Berkas Arsip</p>
            <h3 id="arch-kpi-total" class="text-3xl font-extrabold text-white mt-1">0</h3>
            <p class="text-[11px] text-cyan-300 mt-2">Dokumen, Foto &amp; Video</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Dokumen (PDF/Office)</p>
            <h3 id="arch-kpi-doc" class="text-3xl font-extrabold text-cyan-300 mt-1">0</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Naskah, Rundown &amp; QC</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Arsip Foto Produksi</p>
            <h3 id="arch-kpi-photo" class="text-3xl font-extrabold text-emerald-400 mt-1">0</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Dokumentasi BTS &amp; Studio</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Arsip Video / Master</p>
            <h3 id="arch-kpi-video" class="text-3xl font-extrabold text-amber-300 mt-1">0</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Total Ukuran: <span id="arch-kpi-size" class="text-white font-bold">0 MB</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-1"><i class="fas fa-chart-doughnut text-cyan-400 mr-2"></i>Proporsi Jenis Arsip</h3>
            <p class="text-xs text-blue-300/80 mb-4">Klasifikasi media program tersimpan</p>
            <div class="h-60 flex items-center justify-center">
                <canvas id="chart-archive-types"></canvas>
            </div>
        </div>

        <div class="lg:col-span-2 bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-folder-open text-amber-400 mr-2"></i>Repositori Arsip Program</h3>
                <div class="flex items-center gap-2">
                    <select id="arch-filter-type" onchange="renderDashboardKearsipan()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-1.5 text-xs text-white outline-none">
                        <option value="all">Semua Jenis</option>
                        <option value="dokumen">Dokumen</option>
                        <option value="foto">Foto</option>
                        <option value="video">Video</option>
                    </select>
                    <button onclick="switchEccModule('unggah')" class="bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold text-xs px-3 py-1.5 rounded-lg"><i class="fas fa-upload mr-1"></i> Unggah</button>
                </div>
            </div>
            <div id="archive-documents-list" class="space-y-3 max-h-[380px] overflow-y-auto pr-1 ecc-scroll"></div>
        </div>
    </div>
</section>

{{-- 11. UPLOAD ARSIP BARU PROGRAM (18 METADATA STANDAR PROGRAM) --}}
<section id="mod-unggah" class="ecc-module hidden space-y-6">
    <div class="space-y-5">
        <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
            <div class="tvri-navy-header px-5 py-3.5 flex flex-wrap justify-between items-center gap-2">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i class="fas fa-cloud-arrow-up text-amber-400"></i>
                        <span>Upload Arsip Audio Visual Program Baru (Penyimpanan Privat Aman)</span>
                    </h3>
                    <p class="text-[11px] mt-0.5">File disimpan di direktori penyimpanan server TVRI Maluku dan dilindungi otorisasi jabatan.</p>
                </div>
                <span class="tvri-keep-white px-2.5 py-1 rounded bg-[#e50914] text-[10px] font-bold">18 Metadata Standar Program</span>
            </div>

            <div class="p-5 bg-white">
                <form id="upload-document-form" onsubmit="handleUploadDocument(event)" class="grid grid-cols-1 md:grid-cols-12 gap-4 text-xs">
                    <div class="md:col-span-8">
                        <label class="block font-semibold text-slate-700 mb-1">Judul Program atau Kegiatan *</label>
                        <input type="text" id="doc-title" required placeholder="Contoh: Talkshow Maluku Membangun Ep. 12..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Kategori Program</label>
                        <input type="text" id="doc-category" list="doc-category-list" placeholder="Ketik atau pilih kategori program..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                        <datalist id="doc-category-list">
                            @foreach($docCategoriesList as $cat)
                                <option value="{{ $cat }}"></option>
                            @endforeach
                            @foreach($categoriesList as $cat)
                                <option value="{{ $cat }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Jenis Media *</label>
                        <select id="doc-type" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                            <option value="video">Video Program</option>
                            <option value="foto">Foto Dokumentasi</option>
                            <option value="dokumen">Dokumen Program (PDF/Word/Excel)</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Seksi Arsip *</label>
                        <select id="doc-section" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                            <option value="Arsip Program">Arsip Program</option>
                            @foreach($docCategoriesList as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Folder Penyimpanan</label>
                        <select id="doc-program-id" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]"></select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Status Arsip</label>
                        <select id="doc-status" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Arsip Final">Arsip Final</option>
                            <option value="Siap Tayang">Siap Tayang</option>
                            <option value="Sudah Tayang">Sudah Tayang</option>
                            <option value="Terbatas">Terbatas</option>
                        </select>
                    </div>

                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Peliputan / Rekam *</label>
                        <input type="date" id="doc-date" required value="{{ now()->format('Y-m-d') }}" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Produksi</label>
                        <input type="date" id="doc-production-date" value="{{ now()->format('Y-m-d') }}" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Penayangan</label>
                        <input type="date" id="doc-broadcast-date" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Nama Produser *</label>
                        <input type="text" id="doc-producer" required placeholder="Nama produser program" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Nama Kamerawan</label>
                        <input type="text" id="doc-cameraman" placeholder="Nama kamerawan" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Nama Editor Program</label>
                        <input type="text" id="doc-editor" placeholder="Nama editor" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Narasumber</label>
                        <input type="text" id="doc-source" placeholder="Nama / jabatan narasumber" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Lokasi Produksi / Studio</label>
                        <input type="text" id="doc-location" placeholder="Contoh: Kota Ambon, Maluku" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Durasi Media</label>
                        <input type="text" id="doc-duration" placeholder="04:30" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Format File</label>
                        <input type="text" id="doc-format" placeholder="MP4 / MP3 / JPG" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Kode Klasifikasi Arsip</label>
                        <input type="text" id="doc-classification-code" placeholder="Contoh: PR.02.01" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 font-mono outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Resolusi Media</label>
                        <input type="text" id="doc-resolution" placeholder="1920 × 1080" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Klasifikasi Keamanan (Perdir 3/2022)</label>
                        <select id="doc-security-class" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                            @foreach($securityClassifications as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-semibold text-slate-700 mb-1">Nasib Akhir Arsip (JRA)</label>
                        <select id="doc-final-disposition" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                            @foreach($finalDispositions as $k => $lbl)
                                <option value="{{ $k }}" {{ $k === 'permanen' ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Retensi Aktif (Thn)</label>
                        <input type="number" id="doc-retention-active" min="0" max="100" value="2" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Retensi Inaktif (Thn)</label>
                        <input type="number" id="doc-retention-inactive" min="0" max="100" value="3" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Hak Cipta / Lisensi</label>
                        <input type="text" id="doc-copyright" value="Hak Cipta LPP TVRI Stasiun Maluku" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-semibold text-slate-700 mb-1">Penanggung Jawab / Kontributor</label>
                        <input type="text" id="doc-responsible" placeholder="Otomatis mengikuti nama produser" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>

                    <div class="md:col-span-6">
                        <label class="block font-semibold text-slate-700 mb-1">Upload File Media (Video/Audio/Foto/Dokumen — Privat Server)</label>
                        <input type="file" id="doc-file" class="w-full border border-slate-300 rounded-md px-2.5 py-1.5 text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded file:border file:border-slate-300 file:bg-slate-100 file:text-slate-700 file:font-semibold file:text-xs">
                        <p class="text-[11px] text-slate-400 mt-1">Maksimal 100 MB. Disimpan terpisah di penyimpanan server TVRI Maluku.</p>
                    </div>
                    <div class="md:col-span-6">
                        <label class="block font-semibold text-slate-700 mb-1">Atau Tautan Media Eksternal (MP4/MP3/Gambar/Drive)</label>
                        <input type="url" id="doc-external-url" placeholder="https://..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>

                    <div class="md:col-span-12">
                        <label class="block font-semibold text-slate-700 mb-1">Kata Kunci (Pisahkan dengan koma)</label>
                        <input type="text" id="doc-keywords" placeholder="ambon, maluku, program, siaran" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>

                    <div class="md:col-span-12">
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Program *</label>
                        <textarea id="doc-notes" required rows="3" placeholder="Uraian lengkap isi program, episode, peristiwa, dan konteks produksi..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]"></textarea>
                    </div>

                    <div class="md:col-span-12 flex flex-wrap justify-between items-center gap-3 pt-3 border-t border-slate-200">
                        <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-[#e50914] text-xs">
                            <input type="checkbox" id="doc-restricted" class="rounded border-slate-300 text-[#e50914] focus:ring-[#e50914]">
                            <span><i class="fas fa-lock mr-1"></i> Tandai sebagai Arsip Akses Terbatas / Khusus</span>
                        </label>
                        <button type="submit" id="btn-submit-doc" class="tvri-keep-white bg-[#e50914] hover:bg-[#c20812] text-white font-bold px-5 py-2 rounded-md transition-all shadow-sm flex items-center gap-2">
                            <i class="fas fa-cloud-arrow-up"></i> Simpan Arsip Program
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0b1f3a]"><i class="fas fa-clock-rotate-left text-[#005aa9] mr-2"></i>Riwayat Unggahan Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Seluruh berkas yang diunggah langsung tersimpan di database &amp; storage Laravel.</p>
                </div>
            </div>
            <div class="p-4">
                <div id="upload-recent-list" class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1 ecc-scroll"></div>
            </div>
        </div>
    </div>
</section>

{{-- 12. METADATA BIDANG PROGRAM --}}
<section id="mod-metadata" class="ecc-module hidden space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Program Terindeks</p>
            <h3 id="ecc-meta-count" class="text-3xl font-extrabold text-white mt-1">0</h3>
            <p class="text-[11px] text-cyan-300 mt-2">Sesuai filter tahun &amp; pencarian</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Total Dokumen Terkait</p>
            <h3 id="ecc-meta-docs" class="text-3xl font-extrabold text-cyan-300 mt-1">0</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Naskah, foto, video &amp; QC</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Tahun Aktif Real-Time</p>
            <h3 id="ecc-meta-live-year" class="text-3xl font-extrabold text-emerald-400 mt-1">{{ now()->format('Y') }}</h3>
            <p class="text-[11px] text-blue-300/80 mt-2">Rentang arsip 2024–2045</p>
        </div>
        <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-4 shadow-lg">
            <p class="text-[11px] uppercase font-semibold text-blue-300">Format Indeks Data</p>
            <h3 class="text-xl font-extrabold text-white mt-2">Terintegrasi Semua Bidang</h3>
        </div>
    </div>

    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-microchip text-cyan-400 mr-2"></i>Indeks MetaData Program &amp; Talkshow TVRI Maluku</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Rekapitulasi metadata teknis produksi, kru, durasi, status QC, dan jadwal target tayang.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select id="ecc-meta-year" onchange="renderEccMetadata()" class="ecc-year-select bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400" title="Filter Tahun Real-Time (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <input type="text" id="ecc-meta-search" oninput="renderEccMetadata()" placeholder="Cari kode / judul / produser..." class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white placeholder-blue-400/70 outline-none focus:border-cyan-400 w-52">
                <button data-perm="manage_planning" onclick="openProgramModal()" class="bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2">
                    <i class="fas fa-plus"></i> Input MetaData
                </button>
                <a href="https://drive.google.com/drive/folders/1OKDJwKz34fM-ASJBpfeVx_cRXS5GTje1" target="_blank" rel="noopener noreferrer" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-3.5 py-2 rounded-lg transition-all shadow-md flex items-center gap-1.5">
                    <i class="fas fa-database"></i> MetaData
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-y border-blue-800/70">
                    <tr>
                        <th class="p-3">Kode &amp; Program</th>
                        <th class="p-3">Kategori / Format / Durasi</th>
                        <th class="p-3">Produser / Editor / Lokasi</th>
                        <th class="p-3">Tgl Produksi &amp; Tayang</th>
                        <th class="p-3">QC &amp; Progres</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ecc-metadata-tbody" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
            </table>
        </div>
    </div>
</section>

{{-- 13. BUKTI TAYANG BIDANG PROGRAM --}}
<section id="mod-bukti-tayang" class="ecc-module hidden space-y-6">
    <div class="bg-[#0d2247] border border-blue-800/60 rounded-xl p-5 shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-white"><i class="fas fa-circle-check text-emerald-400 mr-2"></i>Bukti Tayang Program &amp; Talkshow TVRI Maluku</h3>
                <p class="text-xs text-blue-300/80 mt-0.5">Verifikasi penayangan siaran MCR, jam tayang WIT, operator bertugas, dan status tayang program.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select id="ecc-bukti-package" onchange="renderEccBuktiTayang()" class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400" title="Filter Nama Paket">
                    <option value="all">Semua Paket</option>
                </select>
                <select id="ecc-bukti-year" onchange="renderEccBuktiTayang()" class="ecc-year-select bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-cyan-400" title="Filter Tahun Real-Time (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <input type="text" id="ecc-bukti-search" oninput="renderEccBuktiTayang()" placeholder="Cari program / paket / operator..." class="bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-xs text-white placeholder-blue-400/70 outline-none focus:border-cyan-400 w-52">
                <button data-perm="manage_schedule" onclick="openScheduleModal()" class="bg-emerald-500 hover:bg-emerald-400 text-[#051229] font-bold text-xs px-4 py-2 rounded-lg transition-all shadow-md flex items-center gap-2">
                    <i class="fas fa-plus"></i> Catat Bukti Tayang
                </button>
                <a href="https://drive.google.com/drive/folders/1R11zClRK82RG12eFRsO9Hv0RCKFQLHM9" target="_blank" rel="noopener noreferrer" class="bg-red-600 hover:bg-red-500 text-white font-bold text-xs px-3.5 py-2 rounded-lg transition-all shadow-md flex items-center gap-1.5">
                    <i class="fas fa-file-pdf"></i> Data Materi Digital
                </a>
                <a href="https://www.youtube.com/@pusatdatatvrimaluku" target="_blank" rel="noopener noreferrer" class="bg-red-700 hover:bg-red-600 text-white font-bold text-xs px-3.5 py-2 rounded-lg transition-all shadow-md flex items-center gap-1.5">
                    <i class="fab fa-youtube"></i> YouTube
                </a>
            </div>
        </div>

        <!-- Folder Paket Bukti Tayang (Sinkron Otomatis dari Tambah Paket) -->
        <div class="mb-5 p-3.5 rounded-xl bg-[#081734] border border-blue-800/70">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-blue-300">
                    <i class="fas fa-folder-open text-emerald-400"></i>
                    <span>Folder Paket Bukti Tayang</span>
                    <span id="bukti-folder-active-path" class="font-mono text-[10px] normal-case tracking-normal text-emerald-300 bg-[#071633] border border-blue-800/80 px-2 py-0.5 rounded">/Bukti Tayang/Semua Paket</span>
                </div>
                <div id="bukti-folder-quick-action"></div>
            </div>
            <div id="bukti-package-folders" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5"></div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#081734] text-[10px] uppercase tracking-wider text-blue-300 border-y border-blue-800/70">
                    <tr>
                        <th class="p-3">Tanggal &amp; Jam (WIT)</th>
                        <th class="p-3">Kode &amp; Program Tayang</th>
                        <th class="p-3">Saluran &amp; Slot</th>
                        <th class="p-3">Operator MCR</th>
                        <th class="p-3">Status Bukti Tayang</th>
                        <th class="p-3">Catatan MCR</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ecc-bukti-tbody" class="divide-y divide-blue-900/60 text-blue-100"></tbody>
            </table>
        </div>
    </div>
</section>

{{-- Modal: Detail & Preview Arsip Program (2-Kolom 18 Metadata Standar Seragam Berita) --}}
<div id="modal-program-doc-detail" class="hidden fixed inset-0 z-[130] bg-black/70 backdrop-blur-sm items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-5xl shadow-2xl overflow-hidden my-auto">
        <!-- Navy Header -->
        <div class="px-5 py-3.5 bg-[#0b1f3a] flex items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span id="pdet-code" class="tvri-keep-white font-mono text-[10.5px] font-bold px-2 py-0.5 rounded bg-[#e50914] text-white">PRG-2026-001</span>
                    <span id="pdet-status-badge" class="text-[10.5px] font-bold px-2 py-0.5 rounded bg-white text-[#0b1f3a]">Tersedia</span>
                </div>
                <h3 id="pdet-title" class="tvri-keep-white text-base font-bold text-white leading-snug break-words">Detail Arsip Program</h3>
            </div>
            <button type="button" onclick="closeProgramDocDetail()" class="tvri-keep-white text-white/75 hover:text-white p-1.5 text-base"><i class="fas fa-times"></i></button>
        </div>

        <!-- 2-Column Body -->
        <div class="p-5 bg-white max-h-[82vh] overflow-y-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Left Column: Media Preview + Deskripsi & Kata Kunci -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="rounded-xl overflow-hidden bg-black border border-slate-200 shadow-sm">
                        <div id="pdet-preview-box" class="bg-[#091a32] flex items-center justify-center min-h-[260px] max-h-[400px] overflow-hidden"></div>
                        <div id="pdet-ext-banner" class="hidden bg-black px-4 py-2.5 text-center border-t border-white/10"></div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-3">
                        <div>
                            <div class="font-bold text-[#0b1f3a] mb-1">Deskripsi Program</div>
                            <div id="pdet-notes" class="text-slate-600 whitespace-pre-line leading-relaxed">-</div>
                        </div>
                        <div class="pt-2 border-t border-slate-200">
                            <div class="font-bold text-[#0b1f3a] mb-1.5">Kata Kunci</div>
                            <div id="pdet-keywords" class="flex flex-wrap gap-1.5 text-[11px]"></div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: 18 Metadata Standar Arsip + Action Buttons -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="flex items-center gap-1.5 text-xs font-bold text-[#0b1f3a]">
                        <i class="fas fa-circle-info text-[#e50914]"></i>
                        <span>18 Metadata Standar Arsip</span>
                    </div>

                    <div class="border border-slate-200 rounded-lg overflow-hidden">
                        <table class="w-full text-[11.5px] border-collapse">
                            <tbody id="pdet-meta-table" class="divide-y divide-slate-200"></tbody>
                        </table>
                    </div>

                    <div id="pdet-actions" class="flex flex-wrap items-center gap-2 pt-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODALS ================= --}}

<!-- Modal: Tambah / Edit Program -->
<div id="modal-program" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl ecc-scroll">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70 sticky top-0 bg-[#0c1f40] z-10">
            <h3 id="modal-program-title" class="text-sm font-bold text-white uppercase tracking-wider">Input Data Program</h3>
            <button onclick="closeModal('modal-program')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-program" onsubmit="handleSaveProgram(event)" class="p-6 space-y-4 text-xs">
            <input type="hidden" id="prg-id">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block font-semibold text-blue-200 mb-1">Judul Program *</label>
                    <input type="text" id="prg-title" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Kategori *</label>
                    <select id="prg-category" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        @foreach($categoriesList as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Format Produksi *</label>
                    <select id="prg-format" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        @foreach($formatsList as $fmt)
                            <option value="{{ $fmt }}">{{ $fmt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Tahapan Saat Ini</label>
                    <select id="prg-stage" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        @foreach($stagesList as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Prioritas</label>
                    <select id="prg-priority" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        <option value="tinggi">Tinggi (Prioritas)</option>
                        <option value="normal" selected>Normal</option>
                        <option value="rendah">Rendah</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Produser *</label>
                    <input type="text" id="prg-producer" required value="Rizal Latuconsina" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Editor</label>
                    <input type="text" id="prg-editor" placeholder="Nadia Soumokil" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Studio / Lokasi Syuting</label>
                    <input type="text" id="prg-location" placeholder="Studio 1 TVRI Maluku" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Durasi (Menit)</label>
                        <input type="number" id="prg-duration" min="5" max="480" value="60" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Progres (%)</label>
                        <input type="number" id="prg-progress" min="0" max="100" value="15" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Tanggal Produksi</label>
                    <input type="date" id="prg-prod-date" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Target Tanggal Tayang</label>
                    <input type="date" id="prg-air-date" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Estimasi Anggaran (Rp)</label>
                    <input type="number" id="prg-budget" min="0" value="10000000" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Ketua Tim</label>
                    <input type="text" id="prg-team-lead" value="Siti Rahma Pelupessy" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Kode Klasifikasi Arsip</label>
                    <input type="text" id="prg-classification-code" placeholder="PR.01.01" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white font-mono outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Klasifikasi Keamanan (Perdir 3/2022)</label>
                    <select id="prg-security-class" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        @foreach($securityClassifications as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Retensi Aktif (Thn)</label>
                        <input type="number" id="prg-retention-active" min="0" max="100" value="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Retensi Inaktif (Thn)</label>
                        <input type="number" id="prg-retention-inactive" min="0" max="100" value="3" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Nasib Akhir Arsip (JRA)</label>
                    <select id="prg-final-disposition" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        @foreach($finalDispositions as $k => $lbl)
                            <option value="{{ $k }}" {{ $k === 'permanen' ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-blue-200 mb-1">Hak Cipta / Lisensi</label>
                    <input type="text" id="prg-copyright" value="Hak Cipta LPP TVRI Stasiun Maluku" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-blue-200 mb-1">Konsep &amp; Ringkasan Program</label>
                    <textarea id="prg-concept" rows="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-blue-200 mb-1">Kebutuhan Kru &amp; Teknis</label>
                    <textarea id="prg-crew" rows="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-blue-800/70">
                <button type="button" onclick="closeModal('modal-program')" class="px-4 py-2 rounded-lg border border-blue-700 text-blue-200 hover:bg-blue-900/50">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold">Simpan Program</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Update QC -->
<div id="modal-qc" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-lg shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider">Pemeriksaan Kualitas (QC)</h3>
            <button onclick="closeModal('modal-qc')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-qc" onsubmit="handleSaveQc(event)" class="p-6 space-y-4 text-xs">
            <input type="hidden" id="qc-prg-id">
            <p id="qc-prg-name" class="text-sm font-bold text-cyan-300"></p>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Editor Penanggung Jawab</label>
                <input type="text" id="qc-editor" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Status QC</label>
                    <select id="qc-status" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        <option value="menunggu">Menunggu QC</option>
                        <option value="revisi">Perlu Revisi</option>
                        <option value="lulus">Lulus QC (Layak Siar)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Progres Editing (%)</label>
                    <input type="number" id="qc-progress" min="0" max="100" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Catatan Pemeriksaan Teknis (Audio/Video/Grafis)</label>
                <textarea id="qc-notes" rows="3" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none" placeholder="Catat hasil pengecekan LUFS, resolusi, subtitle, dan revisi..."></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-blue-800/70">
                <button type="button" onclick="closeModal('modal-qc')" class="px-4 py-2 rounded-lg border border-blue-700 text-blue-200">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-[#051229] font-bold">Simpan Hasil QC</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit / Tambah Arsip & Bukti Tayang Program (Seragam Edit Arsip Berita) -->
<div id="modal-schedule" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-4xl shadow-2xl overflow-hidden my-auto">
        <div class="flex items-center justify-between px-5 py-3.5 bg-[#0b1f3a] border-b border-slate-200">
            <h3 id="modal-schedule-title" class="tvri-keep-white text-sm font-bold text-white flex items-center gap-2">
                <i class="fas fa-pen text-amber-400"></i>
                <span>Edit Arsip Program</span>
            </h3>
            <button type="button" onclick="closeModal('modal-schedule')" class="tvri-keep-white text-white/80 hover:text-white px-2 py-1"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-schedule" onsubmit="handleSaveSchedule(event)" class="p-5 bg-white text-xs max-h-[84vh] overflow-y-auto">
            <input type="hidden" id="sch-id">
            <input type="hidden" id="sch-start" value="19:00">
            <input type="hidden" id="sch-end" value="20:00">
            <input type="hidden" id="sch-channel" value="TVRI Maluku HD">
            <input type="hidden" id="sch-slot" value="Prime Time">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5">
                <div class="md:col-span-8">
                    <label class="block font-semibold text-slate-700 mb-1">Judul Program atau Kegiatan *</label>
                    <input type="text" id="sch-program-name" list="sch-program-options" required placeholder="Ketik judul program atau pilih dari daftar..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                    <datalist id="sch-program-options"></datalist>
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Paket Program (Sinkron Tambah Paket)</label>
                    <select id="sch-package-name-id" onchange="onSchedulePackageSelect()" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                        <option value="">-- Pilih Nama Paket (Opsional) --</option>
                    </select>
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Kategori Program / Nama Paket</label>
                    <input type="text" id="sch-category" list="doc-category-list" placeholder="Ketik atau pilih kategori / paket..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>

                <div class="md:col-span-3">
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Media *</label>
                    <select id="sch-media-type" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                        <option value="video">Video Program</option>
                        <option value="foto">Foto Dokumentasi</option>
                        <option value="dokumen">Dokumen Program</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block font-semibold text-slate-700 mb-1">Seksi Arsip *</label>
                    <select id="sch-section" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                        <option value="Arsip Program">Arsip Program</option>
                        @foreach($docCategoriesList as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block font-semibold text-slate-700 mb-1">Folder Penyimpanan</label>
                    <select id="sch-folder" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]"></select>
                </div>
                <div class="md:col-span-3">
                    <label class="block font-semibold text-slate-700 mb-1">Status Arsip</label>
                    <select id="sch-status" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                        <option value="terjadwal">Tersedia / Terjadwal</option>
                        <option value="on_air">On Air / Live</option>
                        <option value="selesai">Arsip Final / Selesai Tayang</option>
                        <option value="ditunda">Ditunda / Terbatas</option>
                    </select>
                </div>

                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Peliputan *</label>
                    <input type="date" id="sch-coverage-date" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Produksi</label>
                    <input type="date" id="sch-production-date" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Penayangan *</label>
                    <input type="date" id="sch-date" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>

                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Produser / Operator *</label>
                    <input type="text" id="sch-operator" required placeholder="Nama produser / operator" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Kamerawan</label>
                    <input type="text" id="sch-cameraman" placeholder="Nama kamerawan" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Editor Program</label>
                    <input type="text" id="sch-editor" placeholder="Nama editor" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>

                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Narasumber</label>
                    <input type="text" id="sch-source" placeholder="Nama / jabatan narasumber" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-4">
                    <label class="block font-semibold text-slate-700 mb-1">Lokasi Peliputan / Studio</label>
                    <input type="text" id="sch-location" placeholder="Contoh: Studio TVRI Maluku" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Durasi Media</label>
                    <input type="text" id="sch-duration" placeholder="00:00" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Format File</label>
                    <input type="text" id="sch-format" placeholder="MP4 / PNG" class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>

                <div class="md:col-span-6">
                    <label class="block font-semibold text-slate-700 mb-1">Ganti File Media (Opsional)</label>
                    <input type="file" id="sch-media-file" class="w-full border border-slate-300 rounded-md px-2.5 py-1.5 text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded file:border file:border-slate-300 file:bg-slate-100 file:text-slate-700 file:font-semibold file:text-xs">
                </div>
                <div class="md:col-span-6">
                    <label class="block font-semibold text-slate-700 mb-1">Tautan Media Eksternal</label>
                    <input type="url" id="sch-link" placeholder="https://..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>

                <div class="md:col-span-6">
                    <label class="block font-semibold text-slate-700 mb-1">Ganti Thumbnail (Opsional)</label>
                    <input type="file" id="sch-thumb-file" accept="image/*" class="w-full border border-slate-300 rounded-md px-2.5 py-1.5 text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded file:border file:border-slate-300 file:bg-slate-100 file:text-slate-700 file:font-semibold file:text-xs">
                </div>
                <div class="md:col-span-6">
                    <label class="block font-semibold text-slate-700 mb-1">Kata Kunci</label>
                    <input type="text" id="sch-keywords" placeholder="ambon, maluku, program..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]">
                </div>

                <div class="md:col-span-12">
                    <label class="block font-semibold text-slate-700 mb-1">Deskripsi Program *</label>
                    <textarea id="sch-notes" required rows="3" placeholder="Uraian lengkap isi program dan catatan penayangan..." class="w-full border border-slate-300 rounded-md px-3 py-2 text-slate-900 outline-none focus:border-[#005aa9]"></textarea>
                </div>

                <div class="md:col-span-12">
                    <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-[#e50914]">
                        <input type="checkbox" id="sch-restricted" class="rounded border-slate-300 text-[#e50914] focus:ring-[#e50914]">
                        <span>Arsip Akses Terbatas / Khusus</span>
                    </label>
                </div>
            </div>
            <p id="sch-current-file" class="text-[11px] text-[#005aa9] mt-2 hidden"></p>
            <div class="flex justify-end gap-2 pt-4 mt-4 border-t border-slate-200">
                <button type="button" onclick="closeModal('modal-schedule')" class="px-4 py-2 rounded-md border border-slate-300 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold">Batal</button>
                <button type="submit" id="btn-sch-save" class="tvri-keep-white px-5 py-2 rounded-md bg-[#e50914] hover:bg-[#c20812] text-white font-bold shadow-sm flex items-center gap-1.5">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Input Evaluasi -->
<div id="modal-evaluation" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-lg shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider">Input Evaluasi Program</h3>
            <button onclick="closeModal('modal-evaluation')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-evaluation" onsubmit="handleSaveEvaluation(event)" class="p-6 space-y-3.5 text-xs">
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Program *</label>
                <select id="eval-program-id" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Tanggal Evaluasi *</label>
                    <input type="date" id="eval-date" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Evaluator *</label>
                    <input type="text" id="eval-evaluator" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Skor Konten (0-100) *</label>
                    <input type="number" id="eval-content-score" required min="0" max="100" value="88" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Skor Teknis (0-100) *</label>
                    <input type="number" id="eval-tech-score" required min="0" max="100" value="86" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Estimasi Pemirsa</label>
                    <input type="number" id="eval-reach" min="0" value="35000" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Share (%)</label>
                    <input type="number" id="eval-share" step="0.1" min="0" max="100" value="12.5" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Status</label>
                    <select id="eval-status" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        <option value="selesai">Selesai</option>
                        <option value="perlu_tindak_lanjut">Tindak Lanjut</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Ringkasan Hasil Evaluasi *</label>
                <textarea id="eval-summary" required rows="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></textarea>
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Rekomendasi Perbaikan</label>
                <textarea id="eval-recommendation" rows="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-blue-800/70">
                <button type="button" onclick="closeModal('modal-evaluation')" class="px-4 py-2 rounded-lg border border-blue-700 text-blue-200">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold">Simpan Evaluasi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Upload / Edit File Sesuai Nama Paket (Sinkron ke Bukti Tayang & Arsip Program) -->
<div id="modal-upload-paket" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl ecc-scroll">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70 sticky top-0 bg-[#0c1f40] z-10">
            <div class="flex items-center gap-2.5 min-w-0">
                <span id="modal-upload-pkg-swatch" class="w-3.5 h-3.5 rounded shrink-0 bg-cyan-400"></span>
                <h3 id="modal-upload-pkg-title" class="text-sm font-bold text-white uppercase tracking-wider truncate">Upload File Paket Program</h3>
            </div>
            <button onclick="closeModal('modal-upload-paket')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-program-package" onsubmit="handleSaveProgramPackage(event)" class="p-6 space-y-4 text-xs">
            <input type="hidden" id="pkg-id">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Nama Paket Program *</label>
                    <select id="pkg-package-name-id" onchange="onUploadModalPackageChange()" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                        <option value="">-- Paket Mandiri Bidang Program --</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Program Terkait (Opsional)</label>
                    <select id="pkg-program-id" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400"></select>
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-blue-200 mb-1">Judul Tayangan / Berkas Paket *</label>
                    <input type="text" id="pkg-title" required placeholder="Contoh: Pesona Indonesia — Eksotika Banda Neira" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Kategori Program *</label>
                    <select id="pkg-category" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                        @foreach($categoriesList as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Jenis Paket *</label>
                    <select id="pkg-type" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                        @foreach($packageTypesList as $ptype)
                            <option value="{{ $ptype }}">{{ $ptype }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Episode / Seri / Edisi</label>
                    <input type="text" id="pkg-episode" placeholder="Contoh: Episode 15 / Edisi Spesial" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Durasi</label>
                        <input type="text" id="pkg-duration" placeholder="60 Menit" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                    </div>
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Status Paket</label>
                        <select id="pkg-status" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-2 text-white outline-none focus:border-cyan-400">
                            @foreach($packageStatusesList as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Unggah File Paket / Bukti Tayang (Maks. 50MB)</label>
                    <input type="file" id="pkg-file" class="w-full bg-[#071633] border border-dashed border-cyan-500/70 rounded-lg px-3 py-1.5 text-blue-200 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-red-600 file:text-white file:font-bold file:text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Atau Tautan Eksternal (Drive / YouTube)</label>
                    <input type="url" id="pkg-external-url" placeholder="https://drive.google.com/... atau https://youtube.com/..." class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Produser / Penanggung Jawab *</label>
                    <input type="text" id="pkg-producer" required value="Rizal Latuconsina" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Editor / Format Media</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" id="pkg-editor" placeholder="Editor" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-2 text-white outline-none">
                        <select id="pkg-format" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-2 text-white outline-none">
                            @foreach($packageFormatsList as $fmt)
                                <option value="{{ $fmt }}">{{ $fmt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Tanggal Produksi</label>
                    <input type="date" id="pkg-prod-date" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Tanggal Tayang (Bukti Tayang)</label>
                    <input type="date" id="pkg-broadcast-date" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                </div>

                <!-- Sinkronisasi Bukti Tayang Section -->
                <div id="pkg-sync-bukti-box" class="md:col-span-2 p-3.5 rounded-xl bg-[#081734] border border-emerald-500/30 space-y-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="pkg-sync-bukti" checked class="w-4 h-4 rounded accent-emerald-500">
                        <span class="font-bold text-emerald-300"><i class="fas fa-arrows-rotate mr-1"></i> Sinkronkan otomatis ke Bukti Tayang</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <div>
                            <label class="block text-[10px] font-semibold text-blue-300 mb-1">Jam Mulai (WIT)</label>
                            <input type="time" id="pkg-start-time" value="19:00" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-1.5 text-white outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-blue-300 mb-1">Jam Selesai (WIT)</label>
                            <input type="time" id="pkg-end-time" value="20:00" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-1.5 text-white outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-blue-300 mb-1">Slot Siaran</label>
                            <select id="pkg-slot-type" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-1.5 text-white outline-none">
                                @foreach($slotTypesList as $slot)
                                    <option value="{{ $slot }}" {{ $slot === 'Prime Time' ? 'selected' : '' }}>{{ $slot }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-blue-300 mb-1">Status Bukti Tayang</label>
                            <select id="pkg-schedule-status" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-1.5 text-white outline-none">
                                <option value="selesai" selected>Selesai Tayang</option>
                                <option value="terjadwal">Terjadwal</option>
                                <option value="on_air">On Air / Live</option>
                                <option value="ditunda">Ditunda</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[10px] font-semibold text-blue-300 mb-1">Saluran Siaran</label>
                            <input type="text" id="pkg-channel" value="TVRI Maluku HD" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-1.5 text-white outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-blue-300 mb-1">Operator MCR</label>
                            <input type="text" id="pkg-operator" value="Fajar Tuhuteru" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-1.5 text-white outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Kode Klasifikasi &amp; Keamanan</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" id="pkg-classification-code" placeholder="PR.03.01" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2.5 py-2 text-white font-mono outline-none">
                        <select id="pkg-security-class" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-2 text-white outline-none">
                            @foreach($securityClassifications as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Ret. Aktif</label>
                        <input type="number" id="pkg-retention-active" min="0" max="100" value="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-2 text-white outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Ret. Inaktif</label>
                        <input type="number" id="pkg-retention-inactive" min="0" max="100" value="3" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-2 text-white outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Nasib Akhir</label>
                        <select id="pkg-final-disposition" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-2 py-2 text-white outline-none">
                            @foreach($finalDispositions as $k => $lbl)
                                <option value="{{ $k }}" {{ $k === 'permanen' ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <input type="hidden" id="pkg-copyright" value="Hak Cipta LPP TVRI Stasiun Maluku">
                <div class="md:col-span-2">
                    <label class="block font-semibold text-blue-200 mb-1">Catatan MCR / Deskripsi Paket</label>
                    <textarea id="pkg-notes" rows="2" placeholder="Keterangan episode, catatan siaran, atau arsip..." class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-blue-800/70">
                <button type="button" onclick="closeModal('modal-upload-paket')" class="px-4 py-2 rounded-lg border border-blue-700 text-blue-200 hover:bg-blue-900/50">Batal</button>
                <button type="submit" id="btn-submit-pkg" class="px-5 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white font-bold flex items-center gap-2">
                    <i class="fas fa-cloud-arrow-up"></i> <span id="btn-submit-pkg-label">Upload &amp; Sinkronkan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Detail Paket Arsip Program -->
<div id="modal-package-detail" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl ecc-scroll">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70 sticky top-0 bg-[#0c1f40] z-10">
            <h3 id="modal-pkg-detail-title" class="text-sm font-bold text-white uppercase tracking-wider">Detail Paket Arsip Program</h3>
            <button onclick="closeModal('modal-package-detail')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <div id="modal-pkg-detail-body" class="p-6 space-y-4 text-xs text-blue-100"></div>
    </div>
</div>

<!-- Modal: Ganti Akun Jabatan (Role Switcher Login) -->
<div id="modal-switch-role" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-md shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-user-shield text-cyan-400 mr-2"></i>Login / Ganti Hak Akses Jabatan</h3>
            <button onclick="closeModal('modal-switch-role')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <p class="text-blue-200">Pilih akun jabatan pegawai TVRI Maluku (sandi standar: <code class="bg-[#071633] px-1.5 py-0.5 rounded text-cyan-300">tvri2026</code>) untuk menguji hak akses masing-masing peran:</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="fillSwitchLogin('admin')" class="text-left p-2.5 rounded-lg bg-[#071633] border border-blue-800 hover:border-cyan-400 transition-colors">
                    <div class="font-bold text-white">Super Admin</div>
                    <div class="text-[10px] text-cyan-300">user: admin</div>
                </button>
                <button type="button" onclick="fillSwitchLogin('kabid')" class="text-left p-2.5 rounded-lg bg-[#071633] border border-blue-800 hover:border-cyan-400 transition-colors">
                    <div class="font-bold text-white">Kepala Bidang Program</div>
                    <div class="text-[10px] text-cyan-300">user: kabid</div>
                </button>
                <button type="button" onclick="fillSwitchLogin('ketuatim')" class="text-left p-2.5 rounded-lg bg-[#071633] border border-blue-800 hover:border-cyan-400 transition-colors">
                    <div class="font-bold text-white">Ketua Tim Program</div>
                    <div class="text-[10px] text-cyan-300">user: ketuatim</div>
                </button>
                <button type="button" onclick="fillSwitchLogin('produser')" class="text-left p-2.5 rounded-lg bg-[#071633] border border-blue-800 hover:border-cyan-400 transition-colors">
                    <div class="font-bold text-white">Produser</div>
                    <div class="text-[10px] text-cyan-300">user: produser</div>
                </button>
                <button type="button" onclick="fillSwitchLogin('editor')" class="text-left p-2.5 rounded-lg bg-[#071633] border border-blue-800 hover:border-cyan-400 transition-colors">
                    <div class="font-bold text-white">Editor</div>
                    <div class="text-[10px] text-cyan-300">user: editor</div>
                </button>
                <button type="button" onclick="fillSwitchLogin('operator')" class="text-left p-2.5 rounded-lg bg-[#071633] border border-blue-800 hover:border-cyan-400 transition-colors">
                    <div class="font-bold text-white">Operator Penayangan</div>
                    <div class="text-[10px] text-cyan-300">user: operator</div>
                </button>
            </div>
            <form onsubmit="handleSwitchRoleLogin(event)" class="space-y-3 pt-2 border-t border-blue-800/70">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Username</label>
                    <input type="text" id="switch-username" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Kata Sandi</label>
                    <input type="password" id="switch-password" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold">Masuk dengan Jabatan Ini</button>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Dokumen / Media Program -->
<div id="modal-edit-document" class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-[#0c1f40] border border-blue-700/80 rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl ecc-scroll">
        <div class="flex items-center justify-between px-6 py-4 border-b border-blue-800/70 sticky top-0 bg-[#0c1f40] z-10">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-pen text-cyan-400 mr-2"></i>Edit Dokumen / Media Program</h3>
            <button onclick="closeModal('modal-edit-document')" class="text-blue-300 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-edit-document" onsubmit="handleUpdateDocument(event)" class="p-6 space-y-3.5 text-xs">
            <input type="hidden" id="edoc-id">
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Judul Dokumen / Media *</label>
                <input type="text" id="edoc-title" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Program Terkait</label>
                <select id="edoc-program-id" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Jenis Media *</label>
                    <select id="edoc-type" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        <option value="dokumen">Dokumen</option>
                        <option value="foto">Foto</option>
                        <option value="video">Video</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-blue-200 mb-1">Kategori *</label>
                    <select id="edoc-category" required class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
                        @foreach($docCategoriesList as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Tautan Eksternal (Opsional)</label>
                <input type="url" id="edoc-url" placeholder="https://..." class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Ganti File (Opsional, kosongkan jika tidak diubah)</label>
                <input type="file" id="edoc-file" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none">
            </div>
            <div>
                <label class="block font-semibold text-blue-200 mb-1">Catatan</label>
                <textarea id="edoc-notes" rows="2" class="w-full bg-[#071633] border border-blue-700/70 rounded-lg px-3 py-2 text-white outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-blue-800/70">
                <button type="button" onclick="closeModal('modal-edit-document')" class="px-4 py-2 rounded-lg border border-blue-700 text-blue-200">Batal</button>
                <button type="submit" id="btn-edoc-save" class="px-5 py-2 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
