<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $table->string('medication');
            $table->string('dosage')->nullable();
            $table->text('instructions')->nullable();
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->index(['prescription_id', 'medication']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
