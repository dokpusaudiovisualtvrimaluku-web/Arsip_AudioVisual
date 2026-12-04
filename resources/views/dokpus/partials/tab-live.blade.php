            <!-- ================= TAB: LIVE MATCH ================= -->
            <div id="tab-live" class="spa-tab hidden">
                <section class="container mx-auto px-4 mt-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Main TV Visualizer Viewport -->
                        <div class="lg:col-span-2 flex flex-col">
                            <div class="flex items-center justify-between mb-4 bg-white p-3 rounded-lg border border-ui-border shadow-sm">
                                <div class="flex items-center gap-3">
                                    <span class="relative flex h-3 w-3">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tvri-red opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-3 w-3 bg-red-600"></span>
                                    </span>
                                    <h2 class="text-sm md:text-base font-bold font-sports uppercase tracking-wider text-slate-900">Live Broadcast: Final Liga Desa Maluku</h2>
                                </div>
                                <div class="text-xs font-mono text-tvri-blue bg-blue-50 px-2 py-1 rounded border border-blue-200 font-bold">
                                    CH: TVRI SPORTS
                                </div>
                            </div>

                            <!-- Simulated Screen Container -->
                            <div class="relative aspect-video w-full bg-black rounded-xl overflow-hidden border-2 border-slate-800 group shadow-2xl">
                                <!-- Canvas Simulated Dynamic Video -->
                                <canvas id="live-canvas" class="w-full h-full object-cover"></canvas>

                                <!-- Static Overlay HUD (Scoreboard) -->
                                <div class="absolute top-4 left-4 z-20 flex items-center bg-white/95 border border-slate-300 rounded overflow-hidden shadow-lg">
                                    <div class="bg-slate-900 text-white px-3 py-1 font-sports text-lg tracking-widest border-r border-slate-700">88:45</div>
                                    <div class="px-3 py-1 font-bold text-sm bg-tvri-blue text-white w-16 text-center">PSA</div>
                                    <div class="px-3 py-1 font-bold text-lg text-slate-800 bg-white">2</div>
                                    <div class="px-2 py-1 text-slate-400 bg-slate-50">-</div>
                                    <div class="px-3 py-1 font-bold text-lg text-slate-800 bg-white">1</div>
                                    <div class="px-3 py-1 font-bold text-sm bg-emerald-600 text-white w-16 text-center">NRT</div>
                                </div>

                                <!-- Logo TVRI on Stream -->
                                <div class="absolute top-4 right-4 z-20 bg-black/30 p-1.5 rounded backdrop-blur-sm">
                                    <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-6 filter drop-shadow-md brightness-0 invert">
                                </div>

                                <!-- YouTube Center Button Overlay (Muncul saat di hover) -->
                                <div class="absolute inset-0 flex items-center justify-center z-40 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none bg-black/30 backdrop-blur-sm">
                                    <a href="https://www.youtube.com/@Streamingtvrimaluku" target="_blank" class="pointer-events-auto bg-white text-tvri-red hover:bg-slate-100 transform hover:scale-105 transition-all px-6 py-3 rounded-full font-bold flex items-center gap-2 shadow-2xl border border-white">
                                        <i class="fab fa-youtube text-2xl"></i> Buka Tautan Live Streaming
                                    </a>
                                </div>

                                <!-- Controls overlay when hovered -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4 z-30 pointer-events-none">
                                    <div class="flex items-center justify-between w-full pointer-events-auto">
                                        <div class="flex items-center gap-4 text-white text-sm">
                                            <button onclick="toggleLivePlay()" id="btn-live-play" class="hover:text-tvri-red transition-colors text-lg"><i class="fas fa-pause"></i></button>
                                            <button onclick="toggleLiveMute()" id="btn-live-mute" class="hover:text-tvri-red transition-colors text-lg"><i class="fas fa-volume-up"></i></button>
                                            <span id="live-status-txt" class="text-xs text-slate-200 font-mono">LIVE: Stadion Mandala Remaja, Ambon</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                            <span class="text-[10px] font-mono text-emerald-400 font-bold">STABIL</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Stream Info & Interaction -->
                            <div class="bg-white border border-ui-border shadow-sm mt-4 p-5 rounded-xl">
                                <h3 class="text-lg font-extrabold text-slate-900">Final Liga Desa Maluku 2026: PSA Ambon vs Nusantara Raya Tual</h3>
                                <p class="text-sm text-slate-600 mt-2 leading-relaxed font-medium">Saksikan siaran langsung partai puncak turnamen sepak bola terbesar antar desa se-Provinsi Maluku. Pertandingan penentuan untuk memperebutkan Piala Gubernur.</p>

                                <div class="flex flex-wrap gap-2 mt-4">
                                    <span class="bg-blue-50 text-tvri-blue border border-blue-100 text-xs px-2.5 py-1 rounded-full font-semibold"><i class="fas fa-hashtag mr-1"></i>DokpusTVRIMaluku</span>
                                    <span class="bg-blue-50 text-tvri-blue border border-blue-100 text-xs px-2.5 py-1 rounded-full font-semibold"><i class="fas fa-hashtag mr-1"></i>LigaDesaMaluku</span>
                                    <span class="bg-blue-50 text-tvri-blue border border-blue-100 text-xs px-2.5 py-1 rounded-full font-semibold"><i class="fas fa-hashtag mr-1"></i>TVRISports</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Interactive Live Chat & Schedule -->
                        <div class="flex flex-col gap-5">
                            <!-- Simulated Live Chat -->
                            <div class="bg-white border border-ui-border rounded-xl flex flex-col h-[400px] shadow-sm">
                                <div class="border-b border-ui-border p-3 flex items-center justify-between bg-slate-50 rounded-t-xl">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2"><i class="fas fa-comments text-tvri-blue"></i> Live Chat Fanbase</span>
                                    <span class="text-[9px] bg-emerald-100 text-emerald-700 border border-emerald-200 px-1.5 py-0.5 rounded flex items-center gap-1 font-bold"><i class="fas fa-wifi"></i> LIVE</span>
                                </div>

                                <!-- Chat Box (Scrolls) -->
                                <div id="live-chat-box" class="flex-1 overflow-y-auto p-4 space-y-3 text-xs custom-scrollbar">
                                    <div class="text-center text-[10px] text-slate-500 my-4 flex flex-col items-center gap-2">
                                        <i class="fas fa-circle-notch fa-spin text-xl text-tvri-blue"></i>
                                        Menghubungkan ke server obrolan stadion...
                                    </div>
                                </div>

                                <!-- Chat Input -->
                                <form onsubmit="sendLiveChatMessage(event)" class="p-2 border-t border-ui-border flex gap-2 bg-slate-50 rounded-b-xl">
                                    <input required type="text" id="chat-input" placeholder="Dukung tim jagoanmu..." class="flex-1 bg-white text-xs border border-slate-300 focus:border-tvri-blue rounded-lg px-3 py-2 text-slate-800 outline-none shadow-inner">
                                    <button type="submit" class="bg-tvri-blue hover:bg-tvri-dark text-white px-3.5 py-2 rounded-lg text-xs transition-all shadow-md"><i class="fas fa-paper-plane"></i></button>
                                </form>
                            </div>

                            <!-- Schedule -->
                            <div class="bg-white border border-ui-border rounded-xl p-4 shadow-sm">
                                <h3 class="text-xs font-bold uppercase text-slate-500 mb-3 tracking-wider flex items-center gap-2"><i class="far fa-calendar-alt"></i> Jadwal Selanjutnya</h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center p-3 rounded-lg bg-blue-50 border border-blue-100">
                                        <div>
                                            <p class="font-bold text-tvri-blue text-xs">Post-Match Analysis</p>
                                            <p class="text-[10px] text-slate-500 mt-0.5">Bincang taktik bersama Bung Rony</p>
                                        </div>
                                        <span class="text-[10px] font-bold text-white bg-tvri-blue px-2 py-1 rounded shadow-sm">21:00 WIT</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
