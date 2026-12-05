        <!-- Footer -->
        <footer class="bg-tvri-dark border-t-4 border-tvri-red mt-10 py-12 shadow-[0_-4px_20px_rgba(0,0,0,0.1)] relative">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-white rounded-md px-2 py-1 shrink-0">
                                <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-7 w-auto object-contain">
                            </div>
                            <span class="font-sports tracking-wider text-white italic uppercase block">Arsip Audio Visual TVRI Maluku</span>
                        </div>

                        <p class="text-xs text-blue-100 mb-6 max-w-sm leading-relaxed opacity-90">Portal resmi pengarsipan video berbagai kegiatan dan tayangan LPP TVRI Stasiun Maluku. Mendokumentasikan program, berita, dan acara daerah ke layar kaca Anda.</p>
                        <div class="flex gap-3">
                            <a href="https://www.youtube.com/@Streamingtvrimaluku" target="_blank" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-tvri-red hover:text-white transition-all text-sm text-white shadow-md"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-tvri-blue hover:text-white transition-all text-sm text-white shadow-md"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-tvri-blue hover:text-white transition-all text-sm text-white shadow-md"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mb-4 uppercase tracking-wider text-white">Navigasi Portal</h4>
                        <ul class="space-y-3 text-xs text-blue-100 opacity-90">
                            <li><button onclick="switchTab('beranda')" class="hover:text-white hover:underline transition-all flex items-center gap-2"><i class="fas fa-angle-right text-[10px]"></i> Beranda Utama</button></li>
                            <li><button onclick="switchTab('live')" class="hover:text-white hover:underline transition-all flex items-center gap-2"><i class="fas fa-angle-right text-[10px]"></i> Siaran Langsung</button></li>
                            <li><button onclick="switchTab('katalog'); filterCatalog('all');" class="hover:text-white hover:underline transition-all flex items-center gap-2"><i class="fas fa-angle-right text-[10px]"></i> Katalog Arsip Video</button></li>
                            <li><button onclick="window.open('https://sites.google.com/view/pengaduan-online/pengaduan', '_blank', 'noopener,noreferrer')" class="hover:text-white hover:underline transition-all flex items-center gap-2"><i class="fas fa-angle-right text-[10px]"></i> Layanan Pengaduan</button></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mb-4 uppercase tracking-wider text-white">LPP TVRI Stasiun Maluku</h4>
                        <p class="text-xs text-blue-100 opacity-90 leading-relaxed mb-3">
                            <i class="fas fa-map-marker-alt mr-2"></i> Jln Peruntel Gunung Nona Ambon<br>
                            <span class="ml-4">Kec. Nusaniwe Kota Ambon</span><br>
                            <span class="ml-4">Maluku, Indonesia 10270</span>
                        </p>
                        <p class="text-xs text-blue-100 opacity-90 leading-relaxed flex items-center gap-2">
                            <i class="fas fa-phone-alt"></i> Hubungi TVRI Maluku
                        </p>
                    </div>
                </div>
                <div class="border-t border-white/10 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center text-[10px] text-blue-200">
                    <p>&copy; 2026 LPP TVRI Maluku - Arsip Audio Visual TVRI Maluku. Hak Cipta Dilindungi Undang-Undang.</p>
                    <div class="flex items-center gap-3 mt-3 md:mt-0 opacity-70">
                        <span>Mempersatukan Bangsa</span>
                    </div>
                </div>
            </div>
        </footer>
