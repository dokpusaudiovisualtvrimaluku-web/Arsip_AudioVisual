{{-- ================= 12. PENCARIAN ARSIP BERDASARKAN METADATA ================= --}}
<section id="news-mod-pencarian" class="news-module d-none">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-navy text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="fas fa-magnifying-glass me-2 text-warning"></i>Pencarian Arsip Lanjutan Berdasarkan Metadata</h6>
        </div>
        <div class="card-body">
            <div class="row g-2 small">
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1">Kata Kunci / Nomor / Judul / Narasumber</label>
                    <input type="text" id="search-meta-q" oninput="renderMetadataSearch()" class="form-control form-control-sm" placeholder="Cari nomor arsip, judul, kata kunci, lokasi...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Jenis Media</label>
                    <select id="search-meta-media" onchange="renderMetadataSearch()" class="form-select form-select-sm">
                        <option value="all">Semua Media</option>
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Kategori Berita</label>
                    <select id="search-meta-category" onchange="renderMetadataSearch()" class="form-select form-select-sm"></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Reporter / Kru</label>
                    <input type="text" id="search-meta-crew" oninput="renderMetadataSearch()" class="form-control form-control-sm" placeholder="Nama reporter/editor">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Status Arsip</label>
                    <select id="search-meta-status" onchange="renderMetadataSearch()" class="form-select form-select-sm">
                        <option value="all">Semua Status</option>
                        @foreach($statusesList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-navy small">Hasil Pencarian Metadata</span>
            <span id="search-result-count" class="badge text-bg-dark">0 arsip</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip &amp; Judul</th>
                            <th>Media / Seksi</th>
                            <th>Peliputan &amp; Tayang</th>
                            <th>Reporter / Kamerawan / Editor</th>
                            <th>Lokasi &amp; Narasumber</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="search-results-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 13. UPLOAD ARSIP BARU (18 METADATA + PRIVATE STORAGE) ================= --}}
<section id="news-mod-upload" class="news-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-navy text-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold"><i class="fas fa-cloud-arrow-up me-2 text-warning"></i>Upload Arsip Audio Visual Baru (Penyimpanan Privat Aman)</h6>
                <small class="text-white-50">File disimpan di direktori privat server di luar folder publik dan dilindungi otorisasi jabatan.</small>
            </div>
            <span class="badge bg-danger">18 Metadata Standar Redaksi</span>
        </div>
        <div class="card-body">
            <form id="form-news-upload" onsubmit="handleUploadNewsArchive(event)" class="row g-3 small">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Judul Berita atau Kegiatan *</label>
                    <input type="text" id="up-title" required class="form-control form-control-sm" placeholder="Contoh: Liputan Khusus Peresmian Jembatan Merah Putih...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori Berita</label>
                    <input type="text" id="up-category" list="up-category-list" class="form-control form-control-sm" placeholder="Ketik atau pilih kategori berita...">
                    <datalist id="up-category-list"></datalist>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jenis Media *</label>
                    <select id="up-media-type" required class="form-select form-select-sm">
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Seksi Arsip *</label>
                    <select id="up-section" required class="form-select form-select-sm">
                        @foreach($sectionsList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Folder Penyimpanan</label>
                    <select id="up-folder" class="form-select form-select-sm"></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status Arsip</label>
                    <select id="up-status" class="form-select form-select-sm">
                        @foreach($statusesList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Peliputan *</label>
                    <input type="date" id="up-coverage-date" required class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Produksi</label>
                    <input type="date" id="up-production-date" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Penayangan</label>
                    <input type="date" id="up-broadcast-date" class="form-control form-control-sm">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nama Reporter *</label>
                    <input type="text" id="up-reporter" required class="form-control form-control-sm" placeholder="Nama reporter liputan">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nama Kamerawan</label>
                    <input type="text" id="up-cameraman" class="form-control form-control-sm" placeholder="Nama kamerawan">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nama Editor Berita</label>
                    <input type="text" id="up-editor" class="form-control form-control-sm" placeholder="Nama editor">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Narasumber</label>
                    <input type="text" id="up-source" class="form-control form-control-sm" placeholder="Nama / jabatan narasumber">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Lokasi Peliputan</label>
                    <input type="text" id="up-location" class="form-control form-control-sm" placeholder="Contoh: Kota Ambon, Maluku">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Durasi Media</label>
                    <input type="text" id="up-duration" class="form-control form-control-sm" placeholder="04:30">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Format File</label>
                    <input type="text" id="up-format" class="form-control form-control-sm" placeholder="MP4 / MP3 / JPG">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Kode Klasifikasi Arsip</label>
                    <input type="text" id="up-classification-code" class="form-control form-control-sm font-monospace" placeholder="Contoh: BR.01.01">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Resolusi Media</label>
                    <input type="text" id="up-resolution" class="form-control form-control-sm" placeholder="1920 × 1080">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Klasifikasi Keamanan (Perdir 3/2022)</label>
                    <select id="up-security-class" class="form-select form-select-sm">
                        @foreach($securityClassifications as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Nasib Akhir Arsip (JRA)</label>
                    <select id="up-final-disposition" class="form-select form-select-sm">
                        @foreach($finalDispositions as $k => $lbl)
                            <option value="{{ $k }}" {{ $k === 'permanen' ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Retensi Aktif (Thn)</label>
                    <input type="number" id="up-retention-active" min="0" max="100" value="2" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Retensi Inaktif (Thn)</label>
                    <input type="number" id="up-retention-inactive" min="0" max="100" value="3" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hak Cipta / Lisensi</label>
                    <input type="text" id="up-copyright" class="form-control form-control-sm" value="Hak Cipta LPP TVRI Stasiun Maluku">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Penanggung Jawab / Kontributor</label>
                    <input type="text" id="up-responsible" class="form-control form-control-sm" placeholder="Otomatis mengikuti nama reporter">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Upload File Media (Video/Audio/Foto/Dokumen — Privat Server)</label>
                    <input type="file" id="up-media-file" class="form-control form-control-sm">
                    <div class="form-text">Maksimal 100 MB. Disimpan terpisah dari direktori publik.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Atau Tautan Media Eksternal (MP4/MP3/Gambar/Drive)</label>
                    <input type="url" id="up-external-url" class="form-control form-control-sm" placeholder="https://...">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Kata Kunci (Pisahkan dengan koma)</label>
                    <input type="text" id="up-keywords" class="form-control form-control-sm" placeholder="ambon, maluku, berita, liputan">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Berita *</label>
                    <textarea id="up-description" required rows="3" class="form-control form-control-sm" placeholder="Uraian lengkap isi liputan, peristiwa, dan konteks berita..."></textarea>
                </div>

                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center pt-2 border-top">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="up-restricted">
                        <label class="form-check-label fw-semibold text-danger" for="up-restricted">
                            <i class="fas fa-lock me-1"></i> Tandai sebagai Arsip Akses Terbatas / Investigasi
                        </label>
                    </div>
                    <button type="submit" id="btn-news-upload-submit" class="btn btn-tvri-red fw-bold px-4">
                        <i class="fas fa-cloud-arrow-up me-1"></i> Simpan Arsip Berita
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ================= 14. PEMINJAMAN ARSIP ================= --}}
<section id="news-mod-peminjaman" class="news-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-news-perm="manage_loans">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-hand-holding me-2 text-warning"></i>Catat Peminjaman Arsip</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateLoan(event)" class="vstack gap-2.5 small">
                        <div>
                            <label class="form-label fw-semibold mb-1">Pilih Arsip *</label>
                            <select id="loan-archive-id" required class="form-select form-select-sm"></select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Nama Peminjam *</label>
                            <input type="text" id="loan-borrower" required class="form-control form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Unit / Bidang *</label>
                            <input type="text" id="loan-unit" required class="form-control form-control-sm" placeholder="Contoh: Redaksi / Program / KMB">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Kontak Peminjam</label>
                            <input type="text" id="loan-contact" class="form-control form-control-sm" placeholder="No. HP / Ekstensi">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold mb-1">Tgl Pinjam *</label>
                                <input type="date" id="loan-date" required class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold mb-1">Batas Kembali *</label>
                                <input type="date" id="loan-due" required class="form-control form-control-sm">
                            </div>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Keperluan Peminjaman *</label>
                            <textarea id="loan-purpose" required rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold mt-1">Simpan Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-clipboard-list text-danger me-2"></i>Daftar Peminjaman Arsip Aktif &amp; Riwayat</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode &amp; Arsip</th>
                                    <th>Peminjam &amp; Unit</th>
                                    <th>Tgl Pinjam / Batas</th>
                                    <th>Keperluan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="news-loans-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 15. PENGEMBALIAN ARSIP ================= --}}
<section id="news-mod-pengembalian" class="news-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-rotate-left text-success me-2"></i>Pencatatan Pengembalian Arsip Berita</h6>
            <small class="text-muted">Proses pengembalian arsip yang sedang dipinjam dan verifikasi kondisi berkas.</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjam</th>
                            <th>Arsip Berita</th>
                            <th>Peminjam</th>
                            <th>Batas Kembali</th>
                            <th>Tgl Dikembalikan &amp; Kondisi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="news-returns-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 16. LAPORAN ARSIP & BACKUP ================= --}}
<section id="news-mod-laporan" class="news-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-file-pdf text-danger me-2"></i>Rekap Laporan Arsip &amp; Backup Keamanan</h6>
                <small class="text-muted">Cetak laporan resmi PDF Unit Kerja Berita atau unduh backup metadata database.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="openNewsPdfReport()" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-print me-1"></i> Cetak / Ekspor PDF</button>
                <a href="{{ route('berita.backup.export') }}" data-news-perm="backup_data" class="btn btn-sm btn-tvri-navy fw-bold"><i class="fas fa-database me-1"></i> Backup Database (JSON)</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2 mb-3 small">
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1">Filter Jenis Media</label>
                    <select id="rep-news-media" onchange="renderNewsReportTable()" class="form-select form-select-sm">
                        <option value="all">Semua Jenis Media</option>
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1">Filter Seksi Arsip</label>
                    <select id="rep-news-section" onchange="renderNewsReportTable()" class="form-select form-select-sm">
                        <option value="all">Semua Seksi</option>
                        @foreach($sectionsList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1">Tahun (2024–2045)</label>
                    <select id="rep-news-year" onchange="renderNewsReportTable()" class="form-select form-select-sm news-year-select">
                        <option value="all">Semua Tahun</option>
                        @for($y = 2024; $y <= 2045; $y++)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="w-100 p-2 rounded bg-light border d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Total Rekap:</span>
                        <span id="rep-news-count" class="fw-bold text-navy">0 Arsip</span>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Berita</th>
                            <th>Kategori</th>
                            <th>Media / Format</th>
                            <th>Reporter</th>
                            <th>Tgl Liputan</th>
                            <th>Ukuran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="rep-news-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 16B. BUKTI TAYANG UNIT KERJA BERITA ================= --}}
<section id="news-mod-bukti_tayang" class="news-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-circle-check text-success me-2"></i>Bukti Tayang Unit Kerja Berita TVRI Maluku</h6>
                <small class="text-muted">Dokumentasi verifikasi penayangan berita daerah dan terkini beserta tanggal siar.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="news-bukti-year" onchange="renderNewsBuktiTayang()" class="form-select form-select-sm news-year-select" style="width:145px;" title="Filter Tahun Real-Time (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <input type="text" id="news-bukti-search" oninput="renderNewsBuktiTayang()" class="form-control form-control-sm" style="width:200px;" placeholder="Cari nomor / judul / reporter...">
                <a href="https://drive.google.com/drive/folders/1kMgrZnv6EKxhDc5wMfIetVj4lfy7kDq4" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy fw-bold"><i class="fab fa-google-drive text-warning me-1"></i> Data Laporan Digital</a>
                <a href="https://www.youtube.com/@pusatdatatvrimaluku" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-danger fw-bold"><i class="fab fa-youtube me-1"></i> YouTube</a>
                <button onclick="openUploadFromNewsBukti()" data-news-perm="upload_archive" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-plus me-1"></i> Tambah Bukti Tayang</button>
            </div>
        </div>
        <div id="news-bukti-folder-bar" class="d-none px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center gap-2 small"></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Berita &amp; Kategori</th>
                            <th>Tgl Liputan</th>
                            <th>Tgl Penayangan</th>
                            <th>Reporter / Editor</th>
                            <th>Durasi / Format</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="news-bukti-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 16C. META DATA UNIT KERJA BERITA ================= --}}
<section id="news-mod-metadata" class="news-module d-none">
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body d-flex flex-column justify-content-between gap-2">
                    <div>
                        <h6 class="fw-bold text-navy mb-1"><i class="fas fa-microchip text-danger me-2"></i>Standar 18 Meta Data Unit Kerja Berita</h6>
                        <p class="small text-muted mb-0">Seluruh koleksi berita daerah &amp; terkini diindeks dengan 18 metadata jurnalistik terstruktur untuk pencarian cepat dan dokumentasi jangka panjang.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button onclick="switchNewsModule('upload')" data-news-perm="upload_archive" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-plus me-1"></i> Input Meta Data Baru</button>
                        <a href="https://drive.google.com/drive/folders/1Z8YuEMz0IePo4H0msAZklVbZgIdBirTZ" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy fw-bold"><i class="fas fa-file-pdf me-1"></i> Cetak Rekap PDF</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-2">
                    <h6 class="mb-0 fw-bold small"><i class="fas fa-database text-warning me-2"></i>Ringkasan Indeks Meta Data Berita</h6>
                </div>
                <div class="card-body py-2 small">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total Arsip Terindeks</span><strong id="nmeta-total-count" class="font-monospace text-danger">0 Arsip</strong></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total Kapasitas Penyimpanan</span><strong id="nmeta-total-size" class="font-monospace text-navy">0 MB</strong></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Format Indeks</span><strong class="font-monospace text-navy">JSON / SQL (18 Metadata)</strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-table-list text-danger me-2"></i>Indeks Meta Data Arsip Unit Kerja Berita</h6>
                <small class="text-muted">Daftar lengkap metadata liputan, produksi, penayangan, kru, dan status arsip.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="nmeta-year" onchange="renderNewsMetadata()" class="form-select form-select-sm news-year-select" style="width:145px;" title="Filter Tahun Real-Time (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <input type="text" id="nmeta-search" oninput="renderNewsMetadata()" class="form-control form-control-sm" style="width:220px;" placeholder="Cari nomor / judul / lokasi / narasumber...">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Berita &amp; Seksi</th>
                            <th>Liputan / Tayang</th>
                            <th>Reporter / Kamerawan / Editor</th>
                            <th>Format / Durasi / Ukuran</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="nmeta-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 17. MANAJEMEN PENGGUNA & HAK AKSES (9 JABATAN) ================= --}}
<section id="news-mod-pengguna" class="news-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-news-perm="manage_users">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2 text-warning"></i>Tambah Pengguna Unit Kerja Berita</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateNewsUser(event)" class="vstack gap-2.5 small">
                        <div>
                            <label class="form-label fw-semibold mb-1">Nama Lengkap *</label>
                            <input type="text" id="usr-name" required class="form-control form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Username *</label>
                            <input type="text" id="usr-username" required class="form-control form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Email *</label>
                            <input type="email" id="usr-email" required class="form-control form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Jabatan / Hak Akses *</label>
                            <select id="usr-role" required class="form-select form-select-sm">
                                @foreach($newsRoles as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Kata Sandi *</label>
                            <input type="password" id="usr-password" required minlength="6" value="tvri2026" class="form-control form-control-sm">
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold mt-1">Simpan Pengguna</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-users-gear text-danger me-2"></i>Pengaturan Pengguna &amp; 9 Jabatan Hak Akses</h6>
                        <small class="text-muted">Hanya Super Admin yang dapat mengelola akun &amp; mengubah hak akses jabatan.</small>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="users-nonadmin-notice" class="p-4 text-center text-muted small d-none">
                        <i class="fas fa-lock fs-3 text-danger mb-2 d-block"></i>
                        Anda masuk sebagai <strong id="users-current-role-label"></strong>. Pengelolaan pengguna hanya tersedia bagi <strong>Super Admin</strong>.
                    </div>
                    <div id="users-table-wrapper" class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama &amp; Email</th>
                                    <th>Username</th>
                                    <th>Jabatan Aktif</th>
                                    <th class="text-end">Ubah Hak Akses</th>
                                </tr>
                            </thead>
                            <tbody id="news-users-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MODALS (BOOTSTRAP 5) ================= --}}

<!-- Modal: Detail Metadata & HTML5 Video/Audio/Photo Player -->
<div class="modal fade" id="modalNewsDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <div>
                    <span id="det-archive-number" class="badge bg-danger me-2">BRT-2026-0001</span>
                    <span id="det-status-badge" class="badge bg-light text-dark">Tersedia</span>
                    <h5 id="det-title" class="modal-title fw-bold mt-1 mb-0">Detail Arsip</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div id="det-media-player-box" class="rounded-3 overflow-hidden bg-dark text-white d-flex align-items-center justify-content-center" style="min-height:310px;">
                            <!-- HTML5 Video Player / HTML5 Audio Player / Image / Document Preview -->
                        </div>
                        <div class="mt-3 p-3 bg-light rounded border small">
                            <div class="fw-bold text-navy mb-1">Deskripsi Berita</div>
                            <p id="det-description" class="mb-2 text-secondary"></p>
                            <div class="fw-bold text-navy mb-1">Kata Kunci</div>
                            <div id="det-keywords" class="d-flex flex-wrap gap-1"></div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <h6 class="fw-bold text-navy border-bottom pb-2 mb-2"><i class="fas fa-circle-info text-danger me-1"></i> 18 Metadata Standar Arsip</h6>
                        <table class="table table-sm table-striped small mb-3">
                            <tbody id="det-metadata-table"></tbody>
                        </table>
                        <div id="det-action-buttons" class="d-flex flex-wrap gap-2"></div>
                        <div id="det-integrity-audit-box" class="mt-3 d-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Proses Pengembalian Arsip -->
<div class="modal fade" id="modalNewsReturn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 class="modal-title fw-bold"><i class="fas fa-rotate-left me-2 text-warning"></i>Konfirmasi Pengembalian Arsip</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="handleConfirmReturn(event)">
                <div class="modal-body small vstack gap-3">
                    <input type="hidden" id="ret-loan-id">
                    <div id="ret-loan-info" class="p-2 rounded bg-light border fw-semibold text-navy"></div>
                    <div>
                        <label class="form-label fw-semibold">Tanggal Dikembalikan *</label>
                        <input type="date" id="ret-date" required class="form-control form-control-sm">
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Kondisi Berkas / Media *</label>
                        <select id="ret-condition" required class="form-select form-select-sm">
                            <option value="Baik / Lengkap">Baik / Lengkap</option>
                            <option value="Baik dengan Catatan">Baik dengan Catatan</option>
                            <option value="Perlu Verifikasi Teknis">Perlu Verifikasi Teknis</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Catatan Pengembalian</label>
                        <textarea id="ret-notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success fw-bold">Konfirmasi Dikembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Ganti Akun Jabatan (9 Roles Newsroom) -->
<div class="modal fade" id="modalNewsSwitchRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 class="modal-title fw-bold"><i class="fas fa-user-shield me-2 text-warning"></i>Login / Ganti Jabatan Unit Kerja Berita (9 Hak Akses)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted mb-2">Klik jabatan di bawah untuk mengisi kredensial otomatis (sandi: <code>tvri2026</code>):</p>
                <div class="row g-2 mb-3">
                    @foreach([
                        ['admin', 'Super Admin', 'Seluruh sistem'],
                        ['kabid_berita', 'Kepala Unit Kerja Berita', 'Monitoring & laporan'],
                        ['admin_redaksi', 'Admin Redaksi', 'Kelola data berita'],
                        ['admin_arsip', 'Admin Arsip', 'Kelola seluruh arsip'],
                        ['korlip', 'Koordinator Liputan', 'Monitoring liputan'],
                        ['reporter', 'Reporter', 'Upload & kelola liputan sendiri'],
                        ['kamerawan', 'Kamerawan', 'Upload video & foto'],
                        ['editor_berita', 'Editor Berita', 'Kelola media & metadata'],
                        ['pengguna', 'Pengguna', 'Cari & akses sesuai izin'],
                    ] as $acc)
                        <div class="col-md-4">
                            <button type="button" onclick="fillNewsRoleSwitch('{{ $acc[0] }}')" class="btn btn-outline-secondary btn-sm w-100 text-start">
                                <div class="fw-bold text-navy">{{ $acc[1] }}</div>
                                <div class="text-muted" style="font-size:10px;">user: <strong>{{ $acc[0] }}</strong> — {{ $acc[2] }}</div>
                            </button>
                        </div>
                    @endforeach
                </div>
                <form onsubmit="handleNewsRoleSwitch(event)" class="row g-2 border-top pt-3">
                    <div class="col-md-5">
                        <input type="text" id="news-switch-user" required class="form-control form-control-sm" placeholder="Username">
                    </div>
                    <div class="col-md-4">
                        <input type="password" id="news-switch-pass" required class="form-control form-control-sm" placeholder="Kata sandi">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-tvri-red btn-sm w-100 fw-bold">Masuk Jabatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit Arsip Berita -->
<div class="modal fade" id="modalNewsEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 id="news-edit-modal-title" class="modal-title fw-bold"><i class="fas fa-pen me-2 text-warning"></i>Edit Arsip Berita</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-news-edit" onsubmit="handleUpdateNewsArchive(event)">
                <div class="modal-body small">
                    <input type="hidden" id="ed-id">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Judul Berita atau Kegiatan *</label>
                            <input type="text" id="ed-title" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori Berita / Nama Paket</label>
                            <input type="text" id="ed-category" list="up-category-list" class="form-control form-control-sm" placeholder="Ketik atau pilih kategori / paket...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Jenis Media *</label>
                            <select id="ed-media-type" required class="form-select form-select-sm">
                                @foreach($mediaTypes as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Seksi Arsip *</label>
                            <select id="ed-section" required class="form-select form-select-sm">
                                @foreach($sectionsList as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Folder Penyimpanan</label>
                            <select id="ed-folder" class="form-select form-select-sm"></select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status Arsip</label>
                            <select id="ed-status" class="form-select form-select-sm">
                                @foreach($statusesList as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Peliputan *</label>
                            <input type="date" id="ed-coverage-date" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Produksi</label>
                            <input type="date" id="ed-production-date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Penayangan</label>
                            <input type="date" id="ed-broadcast-date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Reporter *</label>
                            <input type="text" id="ed-reporter" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Kamerawan</label>
                            <input type="text" id="ed-cameraman" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Editor Berita</label>
                            <input type="text" id="ed-editor" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Narasumber</label>
                            <input type="text" id="ed-source" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Lokasi Peliputan</label>
                            <input type="text" id="ed-location" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Durasi Media</label>
                            <input type="text" id="ed-duration" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Format File</label>
                            <input type="text" id="ed-format" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ganti File Media (Opsional)</label>
                            <input type="file" id="ed-media-file" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tautan Media Eksternal</label>
                            <input type="url" id="ed-external-url" class="form-control form-control-sm" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ganti Thumbnail (Opsional)</label>
                            <input type="file" id="ed-thumb-file" accept="image/*" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kata Kunci</label>
                            <input type="text" id="ed-keywords" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Berita *</label>
                            <textarea id="ed-description" required rows="3" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ed-restricted">
                                <label class="form-check-label fw-semibold text-danger" for="ed-restricted">Arsip Akses Terbatas / Investigasi</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-news-edit-submit" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
