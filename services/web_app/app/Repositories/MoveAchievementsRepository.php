<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use App\Model\MoveAchievement;
use Illuminate\Support\Facades\DB;

class MoveAchievementsRepository extends BaseRepository
{

    public function model()
    {
        return MoveAchievement::class;
    }

    public function getMoveAchievements($baseNumber, $itemNumber)
    {

        return DB::table('move_achievements')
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
                'delivery_orders.receive_base_number as receive_base_number',
                'delivery_orders.receive_completed_at as receive_completed_at',
                'move_achievements.from_base_number as from_base_number',
                'move_achievements.to_base_number as to_base_number',
                'move_achievements.created_at as created_at',
                'move_achievements.move_number as move_number',
            ])
            ->join('items', function ($join) {
                $join->on('move_achievements.item_number', '=', 'items.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('move_achievements.to_base_number', '=', 'bases.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->join('receive_achievements', function ($join) {
                $join->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->join('delivery_orders', function ($join) {
                $join->on('receive_achievements.delivery_order_number', '=', 'delivery_orders.delivery_order_number')
                    ->whereNull('delivery_orders.canceled_at');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'move_achievements.base_number')
                    ->on('open_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'move_achievements.base_number')
                    ->on('discard_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->where('move_achievements.item_number', '=', $itemNumber)
            ->where('move_achievements.to_base_number', '=', $baseNumber)
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->orderBy('delivery_orders.receive_completed_at')
            ->get();
    }

    public function getMoveAchievementsHistory($baseNumber, $itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('move_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'from_base.base_name as from_base_name',
                'to_base.base_name as to_base_name',
                'move_achievements.production_date as production_date',
                'move_achievements.serial_number as serial_number',
                'move_achievements.base_number as base_number',
                'move_achievements.sequential_number as sequential_number',
                'move_achievements.created_at as created_at',
            ])
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'move_achievements.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->join('bases as from_base', function ($join) {
                $join->on('from_base.base_number', '=', 'move_achievements.from_base_number')
                    ->whereNull('from_base.end_datetime');
            })
            ->join('bases as to_base', function ($join) {
                $join->on('to_base.base_number', '=', 'move_achievements.to_base_number')
                    ->whereNull('to_base.end_datetime');
            })
            ->where('move_achievements.from_base_number', '=', $baseNumber)
            ->where('move_achievements.item_number', '=', $itemNumber)
            ->where('move_achievements.created_at', '>=', $date)
            ->where('move_achievements.created_at', '<', $dayAfter)
            ->orderByDesc('move_achievements.created_at')
            ->get();
    }

    public function getLastMoveAchievement($toAchievement)
    {

        return DB::table('move_achievements')
            ->where('production_date', '=', $toAchievement->production_date)
            ->where('serial_number', '=', $toAchievement->serial_number)
            ->where('base_number', '=', $toAchievement->send_base_number)
            ->where('item_number', '=', $toAchievement->item_number)
            ->where('sequential_number', '=', $toAchievement->sequential_number)
            ->where('from_base_number', '=', $toAchievement->to_base_number)
            ->where('created_at', '>', $toAchievement->created_at)
            ->first();
    }

    public function getMaxMoveNumber()
    {
        return $this->model->max('move_number');
    }

    public function getAvailableDiscardMoveAchievements()
    {

        return DB::table('move_achievements')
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
                'move_achievements.from_base_number as from_base_number',
                'move_achievements.to_base_number as to_base_number',
                'move_achievements.created_at as created_at',
                'move_achievements.move_number as move_number',
                'discard_orders.discard_order_number as discard_order_number',
            ])
            ->join('items', function ($join) {
                $join->on('move_achievements.item_number', '=', 'items.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('move_achievements.to_base_number', '=', 'bases.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->join('receive_achievements', function ($join) {
                $join->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->join('delivery_orders', function ($join) {
                $join->on('receive_achievements.delivery_order_number', '=', 'delivery_orders.delivery_order_number')
                    ->whereNull('delivery_orders.canceled_at');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'move_achievements.base_number')
                    ->on('open_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'move_achievements.base_number')
                    ->on('discard_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->leftJoin('discard_orders', function ($join) {
                $join->on('discard_orders.base_number', '=', 'move_achievements.base_number')
                    ->on('discard_orders.production_date', '=', 'move_achievements.production_date')
                    ->on('discard_orders.serial_number', '=', 'move_achievements.serial_number');
            })
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->orderBy('delivery_orders.receive_completed_at')
            ->get();
    }

    public function getMoveAchievementsByLotNumber($request)
    {
        return DB::table('move_achievements')
            ->select([
                'bases.base_number as base_number',
                'bases.base_name as base_name',
                'bases.base_div as base_div',
                'move_achievements.production_date as production_date',
                'move_achievements.serial_number as serial_number',
                'move_achievements.base_number as send_base_number',
                'move_achievements.item_number as item_number',
                'move_achievements.sequential_number as sequential_number',
                'move_achievements.from_base_number as from_base_number',
                'move_achievements.to_base_number as to_base_number',
                'move_achievements.created_at as created_at',
            ])
            ->join('items', function ($join) {
                $join->on('move_achievements.item_number', '=', 'items.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('move_achievements.to_base_number', '=', 'bases.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->join('receive_achievements', function ($join) {
                $join->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'move_achievements.base_number')
                    ->on('open_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'move_achievements.base_number')
                    ->on('discard_achievements.production_date', '=', 'move_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'move_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'move_achievements.sequential_number');
            })
            ->leftJoin('discard_orders', function ($join) {
                $join->on('discard_orders.base_number', '=', 'move_achievements.base_number')
                    ->on('discard_orders.production_date', '=', 'move_achievements.production_date')
                    ->on('discard_orders.serial_number', '=', 'move_achievements.serial_number');
            })
            ->where('move_achievements.production_date', '=', $request->production_date)
            ->where('move_achievements.serial_number', '=', $request->serial_number)
            ->where('move_achievements.base_number', '=', $request->base_number)
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->get();
    }

    public function getMoveAchievementsByDeliveryOrderNumber($dataLotNumber, $baseNumber)
    {
        return DB::table('move_achievements')
            ->select([
                'move_achievements.production_date as production_date',
                'move_achievements.serial_number as serial_number',
                'move_achievements.base_number as send_base_number',
                'move_achievements.item_number as item_number',
                'move_achievements.sequential_number as sequential_number',
                'move_achievements.from_base_number as from_base_number',
                'move_achievements.to_base_number as to_base_number',
                'move_achievements.created_at as created_at',
            ])
            ->join('receive_achievements', function ($join) {
                $join->on('move_achievements.base_number', '=', 'receive_achievements.send_base_number')
                    ->on('move_achievements.production_date', '=', 'receive_achievements.production_date')
                    ->on('move_achievements.serial_number', '=', 'receive_achievements.serial_number')
                    ->on('move_achievements.sequential_number', '=', 'receive_achievements.sequential_number');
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
            ->where('move_achievements.production_date', '=', $dataLotNumber['productionDate'])
            ->where('move_achievements.serial_number', '=', $dataLotNumber['serialNumber'])
            ->where('move_achievements.base_number', '=', $dataLotNumber['sendBaseNumber'])
            ->where('move_achievements.item_number', '=', $dataLotNumber['itemNumber'])
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->where('move_achievements.to_base_number', '=', $baseNumber)
            ->get();
    }
}
