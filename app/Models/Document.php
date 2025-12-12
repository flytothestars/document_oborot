<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Document extends Model
{
    protected $fillable = [
        'type',
        'user_id',
        'url',
        'uuid',
    ];

    protected static function booted()
    {
        static::creating(function ($document) {
            $document->uuid = (string) Str::uuid();
        });
    }
}
