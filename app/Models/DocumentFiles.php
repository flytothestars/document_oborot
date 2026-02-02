<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentFiles extends Model
{
    protected $fillable = ['document_id','filename','path'];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Documents::class);
    }
}
