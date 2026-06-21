<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataforge_training_examples', function (Blueprint $table) {
            $table->id();
            $table->string('task_type')->index();
            $table->json('input_payload');
            $table->json('ai_output')->nullable();
            $table->json('corrected_output')->nullable();
            $table->foreignId('approved_by')->nullable()->index();
            $table->timestamp('approved_at')->nullable()->index();
            $table->decimal('quality_score', 5, 4)->nullable();
            $table->timestamps();
        });

        Schema::create('dataforge_model_versions', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->index();
            $table->string('base_model')->nullable();
            $table->string('model_path');
            $table->string('version')->index();
            $table->string('status')->default('draft')->index();
            $table->json('metrics')->nullable();
            $table->timestamps();
        });

        Schema::create('dataforge_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('model_version_id')->index();
            $table->string('task_type')->index();
            $table->decimal('accuracy', 6, 5)->nullable();
            $table->decimal('precision', 6, 5)->nullable();
            $table->decimal('recall', 6, 5)->nullable();
            $table->decimal('f1_score', 6, 5)->nullable();
            $table->decimal('json_validity_rate', 6, 5)->nullable();
            $table->decimal('schema_match_rate', 6, 5)->nullable();
            $table->timestamps();
        });

        Schema::create('dataforge_feedback_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type')->index();
            $table->json('payload')->nullable();
            $table->foreignId('created_by')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataforge_feedback_events');
        Schema::dropIfExists('dataforge_evaluations');
        Schema::dropIfExists('dataforge_model_versions');
        Schema::dropIfExists('dataforge_training_examples');
    }
};
