{{-- ================= 12. PENCARIAN ARSIP KMB ================= --}}
<section id="kmb-mod-pencarian" class="kmb-module d-none">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-navy text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="fas fa-magnifying-glass me-2 text-warning"></i>Pencarian Arsip KMB Berdasarkan Metadata</h6>
        </div>
        <div class="card-body">
            <div class="row g-2 small">
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1">Kata Kunci / Nomor / Judul / Platform</label>
                    <input type="text" id="ksearch-q" oninput="renderKmbSearch()" class="form-control form-control-sm" placeholder="Cari nomor, judul, lokasi, kata kunci...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Jenis Media</label>
                    <select id="ksearch-media" onchange="renderKmbSearch()" class="form-select form-select-sm">
                        <option value="all">Semua Media</option>
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Kategori</label>
                    <select id="ksearch-cat" onchange="renderKmbSearch()" class="form-select form-select-sm"></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Tim / Produser</label>
                    <input type="text" id="ksearch-team" oninput="renderKmbSearch()" class="form-control form-control-sm" placeholder="Nama tim / produser">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Status</label>
                    <select id="ksearch-status" onchange="renderKmbSearch()" class="form-select form-select-sm">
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
            <span class="fw-bold text-navy small">Hasil Pencarian Metadata KMB</span>
            <span id="ksearch-count" class="badge text-bg-dark">0 arsip</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip &amp; Judul</th>
                            <th>Media / Seksi</th>
                            <th>Platform &amp; Tgl Kegiatan</th>
                            <th>Produser / Tim Produksi</th>
                            <th>Lokasi &amp; Durasi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="ksearch-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 13. UPLOAD ARSIP BARU KMB ================= --}}
<section id="kmb-mod-upload" class="kmb-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-navy text-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold"><i class="fas fa-cloud-arrow-up me-2 text-warning"></i>Upload Arsip Audio Visual KMB Baru</h6>
                <small class="text-white-50">Unggah video, audio, foto dokumentasi, dan dokumen digital ke penyimpanan privat TVRI Maluku.</small>
            </div>
            <span class="badge bg-danger">Private Vault KMB</span>
        </div>
        <div class="card-body">
            <form id="form-kmb-upload" onsubmit="handleUploadKmbArchive(event)" class="row g-3 small">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Judul Produksi / Kegiatan KMB *</label>
                    <input type="text" id="kup-title" required class="form-control form-control-sm" placeholder="Contoh: Reels Wisata Pantai Liang Ambon...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori Arsip</label>
                    <select id="kup-cat" class="form-select form-select-sm"></select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jenis Media *</label>
                    <select id="kup-media-type" required class="form-select form-select-sm">
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Seksi Koleksi *</label>
                    <select id="kup-section" required class="form-select form-select-sm">
                        @foreach($sectionsList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Folder Arsip</label>
                    <select id="kup-folder" class="form-select form-select-sm"></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Target Platform Digital</label>
                    <input type="text" id="kup-platform" class="form-control form-control-sm" value="YouTube / Instagram Reels / TikTok">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Kegiatan *</label>
                    <input type="date" id="kup-activity-date" required class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Produksi</label>
                    <input type="date" id="kup-prod-date" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Publikasi</label>
                    <input type="date" id="kup-pub-date" class="form-control form-control-sm">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Produser KMB *</label>
                    <input type="text" id="kup-producer" required class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tim Produksi</label>
                    <input type="text" id="kup-team" class="form-control form-control-sm" value="Tim Kreatif Digital A">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Kamerawan</label>
                    <input type="text" id="kup-cameraman" class="form-control form-control-sm" placeholder="Dion Siahaya">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Editor</label>
                    <input type="text" id="kup-editor" class="form-control form-control-sm" placeholder="Putri Louhenapessy">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Narasumber / Kreator</label>
                    <input type="text" id="kup-source" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Lokasi Kegiatan</label>
                    <input type="text" id="kup-location" class="form-control form-control-sm" placeholder="Kota Ambon, Maluku">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Durasi</label>
                    <input type="text" id="kup-duration" class="form-control form-control-sm" placeholder="01:30">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Format File</label>
                    <input type="text" id="kup-format" class="form-control form-control-sm" placeholder="MP4 / MP3">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Kode Klasifikasi Arsip</label>
                    <input type="text" id="kup-classification-code" class="form-control form-control-sm font-monospace" placeholder="Contoh: KMB.01.01">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Resolusi Media</label>
                    <input type="text" id="kup-resolution" class="form-control form-control-sm" placeholder="1920 × 1080">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Klasifikasi Keamanan (Perdir 3/2022)</label>
                    <select id="kup-security-class" class="form-select form-select-sm">
                        @foreach($securityClassifications as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Nasib Akhir Arsip (JRA)</label>
                    <select id="kup-final-disposition" class="form-select form-select-sm">
                        @foreach($finalDispositions as $k => $lbl)
                            <option value="{{ $k }}" {{ $k === 'dinilai_kembali' ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Retensi Aktif (Thn)</label>
                    <input type="number" id="kup-retention-active" min="0" max="100" value="2" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Retensi Inaktif (Thn)</label>
                    <input type="number" id="kup-retention-inactive" min="0" max="100" value="3" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hak Cipta / Lisensi</label>
                    <input type="text" id="kup-copyright" class="form-control form-control-sm" value="Hak Cipta LPP TVRI Stasiun Maluku">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Penanggung Jawab / Kontributor</label>
                    <input type="text" id="kup-responsible" class="form-control form-control-sm" placeholder="Otomatis mengikuti nama produser">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Upload File Media (Video/Audio/Foto/Dokumen — Maks. 100MB)</label>
                    <input type="file" id="kup-media-file" class="form-control form-control-sm">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Atau Tautan Media Eksternal</label>
                    <input type="text" id="kup-external-url" class="form-control form-control-sm" placeholder="https://...">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thumbnail (Upload Gambar atau URL)</label>
                    <div class="input-group input-group-sm">
                        <input type="file" id="kup-thumb-file" accept="image/*" class="form-control">
                        <input type="url" id="kup-thumb-url" class="form-control" placeholder="atau https://...">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kata Kunci (Pisahkan koma)</label>
                    <input type="text" id="kup-keywords" class="form-control form-control-sm" placeholder="kmb, digital, ambon, shorts">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Produksi / Kegiatan *</label>
                    <textarea id="kup-desc" required rows="3" class="form-control form-control-sm"></textarea>
                </div>

                <div class="col-12 text-end border-top pt-3">
                    <button type="submit" id="btn-kmb-upload" class="btn btn-tvri-red fw-bold px-4">
                        <i class="fas fa-cloud-arrow-up me-1"></i> Simpan Arsip KMB
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ================= 14. PEMINJAMAN & PENGEMBALIAN ARSIP KMB ================= --}}
<section id="kmb-mod-sirkulasi" class="kmb-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-kmb-perm="manage_loans">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-hand-holding me-2 text-warning"></i>Catat Peminjaman Arsip KMB</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateKmbLoan(event)" class="vstack gap-2.5 small">
                        <div>
                            <label class="form-label fw-semibold mb-1">Pilih Arsip KMB *</label>
                            <select id="kloan-archive" required class="form-select form-select-sm"></select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Nama Peminjam *</label>
                            <input type="text" id="kloan-borrower" required class="form-control form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Unit / Bidang *</label>
                            <input type="text" id="kloan-unit" required class="form-control form-control-sm">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold mb-1">Tgl Pinjam *</label>
                                <input type="date" id="kloan-date" required class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold mb-1">Batas Kembali *</label>
                                <input type="date" id="kloan-due" required class="form-control form-control-sm">
                            </div>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Keperluan *</label>
                            <textarea id="kloan-purpose" required rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Simpan Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-right-left text-danger me-2"></i>Daftar Peminjaman &amp; Pengembalian Arsip KMB</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode &amp; Arsip</th>
                                    <th>Peminjam</th>
                                    <th>Tgl Pinjam / Batas</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kmb-loans-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 15. LAPORAN ARSIP & BACKUP KMB ================= --}}
<section id="kmb-mod-laporan" class="kmb-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-file-pdf text-danger me-2"></i>Laporan Resmi &amp; Backup Arsip Bidang KMB</h6>
                <small class="text-muted">Ekspor laporan PDF inventaris KMB atau unduh backup database JSON.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="openKmbPdfReport()" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-print me-1"></i> Cetak / Ekspor PDF</button>
                <a href="{{ route('kmb.backup.export') }}" data-kmb-perm="backup_data" class="btn btn-sm btn-tvri-navy fw-bold"><i class="fas fa-database me-1"></i> Backup JSON</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2 mb-3 small">
                <div class="col-md-4">
                    <select id="krep-media" onchange="renderKmbReport()" class="form-select form-select-sm">
                        <option value="all">Semua Jenis Media</option>
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select id="krep-section" onchange="renderKmbReport()" class="form-select form-select-sm">
                        <option value="all">Semua Seksi Koleksi</option>
                        @foreach($sectionsList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-center justify-content-end">
                    <span id="krep-count" class="badge text-bg-dark px-3 py-2">0 Arsip</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Produksi / Kegiatan</th>
                            <th>Kategori</th>
                            <th>Media</th>
                            <th>Tim Produksi</th>
                            <th>Tgl Kegiatan</th>
                            <th>Ukuran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="krep-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 16. MANAJEMEN PENGGUNA KMB ================= --}}
<section id="kmb-mod-pengguna" class="kmb-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-kmb-perm="manage_users">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2 text-warning"></i>Tambah Pengguna Bidang KMB</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreateKmbUser(event)" class="vstack gap-2.5 small">
                        <input type="text" id="kusr-name" required class="form-control form-control-sm" placeholder="Nama lengkap">
                        <input type="text" id="kusr-username" required class="form-control form-control-sm" placeholder="Username">
                        <input type="email" id="kusr-email" required class="form-control form-control-sm" placeholder="Email">
                        <select id="kusr-role" required class="form-select form-select-sm">
                            @foreach($kmbRoles as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <input type="password" id="kusr-pass" required minlength="6" value="tvri2026" class="form-control form-control-sm" placeholder="Kata sandi">
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Simpan Pengguna</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-users-gear text-danger me-2"></i>Daftar Pengguna &amp; Jabatan Bidang Unit Kerja KMB</h6>
                </div>
                <div class="card-body p-0">
                    <div id="kmb-users-denied" class="p-4 text-center text-muted small d-none">
                        <i class="fas fa-lock fs-3 text-danger d-block mb-2"></i>
                        Manajemen pengguna KMB khusus untuk <strong>Super Admin</strong>.
                    </div>
                    <div id="kmb-users-table-wrap" class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small mb-0">
                            <thead class="table-light">
                                <tr><th>Nama</th><th>Username</th><th>Email</th><th>Jabatan</th></tr>
                            </thead>
                            <tbody id="kmb-users-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 16B. BUKTI TAYANG UNIT KERJA KMB ================= --}}
<section id="kmb-mod-bukti_tayang" class="kmb-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-circle-check text-success me-2"></i>Bukti Tayang Unit Kerja KMB TVRI Maluku</h6>
                <small class="text-muted">Dokumentasi verifikasi penayangan &amp; publikasi konten media baru, shorts, reels, dan produksi KMB.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="kmb-bukti-year" onchange="renderKmbBuktiTayang()" class="form-select form-select-sm kmb-year-select" style="width:145px;" title="Filter Tahun Real-Time (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <input type="text" id="kmb-bukti-search" oninput="renderKmbBuktiTayang()" class="form-control form-control-sm" style="width:205px;" placeholder="Cari nomor / judul / platform...">
                <a href="https://www.youtube.com/@pusatdatatvrimaluku" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-danger fw-bold"><i class="fab fa-youtube me-1"></i> YouTube</a>
                <button onclick="openUploadFromKmbBukti()" data-kmb-perm="upload_archive" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-plus me-1"></i> Tambah Bukti Tayang</button>
            </div>
        </div>
        <div id="kmb-bukti-folder-bar" class="d-none px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center gap-2 small"></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Produksi &amp; Kategori</th>
                            <th>Platform Digital</th>
                            <th>Tgl Kegiatan / Publikasi</th>
                            <th>Produser / Tim Produksi</th>
                            <th>Durasi / Format</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kmb-bukti-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 16C. METADATA UNIT KERJA KMB ================= --}}
<section id="kmb-mod-metadata" class="kmb-module d-none">
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body d-flex flex-column justify-content-between gap-2">
                    <div>
                        <h6 class="fw-bold text-navy mb-1"><i class="fas fa-microchip text-danger me-2"></i>Standar MetaData Unit Kerja KMB</h6>
                        <p class="small text-muted mb-0">Seluruh arsip konten media baru, produksi digital, dan dokumentasi kegiatan KMB diindeks dengan metadata terstruktur untuk pencarian cepat dan arsip jangka panjang.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button onclick="switchKmbModule('upload')" data-kmb-perm="upload_archive" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-plus me-1"></i> Input MetaData Baru</button>
                        <a href="https://drive.google.com/drive/folders/1fn0tQ2SY7TGGtxKp_1GwPIN2RnwDgxIE" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy fw-bold"><i class="fas fa-database me-1"></i> MetaData</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-2">
                    <h6 class="mb-0 fw-bold small"><i class="fas fa-database text-warning me-2"></i>Ringkasan Indeks MetaData KMB</h6>
                </div>
                <div class="card-body py-2 small">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total Arsip Terindeks</span><strong id="kmeta-total-count" class="font-monospace text-danger">0 Arsip</strong></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total Kapasitas Penyimpanan</span><strong id="kmeta-total-size" class="font-monospace text-navy">0 MB</strong></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Tahun Aktif Real-Time</span><strong id="kmeta-live-year" class="font-monospace text-success">{{ now()->format('Y') }}</strong></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Format Indeks</span><strong class="font-monospace text-navy">JSON / SQL (Metadata KMB)</strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-table-list text-danger me-2"></i>Indeks MetaData Arsip Unit Kerja KMB</h6>
                <small class="text-muted">Daftar lengkap metadata produksi, publikasi, target platform, kru, dan tautan eksternal KMB.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="kmeta-year" onchange="renderKmbMetadata()" class="form-select form-select-sm kmb-year-select" style="width:145px;" title="Filter Tahun Real-Time (2024–2045)">
                    <option value="all">Semua Tahun</option>
                    @for($y = 2024; $y <= 2045; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <input type="text" id="kmeta-search" oninput="renderKmbMetadata()" class="form-control form-control-sm" style="width:225px;" placeholder="Cari nomor / judul / lokasi / narasumber...">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Produksi &amp; Seksi</th>
                            <th>Kegiatan / Publikasi</th>
                            <th>Produser / Kamerawan / Editor</th>
                            <th>Platform / Format / Durasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kmeta-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= MODALS ================= --}}

<!-- Detail & HTML5 Media Player Modal -->
<div class="modal fade" id="modalKmbDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <div>
                    <span id="kdet-number" class="badge bg-danger me-2">KMB-2026-0001</span>
                    <span id="kdet-status" class="badge bg-light text-dark">Tersedia</span>
                    <h5 id="kdet-title" class="modal-title fw-bold mt-1 mb-0">Detail Arsip KMB</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div id="kdet-player" class="rounded-3 overflow-hidden bg-dark text-white d-flex align-items-center justify-content-center" style="min-height:310px;"></div>
                        <div class="mt-3 p-3 bg-light rounded border small">
                            <div class="fw-bold text-navy mb-1">Deskripsi Produksi / Kegiatan</div>
                            <p id="kdet-desc" class="mb-2 text-secondary"></p>
                            <div class="fw-bold text-navy mb-1">Kata Kunci</div>
                            <div id="kdet-keywords" class="d-flex flex-wrap gap-1"></div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <h6 class="fw-bold text-navy border-bottom pb-2 mb-2"><i class="fas fa-circle-info text-danger me-1"></i> Metadata Arsip KMB</h6>
                        <table class="table table-sm table-striped small mb-3">
                            <tbody id="kdet-meta"></tbody>
                        </table>
                        <div id="kdet-actions" class="d-flex flex-wrap gap-2"></div>
                        <div id="kdet-integrity-audit-box" class="mt-3 d-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Return Loan -->
<div class="modal fade" id="modalKmbReturn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 class="modal-title fw-bold">Konfirmasi Pengembalian Arsip KMB</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="handleConfirmKmbReturn(event)">
                <div class="modal-body small vstack gap-3">
                    <input type="hidden" id="kret-id">
                    <div id="kret-info" class="p-2 rounded bg-light border fw-semibold text-navy"></div>
                    <div>
                        <label class="form-label fw-semibold">Tanggal Dikembalikan *</label>
                        <input type="date" id="kret-date" required class="form-control form-control-sm">
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Kondisi Media *</label>
                        <select id="kret-cond" class="form-select form-select-sm">
                            <option value="Baik / Lengkap">Baik / Lengkap</option>
                            <option value="Baik dengan Catatan">Baik dengan Catatan</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea id="kret-notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success fw-bold">Konfirmasi Kembali</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Role Switcher (8 KMB Jabatan) -->
<div class="modal fade" id="modalKmbSwitchRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 class="modal-title fw-bold"><i class="fas fa-user-shield me-2 text-warning"></i>Login / Ganti Jabatan Bidang Unit Kerja KMB</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted mb-2">Pilih akun jabatan Bidang KMB (sandi: <code>tvri2026</code>):</p>
                <div class="row g-2 mb-3">
                    @foreach([
                        ['admin', 'Super Admin', 'Akses penuh'],
                        ['kabid_kmb', 'Kepala Bidang KMB', 'Monitoring, laporan & persetujuan'],
                        ['koordinator_kmb', 'Koordinator KMB', 'Kelola koleksi, folder & sirkulasi'],
                        ['produser_kmb', 'Produser KMB', 'Upload & kelola produksi'],
                        ['tim_produksi_kmb', 'Tim Produksi KMB', 'Upload karya produksi KMB'],
                        ['kamerawan_kmb', 'Kamerawan KMB', 'Upload video & foto kegiatan'],
                        ['editor_kmb', 'Editor KMB', 'Upload & kelola media editing'],
                        ['dokumentasi_kmb', 'Petugas Dokumentasi KMB', 'Kelola arsip, sirkulasi & backup'],
                    ] as $acc)
                        <div class="col-md-6">
                            <button type="button" onclick="fillKmbRoleSwitch('{{ $acc[0] }}')" class="btn btn-outline-secondary btn-sm w-100 text-start">
                                <div class="fw-bold text-navy">{{ $acc[1] }}</div>
                                <div class="text-muted" style="font-size:10px;">user: <strong>{{ $acc[0] }}</strong> — {{ $acc[2] }}</div>
                            </button>
                        </div>
                    @endforeach
                </div>
                <form onsubmit="handleKmbRoleSwitch(event)" class="row g-2 border-top pt-3">
                    <div class="col-md-5"><input type="text" id="kmb-switch-user" required class="form-control form-control-sm" placeholder="Username"></div>
                    <div class="col-md-4"><input type="password" id="kmb-switch-pass" required class="form-control form-control-sm" placeholder="Kata sandi"></div>
                    <div class="col-md-3"><button type="submit" class="btn btn-tvri-red btn-sm w-100 fw-bold">Masuk Jabatan</button></div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Arsip KMB -->
<div class="modal fade" id="modalKmbEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 id="kmb-edit-modal-title" class="modal-title fw-bold"><i class="fas fa-pen me-2 text-warning"></i>Edit Arsip KMB</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-kmb-edit" onsubmit="handleUpdateKmbArchive(event)">
                <div class="modal-body small">
                    <input type="hidden" id="ked-id">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Judul Produksi / Kegiatan KMB *</label>
                            <input type="text" id="ked-title" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori Arsip</label>
                            <select id="ked-cat" class="form-select form-select-sm"></select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Jenis Media *</label>
                            <select id="ked-media-type" required class="form-select form-select-sm">
                                @foreach($mediaTypes as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Seksi Koleksi *</label>
                            <select id="ked-section" required class="form-select form-select-sm">
                                @foreach($sectionsList as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status Arsip</label>
                            <select id="ked-status" class="form-select form-select-sm">
                                @foreach($statusesList as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Target Platform Digital</label>
                            <input type="text" id="ked-platform" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Kegiatan *</label>
                            <input type="date" id="ked-activity-date" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Produksi</label>
                            <input type="date" id="ked-prod-date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Publikasi</label>
                            <input type="date" id="ked-pub-date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Produser KMB *</label>
                            <input type="text" id="ked-producer" required class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tim Produksi</label>
                            <input type="text" id="ked-team" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Kamerawan</label>
                            <input type="text" id="ked-cameraman" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Editor</label>
                            <input type="text" id="ked-editor" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Narasumber / Kreator</label>
                            <input type="text" id="ked-source" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Lokasi Kegiatan</label>
                            <input type="text" id="ked-location" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Durasi</label>
                            <input type="text" id="ked-duration" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Format File</label>
                            <input type="text" id="ked-format" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ganti File Media (Opsional)</label>
                            <input type="file" id="ked-media-file" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tautan Media Eksternal</label>
                            <input type="text" id="ked-external-url" class="form-control form-control-sm" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ganti Thumbnail (Upload Gambar atau URL)</label>
                            <div class="input-group input-group-sm">
                                <input type="file" id="ked-thumb-file" accept="image/*" class="form-control">
                                <input type="url" id="ked-thumb-url" class="form-control" placeholder="atau https://...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kata Kunci</label>
                            <input type="text" id="ked-keywords" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Produksi / Kegiatan *</label>
                            <textarea id="ked-desc" required rows="3" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-kmb-edit-submit" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
