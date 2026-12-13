<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insurances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('provider_name');
            $table->string('policy_number')->unique();
            $table->decimal('coverage_rate', 5, 2);
            $table->decimal('estimated_amount', 12, 2)->nullable();
            $table->string('status')->default('En attente')->index();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'status']);
            $table->index(['facility_id', 'patient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurances');
    }
};
