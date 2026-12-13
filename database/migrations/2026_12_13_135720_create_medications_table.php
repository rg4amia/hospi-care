<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->string('name');
            $table->string('code')->nullable()->index();
            $table->string('unit')->nullable();
            $table->string('strength')->nullable();
            $table->unsignedInteger('reorder_level')->default(0);
            $table->timestamps();

            $table->unique(['facility_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medications');
    }
};
