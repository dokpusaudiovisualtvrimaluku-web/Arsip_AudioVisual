<?php

namespace Tests\Feature;

use App\Models\Archive;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DokpusPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_arsip_audio_visual_tvri_maluku(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Arsip Audio Visual TVRI Maluku');
        $response->assertSee('Full Tayangan & Talkshow', false);
        $response->assertSee('Liputan Daerah & Terkini', false);
        $response->assertSee('Cuplikan & Jadwal Tayangan', false);
        $response->assertDontSee('Dokpus Bola Gembira');
        $response->assertDontSee('SEPAK BOLA MALUKU');
    }

    public function test_login_logout_and_seeded_archives(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/auth/login', [
            'username' => 'admin',
            'password' => 'wrong-password',
        ])->assertStatus(401);

        $loginResponse = $this->postJson('/auth/login', [
            'username' => 'admin',
            'password' => 'tvri2026',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(5, 'archives');

        $this->assertAuthenticated();

        $this->postJson('/auth/logout')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertGuest();
    }

    public function test_archive_crud_bookmarks_and_live_chat(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($user);

        // Create archive
        $createRes = $this->postJson('/api/archives', [
            'title' => 'Liputan Khusus Sepak Bola Maluku',
            'desc' => 'Dokumentasi latihan tim muda TVRI Maluku.',
            'category' => 'Berita',
            'duration' => '12:30',
            'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'badge' => 'LIPUTAN',
            'badge_color' => 'bg-emerald-600',
            'img' => 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?w=800',
        ]);

        $createRes->assertStatus(201)->assertJsonPath('success', true);
        $code = $createRes->json('archive.id');

        $this->assertDatabaseHas('archives', [
            'code' => $code,
            'title' => 'Liputan Khusus Sepak Bola Maluku',
        ]);

        // Update archive
        $this->postJson("/api/archives/{$code}", [
            'title' => 'Liputan Khusus Updated',
            'desc' => 'Deskripsi terbaru.',
            'category' => 'Program',
            'duration' => '15:00',
            'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'badge' => 'UPDATED',
            'badge_color' => 'bg-tvri-blue',
            'img' => 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?w=800',
        ])->assertStatus(200)->assertJsonPath('archive.title', 'Liputan Khusus Updated');

        // Toggle bookmark ON then OFF
        $this->postJson("/api/bookmarks/{$code}/toggle")
            ->assertStatus(200)
            ->assertJsonPath('saved', true);

        $archive = Archive::where('code', $code)->firstOrFail();
        $this->assertDatabaseHas('bookmarks', [
            'user_id' => $user->id,
            'archive_id' => $archive->id,
        ]);

        $this->postJson("/api/bookmarks/{$code}/toggle")
            ->assertStatus(200)
            ->assertJsonPath('saved', false);

        // Post live chat message
        $this->postJson('/api/live-chats', [
            'message' => 'Ayo PSA Ambon!',
        ])->assertStatus(201)->assertJsonPath('chat.message', 'Ayo PSA Ambon!');

        $this->assertDatabaseHas('live_chats', [
            'user_id' => $user->id,
            'message' => 'Ayo PSA Ambon!',
        ]);

        // Delete archive
        $this->deleteJson("/api/archives/{$code}")
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('archives', ['code' => $code]);
    }
}
