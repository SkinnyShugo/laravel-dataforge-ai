<?php

namespace Skinny\DataForgeAI\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Skinny\DataForgeAI\DataForgeManager;

class McpCallController extends Controller
{
    public function __invoke(Request $request, DataForgeManager $manager): JsonResponse
    {
        abort_unless(config('dataforge-ai.mcp.enabled'), 404);

        $validated = $request->validate([
            'name' => ['required', 'string'],
            'arguments' => ['array'],
        ]);

        return response()->json(
            $manager->mcp()
                ->tool($validated['name'])
                ->call($validated['arguments'] ?? [])
        );
    }
}
