<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teleconsultations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->unsignedSmallInteger('duration_minutes');
            $table->string('channel', 50);
            $table->string('meeting_url')->nullable();
            $table->string('reason')->nullable();
            $table->string('status', 50);
            $table->timestamps();

            $table->index(['facility_id', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teleconsultations');
    }
};
