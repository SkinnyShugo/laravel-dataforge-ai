<?php

namespace Skinny\DataForgeAI\Models;

use Illuminate\Database\Eloquent\Model;

class DataProduct extends Model
{
    protected $table = 'dataforge_data_products';

    protected $guarded = [];

    protected $casts = [
        'endpoint_enabled' => 'boolean',
        'auth_required' => 'boolean',
        'metadata' => 'array',
    ];
}
