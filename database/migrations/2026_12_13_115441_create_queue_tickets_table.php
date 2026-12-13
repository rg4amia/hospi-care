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
        Schema::create('queue_tickets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('issued_by_id')->constrained('users')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->string('service');
            $table->dateTime('arrived_at')->index();
            $table->unsignedInteger('waiting_minutes')->default(0);
            $table->string('status')->default('En attente')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'service', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_tickets');
    }
};
