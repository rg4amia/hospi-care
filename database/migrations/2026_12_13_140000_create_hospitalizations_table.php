<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitalizations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete()->index();
            $table->string('service')->index();
            $table->string('status')->default('En cours')->index();
            $table->dateTime('admitted_at')->nullable()->index();
            $table->dateTime('discharged_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'patient_id']);
            $table->index(['facility_id', 'doctor_id']);
            $table->index(['facility_id', 'service']);
            $table->index(['facility_id', 'status']);
            $table->index(['facility_id', 'admitted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitalizations');
    }
};
