<?php

namespace Skinny\DataForgeAI\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunEvaluationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public string $model, public string $dataset)
    {
        $this->onQueue('dataforge-ai');
    }

    public function handle(): array
    {
        return [
            'model' => $this->model,
            'dataset' => $this->dataset,
            'status' => 'dispatch dataforge-ai:model:evaluate for long-running evaluation',
        ];
    }
}
