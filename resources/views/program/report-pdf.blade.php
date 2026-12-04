<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resmi Bidang Program &amp; Siaran TVRI Maluku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #0f172a !important; }
            @page { size: A4 landscape; margin: 12mm; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased p-4 md:p-8">
    <!-- Action Toolbar -->
    <div class="no-print max-w-6xl mx-auto mb-5 flex flex-wrap items-center justify-between gap-3 bg-[#081734] text-white px-5 py-3 rounded-xl shadow-lg">
        <div class="text-xs">
            <strong>Pratinjau Laporan PDF</strong> — Bidang Program &amp; Siaran TVRI Maluku
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('program.index') }}" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-800 text-xs font-semibold">Kembali ke ECC</a>
            <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-xs font-bold shadow">Cetak / Simpan sebagai PDF</button>
        </div>
    </div>

    <!-- Printable Document Sheet -->
    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md border border-slate-200 p-6 md:p-10 space-y-6">
        <!-- Letterhead -->
        <div class="flex items-center justify-between border-b-4 border-[#003a70] pb-4 gap-4">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" class="h-12 w-auto object-contain">
                <div>
                    <div class="text-xs font-bold uppercase tracking-widest text-[#005aa9]">Lembaga Penyiaran Publik Televisi Republik Indonesia</div>
                    <h1 class="text-xl font-extrabold text-[#003a70] uppercase">Laporan Executive Command Center — Bidang Program &amp; Siaran</h1>
                    <p class="text-xs text-slate-500">LPP TVRI Stasiun Maluku • Jln. Peruntel Gunung Nona, Kec. Nusaniwe, Kota Ambon</p>
                </div>
            </div>
            <div class="text-right text-xs text-slate-600">
                <div><strong>Tanggal Cetak:</strong> {{ $generatedAt }}</div>
                <div><strong>Dicetak Oleh:</strong> {{ $generatedBy }} ({{ $generatedRole }})</div>
                <div><strong>Filter:</strong> Tahap={{ $stageFilter }}, Kategori={{ $categoryFilter }}</div>
            </div>
        </div>

        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 text-center">
            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50">
                <div class="text-[10px] uppercase font-bold text-slate-500">Total Program</div>
                <div class="text-2xl font-extrabold text-[#003a70]">{{ $analytics['total_programs'] }}</div>
            </div>
            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50">
                <div class="text-[10px] uppercase font-bold text-slate-500">Dalam Produksi</div>
                <div class="text-2xl font-extrabold text-amber-600">{{ $analytics['in_production'] }}</div>
            </div>
            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50">
                <div class="text-[10px] uppercase font-bold text-slate-500">Lulus QC</div>
                <div class="text-2xl font-extrabold text-emerald-600">{{ $analytics['qc_passed'] }}</div>
            </div>
            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50">
                <div class="text-[10px] uppercase font-bold text-slate-500">Sudah Tayang</div>
                <div class="text-2xl font-extrabold text-blue-700">{{ $analytics['aired_count'] }}</div>
            </div>
            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50">
                <div class="text-[10px] uppercase font-bold text-slate-500">Rata-rata Evaluasi</div>
                <div class="text-2xl font-extrabold text-purple-700">{{ $analytics['avg_evaluation_score'] }}</div>
            </div>
        </div>

        <!-- 1. Tabel Daftar Program -->
        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#003a70] mb-2">1. Daftar Kegiatan &amp; Status Produksi Program</h2>
            <table class="w-full text-left text-xs border-collapse border border-slate-300">
                <thead class="bg-[#003a70] text-white">
                    <tr>
                        <th class="p-2 border border-slate-300">Kode</th>
                        <th class="p-2 border border-slate-300">Judul Program</th>
                        <th class="p-2 border border-slate-300">Kategori / Format</th>
                        <th class="p-2 border border-slate-300">Produser</th>
                        <th class="p-2 border border-slate-300">Tahapan</th>
                        <th class="p-2 border border-slate-300">Status QC</th>
                        <th class="p-2 border border-slate-300">Target Tayang</th>
                        <th class="p-2 border border-slate-300 text-right">Progres</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programs as $p)
                        <tr class="odd:bg-white even:bg-slate-50">
                            <td class="p-2 border border-slate-300 font-mono font-bold">{{ $p->code }}</td>
                            <td class="p-2 border border-slate-300 font-semibold">{{ $p->title }}</td>
                            <td class="p-2 border border-slate-300">{{ $p->category }} ({{ $p->format_type }})</td>
                            <td class="p-2 border border-slate-300">{{ $p->producer_name }}</td>
                            <td class="p-2 border border-slate-300">{{ $stagesList[$p->stage] ?? $p->stage }}</td>
                            <td class="p-2 border border-slate-300 uppercase font-bold">{{ $p->qc_status }}</td>
                            <td class="p-2 border border-slate-300 font-mono">{{ $p->target_air_date?->format('Y-m-d') ?? '-' }}</td>
                            <td class="p-2 border border-slate-300 text-right font-mono font-bold">{{ $p->progress }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-4 text-center text-slate-500">Tidak ada data program.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 2. Jadwal Penayangan & 3. Evaluasi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#003a70] mb-2">2. Jadwal Penayangan Siaran</h2>
                <table class="w-full text-left text-xs border-collapse border border-slate-300">
                    <thead class="bg-slate-800 text-white">
                        <tr>
                            <th class="p-2 border border-slate-300">Tanggal / Jam</th>
                            <th class="p-2 border border-slate-300">Program</th>
                            <th class="p-2 border border-slate-300">Operator</th>
                            <th class="p-2 border border-slate-300">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $s)
                            <tr class="odd:bg-white even:bg-slate-50">
                                <td class="p-2 border border-slate-300 font-mono">{{ $s->air_date?->format('Y-m-d') }} {{ $s->start_time }}-{{ $s->end_time }}</td>
                                <td class="p-2 border border-slate-300 font-semibold">{{ $s->program?->title }}</td>
                                <td class="p-2 border border-slate-300">{{ $s->operator_name }}</td>
                                <td class="p-2 border border-slate-300 uppercase">{{ $s->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-3 text-center text-slate-500">Belum ada jadwal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#003a70] mb-2">3. Ringkasan Evaluasi Program</h2>
                <table class="w-full text-left text-xs border-collapse border border-slate-300">
                    <thead class="bg-slate-800 text-white">
                        <tr>
                            <th class="p-2 border border-slate-300">Program</th>
                            <th class="p-2 border border-slate-300">Konten</th>
                            <th class="p-2 border border-slate-300">Teknis</th>
                            <th class="p-2 border border-slate-300">Pemirsa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluations as $ev)
                            <tr class="odd:bg-white even:bg-slate-50">
                                <td class="p-2 border border-slate-300 font-semibold">{{ $ev->program?->title }}</td>
                                <td class="p-2 border border-slate-300 font-mono">{{ $ev->content_score }}</td>
                                <td class="p-2 border border-slate-300 font-mono">{{ $ev->technical_score }}</td>
                                <td class="p-2 border border-slate-300 font-mono">{{ number_format($ev->audience_reach, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-3 text-center text-slate-500">Belum ada evaluasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Signature Block -->
        <div class="grid grid-cols-2 gap-8 pt-8 text-xs text-center">
            <div>
                <p>Mengetahui,</p>
                <p class="font-bold">Kepala Bidang Program TVRI Maluku</p>
                <div class="h-16"></div>
                <p class="font-bold underline">Drs. Hendra Pattinama</p>
            </div>
            <div>
                <p>Ambon, {{ now()->format('d F Y') }}</p>
                <p class="font-bold">Ketua Tim Program</p>
                <div class="h-16"></div>
                <p class="font-bold underline">Siti Rahma Pelupessy</p>
            </div>
        </div>
    </div>
</body>
</html>
