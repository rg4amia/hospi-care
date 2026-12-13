<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('medication_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('stock_batch_id')->nullable()->constrained('stock_batches')->nullOnDelete()->index();
            $table->foreignId('prescription_id')->nullable()->constrained()->nullOnDelete()->index();
            $table->string('type');
            $table->integer('quantity');
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->index(['facility_id', 'medication_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
