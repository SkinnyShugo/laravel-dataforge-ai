<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataforge_pipeline_runs', function (Blueprint $table) {
            $table->id();
            $table->string('pipeline_name')->index();
            $table->foreignId('source_id')->nullable()->index();
            $table->foreignId('mapping_id')->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->unsignedInteger('rows_read')->default(0);
            $table->unsignedInteger('rows_valid')->default(0);
            $table->unsignedInteger('rows_failed')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataforge_pipeline_runs');
    }
};
