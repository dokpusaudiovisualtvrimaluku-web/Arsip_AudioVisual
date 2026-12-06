<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_packages', function (Blueprint $table) {
            $table->id();
            $table->string('package_code', 40)->unique();
            $table->foreignId('broadcast_program_id')->nullable()->constrained('broadcast_programs')->nullOnDelete();
            $table->string('title');
            $table->string('category')->default('Full Tayangan');
            $table->string('package_type')->default('Paket Siaran');
            $table->string('episode_info', 120)->nullable();
            $table->string('duration', 40)->nullable();
            $table->date('production_date')->nullable();
            $table->date('broadcast_date')->nullable();
            $table->string('producer_name', 120);
            $table->string('editor_name', 120)->nullable();
            $table->string('format_file', 60)->default('MP4 / HD 1080p');
            $table->string('status', 30)->default('tersedia');
            $table->string('file_path')->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();
            $table->string('classification_code', 40)->nullable();
            $table->string('security_classification', 30)->default('biasa')->index();
            $table->unsignedSmallInteger('active_retention_years')->default(2);
            $table->unsignedSmallInteger('inactive_retention_years')->default(3);
            $table->date('retention_until')->nullable();
            $table->string('final_disposition', 30)->default('permanen');
            $table->string('copyright_license', 180)->nullable();
            $table->string('file_checksum', 64)->nullable();
            $table->timestamp('checksum_verified_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('creator_name', 120)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_packages');
    }
};
