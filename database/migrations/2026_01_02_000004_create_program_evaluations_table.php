<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broadcast_program_id')->constrained('broadcast_programs')->cascadeOnDelete();
            $table->date('evaluated_at');
            $table->string('evaluator_name');
            $table->unsignedTinyInteger('content_score')->default(85);
            $table->unsignedTinyInteger('technical_score')->default(85);
            $table->unsignedInteger('audience_reach')->default(0);
            $table->decimal('rating_share', 4, 2)->default(0);
            $table->text('summary');
            $table->text('recommendation')->nullable();
            $table->string('status')->default('selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_evaluations');
    }
};
