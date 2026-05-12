<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{

    public $incrementing = false;

    protected $primaryKey = ['base_number', 'start_datetime'];
    protected $table = 'users';

}
