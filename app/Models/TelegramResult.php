<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramResult extends Model
{
    protected $fillable = [
        'query',
        'title',
        'description',
        'link',
        'source',
        'quality',
        'language',
        'telegram_message_id',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}
