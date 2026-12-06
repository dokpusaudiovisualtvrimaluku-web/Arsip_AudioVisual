{{-- ================= 1. DASHBOARD UTAMA KMB (11 INDIKATOR) ================= --}}
<section id="kmb-mod-dashboard" class="kmb-module">
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 kmb-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Arsip Video KMB</div>
                        <div id="kpi-kmb-video" class="fs-3 fw-bold text-navy mt-1">0</div>
                        <small class="text-muted">Produksi &amp; konten digital</small>
                    </div>
                    <div class="kpi-icon bg-navy-subtle text-navy"><i class="fas fa-film"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 kmb-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Arsip Audio</div>
                        <div id="kpi-kmb-audio" class="fs-3 fw-bold text-primary mt-1">0</div>
                        <small class="text-muted">Podcast, jingle &amp; suara</small>
                    </div>
                    <div class="kpi-icon bg-primary-subtle text-primary"><i class="fas fa-microphone-lines"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 kmb-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Foto Dokumentasi</div>
                        <div id="kpi-kmb-foto" class="fs-3 fw-bold text-success mt-1">0</div>
                        <small class="text-muted">Foto kegiatan &amp; BTS KMB</small>
                    </div>
                    <div class="kpi-icon bg-success-subtle text-success"><i class="fas fa-camera"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 kmb-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Dokumen Digital</div>
                        <div id="kpi-kmb-dokumen" class="fs-3 fw-bold text-warning mt-1">0</div>
                        <small class="text-muted">Storyboard, naskah &amp; PDF</small>
                    </div>
                    <div class="kpi-icon bg-warning-subtle text-warning"><i class="fas fa-file-lines"></i></div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Produksi KMB</div>
                        <div id="kpi-kmb-produksi" class="fs-4 fw-bold text-navy">0</div>
                    </div>
                    <span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="fas fa-clapperboard me-1"></i> Koleksi Aktif</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Arsip Baru Ditambahkan (7 Hari)</div>
                        <div id="kpi-kmb-recent" class="fs-4 fw-bold text-primary">0</div>
                    </div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-2"><i class="fas fa-sparkles me-1"></i> Baru</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-dark">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Kapasitas Penyimpanan</div>
                        <div id="kpi-kmb-storage" class="fs-4 fw-bold text-navy">0 MB</div>
                    </div>
                    <span class="badge bg-dark-subtle text-dark px-3 py-2"><i class="fas fa-hard-drive me-1"></i> Private Vault</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-chart-area text-danger me-2"></i>Grafik Pertumbuhan Arsip KMB</h6>
                        <small class="text-muted">Akumulasi aset audiovisual Bidang Unit Kerja KMB</small>
                    </div>
                    <span id="kmb-chart-growth-range" class="badge text-bg-light border">Database Live</span>
                </div>
                <div class="card-body" style="height:260px;">
                    <canvas id="kmb-chart-growth"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-chart-pie text-primary me-2"></i>Statistik Kegiatan &amp; Produksi KMB</h6>
                    <small class="text-muted">Sebaran koleksi per jenis kegiatan</small>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="height:260px;">
                    <canvas id="kmb-chart-activities"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Statistik Kontribusi Tim Produksi & Aktivitas Pengarsipan Terbaru -->
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-people-group text-danger me-2"></i>Statistik Kontribusi Tim Produksi</h6>
                    <small class="text-muted">Jumlah karya terarsip berdasarkan tim produksi KMB</small>
                </div>
                <div class="card-body" style="height:270px;">
                    <canvas id="kmb-chart-teams"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-clock-rotate-left text-primary me-2"></i>Aktivitas Pengarsipan Terbaru</h6>
                        <small class="text-muted">Riwayat pengelolaan arsip Bidang Unit Kerja KMB</small>
                    </div>
                    <button onclick="switchKmbModule('upload')" data-kmb-perm="upload_archive" class="btn btn-sm btn-tvri-red"><i class="fas fa-cloud-arrow-up me-1"></i> Upload Baru</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height:270px;">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pengguna / Jabatan</th>
                                    <th>Aksi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="kmb-dashboard-logs"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2-9. KOLEKSI KMB ================= --}}
<section id="kmb-mod-collection" class="kmb-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 id="kmb-collection-title" class="mb-0 fw-bold text-navy">Koleksi Arsip KMB</h5>
                <small id="kmb-collection-subtitle" class="text-muted">Klik kartu arsip untuk memutar video/audio HTML5 dan melihat metadata lengkap.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <input type="text" id="kmb-collection-search" oninput="renderKmbCollection()" class="form-control form-control-sm" style="width:220px;" placeholder="Filter judul / nomor / tim...">
                <button onclick="openUploadFromKmbCollection()" data-kmb-perm="upload_archive" class="btn btn-sm btn-tvri-navy"><i class="fas fa-plus me-1"></i> Upload Arsip</button>
            </div>
        </div>
        <div class="card-body">
            <div id="kmb-collection-folder-bar" class="d-none mb-3 px-3 py-2 rounded-3 bg-light border d-flex flex-wrap align-items-center gap-2 small"></div>
            <div id="kmb-collection-grid" class="row g-3"></div>
        </div>
    </div>
</section>

{{-- ================= 10. KATEGORI ARSIP KMB ================= --}}
<section id="kmb-mod-kategori" class="kmb-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-kmb-perm="manage_categories">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-tags me-2 text-warning"></i>Tambah Kategori Arsip KMB</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateKmbCategory(event)" class="vstack gap-3 small">
                        <div>
                            <label class="form-label fw-semibold">Nama Kategori *</label>
                            <input type="text" id="kcat-name" required class="form-control form-control-sm" placeholder="Contoh: Konten TikTok & Edukasi">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Warna Penanda</label>
                            <input type="color" id="kcat-color" value="#0b1f3a" class="form-control form-control-color form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea id="kcat-desc" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Simpan Kategori</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-layer-group text-danger me-2"></i>Pengelompokan Koleksi Arsip KMB</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center">Jumlah Arsip</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kmb-categories-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 11. FOLDER EXPLORER KMB ================= --}}
<section id="kmb-mod-folder" class="kmb-module d-none">
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-folder-tree me-2 text-warning"></i>Folder Explorer KMB</h6>
                </div>
                <div id="kmb-folder-tree" class="list-group list-group-flush small"></div>
            </div>
            <div class="card border-0 shadow-sm" data-kmb-perm="manage_folders">
                <div class="card-header bg-white border-bottom py-2">
                    <h6 class="mb-0 fw-bold text-navy small"><i class="fas fa-folder-plus text-danger me-1"></i> Buat Folder KMB Baru</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateKmbFolder(event)" class="vstack gap-2 small">
                        <input type="text" id="kfol-name" required class="form-control form-control-sm" placeholder="Nama folder arsip KMB...">
                        <input type="text" id="kfol-desc" class="form-control form-control-sm" placeholder="Deskripsi singkat">
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Buat Folder</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 id="kmb-folder-title" class="mb-0 fw-bold text-navy"><i class="fas fa-folder-open text-warning me-2"></i>Semua Folder Arsip KMB</h6>
                        <small id="kmb-folder-path" class="text-muted font-monospace">/kmb/{{ now()->format('Y') }}</small>
                    </div>
                    <span id="kmb-folder-count" class="badge text-bg-primary">0 berkas</span>
                </div>
                <div class="card-body">
                    <div id="kmb-folder-grid" class="row g-3"></div>
                </div>
            </div>
        </div>
    </div>
</section>
