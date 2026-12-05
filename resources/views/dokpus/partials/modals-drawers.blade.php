        <!-- ================= MODAL: ADMIN FORM ================= -->
        <div id="admin-form-modal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[80] flex items-center justify-center p-4 md:p-8 hidden opacity-0 transition-opacity duration-300">
            <div class="bg-white rounded-2xl w-full max-w-2xl overflow-hidden flex flex-col shadow-2xl relative max-h-[95vh] border border-slate-200">
                <div class="p-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                    <h3 id="admin-modal-title" class="font-bold text-lg text-slate-800"><i class="fas fa-database text-tvri-blue mr-2"></i>Tambah Arsip</h3>
                    <button onclick="closeAdminModal()" class="text-slate-400 hover:text-slate-700 p-2 hover:bg-slate-200 rounded-lg transition-colors">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto custom-scrollbar bg-white">
                    <form id="admin-form" onsubmit="saveAdminData(event)" class="space-y-4">
                        <input type="hidden" id="admin-id">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Video *</label>
                                <input type="text" id="admin-title" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat *</label>
                                <textarea id="admin-desc" required rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none resize-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                                <select id="admin-category" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                    <option value="Program">Program</option>
                                    <option value="Berita">Berita</option>
                                    <option value="KMB">KMB</option>
                                    <option value="Promo">Promo</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Durasi (MM:SS) *</label>
                                <input type="text" id="admin-duration" required placeholder="misal: 45:00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Video Asli (YouTube/Drive) *</label>
                                <input type="url" id="admin-link" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Thumbnail (Upload File / URL) *</label>
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
                                    <label class="cursor-pointer bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm font-bold transition-colors shrink-0 flex items-center gap-2 shadow-sm w-full sm:w-auto justify-center">
                                        <i class="fas fa-upload"></i> Pilih Gambar
                                        <input type="file" id="admin-img-upload" accept="image/*" class="hidden" onchange="handleThumbnailUpload(event)">
                                    </label>
                                    <input type="text" id="admin-img" placeholder="Atau tempel URL gambar di sini..." class="w-full flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none shadow-inner">
                                </div>
                                <div id="admin-img-preview-container" class="mt-3 hidden bg-slate-50 p-2 rounded-lg border border-slate-200 inline-block">
                                    <img id="admin-img-preview" src="" class="h-32 w-auto object-cover rounded shadow-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Teks Lencana (Badge) *</label>
                                <input type="text" id="admin-badge" required placeholder="FULL MATCH" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Warna Lencana</label>
                                <select id="admin-badge-color" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                    <option value="bg-tvri-red">Merah</option>
                                    <option value="bg-tvri-blue">Biru</option>
                                    <option value="bg-emerald-600">Hijau</option>
                                    <option value="bg-purple-600">Ungu</option>
                                    <option value="bg-amber-500">Kuning</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Klasifikasi Arsip</label>
                                <input type="text" id="admin-classification-code" placeholder="misal: PR.01.01 / BR.01.01" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Produksi / Siar</label>
                                <input type="date" id="admin-broadcast-date" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Format &amp; Resolusi</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" id="admin-file-format" placeholder="MP4" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                    <input type="text" id="admin-resolution" placeholder="1920 × 1080" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Klasifikasi Keamanan &amp; Akses</label>
                                <select id="admin-security-classification" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                    <option value="biasa">Biasa / Terbuka</option>
                                    <option value="terbatas">Terbatas</option>
                                    <option value="rahasia">Rahasia</option>
                                    <option value="sangat_rahasia">Sangat Rahasia</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Retensi Aktif / Inaktif (Tahun)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="number" id="admin-retention-active" min="0" max="100" value="2" placeholder="Aktif" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                    <input type="number" id="admin-retention-inactive" min="0" max="100" value="3" placeholder="Inaktif" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nasib Akhir Arsip (JRA)</label>
                                <select id="admin-final-disposition" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                                    <option value="permanen">Permanen</option>
                                    <option value="dinilai_kembali" selected>Dinilai Kembali</option>
                                    <option value="musnah">Musnah</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Hak Cipta / Lisensi</label>
                                <input type="text" id="admin-copyright" placeholder="Hak Cipta LPP TVRI Stasiun Maluku" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Penanggung Jawab / Kontributor</label>
                                <input type="text" id="admin-responsible" placeholder="Nama penanggung jawab" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-tvri-blue outline-none">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                            <button type="button" onclick="closeAdminModal()" class="px-5 py-2 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Batal</button>
                            <button type="submit" id="admin-submit-btn" class="px-5 py-2 text-sm font-bold text-white bg-tvri-blue hover:bg-tvri-dark rounded-lg transition-colors shadow-md">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ================= MODAL: VIDEO ARCHIVE DETAILS WITH LINKS ================= -->
        <div id="archive-modal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[60] flex items-center justify-center p-4 md:p-8 hidden opacity-0 transition-opacity duration-300">
            <div class="bg-white rounded-2xl w-full max-w-5xl overflow-hidden flex flex-col shadow-2xl relative max-h-[95vh] border border-slate-200">

                <!-- Modal Header -->
                <div class="p-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                    <div class="flex items-center gap-3">
                        <span id="modal-category-badge" class="bg-tvri-blue text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider shadow-sm">Kategori</span>
                        <h3 id="modal-archive-title" class="font-bold text-sm md:text-base text-slate-800 line-clamp-1">Judul Video</h3>
                    </div>
                    <button onclick="closeArchivePlayer()" class="text-slate-400 hover:text-slate-700 transition-colors p-2 hover:bg-slate-200 rounded-lg">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <div class="flex flex-col md:flex-row flex-1 overflow-hidden">
                    <!-- Left: Aesthetic Thumbnail / Link View -->
                    <div class="w-full md:w-3/5 bg-slate-900 relative border-r border-slate-200 group flex flex-col justify-center items-center overflow-hidden min-h-[280px]">
                        <img id="modal-thumbnail" src="" class="absolute inset-0 w-full h-full object-cover opacity-60 transition-all duration-700 group-hover:scale-105 group-hover:opacity-40">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>

                        <!-- Prominent Action Button -->
                        <a href="#" target="_blank" id="modal-external-link-btn" class="relative z-20 bg-tvri-red hover:bg-red-700 text-white px-6 py-3 md:px-8 md:py-4 rounded-full font-bold shadow-[0_4px_20px_rgba(229,9,20,0.4)] transform hover:scale-105 transition-all flex items-center gap-3 group/btn cursor-pointer border-2 border-transparent hover:border-white/50">
                            <i class="fab fa-youtube text-xl md:text-2xl"></i>
                            <span class="text-sm md:text-base uppercase tracking-wide">Buka Tautan Video Asli</span>
                            <i class="fas fa-external-link-alt text-xs opacity-50 group-hover/btn:opacity-100 transition-opacity"></i>
                        </a>

                        <div class="relative z-20 mt-6 px-4 py-2 bg-black/50 backdrop-blur rounded-lg border border-white/10 text-center">
                            <p class="text-[10px] text-slate-300 font-mono font-medium">Video ini dialihkan ke penyimpanan platform eksternal resmi LPP TVRI</p>
                            <p class="text-[9px] text-tvri-blue font-bold mt-1 uppercase tracking-widest bg-white/90 inline-block px-2 py-0.5 rounded">Tautan Terverifikasi</p>
                        </div>
                    </div>

                    <!-- Right: Metadata & Actions -->
                    <div class="w-full md:w-2/5 flex flex-col bg-white">
                        <div class="p-6 flex-1 overflow-y-auto custom-scrollbar">
                            <div class="flex items-center gap-2 mb-3 text-xs font-mono font-bold text-tvri-blue bg-blue-50 px-2 py-1 rounded w-max border border-blue-100">
                                <i class="fas fa-fingerprint"></i> ID: <span id="meta-id"></span>
                            </div>
                            <h4 id="meta-title-full" class="font-sports text-xl uppercase italic mb-3 text-slate-900"></h4>
                            <p id="modal-archive-desc" class="text-sm text-slate-600 leading-relaxed mb-6 font-medium"></p>

                            <div class="space-y-3 text-xs font-medium bg-slate-50 p-4 rounded-lg border border-slate-100">
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Kode Klasifikasi</span>
                                    <span id="meta-classification-code" class="font-mono font-bold text-slate-800">-</span>
                                </div>
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Tanggal Produksi / Siar</span>
                                    <span id="meta-broadcast-date" class="font-mono font-bold text-slate-800">-</span>
                                </div>
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Durasi &amp; Format</span>
                                    <span id="meta-duration" class="font-bold text-slate-800"></span>
                                </div>
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Klasifikasi Keamanan</span>
                                    <span id="meta-security" class="font-bold text-tvri-blue">-</span>
                                </div>
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Retensi &amp; Nasib Akhir (JRA)</span>
                                    <span id="meta-retention" class="font-bold text-slate-800 text-right">-</span>
                                </div>
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Hak Cipta / Lisensi</span>
                                    <span id="meta-copyright" class="font-bold text-slate-800 text-right">-</span>
                                </div>
                                <div class="flex justify-between border-b border-slate-200 pb-2">
                                    <span class="text-slate-500">Penanggung Jawab</span>
                                    <span id="meta-responsible" class="font-bold text-slate-800 text-right">-</span>
                                </div>
                                <div class="flex justify-between pt-1">
                                    <span class="text-slate-500">Status Kearsipan</span>
                                    <span id="meta-status-archival" class="font-bold text-emerald-600 flex items-center gap-1"><i class="fas fa-check-circle"></i> Digital Restored</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Bar Bottom -->
                        <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
                            <button id="modal-btn-save" class="flex-1 flex justify-center items-center gap-2 py-2.5 rounded-lg text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-100 transition-colors shadow-sm">
                                <i class="far fa-bookmark"></i> Simpan Playlist
                            </button>
                            <button type="button" onclick="closeArchivePlayer(); openAdminModal(activeArchiveId);" class="px-3.5 h-11 rounded-lg flex justify-center items-center gap-1.5 text-xs font-bold text-tvri-blue bg-blue-50 border border-blue-200 hover:bg-tvri-blue hover:text-white transition-colors shadow-sm" title="Edit Media">
                                <i class="fas fa-pen"></i> Edit
                            </button>
                            <button onclick="shareArchiveMetadata()" class="w-11 h-11 rounded-lg flex justify-center items-center text-slate-600 bg-white border border-slate-300 hover:text-tvri-blue hover:border-tvri-blue transition-colors shadow-sm" title="Bagikan Tautan">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= DRAWER: BOOKMARK PANEL ================= -->
        <div id="bookmark-drawer" class="fixed top-0 right-0 h-full w-full max-w-sm bg-white border-l border-slate-200 z-[70] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl">
            <div class="p-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <h3 class="font-bold text-sm uppercase tracking-wide text-slate-800 flex items-center gap-2"><i class="fas fa-bookmark text-tvri-blue"></i> Playlist Anda</h3>
                <button onclick="toggleBookmarkPanel()" class="text-slate-400 hover:text-slate-700 p-2 hover:bg-slate-200 rounded transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="bookmark-list" class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar bg-slate-50/50">
                <!-- Dynamic saved items -->
            </div>

            <div id="bookmark-empty-state" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center pointer-events-none">
                <div class="text-slate-300 text-4xl mb-3"><i class="fas fa-folder-open"></i></div>
                <p class="font-bold text-slate-500 text-xs uppercase tracking-wide">Belum Ada Video Disimpan</p>
                <p class="text-slate-400 text-[10px] mt-2 max-w-[200px]">Simpan video favorit Anda dari katalog untuk akses cepat di kemudian hari.</p>
            </div>
        </div>

        <!-- ================= FLOATING WIDGET: GEMINI AI PUNDIT ================= -->
        <div id="ai-chat-drawer" class="fixed top-0 right-0 h-full w-full max-w-sm bg-white border-l border-slate-200 z-[70] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl">
            <div class="p-4 border-b border-tvri-blue flex items-center justify-between bg-gradient-to-r from-tvri-blue to-blue-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center text-white text-sm shadow-inner backdrop-blur-sm">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-xs uppercase tracking-wide text-white">AI Pundit Sepak Bola</h3>
                        <span class="text-[9px] text-blue-100 flex items-center gap-1 font-medium">
                            <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse shadow-[0_0_5px_#34d399]"></span> Gemini-2.5 Online
                        </span>
                    </div>
                </div>
                <button onclick="toggleAIChat()" class="text-blue-100 hover:text-white p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="ai-messages" class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar text-xs bg-slate-50">
                <div class="flex items-start gap-2">
                    <div class="w-7 h-7 rounded-full bg-tvri-blue flex items-center justify-center text-white shrink-0 text-[10px] font-bold shadow-md">AI</div>
                    <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-sm p-3.5 text-slate-700 max-w-[85%] shadow-sm leading-relaxed">
                        Bung! Saya <span class="font-bold text-tvri-blue">AI Pundit Dokpus Audio Visual TVRI Maluku</span>.
                        <br><br>
                        Tanya saya tentang sejarah klub lokal Maluku (seperti PSA Ambon, Nusantara Raya), statistik turnamen daerah, atau profil pemain legenda dari Indonesia Timur. Apa yang ingin dibahas hari ini?
                    </div>
                </div>
            </div>

            <div class="px-3 py-2 border-t border-slate-200 bg-slate-100 flex flex-wrap gap-2">
                <button onclick="sendSuggestedAIQuery('Sejarah klub sepak bola PSA Ambon')" class="text-[10px] font-bold bg-white hover:bg-blue-50 text-slate-600 hover:text-tvri-blue px-3 py-1.5 rounded-full border border-slate-300 transition-all shadow-sm">Sejarah PSA Ambon</button>
                <button onclick="sendSuggestedAIQuery('Siapa pemain legenda dari Maluku?')" class="text-[10px] font-bold bg-white hover:bg-blue-50 text-slate-600 hover:text-tvri-blue px-3 py-1.5 rounded-full border border-slate-300 transition-all shadow-sm">Pemain Legenda</button>
            </div>

            <form onsubmit="sendAIMessage(event)" class="p-3 border-t border-slate-200 bg-white flex gap-2">
                <input required type="text" id="ai-input" placeholder="Tanya seputar bola lokal..." class="flex-1 bg-slate-50 text-xs border border-slate-300 focus:border-tvri-blue focus:bg-white rounded-lg px-3 py-2.5 text-slate-800 outline-none transition-all shadow-inner">
                <button type="submit" id="ai-submit-btn" class="bg-tvri-blue hover:bg-tvri-dark text-white px-4 rounded-lg transition-all shadow-md flex items-center justify-center">
                    <i class="fas fa-paper-plane text-sm"></i>
                </button>
            </form>
        </div>
