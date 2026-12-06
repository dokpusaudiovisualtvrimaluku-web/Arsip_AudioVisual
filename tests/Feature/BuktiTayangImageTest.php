<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BuktiTayangImageTest extends TestCase
{
    use RefreshDatabase;

    private function tinyPngUploadedFile(string $name = 'bukti.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($name, $pngBytes);
    }

    public function test_cpanel_storage_fallback_route_serves_public_thumbnails_and_blocks_traversal(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('news-thumbnails/test-bukti.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));

        $this->get('/storage/news-thumbnails/test-bukti.png')
            ->assertStatus(200);

        $this->get('/storage/../.env')
            ->assertStatus(404);

        $this->get('/storage/news-thumbnails/does-not-exist.png')
            ->assertStatus(404);
    }

    public function test_berita_upload_with_image_media_or_thumbnail_resolves_uploaded_image(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        // 1. Upload with thumbnail_file + Google Drive external link
        $resThumb = $this->post('/api/berita/archives', [
            'title' => 'Bukti Tayang Dengan Thumbnail',
            'media_type' => 'video',
            'archive_section' => 'berita',
            'coverage_date' => '2026-12-05',
            'broadcast_date' => '2026-12-05',
            'reporter_name' => 'Reporter Uji',
            'description' => 'Deskripsi bukti tayang uji.',
            'external_media_url' => 'https://drive.google.com/drive/folders/1Bo0qBbLrAWbmVDKvurRv2IExvpdJTfBA',
            'thumbnail_file' => $this->tinyPngUploadedFile('thumb-berita.png'),
        ], ['Accept' => 'application/json']);

        $resThumb->assertStatus(201);
        $archives = collect($resThumb->json('data.archives'));
        $created = $archives->firstWhere('title', 'Bukti Tayang Dengan Thumbnail');

        $this->assertNotNull($created);
        $this->assertStringStartsWith('/storage/news-thumbnails/', $created['thumbnail_url']);
        $this->get($created['thumbnail_url'])->assertStatus(200);

        // 2. Upload image only in media_file while media_type is still 'video'
        $resMediaImg = $this->post('/api/berita/archives', [
            'title' => 'Bukti Tayang Gambar Saja',
            'media_type' => 'video',
            'archive_section' => 'konferensi_pers',
            'coverage_date' => '2026-12-05',
            'broadcast_date' => '2026-12-05',
            'reporter_name' => 'Reporter Uji 2',
            'description' => 'Upload PNG tanpa thumbnail terpisah.',
            'media_file' => $this->tinyPngUploadedFile('bukti-siar.png'),
        ], ['Accept' => 'application/json']);

        $resMediaImg->assertStatus(201);
        $createdImgOnly = collect($resMediaImg->json('data.archives'))->firstWhere('title', 'Bukti Tayang Gambar Saja');

        $this->assertNotNull($createdImgOnly);
        $this->assertTrue($createdImgOnly['is_image_media']);
        $this->assertSame($createdImgOnly['media_url'], $createdImgOnly['thumbnail_url']);
        $this->get($createdImgOnly['media_url'])->assertStatus(200);
    }

    public function test_kmb_upload_with_thumbnail_and_drive_link_resolves_uploaded_image(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $res = $this->post('/api/kmb/archives', [
            'title' => 'Bukti Tayang KMB UMKM',
            'media_type' => 'video',
            'archive_section' => 'video',
            'activity_date' => '2026-12-05',
            'publish_date' => '2026-12-05',
            'producer_name' => 'Admin TVRI Maluku',
            'description' => 'Telah ditayangkan di KMB.',
            'external_media_url' => 'https://drive.google.com/drive/folders/14-zGhg0771-Q6FNVe2N0cpK6JcuTAXFK',
            'thumbnail_file' => $this->tinyPngUploadedFile('kmb-thumb.png'),
        ], ['Accept' => 'application/json']);

        $res->assertStatus(201);
        $created = collect($res->json('data.archives'))->firstWhere('title', 'Bukti Tayang KMB UMKM');

        $this->assertNotNull($created);
        $this->assertStringStartsWith('/storage/kmb-thumbnails/', $created['thumbnail_url']);
        $this->get($created['thumbnail_url'])->assertStatus(200);
    }
}
