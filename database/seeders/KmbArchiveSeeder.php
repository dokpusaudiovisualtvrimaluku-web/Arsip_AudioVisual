<?php

namespace Database\Seeders;

use App\Models\KmbActivityLog;
use App\Models\KmbArchive;
use App\Models\KmbCategory;
use App\Models\KmbFolder;
use App\Models\KmbLoan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KmbArchiveSeeder extends Seeder
{
    public function run(): void
    {
        $kmbUsers = [
            ['username' => 'kabid_kmb', 'name' => 'Ir. Marlina Patty, M.I.Kom', 'role' => 'kabid_kmb', 'jabatan' => 'Kepala Bidang KMB', 'email' => 'kabid.kmb@tvrimaluku.go.id'],
            ['username' => 'koordinator_kmb', 'name' => 'Rendy Sapulette', 'role' => 'koordinator_kmb', 'jabatan' => 'Koordinator KMB', 'email' => 'koordinator.kmb@tvrimaluku.go.id'],
            ['username' => 'produser_kmb', 'name' => 'Farah Salampessy', 'role' => 'produser_kmb', 'jabatan' => 'Produser KMB', 'email' => 'produser.kmb@tvrimaluku.go.id'],
            ['username' => 'tim_produksi_kmb', 'name' => 'Kevin Latupeirissa', 'role' => 'tim_produksi_kmb', 'jabatan' => 'Tim Produksi KMB', 'email' => 'produksi.kmb@tvrimaluku.go.id'],
            ['username' => 'kamerawan_kmb', 'name' => 'Dion Siahaya', 'role' => 'kamerawan_kmb', 'jabatan' => 'Kamerawan KMB', 'email' => 'kamerawan.kmb@tvrimaluku.go.id'],
            ['username' => 'editor_kmb', 'name' => 'Putri Louhenapessy', 'role' => 'editor_kmb', 'jabatan' => 'Editor KMB', 'email' => 'editor.kmb@tvrimaluku.go.id'],
            ['username' => 'dokumentasi_kmb', 'name' => 'Ilham Lestaluhu', 'role' => 'dokumentasi_kmb', 'jabatan' => 'Petugas Dokumentasi KMB', 'email' => 'dokumentasi.kmb@tvrimaluku.go.id'],
        ];

        $users = [];
        foreach ($kmbUsers as $u) {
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

        $categoriesData = [
            ['name' => 'Shorts & Reels Digital', 'slug' => 'shorts-reels-digital', 'color' => '#e50914', 'description' => 'Konten video vertikal berdurasi pendek untuk YouTube Shorts, Instagram Reels, dan TikTok.'],
            ['name' => 'Podcast & Audio Digital', 'slug' => 'podcast-audio-digital', 'color' => '#005aa9', 'description' => 'Rekaman podcast studio KMB, voiceover, dan audio digital TVRI Maluku.'],
            ['name' => 'Live Streaming & Event', 'slug' => 'live-streaming-event', 'color' => '#059669', 'description' => 'Dokumentasi produksi siaran langsung digital dan event kreatif daerah.'],
            ['name' => 'Dokumenter Digital Maluku', 'slug' => 'dokumenter-digital-maluku', 'color' => '#7c3aed', 'description' => 'Mini dokumenter pariwisata, kuliner, budaya, dan ekonomi kreatif Maluku.'],
            ['name' => 'Kegiatan & Promosi Digital', 'slug' => 'kegiatan-promosi-digital', 'color' => '#d97706', 'description' => 'Dokumentasi kegiatan internal KMB, kolaborasi kreator, dan kampanye media sosial.'],
        ];

        $cats = [];
        foreach ($categoriesData as $c) {
            $cats[$c['slug']] = KmbCategory::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $foldersData = [
            ['name' => 'Video Shorts & Reels 2026', 'path' => '/kmb/2026/video-shorts', 'description' => 'Master video vertikal & horizontal untuk media sosial TVRI Maluku.'],
            ['name' => 'Produksi Studio KMB', 'path' => '/kmb/2026/produksi-studio', 'description' => 'Hasil produksi konten kreatif dan podcast studio KMB.'],
            ['name' => 'Live Production & Streaming', 'path' => '/kmb/2026/live-production', 'description' => 'Rekaman multi-cam live streaming YouTube & Facebook TVRI Maluku.'],
            ['name' => 'Wawancara & Podcast Audio', 'path' => '/kmb/2026/wawancara-audio', 'description' => 'Audio wawancara kreator, musisi, dan tokoh muda Maluku.'],
            ['name' => 'Dokumenter & Foto Kegiatan', 'path' => '/kmb/2026/dokumenter-kegiatan', 'description' => 'Koleksi foto dokumentasi kegiatan dan mini dokumenter KMB.'],
        ];

        $folders = [];
        foreach ($foldersData as $f) {
            $folders[$f['path']] = KmbFolder::updateOrCreate(
                ['path' => $f['path']],
                array_merge($f, ['created_by' => $users['dokumentasi_kmb']->id])
            );
        }

        $today = now();
        $archivesData = [
            [
                'archive_number' => 'KMB-2026-0001',
                'title' => 'Reels Jelajah Kuliner Ambon: Papeda Ikan Kuah Kuning Autentik',
                'kmb_category_id' => $cats['shorts-reels-digital']->id,
                'kmb_folder_id' => $folders['/kmb/2026/video-shorts']->id,
                'media_type' => 'video',
                'archive_section' => 'video',
                'platform_target' => 'YouTube Shorts / Instagram Reels',
                'activity_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'publish_date' => $today->copy()->format('Y-m-d'),
                'producer_name' => 'Farah Salampessy',
                'production_team' => 'Tim Kreatif Digital A',
                'cameraman_name' => 'Dion Siahaya',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Chef Lokal Ambon',
                'location' => 'Pantai Natsepa, Ambon',
                'media_duration' => '00:58',
                'file_format' => 'MP4',
                'file_size' => 64200000,
                'description' => 'Video pendek sinematik 9:16 menampilkan proses memasak Papeda dan Ikan Kuah Kuning khas Maluku untuk kampanye pariwisata digital.',
                'keywords' => 'shorts, reels, kuliner ambon, papeda, kmb tvri maluku',
                'status' => 'tersedia',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1508344928928-7137b29de218?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'KMB_Reels_Papeda_Natsepa.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['produser_kmb']->id,
            ],
            [
                'archive_number' => 'KMB-2026-0002',
                'title' => 'Podcast Suara Beta Maluku Ep. 09: Musisi Muda Ambon Go Digital',
                'kmb_category_id' => $cats['podcast-audio-digital']->id,
                'kmb_folder_id' => $folders['/kmb/2026/wawancara-audio']->id,
                'media_type' => 'audio',
                'archive_section' => 'wawancara',
                'platform_target' => 'Spotify / YouTube Podcast',
                'activity_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'publish_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'producer_name' => 'Farah Salampessy',
                'production_team' => 'Tim Audio & Podcast KMB',
                'cameraman_name' => 'Dion Siahaya',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Komunitas Musisi Ambon City of Music',
                'location' => 'Studio Podcast KMB TVRI Maluku',
                'media_duration' => '28:15',
                'file_format' => 'MP3',
                'file_size' => 32400000,
                'description' => 'Rekaman podcast wawancara hangat membahas strategi distribusi musik digital musisi lokal Maluku di platform global.',
                'keywords' => 'podcast, audio, musik ambon, wawancara, suara beta maluku',
                'status' => 'tersedia',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3',
                'original_filename' => 'KMB_Podcast_Ep09_Master.mp3',
                'mime_type' => 'audio/mpeg',
                'uploaded_by' => $users['editor_kmb']->id,
            ],
            [
                'archive_number' => 'KMB-2026-0003',
                'title' => 'Live Production: Streaming Festival Kreatif Anak Muda Maluku 2026',
                'kmb_category_id' => $cats['live-streaming-event']->id,
                'kmb_folder_id' => $folders['/kmb/2026/live-production']->id,
                'media_type' => 'video',
                'archive_section' => 'live_production',
                'platform_target' => 'YouTube Live / TVRI Klik',
                'activity_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'publish_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'producer_name' => 'Rendy Sapulette',
                'production_team' => 'Tim Live Production KMB',
                'cameraman_name' => 'Dion Siahaya',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Forum Ekonomi Kreatif Maluku',
                'location' => 'Lapangan Merdeka Ambon',
                'media_duration' => '54:20',
                'file_format' => 'MP4',
                'file_size' => 420800000,
                'description' => 'Rekaman master live production 3 kamera dengan switcher digital dan grafis overlay interaktif YouTube Live.',
                'keywords' => 'live production, streaming, kreatif maluku, lapangan merdeka',
                'status' => 'arsip_final',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'KMB_Live_Festival_Kreatif_2026.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['koordinator_kmb']->id,
            ],
            [
                'archive_number' => 'KMB-2026-0004',
                'title' => 'Mini Dokumenter Digital: Penjaga Terumbu Karang Teluk Baguala',
                'kmb_category_id' => $cats['dokumenter-digital-maluku']->id,
                'kmb_folder_id' => $folders['/kmb/2026/dokumenter-kegiatan']->id,
                'media_type' => 'video',
                'archive_section' => 'dokumenter',
                'platform_target' => 'YouTube TVRI Maluku / TVRI Klik',
                'activity_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'publish_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'producer_name' => 'Farah Salampessy',
                'production_team' => 'Tim Dokumenter Digital',
                'cameraman_name' => 'Dion Siahaya',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Komunitas Konservasi Laut Baguala',
                'location' => 'Teluk Baguala, Kota Ambon',
                'media_duration' => '12:40',
                'file_format' => 'MP4',
                'file_size' => 285600000,
                'description' => 'Dokumenter audiovisual tentang upaya generasi muda pesisir merehabilitasi terumbu karang di Teluk Baguala.',
                'keywords' => 'dokumenter, terumbu karang, baguala, lingkungan, kmb',
                'status' => 'dipinjam',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'KMB_Dokumenter_Baguala_HD.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['tim_produksi_kmb']->id,
            ],
            [
                'archive_number' => 'KMB-2026-0005',
                'title' => 'Foto Dokumentasi: Workshop Konten Kreator Digital TVRI Maluku',
                'kmb_category_id' => $cats['kegiatan-promosi-digital']->id,
                'kmb_folder_id' => $folders['/kmb/2026/dokumenter-kegiatan']->id,
                'media_type' => 'foto',
                'archive_section' => 'kegiatan',
                'platform_target' => 'Website & Instagram TVRI Maluku',
                'activity_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'publish_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'producer_name' => 'Rendy Sapulette',
                'production_team' => 'Tim Dokumentasi KMB',
                'cameraman_name' => 'Dion Siahaya',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Kepala Bidang KMB & Kreator Lokal',
                'location' => 'Aula TVRI Stasiun Maluku, Gunung Nona',
                'media_duration' => '-',
                'file_format' => 'JPG',
                'file_size' => 11200000,
                'description' => 'Dokumentasi foto resmi pelatihan produksi konten media baru bagi mahasiswa dan kreator muda Kota Ambon.',
                'keywords' => 'foto kegiatan, workshop, konten kreator, kmb, gunung nona',
                'status' => 'tersedia',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=1400&auto=format&fit=crop',
                'original_filename' => 'FOTO_Workshop_Kreator_KMB.jpg',
                'mime_type' => 'image/jpeg',
                'uploaded_by' => $users['kamerawan_kmb']->id,
            ],
            [
                'archive_number' => 'KMB-2026-0006',
                'title' => 'Paket Produksi Digital: Naskah & Content Plan Kampanye Digital Q2 2026',
                'kmb_category_id' => $cats['kegiatan-promosi-digital']->id,
                'kmb_folder_id' => $folders['/kmb/2026/produksi-studio']->id,
                'media_type' => 'dokumen',
                'archive_section' => 'produksi',
                'platform_target' => 'Internal Bidang KMB',
                'activity_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'publish_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'producer_name' => 'Farah Salampessy',
                'production_team' => 'Tim Kreatif Digital A',
                'cameraman_name' => '-',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Bidang Unit Kerja KMB TVRI Maluku',
                'location' => 'Ruang Redaksi Digital KMB',
                'media_duration' => '-',
                'file_format' => 'PDF',
                'file_size' => 3150000,
                'description' => 'Dokumen digital berisi storyboard, kalender konten media sosial, dan panduan teknis rasio aspek multi-platform.',
                'keywords' => 'dokumen digital, content plan, storyboard, produksi kmb',
                'status' => 'arsip_final',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1577223625816-7546f13df25d?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://drive.google.com/drive/u/0/folders/1RH-d5V76HljxjwuUYsl6ocBNYBiSJiwq',
                'original_filename' => 'Content_Plan_KMB_Q2_2026.pdf',
                'mime_type' => 'application/pdf',
                'uploaded_by' => $users['dokumentasi_kmb']->id,
            ],
            [
                'archive_number' => 'KMB-2026-0007',
                'title' => 'Audio Jingle & Bumper Digital TVRI Maluku 2026 (Master WAV/MP3)',
                'kmb_category_id' => $cats['podcast-audio-digital']->id,
                'kmb_folder_id' => $folders['/kmb/2026/produksi-studio']->id,
                'media_type' => 'audio',
                'archive_section' => 'audio',
                'platform_target' => 'Multi-Platform Digital',
                'activity_date' => $today->copy()->subDays(7)->format('Y-m-d'),
                'production_date' => $today->copy()->subDays(7)->format('Y-m-d'),
                'publish_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'producer_name' => 'Kevin Latupeirissa',
                'production_team' => 'Tim Audio & Podcast KMB',
                'cameraman_name' => '-',
                'editor_name' => 'Putri Louhenapessy',
                'source_person' => 'Sound Designer TVRI Maluku',
                'location' => 'Audio Suite KMB TVRI Maluku',
                'media_duration' => '01:15',
                'file_format' => 'MP3',
                'file_size' => 4800000,
                'description' => 'Master audio bumper pembuka dan jingle musik tifa modern untuk seluruh tayangan digital KMB TVRI Maluku.',
                'keywords' => 'audio, jingle, bumper, tifa, kmb tvri maluku',
                'status' => 'tersedia',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3',
                'original_filename' => 'KMB_Jingle_Bumper_2026.mp3',
                'mime_type' => 'audio/mpeg',
                'uploaded_by' => $users['tim_produksi_kmb']->id,
            ],
        ];

        $seeded = [];
        foreach ($archivesData as $item) {
            $seeded[$item['archive_number']] = KmbArchive::updateOrCreate(
                ['archive_number' => $item['archive_number']],
                $item
            );
        }

        if (KmbLoan::query()->count() === 0) {
            KmbLoan::insert([
                [
                    'loan_code' => 'PKM-2026-001',
                    'kmb_archive_id' => $seeded['KMB-2026-0004']->id,
                    'borrower_name' => 'Rizal Latuconsina',
                    'borrower_unit' => 'Bidang Program & Siaran',
                    'purpose' => 'Materi sisipan tayangan spesial Hari Bumi TVRI Maluku.',
                    'borrowed_at' => $today->copy()->subDays(1)->format('Y-m-d'),
                    'due_date' => $today->copy()->addDays(4)->format('Y-m-d'),
                    'returned_at' => null,
                    'status' => 'dipinjam',
                    'return_condition' => null,
                    'return_notes' => null,
                    'handled_by' => $users['dokumentasi_kmb']->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (KmbActivityLog::query()->count() === 0) {
            KmbActivityLog::insert([
                [
                    'user_id' => $users['produser_kmb']->id,
                    'user_name' => $users['produser_kmb']->name,
                    'user_role' => 'Produser KMB',
                    'action' => 'UPLOAD_KMB',
                    'target_type' => 'KmbArchive',
                    'target_label' => 'KMB-2026-0001',
                    'details' => 'Mengunggah video Reels Jelajah Kuliner Ambon: Papeda Ikan Kuah Kuning.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(4),
                    'updated_at' => now()->subHours(4),
                ],
                [
                    'user_id' => $users['dokumentasi_kmb']->id,
                    'user_name' => $users['dokumentasi_kmb']->name,
                    'user_role' => 'Petugas Dokumentasi KMB',
                    'action' => 'PEMINJAMAN_KMB',
                    'target_type' => 'KmbLoan',
                    'target_label' => 'PKM-2026-001',
                    'details' => 'Mencatat peminjaman KMB-2026-0004 untuk Bidang Program & Siaran.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(2),
                    'updated_at' => now()->subHours(2),
                ],
            ]);
        }
    }
}
