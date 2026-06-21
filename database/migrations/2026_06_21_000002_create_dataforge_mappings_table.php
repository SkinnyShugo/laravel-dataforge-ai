<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataforge_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->nullable()->index();
            $table->string('name')->index();
            $table->string('target_type')->default('schema');
            $table->json('target_schema')->nullable();
            $table->json('mapping_rules')->nullable();
            $table->string('ai_provider')->nullable();
            $table->decimal('confidence_score', 5, 4)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataforge_mappings');
    }
};
