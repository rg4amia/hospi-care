<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratory_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requested_by_id')->constrained('users')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->string('exam_type');
            $table->string('priority')->default('Normale')->index();
            $table->string('status')->default('En cours')->index();
            $table->text('notes')->nullable();
            $table->dateTime('requested_at')->nullable()->index();
            $table->dateTime('validated_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'patient_id']);
            $table->index(['facility_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratory_requests');
    }
};
