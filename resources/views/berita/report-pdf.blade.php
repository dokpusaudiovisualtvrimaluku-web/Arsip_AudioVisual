<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Arsip Audio Visual Unit Kerja Berita TVRI Maluku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            @page { size: A4 landscape; margin: 12mm; }
        }
        .text-navy { color: #0b1f3a; }
    </style>
</head>
<body class="bg-light p-3 p-md-5">
    <div class="no-print container-xl mb-3 p-3 rounded-3 d-flex justify-content-between align-items-center text-white shadow" style="background:#0b1f3a;">
        <div class="small"><strong>Laporan Resmi PDF</strong> — Arsip Audio Visual Unit Kerja Berita TVRI Maluku</div>
        <div class="d-flex gap-2">
            <a href="{{ route('berita.index') }}" class="btn btn-sm btn-outline-light">Kembali ke Newsroom Archive</a>
            <button onclick="window.print()" class="btn btn-sm btn-danger fw-bold">Cetak / Simpan sebagai PDF</button>
        </div>
    </div>

    <div class="container-xl bg-white p-4 p-md-5 rounded-3 shadow-sm border">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-4 border-danger">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-tvri.png') }}" alt="Logo TVRI" style="height:46px;">
                <div>
                    <div class="small fw-bold text-uppercase text-primary">LPP TVRI Stasiun Maluku — Unit Kerja Berita</div>
                    <h4 class="fw-bold text-navy mb-0">LAPORAN ARSIP AUDIO VISUAL NEWSROOM</h4>
                    <small class="text-muted">Jln. Peruntel Gunung Nona, Kec. Nusaniwe, Kota Ambon</small>
                </div>
            </div>
            <div class="text-end small text-muted">
                <div><strong>Tanggal Cetak:</strong> {{ $generatedAt }}</div>
                <div><strong>Dicetak Oleh:</strong> {{ $generatedBy }} ({{ $generatedRole }})</div>
                <div><strong>Filter:</strong> Media={{ $mediaFilter }} | Seksi={{ $sectionFilter }}</div>
            </div>
        </div>

        <div class="row g-2 text-center mb-4">
            <div class="col-6 col-md-2"><div class="p-2 border rounded bg-light"><div class="small text-muted">Video</div><div class="fs-5 fw-bold text-navy">{{ $analytics['total_video'] }}</div></div></div>
            <div class="col-6 col-md-2"><div class="p-2 border rounded bg-light"><div class="small text-muted">Audio</div><div class="fs-5 fw-bold text-primary">{{ $analytics['total_audio'] }}</div></div></div>
            <div class="col-6 col-md-2"><div class="p-2 border rounded bg-light"><div class="small text-muted">Foto</div><div class="fs-5 fw-bold text-success">{{ $analytics['total_foto'] }}</div></div></div>
            <div class="col-6 col-md-2"><div class="p-2 border rounded bg-light"><div class="small text-muted">Dokumen</div><div class="fs-5 fw-bold text-warning">{{ $analytics['total_dokumen'] }}</div></div></div>
            <div class="col-6 col-md-2"><div class="p-2 border rounded bg-light"><div class="small text-muted">Total Liputan</div><div class="fs-5 fw-bold text-danger">{{ $analytics['total_peliputan'] }}</div></div></div>
            <div class="col-6 col-md-2"><div class="p-2 border rounded bg-light"><div class="small text-muted">Dipinjam</div><div class="fs-5 fw-bold text-dark">{{ $analytics['active_loans'] }}</div></div></div>
        </div>

        <h6 class="fw-bold text-navy text-uppercase mb-2">1. Daftar Inventaris Arsip Audio Visual Berita</h6>
        <table class="table table-bordered table-sm small mb-4">
            <thead class="table-dark">
                <tr>
                    <th>No. Arsip</th>
                    <th>Judul Berita / Kegiatan</th>
                    <th>Kategori</th>
                    <th>Media / Format</th>
                    <th>Reporter / Kamerawan / Editor</th>
                    <th>Tgl Liput</th>
                    <th>Lokasi</th>
                    <th>Klasifikasi &amp; JRA</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($archives as $a)
                    <tr>
                        <td class="font-monospace fw-bold">{{ $a->archive_number }}<div class="text-muted" style="font-size:10px;">{{ $a->classification_code ?: 'BR.01' }}</div></td>
                        <td class="fw-semibold">{{ $a->title }}</td>
                        <td>{{ $a->category?->name ?? 'Umum' }}</td>
                        <td>{{ strtoupper($a->media_type) }} ({{ $a->file_format }})</td>
                        <td>{{ $a->reporter_name }} / {{ $a->cameraman_name ?: '-' }} / {{ $a->editor_name ?: '-' }}</td>
                        <td class="font-monospace">{{ $a->coverage_date?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ $a->location ?: '-' }}</td>
                        <td style="font-size:11px;">{{ \App\Support\ArchivalCompliance::SECURITY_CLASSIFICATIONS[$a->security_classification ?? 'biasa'] ?? 'Biasa' }}<br><span class="text-muted">{{ \App\Support\ArchivalCompliance::FINAL_DISPOSITIONS[$a->final_disposition ?? 'permanen'] ?? 'Permanen' }} ({{ $a->retention_until?->format('Y-m-d') ?? '-' }})</span></td>
                        <td class="text-uppercase fw-bold">{{ $a->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Tidak ada data arsip.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h6 class="fw-bold text-navy text-uppercase mb-2">2. Rekap Peminjaman &amp; Pengembalian Arsip</h6>
        <table class="table table-bordered table-sm small mb-5">
            <thead class="table-secondary">
                <tr>
                    <th>Kode</th>
                    <th>No. Arsip</th>
                    <th>Peminjam / Unit</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $l)
                    <tr>
                        <td class="font-monospace fw-bold">{{ $l->loan_code }}</td>
                        <td class="font-monospace">{{ $l->archive?->archive_number }}</td>
                        <td>{{ $l->borrower_name }} ({{ $l->borrower_unit }})</td>
                        <td class="font-monospace">{{ $l->borrowed_at?->format('Y-m-d') }}</td>
                        <td class="font-monospace">{{ $l->due_date?->format('Y-m-d') }}</td>
                        <td class="font-monospace">{{ $l->returned_at?->format('Y-m-d') ?? '-' }}</td>
                        <td class="text-uppercase fw-bold">{{ $l->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada catatan peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="row text-center small pt-4">
            <div class="col-6">
                <div>Mengetahui,</div>
                <div class="fw-bold">Kepala Unit Kerja Berita TVRI Maluku</div>
                <div style="height:64px;"></div>
                <div class="fw-bold text-decoration-underline">H. Rahman Tuasikal, S.Sos</div>
            </div>
            <div class="col-6">
                <div>Ambon, {{ now()->format('d F Y') }}</div>
                <div class="fw-bold">Admin Arsip Unit Kerja Berita</div>
                <div style="height:64px;"></div>
                <div class="fw-bold text-decoration-underline">Yusuf Marasabessy</div>
            </div>
        </div>
    </div>
</body>
</html>
