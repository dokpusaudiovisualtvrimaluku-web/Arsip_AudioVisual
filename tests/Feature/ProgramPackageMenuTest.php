<?php

namespace Tests\Feature;

use App\Models\ProgramPackage;
use App\Models\ProgramPackageName;
use App\Models\ProgramSchedule;
use App\Models\User;
use Database\Seeders\ProgramEccSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramPackageMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_sidebar_shows_arsip_program_and_tambah_paket_and_removes_arsip_laporan(): void
    {
        $this->seed(ProgramEccSeeder::class);
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/program');

        $response->assertOk();
        $response->assertSee('id="nav-ecc-perencanaan"', false);
        $response->assertSee('Produksi Paket Program');
        $response->assertSee('id="nav-ecc-arsip-program"', false);
        $response->assertSee('Arsip Program');
        $response->assertSee('id="nav-ecc-tambah-paket"', false);
        $response->assertSee('Tambah Paket');
        $response->assertSee('id="mod-arsip-program"', false);
        $response->assertSee('id="mod-tambah-paket"', false);
        $response->assertSee('Daftar Nama Paket Program Bidang Program');
        $response->assertSee('id="form-package-name"', false);
        $response->assertSee('id="modal-upload-paket"', false);
        $response->assertSee('id="ecc-bukti-package"', false);
        $response->assertSee('id="arsip-package-folders"', false);
        $response->assertSee('id="bukti-package-folders"', false);
        $response->assertSee('id="sch-package-name-id"', false);
        $response->assertSee('id="sch-file"', false);

        $response->assertDontSee('id="nav-ecc-produksi"', false);
        $response->assertDontSee('id="nav-ecc-pasca-qc"', false);
        $response->assertDontSee('id="mod-produksi"', false);
        $response->assertDontSee('id="mod-pasca-qc"', false);
        $response->assertDontSee('<span>Pra Produksi &amp; Produksi</span>', false);
        $response->assertDontSee('<span>Pasca Produksi &amp; QC</span>', false);
        $response->assertDontSee('id="nav-ecc-laporan"', false);
        $response->assertDontSee('id="mod-laporan"', false);
        $response->assertDontSee('Arsip &amp; Laporan', false);
    }

    public function test_package_name_management_and_upload_syncs_to_bukti_tayang_and_arsip_program(): void
    {
        Storage::fake('public');
        $this->seed(ProgramEccSeeder::class);
        $admin = User::where('username', 'admin')->firstOrFail();

        // 1. Tambah Nama Paket baru di menu Tambah Paket
        $pkgNameRes = $this->actingAs($admin)->postJson('/api/program/package-names', [
            'name' => 'Pesona Nusantara Maluku',
            'color' => '#0b3b75',
            'description' => 'Paket budaya dan wisata unggulan TVRI Maluku.',
        ]);

        $pkgNameRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('package_name.name', 'Pesona Nusantara Maluku')
            ->assertJsonPath('package_name.folder_path', '/Arsip Program/Pesona Nusantara Maluku')
            ->assertJsonPath('package_name.storage_dir', 'program-packages/pesona-nusantara-maluku');

        Storage::disk('public')->assertExists('program-packages/pesona-nusantara-maluku');

        $packageNameId = $pkgNameRes->json('package_name.id');

        // 2. Upload file sesuai nama paket dan sinkron otomatis ke Bukti Tayang
        $file = UploadedFile::fake()->createWithContent('pesona-maluku.mp4', 'pesona-indonesia-tvri-maluku');
        $uploadRes = $this->actingAs($admin)->postJson('/api/program/packages', [
            'program_package_name_id' => $packageNameId,
            'title' => 'Pesona Nusantara Maluku — Eksotika Kepulauan Kei',
            'category' => 'Dokumenter',
            'package_type' => 'Paket Siaran',
            'episode_info' => 'Episode 01',
            'duration' => '45 Menit',
            'production_date' => '2026-12-05',
            'broadcast_date' => '2026-12-06',
            'producer_name' => 'Rizal Latuconsina',
            'status' => 'sudah_tayang',
            'sync_bukti_tayang' => true,
            'start_time' => '19:00',
            'end_time' => '19:45',
            'channel' => 'TVRI Maluku HD',
            'slot_type' => 'Prime Time',
            'operator_name' => 'Fajar Tuhuteru',
            'schedule_status' => 'selesai',
            'file' => $file,
        ]);

        $uploadRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('package.package_name', 'Pesona Nusantara Maluku')
            ->assertJsonPath('schedule.package_name', 'Pesona Nusantara Maluku')
            ->assertJsonPath('schedule.file_name', 'pesona-maluku.mp4');

        $packageId = $uploadRes->json('package.id');
        $scheduleId = $uploadRes->json('schedule.id');

        $this->assertStringStartsWith('/storage/program-packages/pesona-nusantara-maluku/', (string) $uploadRes->json('package.file_path'));
        $this->assertStringStartsWith('/storage/program-packages/pesona-nusantara-maluku/', (string) $uploadRes->json('schedule.file_path'));

        $this->assertDatabaseHas('program_packages', [
            'id' => $packageId,
            'program_package_name_id' => $packageNameId,
            'package_name' => 'Pesona Nusantara Maluku',
        ]);
        $this->assertDatabaseHas('program_schedules', [
            'id' => $scheduleId,
            'program_package_name_id' => $packageNameId,
            'program_package_id' => $packageId,
            'package_name' => 'Pesona Nusantara Maluku',
            'file_name' => 'pesona-maluku.mp4',
        ]);

        // 3. Catat Bukti Tayang langsung dengan memilih Nama Paket (Pesona Indonesia) & upload file
        $pesona = ProgramPackageName::where('name', 'Pesona Indonesia')->firstOrFail();
        $buktiFile = UploadedFile::fake()->createWithContent('bukti-pesona-indonesia.mp4', 'bukti-tayang-pesona');
        $buktiRes = $this->actingAs($admin)->postJson('/api/program/schedules', [
            'program_package_name_id' => $pesona->id,
            'program_title' => 'Pesona Indonesia — Keindahan Ora Beach',
            'air_date' => '2026-12-06',
            'start_time' => '20:00',
            'end_time' => '20:45',
            'channel' => 'TVRI Maluku HD',
            'slot_type' => 'Prime Time',
            'operator_name' => 'Fajar Tuhuteru',
            'status' => 'selesai',
            'notes' => 'Tayang lancar.',
            'file' => $buktiFile,
        ]);

        $buktiRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('schedule.package_name', 'Pesona Indonesia')
            ->assertJsonPath('schedule.file_name', 'bukti-pesona-indonesia.mp4')
            ->assertJsonPath('synced_package.package_name', 'Pesona Indonesia');

        $this->assertDatabaseHas('program_schedules', [
            'id' => $buktiRes->json('schedule.id'),
            'program_package_name_id' => $pesona->id,
            'file_name' => 'bukti-pesona-indonesia.mp4',
        ]);

        // 4. Verifikasi hapus nama paket
        $delNameRes = $this->actingAs($admin)->deleteJson("/api/program/package-names/{$packageNameId}");
        $delNameRes->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('program_package_names', ['id' => $packageNameId]);
    }

    public function test_program_package_crud_and_integrity_verification(): void
    {
        Storage::fake('public');
        $this->seed(ProgramEccSeeder::class);
        $admin = User::where('username', 'admin')->firstOrFail();

        $file = UploadedFile::fake()->createWithContent('paket-dialog.mp4', 'tvri-maluku-package-video');

        $createRes = $this->actingAs($admin)->postJson('/api/program/packages', [
            'title' => 'Paket Khusus HUT TVRI Maluku 2026',
            'category' => 'Talkshow',
            'package_type' => 'Paket Khusus',
            'episode_info' => 'Episode Spesial',
            'duration' => '60 Menit',
            'production_date' => '2026-12-05',
            'broadcast_date' => '2026-12-06',
            'producer_name' => 'Rizal Latuconsina',
            'editor_name' => 'Nadia Soumokil',
            'format_file' => 'MP4 / HD 1080p',
            'status' => 'siap_tayang',
            'classification_code' => 'PR.03.10',
            'security_classification' => 'biasa',
            'active_retention_years' => 2,
            'inactive_retention_years' => 3,
            'final_disposition' => 'permanen',
            'notes' => 'Paket siaran khusus peringatan HUT TVRI Maluku.',
            'file' => $file,
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('package.title', 'Paket Khusus HUT TVRI Maluku 2026');

        $packageId = $createRes->json('package.id');
        $package = ProgramPackage::findOrFail($packageId);
        $this->assertSame(hash('sha256', 'tvri-maluku-package-video'), $package->file_checksum);

        $bootstrapRes = $this->actingAs($admin)->getJson('/api/program/bootstrap');
        $bootstrapRes->assertOk();
        $titles = collect($bootstrapRes->json('data.packages'))->pluck('title')->all();
        $this->assertContains('Paket Khusus HUT TVRI Maluku 2026', $titles);
        $pkgNames = collect($bootstrapRes->json('data.package_names'))->pluck('name')->all();
        $this->assertContains('Pesona Indonesia', $pkgNames);

        $verifyRes = $this->actingAs($admin)->postJson("/api/program/packages/{$packageId}/verify");
        $verifyRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('verification.status', 'verified')
            ->assertJsonPath('verification.matched', true);

        $updateRes = $this->actingAs($admin)->postJson("/api/program/packages/{$packageId}", [
            'title' => 'Paket Khusus HUT TVRI Maluku 2026 (Final)',
            'status' => 'sudah_tayang',
        ]);
        $updateRes->assertOk()
            ->assertJsonPath('package.title', 'Paket Khusus HUT TVRI Maluku 2026 (Final)')
            ->assertJsonPath('package.status', 'sudah_tayang');

        $deleteRes = $this->actingAs($admin)->deleteJson("/api/program/packages/{$packageId}");
        $deleteRes->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('program_packages', ['id' => $packageId]);
        $this->assertSame(0, ProgramSchedule::where('program_package_id', $packageId)->count());
    }
}
