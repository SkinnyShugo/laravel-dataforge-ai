<?php

namespace Skinny\DataForgeAI\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Skinny\DataForgeAI\DataForgeManager;

class RunExtractionJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public string $source, public array $schema, public string $provider = 'huggingface-agent', public array $policy = [])
    {
        $this->onQueue('dataforge-ai');
    }

    public function handle(DataForgeManager $manager): array
    {
        return filter_var($this->source, FILTER_VALIDATE_URL)
            ? $manager->extract()->fromUrl($this->source)->schema($this->schema)->using($this->provider)->withPolicy($this->policy)->run()
            : $manager->extract()->fromText($this->source)->schema($this->schema)->using($this->provider)->run();
    }
}
