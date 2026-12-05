{{-- ================= 1. DASHBOARD UTAMA PROMO (13 INDIKATOR) ================= --}}
<section id="promo-mod-dashboard" class="promo-module">
    <!-- 8 KPI Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 promo-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:10.5px;">Total Arsip Video Promo</div>
                        <div id="kpi-prm-video" class="fs-3 fw-bold text-navy mt-1">0</div>
                        <small class="text-muted">Trailer, bumper &amp; ILM</small>
                    </div>
                    <div class="kpi-icon bg-navy-subtle text-navy"><i class="fas fa-film"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 promo-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:10.5px;">Total Arsip Audio Promo</div>
                        <div id="kpi-prm-audio" class="fs-3 fw-bold text-primary mt-1">0</div>
                        <small class="text-muted">Spot iklan &amp; jingle</small>
                    </div>
                    <div class="kpi-icon bg-primary-subtle text-primary"><i class="fas fa-volume-high"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 promo-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:10.5px;">Total Foto &amp; Dokumentasi</div>
                        <div id="kpi-prm-foto" class="fs-3 fw-bold text-success mt-1">0</div>
                        <small class="text-muted">Event &amp; roadshow promo</small>
                    </div>
                    <div class="kpi-icon bg-success-subtle text-success"><i class="fas fa-camera"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 promo-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:10.5px;">Total Desain Grafis &amp; Poster</div>
                        <div id="kpi-prm-desain" class="fs-3 fw-bold text-danger mt-1">0</div>
                        <small class="text-muted">Poster, banner &amp; flyer</small>
                    </div>
                    <div class="kpi-icon bg-danger-subtle text-danger"><i class="fas fa-palette"></i></div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body py-3">
                    <div class="text-uppercase text-muted fw-bold" style="font-size:10px;">Total Produksi Materi Promosi</div>
                    <div id="kpi-prm-produksi" class="fs-4 fw-bold text-navy mt-1">0</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body py-3">
                    <div class="text-uppercase text-muted fw-bold" style="font-size:10px;">Total Kampanye Promosi</div>
                    <div id="kpi-prm-kampanye" class="fs-4 fw-bold text-primary mt-1">0</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body py-3">
                    <div class="text-uppercase text-muted fw-bold" style="font-size:10px;">Arsip Baru Ditambahkan (7 Hari)</div>
                    <div id="kpi-prm-recent" class="fs-4 fw-bold text-success mt-1">0</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-dark">
                <div class="card-body py-3">
                    <div class="text-uppercase text-muted fw-bold" style="font-size:10px;">Total Kapasitas Penyimpanan</div>
                    <div id="kpi-prm-storage" class="fs-4 fw-bold text-navy mt-1">0 MB</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1: Pertumbuhan Arsip & Statistik Materi Promosi -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-chart-area text-danger me-2"></i>Grafik Pertumbuhan Arsip Promo</h6>
                        <small class="text-muted">Akumulasi aset materi promosi TVRI Maluku</small>
                    </div>
                    <span id="prm-chart-growth-range" class="badge text-bg-light border">Database Live</span>
                </div>
                <div class="card-body" style="height:245px;"><canvas id="prm-chart-growth"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-chart-pie text-primary me-2"></i>Statistik Materi Promosi</h6>
                    <small class="text-muted">Komposisi berdasarkan jenis koleksi promo</small>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="height:245px;"><canvas id="prm-chart-materials"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2: Kontribusi Tim Kreatif & Distribusi Publikasi Promosi -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-people-group text-danger me-2"></i>Statistik Kontribusi Tim Kreatif</h6>
                    <small class="text-muted">Produksi materi promosi per tim kreatif</small>
                </div>
                <div class="card-body" style="height:230px;"><canvas id="prm-chart-teams"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-share-nodes text-primary me-2"></i>Statistik Distribusi &amp; Publikasi Promosi</h6>
                    <small class="text-muted">Sebaran kanal tayang &amp; publikasi promosi TVRI Maluku</small>
                </div>
                <div class="card-body" style="height:230px;"><canvas id="prm-chart-distribution"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Pengarsipan Terbaru -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-clock-rotate-left text-danger me-2"></i>Aktivitas Pengarsipan Terbaru</h6>
                <small class="text-muted">Riwayat pengelolaan materi promosi Bidang Promo TVRI Maluku</small>
            </div>
            <button onclick="switchPromoModule('upload')" data-promo-perm="upload_archive" class="btn btn-sm btn-tvri-red"><i class="fas fa-cloud-arrow-up me-1"></i> Upload Materi Promo</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height:240px;">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light sticky-top">
                        <tr><th>Waktu</th><th>Pengguna / Jabatan</th><th>Aksi</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody id="prm-dashboard-logs"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2-8. KOLEKSI PROMO ================= --}}
<section id="promo-mod-collection" class="promo-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 id="prm-collection-title" class="mb-0 fw-bold text-navy">Koleksi Arsip Promo</h5>
                <small id="prm-collection-subtitle" class="text-muted">Klik kartu materi untuk memutar video/audio HTML5 atau pratinjau desain grafis.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <input type="text" id="prm-collection-search" oninput="renderPromoCollection()" class="form-control form-control-sm" style="width:220px;" placeholder="Filter judul / kampanye / kode...">
                <button onclick="openUploadFromPromoCollection()" data-promo-perm="upload_archive" class="btn btn-sm btn-tvri-navy"><i class="fas fa-plus me-1"></i> Upload Materi</button>
            </div>
        </div>
        <div class="card-body">
            <div id="prm-collection-folder-bar" class="d-none mb-3 px-3 py-2 rounded-3 bg-light border d-flex flex-wrap align-items-center gap-2 small"></div>
            <div id="prm-collection-grid" class="row g-3"></div>
        </div>
    </div>
</section>

{{-- ================= 9. KATEGORI PROMO ================= --}}
<section id="promo-mod-kategori" class="promo-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-promo-perm="manage_categories">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-tags me-2 text-warning"></i>Tambah Kategori Promo</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreatePromoCategory(event)" class="vstack gap-3 small">
                        <div>
                            <label class="form-label fw-semibold">Nama Kategori *</label>
                            <input type="text" id="pcat-name" required class="form-control form-control-sm" placeholder="Contoh: Promo Program Ramadhan">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Warna Penanda</label>
                            <input type="color" id="pcat-color" value="#e50914" class="form-control form-control-color form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea id="pcat-desc" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Simpan Kategori</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-layer-group text-danger me-2"></i>Pengelompokan Materi Promosi TVRI Maluku</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr><th>Kategori</th><th>Deskripsi</th><th class="text-center">Jumlah Arsip</th><th class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody id="prm-categories-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 10. FOLDER EXPLORER PROMO ================= --}}
<section id="promo-mod-folder" class="promo-module d-none">
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-folder-tree me-2 text-warning"></i>Folder Explorer Bidang Promo</h6>
                </div>
                <div id="prm-folder-tree" class="list-group list-group-flush small"></div>
            </div>
            <div class="card border-0 shadow-sm" data-promo-perm="manage_folders">
                <div class="card-header bg-white border-bottom py-2">
                    <h6 class="mb-0 fw-bold text-navy small"><i class="fas fa-folder-plus text-danger me-1"></i> Buat Folder Promo Baru</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreatePromoFolder(event)" class="vstack gap-2 small">
                        <input type="text" id="pfol-name" required class="form-control form-control-sm" placeholder="Nama folder arsip promo...">
                        <input type="text" id="pfol-desc" class="form-control form-control-sm" placeholder="Deskripsi singkat">
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Buat Folder</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 id="prm-folder-title" class="mb-0 fw-bold text-navy"><i class="fas fa-folder-open text-warning me-2"></i>Semua Folder Arsip Promo</h6>
                        <small id="prm-folder-path" class="text-muted font-monospace">/promo/{{ now()->format('Y') }}</small>
                    </div>
                    <span id="prm-folder-count" class="badge text-bg-primary">0 berkas</span>
                </div>
                <div class="card-body">
                    <div id="prm-folder-grid" class="row g-3"></div>
                </div>
            </div>
        </div>
    </div>
</section>
