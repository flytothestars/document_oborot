<?php

namespace App\Models\Moodle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PortalPersons extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $connection = 'moodle';
    protected $table = 'portal_persons';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'barcode',
        'lastname',
        'firstname',
        'middlename',
        'sortname',
        'status',
    ];

    public function token()
    {
        return $this->hasOne(Token::class, 'mdluser', 'id');
    }

}
