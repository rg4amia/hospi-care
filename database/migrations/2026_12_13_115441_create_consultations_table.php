<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->unique();
            $table->string('reason');
            $table->text('vital_signs')->nullable();
            $table->text('diagnosis')->nullable();
            $table->string('status')->default('En cours')->index();
            $table->dateTime('consulted_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'patient_id']);
            $table->index(['facility_id', 'doctor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
