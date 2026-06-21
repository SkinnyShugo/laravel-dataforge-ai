<?php

namespace Skinny\DataForgeAI\Training;

use Illuminate\Support\Facades\File;

class TrainingDatasetBuilder
{
    protected ?string $task = null;

    public function fromApprovedExamples(): static
    {
        return $this;
    }

    public function task(string $task): static
    {
        $this->task = $task;

        return $this;
    }

    public function exportJsonl(?string $task = null, ?string $path = null): int
    {
        $task ??= $this->task ?? 'mapping';
        $path ??= config('dataforge-ai.training.dataset_path');
        File::ensureDirectoryExists(dirname($path));

        $handle = fopen($path, 'wb');
        $count = 0;

        TrainingExample::query()
            ->where('task_type', $task)
            ->whereNotNull('approved_at')
            ->orderBy('id')
            ->each(function (TrainingExample $example) use ($handle, &$count) {
                fwrite($handle, json_encode([
                    'input' => $example->input_payload,
                    'output' => $example->corrected_output ?: $example->ai_output,
                    'quality_score' => $example->quality_score,
                ], JSON_UNESCAPED_SLASHES)."\n");
                $count++;
            });

        fclose($handle);

        return $count;
    }
}
