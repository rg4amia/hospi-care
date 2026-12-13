<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_batches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('medication_id')->constrained()->cascadeOnDelete()->index();
            $table->string('batch_number');
            $table->string('supplier_name')->nullable();
            $table->unsignedInteger('quantity_received');
            $table->unsignedInteger('quantity_remaining');
            $table->date('expires_at')->nullable()->index();
            $table->date('received_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['facility_id', 'medication_id', 'batch_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_batches');
    }
};
