<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('service');
            $table->string('room')->nullable()->index();
            $table->string('status')->default('En attente')->index();
            $table->dateTime('admitted_at')->nullable()->index();
            $table->dateTime('discharged_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'patient_id']);
            $table->index(['facility_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
