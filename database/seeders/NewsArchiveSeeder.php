<?php

namespace Database\Seeders;

use App\Models\NewsActivityLog;
use App\Models\NewsArchive;
use App\Models\NewsCategory;
use App\Models\NewsFolder;
use App\Models\NewsLoan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NewsArchiveSeeder extends Seeder
{
    public function run(): void
    {
        $newsUsers = [
            [
                'username' => 'kabid_berita',
                'name' => 'H. Rahman Tuasikal, S.Sos',
                'role' => 'kepala_berita',
                'jabatan' => 'Kepala Unit Kerja Berita',
                'email' => 'kepala.berita@tvrimaluku.go.id',
            ],
            [
                'username' => 'admin_redaksi',
                'name' => 'Grace Loppies',
                'role' => 'admin_redaksi',
                'jabatan' => 'Admin Redaksi',
                'email' => 'redaksi@tvrimaluku.go.id',
            ],
            [
                'username' => 'admin_arsip',
                'name' => 'Yusuf Marasabessy',
                'role' => 'admin_arsip',
                'jabatan' => 'Admin Arsip',
                'email' => 'arsip.berita@tvrimaluku.go.id',
            ],
            [
                'username' => 'korlip',
                'name' => 'Daniel Pattiselanno',
                'role' => 'koordinator_liputan',
                'jabatan' => 'Koordinator Liputan',
                'email' => 'korlip@tvrimaluku.go.id',
            ],
            [
                'username' => 'reporter',
                'name' => 'Ayu Lestari Ohorella',
                'role' => 'reporter',
                'jabatan' => 'Reporter',
                'email' => 'reporter@tvrimaluku.go.id',
            ],
            [
                'username' => 'kamerawan',
                'name' => 'Bram Wattimena',
                'role' => 'kamerawan',
                'jabatan' => 'Kamerawan',
                'email' => 'kamerawan@tvrimaluku.go.id',
            ],
            [
                'username' => 'editor_berita',
                'name' => 'Surya Kakiay',
                'role' => 'editor_berita',
                'jabatan' => 'Editor Berita',
                'email' => 'editor.berita@tvrimaluku.go.id',
            ],
            [
                'username' => 'pengguna',
                'name' => 'Pegawai Peneliti Internal',
                'role' => 'pengguna',
                'jabatan' => 'Pengguna',
                'email' => 'pengguna@tvrimaluku.go.id',
            ],
        ];

        $users = [];
        foreach ($newsUsers as $u) {
            $users[$u['username']] = User::updateOrCreate(
                ['username' => $u['username']],
                [
                    'name' => $u['name'],
                    'role' => $u['role'],
                    'jabatan' => $u['jabatan'],
                    'email' => $u['email'],
                    'password' => Hash::make('tvri2026'),
                    'email_verified_at' => now(),
                ]
            );
        }
        $users['admin'] = User::where('username', 'admin')->first();

        $categoriesData = [
            ['name' => 'Pemerintahan & Daerah', 'slug' => 'pemerintahan-daerah', 'color' => '#0b3b75', 'description' => 'Liputan kebijakan pemerintah daerah Provinsi Maluku dan kabupaten/kota.'],
            ['name' => 'Ekonomi & Maritim', 'slug' => 'ekonomi-maritim', 'color' => '#0284c7', 'description' => 'Berita perikanan, pelabuhan, perdagangan, dan UMKM kepulauan Maluku.'],
            ['name' => 'Hukum & Kriminal', 'slug' => 'hukum-kriminal', 'color' => '#dc2626', 'description' => 'Liputan hukum, kepolisian, pengadilan, dan investigasi khusus.'],
            ['name' => 'Sosial & Budaya', 'slug' => 'sosial-budaya', 'color' => '#7c3aed', 'description' => 'Berita kemasyarakatan, adat istiadat, pendidikan, dan kesehatan.'],
            ['name' => 'Olahraga & Pemuda', 'slug' => 'olahraga-pemuda', 'color' => '#059669', 'description' => 'Liputan kejuaraan olahraga daerah dan prestasi pemuda Maluku.'],
            ['name' => 'Kebencanaan & Cuaca', 'slug' => 'kebencanaan-cuaca', 'color' => '#d97706', 'description' => 'Laporan BMKG, mitigasi bencana, dan tanggap darurat.'],
        ];

        $cats = [];
        foreach ($categoriesData as $c) {
            $cats[$c['slug']] = NewsCategory::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $foldersData = [
            ['name' => 'Liputan Harian 2026', 'path' => '/2026/liputan-harian', 'description' => 'Folder utama berita harian Maluku Hari Ini.', 'is_restricted' => false],
            ['name' => 'Live Report & Breaking News', 'path' => '/2026/live-report', 'description' => 'Rekaman siaran langsung lapangan dan laporan cepat.', 'is_restricted' => false],
            ['name' => 'Konferensi Pers Resmi', 'path' => '/2026/konferensi-pers', 'description' => 'Dokumentasi konferensi pers Pemprov, Polda, dan instansi vertikal.', 'is_restricted' => false],
            ['name' => 'Wawancara & Audio Redaksi', 'path' => '/2026/wawancara-audio', 'description' => 'Master audio wawancara narasumber & transkrip.', 'is_restricted' => false],
            ['name' => 'Foto Jurnalistik Lapangan', 'path' => '/2026/foto-jurnalistik', 'description' => 'Galeri foto dokumentasi liputan reporter & kamerawan.', 'is_restricted' => false],
            ['name' => 'Investigasi Khusus (Terbatas)', 'path' => '/2026/investigasi-terbatas', 'description' => 'Arsip liputan investigatif dengan pembatasan hak akses.', 'is_restricted' => true],
        ];

        $folders = [];
        foreach ($foldersData as $f) {
            $folders[$f['path']] = NewsFolder::updateOrCreate(
                ['path' => $f['path']],
                array_merge($f, ['created_by' => $users['admin_arsip']->id])
            );
        }

        $today = now();
        $archivesData = [
            [
                'archive_number' => 'BRT-2026-0001',
                'title' => 'Maluku Hari Ini: Modernisasi Pelabuhan Perikanan Nusantara Ambon',
                'news_category_id' => $cats['ekonomi-maritim']->id,
                'news_folder_id' => $folders['/2026/liputan-harian']->id,
                'media_type' => 'video',
                'archive_section' => 'video',
                'coverage_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->format('Y-m-d'),
                'reporter_name' => 'Ayu Lestari Ohorella',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Kepala Dinas Kelautan & Perikanan Maluku',
                'location' => 'Pelabuhan Perikanan Tantui, Ambon',
                'media_duration' => '04:18',
                'file_format' => 'MP4',
                'file_size' => 142800000,
                'description' => 'Liputan video berita mengenai peningkatan fasilitas cold storage dan ekspor tuna segar dari Pelabuhan Perikanan Nusantara Ambon.',
                'keywords' => 'pelabuhan perikanan, ambon, tuna, ekspor, maritim, maluku hari ini',
                'status' => 'tersedia',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'BRT_2026_0001_Pelabuhan_Ambon.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['reporter']->id,
            ],
            [
                'archive_number' => 'BRT-2026-0002',
                'title' => 'Live Report: Pantauan Arus Mudik & Penyeberangan Pelabuhan Yos Sudarso',
                'news_category_id' => $cats['pemerintahan-daerah']->id,
                'news_folder_id' => $folders['/2026/live-report']->id,
                'media_type' => 'video',
                'archive_section' => 'live_report',
                'coverage_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'reporter_name' => 'Ayu Lestari Ohorella',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'General Manager PT Pelni Cabang Ambon',
                'location' => 'Pelabuhan Yos Sudarso, Kota Ambon',
                'media_duration' => '07:45',
                'file_format' => 'MP4',
                'file_size' => 238500000,
                'description' => 'Laporan langsung tim lapangan TVRI Maluku memantau lonjakan penumpang kapal laut antarpulau serta kesiapan posko terpadu.',
                'keywords' => 'live report, pelabuhan yos sudarso, pelni, transportasi laut, ambon',
                'status' => 'tersedia',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1495020689067-958852a7765e?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'LIVE_Yos_Sudarso_2026.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['kamerawan']->id,
            ],
            [
                'archive_number' => 'BRT-2026-0003',
                'title' => 'Rekaman Audio Wawancara Eksklusif Gubernur Maluku: Program Konektivitas Kepulauan',
                'news_category_id' => $cats['pemerintahan-daerah']->id,
                'news_folder_id' => $folders['/2026/wawancara-audio']->id,
                'media_type' => 'audio',
                'archive_section' => 'wawancara',
                'coverage_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'reporter_name' => 'Daniel Pattiselanno',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Gubernur Provinsi Maluku',
                'location' => 'Kantor Gubernur Maluku, Ambon',
                'media_duration' => '14:22',
                'file_format' => 'MP3',
                'file_size' => 18400000,
                'description' => 'Rekaman audio bersih wawancara eksklusif membahas penguatan tol laut, subsidi penerbangan perintis, dan infrastruktur digital Maluku.',
                'keywords' => 'wawancara, audio, gubernur maluku, konektivitas, tol laut',
                'status' => 'tersedia',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3',
                'original_filename' => 'AUD_Wawancara_Gubernur_2026.mp3',
                'mime_type' => 'audio/mpeg',
                'uploaded_by' => $users['korlip']->id,
            ],
            [
                'archive_number' => 'BRT-2026-0004',
                'title' => 'Konferensi Pers BMKG Stasiun Meteorologi Pattimura: Peringatan Gelombang Tinggi',
                'news_category_id' => $cats['kebencanaan-cuaca']->id,
                'news_folder_id' => $folders['/2026/konferensi-pers']->id,
                'media_type' => 'video',
                'archive_section' => 'konferensi_pers',
                'coverage_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'reporter_name' => 'Ayu Lestari Ohorella',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Kepala Stasiun Meteorologi Pattimura Ambon',
                'location' => 'Kantor BMKG Pattimura, Ambon',
                'media_duration' => '11:05',
                'file_format' => 'MP4',
                'file_size' => 310200000,
                'description' => 'Dokumentasi lengkap konferensi pers BMKG terkait peringatan dini tinggi gelombang di Laut Banda dan Perairan Seram.',
                'keywords' => 'konferensi pers, bmkg, cuaca ekstrem, laut banda, keselamatan pelayaran',
                'status' => 'arsip_final',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1585829365295-ab7cd400c167?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'KONPERS_BMKG_Pattimura.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['admin_redaksi']->id,
            ],
            [
                'archive_number' => 'BRT-2026-0005',
                'title' => 'Foto Jurnalistik: Festival Budaya Teluk Ambon & Parade Perahu Tradisional',
                'news_category_id' => $cats['sosial-budaya']->id,
                'news_folder_id' => $folders['/2026/foto-jurnalistik']->id,
                'media_type' => 'foto',
                'archive_section' => 'foto',
                'coverage_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'reporter_name' => 'Grace Loppies',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Dinas Pariwisata Kota Ambon',
                'location' => 'Teluk Ambon, Maluku',
                'media_duration' => '-',
                'file_format' => 'JPG',
                'file_size' => 8450000,
                'description' => 'Rangkaian foto jurnalistik resolusi tinggi parade perahu belang dan tarian cakalele pembukaan Festival Teluk Ambon.',
                'keywords' => 'foto jurnalistik, festival teluk ambon, budaya maluku, cakalele',
                'status' => 'dipinjam',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?q=80&w=1400&auto=format&fit=crop',
                'original_filename' => 'FOTO_Festival_Teluk_Ambon_HR.jpg',
                'mime_type' => 'image/jpeg',
                'uploaded_by' => $users['kamerawan']->id,
            ],
            [
                'archive_number' => 'BRT-2026-0006',
                'title' => 'Naskah & Paket Berita Utama: Kesiapan Atlet Maluku Menuju Kejurnas 2026',
                'news_category_id' => $cats['olahraga-pemuda']->id,
                'news_folder_id' => $folders['/2026/liputan-harian']->id,
                'media_type' => 'dokumen',
                'archive_section' => 'berita',
                'coverage_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'reporter_name' => 'Ayu Lestari Ohorella',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Ketua KONI Provinsi Maluku',
                'location' => 'GOR Karang Panjang, Ambon',
                'media_duration' => '03:12',
                'file_format' => 'PDF',
                'file_size' => 2350000,
                'description' => 'Dokumen naskah siaran, rundown berita olahraga, serta transkrip wawancara pelatih dan atlet kontingen Maluku.',
                'keywords' => 'naskah berita, koni maluku, kejurnas, olahraga, karang panjang',
                'status' => 'arsip_final',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://drive.google.com/drive/u/0/folders/1zt391G_e6vXNKFKl4HiGabRmk5eleswu',
                'original_filename' => 'NASKAH_Berita_KONI_Maluku_2026.pdf',
                'mime_type' => 'application/pdf',
                'uploaded_by' => $users['editor_berita']->id,
            ],
            [
                'archive_number' => 'BRT-2026-0007',
                'title' => 'Audio Soundbite: Tanggapan Pelaku UMKM Pala & Cengkeh Banda',
                'news_category_id' => $cats['ekonomi-maritim']->id,
                'news_folder_id' => $folders['/2026/wawancara-audio']->id,
                'media_type' => 'audio',
                'archive_section' => 'audio',
                'coverage_date' => $today->copy()->subDays(7)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(7)->format('Y-m-d'),
                'broadcast_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'reporter_name' => 'Daniel Pattiselanno',
                'cameraman_name' => '-',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Asosiasi Petani Rempah Maluku Tengah',
                'location' => 'Masohi, Maluku Tengah',
                'media_duration' => '06:40',
                'file_format' => 'MP3',
                'file_size' => 9600000,
                'description' => 'Arsip audio wawancara lapangan mengenai stabilitas harga komoditas pala dan cengkeh di tingkat petani lokal.',
                'keywords' => 'audio berita, rempah, pala, cengkeh, umkm, maluku tengah',
                'status' => 'tersedia',
                'is_restricted' => false,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3',
                'original_filename' => 'AUD_UMKM_Rempah_Malteng.mp3',
                'mime_type' => 'audio/mpeg',
                'uploaded_by' => $users['reporter']->id,
            ],
            [
                'archive_number' => 'INV-2026-0001',
                'title' => '[TERBATAS] Investigasi Khusus: Penelusuran Penangkapan Ikan Ilegal Perairan Aru',
                'news_category_id' => $cats['hukum-kriminal']->id,
                'news_folder_id' => $folders['/2026/investigasi-terbatas']->id,
                'media_type' => 'video',
                'archive_section' => 'investigasi',
                'coverage_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'broadcast_date' => null,
                'reporter_name' => 'Daniel Pattiselanno',
                'cameraman_name' => 'Bram Wattimena',
                'editor_name' => 'Surya Kakiay',
                'source_person' => 'Narasumber Dilindungi (Tim Pengawas Perairan)',
                'location' => 'Perairan Kepulauan Aru, Maluku',
                'media_duration' => '18:50',
                'file_format' => 'MP4',
                'file_size' => 512000000,
                'description' => 'Materi liputan investigatif mendalam dengan akses terbatas khusus pimpinan redaksi, admin arsip, dan super admin.',
                'keywords' => 'investigasi, ilegal fishing, kepulauan aru, hukum, terbatas',
                'status' => 'terbatas',
                'is_restricted' => true,
                'thumbnail_url' => 'https://images.unsplash.com/photo-1551818255-e6e10975bc17?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'INV_Aru_Restricted_Master.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['admin_redaksi']->id,
            ],
        ];

        $seededArchives = [];
        foreach ($archivesData as $item) {
            $seededArchives[$item['archive_number']] = NewsArchive::updateOrCreate(
                ['archive_number' => $item['archive_number']],
                $item
            );
        }

        if (NewsLoan::query()->count() === 0) {
            NewsLoan::insert([
                [
                    'loan_code' => 'PJM-2026-001',
                    'news_archive_id' => $seededArchives['BRT-2026-0005']->id,
                    'borrower_name' => 'Rizal Latuconsina',
                    'borrower_unit' => 'Bidang Program & Produksi',
                    'borrower_contact' => '0812-4700-1122',
                    'purpose' => 'Materi insert dokumenter Festival Teluk Ambon 2026.',
                    'borrowed_at' => $today->copy()->subDays(2)->format('Y-m-d'),
                    'due_date' => $today->copy()->addDays(5)->format('Y-m-d'),
                    'returned_at' => null,
                    'status' => 'dipinjam',
                    'return_condition' => null,
                    'return_notes' => null,
                    'handled_by' => $users['admin_arsip']->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'loan_code' => 'PJM-2026-002',
                    'news_archive_id' => $seededArchives['BRT-2026-0001']->id,
                    'borrower_name' => 'Siti Rahma Pelupessy',
                    'borrower_unit' => 'Tim Promo & Media Baru',
                    'borrower_contact' => '0813-4311-9088',
                    'purpose' => 'Pembuatan cuplikan highlight berita maritim pekan ini.',
                    'borrowed_at' => $today->copy()->subDays(5)->format('Y-m-d'),
                    'due_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                    'returned_at' => $today->copy()->subDays(2)->format('Y-m-d'),
                    'status' => 'dikembalikan',
                    'return_condition' => 'Baik / Lengkap',
                    'return_notes' => 'File master dan metadata kembali utuh tepat waktu.',
                    'handled_by' => $users['admin_arsip']->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (NewsActivityLog::query()->count() === 0) {
            NewsActivityLog::insert([
                [
                    'user_id' => $users['reporter']->id,
                    'user_name' => $users['reporter']->name,
                    'user_role' => 'Reporter',
                    'action' => 'UPLOAD_ARSIP',
                    'target_type' => 'NewsArchive',
                    'target_label' => 'BRT-2026-0001',
                    'details' => 'Mengunggah video berita Modernisasi Pelabuhan Perikanan Nusantara Ambon.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(5),
                    'updated_at' => now()->subHours(5),
                ],
                [
                    'user_id' => $users['admin_arsip']->id,
                    'user_name' => $users['admin_arsip']->name,
                    'user_role' => 'Admin Arsip',
                    'action' => 'PEMINJAMAN_ARSIP',
                    'target_type' => 'NewsLoan',
                    'target_label' => 'PJM-2026-001',
                    'details' => 'Mencatat peminjaman arsip BRT-2026-0005 untuk Bidang Program & Produksi.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(3),
                    'updated_at' => now()->subHours(3),
                ],
                [
                    'user_id' => $users['admin_redaksi']->id,
                    'user_name' => $users['admin_redaksi']->name,
                    'user_role' => 'Admin Redaksi',
                    'action' => 'UPLOAD_INVESTIGASI',
                    'target_type' => 'NewsArchive',
                    'target_label' => 'INV-2026-0001',
                    'details' => 'Menyimpan arsip investigasi terbatas Perairan Aru dengan pembatasan akses.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(1),
                    'updated_at' => now()->subHours(1),
                ],
            ]);
        }
    }
}
