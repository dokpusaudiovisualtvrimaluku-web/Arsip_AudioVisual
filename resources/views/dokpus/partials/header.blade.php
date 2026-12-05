        <!-- Header / Navbar -->
        <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-ui-border shadow-sm">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center gap-6">
                        <a href="#" onclick="switchTab('beranda'); return false;" class="block hover:opacity-90 transition-opacity flex items-center gap-3">
                            <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-9 w-auto object-contain shrink-0">
                            <div class="h-8 w-px bg-slate-300 hidden sm:block"></div>
                            <span class="font-sports text-base xl:text-xl tracking-wider text-tvri-blue hidden sm:block italic uppercase whitespace-nowrap">Arsip Audio Visual TVRI Maluku</span>
                        </a>

                        <!-- Desktop Navigation -->
                        <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-500">
                            <button onclick="switchTab('beranda')" id="nav-beranda" class="nav-btn text-tvri-blue border-b-2 border-tvri-blue pb-5 mt-5">Beranda</button>
                            <button onclick="switchTab('live')" id="nav-live" class="nav-btn hover:text-tvri-blue transition-colors pb-5 mt-5">Siaran Langsung</button>
                            <button onclick="switchTab('katalog'); filterCatalog('all');" id="nav-katalog" class="nav-btn hover:text-tvri-blue transition-colors pb-5 mt-5">Katalog Video</button>
                            <button onclick="window.open('https://sites.google.com/view/pengaduan-online/pengaduan', '_blank', 'noopener,noreferrer')" class="hover:text-tvri-blue transition-colors pb-5 mt-5">Pengaduan</button>
                        </nav>
                    </div>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-3">
                        <div class="relative hidden md:block">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" placeholder="Cari arsip, tayangan..." oninput="handleGlobalSearch(this.value)" class="bg-slate-100 border border-slate-200 focus:border-tvri-blue rounded-full pl-9 pr-4 py-1.5 text-xs text-slate-700 outline-none w-48 transition-all focus:w-64 focus:bg-white">
                        </div>

                        <!-- Admin Shortcut -->
                        <button onclick="switchTab('admin')" class="relative p-2 rounded-full bg-slate-100 hover:bg-slate-200 transition-colors border border-slate-200 text-slate-600" title="Admin Dashboard">
                            <i class="fas fa-cog text-sm"></i>
                        </button>

                        <button onclick="toggleBookmarkPanel()" class="relative p-2 rounded-full bg-slate-100 hover:bg-slate-200 transition-colors border border-slate-200 text-slate-600" title="Playlist Tersimpan">
                            <i class="fas fa-bookmark text-sm"></i>
                            <span id="bookmark-badge" class="absolute -top-1 -right-1 bg-tvri-red text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold hidden">0</span>
                        </button>

                        <button onclick="toggleAIChat()" class="hidden md:flex items-center gap-2 bg-gradient-to-r from-tvri-blue to-blue-500 hover:from-tvri-dark hover:to-tvri-blue text-white px-4 py-1.5 rounded-full text-xs font-bold transition-all shadow-md">
                            <i class="fas fa-robot"></i> <span>AI Pundit</span>
                        </button>

                        <!-- Logout Button -->
                        <button onclick="logoutApp()" class="relative p-2 rounded-full bg-red-50 hover:bg-red-100 transition-colors border border-red-200 text-tvri-red" title="Keluar / Kunci Aplikasi">
                            <i class="fas fa-sign-out-alt text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation Tabs -->
            <div class="lg:hidden flex overflow-x-auto no-scrollbar gap-2 px-4 py-3 border-t border-ui-border text-xs whitespace-nowrap bg-white/95 shadow-inner">
                <button onclick="switchTab('beranda')" id="mob-nav-beranda" class="mob-nav-btn bg-tvri-blue text-white px-4 py-1.5 rounded-full font-bold transition-all shadow-sm">Beranda</button>
                <button onclick="switchTab('live')" id="mob-nav-live" class="mob-nav-btn bg-white text-slate-600 px-4 py-1.5 rounded-full font-semibold border border-slate-200 transition-all">Siaran Langsung</button>
                <button onclick="switchTab('katalog'); filterCatalog('all');" id="mob-nav-katalog" class="mob-nav-btn bg-white text-slate-600 px-4 py-1.5 rounded-full font-semibold border border-slate-200 transition-all">Katalog Arsip</button>
                <button onclick="switchTab('admin')" id="mob-nav-admin" class="mob-nav-btn bg-white text-slate-600 px-4 py-1.5 rounded-full font-semibold border border-slate-200 transition-all">Admin DB</button>
                <button onclick="window.open('https://sites.google.com/view/pengaduan-online/pengaduan', '_blank', 'noopener,noreferrer')" class="mob-nav-btn bg-white text-slate-600 px-4 py-1.5 rounded-full font-semibold border border-slate-200 transition-all">Pengaduan</button>
            </div>
        </header>
