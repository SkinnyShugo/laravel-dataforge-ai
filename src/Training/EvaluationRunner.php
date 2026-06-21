<?php

namespace Skinny\DataForgeAI\Training;

class EvaluationRunner
{
    public function record(ModelVersion $version, string $taskType, array $metrics): Evaluation
    {
        return Evaluation::query()->create([
            'model_version_id' => $version->id,
            'task_type' => $taskType,
            'accuracy' => $metrics['accuracy'] ?? null,
            'precision' => $metrics['precision'] ?? null,
            'recall' => $metrics['recall'] ?? null,
            'f1_score' => $metrics['f1_score'] ?? null,
            'json_validity_rate' => $metrics['json_validity_rate'] ?? null,
            'schema_match_rate' => $metrics['schema_match_rate'] ?? null,
        ]);
    }
}
