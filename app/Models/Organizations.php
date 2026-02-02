<?php

namespace App\Models;

use Orchid\Screen\AsSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organizations extends Model
{
    use AsSource, SoftDeletes;

    protected $fillable = ['name', 'representative_fio', 'phone', 'email'];

    public function documents(): HasMany
    {
        return $this->hasMany(Documents::class);
    }
}
