<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broadcast_program_id')->constrained('broadcast_programs')->cascadeOnDelete();
            $table->date('air_date');
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->string('channel')->default('TVRI Maluku HD');
            $table->string('slot_type')->default('Prime Time');
            $table->string('operator_name');
            $table->string('status')->default('terjadwal');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_schedules');
    }
};
