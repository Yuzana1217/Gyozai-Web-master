<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{

    public $incrementing = false;

    protected $primaryKey = ['item_number', 'start_datetime'];
    protected $table = 'items';

    protected $fillable = [
        'item_number',
        'start_datetime',
        'end_datetime',
        'item_name',
        'freshness_days',
        'weight',
        'package_per_lot',
        'parent_item_number',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];

}
