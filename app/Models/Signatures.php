<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Signatures extends Model
{
    protected $fillable = ['document_signer_id'];

    public function documentSigner(): BelongsTo
    {
        return $this->belongsTo(DocumentSigners::class);
    }
}
