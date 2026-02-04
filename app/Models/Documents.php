<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Documents extends Model
{
    protected $fillable = [
        'title',
        'uid',
        'organization_id',
        'status_id',
        'initiator',
        'expires_at',
        'description',
        'meta'
    ];

    protected static function booted()
    {
        static::creating(function ($document) {
            $document->uuid = (string) Str::uuid();
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organizations::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(DocumentFiles::class);
    }

    public function signers(): HasMany
    {
        return $this->hasMany(DocumentSigners::class);
    }

    public function status()
    {
        return $this->belongsTo(DocumentStatus::class);
    }

}
