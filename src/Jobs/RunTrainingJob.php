<?php

namespace Skinny\DataForgeAI\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunTrainingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public string $dataset, public string $output)
    {
        $this->onQueue('dataforge-ai');
    }

    public function handle(): array
    {
        return [
            'dataset' => $this->dataset,
            'output' => $this->output,
            'status' => 'dispatch dataforge-ai:model:train for long-running training',
        ];
    }
}
