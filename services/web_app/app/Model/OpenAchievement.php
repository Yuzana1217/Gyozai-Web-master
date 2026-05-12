<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class OpenAchievement extends Model
{

    public $incrementing = false;

    protected $primaryKey = [
        'open_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number',
    ];
    protected $table = 'open_achievements';

    protected $fillable = [
        'open_number',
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
