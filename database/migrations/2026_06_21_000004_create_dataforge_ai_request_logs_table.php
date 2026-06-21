<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataforge_ai_request_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->index();
            $table->string('model')->nullable();
            $table->string('purpose')->index();
            $table->string('input_hash')->index();
            $table->unsignedInteger('input_tokens')->nullable();
            $table->unsignedInteger('output_tokens')->nullable();
            $table->decimal('cost_estimate', 12, 6)->nullable();
            $table->string('response_status')->default('completed');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataforge_ai_request_logs');
    }
};
