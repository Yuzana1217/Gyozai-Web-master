<?php

namespace App\Repositories;

use App\Model\SendAchievement;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class SendAchievementsRepository extends BaseRepository
{

    public function model()
    {
        return SendAchievement::class;
    }

    public function cancelSendAchievements($deliveryOrderNumber, $now)
    {
        return $this->model->where('delivery_order_number', $deliveryOrderNumber)
            ->update(['canceled_at' => $now]);
    }

    public function getSentItem($deliveryOrderNumber, $columns = ['*'])
    {
        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->whereNull('canceled_at')
            ->select($columns)
            ->orderBy('sequential_number', 'asc')
            ->get();
    }

    public function getSendAchievementsByItemNumber($itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('send_achievements')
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
                'production_achievements.production_order_number as production_order_number',
            ])
            ->join('delivery_orders', function ($join) {
                $join->on('delivery_orders.delivery_order_number', '=', 'send_achievements.delivery_order_number');
            })
            ->join('bases', function ($join) {
                $join->on('delivery_orders.receive_base_number', '=', 'bases.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->join('production_achievements', function ($join) {
                $join->on('send_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('send_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('send_achievements.send_base_number', '=', 'production_achievements.base_number')
                    ->on('send_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('production_achievements.item_number', '=', 'items.item_number')
                    ->whereNull('items.end_datetime')
                    ->where('items.item_number', '=', $itemNumber);
            })
            ->whereNull('send_achievements.canceled_at')
            ->whereNull('delivery_orders.receive_completed_at')
            ->where('delivery_orders.send_completed_at', '>=', $date)
            ->where('delivery_orders.send_completed_at', '<', $dayAfter)
            ->orderBy('delivery_orders.send_completed_at')
            ->get();
    }

    public function getAllFactorySentRotList($baseNumber, $itemNumber, $year, $month, $day)
    {
        return $this->model
            ->where('send_base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereDay('created_at', $day)
            ->whereNull('canceled_at')
            ->groupBy([
                'delivery_order_number',
                'production_date',
                'serial_number',
                'send_base_number',
                'item_number',
            ])
            ->select([
                'delivery_order_number',
                'production_date',
                'serial_number',
                'send_base_number as base_number',
                'item_number',
                DB::raw('count(*) as sent_count'),
                DB::raw('max(created_at) as sent_time')
            ])
            ->get();
    }

}
