<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broadcast_program_id')->nullable()->constrained('broadcast_programs')->nullOnDelete();
            $table->string('title');
            $table->string('doc_type')->default('dokumen');
            $table->string('category')->default('Naskah / Rundown');
            $table->string('file_path')->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('uploader_name');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_documents');
    }
};
