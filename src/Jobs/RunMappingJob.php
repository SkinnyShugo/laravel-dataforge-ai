<?php

namespace Skinny\DataForgeAI\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Skinny\DataForgeAI\DataForgeManager;

class RunMappingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public array $preview, public array $schema, public string $provider = 'huggingface-local')
    {
        $this->onQueue('dataforge-ai');
    }

    public function handle(DataForgeManager $manager): array
    {
        return $manager->mapper()->from($this->preview)->toSchema($this->schema)->using($this->provider)->suggest();
    }
}
