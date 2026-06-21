<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataforge_data_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('source_id')->nullable()->index();
            $table->foreignId('mapping_id')->nullable()->index();
            $table->boolean('endpoint_enabled')->default(false)->index();
            $table->boolean('auth_required')->default(true);
            $table->unsignedInteger('rate_limit')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataforge_data_products');
    }
};
