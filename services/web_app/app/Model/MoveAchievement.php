<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MoveAchievement extends Model
{
    public $incrementing = false;

    protected $primaryKey = [
        'move_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number'
    ];

    protected $table = 'move_achievements';

    protected $fillable = [
        'move_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number',
        'from_base_number',
        'to_base_number',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];

}
