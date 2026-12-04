<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'Arsip Audio Visual TVRI Maluku')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-tvri.png') }}"/>
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-tvri.png') }}"/>
    <meta name="description" content="Pusat arsip digital TVRI Maluku yang didedikasikan untuk merekam jejak, dokumentasi, dan perkembangan berbagai kegiatan serta tayangan di Provinsi Maluku."/>

    <!-- CSS and Font Resources -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'tvri-blue': '#005aa9', /* TVRI Corporate Bright Blue */
                        'tvri-dark': '#003a70',
                        'tvri-red': '#e50914',
                        'ui-bg': '#f8fafc', /* Light slate */
                        'ui-card': '#ffffff',
                        'ui-border': '#e2e8f0', /* Light border */
                        'pitch-green': '#1b4d3e'
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        sports: ['Impact', 'Arial Black', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Scrollbar for Light Theme */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #005aa9; }

        /* Broadcast Effects */
        .scanline-effect::after {
            content: " "; display: block; position: absolute;
            top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.15) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.04), rgba(0, 255, 0, 0.01), rgba(0, 0, 255, 0.04));
            z-index: 10; background-size: 100% 4px, 6px 100%; pointer-events: none;
        }

        @keyframes flicker {
            0% { opacity: 0.98; }
            50% { opacity: 1; }
            100% { opacity: 0.99; }
        }
        .crt-flicker { animation: flicker 0.15s infinite; }

        .glass-panel { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); }
    </style>
    @stack('styles')
</head>
<body class="bg-ui-bg text-slate-800 font-sans antialiased pb-10 custom-scrollbar select-none">

    @yield('content')

    <!-- Toast Alert Box (Kept outside app wrapper so it shows during login) -->
    <div id="toast-box" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900 border border-slate-700 px-4 py-3 rounded-xl shadow-2xl z-[200] flex items-center gap-3 transition-all duration-300 transform translate-y-20 opacity-0 pointer-events-none">
        <i id="toast-icon" class="fas fa-info-circle text-blue-400"></i>
        <span id="toast-message" class="text-xs font-bold tracking-wide text-white"></span>
    </div>

    @stack('scripts')
</body>
</html>
