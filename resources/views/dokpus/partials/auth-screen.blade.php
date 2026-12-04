    <!-- ================= AUTHENTICATION SCREEN (GATEKEEPER) ================= -->
    <style>
        @keyframes authIgGridScroll {
            0% { background-position: 0 0, 0 0; }
            100% { background-position: 60px 60px, 60px 60px; }
        }
        @keyframes authIgDashFlow {
            0% { stroke-dashoffset: 240; }
            100% { stroke-dashoffset: 0; }
        }
        @keyframes authIgFloatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        @keyframes authIgFloatAlt {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(10px); }
        }
        @keyframes authIgRadarPulse {
            0% { transform: scale(0.75); opacity: 0.55; }
            70% { transform: scale(1.45); opacity: 0.08; }
            100% { transform: scale(1.6); opacity: 0; }
        }
        @keyframes authIgSpinSlow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes authIgSpinReverse {
            0% { transform: rotate(360deg); }
            100% { transform: rotate(0deg); }
        }
        @keyframes authIgEqBar {
            0%, 100% { transform: scaleY(0.28); }
            50% { transform: scaleY(1); }
        }
        @keyframes authIgPlayhead {
            0% { left: 6%; }
            50% { left: 88%; }
            100% { left: 6%; }
        }
        @keyframes authIgWaveShift {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        @keyframes authIgGlowDrift {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.45; }
            50% { transform: translate(30px, -25px) scale(1.12); opacity: 0.7; }
        }
        .auth-ig-grid {
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.09) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.09) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: authIgGridScroll 18s linear infinite;
        }
        .auth-ig-dash {
            stroke-dasharray: 8 10;
            animation: authIgDashFlow 14s linear infinite;
        }
        .auth-ig-dash-fast {
            stroke-dasharray: 6 8;
            animation: authIgDashFlow 8s linear infinite reverse;
        }
        .auth-ig-float-1 { animation: authIgFloatSlow 7s ease-in-out infinite; }
        .auth-ig-float-2 { animation: authIgFloatAlt 8.5s ease-in-out infinite; }
        .auth-ig-float-3 { animation: authIgFloatSlow 9s ease-in-out infinite 1.2s; }
        .auth-ig-float-4 { animation: authIgFloatAlt 7.8s ease-in-out infinite 0.6s; }
        .auth-ig-radar { animation: authIgRadarPulse 5.5s ease-out infinite; transform-origin: center; }
        .auth-ig-radar-delay { animation: authIgRadarPulse 5.5s ease-out infinite 2.75s; transform-origin: center; }
        .auth-ig-spin { animation: authIgSpinSlow 38s linear infinite; transform-origin: center; }
        .auth-ig-spin-rev { animation: authIgSpinReverse 28s linear infinite; transform-origin: center; }
        .auth-ig-eq { transform-origin: bottom; animation: authIgEqBar 1.6s ease-in-out infinite; }
        .auth-ig-playhead { animation: authIgPlayhead 9s ease-in-out infinite; }
        .auth-ig-wave-track { animation: authIgWaveShift 16s linear infinite; }
        .auth-ig-glow { animation: authIgGlowDrift 12s ease-in-out infinite; }
    </style>

    <div id="auth-screen" class="fixed inset-0 z-[100] flex items-center justify-center overflow-hidden transition-opacity duration-500 {{ $isAuthenticated ? 'hidden opacity-0' : '' }}" style="background: radial-gradient(circle at 20% 20%, #0b4a8b 0%, #062854 45%, #031530 100%);">

        <!-- Animated Broadcast & Audio-Visual Infographic Background Layer -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none select-none z-0" aria-hidden="true">
            <!-- Animated Blueprint Grid -->
            <div class="absolute inset-0 auth-ig-grid opacity-70"></div>

            <!-- Ambient Broadcast Glow Orbs -->
            <div class="auth-ig-glow absolute -top-24 -left-24 w-96 h-96 rounded-full bg-cyan-400/20 blur-3xl"></div>
            <div class="auth-ig-glow absolute -bottom-28 -right-24 w-[28rem] h-[28rem] rounded-full bg-blue-500/25 blur-3xl" style="animation-delay:-5s;"></div>
            <div class="auth-ig-glow absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[36rem] h-[36rem] rounded-full bg-sky-400/10 blur-3xl" style="animation-delay:-3s;"></div>

            <!-- Fullscreen Animated Infographic Network & Orbital Vector SVG -->
            <svg class="absolute inset-0 w-full h-full opacity-55" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="authIgLineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.1"/>
                        <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.85"/>
                        <stop offset="100%" stop-color="#ef4444" stop-opacity="0.25"/>
                    </linearGradient>
                    <linearGradient id="authIgWaveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#0ea5e9" stop-opacity="0.2"/>
                        <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.65"/>
                        <stop offset="100%" stop-color="#60a5fa" stop-opacity="0.2"/>
                    </linearGradient>
                </defs>

                <!-- Rotating Broadcast Radar / Orbital Rings -->
                <g transform="translate(210, 450)" opacity="0.35">
                    <circle r="155" fill="none" stroke="#38bdf8" stroke-width="1" stroke-dasharray="10 8" class="auth-ig-spin"/>
                    <circle r="118" fill="none" stroke="#93c5fd" stroke-width="1" stroke-dasharray="4 6" class="auth-ig-spin-rev"/>
                    <circle r="76" fill="none" stroke="#38bdf8" stroke-width="1.2" class="auth-ig-radar"/>
                    <circle r="76" fill="none" stroke="#38bdf8" stroke-width="1" class="auth-ig-radar-delay"/>
                </g>

                <g transform="translate(1230, 450)" opacity="0.35">
                    <circle r="165" fill="none" stroke="#38bdf8" stroke-width="1" stroke-dasharray="12 10" class="auth-ig-spin-rev"/>
                    <circle r="122" fill="none" stroke="#60a5fa" stroke-width="1" stroke-dasharray="5 7" class="auth-ig-spin"/>
                    <circle r="80" fill="none" stroke="#38bdf8" stroke-width="1.2" class="auth-ig-radar"/>
                    <circle r="80" fill="none" stroke="#ef4444" stroke-width="1" class="auth-ig-radar-delay"/>
                </g>

                <!-- Flowing Infographic Data Connection Paths -->
                <path d="M 90 190 C 310 190, 390 360, 720 420 C 1050 480, 1140 240, 1360 220" fill="none" stroke="url(#authIgLineGrad)" stroke-width="2" class="auth-ig-dash"/>
                <path d="M 80 710 C 330 680, 420 510, 720 480 C 1020 450, 1130 670, 1370 700" fill="none" stroke="url(#authIgLineGrad)" stroke-width="2" class="auth-ig-dash-fast"/>
                <path d="M 210 110 L 390 280 L 560 280 M 1230 110 L 1050 280 L 880 280" fill="none" stroke="#38bdf8" stroke-opacity="0.35" stroke-width="1.5" class="auth-ig-dash"/>
                <path d="M 210 790 L 390 620 L 560 620 M 1230 790 L 1050 620 L 880 620" fill="none" stroke="#38bdf8" stroke-opacity="0.35" stroke-width="1.5" class="auth-ig-dash-fast"/>

                <!-- Glowing Data Nodes -->
                <g fill="#38bdf8">
                    <circle cx="90" cy="190" r="4.5"/><circle cx="390" cy="280" r="4"/>
                    <circle cx="1050" cy="280" r="4"/><circle cx="1360" cy="220" r="4.5"/>
                    <circle cx="80" cy="710" r="4.5"/><circle cx="390" cy="620" r="4"/>
                    <circle cx="1050" cy="620" r="4"/><circle cx="1370" cy="700" r="4.5"/>
                </g>
                <g fill="#ef4444" opacity="0.85">
                    <circle cx="210" cy="450" r="4"/>
                    <circle cx="1230" cy="450" r="4"/>
                </g>
            </svg>

            <!-- Continuous Animated Broadcast Signal Wave Ribbon (Bottom) -->
            <div class="absolute bottom-0 left-0 right-0 h-28 overflow-hidden opacity-45">
                <svg class="auth-ig-wave-track w-[200%] h-full" viewBox="0 0 2880 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,70 C180,20 360,115 540,65 C720,15 900,105 1080,60 C1260,15 1440,105 1440,70 C1620,20 1800,115 1980,65 C2160,15 2340,105 2520,60 C2700,15 2880,105 2880,70 L2880,120 L0,120 Z" fill="rgba(56,189,248,0.14)"/>
                    <path d="M0,70 C180,20 360,115 540,65 C720,15 900,105 1080,60 C1260,15 1440,105 1440,70 C1620,20 1800,115 1980,65 C2160,15 2340,105 2520,60 C2700,15 2880,105 2880,70" fill="none" stroke="#38bdf8" stroke-width="2" stroke-opacity="0.7"/>
                    <path d="M0,88 C200,120 400,30 600,82 C800,125 1000,35 1200,80 C1320,102 1440,88 1440,88 C1640,120 1840,30 2040,82 C2240,125 2440,35 2640,80 C2760,102 2880,88 2880,88" fill="none" stroke="#ef4444" stroke-width="1.5" stroke-opacity="0.55"/>
                </svg>
            </div>

            <!-- Floating Infographic Card 1 (Top-Left): Broadcast Audio Equalizer -->
            <div class="hidden lg:block auth-ig-float-1 absolute top-12 left-10 xl:left-16 w-64 rounded-2xl bg-slate-900/40 backdrop-blur-md border border-sky-300/20 p-4 text-white shadow-xl">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-sky-200">Spektrum Audio-Visual</span>
                    </div>
                    <i class="fas fa-broadcast-tower text-sky-300 text-xs"></i>
                </div>
                <div class="flex items-end justify-between gap-1.5 h-14 px-1">
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-sky-500 to-cyan-300" style="animation-duration:1.3s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-sky-500 to-cyan-300" style="animation-duration:1.9s; animation-delay:-0.4s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-blue-500 to-sky-300" style="animation-duration:1.5s; animation-delay:-0.8s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-sky-500 to-cyan-200" style="animation-duration:2.1s; animation-delay:-0.2s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-red-500 to-amber-300" style="animation-duration:1.4s; animation-delay:-0.6s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-sky-500 to-cyan-300" style="animation-duration:1.8s; animation-delay:-1.1s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-blue-500 to-sky-300" style="animation-duration:1.25s; animation-delay:-0.3s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-sky-500 to-cyan-300" style="animation-duration:2.0s; animation-delay:-0.9s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-sky-500 to-cyan-200" style="animation-duration:1.6s; animation-delay:-0.5s;"></span>
                    <span class="auth-ig-eq w-2.5 h-full rounded-t bg-gradient-to-t from-blue-500 to-sky-300" style="animation-duration:1.7s; animation-delay:-1.0s;"></span>
                </div>
                <div class="mt-3 pt-2 border-t border-white/10 flex justify-between text-[10px] text-sky-200/80 font-mono">
                    <span>HD / PCM 48kHz</span>
                    <span class="text-emerald-300">LIVE SIGNAL</span>
                </div>
            </div>

            <!-- Floating Infographic Card 2 (Bottom-Left): 4 Bidang Arsip Donut Infographic -->
            <div class="hidden lg:block auth-ig-float-2 absolute bottom-14 left-10 xl:left-16 w-64 rounded-2xl bg-slate-900/40 backdrop-blur-md border border-sky-300/20 p-4 text-white shadow-xl">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-sky-200">Indeks 4 Bidang Arsip</span>
                    <i class="fas fa-chart-pie text-cyan-300 text-xs"></i>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative w-14 h-14 shrink-0">
                        <svg viewBox="0 0 42 42" class="w-full h-full auth-ig-spin">
                            <circle cx="21" cy="21" r="15.9" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="4.5"/>
                            <circle cx="21" cy="21" r="15.9" fill="none" stroke="#38bdf8" stroke-width="4.5" stroke-dasharray="32 68" stroke-dashoffset="25"/>
                            <circle cx="21" cy="21" r="15.9" fill="none" stroke="#ef4444" stroke-width="4.5" stroke-dasharray="26 74" stroke-dashoffset="93"/>
                            <circle cx="21" cy="21" r="15.9" fill="none" stroke="#34d399" stroke-width="4.5" stroke-dasharray="22 78" stroke-dashoffset="67"/>
                            <circle cx="21" cy="21" r="15.9" fill="none" stroke="#fbbf24" stroke-width="4.5" stroke-dasharray="20 80" stroke-dashoffset="45"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-[10px] font-bold font-mono text-white">AV</span>
                    </div>
                    <div class="flex-1 space-y-1.5 text-[10px] text-sky-100/90">
                        <div class="flex items-center justify-between"><span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-sky-400"></span>Program</span><span class="font-mono text-sky-200">Full</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-500"></span>Berita</span><span class="font-mono text-sky-200">Daerah</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>KMB</span><span class="font-mono text-sky-200">Digital</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Promo</span><span class="font-mono text-sky-200">Siaran</span></div>
                    </div>
                </div>
            </div>

            <!-- Floating Infographic Card 3 (Top-Right): Video Archive Timeline -->
            <div class="hidden lg:block auth-ig-float-3 absolute top-12 right-10 xl:right-16 w-64 rounded-2xl bg-slate-900/40 backdrop-blur-md border border-sky-300/20 p-4 text-white shadow-xl">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-sky-200">Timeline Digital AV</span>
                    <i class="fas fa-film text-amber-300 text-xs"></i>
                </div>
                <div class="relative bg-slate-950/50 rounded-lg p-2.5 space-y-2 border border-white/10 overflow-hidden">
                    <div class="auth-ig-playhead absolute top-0 bottom-0 w-0.5 bg-red-500 shadow-[0_0_8px_#ef4444]"></div>
                    <div class="flex gap-1 h-3">
                        <div class="w-1/3 rounded-sm bg-sky-400/70"></div>
                        <div class="w-1/2 rounded-sm bg-cyan-300/60"></div>
                        <div class="w-1/6 rounded-sm bg-blue-400/70"></div>
                    </div>
                    <div class="flex gap-1 h-3">
                        <div class="w-1/4 rounded-sm bg-emerald-400/65"></div>
                        <div class="w-2/5 rounded-sm bg-sky-500/65"></div>
                        <div class="w-1/3 rounded-sm bg-amber-400/65"></div>
                    </div>
                    <div class="flex gap-1 h-2">
                        <div class="w-full rounded-sm bg-white/15"></div>
                    </div>
                </div>
                <div class="mt-2.5 flex justify-between text-[10px] font-mono text-sky-200/80">
                    <span>00:14:28:12</span>
                    <span class="text-cyan-300">2024–2045</span>
                </div>
            </div>

            <!-- Floating Infographic Card 4 (Bottom-Right): Archive Telemetry & Metadata -->
            <div class="hidden lg:block auth-ig-float-4 absolute bottom-14 right-10 xl:right-16 w-64 rounded-2xl bg-slate-900/40 backdrop-blur-md border border-sky-300/20 p-4 text-white shadow-xl">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-sky-200">LPP TVRI Stasiun Maluku</span>
                    <i class="fas fa-database text-emerald-300 text-xs"></i>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="text-sky-200/80">Metadata &amp; Bukti Tayang</span>
                        <span class="font-mono font-bold text-emerald-300">SYNC</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full w-4/5 rounded-full bg-gradient-to-r from-sky-400 to-emerald-400 animate-pulse"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] pt-1 text-sky-200/80 font-mono">
                        <span><i class="fas fa-shield-halved text-sky-300 mr-1"></i>AES-256</span>
                        <span><i class="fas fa-server text-cyan-300 mr-1"></i>NODE-MLK</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden flex flex-col shadow-2xl relative z-10 border border-slate-200 m-4 transform transition-all">
            <div class="p-8 text-center bg-slate-50 border-b border-slate-200 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#005aa9 1px, transparent 1px); background-size: 10px 10px;"></div>
                <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-12 w-auto mx-auto mb-5 relative z-10 object-contain">
                <h2 class="font-sports text-2xl uppercase italic tracking-wide text-slate-800 relative z-10">Arsip Audio Visual TVRI Maluku</h2>
                <p class="text-xs text-slate-500 mt-2 font-medium relative z-10">Portal Kearsipan Internal. Silakan masuk untuk mengakses data.</p>
            </div>
            <div class="p-8 bg-white">
                <form id="auth-form" onsubmit="handleLogin(event)" autocomplete="off" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">ID Pengguna / Username</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-3.5 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="text" id="login-user" name="tvri_uid_field" value="" required autocomplete="off" readonly onfocus="this.removeAttribute('readonly');" placeholder="Masukkan username" class="w-full border border-slate-300 rounded-lg pl-10 pr-4 py-3 text-sm focus:border-tvri-blue focus:ring-1 focus:ring-tvri-blue outline-none transition-all bg-slate-50 focus:bg-white cursor-text">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi / Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3.5 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="password" id="login-pass" name="tvri_key_field" value="" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');" placeholder="Masukkan password" class="w-full border border-slate-300 rounded-lg pl-10 pr-4 py-3 text-sm focus:border-tvri-blue focus:ring-1 focus:ring-tvri-blue outline-none transition-all bg-slate-50 focus:bg-white cursor-text">
                        </div>
                    </div>
                    <div class="pt-4">
                        <button type="submit" id="login-submit-btn" class="w-full py-3.5 text-sm font-bold text-white bg-tvri-blue hover:bg-tvri-dark rounded-lg transition-all shadow-lg hover:shadow-xl hover:shadow-blue-500/20 flex items-center justify-center gap-2 transform hover:-translate-y-0.5">
                            Masuk ke Aplikasi <i class="fas fa-sign-in-alt"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
