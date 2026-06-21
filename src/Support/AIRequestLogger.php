<?php

namespace Skinny\DataForgeAI\Support;

use Illuminate\Support\Facades\Schema;
use Skinny\DataForgeAI\Models\AIRequestLog;

class AIRequestLogger
{
    public function log(string $provider, string $purpose, array $messages, array $response = [], ?string $model = null): void
    {
        if (! config('dataforge-ai.security.log_ai_requests')) {
            return;
        }

        try {
            if (! Schema::hasTable('dataforge_ai_request_logs')) {
                return;
            }

            AIRequestLog::query()->create([
                'provider' => $provider,
                'model' => $model,
                'purpose' => $purpose,
                'input_hash' => hash('sha256', json_encode($messages)),
                'input_tokens' => data_get($response, 'usage.input_tokens'),
                'output_tokens' => data_get($response, 'usage.output_tokens'),
                'response_status' => data_get($response, 'raw.status', 'completed'),
            ]);
        } catch (\Throwable) {
            // Logging should never break the user's import flow.
        }
    }
}
