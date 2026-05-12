<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DiscardOrder extends Model
{
    public $incrementing = false;

    protected $primaryKey = [
        'discard_order_number',
        'production_date',
        'serial_number',
        'base_number',
    ];
    protected $table = 'discard_orders';

    protected $fillable = [
        'discard_order_number',
        'production_date',
        'serial_number',
        'base_number',
        'ordered_at',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];
}
