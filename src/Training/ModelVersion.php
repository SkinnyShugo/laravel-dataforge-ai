<?php

namespace Skinny\DataForgeAI\Training;

use Illuminate\Database\Eloquent\Model;

class ModelVersion extends Model
{
    protected $table = 'dataforge_model_versions';

    protected $guarded = [];

    protected $casts = [
        'metrics' => 'array',
    ];
}
