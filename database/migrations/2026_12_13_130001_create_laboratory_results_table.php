<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratory_results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('laboratory_request_id')->constrained('laboratory_requests')->cascadeOnDelete();
            $table->foreignId('recorded_by_id')->constrained('users')->cascadeOnDelete();
            $table->text('result_text')->nullable();
            $table->text('interpretation')->nullable();
            $table->string('status')->default('En cours')->index();
            $table->dateTime('recorded_at')->nullable()->index();
            $table->dateTime('validated_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['facility_id', 'laboratory_request_id']);
            $table->unique(['laboratory_request_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratory_results');
    }
};
