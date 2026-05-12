<?php

namespace App\Repositories;

use App\Model\Item;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class ItemsRepository extends BaseRepository
{

    public function model()
    {
        return Item::class;
    }

    public function getListAll($columns = ['*'])
    {
        return $this->model
            ->whereNull('end_datetime')
            ->whereIn('start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('items')
                    ->whereNull('end_datetime')
                    ->groupBy('item_number')
                    ->get();
            })
            ->select($columns)
            ->orderBy('item_number', 'asc')
            ->get();
    }

    // TODO REMOVE
    public function getAllItems()
    {
        return DB::table('items')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'items.start_datetime as start_datetime',
                'items.freshness_days as freshness_days',
                'items.weight as weight',
                'items.package_per_lot as package_per_lot',
                'production_achievements.production_order_number as production_order_number',
                'production_achievements.sequential_number as sequential_number',
            ])
            ->leftJoin('production_achievements', 'items.item_number', '=', 'production_achievements.item_number')
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'production_achievements.base_number')
                    ->on('open_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number')
                    ->on('discard_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->whereNull('items.end_datetime')
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->orderByDesc('items.item_number')
            ->get();
    }

    public function getItemInfo($itemNumber)
    {
        return DB::table('items')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'items.freshness_days as freshness_days',
                'items.package_per_lot as package_per_lot',
                'items.weight as weight',
            ])
            ->where('items.item_number', '=', $itemNumber)
            ->whereNull('items.end_datetime')
            ->orderByDesc('start_datetime')
            ->first();
    }

    public function updateOldItem($itemNumber, $now) {

        return $this->model
            ->where('item_number', '=', $itemNumber)
            ->whereNull('end_datetime')
            ->update([
                'end_datetime' => $now,
                'updater' => '00',
                'updated_at' => $now
            ]);
    }

    public function getItem($itemNumber)
    {
        return $this->model
            ->where('item_number', '=', $itemNumber)
            ->whereNull('end_datetime')
            ->orderBy('start_datetime', 'DESC')
            ->first();
    }

    public function getNotAvailableNumber()
    {
        return $this->model
            ->whereNull('end_datetime')
            ->pluck('item_number')
            ->toArray();
    }

}
