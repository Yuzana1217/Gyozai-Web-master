<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SendAchievement extends Model
{

    public $incrementing = false;

    protected $primaryKey = [
        'delivery_order_number',
        'production_date',
        'serial_number',
        'send_base_number',
        'item_number',
        'sequential_number',
    ];
    protected $table = 'send_achievements';

    protected $fillable = [
        'delivery_order_number',
        'production_date',
        'serial_number',
        'send_base_number',
        'item_number',
        'sequential_number',
        'canceled_at',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];

}
