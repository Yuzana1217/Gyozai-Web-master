<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ProductionAchievement extends Model
{

    public $incrementing = false;

    protected $primaryKey = [
        'production_order_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number',
    ];
    protected $table = 'production_achievements';

    protected $fillable = [
        'production_order_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];

}
