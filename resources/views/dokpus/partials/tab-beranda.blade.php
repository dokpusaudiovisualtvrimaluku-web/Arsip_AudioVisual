            <!-- ================= TAB: BERANDA ================= -->
            <div id="tab-beranda" class="spa-tab">
                <!-- Hero Banner Section -->
                <section class="relative w-full h-[60vh] md:h-[70vh] bg-tvri-dark overflow-hidden border-b border-tvri-blue">
                    <div class="absolute inset-0">
                        <img src="https://images.unsplash.com/photo-1518605368461-1e1e367dc543?q=80&w=1920&auto=format&fit=crop" alt="Stadion Sepak Bola" class="w-full h-full object-cover opacity-30 mix-blend-overlay">
                        <div class="absolute inset-0 bg-gradient-to-r from-tvri-blue via-tvri-blue/80 to-transparent"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-ui-bg via-transparent to-transparent"></div>
                    </div>

                    <div class="relative container mx-auto px-4 h-full flex items-center">
                        <div class="max-w-3xl">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="bg-tvri-red text-white text-[10px] font-bold px-2.5 py-1 rounded tracking-wider uppercase shadow-md">Portal Video Resmi</span>
                            </div>
                            <h1 class="text-4xl md:text-6xl lg:text-7xl font-sports text-white mb-4 leading-none tracking-tight uppercase italic drop-shadow-xl">
                                Arsip Audio Visual<br><span class="text-tvri-red drop-shadow-md">TVRI Maluku</span>
                            </h1>
                            <p class="text-blue-50 text-sm md:text-base lg:text-lg mb-8 leading-relaxed max-w-xl font-medium drop-shadow-md">
                                Pusat arsip digital TVRI Maluku yang didedikasikan untuk merekam jejak, dokumentasi, dan perkembangan berbagai kegiatan serta tayangan di Provinsi Maluku. Jelajahi tayangan program, berita terkini, hingga promo acara.
                            </p>
                            <div class="flex flex-wrap items-center gap-4">
                                <button onclick="switchTab('katalog'); filterCatalog('Program');" class="bg-white text-tvri-blue hover:bg-slate-100 px-6 py-3 rounded font-bold transition-all flex items-center gap-2 text-sm uppercase tracking-wide shadow-lg border border-white">
                                    <i class="fas fa-play-circle text-tvri-red text-lg"></i> Jelajahi Program
                                </button>
                                <button onclick="switchTab('live')" class="bg-tvri-dark/40 backdrop-blur border border-white/30 text-white hover:bg-tvri-dark/70 px-6 py-3 rounded font-bold transition-all flex items-center gap-2 text-sm uppercase tracking-wide shadow-lg">
                                    <i class="fas fa-broadcast-tower text-white"></i> Siaran Langsung
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Kategori Arsip Cepat -->
                <section class="container mx-auto px-4 mt-8 relative z-10 -translate-y-12">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <!-- Box Program -->
                        <div onclick="window.location.href='{{ route('program.index') }}';" class="bg-white border border-ui-border hover:border-tvri-blue hover:shadow-xl hover:shadow-blue-500/10 p-6 rounded-xl cursor-pointer group transition-all transform hover:-translate-y-2 text-center shadow-md">
                            <div class="w-14 h-14 rounded-full bg-blue-50 text-tvri-blue flex items-center justify-center text-2xl mx-auto mb-4 group-hover:scale-110 group-hover:bg-tvri-blue group-hover:text-white transition-all">
                                <i class="fas fa-tv"></i>
                            </div>
                            <h3 class="font-extrabold text-slate-800 text-base md:text-lg uppercase">Program</h3>
                            <p class="text-[10px] text-slate-500 mt-2 font-medium">Full Tayangan & Talkshow</p>
                        </div>

                        <!-- Box Berita -->
                        <div onclick="window.location.href='{{ route('berita.index') }}';" class="bg-white border border-ui-border hover:border-emerald-500 hover:shadow-xl hover:shadow-emerald-500/10 p-6 rounded-xl cursor-pointer group transition-all transform hover:-translate-y-2 text-center shadow-md">
                            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center text-2xl mx-auto mb-4 group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white transition-all">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <h3 class="font-extrabold text-slate-800 text-base md:text-lg uppercase">Berita</h3>
                            <p class="text-[10px] text-slate-500 mt-2 font-medium">Liputan Daerah & Terkini</p>
                        </div>

                        <!-- Box KMB -->
                        <div onclick="window.location.href='{{ route('kmb.index') }}';" class="bg-white border border-ui-border hover:border-purple-500 hover:shadow-xl hover:shadow-purple-500/10 p-6 rounded-xl cursor-pointer group transition-all transform hover:-translate-y-2 text-center shadow-md">
                            <div class="w-14 h-14 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-2xl mx-auto mb-4 group-hover:scale-110 group-hover:bg-purple-500 group-hover:text-white transition-all">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3 class="font-extrabold text-slate-800 text-base md:text-lg uppercase">KMB</h3>
                            <p class="text-[10px] text-slate-500 mt-2 font-medium">Bidang Unit Kerja KMB (Konten Media Baru)</p>
                        </div>

                        <!-- Box Promo -->
                        <div onclick="window.location.href='{{ route('promo.index') }}';" class="bg-white border border-ui-border hover:border-amber-500 hover:shadow-xl hover:shadow-amber-500/10 p-6 rounded-xl cursor-pointer group transition-all transform hover:-translate-y-2 text-center shadow-md">
                            <div class="w-14 h-14 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center text-2xl mx-auto mb-4 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <h3 class="font-extrabold text-slate-800 text-base md:text-lg uppercase">Promo</h3>
                            <p class="text-[10px] text-slate-500 mt-2 font-medium">Cuplikan & Jadwal Tayangan</p>
                        </div>
                    </div>
                </section>

                <!-- Section: Metadata & Infografis Kearsipan -->
                <section class="container mx-auto px-4 mt-8 pb-10">
                    <div class="flex items-center justify-between mb-6 border-b border-ui-border pb-3">
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-8 bg-tvri-blue rounded-sm"></span>
                            <h2 class="text-xl md:text-2xl font-sports uppercase italic tracking-wide text-slate-900">Analitik Metadata Kearsipan</h2>
                        </div>
                    </div>

                    <!-- Top Stats Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white border border-slate-200 p-5 rounded-xl shadow-sm flex items-center justify-between group hover:border-tvri-blue transition-all">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Total Arsip Digital</p>
                                <h3 id="info-total-arsip" class="text-2xl font-black text-slate-800">0</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-tvri-blue text-xl group-hover:scale-110 transition-transform">
                                <i class="fas fa-database"></i>
                            </div>
                        </div>
                        <div class="bg-white border border-slate-200 p-5 rounded-xl shadow-sm flex items-center justify-between group hover:border-emerald-500 transition-all">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Durasi Terestorasi</p>
                                <h3 id="info-total-durasi" class="text-2xl font-black text-slate-800">0 Jam</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500 text-xl group-hover:scale-110 transition-transform">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="bg-white border border-slate-200 p-5 rounded-xl shadow-sm flex items-center justify-between group hover:border-amber-500 transition-all">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Kapasitas Server</p>
                                <h3 class="text-2xl font-black text-slate-800">24.5 <span class="text-sm font-bold text-slate-500">TB</span></h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center text-amber-500 text-xl group-hover:scale-110 transition-transform">
                                <i class="fas fa-server"></i>
                            </div>
                        </div>
                        <div class="bg-white border border-slate-200 p-5 rounded-xl shadow-sm flex items-center justify-between group hover:border-purple-500 transition-all">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Status Sinkronisasi</p>
                                <h3 class="text-xl font-black text-emerald-600 flex items-center gap-2 mt-1"><i class="fas fa-check-circle"></i> Optimal</h3>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-purple-50 flex items-center justify-center text-purple-500 text-xl group-hover:scale-110 transition-transform">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Charts & Recent Log Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Distribusi Kategori (Bar Chart) -->
                        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-6 flex items-center gap-2"><i class="fas fa-chart-bar text-tvri-blue"></i> Grafik Distribusi Kategori Arsip</h3>
                            <div class="space-y-6" id="info-category-bars">
                                <!-- JS Populated -->
                            </div>
                        </div>

                        <!-- Informasi Metadata Sistem -->
                        <div onclick="window.open('https://drive.google.com/drive/u/0/folders/1zt391G_e6vXNKFKl4HiGabRmk5eleswu', '_blank');" class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 cursor-pointer hover:border-tvri-blue hover:shadow-md transition-all group">
                            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-6 flex items-center gap-2 group-hover:text-tvri-blue transition-colors"><i class="fas fa-microchip text-tvri-blue"></i> Spesifikasi Metadata</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i class="fas fa-code-branch text-tvri-blue w-4 text-center"></i>
                                        <span class="text-xs font-semibold">Format Data</span>
                                    </div>
                                    <span class="text-xs font-mono font-bold text-slate-800">JSON/SQL</span>
                                </div>
                                <a href="https://drive.google.com/drive/folders/1Uz1K0vJ0A7Y2EOZtFudkqTkQV-bufpm9" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" class="flex justify-between items-center pb-3 border-b border-slate-100 hover:text-tvri-blue transition-colors">
                                    <div class="flex items-center gap-2 text-slate-600 hover:text-tvri-blue">
                                        <i class="fas fa-shield-alt text-tvri-blue w-4 text-center"></i>
                                        <span class="text-xs font-semibold">Laporan Data Digital AV</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded shadow-sm">AES-256</span>
                                </a>
                                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i class="fas fa-server text-tvri-blue w-4 text-center"></i>
                                        <span class="text-xs font-semibold">Server Indeks</span>
                                    </div>
                                    <span class="text-xs font-mono font-bold text-slate-800">TVRI Node-1</span>
                                </div>
                                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i class="fas fa-folder-tree text-tvri-blue w-4 text-center"></i>
                                        <span class="text-xs font-semibold">Hierarki Folder</span>
                                    </div>
                                    <span class="text-xs font-mono font-bold text-slate-800">4 Kategori Utama</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i class="fas fa-sync text-tvri-blue w-4 text-center"></i>
                                        <span class="text-xs font-semibold">Mode Sinkronisasi</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-tvri-blue bg-blue-50 border border-blue-100 px-2 py-0.5 rounded shadow-sm">Real-time Otomatis</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
