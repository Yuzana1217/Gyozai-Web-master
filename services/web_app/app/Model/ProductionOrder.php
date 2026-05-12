<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ProductionOrder extends Model
{

    public $incrementing = false;

    protected $primaryKey = ['production_order_number'];
    protected $table = 'production_orders';

    protected $fillable = [
        'production_order_number',
        'base_number',
        'item_number',
        'order_quantity',
        'ordered_at',
        'read_at',
        'completed_at',
        'canceled_at',
        'creator',
        'created_at',
        'updater',
        'updated_at'
    ];

}
