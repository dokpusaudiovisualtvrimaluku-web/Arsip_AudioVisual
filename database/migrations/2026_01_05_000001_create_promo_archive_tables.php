<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('color')->default('#0b1f3a');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('promo_folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('path')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('promo_folders')->nullOnDelete();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('promo_archives', function (Blueprint $table) {
            $table->id();
            $table->string('archive_number')->unique();
            $table->string('title');
            $table->foreignId('promo_category_id')->nullable()->constrained('promo_categories')->nullOnDelete();
            $table->foreignId('promo_folder_id')->nullable()->constrained('promo_folders')->nullOnDelete();
            $table->string('media_type')->default('video'); // video, audio, foto, desain, dokumen
            $table->string('archive_section')->default('video'); // video, audio, foto, desain, produksi, ilm, kampanye
            $table->string('campaign_name')->nullable();
            $table->string('distribution_channel')->default('TV On-Air'); // TV On-Air, YouTube, Instagram & TikTok, Website TVRI, Radio / Outdoor
            $table->date('production_date')->nullable();
            $table->date('broadcast_start_date')->nullable();
            $table->date('broadcast_end_date')->nullable();
            $table->string('creative_team')->default('Tim Kreatif Promo');
            $table->string('producer_name');
            $table->string('cameraman_name')->nullable();
            $table->string('editor_name')->nullable();
            $table->string('designer_name')->nullable();
            $table->string('client_partner')->nullable();
            $table->string('media_duration', 30)->nullable();
            $table->string('file_format', 30)->default('MP4');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->text('description');
            $table->text('keywords')->nullable();
            $table->string('status')->default('tersedia'); // tersedia, tayang_aktif, dipinjam, arsip_final, draft
            $table->string('thumbnail_url', 2048)->nullable();
            $table->string('media_path')->nullable(); // private storage (non-public)
            $table->string('external_media_url', 2048)->nullable();
            $table->string('original_filename')->nullable();
            $table->string('mime_type')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('promo_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_code')->unique();
            $table->foreignId('promo_archive_id')->constrained('promo_archives')->cascadeOnDelete();
            $table->string('borrower_name');
            $table->string('borrower_unit');
            $table->string('purpose');
            $table->date('borrowed_at');
            $table->date('due_date');
            $table->date('returned_at')->nullable();
            $table->string('status')->default('dipinjam'); // dipinjam, dikembalikan
            $table->string('return_condition')->nullable();
            $table->text('return_notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('promo_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name');
            $table->string('user_role');
            $table->string('action');
            $table->string('target_type')->nullable();
            $table->string('target_label')->nullable();
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_activity_logs');
        Schema::dropIfExists('promo_loans');
        Schema::dropIfExists('promo_archives');
        Schema::dropIfExists('promo_folders');
        Schema::dropIfExists('promo_categories');
    }
};
