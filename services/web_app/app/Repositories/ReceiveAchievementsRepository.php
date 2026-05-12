<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use App\Model\ReceiveAchievement;
use Illuminate\Support\Facades\DB;

class ReceiveAchievementsRepository extends BaseRepository
{

    public function model()
    {
        return ReceiveAchievement::class;
    }

    public function getShopStocks($baseNumber, $itemNumber)
    {
        return DB::table('receive_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'items.freshness_days as freshness_days',
                'bases.base_number as base_number',
                'bases.base_name as base_name',
                'receive_achievements.sequential_number as sequential_number',
                'delivery_orders.delivery_order_number as delivery_order_number',
                'delivery_orders.production_date as production_date',
                'delivery_orders.serial_number as serial_number',
                'delivery_orders.send_base_number as send_base_number',
                'delivery_orders.order_quantity as order_quantity',
                'delivery_orders.receive_base_number as receive_base_number',
                'delivery_orders.receive_completed_at as receive_completed_at',
            ])
            ->join('delivery_orders', function ($join) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number');
            })
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('items.item_number', '=', 'receive_achievements.item_number')
                    ->WhereNull('items.end_datetime')
                    ->where('items.item_number', '=', $itemNumber);
            })
            ->join('bases', function ($join) use ($baseNumber) {
                $join->on('bases.base_number', '=', 'delivery_orders.receive_base_number')
                    ->WhereNull('bases.end_datetime')
                    ->where('bases.base_number', '=', $baseNumber);
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('open_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('move_achievements', function ($join) use ($baseNumber, $itemNumber) {
                $join->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number')
                    ->where('move_achievements.item_number', '=', $itemNumber)
                    ->where('move_achievements.from_base_number', '=', $baseNumber);
            })
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->whereNull('move_achievements.move_number')
            ->orderBy('delivery_orders.receive_completed_at')
            ->get();
    }

    public function getReceiveAchievementsHistory($baseNumber, $itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('receive_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'receive_achievements.production_date as production_date',
                'receive_achievements.serial_number as serial_number',
                'receive_achievements.send_base_number as send_base_number',
                'delivery_orders.order_quantity as order_quantity',
                'delivery_orders.receive_completed_at as receive_completed_at',
            ])
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('items.item_number', '=', 'receive_achievements.item_number')
                    ->whereNull('items.end_datetime')
                    ->where('items.item_number', '=', $itemNumber);
            })
            ->join('delivery_orders', function ($join) use ($baseNumber, $date, $dayAfter) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number')
                    ->where('delivery_orders.receive_completed_at', '>=', $date)
                    ->where('delivery_orders.receive_completed_at', '<', $dayAfter)
                    ->where('delivery_orders.receive_base_number', '=', $baseNumber);
            })
            ->orderByDesc('delivery_orders.receive_completed_at')
            ->get();
    }

    public function getDiscardAchievementsHistory($baseNumber, $itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('receive_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'receive_achievements.production_date as production_date',
                'receive_achievements.serial_number as serial_number',
                'receive_achievements.send_base_number as send_base_number',
                'delivery_orders.order_quantity as order_quantity',
                'discard_achievements.created_at as created_at',
                'discard_achievements.discard_reason as discard_reason',
            ])
            ->join('discard_achievements', function ($join) use ($date, $itemNumber, $dayAfter) {
                $join->on('discard_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'receive_achievements.sequential_number')
                    ->where('discard_achievements.item_number', '=', $itemNumber)
                    ->where('discard_achievements.created_at', '>=', $date)
                    ->where('discard_achievements.created_at', '<', $dayAfter);
            })
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'receive_achievements.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->join('delivery_orders', function ($join) use ($baseNumber, $date) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number')
                    ->where('delivery_orders.receive_base_number', '=', $baseNumber);
            })
            ->orderByDesc('discard_achievements.created_at')
            ->get();
    }

    public function getShopStocksByLotNumber($dataLotNumber, $baseNumber = null)
    {
        return DB::table('receive_achievements')
            ->select([
                'receive_achievements.delivery_order_number as delivery_order_number',
                'receive_achievements.production_date as production_date',
                'receive_achievements.serial_number as serial_number',
                'receive_achievements.send_base_number as send_base_number',
                'receive_achievements.item_number as item_number',
                'receive_achievements.sequential_number as sequential_number',
            ])
            ->join('delivery_orders', function ($join) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('open_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('move_achievements', function ($join) {
                $join->on('receive_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('receive_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('receive_achievements.send_base_number', '=', 'move_achievements.base_number')
                    ->on('receive_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->where('receive_achievements.production_date', '=', $dataLotNumber['productionDate'])
            ->where('receive_achievements.serial_number', '=', $dataLotNumber['serialNumber'])
            ->where('receive_achievements.send_base_number', '=', $dataLotNumber['sendBaseNumber'])
            ->where('receive_achievements.item_number', '=', $dataLotNumber['itemNumber'])
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->where(function ($query) use ($baseNumber) {
                if ($baseNumber) {
                    $query->where('delivery_orders.receive_base_number', '=', $baseNumber)
                        ->whereNull('move_achievements.move_number');
                }
            })
            ->get();
    }

    public function getAvailableDiscardReceiveAchievements()
    {
        return DB::table('receive_achievements')
            ->select([
                'delivery_orders.delivery_order_number as delivery_order_number',
                'items.item_number as item_number',
                'items.item_name as item_name',
                'items.freshness_days as freshness_days',
                'bases.base_number as base_number',
                'bases.base_name as base_name',
                'receive_achievements.sequential_number as sequential_number',
                'delivery_orders.delivery_order_number as delivery_order_number',
                'delivery_orders.production_date as production_date',
                'delivery_orders.serial_number as serial_number',
                'delivery_orders.send_base_number as send_base_number',
                'delivery_orders.order_quantity as order_quantity',
                'delivery_orders.receive_base_number as receive_base_number',
                'delivery_orders.receive_completed_at as receive_completed_at',
                'discard_orders.discard_order_number as discard_order_number',
            ])
            ->join('delivery_orders', 'delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number')
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'receive_achievements.item_number')
                    ->WhereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('bases.base_number', '=', 'delivery_orders.receive_base_number')
                    ->WhereNull('bases.end_datetime');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('open_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('discard_orders', function ($join) {
                $join->on('discard_orders.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_orders.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_orders.serial_number', '=', 'receive_achievements.serial_number');
            })
            ->leftJoin('move_achievements', function ($join) {
                $join->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->whereNull('move_achievements.move_number')
            ->orderBy('delivery_orders.receive_completed_at')
            ->get();
    }

    public function getAchievementsByLotNumber($request)
    {
        return DB::table('receive_achievements')
            ->select([
                'bases.base_number as base_number',
                'bases.base_name as base_name',
                'bases.base_div as base_div',
            ])
            ->join('delivery_orders', 'delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number')
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'receive_achievements.item_number')
                    ->WhereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('bases.base_number', '=', 'delivery_orders.receive_base_number')
                    ->WhereNull('bases.end_datetime');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('open_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('discard_orders', function ($join) {
                $join->on('discard_orders.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('discard_orders.production_date', '=', 'receive_achievements.production_date')
                    ->on('discard_orders.serial_number', '=', 'receive_achievements.serial_number');
            })
            ->leftJoin('move_achievements', function ($join) {
                $join->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->where('receive_achievements.production_date', '=', $request->production_date)
            ->where('receive_achievements.serial_number', '=', $request->serial_number)
            ->where('receive_achievements.send_base_number', '=', $request->base_number)
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_orders.discard_order_number')
            ->WhereNull('discard_achievements.discard_number')
            ->whereNull('move_achievements.move_number')
            ->get();
    }

    public function getReceiveAchievementsByItemNumber($itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('receive_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'delivery_orders.delivery_order_number as delivery_order_number',
                'delivery_orders.production_date as production_date',
                'delivery_orders.serial_number as serial_number',
                'delivery_orders.send_base_number as send_base_number',
                'delivery_orders.order_quantity as order_quantity',
                'delivery_orders.ordered_at as ordered_at',
                'delivery_orders.read_at as read_at',
                'delivery_orders.send_completed_at as send_completed_at',
                'delivery_orders.receive_completed_at as receive_completed_at',
                'bases.base_number as base_number',
                'bases.base_name as base_name',
            ])
            ->join('delivery_orders', function ($join) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number');
            })
            ->join('bases', function ($join) {
                $join->on('delivery_orders.receive_base_number', '=', 'bases.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('receive_achievements.item_number', '=', 'items.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->where('receive_achievements.item_number', '=', $itemNumber)
            ->where('delivery_orders.receive_completed_at', '>=', $date)
            ->where('delivery_orders.receive_completed_at', '<', $dayAfter)
            ->orderBy('delivery_orders.receive_completed_at')
            ->get();
    }
}
