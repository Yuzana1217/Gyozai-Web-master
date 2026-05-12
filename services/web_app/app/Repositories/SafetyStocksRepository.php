<?php

namespace App\Repositories;

use App\Model\SafetyStock;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class SafetyStocksRepository extends BaseRepository
{

    public function model()
    {
        return SafetyStock::class;
    }

    public function getOldSafetyStock($itemNumber, $baseNumber)
    {
        return DB::table('safety_stocks')
            ->where('item_number', '=', $itemNumber)
            ->where('base_number', '=', $baseNumber)
            ->whereNull('end_datetime')
            ->orderByDesc('start_datetime')
            ->first();
    }

    public function updateOldSafetyStock($itemNumber, $baseNumber, $now)
    {
        return DB::table('safety_stocks')
            ->where('item_number', '=', $itemNumber)
            ->where('base_number', '=', $baseNumber)
            ->whereNull('end_datetime')
            ->update([
                'end_datetime' => $now,
                'updater' => '00',
                'updated_at' => $now
            ]);
    }

}
