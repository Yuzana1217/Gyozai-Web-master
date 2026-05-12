<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SafetyStock extends Model
{
    public $incrementing = false;

    protected $primaryKey = ['item_number', 'base_number', 'start_datetime'];
    protected $table = 'safety_stocks';

    protected $fillable = [
        'item_number',
        'base_number',
        'start_datetime',
        'end_datetime',
        'safety_stock_count',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];
}
