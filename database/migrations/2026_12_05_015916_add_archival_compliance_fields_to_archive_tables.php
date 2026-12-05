<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('archives', function (Blueprint $table) {
            $table->string('classification_code', 40)->nullable()->after('code');
            $table->date('broadcast_date')->nullable()->after('duration');
            $table->string('file_format', 30)->nullable()->after('broadcast_date');
            $table->string('resolution', 60)->nullable()->after('file_format');
            $table->string('copyright_license', 180)->nullable()->after('resolution');
            $table->string('responsible_person', 120)->nullable()->after('copyright_license');
            $table->string('security_classification', 30)->default('biasa')->index()->after('responsible_person');
            $table->unsignedSmallInteger('active_retention_years')->default(2)->after('security_classification');
            $table->unsignedSmallInteger('inactive_retention_years')->default(3)->after('active_retention_years');
            $table->date('retention_until')->nullable()->after('inactive_retention_years');
            $table->string('final_disposition', 30)->default('dinilai_kembali')->after('retention_until');
            $table->string('file_checksum', 64)->nullable()->after('final_disposition');
            $table->timestamp('checksum_verified_at')->nullable()->after('file_checksum');
        });

        Schema::table('news_archives', function (Blueprint $table) {
            $table->string('classification_code', 40)->nullable()->after('archive_number');
            $table->string('resolution', 60)->nullable()->after('file_size');
            $table->string('copyright_license', 180)->nullable()->after('resolution');
            $table->string('responsible_person', 120)->nullable()->after('copyright_license');
            $table->string('security_classification', 30)->default('biasa')->index()->after('is_restricted');
            $table->unsignedSmallInteger('active_retention_years')->default(2)->after('security_classification');
            $table->unsignedSmallInteger('inactive_retention_years')->default(3)->after('active_retention_years');
            $table->date('retention_until')->nullable()->after('inactive_retention_years');
            $table->string('final_disposition', 30)->default('permanen')->after('retention_until');
            $table->string('file_checksum', 64)->nullable()->after('mime_type');
            $table->timestamp('checksum_verified_at')->nullable()->after('file_checksum');
        });

        Schema::table('kmb_archives', function (Blueprint $table) {
            $table->string('classification_code', 40)->nullable()->after('archive_number');
            $table->string('resolution', 60)->nullable()->after('file_size');
            $table->string('copyright_license', 180)->nullable()->after('resolution');
            $table->string('responsible_person', 120)->nullable()->after('copyright_license');
            $table->string('security_classification', 30)->default('biasa')->index()->after('status');
            $table->unsignedSmallInteger('active_retention_years')->default(2)->after('security_classification');
            $table->unsignedSmallInteger('inactive_retention_years')->default(3)->after('active_retention_years');
            $table->date('retention_until')->nullable()->after('inactive_retention_years');
            $table->string('final_disposition', 30)->default('dinilai_kembali')->after('retention_until');
            $table->string('file_checksum', 64)->nullable()->after('mime_type');
            $table->timestamp('checksum_verified_at')->nullable()->after('file_checksum');
        });

        Schema::table('promo_archives', function (Blueprint $table) {
            $table->string('classification_code', 40)->nullable()->after('archive_number');
            $table->string('copyright_license', 180)->nullable()->after('resolution');
            $table->string('responsible_person', 120)->nullable()->after('copyright_license');
            $table->string('security_classification', 30)->default('biasa')->index()->after('status');
            $table->unsignedSmallInteger('active_retention_years')->default(1)->after('security_classification');
            $table->unsignedSmallInteger('inactive_retention_years')->default(2)->after('active_retention_years');
            $table->date('retention_until')->nullable()->after('inactive_retention_years');
            $table->string('final_disposition', 30)->default('musnah')->after('retention_until');
            $table->string('file_checksum', 64)->nullable()->after('mime_type');
            $table->timestamp('checksum_verified_at')->nullable()->after('file_checksum');
        });

        Schema::table('broadcast_programs', function (Blueprint $table) {
            $table->string('classification_code', 40)->nullable()->after('code');
            $table->string('copyright_license', 180)->nullable()->after('studio_location');
            $table->string('security_classification', 30)->default('biasa')->index()->after('qc_status');
            $table->unsignedSmallInteger('active_retention_years')->default(2)->after('security_classification');
            $table->unsignedSmallInteger('inactive_retention_years')->default(3)->after('active_retention_years');
            $table->date('retention_until')->nullable()->after('inactive_retention_years');
            $table->string('final_disposition', 30)->default('permanen')->after('retention_until');
        });

        Schema::table('program_documents', function (Blueprint $table) {
            $table->string('classification_code', 40)->nullable()->after('category');
            $table->string('security_classification', 30)->default('biasa')->index()->after('classification_code');
            $table->unsignedSmallInteger('active_retention_years')->default(2)->after('security_classification');
            $table->unsignedSmallInteger('inactive_retention_years')->default(3)->after('active_retention_years');
            $table->date('retention_until')->nullable()->after('inactive_retention_years');
            $table->string('final_disposition', 30)->default('dinilai_kembali')->after('retention_until');
            $table->string('copyright_license', 180)->nullable()->after('final_disposition');
            $table->string('file_checksum', 64)->nullable()->after('mime_type');
            $table->timestamp('checksum_verified_at')->nullable()->after('file_checksum');
        });

        Schema::create('archive_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('module', 30)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name');
            $table->string('user_role');
            $table->string('action', 60)->index();
            $table->string('target_type', 60)->nullable();
            $table->unsignedBigInteger('target_id')->nullable()->index();
            $table->string('target_label')->nullable();
            $table->string('security_classification', 30)->nullable();
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archive_audit_logs');

        Schema::table('program_documents', function (Blueprint $table) {
            $table->dropColumn([
                'classification_code',
                'security_classification',
                'active_retention_years',
                'inactive_retention_years',
                'retention_until',
                'final_disposition',
                'copyright_license',
                'file_checksum',
                'checksum_verified_at',
            ]);
        });

        Schema::table('broadcast_programs', function (Blueprint $table) {
            $table->dropColumn([
                'classification_code',
                'copyright_license',
                'security_classification',
                'active_retention_years',
                'inactive_retention_years',
                'retention_until',
                'final_disposition',
            ]);
        });

        Schema::table('promo_archives', function (Blueprint $table) {
            $table->dropColumn([
                'classification_code',
                'copyright_license',
                'responsible_person',
                'security_classification',
                'active_retention_years',
                'inactive_retention_years',
                'retention_until',
                'final_disposition',
                'file_checksum',
                'checksum_verified_at',
            ]);
        });

        Schema::table('kmb_archives', function (Blueprint $table) {
            $table->dropColumn([
                'classification_code',
                'resolution',
                'copyright_license',
                'responsible_person',
                'security_classification',
                'active_retention_years',
                'inactive_retention_years',
                'retention_until',
                'final_disposition',
                'file_checksum',
                'checksum_verified_at',
            ]);
        });

        Schema::table('news_archives', function (Blueprint $table) {
            $table->dropColumn([
                'classification_code',
                'resolution',
                'copyright_license',
                'responsible_person',
                'security_classification',
                'active_retention_years',
                'inactive_retention_years',
                'retention_until',
                'final_disposition',
                'file_checksum',
                'checksum_verified_at',
            ]);
        });

        Schema::table('archives', function (Blueprint $table) {
            $table->dropColumn([
                'classification_code',
                'broadcast_date',
                'file_format',
                'resolution',
                'copyright_license',
                'responsible_person',
                'security_classification',
                'active_retention_years',
                'inactive_retention_years',
                'retention_until',
                'final_disposition',
                'file_checksum',
                'checksum_verified_at',
            ]);
        });
    }
};
