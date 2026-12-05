@extends('layouts.app')

@section('title', 'Arsip Audio Visual TVRI Maluku')

@section('content')
    @include('dokpus.partials.auth-screen')

    <!-- ================= MAIN APP WRAPPER (HIDDEN INITIALLY) ================= -->
    <div id="app-wrapper" class="{{ $isAuthenticated ? '' : 'hidden opacity-0' }} transition-opacity duration-500">
        @include('dokpus.partials.header')

        <!-- MAIN Dynamic SPA Container -->
        <main id="main-content">
            @include('dokpus.partials.tab-beranda')
            @include('dokpus.partials.tab-live')
            @include('dokpus.partials.tab-katalog')
            @include('dokpus.partials.tab-admin')
        </main>

        @include('dokpus.partials.footer')
        @include('dokpus.partials.modals-drawers')
    </div> <!-- END OF APP WRAPPER -->
@endsection

@push('scripts')
    <script>
        // --- 1. DOKPUS AUDIO VISUAL TVRI MALUKU DATABASE (FROM LARAVEL BACKEND) ---
        let ARCHIVE_DATABASE = @json($initialArchives);
        let savedArchives = @json($initialBookmarks);
        let liveChats = @json($initialLiveChats);
        let isAuthenticated = @json($isAuthenticated);

        const ROUTES = {
            login: @json(route('auth.login')),
            logout: @json(route('auth.logout')),
            archivesIndex: @json(route('api.archives.index')),
            archivesStore: @json(route('api.archives.store')),
            archivesBase: @json(url('/api/archives')),
            bookmarksBase: @json(url('/api/bookmarks')),
            liveChatsIndex: @json(route('api.live-chats.index')),
            liveChatsStore: @json(route('api.live-chats.store')),
            aiPunditAsk: @json(route('api.ai-pundit.ask')),
        };

        // --- 2. APP STATE & ROUTING ---
        let currentTab = 'beranda';
        let searchQuery = '';
        let currentFilter = 'all';
        let activeArchiveId = null;
        let tempUploadedFile = null;

        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '';
        }

        function setCsrfToken(token) {
            if (!token) return;
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) meta.setAttribute('content', token);
        }

        // Initialisasi Skrip
        window.addEventListener('DOMContentLoaded', () => {
            if (!isAuthenticated) {
                document.getElementById('auth-screen').classList.remove('hidden');
            } else {
                initAuthenticatedApp();
            }

            // Preview URL gambar saat admin mengetik URL secara langsung
            const imgUrlInput = document.getElementById('admin-img');
            if (imgUrlInput) {
                imgUrlInput.addEventListener('input', () => {
                    const val = imgUrlInput.value.trim();
                    if (val) {
                        tempUploadedFile = null;
                        document.getElementById('admin-img-upload').value = '';
                        document.getElementById('admin-img-preview').src = val;
                        document.getElementById('admin-img-preview-container').classList.remove('hidden');
                    } else if (!tempUploadedFile) {
                        document.getElementById('admin-img-preview-container').classList.add('hidden');
                    }
                });
            }
        });

        function initAuthenticatedApp() {
            renderGrids();
            renderCatalog();
            updateBookmarkTrayUI();
            initLiveTVCanvas();
            renderLiveChats();
            renderAdminTable();

            // Buka modal video otomatis jika mengakses tautan berbagi (?video=CODE)
            const params = new URLSearchParams(window.location.search);
            const sharedVideoId = params.get('video');
            if (sharedVideoId && ARCHIVE_DATABASE.some(a => a.id === sharedVideoId)) {
                openArchiveDetails(sharedVideoId);
            }
        }

        // Proses Login & Buka Gembok Aplikasi (Laravel Auth)
        async function handleLogin(e) {
            e.preventDefault();
            const username = document.getElementById('login-user').value.trim();
            const password = document.getElementById('login-pass').value;
            const submitBtn = document.getElementById('login-submit-btn');

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Memverifikasi...`;

            try {
                const response = await fetch(ROUTES.login, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({ username, password }),
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    showToast(data.message || 'Username atau kata sandi tidak valid!', 'error');
                    return;
                }

                setCsrfToken(data.csrf_token);
                isAuthenticated = true;
                ARCHIVE_DATABASE = data.archives || [];
                savedArchives = data.bookmarks || [];
                liveChats = data.liveChats || [];

                unlockApp();
                showToast(data.message || 'Autentikasi berhasil. Selamat datang di Portal Dokpus Audio Visual TVRI Maluku.', 'success');
            } catch (err) {
                showToast('Gagal terhubung ke server autentikasi.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `Masuk ke Aplikasi <i class="fas fa-sign-in-alt"></i>`;
            }
        }

        // Transisi masuk ke dalam dasbor utama
        function clearLoginInputs() {
            const u = document.getElementById('login-user');
            const p = document.getElementById('login-pass');
            if (u) { u.value = ''; u.setAttribute('readonly', 'readonly'); }
            if (p) { p.value = ''; p.setAttribute('readonly', 'readonly'); }
        }

        window.addEventListener('pageshow', clearLoginInputs);

        function unlockApp() {
            clearLoginInputs();
            document.getElementById('auth-screen').classList.add('opacity-0');

            setTimeout(() => {
                document.getElementById('auth-screen').classList.add('hidden');

                const appWrapper = document.getElementById('app-wrapper');
                appWrapper.classList.remove('hidden');

                // Mulai muat data ke dalam DOM
                initAuthenticatedApp();

                setTimeout(() => appWrapper.classList.remove('opacity-0'), 50);
            }, 500); // Sinkronisasi dengan durasi CSS transition
        }

        // Kunci kembali aplikasi (Logout Laravel Auth)
        async function logoutApp() {
            try {
                const response = await fetch(ROUTES.logout, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                });
                const data = await response.json();
                if (data.csrf_token) setCsrfToken(data.csrf_token);
            } catch (err) {
                // Tetap kunci antarmuka walau permintaan jaringan gagal
            }

            isAuthenticated = false;
            ARCHIVE_DATABASE = [];
            savedArchives = [];
            liveChats = [];

            const appWrapper = document.getElementById('app-wrapper');
            appWrapper.classList.add('opacity-0');

            setTimeout(() => {
                appWrapper.classList.add('hidden');

                const authScreen = document.getElementById('auth-screen');
                authScreen.classList.remove('hidden');
                document.getElementById('auth-form').reset();
                clearLoginInputs();

                setTimeout(() => authScreen.classList.remove('opacity-0'), 50);

                // Setel ulang tab ke default untuk login berikutnya
                switchTab('beranda');
                showToast('Aplikasi terkunci. Anda telah keluar.', 'info');
            }, 500);
        }

        // Pindah antar menu tabulasi antarmuka (SPA)
        function switchTab(tabId) {
            currentTab = tabId;
            document.querySelectorAll('.spa-tab').forEach(el => el.classList.add('hidden'));

            // Reset gaya navigasi (Tema Cerah)
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('text-tvri-blue', 'font-bold', 'border-b-2', 'border-tvri-blue');
                btn.classList.add('text-slate-500');
            });
            document.querySelectorAll('.mob-nav-btn').forEach(btn => {
                btn.classList.remove('bg-tvri-blue', 'text-white');
                btn.classList.add('bg-white', 'text-slate-600');
            });

            if (tabId === 'live') {
                isLiveStreaming = true;
                resizeLiveCanvas();
                startLiveSimulation();
            } else {
                isLiveStreaming = false;
                if (liveAnimFrame) cancelAnimationFrame(liveAnimFrame);
            }

            // Tampilkan tab terpilih
            const tabEl = document.getElementById(`tab-${tabId}`);
            if (tabEl) tabEl.classList.remove('hidden');

            // Sorot (Highlight) Menu Navigasi Desktop
            const deskNav = document.getElementById(`nav-${tabId}`);
            if (deskNav) deskNav.classList.add('text-tvri-blue', 'font-bold', 'border-b-2', 'border-tvri-blue');

            // Sorot Menu Navigasi Seluler
            const mobNav = document.getElementById(`mob-nav-${tabId}`);
            if (mobNav) {
                mobNav.classList.add('bg-tvri-blue', 'text-white');
                mobNav.classList.remove('bg-white', 'text-slate-600');
            }

            if (tabId === 'admin') {
                renderAdminTable();
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function handleGlobalSearch(val) {
            searchQuery = val.trim().toLowerCase();
            if (currentTab !== 'katalog') {
                switchTab('katalog');
                filterCatalog('all');
            } else {
                renderCatalog();
            }
        }

        // Render Infographics & Metadata on Homepage
        function renderGrids() {
            // 1. Calculate Total Archives
            const totalArsip = ARCHIVE_DATABASE.length;
            const totalEl = document.getElementById('info-total-arsip');
            if (totalEl) totalEl.textContent = totalArsip;

            // 2. Calculate Approximate Total Duration
            let totalMinutes = 0;
            ARCHIVE_DATABASE.forEach(item => {
                const parts = String(item.duration || '').split(':');
                if (parts.length === 2) {
                    const mins = parseInt(parts[0], 10) || 0;
                    const secs = parseInt(parts[1], 10) || 0;
                    totalMinutes += mins + (secs / 60);
                }
            });
            const totalHours = Math.floor(totalMinutes / 60);
            const durasiEl = document.getElementById('info-total-durasi');
            if (durasiEl) durasiEl.innerHTML = `${totalHours} <span class="text-sm font-bold text-slate-500">Jam</span>`;

            // 3. Render Category Distribution Chart
            const categories = ['Program', 'Berita', 'KMB', 'Promo'];
            const categoryColors = {
                'Program': 'bg-tvri-blue',
                'Berita': 'bg-emerald-500',
                'KMB': 'bg-purple-500',
                'Promo': 'bg-amber-500'
            };

            let barsHtml = '';
            categories.forEach(cat => {
                const count = ARCHIVE_DATABASE.filter(a => a.category === cat).length;
                const percentage = totalArsip > 0 ? Math.round((count / totalArsip) * 100) : 0;
                barsHtml += `
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-700 mb-2">
                            <span>${cat}</span>
                            <span>${count} Video (${percentage}%)</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-slate-200">
                            <div class="${categoryColors[cat]} h-3 rounded-full transition-all duration-1000" style="width: ${percentage}%"></div>
                        </div>
                    </div>
                `;
            });
            const barsContainer = document.getElementById('info-category-bars');
            if (barsContainer) barsContainer.innerHTML = barsHtml;
        }

        function filterCatalog(category) {
            currentFilter = category;

            const badges = {
                'all': document.getElementById('cat-filter-all'),
                'Program': document.getElementById('cat-filter-program'),
                'Berita': document.getElementById('cat-filter-berita'),
                'KMB': document.getElementById('cat-filter-kmb'),
                'Promo': document.getElementById('cat-filter-promo')
            };

            Object.keys(badges).forEach(key => {
                if (badges[key]) {
                    if (key === category) {
                        badges[key].className = "bg-tvri-blue text-white px-4 py-2 rounded-full uppercase tracking-wider transition-all font-bold shadow-md";
                    } else {
                        badges[key].className = "bg-white hover:bg-slate-50 text-slate-600 px-4 py-2 rounded-full uppercase tracking-wider border border-slate-200 transition-all font-bold";
                    }
                }
            });

            renderCatalog();
        }

        function renderCatalog() {
            const grid = document.getElementById('catalog-grid');
            const noResults = document.getElementById('catalog-no-results');
            if (!grid || !noResults) return;

            let filtered = ARCHIVE_DATABASE;

            if (currentFilter !== 'all') {
                filtered = filtered.filter(a => a.category === currentFilter);
            }

            if (searchQuery) {
                filtered = filtered.filter(a =>
                    a.title.toLowerCase().includes(searchQuery) ||
                    a.desc.toLowerCase().includes(searchQuery) ||
                    a.category.toLowerCase().includes(searchQuery)
                );
            }

            if (filtered.length === 0) {
                grid.classList.add('hidden');
                noResults.classList.remove('hidden');
            } else {
                grid.classList.remove('hidden');
                noResults.classList.add('hidden');
                grid.innerHTML = filtered.map(item => `
                    <div class="bg-white rounded-xl overflow-hidden border border-slate-200 hover:border-tvri-blue hover:shadow-xl hover:shadow-blue-500/10 transition-all cursor-pointer group shadow-md flex flex-col" onclick="openArchiveDetails('${escapeHTML(item.id)}')">
                        <div class="relative aspect-video overflow-hidden bg-slate-900">
                            <img src="${escapeHTML(item.img)}" alt="${escapeHTML(item.title)}" class="w-full h-full object-cover group-hover:scale-110 group-hover:opacity-90 transition-all duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80"></div>
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <i class="fas fa-play-circle text-4xl text-white drop-shadow-lg"></i>
                            </div>
                            <div class="absolute bottom-2 right-2 bg-black/80 text-white px-2 py-0.5 rounded text-[10px] font-mono font-bold">${escapeHTML(item.duration)}</div>
                            <div class="absolute top-2 left-2 ${escapeHTML(item.badgeColor)} text-white text-[9px] font-bold px-1.5 py-0.5 rounded uppercase shadow-sm">${escapeHTML(item.badge)}</div>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <div class="flex items-center justify-between gap-2 text-[9px] text-tvri-blue font-bold uppercase tracking-wider mb-2">
                                <span><i class="fas fa-video mr-1"></i> ${escapeHTML(item.category)}</span>
                                <button type="button" onclick="event.stopPropagation(); openAdminModal('${escapeHTML(item.id)}')" class="text-slate-500 hover:text-tvri-blue bg-slate-100 hover:bg-blue-50 border border-slate-200 px-2 py-0.5 rounded transition-colors normal-case font-bold" title="Edit Media">
                                    <i class="fas fa-pen mr-1"></i>Edit
                                </button>
                            </div>
                            <h3 class="font-extrabold text-sm text-slate-800 group-hover:text-tvri-blue transition-colors line-clamp-2 mb-2 leading-snug">${escapeHTML(item.title)}</h3>
                            <p class="text-[10px] text-slate-500 line-clamp-3 mt-auto leading-relaxed font-medium">${escapeHTML(item.desc)}</p>
                        </div>
                    </div>
                `).join('');
            }
        }

        function openArchiveDetails(archiveId) {
            const asset = ARCHIVE_DATABASE.find(a => a.id === archiveId);
            if (!asset) return;

            activeArchiveId = archiveId;
            const modal = document.getElementById('archive-modal');

            // Populate Details
            document.getElementById('modal-archive-title').textContent = asset.title;
            document.getElementById('meta-title-full').textContent = asset.title;
            document.getElementById('modal-archive-desc').textContent = asset.desc;
            document.getElementById('meta-id').textContent = `AV-TVRI-${asset.id}`;
            document.getElementById('meta-duration').textContent = `${asset.duration} • ${asset.file_format || 'MP4'} (${asset.resolution || '1920 × 1080'})`;
            document.getElementById('modal-thumbnail').src = asset.img;

            const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
            setText('meta-classification-code', asset.classification_code || 'AV.01');
            setText('meta-broadcast-date', asset.broadcast_date || '-');
            setText('meta-security', asset.security_classification_label || 'Biasa / Terbuka');
            setText('meta-retention', `${asset.active_retention_years ?? 2}th Aktif / ${asset.inactive_retention_years ?? 3}th Inaktif • ${asset.final_disposition_label || 'Dinilai Kembali'} (s/d ${asset.retention_until || '-'})`);
            setText('meta-copyright', asset.copyright_license || 'Hak Cipta LPP TVRI Stasiun Maluku');
            setText('meta-responsible', asset.responsible_person || 'Tim Arsip TVRI Maluku');
            const stArch = document.getElementById('meta-status-archival');
            if (stArch) stArch.innerHTML = `<i class="fas fa-check-circle"></i> ${escapeHTML(asset.retention_phase_label || 'Retensi Aktif')}`;

            // Assign Link to Button
            const linkBtn = document.getElementById('modal-external-link-btn');
            linkBtn.href = asset.link;

            const badge = document.getElementById('modal-category-badge');
            badge.textContent = asset.category;
            badge.className = `${asset.badgeColor} text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider shadow-sm`;

            updateModalBookmarkBtn(archiveId);

            // Animate Modal In
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
            }, 10);
        }

        function closeArchivePlayer() {
            const modal = document.getElementById('archive-modal');
            modal.classList.add('opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function updateModalBookmarkBtn(archiveId) {
            const btn = document.getElementById('modal-btn-save');
            if (!btn) return;
            const isSaved = savedArchives.some(a => a.id === archiveId);

            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
            newBtn.addEventListener('click', () => toggleBookmark(archiveId));

            if (isSaved) {
                newBtn.innerHTML = `<i class="fas fa-bookmark text-tvri-blue"></i> Tersimpan`;
                newBtn.classList.add('border-tvri-blue', 'text-tvri-blue', 'bg-blue-50');
                newBtn.classList.remove('text-slate-700', 'bg-white', 'border-slate-300');
            } else {
                newBtn.innerHTML = `<i class="far fa-bookmark"></i> Simpan Playlist`;
                newBtn.classList.remove('border-tvri-blue', 'text-tvri-blue', 'bg-blue-50');
                newBtn.classList.add('text-slate-700', 'bg-white', 'border-slate-300');
            }
        }

        let liveCanvas, liveCtx;
        let isLiveStreaming = false;
        let isLiveMuted = false;
        let liveAnimFrame;
        let grassOffset = 0;
        let liveCanvasInitialized = false;

        function initLiveTVCanvas() {
            liveCanvas = document.getElementById('live-canvas');
            if (!liveCanvas) return;
            liveCtx = liveCanvas.getContext('2d');
            resizeLiveCanvas();
            if (!liveCanvasInitialized) {
                window.addEventListener('resize', resizeLiveCanvas);
                liveCanvasInitialized = true;
            }
        }

        function resizeLiveCanvas() {
            if (!liveCanvas || !liveCanvas.parentElement) return;
            const width = liveCanvas.parentElement.clientWidth || 640;
            liveCanvas.width = width;
            liveCanvas.height = liveCanvas.parentElement.clientHeight || (width * 9 / 16);
        }

        function startLiveSimulation() {
            if (!isLiveStreaming || !liveCanvas || !liveCtx) return;

            const w = liveCanvas.width;
            const h = liveCanvas.height;

            if (isLiveMuted) {
                // Static paused screen
                liveCtx.fillStyle = '#1e293b'; // slate-800
                liveCtx.fillRect(0, 0, w, h);
                liveCtx.fillStyle = '#94a3b8'; // slate-400
                liveCtx.font = 'bold 20px sans-serif';
                liveCtx.textAlign = 'center';
                liveCtx.fillText("SIARAN DIJEDA", w / 2, h / 2);
            } else {
                // Simulate Football Pitch camera pan
                liveCtx.fillStyle = '#1b4d3e';
                liveCtx.fillRect(0, 0, w, h);

                // Draw grass stripes
                liveCtx.fillStyle = '#225e4d';
                const stripeWidth = 80;
                for (let x = (-stripeWidth + (grassOffset % (stripeWidth * 2))); x < w; x += stripeWidth * 2) {
                    liveCtx.fillRect(x, 0, stripeWidth, h);
                }

                // Field lines
                liveCtx.strokeStyle = 'rgba(255,255,255,0.6)';
                liveCtx.lineWidth = 4;
                liveCtx.beginPath();
                liveCtx.arc(w / 2 - grassOffset, h / 2, 100, 0, Math.PI * 2);
                liveCtx.stroke();

                liveCtx.beginPath();
                liveCtx.moveTo(w / 2 - grassOffset, 0);
                liveCtx.lineTo(w / 2 - grassOffset, h);
                liveCtx.stroke();

                grassOffset += 0.7; // simulate moving camera

                // Subtle Vignette
                const grad = liveCtx.createRadialGradient(w / 2, h / 2, h / 3, w / 2, h / 2, w);
                grad.addColorStop(0, 'transparent');
                grad.addColorStop(1, 'rgba(0,0,0,0.4)');
                liveCtx.fillStyle = grad;
                liveCtx.fillRect(0, 0, w, h);
            }

            liveAnimFrame = requestAnimationFrame(startLiveSimulation);
        }

        function toggleLivePlay() {
            const btn = document.getElementById('btn-live-play');
            isLiveMuted = !isLiveMuted;
            if (isLiveMuted) {
                btn.innerHTML = `<i class="fas fa-play"></i>`;
                showToast("Siaran dijeda.", "info");
            } else {
                btn.innerHTML = `<i class="fas fa-pause"></i>`;
                showToast("Melanjutkan siaran langsung.", "info");
            }
        }

        function toggleLiveMute() {
            const btn = document.getElementById('btn-live-mute');
            if (btn.innerHTML.includes('volume-up')) {
                btn.innerHTML = `<i class="fas fa-volume-mute"></i>`;
                showToast("Suara dinonaktifkan.", "info");
            } else {
                btn.innerHTML = `<i class="fas fa-volume-up"></i>`;
                showToast("Suara diaktifkan.", "info");
            }
        }

        function renderLiveChats() {
            const container = document.getElementById('live-chat-box');
            if (!container) return;

            if (!liveChats || liveChats.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-[10px] text-slate-500 my-4 flex flex-col items-center gap-2">
                        <i class="fas fa-circle-notch fa-spin text-xl text-tvri-blue"></i>
                        Menghubungkan ke server obrolan stadion...
                    </div>
                `;
                return;
            }

            container.innerHTML = liveChats.map(item => `
                <div class="border-b border-slate-100 pb-2 mb-2 last:border-0">
                    <span class="font-bold text-tvri-blue">${escapeHTML(item.isMine ? 'Anda' : item.sender)}:</span>
                    <span class="text-slate-700">${escapeHTML(item.message)}</span>
                </div>
            `).join('');
            container.scrollTop = container.scrollHeight;
        }

        async function sendLiveChatMessage(e) {
            e.preventDefault();
            const input = document.getElementById('chat-input');
            const container = document.getElementById('live-chat-box');
            const message = input.value.trim();
            if (!message) return;

            input.value = '';

            try {
                const response = await fetch(ROUTES.liveChatsStore, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({ message }),
                });

                const data = await response.json();
                if (!response.ok || !data.success) {
                    showToast(data.message || 'Gagal mengirim pesan obrolan.', 'error');
                    return;
                }

                const wasEmpty = liveChats.length === 0;
                liveChats.push(data.chat);

                if (wasEmpty) {
                    container.innerHTML = '';
                }

                const newMsg = document.createElement('div');
                newMsg.className = 'border-b border-slate-100 pb-2 mb-2 last:border-0 opacity-0 transform translate-y-2 transition-all duration-300';
                newMsg.innerHTML = `<span class="font-bold text-tvri-blue">Anda:</span> <span class="text-slate-700">${escapeHTML(data.chat.message)}</span>`;
                container.appendChild(newMsg);

                setTimeout(() => newMsg.classList.remove('opacity-0', 'translate-y-2'), 50);
                container.scrollTop = container.scrollHeight;
            } catch (err) {
                showToast('Gagal mengirim pesan ke server.', 'error');
            }
        }

        function toggleBookmarkPanel() {
            const drawer = document.getElementById('bookmark-drawer');
            drawer.classList.toggle('translate-x-full');
        }

        async function toggleBookmark(archiveId) {
            try {
                const response = await fetch(`${ROUTES.bookmarksBase}/${encodeURIComponent(archiveId)}/toggle`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                });

                const data = await response.json();
                if (!response.ok || !data.success) {
                    showToast(data.message || 'Gagal memperbarui playlist.', 'error');
                    return;
                }

                savedArchives = data.bookmarks || [];
                showToast(data.message, data.saved ? 'success' : 'info');
                updateBookmarkTrayUI();
                updateModalBookmarkBtn(archiveId);
            } catch (err) {
                showToast('Gagal menyimpan playlist ke database.', 'error');
            }
        }

        function updateBookmarkTrayUI() {
            const list = document.getElementById('bookmark-list');
            const emptyState = document.getElementById('bookmark-empty-state');
            const badge = document.getElementById('bookmark-badge');

            if (!list) return;

            if (savedArchives.length === 0) {
                list.innerHTML = '';
                emptyState.classList.remove('hidden');
                badge.classList.add('hidden');
            } else {
                emptyState.classList.add('hidden');
                badge.classList.remove('hidden');
                badge.textContent = savedArchives.length;

                list.innerHTML = savedArchives.map(item => `
                    <div class="flex flex-col bg-white border border-slate-200 p-3 rounded-xl hover:border-tvri-blue transition-all group shadow-sm">
                        <div class="flex gap-3">
                            <div class="relative w-24 aspect-video rounded-lg overflow-hidden shrink-0 cursor-pointer" onclick="openArchiveDetails('${escapeHTML(item.id)}')">
                                <img src="${escapeHTML(item.img)}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                                <div class="absolute bottom-1 right-1 bg-black/70 text-white px-1 rounded text-[8px] font-bold">${escapeHTML(item.duration)}</div>
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-xs text-slate-800 line-clamp-2 cursor-pointer hover:text-tvri-blue transition-colors" onclick="openArchiveDetails('${escapeHTML(item.id)}')">${escapeHTML(item.title)}</h4>
                                    <span class="text-[9px] text-tvri-blue font-bold uppercase mt-1 inline-block bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100">${escapeHTML(item.category)}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-end mt-3 pt-2 border-t border-slate-100 gap-3">
                            <a href="${escapeHTML(item.link)}" target="_blank" class="text-[9px] font-bold text-tvri-blue hover:text-blue-700 uppercase tracking-wider bg-blue-50 px-2 py-1 rounded"><i class="fas fa-external-link-alt"></i> Buka Link</a>
                            <button onclick="toggleBookmark('${escapeHTML(item.id)}')" class="text-[9px] font-bold text-slate-400 hover:text-red-500 uppercase tracking-wider px-2 py-1"><i class="fas fa-trash"></i> Hapus</button>
                        </div>
                    </div>
                `).join('');
            }
        }

        function shareArchiveMetadata() {
            const baseUrl = window.location.origin + window.location.pathname;
            const tempUrl = `${baseUrl}?video=${encodeURIComponent(activeArchiveId)}`;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(tempUrl).then(() => {
                    showToast("Tautan halaman video disalin!", "success");
                }).catch(() => fallbackCopy(tempUrl));
            } else {
                fallbackCopy(tempUrl);
            }
        }

        function fallbackCopy(text) {
            const tempInput = document.createElement("input");
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            showToast("Tautan halaman video disalin!", "success");
        }

        function showToast(message, type = "info") {
            const toast = document.getElementById('toast-box');
            const icon = document.getElementById('toast-icon');
            const text = document.getElementById('toast-message');

            text.textContent = message;
            if (type === "success") icon.className = "fas fa-check-circle text-emerald-400 text-lg";
            else if (type === "error") icon.className = "fas fa-exclamation-triangle text-red-400 text-lg";
            else icon.className = "fas fa-info-circle text-blue-400 text-lg";

            toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
            setTimeout(() => toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none'), 3000);
        }

        // --- ADMIN DATABASE LOGIC (LARAVEL CRUD) ---
        function renderAdminTable() {
            const tbody = document.getElementById('admin-table-body');
            if (!tbody) return;

            tbody.innerHTML = ARCHIVE_DATABASE.map(item => `
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="p-4">
                        <img src="${escapeHTML(item.img)}" class="w-full h-16 object-cover rounded shadow-sm border border-slate-200">
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-slate-800 line-clamp-1">${escapeHTML(item.title)}</div>
                        <div class="text-[10px] font-mono text-slate-500 mt-1">ID: AV-TVRI-${escapeHTML(item.id)}</div>
                        <div class="text-[10px] text-slate-400 line-clamp-1 mt-1">${escapeHTML(item.desc)}</div>
                    </td>
                    <td class="p-4">
                        <span class="${escapeHTML(item.badgeColor)} text-white text-[10px] px-2 py-0.5 rounded font-bold uppercase whitespace-nowrap shadow-sm">${escapeHTML(item.category)}</span>
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="openAdminModal('${escapeHTML(item.id)}')" class="w-8 h-8 rounded-full bg-blue-50 text-tvri-blue hover:bg-tvri-blue hover:text-white transition-colors border border-blue-100" title="Edit Data">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteAdminData('${escapeHTML(item.id)}')" class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors border border-red-100" title="Hapus Data">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function openAdminModal(id = null) {
            const modal = document.getElementById('admin-form-modal');
            const form = document.getElementById('admin-form');
            form.reset();

            // Reset image upload state
            tempUploadedFile = null;
            document.getElementById('admin-img-upload').value = '';
            document.getElementById('admin-img-preview-container').classList.add('hidden');
            document.getElementById('admin-img-preview').src = '';

            if (id) {
                const item = ARCHIVE_DATABASE.find(a => a.id === id);
                if (item) {
                    document.getElementById('admin-modal-title').innerHTML = '<i class="fas fa-edit text-tvri-blue mr-2"></i>Edit Informasi Video';
                    document.getElementById('admin-id').value = item.id;
                    document.getElementById('admin-title').value = item.title;
                    document.getElementById('admin-desc').value = item.desc;
                    document.getElementById('admin-category').value = item.category;
                    document.getElementById('admin-duration').value = item.duration;
                    document.getElementById('admin-link').value = item.link;
                    document.getElementById('admin-img').value = item.img;
                    document.getElementById('admin-badge').value = item.badge;
                    document.getElementById('admin-badge-color').value = item.badgeColor;
                    document.getElementById('admin-classification-code').value = item.classification_code || '';
                    document.getElementById('admin-broadcast-date').value = item.broadcast_date || '';
                    document.getElementById('admin-file-format').value = item.file_format || 'MP4';
                    document.getElementById('admin-resolution').value = item.resolution || '1920 × 1080';
                    document.getElementById('admin-security-classification').value = item.security_classification || 'biasa';
                    document.getElementById('admin-retention-active').value = item.active_retention_years ?? 2;
                    document.getElementById('admin-retention-inactive').value = item.inactive_retention_years ?? 3;
                    document.getElementById('admin-final-disposition').value = item.final_disposition || 'dinilai_kembali';
                    document.getElementById('admin-copyright').value = item.copyright_license || '';
                    document.getElementById('admin-responsible').value = item.responsible_person || '';

                    // Tampilkan preview gambar yang sudah ada
                    if (item.img) {
                        document.getElementById('admin-img-preview').src = item.img;
                        document.getElementById('admin-img-preview-container').classList.remove('hidden');
                    }
                }
            } else {
                document.getElementById('admin-modal-title').innerHTML = '<i class="fas fa-plus-circle text-tvri-blue mr-2"></i>Tambah Video Baru';
                document.getElementById('admin-id').value = '';
            }

            modal.classList.remove('hidden');
            setTimeout(() => modal.classList.remove('opacity-0'), 10);
        }

        function handleThumbnailUpload(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    showToast("Ukuran gambar terlalu besar! Maksimal 2MB.", "error");
                    event.target.value = '';
                    return;
                }

                tempUploadedFile = file;
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('admin-img-preview').src = e.target.result;
                    document.getElementById('admin-img-preview-container').classList.remove('hidden');
                    document.getElementById('admin-img').value = ''; // Kosongkan URL
                };
                reader.readAsDataURL(file);
            }
        }

        function closeAdminModal() {
            const modal = document.getElementById('admin-form-modal');
            modal.classList.add('opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        async function saveAdminData(e) {
            e.preventDefault();
            const id = document.getElementById('admin-id').value;
            const submitBtn = document.getElementById('admin-submit-btn');

            const formData = new FormData();
            formData.append('title', document.getElementById('admin-title').value);
            formData.append('desc', document.getElementById('admin-desc').value);
            formData.append('category', document.getElementById('admin-category').value);
            formData.append('duration', document.getElementById('admin-duration').value);
            formData.append('link', document.getElementById('admin-link').value);
            formData.append('badge', document.getElementById('admin-badge').value);
            formData.append('badge_color', document.getElementById('admin-badge-color').value);
            formData.append('img', document.getElementById('admin-img').value);
            formData.append('classification_code', document.getElementById('admin-classification-code').value);
            formData.append('broadcast_date', document.getElementById('admin-broadcast-date').value);
            formData.append('file_format', document.getElementById('admin-file-format').value);
            formData.append('resolution', document.getElementById('admin-resolution').value);
            formData.append('security_classification', document.getElementById('admin-security-classification').value);
            formData.append('active_retention_years', document.getElementById('admin-retention-active').value);
            formData.append('inactive_retention_years', document.getElementById('admin-retention-inactive').value);
            formData.append('final_disposition', document.getElementById('admin-final-disposition').value);
            formData.append('copyright_license', document.getElementById('admin-copyright').value);
            formData.append('responsible_person', document.getElementById('admin-responsible').value);

            if (tempUploadedFile) {
                formData.append('img_file', tempUploadedFile);
            }

            const url = id
                ? `${ROUTES.archivesBase}/${encodeURIComponent(id)}`
                : ROUTES.archivesStore;

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...`;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    showToast(firstError || data.message || 'Gagal menyimpan data ke database.', 'error');
                    return;
                }

                if (id) {
                    const index = ARCHIVE_DATABASE.findIndex(a => a.id === id);
                    if (index > -1) {
                        ARCHIVE_DATABASE[index] = data.archive;
                    }
                    const bmIndex = savedArchives.findIndex(a => a.id === id);
                    if (bmIndex > -1) {
                        savedArchives[bmIndex] = data.archive;
                    }
                } else {
                    ARCHIVE_DATABASE.unshift(data.archive);
                }

                showToast(data.message, 'success');
                closeAdminModal();
                renderAdminTable();
                renderGrids();
                renderCatalog();
                updateBookmarkTrayUI();
            } catch (err) {
                showToast('Gagal menghubungi server untuk menyimpan data.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Simpan Data';
            }
        }

        async function deleteAdminData(id) {
            try {
                const response = await fetch(`${ROUTES.archivesBase}/${encodeURIComponent(id)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                });

                const data = await response.json();
                if (!response.ok || !data.success) {
                    showToast(data.message || 'Gagal menghapus data dari database.', 'error');
                    return;
                }

                ARCHIVE_DATABASE = ARCHIVE_DATABASE.filter(a => a.id !== id);
                savedArchives = savedArchives.filter(a => a.id !== id);
                renderAdminTable();
                renderGrids();
                renderCatalog();
                updateBookmarkTrayUI();
                showToast(data.message || 'Video berhasil dihapus dari database.', 'error');
            } catch (err) {
                showToast('Gagal menghapus data dari server.', 'error');
            }
        }

        function toggleAIChat() {
            const drawer = document.getElementById('ai-chat-drawer');
            drawer.classList.toggle('translate-x-full');
        }

        function sendSuggestedAIQuery(text) {
            document.getElementById('ai-input').value = text;
            sendAIMessage(new Event('submit'));
        }

        async function sendAIMessage(e) {
            if (e) e.preventDefault();

            const input = document.getElementById('ai-input');
            const messagesContainer = document.getElementById('ai-messages');
            const submitBtn = document.getElementById('ai-submit-btn');
            const query = input.value.trim();
            if (!query) return;

            renderChatBubble(escapeHTML(query), true);
            input.value = '';
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin text-sm"></i>`;

            const loaderBubble = document.createElement('div');
            loaderBubble.id = 'ai-typing-loader';
            loaderBubble.className = 'flex items-start gap-2 mb-2';
            loaderBubble.innerHTML = `
                <div class="w-7 h-7 rounded-full bg-tvri-blue flex items-center justify-center text-white shrink-0 text-[10px] font-bold shadow-md">AI</div>
                <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-sm p-3.5 flex gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 bg-tvri-blue rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-tvri-blue rounded-full animate-bounce" style="animation-delay: 0.1s"></span>
                    <span class="w-1.5 h-1.5 bg-tvri-blue rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                </div>
            `;
            messagesContainer.appendChild(loaderBubble);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            try {
                const response = await fetch(ROUTES.aiPunditAsk, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({ query }),
                });

                const result = await response.json();
                if (document.getElementById('ai-typing-loader')) document.getElementById('ai-typing-loader').remove();

                if (!response.ok || !result.success) {
                    renderChatBubble(`<span class="text-red-500 font-bold">Waduh Bung!</span> ${escapeHTML(result.message || 'Koneksi ke ruang VAR terputus. Coba tanya lagi nanti ya.')}`, false);
                } else {
                    let formattedText = escapeHTML(result.text)
                        .replace(/\*\*(.*?)\*\*/g, '<strong class="text-slate-900">$1</strong>')
                        .replace(/\n\n/g, '<br><br>')
                        .replace(/\n/g, '<br>');

                    renderChatBubble(formattedText, false);
                }
            } catch (err) {
                if (document.getElementById('ai-typing-loader')) document.getElementById('ai-typing-loader').remove();
                renderChatBubble(`<span class="text-red-500 font-bold">Waduh Bung!</span> Koneksi ke ruang VAR terputus. Coba tanya lagi nanti ya.`, false);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="fas fa-paper-plane text-sm"></i>`;
            }
        }

        function renderChatBubble(content, isUser = false) {
            const container = document.getElementById('ai-messages');
            const bubble = document.createElement('div');
            bubble.className = 'flex items-start gap-2 mb-4 ' + (isUser ? 'justify-end' : '');

            if (isUser) {
                bubble.innerHTML = `
                    <div class="bg-tvri-blue text-white text-xs p-3.5 rounded-2xl rounded-tr-sm max-w-[85%] shadow-md border border-tvri-dark font-medium">
                        ${content}
                    </div>
                `;
            } else {
                bubble.innerHTML = `
                    <div class="w-7 h-7 rounded-full bg-tvri-blue flex items-center justify-center text-white shrink-0 text-[10px] font-bold shadow-md mt-1">AI</div>
                    <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-sm p-3.5 text-slate-700 max-w-[85%] leading-relaxed shadow-sm">
                        ${content}
                    </div>
                `;
            }
            container.appendChild(bubble);
            container.scrollTop = container.scrollHeight;
        }

        function escapeHTML(str) {
            return String(str ?? '').replace(/[&<>'"]/g, tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag));
        }
    </script>
@endpush
