<?php

namespace Skinny\DataForgeAI\Training;

use Illuminate\Database\Eloquent\Model;

class FeedbackEvent extends Model
{
    protected $table = 'dataforge_feedback_events';

    protected $guarded = [];

    protected $casts = [
        'payload' => 'array',
    ];
}
