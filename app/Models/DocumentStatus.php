<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentStatus extends Model
{
    protected $fillable = ['name', 'slug',  'description'];

    public function documents()
    {
        return $this->hasMany(Documents::class, 'status_id');
    }
}
