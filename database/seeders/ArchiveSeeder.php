<?php

namespace Database\Seeders;

use App\Models\Archive;
use Illuminate\Database\Seeder;

class ArchiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'code' => 'PRG01',
                'title' => 'Final Liga Desa 2025: PSA Ambon vs Tulehu Putra',
                'desc' => 'Pertandingan menegangkan babak final turnamen antar kampung paling bergengsi di Stadion Mandala Remaja. Tayangan penuh 90 menit dengan komentar bahasa lokal.',
                'img' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?q=80&w=800&auto=format&fit=crop',
                'duration' => '110:45',
                'category' => 'Program',
                'badge' => 'FULL MATCH',
                'badge_color' => 'bg-tvri-red',
                'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'code' => 'PRG02',
                'title' => 'Talkshow TVRI Maluku: Menakar Potensi Bibit Tulehu',
                'desc' => 'Diskusi interaktif bersama pelatih lokal dan pengamat olahraga membahas desa Tulehu yang dikenal sebagai "kampung sepak bola" penghasil bintang.',
                'img' => 'https://images.unsplash.com/photo-1577223625816-7546f13df25d?q=80&w=800&auto=format&fit=crop',
                'duration' => '45:20',
                'category' => 'Program',
                'badge' => 'BINCANG BOLA',
                'badge_color' => 'bg-tvri-blue',
                'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'code' => 'BRT01',
                'title' => 'Kabar Olahraga: Persiapan Tim Pra PON Maluku',
                'desc' => 'Liputan khusus dari pusat pelatihan daerah. Pelatih kepala memaparkan strategi dan kesiapan fisik para pemain muda Maluku jelang kualifikasi PON.',
                'img' => 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?q=80&w=800&auto=format&fit=crop',
                'duration' => '05:30',
                'category' => 'Berita',
                'badge' => 'LIPUTAN KHUSUS',
                'badge_color' => 'bg-emerald-600',
                'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'code' => 'KMB01',
                'title' => 'Vlog Pemain: Room Tour Mess Altit',
                'desc' => 'Konten eksklusif! Ikuti keseharian bek andalan tim Maluku mengintip fasilitas mess dan keisengan para pemain sebelum bertanding.',
                'img' => 'https://images.unsplash.com/photo-1508344928928-7137b29de218?q=80&w=800&auto=format&fit=crop',
                'duration' => '03:55',
                'category' => 'KMB',
                'badge' => 'VLOG',
                'badge_color' => 'bg-purple-600',
                'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'code' => 'PRM01',
                'title' => 'Trailer: Dokpus Audio Visual TVRI Maluku Musim Baru 2026',
                'desc' => 'Video promosi resmi dimulainya musim tayang baru Dokpus Audio Visual TVRI Maluku. Menghadirkan format baru, analisis taktik lebih tajam, dan visual HD.',
                'img' => 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?q=80&w=800&auto=format&fit=crop',
                'duration' => '01:30',
                'category' => 'Promo',
                'badge' => 'TRAILER',
                'badge_color' => 'bg-amber-500',
                'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
        ];

        foreach ($items as $item) {
            Archive::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
