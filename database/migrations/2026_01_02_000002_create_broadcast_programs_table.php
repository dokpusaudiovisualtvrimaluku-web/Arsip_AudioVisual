<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broadcast_programs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('category')->default('Talkshow');
            $table->string('format_type')->default('Live');
            $table->string('stage')->default('perencanaan');
            $table->string('priority')->default('normal');
            $table->unsignedTinyInteger('progress')->default(10);
            $table->string('producer_name');
            $table->string('editor_name')->nullable();
            $table->string('team_lead_name')->nullable();
            $table->string('studio_location')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->date('target_air_date')->nullable();
            $table->date('production_date')->nullable();
            $table->string('qc_status')->default('menunggu');
            $table->text('qc_notes')->nullable();
            $table->text('concept_notes')->nullable();
            $table->text('crew_notes')->nullable();
            $table->unsignedBigInteger('budget_estimate')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('broadcast_programs');
    }
};
