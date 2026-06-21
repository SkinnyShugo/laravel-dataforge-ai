<?php

namespace Skinny\DataForgeAI\Models;

use Illuminate\Database\Eloquent\Model;

class DataPipelineRun extends Model
{
    protected $table = 'dataforge_pipeline_runs';

    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
