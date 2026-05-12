<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class VatDiscardAchievements extends Model
{
    public $incrementing = false;

    protected $primaryKey = ['vat_discard_number',];
    protected $table = 'vat_discard_achievements';

    protected $fillable = [
        'vat_discard_number',
        'vat_discard_quantity',
        'item_number',
        'base_number',
        'creator',
        'created_at',
        'updater',
        'updated_at',
    ];
}
