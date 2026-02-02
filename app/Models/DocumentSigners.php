<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentSigners extends Model
{
    protected $fillable = ['document_id','status','signed_at'];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Documents::class);
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(Signatures::class);
    }
}
