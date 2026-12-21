<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_packages', function (Blueprint $table) {
            $table->foreignId('program_package_name_id')->nullable()->after('broadcast_program_id')->constrained('program_package_names')->nullOnDelete();
            $table->string('package_name')->nullable()->after('program_package_name_id');
        });

        Schema::table('program_schedules', function (Blueprint $table) {
            $table->foreignId('program_package_name_id')->nullable()->after('broadcast_program_id')->constrained('program_package_names')->nullOnDelete();
            $table->foreignId('program_package_id')->nullable()->after('program_package_name_id')->constrained('program_packages')->nullOnDelete();
            $table->string('package_name')->nullable()->after('program_package_id');
            $table->string('file_path')->nullable()->after('link');
            $table->string('file_name')->nullable()->after('file_path');
            $table->unsignedBigInteger('file_size')->default(0)->after('file_name');
            $table->string('mime_type')->nullable()->after('file_size');
        });
    }

    public function down(): void
    {
        Schema::table('program_schedules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_package_name_id');
            $table->dropConstrainedForeignId('program_package_id');
            $table->dropColumn(['package_name', 'file_path', 'file_name', 'file_size', 'mime_type']);
        });

        Schema::table('program_packages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_package_name_id');
            $table->dropColumn('package_name');
        });
    }
};
