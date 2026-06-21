<?php

namespace Skinny\DataForgeAI\Tests\Unit;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\DataForgeManager;
use Skinny\DataForgeAI\Tests\TestCase;

class HuggingFaceProviderTest extends TestCase
{
    public function test_it_calls_hugging_face_http_runtime_for_mapping(): void
    {
        config()->set('dataforge-ai.providers.huggingface-local.mode', 'http');
        config()->set('dataforge-ai.providers.huggingface-local.python.server_url', 'http://127.0.0.1:8765');

        Http::fake([
            '127.0.0.1:8765/map' => Http::response([
                'status' => 'success',
                'data' => [
                    'mappings' => [],
                    'unmapped_columns' => [],
                    'missing_required_fields' => [],
                ],
            ]),
        ]);

        $response = app(DataForgeManager::class)
            ->provider('huggingface-local')
            ->structured([
                ['role' => 'user', 'content' => 'Client Name'],
            ], ['name' => 'required|string']);

        $this->assertSame([], $response['data']['mappings']);
    }
}
