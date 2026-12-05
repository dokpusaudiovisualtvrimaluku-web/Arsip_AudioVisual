<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Arsip Audio Visual Bidang Unit Kerja KMB TVRI Maluku — KMB Digital Archive</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-tvri.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --tvri-navy: #0b1f3a;
            --tvri-navy-2: #122d54;
            --tvri-red: #e50914;
            --hub-bg: #f1f5f9;
        }
        body { background-color: var(--hub-bg); font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #1e293b; }
        .bg-navy { background-color: var(--tvri-navy) !important; }
        .text-navy { color: var(--tvri-navy) !important; }
        .bg-navy-subtle { background-color: rgba(11, 31, 58, 0.1) !important; }
        .btn-tvri-navy { background-color: var(--tvri-navy); color: #fff; border: 1px solid var(--tvri-navy); }
        .btn-tvri-navy:hover { background-color: var(--tvri-navy-2); color: #fff; }
        .btn-tvri-red { background-color: var(--tvri-red); color: #fff; border: 1px solid var(--tvri-red); }
        .btn-tvri-red:hover { background-color: #c20812; color: #fff; }

        .kmb-sidebar {
            width: 268px;
            min-height: 100vh;
            background: linear-gradient(180deg, #091a32 0%, #0d2547 100%);
            color: #cbd5e1;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 1030;
            transition: transform 0.25s ease;
        }
        @media (max-width: 991.98px) {
            .kmb-sidebar { position: fixed; left: 0; top: 0; transform: translateX(-100%); }
            .kmb-sidebar.show { transform: translateX(0); }
        }
        .sidebar-scroll { overflow-y: auto; flex: 1; }
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

        .kmb-nav-item {
            width: 100%;
            border: 0;
            background: transparent;
            color: #cbd5e1;
            font-size: 12.5px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
            transition: all 0.15s ease;
        }
        .kmb-nav-item:hover { background: rgba(255,255,255,0.09); color: #ffffff; }
        .kmb-nav-item.active {
            background: linear-gradient(90deg, rgba(229,9,20,0.92) 0%, rgba(229,9,20,0.68) 100%);
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(229,9,20,0.28);
        }
        .kmb-nav-group {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #93c5fd;
            font-weight: 700;
            padding: 10px 12px 4px;
            opacity: 0.85;
        }
        .kpi-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 18px;
        }
        .kmb-kpi-card { transition: transform 0.15s ease, box-shadow 0.15s ease; }
        .kmb-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(11,31,58,0.08) !important; }
        .kmb-thumb { height: 155px; object-fit: cover; background: #0b1f3a; }
    </style>
</head>
<body>

    {{-- ================= KMB AUTH GATEKEEPER ================= --}}
    <div id="kmb-auth-gate" class="{{ $isAuthenticated ? 'd-none' : 'd-flex' }} position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3 overflow-auto" style="z-index:2000; background: radial-gradient(circle at top left, #123363, #071428 70%);">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 520px; width:100%;">
            <div class="bg-navy text-white p-4 text-center border-bottom border-danger border-3">
                <div class="d-inline-flex bg-white rounded-3 px-3 py-1 mb-2 shadow-sm">
                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" style="height:34px; width:auto;">
                </div>
                <div class="text-uppercase fw-bold text-danger small" style="letter-spacing:0.14em; font-size:10px;">KMB Digital Audio Visual Archive Management System</div>
                <h5 class="fw-bold mb-1 mt-1">Arsip Audio Visual Bidang Unit Kerja KMB TVRI Maluku</h5>
                <small class="text-white-50">Masuk sesuai jabatan Bidang Unit Kerja KMB.</small>
            </div>
            <div class="card-body p-4 bg-white">
                <form onsubmit="handleKmbGateLogin(event)" class="vstack gap-3 small">
                    <div>
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" id="kmb-gate-user" required class="form-control" placeholder="admin / kabid_kmb / koordinator_kmb / produser_kmb...">
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        <input type="password" id="kmb-gate-pass" required class="form-control" placeholder="Masukkan kata sandi">
                    </div>
                    <button type="submit" class="btn btn-tvri-red fw-bold py-2">Masuk KMB Digital Archive <i class="fas fa-arrow-right ms-1"></i></button>
                </form>

                <hr class="my-3">
                <div class="small text-muted fw-bold mb-2" style="font-size:11px;">AKUN DEMO JABATAN KMB (Sandi: <code>tvri2026</code>):</div>
                <div class="row g-1">
                    @foreach([
                        ['admin', 'Super Admin'],
                        ['kabid_kmb', 'Kepala Bidang KMB'],
                        ['koordinator_kmb', 'Koordinator KMB'],
                        ['produser_kmb', 'Produser KMB'],
                        ['tim_produksi_kmb', 'Tim Produksi'],
                        ['kamerawan_kmb', 'Kamerawan'],
                        ['editor_kmb', 'Editor'],
                        ['dokumentasi_kmb', 'Dokumentasi'],
                    ] as $acc)
                        <div class="col-6 col-sm-3">
                            <button type="button" onclick="quickFillKmbGate('{{ $acc[0] }}')" class="btn btn-light border btn-sm w-100 text-start py-1 px-2" style="font-size:10px;">
                                <div class="fw-bold text-navy text-truncate">{{ $acc[1] }}</div>
                                <div class="text-muted text-truncate">{{ $acc[0] }}</div>
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('dokpus.index') }}" class="text-decoration-none small fw-semibold text-navy"><i class="fas fa-arrow-left me-1"></i> Kembali ke Portal Utama</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MAIN TOMA-INSPIRED KMB SHELL ================= --}}
    <div id="kmb-app-shell" class="{{ $isAuthenticated ? 'd-flex' : 'd-none' }} min-vh-100">
        <div id="kmb-sidebar-backdrop" onclick="toggleKmbSidebar()" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-none d-lg-none" style="z-index:1025;"></div>

        <!-- Left Navy Sidebar -->
        <aside id="kmb-sidebar" class="kmb-sidebar shadow">
            <div class="p-3 border-bottom border-white border-opacity-10 d-flex align-items-center gap-2">
                <div class="bg-white rounded px-2 py-1 flex-shrink-0">
                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" style="height:26px; width:auto;">
                </div>
                <div class="overflow-hidden">
                    <div class="fw-bold text-white text-truncate" style="font-size:12px;">UNIT KERJA KMB</div>
                    <div class="text-danger fw-bold text-truncate" style="font-size:9.5px; letter-spacing:0.08em;">KMB DIGITAL ARCHIVE</div>
                </div>
            </div>

            <div class="sidebar-scroll p-2">
                <div class="kmb-nav-group">Utama</div>
                <button onclick="switchKmbModule('dashboard')" id="knav-dashboard" class="kmb-nav-item active"><i class="fas fa-gauge-high fa-fw"></i> Dashboard</button>

                <div class="kmb-nav-group">Koleksi Media &amp; Produksi KMB</div>
                <button onclick="switchKmbModule('video')" id="knav-video" class="kmb-nav-item"><i class="fas fa-film fa-fw"></i> Arsip Video KMB</button>
                <button onclick="switchKmbModule('produksi')" id="knav-produksi" class="kmb-nav-item"><i class="fas fa-clapperboard fa-fw"></i> Arsip Produksi KMB</button>
                <button onclick="switchKmbModule('kegiatan')" id="knav-kegiatan" class="kmb-nav-item"><i class="fas fa-calendar-check fa-fw"></i> Arsip Kegiatan</button>
                <button onclick="switchKmbModule('live_production')" id="knav-live_production" class="kmb-nav-item"><i class="fas fa-tower-broadcast fa-fw"></i> Arsip Live Production</button>
                <button onclick="switchKmbModule('wawancara')" id="knav-wawancara" class="kmb-nav-item"><i class="fas fa-headset fa-fw"></i> Arsip Wawancara</button>
                <button onclick="switchKmbModule('dokumenter')" id="knav-dokumenter" class="kmb-nav-item"><i class="fas fa-photo-film fa-fw"></i> Arsip Dokumenter</button>

                <div class="kmb-nav-group">Klasifikasi &amp; Eksplorasi</div>
                <button onclick="switchKmbModule('pencarian')" id="knav-pencarian" class="kmb-nav-item"><i class="fas fa-magnifying-glass fa-fw"></i> Pencarian Arsip</button>
                <button onclick="switchKmbModule('kategori')" id="knav-kategori" class="kmb-nav-item"><i class="fas fa-box-archive fa-fw"></i> Tambah Paket</button>
                <button onclick="switchKmbModule('folder')" id="knav-folder" class="kmb-nav-item"><i class="fas fa-folder-tree fa-fw"></i> Folder Paket</button>
                <button onclick="switchKmbModule('upload')" id="knav-upload" class="kmb-nav-item"><i class="fas fa-cloud-arrow-up fa-fw"></i> Upload Arsip Baru</button>

                <div class="kmb-nav-group">Sirkulasi, Laporan &amp; Admin</div>
                <button onclick="switchKmbModule('laporan')" id="knav-laporan" class="kmb-nav-item"><i class="fas fa-file-pdf fa-fw"></i> Laporan Arsip</button>
                <button onclick="switchKmbModule('bukti_tayang')" id="knav-bukti_tayang" class="kmb-nav-item"><i class="fas fa-circle-check fa-fw"></i> Bukti Tayang</button>
                <button onclick="switchKmbModule('metadata')" id="knav-metadata" class="kmb-nav-item"><i class="fas fa-microchip fa-fw"></i> Metadata</button>
            </div>

            <div class="p-3 border-top border-white border-opacity-10">
                <a href="{{ route('dokpus.index') }}" class="btn btn-sm btn-outline-light w-100 fw-semibold">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Portal Utama
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="bg-white border-bottom border-3 border-danger sticky-top px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-2 shadow-sm" style="z-index:1020;">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <button onclick="toggleKmbSidebar()" class="btn btn-sm btn-outline-secondary d-lg-none"><i class="fas fa-bars"></i></button>
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-2">
                            <h6 id="kmb-header-title" class="mb-0 fw-bold text-navy text-truncate">Dashboard Arsip Bidang Unit Kerja KMB</h6>
                            <span class="badge bg-danger d-none d-sm-inline">KMB TVRI MALUKU</span>
                        </div>
                        <small id="kmb-header-subtitle" class="text-muted d-block text-truncate" style="font-size:11px;">KMB Digital Audio Visual Archive Management System</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <button onclick="switchKmbModule('pencarian')" class="btn btn-sm btn-light border d-none d-md-inline-flex align-items-center gap-1">
                        <i class="fas fa-search text-navy"></i> <span class="small">Cari Arsip</span>
                    </button>
                    <a href="https://drive.google.com/drive/folders/1mHKEiXunWpAFLjtnmV-PLb1vEYgVCT_v" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-tvri-red d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="fas fa-file-pdf"></i> <span class="small fw-bold">Data Digital Audio-Visual</span>
                    </a>
                    <button data-bs-toggle="modal" data-bs-target="#modalKmbSwitchRole" class="btn btn-sm btn-light border d-flex align-items-center gap-2 text-start">
                        <i class="fas fa-user-shield text-navy"></i>
                        <div class="d-none d-md-block lh-1">
                            <div id="kmb-user-name" class="fw-bold text-navy" style="font-size:11.5px;">-</div>
                            <div id="kmb-user-role" class="text-danger fw-semibold" style="font-size:10px;">-</div>
                        </div>
                    </button>
                    <button onclick="handleKmbLogout()" class="btn btn-sm btn-outline-danger" title="Keluar"><i class="fas fa-sign-out-alt"></i></button>
                </div>
            </header>

            <main class="flex-grow-1 p-3 p-lg-4">
                @include('kmb.partials.views-part1')
                @include('kmb.partials.views-part2')
            </main>

            <footer class="bg-white border-top px-4 py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                <span>&copy; 2026 LPP TVRI Stasiun Maluku — Arsip Audio Visual Bidang Unit Kerja KMB</span>
                <span><i class="fas fa-shield-halved text-danger me-1"></i> KMB Digital Audio Visual Archive Management System</span>
            </footer>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:2100;">
        <div id="kmbToast" class="toast align-items-center text-bg-dark border-0" role="alert">
            <div class="d-flex">
                <div id="kmbToastBody" class="toast-body small fw-semibold"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('kmb.partials.scripts')
</body>
</html>
