<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentSigners extends Model
{
    protected $fillable = [
        'document_id',
        'order',
        'fio',
        'email',
        'phone',
        'iin',
        'status_id',
        'ip_address',
        'user_agent',
        'signed_at'
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Documents::class, 'document_id', 'id');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(Signatures::class);
    }

    public function status()
    {
        return $this->belongsTo(SignerStatus::class);
    }
}
