<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentFiles extends Model
{
    protected $fillable = [
        'document_id',
        'title',
        'file_path',
        'file_name',
        'file_size',
        'file_hash',
        'mime_type'
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Documents::class, 'document_id', 'id');
    }

}
