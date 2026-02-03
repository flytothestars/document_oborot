<?php

namespace App\Models;

use Orchid\Screen\AsSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organizations extends Model
{
    use AsSource, SoftDeletes;

    protected $fillable = ['name', 'representative_fio', 'phone', 'email'];

    public function documents(): HasMany
    {
        return $this->hasMany(Documents::class);
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(OrganizationApiToken::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'organization_id');
    }
}
