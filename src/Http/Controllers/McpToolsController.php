<?php

namespace Skinny\DataForgeAI\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Skinny\DataForgeAI\MCP\McpServer;

class McpToolsController extends Controller
{
    public function __invoke(McpServer $server): JsonResponse
    {
        abort_unless(config('dataforge-ai.mcp.enabled'), 404);

        return response()->json([
            'tools' => $server->listTools(),
        ]);
    }
}
