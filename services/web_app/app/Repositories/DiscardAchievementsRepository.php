<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Illuminate\Support\Facades\DB;
use App\Model\DiscardAchievement;

class DiscardAchievementsRepository extends BaseRepository
{
    public function model()
    {
        return DiscardAchievement::class;
    }

    public function getDiscardItems()
    {

        return DB::table('discard_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'discard_achievements.discard_number as discard_number'
            ])
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'discard_achievements.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->get();
    }

    public function getAllDiscardAchievements($itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('discard_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'bases.base_name as base_name',
                'discard_achievements.production_date as production_date',
                'discard_achievements.serial_number as serial_number',
                'discard_achievements.base_number as send_base_number',
                'discard_achievements.discard_reason as discard_reason',
                'discard_achievements.created_at as created_at',
                'discard_achievements.discard_base_number as discard_base_number',
            ])
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'discard_achievements.item_number');
                $join->whereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('bases.base_number', '=', 'discard_achievements.discard_base_number');
                $join->whereNull('bases.end_datetime');
            })
            ->where('discard_achievements.item_number', '=', $itemNumber)
            ->where('discard_achievements.created_at', '>=', $date)
            ->where('discard_achievements.created_at', '<', $dayAfter)
            ->get();
    }

    public function getAllFactoryDiscardLotList($baseNumber, $itemNumber, $year, $month, $day)
    {
        return $this->model
            ->where('discard_base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereDay('created_at', $day)
            ->groupBy([
                'discard_number',
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'discard_base_number',
                'discard_reason'
            ])
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'discard_base_number',
                'discard_reason',
                DB::raw('count(*) as discard_count'),
                DB::raw('max(created_at) as discard_time')
            ])
            ->get();
    }

}
