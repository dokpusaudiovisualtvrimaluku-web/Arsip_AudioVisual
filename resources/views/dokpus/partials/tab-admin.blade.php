            <!-- ================= TAB: ADMIN DATABASE ================= -->
            <div id="tab-admin" class="spa-tab hidden">
                <section class="container mx-auto px-4 mt-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 bg-white p-6 rounded-2xl border border-ui-border shadow-sm">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-sports uppercase italic tracking-wide text-slate-900">Dashboard Admin</h1>
                            <p class="text-slate-500 text-xs md:text-sm mt-1 max-w-xl font-medium">Kelola database arsip video Arsip Audio Visual TVRI Maluku. Tambah, ubah, atau hapus data katalog secara real-time.</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button onclick="openAdminModal()" class="bg-tvri-blue hover:bg-tvri-dark text-white px-6 py-2.5 rounded-full font-bold transition-all shadow-md flex items-center gap-2 text-sm">
                                <i class="fas fa-plus-circle"></i> Tambah Video Baru
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-ui-border shadow-sm overflow-hidden mb-12">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-ui-border text-xs uppercase tracking-wider text-slate-500 font-bold">
                                        <th class="p-4 w-32">Thumbnail</th>
                                        <th class="p-4">Informasi Video</th>
                                        <th class="p-4">Kategori</th>
                                        <th class="p-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-table-body" class="text-sm divide-y divide-slate-100">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
