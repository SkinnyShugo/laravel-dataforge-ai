<?php

namespace Skinny\DataForgeAI\Models;

use Illuminate\Database\Eloquent\Model;

class DataMapping extends Model
{
    protected $table = 'dataforge_mappings';

    protected $guarded = [];

    protected $casts = [
        'target_schema' => 'array',
        'mapping_rules' => 'array',
        'approved_at' => 'datetime',
        'confidence_score' => 'float',
    ];
}
