<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiPersonaUnlockPayment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'meta' => 'array',
        'paid_at' => 'datetime',
    ];
}
