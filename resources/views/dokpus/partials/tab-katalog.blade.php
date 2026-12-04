            <!-- ================= TAB: KATALOG (PROGRAM / BERITA / KMB / PROMO) ================= -->
            <div id="tab-katalog" class="spa-tab hidden">
                <section class="container mx-auto px-4 mt-8">
                    <!-- Page Title / Filter HUD -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 bg-white p-6 rounded-2xl border border-ui-border shadow-sm">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-sports uppercase italic tracking-wide text-slate-900">Katalog Video Arsip</h1>
                            <p class="text-slate-500 text-xs md:text-sm mt-1 max-w-xl font-medium">Telusuri seluruh koleksi arsip video dan tayangan TVRI Maluku. Pilih kategori di bawah untuk menyaring konten.</p>
                        </div>

                        <!-- Category Quick Badges -->
                        <div class="flex flex-wrap gap-2 text-xs">
                            <button onclick="filterCatalog('all')" id="cat-filter-all" class="bg-tvri-blue text-white px-4 py-2 rounded-full uppercase tracking-wider transition-all font-bold shadow-md">Semua</button>
                            <button onclick="filterCatalog('Program')" id="cat-filter-program" class="bg-white hover:bg-slate-50 text-slate-600 px-4 py-2 rounded-full uppercase tracking-wider border border-slate-200 transition-all font-bold">Program</button>
                            <button onclick="filterCatalog('Berita')" id="cat-filter-berita" class="bg-white hover:bg-slate-50 text-slate-600 px-4 py-2 rounded-full uppercase tracking-wider border border-slate-200 transition-all font-bold">Berita</button>
                            <button onclick="filterCatalog('KMB')" id="cat-filter-kmb" class="bg-white hover:bg-slate-50 text-slate-600 px-4 py-2 rounded-full uppercase tracking-wider border border-slate-200 transition-all font-bold">KMB</button>
                            <button onclick="filterCatalog('Promo')" id="cat-filter-promo" class="bg-white hover:bg-slate-50 text-slate-600 px-4 py-2 rounded-full uppercase tracking-wider border border-slate-200 transition-all font-bold">Promo</button>
                        </div>
                    </div>

                    <!-- Catalog Grid -->
                    <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 pb-12">
                        <!-- Dynamic Items Populated by JS -->
                    </div>

                    <!-- No Results State -->
                    <div id="catalog-no-results" class="hidden text-center py-20 bg-white rounded-2xl border border-dashed border-slate-300 mt-4">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-3xl mx-auto mb-4">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Arsip Video Tidak Ditemukan</h3>
                        <p class="text-slate-500 text-sm mt-1">Coba gunakan kata kunci lain atau ubah kategori filter.</p>
                    </div>
                </section>
            </div>
