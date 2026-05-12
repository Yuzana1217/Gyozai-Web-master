<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DiscardAchievement extends Model
{
    public $incrementing = false;

    protected $primaryKey = [
        'discard_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number',
    ];
    protected $table = 'discard_achievements';

    protected $fillable = [
        'discard_number',
        'production_date',
        'serial_number',
        'base_number',
        'item_number',
        'sequential_number',
        'discard_base_number',
        'discard_reason',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];
}
