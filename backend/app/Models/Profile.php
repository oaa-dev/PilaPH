<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'lastname',
        'firstname',
        'middlename',
        'address',
        'birthday'
    ];

    protected function casts()
    {
        return [
            'birthday' => 'date'
        ];
    }
}
