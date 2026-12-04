<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo_archives', function (Blueprint $table) {
            $table->string('resolution', 60)->nullable()->after('file_size');
            $table->string('production_location', 180)->nullable()->after('designer_name');
            $table->string('google_drive_url', 2048)->nullable()->after('external_media_url');
            $table->text('notes')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('promo_archives', function (Blueprint $table) {
            $table->dropColumn(['resolution', 'production_location', 'google_drive_url', 'notes']);
        });
    }
};
