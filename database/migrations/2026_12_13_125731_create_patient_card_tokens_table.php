<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_card_tokens', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->dateTime('revoked_at')->nullable()->index();
            $table->dateTime('expires_at')->nullable()->index();
            $table->timestamps();

            $table->index(['facility_id', 'patient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_card_tokens');
    }
};
