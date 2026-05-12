<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Base extends Model
{

    public $incrementing = false;

    protected $primaryKey = ['base_number', 'start_datetime'];
    protected $table = 'bases';

    protected $fillable = [
        'base_number',
        'start_datetime',
        'end_datetime',
        'base_div',
        'base_name',
        'safety_stock_flg',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];
}
