<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Documents extends Model
{
    protected $fillable = ['title','organization_id'];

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

}
