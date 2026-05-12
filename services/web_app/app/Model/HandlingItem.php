<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class HandlingItem extends Model
{

    public $incrementing = false;

    protected $primaryKey = ['base_number', 'item_number'];
    protected $table = 'handling_items';

    protected $fillable = [
        'base_number',
        'item_number',
        'delete_flg',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];

}
