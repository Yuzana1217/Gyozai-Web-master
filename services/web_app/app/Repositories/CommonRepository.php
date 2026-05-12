<?php

namespace App\Repositories;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CommonRepository
{

    public function getFactoryImportedItemRotList($factoryNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('production_achievements')
            ->where('base_number', '=', $factoryNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('production_date', '>', $timePoint)
            ->groupBy([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
            ])
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                DB::raw('count(*) as quantity'),
                DB::raw('max(created_at) as stocked_time')
            ])
            ->get();
    }

    public function getFactorySentItemRotList($factoryNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('send_achievements')
            ->where('send_base_number', '=', $factoryNumber)
            ->where('item_number', '=', $itemNumber)
            ->whereNull('canceled_at')
            ->where('production_date', '>', $timePoint)
            ->groupBy([
                'production_date',
                'serial_number',
                'send_base_number',
                'item_number',
            ])
            ->select([
                'production_date',
                'serial_number',
                'send_base_number as base_number',
                'item_number',
                DB::raw('count(*) as quantity'),
            ])
            ->get();
    }

    public function getFactoryDiscardedItemRotList($factoryNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('discard_achievements')
            ->where('base_number', '=', $factoryNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('discard_base_number', '=', $factoryNumber)
            ->where('production_date', '>', $timePoint)
            ->groupBy([
                'production_date',
                'serial_number',
                'base_number',
                'item_number'
            ])
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                DB::raw('count(*) as quantity'),
            ])
            ->get();
    }

    public function getShopReceivedItemList($shopNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('receive_achievements')
            ->where('creator', '=', $shopNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('production_date', '>', $timePoint)
            ->select([
                'production_date',
                'serial_number',
                'send_base_number as base_number',
                'item_number',
                'sequential_number',
            ])
            ->get();
    }

    public function getShopMovedInItemList($shopNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('move_achievements')
            ->where('to_base_number', '=', $shopNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('production_date', '>', $timePoint)
            ->whereIn('move_number', static function($query) use ($shopNumber, $itemNumber, $timePoint) {
                $query->select(DB::raw('max(move_number) as move_number'))
                    ->from('move_achievements')
                    ->where(static function($subQuery) use ($shopNumber) {
                        $subQuery->where('from_base_number', '=', $shopNumber);
                        $subQuery->orWhere('to_base_number', '=', $shopNumber);
                    })
                    ->where('item_number', '=', $itemNumber)
                    ->where('production_date', '>', $timePoint)
                    ->groupBy([
                        'production_date',
                        'serial_number',
                        'base_number',
                        'item_number',
                        'sequential_number',
                    ])
                    ->get();
            })
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ])
            ->get();
    }

    public function getShopMovedOutItemList($shopNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('move_achievements')
            ->where('from_base_number', '=', $shopNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('production_date', '>', $timePoint)
            ->whereIn('move_number', static function($query) use ($shopNumber, $itemNumber, $timePoint) {
                $query->select(DB::raw('max(move_number) as move_number'))
                    ->from('move_achievements')
                    ->where(static function($subQuery) use ($shopNumber) {
                        $subQuery->where('from_base_number', '=', $shopNumber);
                        $subQuery->orWhere('to_base_number', '=', $shopNumber);
                    })
                    ->where('item_number', '=', $itemNumber)
                    ->where('production_date', '>', $timePoint)
                    ->groupBy([
                        'production_date',
                        'serial_number',
                        'base_number',
                        'item_number',
                        'sequential_number',
                    ])
                    ->get();
            })
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ])
            ->get();
    }

    public function getShopOpenItemList($shopNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('open_achievements')
            ->where('creator', '=', $shopNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('production_date', '>', $timePoint)
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ])
            ->get();
    }

    public function getShopDiscardItemList($shopNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        return DB::table('discard_achievements')
            ->where('discard_base_number', '=', $shopNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('production_date', '>', $timePoint)
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ])
            ->get();
    }

    public function getReceiveCompletedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber)
    {
        return DB::table('delivery_orders')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('send_base_number', '=', $baseNumber)
            ->whereNull('canceled_at')
            ->select([
                'receive_completed_at'
            ])
            ->first();
    }

    public function getDiscardOrderByInformation($productionDate, $serialNumber, $baseNumber)
    {
        return DB::table('discard_orders')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->select([
                'discard_order_number'
            ])
            ->first();
    }

    public function getStockedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber)
    {
        return DB::table('production_achievements')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->orderByDesc('created_at')
            ->select([
                'created_at as stocked_time'
            ])
            ->first();
    }

    public function countStockedItem($productionDate, $serialNumber, $baseNumber, $itemNumber, $sequentialNumber)
    {
        return DB::table('production_achievements')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('sequential_number', '=', $sequentialNumber)
            ->count();
    }

    public function countSentItem($productionDate, $serialNumber, $baseNumber, $itemNumber, $sequentialNumber)
    {
        return DB::table('send_achievements')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('send_base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('sequential_number', '=', $sequentialNumber)
            ->count();
    }

    public function countDiscardedItem($productionDate, $serialNumber, $baseNumber, $itemNumber, $sequentialNumber)
    {
        return DB::table('discard_achievements')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('sequential_number', '=', $sequentialNumber)
            ->count();
    }

    public function getAllAvailableRotList()
    {
        return DB::table('production_achievements')->groupBy([
            'production_date',
            'serial_number',
            'base_number',
            'item_number'
        ])->select([
            'production_date',
            'serial_number',
            'base_number',
            'item_number',
            DB::raw('max(created_at) as stocked_time')
        ])->get();
    }

}
