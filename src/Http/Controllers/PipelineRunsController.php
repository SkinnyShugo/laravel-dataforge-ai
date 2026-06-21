<?php

namespace Skinny\DataForgeAI\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Skinny\DataForgeAI\Models\DataPipelineRun;

class PipelineRunsController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => DataPipelineRun::query()->latest()->paginate((int) request('per_page', 50)),
        ]);
    }
}
