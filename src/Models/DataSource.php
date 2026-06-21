<?php

namespace Skinny\DataForgeAI\Models;

use Illuminate\Database\Eloquent\Model;

class DataSource extends Model
{
    protected $table = 'dataforge_sources';

    protected $guarded = [];

    protected $casts = [
        'connection_config' => 'encrypted:array',
    ];
}
