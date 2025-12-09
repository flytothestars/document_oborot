<?php

namespace App\Models\Moodle;

use Illuminate\Database\Eloquent\Model;

class MdlUser extends Model
{
    protected $connection = 'moodle';
    protected $table = 'mdl_user';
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
}
