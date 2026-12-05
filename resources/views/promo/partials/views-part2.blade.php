{{-- ================= 11. PENCARIAN ARSIP PROMO ================= --}}
<section id="promo-mod-pencarian" class="promo-module d-none">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-navy text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="fas fa-magnifying-glass me-2 text-warning"></i>Pencarian Arsip Promo Berdasarkan Metadata</h6>
        </div>
        <div class="card-body">
            <div class="row g-2 small">
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1">Kata Kunci / Nomor / Judul / Kampanye</label>
                    <input type="text" id="psearch-q" oninput="renderPromoSearch()" class="form-control form-control-sm" placeholder="Cari nomor, judul, kampanye, mitra...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Jenis Media</label>
                    <select id="psearch-media" onchange="renderPromoSearch()" class="form-select form-select-sm">
                        <option value="all">Semua Media</option>
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Kategori</label>
                    <select id="psearch-cat" onchange="renderPromoSearch()" class="form-select form-select-sm"></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Kanal Distribusi</label>
                    <select id="psearch-channel" onchange="renderPromoSearch()" class="form-select form-select-sm">
                        <option value="all">Semua Kanal</option>
                        @foreach($channelsList as $ch)
                            <option value="{{ $ch }}">{{ $ch }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1">Status</label>
                    <select id="psearch-status" onchange="renderPromoSearch()" class="form-select form-select-sm">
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
            <span class="fw-bold text-navy small">Hasil Pencarian Materi Promosi</span>
            <span id="psearch-count" class="badge text-bg-dark">0 arsip</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip &amp; Materi</th>
                            <th>Media / Seksi</th>
                            <th>Kampanye &amp; Kanal</th>
                            <th>Periode Tayang</th>
                            <th>Tim Kreatif</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="psearch-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 12. UPLOAD ARSIP BARU PROMO ================= --}}
<section id="promo-mod-upload" class="promo-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-navy text-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold"><i class="fas fa-cloud-arrow-up me-2 text-warning"></i>Upload Arsip Materi Promosi Baru</h6>
                <small class="text-white-50">Unggah video promo, spot audio, foto kegiatan, desain grafis/poster, atau dokumen kampanye ke penyimpanan privat.</small>
            </div>
            <span class="badge bg-danger">Private Vault Promo</span>
        </div>
        <div class="card-body">
            <form id="form-promo-upload" onsubmit="handleUploadPromoArchive(event)" class="row g-3 small">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Judul Materi Promosi / Kampanye *</label>
                    <input type="text" id="pup-title" required class="form-control form-control-sm" placeholder="Contoh: Spot Promo Acara Panggung Musik Ambon...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori Promo</label>
                    <select id="pup-cat" class="form-select form-select-sm"></select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jenis Media *</label>
                    <select id="pup-media-type" required class="form-select form-select-sm">
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Seksi Koleksi *</label>
                    <select id="pup-section" required class="form-select form-select-sm">
                        @foreach($sectionsList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Folder Arsip</label>
                    <select id="pup-folder" class="form-select form-select-sm"></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status Tayang</label>
                    <select id="pup-status" class="form-select form-select-sm">
                        @foreach($statusesList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Kampanye Promosi</label>
                    <input type="text" id="pup-campaign" class="form-control form-control-sm" placeholder="Contoh: Kampanye Wajah Baru TVRI Maluku 2026">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kanal Distribusi &amp; Publikasi *</label>
                    <select id="pup-channel" class="form-select form-select-sm">
                        @foreach($channelsList as $ch)
                            <option value="{{ $ch }}">{{ $ch }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Produksi *</label>
                    <input type="date" id="pup-prod-date" required class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mulai Jadwal Tayang</label>
                    <input type="date" id="pup-start-date" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Akhir Jadwal Tayang</label>
                    <input type="date" id="pup-end-date" class="form-control form-control-sm">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Produser Promo *</label>
                    <input type="text" id="pup-producer" required class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tim Kreatif</label>
                    <input type="text" id="pup-team" class="form-control form-control-sm" value="Tim Kreatif On-Air A">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Editor / Kamerawan</label>
                    <input type="text" id="pup-editor" class="form-control form-control-sm" placeholder="Tania Huliselan">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Desainer Grafis</label>
                    <input type="text" id="pup-designer" class="form-control form-control-sm" placeholder="Rico Tomasoa">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mitra / Instansi Klien</label>
                    <input type="text" id="pup-client" class="form-control form-control-sm" placeholder="Contoh: Internal TVRI / BMKG / Pemprov Maluku">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Durasi Spot</label>
                    <input type="text" id="pup-duration" class="form-control form-control-sm" placeholder="00:30 / 01:00">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Format File</label>
                    <input type="text" id="pup-format" class="form-control form-control-sm" placeholder="MP4 / PNG / MP3">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Kode Klasifikasi Arsip</label>
                    <input type="text" id="pup-classification-code" class="form-control form-control-sm font-monospace" placeholder="Contoh: PM.01.01">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Klasifikasi Keamanan (Perdir 3/2022)</label>
                    <select id="pup-security-class" class="form-select form-select-sm">
                        @foreach($securityClassifications as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Nasib Akhir Arsip (JRA)</label>
                    <select id="pup-final-disposition" class="form-select form-select-sm">
                        @foreach($finalDispositions as $k => $lbl)
                            <option value="{{ $k }}" {{ $k === 'musnah' ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Retensi Aktif / Inaktif (Thn)</label>
                    <div class="input-group input-group-sm">
                        <input type="number" id="pup-retention-active" min="0" max="100" value="1" class="form-control" title="Retensi Aktif (Tahun)">
                        <input type="number" id="pup-retention-inactive" min="0" max="100" value="2" class="form-control" title="Retensi Inaktif (Tahun)">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hak Cipta / Lisensi</label>
                    <input type="text" id="pup-copyright" class="form-control form-control-sm" value="Hak Cipta LPP TVRI Stasiun Maluku">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Penanggung Jawab / Kontributor</label>
                    <input type="text" id="pup-responsible" class="form-control form-control-sm" placeholder="Otomatis mengikuti nama produser">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Upload File Media / Desain (Privat Server, Maks. 100MB)</label>
                    <input type="file" id="pup-media-file" class="form-control form-control-sm">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Atau Tautan Media Eksternal</label>
                    <input type="url" id="pup-external-url" class="form-control form-control-sm" placeholder="https://...">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thumbnail Preview (Upload atau URL)</label>
                    <div class="input-group input-group-sm">
                        <input type="file" id="pup-thumb-file" accept="image/*" class="form-control">
                        <input type="url" id="pup-thumb-url" class="form-control" placeholder="atau https://...">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kata Kunci</label>
                    <input type="text" id="pup-keywords" class="form-control form-control-sm" placeholder="promo, trailer, ilm, poster, jadwal">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Materi Promosi *</label>
                    <textarea id="pup-desc" required rows="3" class="form-control form-control-sm"></textarea>
                </div>

                <div class="col-12 text-end border-top pt-3">
                    <button type="submit" id="btn-promo-upload" class="btn btn-tvri-red fw-bold px-4">
                        <i class="fas fa-cloud-arrow-up me-1"></i> Simpan Arsip Promo
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ================= 13. PEMINJAMAN & PENGEMBALIAN PROMO ================= --}}
<section id="promo-mod-sirkulasi" class="promo-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-promo-perm="manage_loans">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-hand-holding me-2 text-warning"></i>Catat Peminjaman Materi Promo</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreatePromoLoan(event)" class="vstack gap-2.5 small">
                        <div>
                            <label class="form-label fw-semibold mb-1">Pilih Arsip Promo *</label>
                            <select id="ploan-archive" required class="form-select form-select-sm"></select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Nama Peminjam *</label>
                            <input type="text" id="ploan-borrower" required class="form-control form-control-sm">
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Unit / Bidang *</label>
                            <input type="text" id="ploan-unit" required class="form-control form-control-sm">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold mb-1">Tgl Pinjam *</label>
                                <input type="date" id="ploan-date" required class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold mb-1">Batas Kembali *</label>
                                <input type="date" id="ploan-due" required class="form-control form-control-sm">
                            </div>
                        </div>
                        <div>
                            <label class="form-label fw-semibold mb-1">Keperluan *</label>
                            <textarea id="ploan-purpose" required rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Simpan Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-right-left text-danger me-2"></i>Sirkulasi Peminjaman &amp; Pengembalian Materi Promo</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr><th>Kode &amp; Materi</th><th>Peminjam</th><th>Tgl Pinjam / Batas</th><th>Status</th><th class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody id="prm-loans-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 14. LAPORAN & BACKUP PROMO ================= --}}
<section id="promo-mod-laporan" class="promo-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-file-pdf text-danger me-2"></i>Laporan Resmi &amp; Backup Arsip Bidang Promo</h6>
                <small class="text-muted">Ekspor laporan PDF inventaris promosi atau unduh backup database JSON.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="openPromoPdfReport()" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-print me-1"></i> Cetak / Ekspor PDF</button>
                <a href="{{ route('promo.backup.export') }}" data-promo-perm="backup_data" class="btn btn-sm btn-tvri-navy fw-bold"><i class="fas fa-database me-1"></i> Backup JSON</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2 mb-3 small">
                <div class="col-md-4">
                    <select id="prep-media" onchange="renderPromoReport()" class="form-select form-select-sm">
                        <option value="all">Semua Jenis Media</option>
                        @foreach($mediaTypes as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select id="prep-section" onchange="renderPromoReport()" class="form-select form-select-sm">
                        <option value="all">Semua Seksi Koleksi</option>
                        @foreach($sectionsList as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-center justify-content-end">
                    <span id="prep-count" class="badge text-bg-dark px-3 py-2">0 Arsip</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr><th>No. Arsip</th><th>Judul Materi</th><th>Kampanye</th><th>Media</th><th>Kanal Distribusi</th><th>Periode Tayang</th><th>Status</th><th class="text-center">Aksi</th></tr>
                    </thead>
                    <tbody id="prep-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 14A. BUKTI TAYANG BIDANG PROMO ================= --}}
<section id="promo-mod-bukti_tayang" class="promo-module d-none">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-circle-check text-success me-2"></i>Bukti Tayang Bidang Promo TVRI Maluku</h6>
                <small class="text-muted">Dokumentasi verifikasi penayangan materi promo, trailer, ILM, dan kampanye per folder paket.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="text" id="promo-bukti-search" oninput="renderPromoBuktiTayang()" class="form-control form-control-sm" style="width:210px;" placeholder="Cari nomor / judul / kampanye...">
                <button onclick="openUploadFromPromoBukti()" data-promo-perm="upload_archive" class="btn btn-sm btn-tvri-red fw-bold"><i class="fas fa-plus me-1"></i> Tambah Bukti Tayang</button>
            </div>
        </div>
        <div id="promo-bukti-folder-bar" class="d-none px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center gap-2 small"></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Materi &amp; Paket</th>
                            <th>Kampanye &amp; Kanal</th>
                            <th>Periode Tayang</th>
                            <th>Tim Kreatif / Produser</th>
                            <th>Durasi / Format</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="promo-bukti-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 14B. META DATA & LINK GOOGLE DRIVE PROMO ================= --}}
<section id="promo-mod-metadata" class="promo-module d-none">
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fab fa-google-drive text-warning fs-4"></i>
                            <h6 class="mb-0 fw-bold text-navy">Google Drive Arsip Bidang Promo</h6>
                        </div>
                        <p class="small text-muted mb-0">Akses langsung folder Google Drive resmi penyimpanan materi promosi, cuplikan, trailer, poster, dan jadwal tayang TVRI Maluku.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://drive.google.com/drive/folders/1uzyX4uK2HHgVF9YTD3qgC_HxDfGZqN7w" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-navy fw-bold">
                            <i class="fab fa-google-drive me-1 text-warning"></i> MetaData <i class="fas fa-external-link-alt ms-1" style="font-size:10px;"></i>
                        </a>
                        <a href="https://drive.google.com/drive/folders/12W7oI5IdL9wb0cMbGEIbzOk5oWb42RiM" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary fw-semibold">
                            <i class="fas fa-folder-open me-1"></i> Bukti Tayang
                        </a>
                        <a href="https://www.youtube.com/@pusatdatatvrimaluku" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-danger fw-bold">
                            <i class="fab fa-youtube me-1"></i> YouTube
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-2.5">
                    <h6 class="mb-0 fw-bold small"><i class="fas fa-microchip text-warning me-2"></i>Spesifikasi Metadata Bidang Promo</h6>
                </div>
                <div class="card-body py-2 small">
                    <div class="d-flex justify-content-between py-1.5 border-bottom"><span class="text-muted">Format Indeks Data</span><strong class="font-monospace text-navy">JSON / SQL (Laravel 12)</strong></div>
                    <div class="d-flex justify-content-between py-1.5 border-bottom"><span class="text-muted">Total Arsip Terindeks</span><strong id="pmeta-total-count" class="font-monospace text-danger">0 Arsip</strong></div>
                    <div class="d-flex justify-content-between py-1.5 border-bottom"><span class="text-muted">Total Ukuran Penyimpanan</span><strong id="pmeta-total-size" class="font-monospace text-navy">0 MB</strong></div>
                    <div class="d-flex justify-content-between py-1.5"><span class="text-muted">Sinkronisasi Cloud</span><span class="badge text-bg-success">Google Drive Terhubung</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-table-list text-danger me-2"></i>Indeks Meta Data Materi Promosi TVRI Maluku</h6>
                <small class="text-muted">Daftar metadata teknis lengkap setiap aset promosi beserta tautan media/Google Drive.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="text" id="pmeta-search" oninput="renderPromoMetadata()" class="form-control form-control-sm" style="width:220px;" placeholder="Cari nomor / judul / format...">
                <button type="button" data-promo-perm="upload_archive" onclick="openPromoMetadataModal()" class="btn btn-sm btn-tvri-red fw-bold">
                    <i class="fas fa-plus me-1"></i> Input Metadata Materi Promosi
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Arsip</th>
                            <th>Judul Materi &amp; Kampanye</th>
                            <th>Format / Resolusi / Durasi</th>
                            <th>Tim Kreatif &amp; Produser</th>
                            <th>Periode Tayang</th>
                            <th class="text-end">Tautan &amp; Detail</th>
                        </tr>
                    </thead>
                    <tbody id="pmeta-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ================= 15. MANAJEMEN PENGGUNA PROMO ================= --}}
<section id="promo-mod-pengguna" class="promo-module d-none">
    <div class="row g-3">
        <div class="col-lg-4" data-promo-perm="manage_users">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2 text-warning"></i>Tambah Pengguna Bidang Promo</h6>
                </div>
                <div class="card-body">
                    <form onsubmit="handleCreatePromoUser(event)" class="vstack gap-2.5 small">
                        <input type="text" id="pusr-name" required class="form-control form-control-sm" placeholder="Nama lengkap">
                        <input type="text" id="pusr-username" required class="form-control form-control-sm" placeholder="Username">
                        <input type="email" id="pusr-email" required class="form-control form-control-sm" placeholder="Email">
                        <select id="pusr-role" required class="form-select form-select-sm">
                            @foreach($promoRoles as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <input type="password" id="pusr-pass" required minlength="6" value="tvri2026" class="form-control form-control-sm" placeholder="Kata sandi">
                        <button type="submit" class="btn btn-tvri-navy btn-sm fw-bold">Simpan Pengguna</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-navy"><i class="fas fa-users-gear text-danger me-2"></i>Daftar Pengguna &amp; 9 Jabatan Bidang Promo</h6>
                </div>
                <div class="card-body p-0">
                    <div id="prm-users-denied" class="p-4 text-center text-muted small d-none">
                        <i class="fas fa-lock fs-3 text-danger d-block mb-2"></i>
                        Manajemen pengguna Bidang Promo khusus untuk <strong>Super Admin</strong>.
                    </div>
                    <div id="prm-users-table-wrap" class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light"><tr><th>Nama</th><th>Username</th><th>Email</th><th>Jabatan</th></tr></thead>
                            <tbody id="prm-users-tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MODALS ================= --}}

<!-- Modal: INPUT METADATA MATERI PROMOSI (Bagian A - E) -->
<div class="modal fade" id="modalPromoMetadataInput" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form id="form-promo-metadata" onsubmit="handleSavePromoMetadata(event)" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white border-bottom border-3 border-danger">
                <div>
                    <div class="text-uppercase text-warning fw-bold" style="font-size:10px; letter-spacing:0.12em;">Arsip Audio Visual Bidang Promo TVRI Maluku</div>
                    <h5 id="pmeta-modal-title" class="modal-title fw-bold mb-0">INPUT METADATA MATERI PROMOSI</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small bg-light">
                    <input type="hidden" id="pm-id">

                    <!-- A. Identitas Arsip -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 fw-bold text-navy"><span class="badge bg-danger me-2">A</span>Identitas Arsip</h6>
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Nomor Arsip</label>
                                <input type="text" id="pm-archive-number" class="form-control form-control-sm font-monospace" placeholder="Otomatis jika dikosongkan (mis. PRM-2026-0010)">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Jenis Materi *</label>
                                <select id="pm-media-type" required class="form-select form-select-sm">
                                    <option value="video" selected>Video Promosi</option>
                                    <option value="audio">Audio Promosi / Spot</option>
                                    <option value="foto">Foto &amp; Dokumentasi</option>
                                    <option value="desain">Desain Grafis / Poster</option>
                                    <option value="dokumen">Dokumen Produksi</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Kategori Promosi *</label>
                                <select id="pm-category-id" class="form-select form-select-sm"></select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Judul Materi Promosi *</label>
                                <input type="text" id="pm-title" required class="form-control form-control-sm" placeholder="Masukkan judul materi promosi...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Nama Program / Kampanye</label>
                                <input type="text" id="pm-campaign" class="form-control form-control-sm" placeholder="Contoh: Promo Program Dialog Maluku / Kampanye HUT TVRI">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold mb-1">Deskripsi Materi *</label>
                                <textarea id="pm-description" required rows="2" class="form-control form-control-sm" placeholder="Uraian isi materi promosi..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- B. Informasi Teknis Media -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 fw-bold text-navy"><span class="badge bg-danger me-2">B</span>Informasi Teknis Media</h6>
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Format File</label>
                                <select id="pm-format" class="form-select form-select-sm">
                                    <option value="MP4" selected>MP4</option>
                                    <option value="MOV">MOV</option>
                                    <option value="MXF">MXF</option>
                                    <option value="MP3">MP3</option>
                                    <option value="WAV">WAV</option>
                                    <option value="PNG">PNG</option>
                                    <option value="JPG">JPG</option>
                                    <option value="PDF">PDF</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Durasi</label>
                                <input type="text" id="pm-duration" class="form-control form-control-sm" placeholder="Contoh: 00:30 / 01:00">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Ukuran File</label>
                                <input type="text" id="pm-file-size" class="form-control form-control-sm" placeholder="Contoh: 45 MB / 1.2 GB">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Resolusi</label>
                                <select id="pm-resolution" class="form-select form-select-sm">
                                    <option value="1920 × 1080" selected>1920 × 1080</option>
                                    <option value="3840 × 2160 (4K)">3840 × 2160 (4K)</option>
                                    <option value="1080 × 1920 (Vertikal)">1080 × 1920 (Vertikal)</option>
                                    <option value="1280 × 720 (HD)">1280 × 720 (HD)</option>
                                    <option value="300 DPI (Cetak)">300 DPI (Cetak)</option>
                                    <option value="-">-</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- C. Tim Kreatif dan Produksi -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 fw-bold text-navy"><span class="badge bg-danger me-2">C</span>Tim Kreatif dan Produksi</h6>
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Nama Produser *</label>
                                <input type="text" id="pm-producer" required class="form-control form-control-sm" placeholder="Nama produser promo">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Tim Kreatif / Penanggung Jawab</label>
                                <input type="text" id="pm-creative-team" class="form-control form-control-sm" placeholder="Contoh: Tim Kreatif On-Air A">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Kamerawan</label>
                                <input type="text" id="pm-cameraman" class="form-control form-control-sm" placeholder="Nama kamerawan">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Editor</label>
                                <input type="text" id="pm-editor" class="form-control form-control-sm" placeholder="Nama editor">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Desainer Grafis</label>
                                <input type="text" id="pm-designer" class="form-control form-control-sm" placeholder="Nama desainer grafis">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold mb-1">Lokasi Produksi</label>
                                <input type="text" id="pm-location" class="form-control form-control-sm" placeholder="Contoh: Studio TVRI Maluku / Ambon">
                            </div>
                        </div>
                    </div>

                    <!-- D. Periode Tayang dan Publikasi -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 fw-bold text-navy"><span class="badge bg-danger me-2">D</span>Periode Tayang dan Publikasi</h6>
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Tanggal Produksi</label>
                                <input type="date" id="pm-prod-date" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Kanal Publikasi</label>
                                <select id="pm-channel" class="form-select form-select-sm">
                                    <option value="TVRI Maluku" selected>TVRI Maluku</option>
                                    @foreach($channelsList as $ch)
                                        @if($ch !== 'TVRI Maluku')
                                            <option value="{{ $ch }}">{{ $ch }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Mulai Tayang</label>
                                <input type="date" id="pm-start-date" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Selesai Tayang</label>
                                <input type="date" id="pm-end-date" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>

                    <!-- E. Tautan dan Penyimpanan Media -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 fw-bold text-navy"><span class="badge bg-danger me-2">E</span>Tautan dan Penyimpanan Media</h6>
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Tautan Google Drive</label>
                                <input type="url" id="pm-gdrive-url" class="form-control form-control-sm" placeholder="https://drive.google.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Tautan Media / File Preview</label>
                                <input type="url" id="pm-preview-url" class="form-control form-control-sm" placeholder="https://...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Kata Kunci / Tags</label>
                                <input type="text" id="pm-keywords" class="form-control form-control-sm" placeholder="promo, tvri maluku, trailer, jadwal">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Status Arsip</label>
                                <select id="pm-status" class="form-select form-select-sm">
                                    <option value="tayang_aktif" selected>Aktif</option>
                                    <option value="tersedia">Tersedia</option>
                                    <option value="dipinjam">Dipinjam</option>
                                    <option value="arsip_final">Arsip Final</option>
                                    <option value="draft">Draft Kreatif</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Kode Klasifikasi Arsip</label>
                                <input type="text" id="pm-classification-code" class="form-control form-control-sm font-monospace" placeholder="PM.01.01">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Klasifikasi Keamanan</label>
                                <select id="pm-security-class" class="form-select form-select-sm">
                                    @foreach($securityClassifications as $k => $lbl)
                                        <option value="{{ $k }}">{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Nasib Akhir (JRA)</label>
                                <select id="pm-final-disposition" class="form-select form-select-sm">
                                    @foreach($finalDispositions as $k => $lbl)
                                        <option value="{{ $k }}" {{ $k === 'musnah' ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold mb-1">Retensi Aktif / Inaktif (Thn)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" id="pm-retention-active" min="0" max="100" value="1" class="form-control">
                                    <input type="number" id="pm-retention-inactive" min="0" max="100" value="2" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Hak Cipta / Lisensi</label>
                                <input type="text" id="pm-copyright" class="form-control form-control-sm" value="Hak Cipta LPP TVRI Stasiun Maluku">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold mb-1">Penanggung Jawab / Kontributor</label>
                                <input type="text" id="pm-responsible" class="form-control form-control-sm" placeholder="Otomatis mengikuti nama produser">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold mb-1">Catatan</label>
                                <textarea id="pm-notes" rows="2" class="form-control form-control-sm" placeholder="Catatan tambahan arsip / revisi / teknis..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="modal-footer bg-white border-top d-flex justify-content-between align-items-center">
                <small class="text-muted"><i class="fas fa-circle-info text-primary me-1"></i> Pastikan kolom bertanda <strong>*</strong> sudah diisi sebelum mengirim data.</small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-pm-save" class="btn btn-sm btn-tvri-red fw-bold px-4">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Data Metadata
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Detail & HTML5 Player Modal -->
<div class="modal fade" id="modalPromoDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <div>
                    <span id="pdet-number" class="badge bg-danger me-2">PRM-2026-0001</span>
                    <span id="pdet-status" class="badge bg-light text-dark">Tayang Aktif</span>
                    <h5 id="pdet-title" class="modal-title fw-bold mt-1 mb-0">Detail Materi Promosi</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div id="pdet-player" class="rounded-3 overflow-hidden bg-dark text-white d-flex align-items-center justify-content-center" style="min-height:310px;"></div>
                        <div class="mt-3 p-3 bg-light rounded border small">
                            <div class="fw-bold text-navy mb-1">Deskripsi Materi Promosi</div>
                            <p id="pdet-desc" class="mb-2 text-secondary"></p>
                            <div class="fw-bold text-navy mb-1">Kata Kunci</div>
                            <div id="pdet-keywords" class="d-flex flex-wrap gap-1"></div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <h6 class="fw-bold text-navy border-bottom pb-2 mb-2"><i class="fas fa-circle-info text-danger me-1"></i> Metadata Materi Promo</h6>
                        <table class="table table-sm table-striped small mb-3"><tbody id="pdet-meta"></tbody></table>
                        <div id="pdet-actions" class="d-flex flex-wrap gap-2"></div>
                        <div id="pdet-integrity-audit-box" class="mt-3 d-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Return Modal -->
<div class="modal fade" id="modalPromoReturn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 class="modal-title fw-bold">Konfirmasi Pengembalian Materi Promo</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="handleConfirmPromoReturn(event)">
                <div class="modal-body small vstack gap-3">
                    <input type="hidden" id="pret-id">
                    <div id="pret-info" class="p-2 rounded bg-light border fw-semibold text-navy"></div>
                    <div>
                        <label class="form-label fw-semibold">Tanggal Dikembalikan *</label>
                        <input type="date" id="pret-date" required class="form-control form-control-sm">
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Kondisi Media *</label>
                        <select id="pret-cond" class="form-select form-select-sm">
                            <option value="Baik / Lengkap">Baik / Lengkap</option>
                            <option value="Baik dengan Catatan">Baik dengan Catatan</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea id="pret-notes" rows="2" class="form-control form-control-sm"></textarea>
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

<!-- Role Switcher Modal (9 Promo Jabatan) -->
<div class="modal fade" id="modalPromoSwitchRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-navy text-white">
                <h6 class="modal-title fw-bold"><i class="fas fa-user-shield me-2 text-warning"></i>Login / Ganti Jabatan Bidang Promo (9 Hak Akses)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted mb-2">Pilih akun jabatan Bidang Promo (sandi: <code>tvri2026</code>):</p>
                <div class="row g-2 mb-3">
                    @foreach([
                        ['admin', 'Super Admin', 'Akses penuh sistem'],
                        ['kabid_promo', 'Kepala Bidang Promo', 'Monitoring, laporan & backup'],
                        ['koordinator_promo', 'Koordinator Promo', 'Kelola koleksi, kategori & sirkulasi'],
                        ['tim_kreatif_promo', 'Tim Kreatif Promo', 'Upload materi & konsep promosi'],
                        ['produser_promo', 'Produser Promo', 'Upload & kelola produksi promo'],
                        ['kamerawan_promo', 'Kamerawan Promo', 'Upload video & foto promosi'],
                        ['editor_promo', 'Editor Promo', 'Upload & kelola hasil editing'],
                        ['desainer_grafis', 'Desainer Grafis', 'Upload poster, banner & grafis'],
                        ['dokumentasi_promo', 'Petugas Dokumentasi Promo', 'Kelola arsip, sirkulasi & backup'],
                    ] as $acc)
                        <div class="col-md-4">
                            <button type="button" onclick="fillPromoRoleSwitch('{{ $acc[0] }}')" class="btn btn-outline-secondary btn-sm w-100 text-start">
                                <div class="fw-bold text-navy">{{ $acc[1] }}</div>
                                <div class="text-muted" style="font-size:10px;">user: <strong>{{ $acc[0] }}</strong> — {{ $acc[2] }}</div>
                            </button>
                        </div>
                    @endforeach
                </div>
                <form onsubmit="handlePromoRoleSwitch(event)" class="row g-2 border-top pt-3">
                    <div class="col-md-5"><input type="text" id="prm-switch-user" required class="form-control form-control-sm" placeholder="Username"></div>
                    <div class="col-md-4"><input type="password" id="prm-switch-pass" required class="form-control form-control-sm" placeholder="Kata sandi"></div>
                    <div class="col-md-3"><button type="submit" class="btn btn-tvri-red btn-sm w-100 fw-bold">Masuk Jabatan</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
