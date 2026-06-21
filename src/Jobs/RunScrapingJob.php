<?php

namespace Skinny\DataForgeAI\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Skinny\DataForgeAI\DataForgeManager;

class RunScrapingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public string $url, public array $policy = [])
    {
        $this->onQueue('dataforge-ai');
    }

    public function handle(DataForgeManager $manager): array
    {
        return $manager->scrape($this->url)->withPolicy($this->policy)->run();
    }
}
