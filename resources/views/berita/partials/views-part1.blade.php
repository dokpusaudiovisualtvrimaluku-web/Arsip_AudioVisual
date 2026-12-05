{{-- ================= 1. DASHBOARD UTAMA (11 INDIKATOR) ================= --}}
<section id="news-mod-dashboard" class="news-module">
    <!-- KPI Cards Row (7 Metric Cards) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 news-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold small" style="font-size:11px;">Total Arsip Video Berita</div>
                        <div id="kpi-news-video" class="fs-3 fw-bold text-navy mt-1">0</div>
                        <small class="text-muted">Koleksi video peliputan</small>
                    </div>
                    <div class="kpi-icon bg-navy-subtle text-navy"><i class="fas fa-film"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 news-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold small" style="font-size:11px;">Total Arsip Audio</div>
                        <div id="kpi-news-audio" class="fs-3 fw-bold text-primary mt-1">0</div>
                        <small class="text-muted">Wawancara &amp; soundbite</small>
                    </div>
                    <div class="kpi-icon bg-primary-subtle text-primary"><i class="fas fa-microphone-lines"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 news-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold small" style="font-size:11px;">Total Foto Jurnalistik</div>
                        <div id="kpi-news-foto" class="fs-3 fw-bold text-success mt-1">0</div>
                        <small class="text-muted">Dokumentasi foto liputan</small>
                    </div>
                    <div class="kpi-icon bg-success-subtle text-success"><i class="fas fa-camera"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100 news-kpi-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold small" style="font-size:11px;">Total Dokumen Berita</div>
                        <div id="kpi-news-dokumen" class="fs-3 fw-bold text-warning mt-1">0</div>
                        <small class="text-muted">Naskah, rundown &amp; PDF</small>
                    </div>
                    <div class="kpi-icon bg-warning-subtle text-warning"><i class="fas fa-file-lines"></i></div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Hasil Peliputan</div>
                        <div id="kpi-news-peliputan" class="fs-4 fw-bold text-navy">0</div>
                    </div>
                    <span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="fas fa-newspaper me-1"></i> Terindeks</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Arsip Baru Ditambahkan (7 Hari)</div>
                        <div id="kpi-news-recent" class="fs-4 fw-bold text-primary">0</div>
                    </div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-2"><i class="fas fa-sparkles me-1"></i> Terbaru</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-dark">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="text-uppercase text-muted fw-bold" style="font-size:11px;">Total Kapasitas Penyimpanan</div>
                        <div id="kpi-news-storage" class="fs-4 fw-bold text-navy">0 MB</div>
                    </div>
                    <span class="badge bg-dark-subtle text-dark px-3 py-2"><i class="fas fa-hard-drive me-1"></i> Private Storage</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row: Grafik Pertumbuhan Arsip & Statistik Produksi Berita -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-chart-area text-danger me-2"></i>Grafik Pertumbuhan Arsip</h6>
                        <small class="text-muted">Akumulasi penambahan arsip audio visual redaksi</small>
                    </div>
                    <span id="news-chart-growth-range" class="badge text-bg-light border">Database Real-time</span>
                </div>
                <div class="card-body" style="height:260px;">
                    <canvas id="news-chart-growth"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-chart-pie text-primary me-2"></i>Statistik Produksi Berita</h6>
                    <small class="text-muted">Distribusi berdasarkan jenis liputan</small>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="height:260px;">
                    <canvas id="news-chart-production"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Statistik Kontribusi Reporter -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-user-pen text-danger me-2"></i>Statistik Kontribusi Reporter</h6>
                        <small class="text-muted">Jumlah liputan terarsip per reporter</small>
                    </div>
                    <button onclick="switchNewsModule('upload')" data-news-perm="upload_archive" class="btn btn-sm btn-tvri-red"><i class="fas fa-cloud-arrow-up me-1"></i> Upload Baru</button>
                </div>
                <div class="card-body" style="height:270px;">
                    <canvas id="news-chart-reporters"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2-9. KOLEKSI ARSIP (VIDEO, AUDIO, FOTO, BERITA, LIVE REPORT, KONPERS, WAWANCARA, INVESTIGASI) ================= --}}
<section id="news-mod-collection" class="news-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 id="collection-title" class="mb-0 fw-bold text-navy">Koleksi Arsip Berita</h5>
                <small id="collection-subtitle" class="text-muted">Klik arsip untuk memutar video/audio HTML5 dan melihat 18 metadata lengkap.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <input type="text" id="collection-quick-search" oninput="renderActiveCollection()" class="form-control form-control-sm" style="width:220px;" placeholder="Filter judul / nomor / reporter...">
                <button onclick="openUploadFromNewsCollection()" data-news-perm="upload_archive" class="btn btn-sm btn-tvri-navy"><i class="fas fa-plus me-1"></i> Upload Arsip</button>
            </div>
        </div>
        <div class="card-body">
            <!-- Restricted Access Banner for Investigasi -->
            <div id="restricted-denied-box" class="alert alert-danger d-none align-items-center gap-3 mb-0" role="alert">
                <i class="fas fa-shield-halved fs-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Akses Terbatas — Arsip Investigasi Dilindungi</h6>
                    <p class="mb-0 small">Jabatan Anda saat ini tidak memiliki otorisasi untuk membuka arsip investigasi. Hanya <strong>Super Admin</strong>, <strong>Kepala Unit Kerja Berita</strong>, <strong>Admin Redaksi</strong>, dan <strong>Admin Arsip</strong> yang diizinkan mengakses koleksi ini.</p>
                </div>
            </div>

            <!-- Ringkasan Jumlah & Nama Paket + Urutan Judul Berita -->
            <div id="collection-paket-summary" class="d-none mb-3 px-3 py-2 rounded-3 bg-light border d-flex flex-wrap align-items-center justify-content-between gap-2 small"></div>

            <div id="collection-grid" class="row g-3"></div>
        </div>
    </div>
</section>

{{-- ================= 10. TAMBAH PAKET / KATEGORI BERITA ================= --}}
<section id="news-mod-kategori" class="news-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-news-perm="manage_categories">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-box-archive me-2 text-warning"></i>Tambah Paket Berita</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateCategory(event)" class="vstack gap-3 small">
                        <div>
                            <label class="form-label fw-semibold">Nama Paket / Kategori *</label>
                            <input type="text" id="cat-name" required class="form-control form-control-sm" placeholder="Contoh: Inspirasi Indonesia, Maluku Hari Ini...">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Warna Penanda</label>
                            <input type="color" id="cat-color" value="#0b3b75" class="form-control form-control-color form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Deskripsi Paket</label>
                            <textarea id="cat-desc" rows="2" class="form-control form-control-sm" placeholder="Keterangan singkat isi paket berita..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold"><i class="fas fa-save me-1"></i> Simpan Paket</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-layer-group text-danger me-2"></i>Daftar Nama Paket Berita Unit Kerja Berita</h6>
                    <span id="news-paket-total-badge" class="badge bg-navy">0 Paket</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Paket</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center">Jumlah Arsip</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="news-categories-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 11. FOLDER PAKET EXPLORER ================= --}}
<section id="news-mod-folder" class="news-module d-none">
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-navy text-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-folder-tree me-2 text-warning"></i>Struktur Folder Paket</h6>
                </div>
                <div id="news-folder-tree" class="list-group list-group-flush small"></div>
            </div>

            <div class="card border-0 shadow-sm" data-news-perm="manage_folders">
                <div class="card-header bg-white border-bottom py-2">
                    <h6 class="mb-0 fw-bold text-navy small"><i class="fas fa-folder-plus text-danger me-1"></i> Buat Folder Paket Baru</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateFolder(event)" class="vstack gap-2 small">
                        <input type="text" id="folder-name" required class="form-control form-control-sm" placeholder="Contoh: Paket Inspirasi Indonesia">
                        <input type="text" id="folder-desc" class="form-control form-control-sm" placeholder="Deskripsi singkat folder paket">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="folder-restricted">
                            <label class="form-check-label" for="folder-restricted">Folder Akses Terbatas</label>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Buat Folder</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 id="folder-active-title" class="mb-0 fw-bold text-navy"><i class="fas fa-folder-open text-warning me-2"></i>Semua Folder Paket</h6>
                        <small id="folder-active-path" class="text-muted font-monospace">/{{ now()->format('Y') }}</small>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <input type="text" id="folder-quick-search" oninput="renderFolderExplorer()" class="form-control form-control-sm" style="width:185px;" placeholder="Cari judul / nomor file...">
                        <span id="folder-items-count" class="badge text-bg-primary">0 berkas</span>
                        <button type="button" id="folder-upload-btn" onclick="uploadToActiveFolder()" data-news-perm="upload_archive" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-cloud-arrow-up me-1"></i> Upload ke Folder</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="folder-archives-list" class="row g-3"></div>
                </div>
            </div>
        </div>
    </div>
</section>
