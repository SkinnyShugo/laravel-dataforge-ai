<?php

namespace Skinny\DataForgeAI\Training;

use Illuminate\Database\Eloquent\Model;

class TrainingExample extends Model
{
    protected $table = 'dataforge_training_examples';

    protected $guarded = [];

    protected $casts = [
        'input_payload' => 'array',
        'ai_output' => 'array',
        'corrected_output' => 'array',
        'approved_at' => 'datetime',
        'quality_score' => 'float',
    ];
}
