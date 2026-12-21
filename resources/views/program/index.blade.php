<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>Bidang Program &amp; Siaran TVRI Maluku — Executive Command Center</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-tvri.png') }}"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --tvri-navy: #0b1f3a;
            --tvri-navy-2: #122d54;
            --tvri-blue: #005aa9;
            --tvri-red: #e50914;
            --hub-bg: #f1f5f9;
        }
        body { background-color: var(--hub-bg); font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #1e293b; }
        .ecc-scroll::-webkit-scrollbar { width: 5px; height: 5px; }
        .ecc-scroll::-webkit-scrollbar-track { background: transparent; }
        .ecc-scroll::-webkit-scrollbar-thumb { background: rgba(148,163,184,0.35); border-radius: 4px; }
        .ecc-sidebar-bg { background: linear-gradient(180deg, #091a32 0%, #0d2547 100%); }
        .ecc-nav-btn { color: #cbd5e1 !important; border-radius: 8px; }
        .ecc-nav-btn:hover { background: rgba(255,255,255,0.09) !important; color: #ffffff !important; }
        .ecc-nav-active {
            background: linear-gradient(90deg, rgba(229,9,20,0.92) 0%, rgba(229,9,20,0.68) 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(229,9,20,0.28);
            border-left: none !important;
        }
        .ecc-nav-active i { color: #ffffff !important; }

        /* Unified TVRI Light Dashboard Theme for Program Workspace & Modals */
        .tvri-light-workspace [class*="bg-[#0d2247]"],
        .tvri-light-workspace [class*="bg-[#0c1f40]"],
        [id^="modal-"] [class*="bg-[#0c1f40]"] {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        }
        .tvri-light-workspace [class*="bg-[#081734]"],
        .tvri-light-workspace [class*="bg-[#071633]"],
        .tvri-light-workspace [class*="bg-[#06132b]"],
        [id^="modal-"] [class*="bg-[#071633]"],
        [id^="modal-"] [class*="bg-[#06132b]"] {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
        }
        .tvri-light-workspace [class*="from-[#0d2858]"] {
            background: #ffffff !important;
            border-left: 4px solid #e50914 !important;
            border-color: #e2e8f0 !important;
        }
        .tvri-light-workspace input,
        .tvri-light-workspace select,
        .tvri-light-workspace textarea,
        [id^="modal-"] input,
        [id^="modal-"] select,
        [id^="modal-"] textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        .tvri-light-workspace input::placeholder,
        .tvri-light-workspace textarea::placeholder,
        [id^="modal-"] input::placeholder,
        [id^="modal-"] textarea::placeholder {
            color: #94a3b8 !important;
        }
        .tvri-light-workspace .text-white,
        [id^="modal-"] .text-white {
            color: #0b1f3a !important;
        }
        .tvri-light-workspace button.bg-red-600,
        .tvri-light-workspace a.bg-red-600,
        .tvri-light-workspace .tvri-keep-white,
        [id^="modal-"] .tvri-keep-white {
            color: #ffffff !important;
        }
        .tvri-light-workspace .tvri-navy-header {
            background-color: #0b1f3a !important;
            color: #ffffff !important;
        }
        .tvri-light-workspace .tvri-navy-header h3,
        .tvri-light-workspace .tvri-navy-header .tvri-keep-white {
            color: #ffffff !important;
        }
        .tvri-light-workspace .tvri-navy-header p {
            color: rgba(255, 255, 255, 0.72) !important;
        }
        .tvri-light-workspace [class*="text-blue-100"],
        .tvri-light-workspace [class*="text-blue-200"],
        [id^="modal-"] [class*="text-blue-100"],
        [id^="modal-"] [class*="text-blue-200"] {
            color: #334155 !important;
        }
        .tvri-light-workspace [class*="text-blue-300"],
        [id^="modal-"] [class*="text-blue-300"] {
            color: #64748b !important;
        }
        .tvri-light-workspace [class*="text-cyan-300"],
        .tvri-light-workspace [class*="text-cyan-400"],
        [id^="modal-"] [class*="text-cyan-300"],
        [id^="modal-"] [class*="text-cyan-400"] {
            color: #005aa9 !important;
        }
        .tvri-light-workspace [class*="text-amber-300"],
        .tvri-light-workspace [class*="text-amber-400"] {
            color: #d97706 !important;
        }
        .tvri-light-workspace [class*="text-emerald-300"],
        .tvri-light-workspace [class*="text-emerald-400"] {
            color: #059669 !important;
        }
        .tvri-light-workspace [class*="text-red-300"],
        .tvri-light-workspace [class*="text-red-400"] {
            color: #dc2626 !important;
        }
        .tvri-light-workspace [class*="border-blue-800"],
        .tvri-light-workspace [class*="border-blue-900"],
        .tvri-light-workspace [class*="border-blue-700"],
        [id^="modal-"] [class*="border-blue-800"],
        [id^="modal-"] [class*="border-blue-700"] {
            border-color: #e2e8f0 !important;
        }
        .tvri-light-workspace [class*="divide-blue-900"] > :not([hidden]) ~ :not([hidden]) {
            border-color: #e2e8f0 !important;
        }
        .tvri-light-workspace tr[class*="hover:bg-blue-900"]:hover {
            background-color: #f8fafc !important;
        }
        .tvri-light-workspace thead {
            background-color: #f8fafc !important;
            color: #475569 !important;
        }
        .tvri-light-workspace .bg-cyan-500,
        [id^="modal-"] .bg-cyan-500 {
            background-color: #0b1f3a !important;
            color: #ffffff !important;
        }
        .tvri-light-workspace .bg-cyan-500:hover,
        [id^="modal-"] .bg-cyan-500:hover {
            background-color: #122d54 !important;
        }
        .tvri-light-workspace .bg-emerald-500 {
            background-color: #e50914 !important;
            color: #ffffff !important;
        }
        .tvri-light-workspace .bg-emerald-500:hover {
            background-color: #c20812 !important;
        }
        .tvri-light-workspace .bg-emerald-500 i,
        .tvri-light-workspace .bg-emerald-500 span,
        .tvri-light-workspace .bg-cyan-500 i,
        .tvri-light-workspace .bg-cyan-500 span {
            color: #ffffff !important;
        }
        .tvri-light-workspace .bg-amber-500 {
            background-color: #0b1f3a !important;
            color: #ffffff !important;
        }
        .tvri-light-workspace .bg-amber-500:hover {
            background-color: #122d54 !important;
        }
        .tvri-light-workspace .kpi-card-light {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .tvri-light-workspace .kpi-card-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(11, 31, 58, 0.08) !important;
        }
    </style>
</head>
<body class="bg-[#f1f5f9] text-[#1e293b] antialiased min-h-screen">

    {{-- ================= PROGRAM AUTH GATEKEEPER (UNIFIED TVRI STYLE) ================= --}}
    <div id="ecc-auth-screen" class="{{ $isAuthenticated ? 'hidden' : 'flex' }} fixed inset-0 z-[150] items-center justify-center p-4 overflow-y-auto" style="background: radial-gradient(circle at top left, #123363, #071428 70%);">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-6 text-center bg-[#0b1f3a] border-b-[3px] border-[#e50914]">
                <div class="inline-flex items-center justify-center bg-white rounded-lg px-3 py-1.5 mb-2 shadow-sm">
                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-8 w-auto object-contain">
                </div>
                <div class="text-[10px] font-bold uppercase tracking-[0.15em] text-[#e50914]">Program Digital Archive Management System</div>
                <h1 class="text-lg font-extrabold text-white mt-1">Arsip Audio Visual Bidang Program TVRI Maluku</h1>
                <p class="text-xs text-slate-300 mt-1">Masuk sesuai jabatan untuk mengakses modul kerja program.</p>
            </div>

            <div class="p-6 space-y-4 bg-white">
                <form id="ecc-login-form" onsubmit="handleEccGateLogin(event)" class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Username Pegawai</label>
                        <input type="text" id="ecc-gate-user" required placeholder="admin / kabid / ketuatim / produser / editor / operator" class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <input type="password" id="ecc-gate-pass" required placeholder="Masukkan kata sandi" class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-slate-900 outline-none focus:border-[#005aa9]">
                    </div>
                    <button type="submit" id="ecc-gate-submit" class="w-full py-2.5 rounded-lg bg-[#e50914] hover:bg-[#c20812] text-white font-extrabold tracking-wide transition-all shadow">
                        Masuk Bidang Program <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </form>

                <div class="pt-3 border-t border-slate-200">
                    <p class="text-[10px] uppercase font-bold tracking-wider text-slate-500 mb-2">Akses Cepat Akun Jabatan (Sandi: tvri2026)</p>
                    <div class="grid grid-cols-2 gap-1.5 text-[11px]">
                        <button type="button" onclick="quickFillGate('admin')" class="text-left px-2.5 py-1.5 rounded bg-slate-50 border border-slate-200 hover:border-[#005aa9] text-slate-700"><span class="font-bold text-[#0b1f3a]">Super Admin</span> <span class="text-[#005aa9]">(admin)</span></button>
                        <button type="button" onclick="quickFillGate('kabid')" class="text-left px-2.5 py-1.5 rounded bg-slate-50 border border-slate-200 hover:border-[#005aa9] text-slate-700"><span class="font-bold text-[#0b1f3a]">Kabid Program</span> <span class="text-[#005aa9]">(kabid)</span></button>
                        <button type="button" onclick="quickFillGate('ketuatim')" class="text-left px-2.5 py-1.5 rounded bg-slate-50 border border-slate-200 hover:border-[#005aa9] text-slate-700"><span class="font-bold text-[#0b1f3a]">Ketua Tim</span> <span class="text-[#005aa9]">(ketuatim)</span></button>
                        <button type="button" onclick="quickFillGate('produser')" class="text-left px-2.5 py-1.5 rounded bg-slate-50 border border-slate-200 hover:border-[#005aa9] text-slate-700"><span class="font-bold text-[#0b1f3a]">Produser</span> <span class="text-[#005aa9]">(produser)</span></button>
                        <button type="button" onclick="quickFillGate('editor')" class="text-left px-2.5 py-1.5 rounded bg-slate-50 border border-slate-200 hover:border-[#005aa9] text-slate-700"><span class="font-bold text-[#0b1f3a]">Editor</span> <span class="text-[#005aa9]">(editor)</span></button>
                        <button type="button" onclick="quickFillGate('operator')" class="text-left px-2.5 py-1.5 rounded bg-slate-50 border border-slate-200 hover:border-[#005aa9] text-slate-700"><span class="font-bold text-[#0b1f3a]">Operator</span> <span class="text-[#005aa9]">(operator)</span></button>
                    </div>
                </div>

                <div class="text-center pt-1">
                    <a href="{{ route('dokpus.index') }}" class="text-xs text-slate-500 hover:text-[#0b1f3a] transition-colors"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Portal Utama</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MAIN UNIFIED TVRI PROGRAM SHELL ================= --}}
    <div id="ecc-app-shell" class="{{ $isAuthenticated ? 'flex' : 'hidden' }} min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <div id="ecc-sidebar-backdrop" onclick="toggleEccSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        <!-- Left Navy Sidebar (Unified with Berita / KMB / Promo) -->
        <aside id="ecc-sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-[268px] shrink-0 ecc-sidebar-bg shadow-lg flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <!-- Brand -->
            <div class="p-3 border-b border-white/10 flex items-center gap-2.5">
                <div class="bg-white rounded px-2 py-1 shrink-0 shadow-sm">
                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-[26px] w-auto object-contain">
                </div>
                <div class="min-w-0">
                    <div class="text-[12px] font-bold text-white truncate">BIDANG PROGRAM</div>
                    <div class="text-[9.5px] font-bold uppercase tracking-[0.08em] text-[#e50914] truncate">PROGRAM DIGITAL ARCHIVE</div>
                </div>
            </div>

            <!-- 13 Module Navigation -->
            <nav class="flex-1 overflow-y-auto p-2 space-y-0.5 text-[12.5px] ecc-scroll">
                <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-[0.1em] text-[#93c5fd]/85">Utama</div>
                <button onclick="switchEccModule('dashboard')" id="nav-ecc-dashboard" class="ecc-nav-btn ecc-nav-active w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-gauge-high w-4 text-center"></i>
                    <span>Dashboard</span>
                </button>
                <button onclick="switchEccModule('monitoring')" id="nav-ecc-monitoring" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-film w-4 text-center"></i>
                    <span>Arsip Program</span>
                </button>

                <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-[0.1em] text-[#93c5fd]/85">Alur Produksi &amp; Siaran</div>
                <button onclick="switchEccModule('perencanaan')" id="nav-ecc-perencanaan" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-clipboard-list w-4 text-center"></i>
                    <span>Perencanaan</span>
                </button>
                <button onclick="switchEccModule('produksi')" id="nav-ecc-produksi" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-clapperboard w-4 text-center"></i>
                    <span>Pra Produksi &amp; Produksi</span>
                </button>
                <button onclick="switchEccModule('pasca-qc')" id="nav-ecc-pasca-qc" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-sliders w-4 text-center"></i>
                    <span>Pasca Produksi &amp; QC</span>
                </button>
                <button onclick="switchEccModule('penayangan')" id="nav-ecc-penayangan" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-tower-broadcast w-4 text-center"></i>
                    <span>Penayangan &amp; Jadwal</span>
                </button>
                <button onclick="switchEccModule('evaluasi')" id="nav-ecc-evaluasi" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-award w-4 text-center"></i>
                    <span>Evaluasi Program</span>
                </button>
                <button onclick="switchEccModule('kalender')" id="nav-ecc-kalender" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-calendar-days w-4 text-center"></i>
                    <span>Kalender Program</span>
                </button>

                <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-[0.1em] text-[#93c5fd]/85">Kearsipan, Bukti Tayang &amp; Laporan</div>
                <button onclick="switchEccModule('kearsipan')" id="nav-ecc-kearsipan" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-folder-tree w-4 text-center"></i>
                    <span>Dashboard Kearsipan</span>
                </button>
                <button onclick="switchEccModule('tambah-paket')" id="nav-ecc-tambah-paket" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-box-archive w-4 text-center"></i>
                    <span>Tambah Paket</span>
                </button>
                <button onclick="switchEccModule('unggah')" id="nav-ecc-unggah" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-cloud-arrow-up w-4 text-center"></i>
                    <span>Upload Arsip Baru</span>
                </button>
                <button onclick="switchEccModule('bukti-tayang')" id="nav-ecc-bukti-tayang" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-circle-check w-4 text-center"></i>
                    <span>Bukti Tayang</span>
                </button>
                <button onclick="switchEccModule('metadata')" id="nav-ecc-metadata" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-microchip w-4 text-center"></i>
                    <span>MetaData</span>
                </button>
                <button onclick="switchEccModule('laporan')" id="nav-ecc-laporan" class="ecc-nav-btn w-full flex items-center gap-2.5 px-3 py-2 transition-all font-medium text-left">
                    <i class="fas fa-file-pdf w-4 text-center"></i>
                    <span>Arsip &amp; Laporan</span>
                </button>
            </nav>

            <!-- Back to Main Portal -->
            <div class="p-3 border-t border-white/10">
                <a href="{{ route('dokpus.index') }}" class="w-full flex items-center justify-center gap-2 px-3 py-1.5 rounded border border-white/40 hover:bg-white hover:text-[#0b1f3a] text-xs font-semibold text-white transition-colors">
                    <i class="fas fa-arrow-left"></i> Kembali ke Portal Utama
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top White Command Navbar with Red TVRI Accent (Unified with Berita / KMB / Promo) -->
            <header class="sticky top-0 z-30 bg-white border-b-[3px] border-[#e50914] px-4 lg:px-6 py-2 flex items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleEccSidebar()" class="lg:hidden px-2.5 py-1.5 rounded border border-slate-300 text-slate-600 hover:bg-slate-100">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 id="ecc-header-title" class="text-sm sm:text-[15px] font-bold text-[#0b1f3a] truncate">Dashboard Arsip Bidang Program</h2>
                            <span class="hidden sm:inline-block text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#e50914] text-white">TVRI MALUKU</span>
                        </div>
                        <p id="ecc-header-subtitle" class="text-[11px] text-slate-500 truncate">Program Digital Archive Management System</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <div class="hidden xl:flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-2.5 py-1.5 rounded text-[11px] font-mono text-[#0b1f3a]">
                        <i class="fas fa-clock text-[#e50914]"></i>
                        <span id="ecc-live-clock">--:--:-- WIT</span>
                    </div>

                    <button onclick="switchEccModule('metadata')" class="hidden md:inline-flex items-center gap-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold px-3 py-1.5 rounded transition-colors">
                        <i class="fas fa-magnifying-glass text-[#0b1f3a]"></i> Cari Arsip
                    </button>

                    <a href="https://drive.google.com/drive/folders/1R11zClRK82RG12eFRsO9Hv0RCKFQLHM9" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 bg-[#e50914] hover:bg-[#c20812] text-white text-xs font-bold px-3 py-1.5 rounded transition-colors shadow-sm">
                        <i class="fas fa-file-pdf"></i> <span>Data Materi Digital</span>
                    </a>

                    <!-- Active User & Jabatan Pill -->
                    <button onclick="openModal('modal-switch-role')" class="flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 px-2.5 py-1 rounded text-left transition-colors" title="Klik untuk ganti akun / jabatan">
                        <div class="w-7 h-7 rounded-full bg-[#0b1f3a]/10 flex items-center justify-center text-[#0b1f3a] text-xs font-bold">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="hidden md:block leading-tight">
                            <div id="ecc-user-name" class="text-xs font-bold text-[#0b1f3a] max-w-[140px] truncate">-</div>
                            <div id="ecc-user-role" class="text-[10px] font-semibold text-slate-500">-</div>
                        </div>
                        <i class="fas fa-chevron-down text-[10px] text-slate-400 hidden md:inline"></i>
                    </button>

                    <button onclick="handleEccLogout()" class="px-2.5 py-1.5 rounded border border-red-300 hover:bg-red-50 text-[#e50914] transition-colors" title="Keluar">
                        <i class="fas fa-right-from-bracket text-xs"></i>
                    </button>
                </div>
            </header>

            <!-- Active Module Content -->
            <main class="flex-1 p-4 lg:p-6 tvri-light-workspace">
                @include('program.partials.modules-part1')
                @include('program.partials.modules-part2')
            </main>

            <!-- Footer Strip -->
            <footer class="px-6 py-3 border-t border-slate-200 bg-white flex flex-col sm:flex-row justify-between items-center gap-2 text-[11px] text-slate-500">
                <span>&copy; {{ now()->format('Y') }} LPP TVRI Stasiun Maluku — Arsip Audio Visual Bidang Program &amp; Siaran</span>
                <span class="text-[#e50914] font-semibold"><i class="fas fa-shield-halved mr-1"></i> Program Digital Archive Management System</span>
            </footer>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="ecc-toast" class="fixed bottom-5 right-5 z-[200] bg-[#0b1f3a] border border-slate-700 text-white px-4 py-3 rounded-xl shadow-2xl flex items-center gap-2.5 text-xs font-semibold transform translate-y-24 opacity-0 pointer-events-none transition-all duration-300">
        <i id="ecc-toast-icon" class="fas fa-circle-info text-amber-400"></i>
        <span id="ecc-toast-msg"></span>
    </div>

    @include('program.partials.scripts')
</body>
</html>
