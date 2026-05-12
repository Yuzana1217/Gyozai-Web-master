<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrder extends Model
{

    public $incrementing = false;

    protected $primaryKey = [
        'delivery_order_number',
        'production_date',
        'serial_number',
        'send_base_number',
    ];
    protected $table = 'delivery_orders';

    protected $fillable = [
        'delivery_order_number',
        'production_date',
        'serial_number',
        'send_base_number',
        'order_quantity',
        'receive_base_number',
        'ordered_at',
        'read_at',
        'send_completed_at',
        'receive_completed_at',
        'canceled_at',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];

}
