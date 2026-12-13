<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_visits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->text('address');
            $table->dateTime('scheduled_at')->index();
            $table->text('reason')->nullable();
            $table->text('instructions')->nullable();
            $table->string('status')->default('Programmée')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'status']);
            $table->index(['facility_id', 'patient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_visits');
    }
};
