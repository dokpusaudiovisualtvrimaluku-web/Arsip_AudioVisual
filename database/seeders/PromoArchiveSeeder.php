<?php

namespace Database\Seeders;

use App\Models\PromoActivityLog;
use App\Models\PromoArchive;
use App\Models\PromoCategory;
use App\Models\PromoFolder;
use App\Models\PromoLoan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PromoArchiveSeeder extends Seeder
{
    public function run(): void
    {
        $promoUsers = [
            ['username' => 'kabid_promo', 'name' => 'Dra. Yuliana Latuheru', 'role' => 'kabid_promo', 'jabatan' => 'Kepala Bidang Promo', 'email' => 'kabid.promo@tvrimaluku.go.id'],
            ['username' => 'koordinator_promo', 'name' => 'Andi Puttileihalat', 'role' => 'koordinator_promo', 'jabatan' => 'Koordinator Promo', 'email' => 'koordinator.promo@tvrimaluku.go.id'],
            ['username' => 'tim_kreatif_promo', 'name' => 'Vina Matitaputty', 'role' => 'tim_kreatif_promo', 'jabatan' => 'Tim Kreatif Promo', 'email' => 'kreatif.promo@tvrimaluku.go.id'],
            ['username' => 'produser_promo', 'name' => 'Reza Pattimura', 'role' => 'produser_promo', 'jabatan' => 'Produser Promo', 'email' => 'produser.promo@tvrimaluku.go.id'],
            ['username' => 'kamerawan_promo', 'name' => 'Gerry Noya', 'role' => 'kamerawan_promo', 'jabatan' => 'Kamerawan Promo', 'email' => 'kamerawan.promo@tvrimaluku.go.id'],
            ['username' => 'editor_promo', 'name' => 'Tania Huliselan', 'role' => 'editor_promo', 'jabatan' => 'Editor Promo', 'email' => 'editor.promo@tvrimaluku.go.id'],
            ['username' => 'desainer_grafis', 'name' => 'Rico Tomasoa', 'role' => 'desainer_grafis', 'jabatan' => 'Desainer Grafis', 'email' => 'desainer.promo@tvrimaluku.go.id'],
            ['username' => 'dokumentasi_promo', 'name' => 'Novi Wattimury', 'role' => 'dokumentasi_promo', 'jabatan' => 'Petugas Dokumentasi Promo', 'email' => 'dokumentasi.promo@tvrimaluku.go.id'],
        ];

        $users = [];
        foreach ($promoUsers as $u) {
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
            ['name' => 'Trailer & Cuplikan Program', 'slug' => 'trailer-cuplikan-program', 'color' => '#e50914', 'description' => 'Video cuplikan tayangan unggulan, bumper acara, dan promo jadwal harian.'],
            ['name' => 'Iklan Layanan Masyarakat (ILM)', 'slug' => 'iklan-layanan-masyarakat', 'color' => '#005aa9', 'description' => 'Kampanye edukasi publik, kesehatan, kebencanaan, dan literasi masyarakat Maluku.'],
            ['name' => 'Spot Audio & Jingle Promo', 'slug' => 'spot-audio-jingle-promo', 'color' => '#059669', 'description' => 'Spot iklan radio/TV, jingle kampanye, dan voiceover promosi.'],
            ['name' => 'Desain Grafis, Poster & Banner', 'slug' => 'desain-grafis-poster-banner', 'color' => '#7c3aed', 'description' => 'Key visual, poster jadwal tayang, flyer digital, dan billboard promosi TVRI Maluku.'],
            ['name' => 'Dokumentasi Event & Publikasi', 'slug' => 'dokumentasi-event-publikasi', 'color' => '#d97706', 'description' => 'Foto kegiatan roadshow promosi, pameran, dan kerja sama publikasi daerah.'],
        ];

        $cats = [];
        foreach ($categoriesData as $c) {
            $cats[$c['slug']] = PromoCategory::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $foldersData = [
            ['name' => 'Video Promo & Trailer 2026', 'path' => '/promo/2026/video-promo', 'description' => 'Master video cuplikan tayangan dan promo on-air TVRI Maluku.'],
            ['name' => 'Iklan Layanan Masyarakat (ILM)', 'path' => '/promo/2026/iklan-layanan', 'description' => 'Koleksi ILM kolaborasi pemerintah daerah dan instansi publik.'],
            ['name' => 'Audio Spot & Jingle', 'path' => '/promo/2026/audio-promo', 'description' => 'Master audio spot promo, jingle, dan bumper suara.'],
            ['name' => 'Desain Grafis, Poster & Key Visual', 'path' => '/promo/2026/desain-grafis', 'description' => 'Poster jadwal tayang, banner digital, dan flyer kampanye.'],
            ['name' => 'Foto Kegiatan & Produksi Promo', 'path' => '/promo/2026/dokumentasi-produksi', 'description' => 'Foto kegiatan promosi lapangan dan dokumen brief kampanye.'],
        ];

        $folders = [];
        foreach ($foldersData as $f) {
            $folders[$f['path']] = PromoFolder::updateOrCreate(
                ['path' => $f['path']],
                array_merge($f, ['created_by' => $users['dokumentasi_promo']->id])
            );
        }

        $today = now();
        $archivesData = [
            [
                'archive_number' => 'PRM-2026-0001',
                'title' => 'Trailer Utama: Musim Tayang Baru TVRI Maluku HD 2026 (60 Detik)',
                'promo_category_id' => $cats['trailer-cuplikan-program']->id,
                'promo_folder_id' => $folders['/promo/2026/video-promo']->id,
                'media_type' => 'video',
                'archive_section' => 'video',
                'campaign_name' => 'Kampanye Wajah Baru TVRI Maluku 2026',
                'distribution_channel' => 'TV On-Air',
                'production_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'broadcast_start_date' => $today->copy()->format('Y-m-d'),
                'broadcast_end_date' => $today->copy()->addDays(30)->format('Y-m-d'),
                'creative_team' => 'Tim Kreatif On-Air A',
                'producer_name' => 'Reza Pattimura',
                'cameraman_name' => 'Gerry Noya',
                'editor_name' => 'Tania Huliselan',
                'designer_name' => 'Rico Tomasoa',
                'client_partner' => 'Internal LPP TVRI Stasiun Maluku',
                'media_duration' => '01:00',
                'file_format' => 'MP4',
                'file_size' => 92400000,
                'description' => 'Video trailer resmi memperkenalkan deretan program unggulan, berita daerah, dan kualitas siaran HD TVRI Maluku 2026.',
                'keywords' => 'trailer, promo on-air, tvri maluku hd, jadwal tayang 2026',
                'status' => 'tayang_aktif',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'PRM_Trailer_TVRI_Maluku_2026_60s.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['produser_promo']->id,
            ],
            [
                'archive_number' => 'ILM-2026-0001',
                'title' => 'Iklan Layanan Masyarakat: Siaga Cuaca Ekstrem & Keselamatan Pelayaran Maluku',
                'promo_category_id' => $cats['iklan-layanan-masyarakat']->id,
                'promo_folder_id' => $folders['/promo/2026/iklan-layanan']->id,
                'media_type' => 'video',
                'archive_section' => 'ilm',
                'campaign_name' => 'Kampanye Keselamatan Laut Maluku',
                'distribution_channel' => 'TV On-Air',
                'production_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'broadcast_start_date' => $today->copy()->subDays(1)->format('Y-m-d'),
                'broadcast_end_date' => $today->copy()->addDays(45)->format('Y-m-d'),
                'creative_team' => 'Tim Kreatif ILM & Publikasi',
                'producer_name' => 'Reza Pattimura',
                'cameraman_name' => 'Gerry Noya',
                'editor_name' => 'Tania Huliselan',
                'designer_name' => 'Rico Tomasoa',
                'client_partner' => 'BMKG Maluku & BPBD Provinsi Maluku',
                'media_duration' => '00:45',
                'file_format' => 'MP4',
                'file_size' => 74500000,
                'description' => 'ILM imbauan keselamatan melaut bagi nelayan dan pengguna transportasi laut antarpulau di Provinsi Maluku.',
                'keywords' => 'ilm, iklan layanan masyarakat, bmkg, keselamatan laut, maluku',
                'status' => 'tayang_aktif',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
                'original_filename' => 'ILM_Keselamatan_Pelayaran_45s.mp4',
                'mime_type' => 'video/mp4',
                'uploaded_by' => $users['editor_promo']->id,
            ],
            [
                'archive_number' => 'AUD-2026-0001',
                'title' => 'Audio Spot & Jingle Promo: Maluku Mempersatukan Bangsa (30 Detik)',
                'promo_category_id' => $cats['spot-audio-jingle-promo']->id,
                'promo_folder_id' => $folders['/promo/2026/audio-promo']->id,
                'media_type' => 'audio',
                'archive_section' => 'audio',
                'campaign_name' => 'Kampanye Wajah Baru TVRI Maluku 2026',
                'distribution_channel' => 'YouTube TVRI Maluku',
                'production_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'broadcast_start_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'broadcast_end_date' => $today->copy()->addDays(60)->format('Y-m-d'),
                'creative_team' => 'Tim Audio & Voiceover Promo',
                'producer_name' => 'Andi Puttileihalat',
                'cameraman_name' => '-',
                'editor_name' => 'Tania Huliselan',
                'designer_name' => '-',
                'client_partner' => 'Bidang Promo TVRI Maluku',
                'media_duration' => '00:30',
                'file_format' => 'MP3',
                'file_size' => 4200000,
                'description' => 'Spot audio promosi dengan aransemen alat musik tradisional tifa-totuang dan voiceover resmi TVRI Maluku.',
                'keywords' => 'audio promo, jingle, spot iklan, voiceover, tvri maluku',
                'status' => 'tersedia',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3',
                'original_filename' => 'SPOT_Audio_TVRI_Maluku_30s.mp3',
                'mime_type' => 'audio/mpeg',
                'uploaded_by' => $users['tim_kreatif_promo']->id,
            ],
            [
                'archive_number' => 'DSN-2026-0001',
                'title' => 'Poster & Key Visual Jadwal Tayang Prime Time TVRI Maluku (April 2026)',
                'promo_category_id' => $cats['desain-grafis-poster-banner']->id,
                'promo_folder_id' => $folders['/promo/2026/desain-grafis']->id,
                'media_type' => 'desain',
                'archive_section' => 'desain',
                'campaign_name' => 'Publikasi Jadwal Tayang Prime Time',
                'distribution_channel' => 'Instagram & TikTok',
                'production_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'broadcast_start_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'broadcast_end_date' => $today->copy()->addDays(25)->format('Y-m-d'),
                'creative_team' => 'Tim Desain Grafis Promo',
                'producer_name' => 'Vina Matitaputty',
                'cameraman_name' => '-',
                'editor_name' => '-',
                'designer_name' => 'Rico Tomasoa',
                'client_partner' => 'Bidang Program & Bidang Promo',
                'media_duration' => '-',
                'file_format' => 'PNG',
                'file_size' => 14800000,
                'description' => 'Paket desain grafis poster, banner LED, dan flyer feed/story jadwal tayang Prime Time Dialog Maluku & Panggung Musik.',
                'keywords' => 'poster, desain grafis, banner, jadwal tayang, prime time',
                'status' => 'tayang_aktif',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=1400&auto=format&fit=crop',
                'original_filename' => 'POSTER_PrimeTime_TVRI_Maluku_2026.png',
                'mime_type' => 'image/png',
                'uploaded_by' => $users['desainer_grafis']->id,
            ],
            [
                'archive_number' => 'FTO-2026-0001',
                'title' => 'Foto Dokumentasi Promo: Roadshow Sosialisasi Siaran Digital TVRI di Ambon Plaza',
                'promo_category_id' => $cats['dokumentasi-event-publikasi']->id,
                'promo_folder_id' => $folders['/promo/2026/dokumentasi-produksi']->id,
                'media_type' => 'foto',
                'archive_section' => 'foto',
                'campaign_name' => 'Roadshow Sosialisasi TV Digital Maluku',
                'distribution_channel' => 'Media Luar Ruang & Event',
                'production_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'broadcast_start_date' => $today->copy()->subDays(5)->format('Y-m-d'),
                'broadcast_end_date' => $today->copy()->subDays(4)->format('Y-m-d'),
                'creative_team' => 'Tim Kreatif On-Air A',
                'producer_name' => 'Andi Puttileihalat',
                'cameraman_name' => 'Gerry Noya',
                'editor_name' => 'Tania Huliselan',
                'designer_name' => 'Rico Tomasoa',
                'client_partner' => 'Kominfo Provinsi Maluku',
                'media_duration' => '-',
                'file_format' => 'JPG',
                'file_size' => 12600000,
                'description' => 'Dokumentasi foto booth interaktif TVRI Maluku, pembagian merchandise, dan interaksi pemirsa pada acara roadshow.',
                'keywords' => 'foto promo, roadshow, ambon plaza, sosialisasi digital',
                'status' => 'dipinjam',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?q=80&w=1400&auto=format&fit=crop',
                'original_filename' => 'FOTO_Roadshow_AmbonPlaza_2026.jpg',
                'mime_type' => 'image/jpeg',
                'uploaded_by' => $users['kamerawan_promo']->id,
            ],
            [
                'archive_number' => 'PRD-2026-0001',
                'title' => 'Dokumen Produksi & Media Plan Kampanye HUT TVRI Ke-64 Stasiun Maluku',
                'promo_category_id' => $cats['dokumentasi-event-publikasi']->id,
                'promo_folder_id' => $folders['/promo/2026/dokumentasi-produksi']->id,
                'media_type' => 'dokumen',
                'archive_section' => 'produksi',
                'campaign_name' => 'Kampanye HUT TVRI Ke-64 Maluku',
                'distribution_channel' => 'Website TVRI Maluku',
                'production_date' => $today->copy()->subDays(6)->format('Y-m-d'),
                'broadcast_start_date' => $today->copy()->addDays(10)->format('Y-m-d'),
                'broadcast_end_date' => $today->copy()->addDays(40)->format('Y-m-d'),
                'creative_team' => 'Tim Kreatif ILM & Publikasi',
                'producer_name' => 'Reza Pattimura',
                'cameraman_name' => '-',
                'editor_name' => '-',
                'designer_name' => 'Rico Tomasoa',
                'client_partner' => 'Panitia HUT TVRI Maluku',
                'media_duration' => '-',
                'file_format' => 'PDF',
                'file_size' => 3850000,
                'description' => 'Creative brief, storyboard bumper HUT, jadwal tayang slot promo on-air, dan rencana distribusi multi-kanal.',
                'keywords' => 'produksi promo, media plan, creative brief, hut tvri',
                'status' => 'arsip_final',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1577223625816-7546f13df25d?q=80&w=800&auto=format&fit=crop',
                'external_media_url' => 'https://drive.google.com/drive/folders/18Lv9eS9sqv17MATuiwZchftBy_E4tzP_',
                'original_filename' => 'MediaPlan_HUT_TVRI_Maluku_2026.pdf',
                'mime_type' => 'application/pdf',
                'uploaded_by' => $users['dokumentasi_promo']->id,
            ],
        ];

        $seeded = [];
        foreach ($archivesData as $item) {
            $seeded[$item['archive_number']] = PromoArchive::updateOrCreate(
                ['archive_number' => $item['archive_number']],
                $item
            );
        }

        if (PromoLoan::query()->count() === 0) {
            PromoLoan::insert([
                [
                    'loan_code' => 'PPR-2026-001',
                    'promo_archive_id' => $seeded['FTO-2026-0001']->id,
                    'borrower_name' => 'H. Rahman Tuasikal',
                    'borrower_unit' => 'Unit Kerja Berita',
                    'purpose' => 'Materi foto publikasi laporan kinerja triwulan TVRI Maluku.',
                    'borrowed_at' => $today->copy()->subDays(1)->format('Y-m-d'),
                    'due_date' => $today->copy()->addDays(4)->format('Y-m-d'),
                    'returned_at' => null,
                    'status' => 'dipinjam',
                    'return_condition' => null,
                    'return_notes' => null,
                    'handled_by' => $users['dokumentasi_promo']->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (PromoActivityLog::query()->count() === 0) {
            PromoActivityLog::insert([
                [
                    'user_id' => $users['produser_promo']->id,
                    'user_name' => $users['produser_promo']->name,
                    'user_role' => 'Produser Promo',
                    'action' => 'UPLOAD_PROMO',
                    'target_type' => 'PromoArchive',
                    'target_label' => 'PRM-2026-0001',
                    'details' => 'Mengunggah Trailer Utama Musim Tayang Baru TVRI Maluku HD 2026.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(4),
                    'updated_at' => now()->subHours(4),
                ],
                [
                    'user_id' => $users['desainer_grafis']->id,
                    'user_name' => $users['desainer_grafis']->name,
                    'user_role' => 'Desainer Grafis',
                    'action' => 'UPLOAD_DESAIN',
                    'target_type' => 'PromoArchive',
                    'target_label' => 'DSN-2026-0001',
                    'details' => 'Mengunggah Poster & Key Visual Jadwal Tayang Prime Time TVRI Maluku.',
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subHours(2),
                    'updated_at' => now()->subHours(2),
                ],
            ]);
        }
    }
}
