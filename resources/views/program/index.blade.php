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
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .ecc-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .ecc-scroll::-webkit-scrollbar-track { background: #071633; }
        .ecc-scroll::-webkit-scrollbar-thumb { background: #1e3a6d; border-radius: 4px; }
        .ecc-scroll::-webkit-scrollbar-thumb:hover { background: #22d3ee; }
        .ecc-nav-active {
            background: linear-gradient(90deg, rgba(6,182,212,0.22) 0%, rgba(14,116,144,0.06) 100%);
            border-left: 3px solid #22d3ee;
            color: #ffffff !important;
        }
    </style>
</head>
<body class="bg-[#06132b] text-slate-100 antialiased min-h-screen">

    {{-- ================= ECC AUTH GATEKEEPER (IF NOT LOGGED IN) ================= --}}
    <div id="ecc-auth-screen" class="{{ $isAuthenticated ? 'hidden' : 'flex' }} fixed inset-0 z-[150] items-center justify-center bg-[#051026] p-4 overflow-y-auto" style="background-image: radial-gradient(circle at 20% 20%, rgba(0, 90, 169, 0.35), transparent 45%), radial-gradient(circle at 80% 80%, rgba(6, 182, 212, 0.18), transparent 45%);">
        <div class="w-full max-w-md bg-[#0b1d3d] border border-blue-800/80 rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-6 text-center bg-[#081630] border-b border-blue-800/70">
                <div class="inline-flex items-center justify-center bg-white rounded-lg px-3 py-1.5 mb-3 shadow-md">
                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-8 w-auto object-contain">
                </div>
                <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-cyan-400">TVRI Maluku Executive Command Center</div>
                <h1 class="text-lg font-extrabold text-white mt-1">Bidang Program &amp; Siaran</h1>
                <p class="text-xs text-blue-300 mt-1">Masuk sesuai jabatan untuk mengakses modul kerja program.</p>
            </div>

            <div class="p-6 space-y-4">
                <form id="ecc-login-form" onsubmit="handleEccGateLogin(event)" class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Username Pegawai</label>
                        <input type="text" id="ecc-gate-user" required placeholder="admin / kabid / ketuatim / produser / editor / operator" class="w-full bg-[#06132b] border border-blue-700/80 rounded-lg px-3.5 py-2.5 text-white outline-none focus:border-cyan-400">
                    </div>
                    <div>
                        <label class="block font-semibold text-blue-200 mb-1">Kata Sandi</label>
                        <input type="password" id="ecc-gate-pass" required placeholder="Masukkan kata sandi" class="w-full bg-[#06132b] border border-blue-700/80 rounded-lg px-3.5 py-2.5 text-white outline-none focus:border-cyan-400">
                    </div>
                    <button type="submit" id="ecc-gate-submit" class="w-full py-2.5 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-[#051229] font-extrabold tracking-wide transition-all shadow-lg">
                        Masuk Command Center <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </form>

                <div class="pt-3 border-t border-blue-800/70">
                    <p class="text-[10px] uppercase font-bold tracking-wider text-blue-300 mb-2">Akses Cepat Akun Jabatan (Sandi: tvri2026)</p>
                    <div class="grid grid-cols-2 gap-1.5 text-[11px]">
                        <button type="button" onclick="quickFillGate('admin')" class="text-left px-2.5 py-1.5 rounded bg-[#071633] border border-blue-800 hover:border-cyan-400 text-blue-100"><span class="font-bold text-white">Super Admin</span> <span class="text-cyan-400">(admin)</span></button>
                        <button type="button" onclick="quickFillGate('kabid')" class="text-left px-2.5 py-1.5 rounded bg-[#071633] border border-blue-800 hover:border-cyan-400 text-blue-100"><span class="font-bold text-white">Kabid Program</span> <span class="text-cyan-400">(kabid)</span></button>
                        <button type="button" onclick="quickFillGate('ketuatim')" class="text-left px-2.5 py-1.5 rounded bg-[#071633] border border-blue-800 hover:border-cyan-400 text-blue-100"><span class="font-bold text-white">Ketua Tim</span> <span class="text-cyan-400">(ketuatim)</span></button>
                        <button type="button" onclick="quickFillGate('produser')" class="text-left px-2.5 py-1.5 rounded bg-[#071633] border border-blue-800 hover:border-cyan-400 text-blue-100"><span class="font-bold text-white">Produser</span> <span class="text-cyan-400">(produser)</span></button>
                        <button type="button" onclick="quickFillGate('editor')" class="text-left px-2.5 py-1.5 rounded bg-[#071633] border border-blue-800 hover:border-cyan-400 text-blue-100"><span class="font-bold text-white">Editor</span> <span class="text-cyan-400">(editor)</span></button>
                        <button type="button" onclick="quickFillGate('operator')" class="text-left px-2.5 py-1.5 rounded bg-[#071633] border border-blue-800 hover:border-cyan-400 text-blue-100"><span class="font-bold text-white">Operator</span> <span class="text-cyan-400">(operator)</span></button>
                    </div>
                </div>

                <div class="text-center pt-1">
                    <a href="{{ route('dokpus.index') }}" class="text-xs text-blue-300 hover:text-cyan-300 transition-colors"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Portal Arsip Audio Visual</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MAIN EXECUTIVE COMMAND CENTER SHELL ================= --}}
    <div id="ecc-app-shell" class="{{ $isAuthenticated ? 'flex' : 'hidden' }} min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <div id="ecc-sidebar-backdrop" onclick="toggleEccSidebar()" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden"></div>

        <!-- Left Navy Sidebar -->
        <aside id="ecc-sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-[#081734] border-r border-blue-900/80 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <!-- Brand -->
            <div class="px-4 py-4 border-b border-blue-900/80 flex items-center gap-3">
                <div class="bg-white rounded-md px-2 py-1 shrink-0 shadow-sm">
                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-7 w-auto object-contain">
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-cyan-400 leading-tight">Command Center</div>
                    <div class="text-xs font-extrabold text-white truncate">Bidang Program &amp; Siaran</div>
                </div>
            </div>

            <!-- 11 Module Navigation -->
            <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-0.5 text-xs ecc-scroll">
                <div class="px-3 pt-1 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-400/80">Utama &amp; Monitoring</div>
                <button onclick="switchEccModule('dashboard')" id="nav-ecc-dashboard" class="ecc-nav-btn ecc-nav-active w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-chart-line w-4 text-center text-cyan-400"></i>
                    <span>Dashboard Program</span>
                </button>
                <button onclick="switchEccModule('monitoring')" id="nav-ecc-monitoring" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-satellite-dish w-4 text-center text-cyan-400"></i>
                    <span>Monitoring ECC</span>
                </button>

                <div class="px-3 pt-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-400/80">Alur Produksi &amp; Siaran</div>
                <button onclick="switchEccModule('perencanaan')" id="nav-ecc-perencanaan" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-clipboard-list w-4 text-center text-blue-300"></i>
                    <span>Perencanaan</span>
                </button>
                <button onclick="switchEccModule('produksi')" id="nav-ecc-produksi" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-clapperboard w-4 text-center text-amber-400"></i>
                    <span>Pra Produksi &amp; Produksi</span>
                </button>
                <button onclick="switchEccModule('pasca-qc')" id="nav-ecc-pasca-qc" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-sliders w-4 text-center text-emerald-400"></i>
                    <span>Pasca Produksi &amp; QC</span>
                </button>
                <button onclick="switchEccModule('penayangan')" id="nav-ecc-penayangan" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-tower-broadcast w-4 text-center text-red-400"></i>
                    <span>Penayangan &amp; Jadwal</span>
                </button>
                <button onclick="switchEccModule('evaluasi')" id="nav-ecc-evaluasi" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-award w-4 text-center text-amber-300"></i>
                    <span>Evaluasi Program</span>
                </button>
                <button onclick="switchEccModule('kalender')" id="nav-ecc-kalender" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-calendar-days w-4 text-center text-cyan-300"></i>
                    <span>Kalender Program</span>
                </button>

                <div class="px-3 pt-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-400/80">Kearsipan &amp; Laporan</div>
                <button onclick="switchEccModule('metadata')" id="nav-ecc-metadata" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-microchip w-4 text-center text-cyan-300"></i>
                    <span>MetaData</span>
                </button>
                <button onclick="switchEccModule('bukti-tayang')" id="nav-ecc-bukti-tayang" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-circle-check w-4 text-center text-emerald-400"></i>
                    <span>Bukti Tayang</span>
                </button>
                <button onclick="switchEccModule('laporan')" id="nav-ecc-laporan" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-file-pdf w-4 text-center text-red-400"></i>
                    <span>Arsip &amp; Laporan</span>
                </button>
                <button onclick="switchEccModule('kearsipan')" id="nav-ecc-kearsipan" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-folder-tree w-4 text-center text-purple-300"></i>
                    <span>Dashboard Kearsipan</span>
                </button>
                <button onclick="switchEccModule('unggah')" id="nav-ecc-unggah" class="ecc-nav-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-200 hover:bg-blue-900/40 hover:text-white transition-all font-medium text-left">
                    <i class="fas fa-cloud-arrow-up w-4 text-center text-cyan-400"></i>
                    <span>Unggah Dokumen</span>
                </button>
            </nav>

            <!-- Back to Main Portal -->
            <div class="p-3 border-t border-blue-900/80 space-y-2">
                <a href="{{ route('dokpus.index') }}" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-[#0d2247] hover:bg-blue-800/70 border border-blue-700/70 text-xs font-bold text-blue-100 transition-colors">
                    <i class="fas fa-arrow-left text-cyan-400"></i> Kembali ke Portal Arsip
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Command Bar -->
            <header class="sticky top-0 z-30 bg-[#081734]/95 backdrop-blur border-b border-blue-900/80 px-4 lg:px-6 h-16 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleEccSidebar()" class="lg:hidden p-2 rounded-lg bg-[#0d2247] border border-blue-800 text-blue-200">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 id="ecc-header-title" class="text-sm sm:text-base font-extrabold text-white truncate">Dashboard Program</h2>
                            <span class="hidden sm:inline-flex items-center gap-1 text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> ECC Live
                            </span>
                        </div>
                        <p id="ecc-header-subtitle" class="text-[11px] text-blue-300/80 truncate">Ringkasan seluruh kegiatan Bidang Program &amp; Siaran TVRI Maluku</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <div class="hidden xl:flex items-center gap-2 bg-[#06132b] border border-blue-800/80 px-3 py-1.5 rounded-lg text-[11px] font-mono text-cyan-300">
                        <i class="fas fa-clock"></i>
                        <span id="ecc-live-clock">--:--:-- WIT</span>
                    </div>

                    <a href="https://drive.google.com/drive/folders/1R11zClRK82RG12eFRsO9Hv0RCKFQLHM9" target="_blank" rel="noopener noreferrer" class="hidden sm:flex items-center gap-1.5 bg-red-600/90 hover:bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition-colors shadow">
                        <i class="fas fa-file-pdf"></i> <span>Data Materi Digital</span>
                    </a>

                    <!-- Active User & Jabatan Pill -->
                    <button onclick="openModal('modal-switch-role')" class="flex items-center gap-2 bg-[#0d2247] hover:bg-[#122d5c] border border-blue-700/80 px-3 py-1.5 rounded-lg text-left transition-colors" title="Klik untuk ganti akun / jabatan">
                        <div class="w-7 h-7 rounded-full bg-cyan-500/20 border border-cyan-400/40 flex items-center justify-center text-cyan-300 text-xs font-bold">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="hidden md:block leading-tight">
                            <div id="ecc-user-name" class="text-xs font-bold text-white max-w-[140px] truncate">-</div>
                            <div id="ecc-user-role" class="text-[10px] font-semibold text-cyan-300">-</div>
                        </div>
                        <i class="fas fa-chevron-down text-[10px] text-blue-300 hidden md:inline"></i>
                    </button>

                    <button onclick="handleEccLogout()" class="p-2 rounded-lg bg-red-500/15 hover:bg-red-500/30 border border-red-500/30 text-red-300 transition-colors" title="Keluar">
                        <i class="fas fa-sign-out-alt text-xs"></i>
                    </button>
                </div>
            </header>

            <!-- Active Module Content -->
            <main class="flex-1 p-4 lg:p-6">
                @include('program.partials.modules-part1')
                @include('program.partials.modules-part2')
            </main>

            <!-- Footer Strip -->
            <footer class="px-6 py-3 border-t border-blue-900/70 bg-[#071530] flex flex-col sm:flex-row justify-between items-center gap-2 text-[11px] text-blue-300/70">
                <span>&copy; 2026 LPP TVRI Stasiun Maluku — Bidang Program &amp; Siaran (Executive Command Center)</span>
                <span class="font-mono text-cyan-400/80">Laravel 12 • Database Sinkron Real-Time</span>
            </footer>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="ecc-toast" class="fixed bottom-5 right-5 z-[200] bg-[#0c2147] border border-cyan-500/50 text-white px-4 py-3 rounded-xl shadow-2xl flex items-center gap-2.5 text-xs font-semibold transform translate-y-24 opacity-0 pointer-events-none transition-all duration-300">
        <i id="ecc-toast-icon" class="fas fa-circle-info text-cyan-400"></i>
        <span id="ecc-toast-msg"></span>
    </div>

    @include('program.partials.scripts')
</body>
</html>
