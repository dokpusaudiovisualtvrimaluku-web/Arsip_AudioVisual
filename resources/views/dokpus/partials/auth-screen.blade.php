    <!-- ================= AUTHENTICATION SCREEN (GATEKEEPER) ================= -->
    <div id="auth-screen" class="fixed inset-0 z-[100] flex items-center justify-center bg-tvri-dark bg-cover bg-center bg-no-repeat transition-opacity duration-500 {{ $isAuthenticated ? 'hidden opacity-0' : '' }}" style="background-image: url('https://images.unsplash.com/photo-1518605368461-1e1e367dc543?q=80&w=1920&auto=format&fit=crop'); background-blend-mode: overlay; background-color: rgba(0, 58, 112, 0.85);">
        <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden flex flex-col shadow-2xl relative border border-slate-200 m-4 transform transition-all">
            <div class="p-8 text-center bg-slate-50 border-b border-slate-200 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#005aa9 1px, transparent 1px); background-size: 10px 10px;"></div>
                <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-12 w-auto mx-auto mb-5 relative z-10 object-contain">
                <h2 class="font-sports text-2xl uppercase italic tracking-wide text-slate-800 relative z-10">Arsip Audio Visual TVRI Maluku</h2>
                <p class="text-xs text-slate-500 mt-2 font-medium relative z-10">Portal Kearsipan Internal. Silakan masuk untuk mengakses data.</p>
            </div>
            <div class="p-8 bg-white">
                <form id="auth-form" onsubmit="handleLogin(event)" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">ID Pengguna / Username</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-3.5 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="text" id="login-user" name="username" required placeholder="Masukkan username" class="w-full border border-slate-300 rounded-lg pl-10 pr-4 py-3 text-sm focus:border-tvri-blue focus:ring-1 focus:ring-tvri-blue outline-none transition-all bg-slate-50 focus:bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi / Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3.5 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="password" id="login-pass" name="password" required placeholder="Masukkan password" class="w-full border border-slate-300 rounded-lg pl-10 pr-4 py-3 text-sm focus:border-tvri-blue focus:ring-1 focus:ring-tvri-blue outline-none transition-all bg-slate-50 focus:bg-white">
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
