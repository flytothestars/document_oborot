<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SignerStatus extends Model
{
    protected $fillable = ['name', 'slug'];

    public function signer()
    {
        return $this->hasMany(DocumentSigners::class, 'status_id');
    }
}
