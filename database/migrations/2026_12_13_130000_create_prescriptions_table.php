<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('prescriber_id')->constrained('users')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->text('diagnosis')->nullable();
            $table->string('status')->default('Validée')->index();
            $table->dateTime('prescribed_at')->nullable()->index();
            $table->dateTime('validated_at')->nullable()->index();
            $table->dateTime('ready_at')->nullable()->index();
            $table->dateTime('delivered_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'patient_id']);
            $table->index(['facility_id', 'prescriber_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
