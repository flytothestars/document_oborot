<?php

namespace App\Models\Moodle;

use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    protected $connection = 'moodle';
    protected $table = 'portal_login_token';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'mdluser',
        'token',
        'start_date',
        'end_date',
        'status',
        'start_timestamp',
        'sesskey',
    ];

    public function user()
    {
        return $this->belongsTo(PortalPersons::class, 'mdluser', 'id');
    }

}
