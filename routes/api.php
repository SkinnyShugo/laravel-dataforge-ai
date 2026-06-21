<?php

use Illuminate\Support\Facades\Route;
use Skinny\DataForgeAI\Http\Controllers\DataProductRecordsController;
use Skinny\DataForgeAI\Http\Controllers\McpCallController;
use Skinny\DataForgeAI\Http\Controllers\McpToolsController;
use Skinny\DataForgeAI\Http\Controllers\PipelineRunsController;

Route::middleware(config('dataforge-ai.routes.middleware', ['api']))
    ->prefix(config('dataforge-ai.routes.prefix', 'dataforge'))
    ->group(function () {
        Route::get('/products/{slug}/records', DataProductRecordsController::class);
        Route::get('/pipelines/runs', [PipelineRunsController::class, 'index']);
        Route::get('/mcp/tools', McpToolsController::class);
        Route::post('/mcp/call', McpCallController::class);
    });
