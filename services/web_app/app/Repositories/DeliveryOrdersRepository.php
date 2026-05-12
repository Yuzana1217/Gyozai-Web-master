<?php

namespace App\Repositories;

use App\Model\DeliveryOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class DeliveryOrdersRepository extends BaseRepository
{

    public function model()
    {
        return DeliveryOrder::class;
    }

    public function getDeliveryByItemNumber($itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('delivery_orders')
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
            ->join('bases', function ($join) {
                $join->on('delivery_orders.receive_base_number', '=', 'bases.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->join('production_achievements', function ($join) {
                $join->on('delivery_orders.production_date', '=', 'production_achievements.production_date')
                    ->on('delivery_orders.serial_number', '=', 'production_achievements.serial_number')
                    ->on('delivery_orders.send_base_number', '=', 'production_achievements.base_number');
            })
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('production_achievements.item_number', '=', 'items.item_number')
                    ->whereNull('items.end_datetime')
                    ->where('items.item_number', '=', $itemNumber);
            })
            ->whereNull('delivery_orders.canceled_at')
            ->whereNull('delivery_orders.send_completed_at')
            ->whereNull('delivery_orders.receive_completed_at')
            ->where('delivery_orders.ordered_at', '>=', $date)
            ->where('delivery_orders.ordered_at', '<', $dayAfter)
            ->orderBy('delivery_orders.delivery_order_number')
            ->distinct()
            ->get();
    }

    public function cancelDeliveryOrders($deliveryOrderNumber, $now)
    {
        return $this->model
            ->where('delivery_order_number', $deliveryOrderNumber)
            ->update(['canceled_at' => $now]);
    }

    public function readDeliveryOrder($baseNumber)
    {
        $now = Carbon::now();

        return $this->model
            ->where('send_base_number', '=', $baseNumber)
            ->whereNull('read_at')
            ->whereNull('send_completed_at')
            ->whereNull('receive_completed_at')
            ->whereNull('canceled_at')
            ->update([
                'read_at' => $now,
                'updater' => $baseNumber,
                'updated_at' => $now
            ]);
    }

    public function getSendList($baseNumber, $columns = ['*'])
    {
        return $this->model
            ->where('send_base_number', '=', $baseNumber)
            ->whereNull('send_completed_at')
            ->whereNull('receive_completed_at')
            ->whereNull('canceled_at')
            ->select($columns)
            ->orderBy('delivery_order_number', 'asc')
            ->get();
    }

    public function checkValidDeliverySendOrder($deliveryOrderNumber, $baseNumber)
    {
        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->where('send_base_number', '=', $baseNumber)
            ->whereNull('send_completed_at')
            ->whereNull('receive_completed_at')
            ->whereNull('canceled_at')
            ->count() !== 0;
    }

    public function getReceiveList($baseNumber, $columns = ['*'])
    {
        return $this->model
            ->where('receive_base_number', '=', $baseNumber)
            ->whereNotNull('send_completed_at')
            ->whereNull('receive_completed_at')
            ->whereNull('canceled_at')
            ->select($columns)
            ->orderBy('delivery_order_number', 'asc')
            ->get();
    }

    public function checkValidDeliveryReceiveOrder($deliveryOrderNumber, $baseNumber)
    {
        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->where('receive_base_number', '=', $baseNumber)
            ->whereNotNull('send_completed_at')
            ->whereNull('receive_completed_at')
            ->whereNull('canceled_at')
            ->count() !== 0;
    }

    public function receiveCompleted($baseNumber, $deliveryOrderNumber)
    {
        $now = Carbon::now()->toDateTimeString();

        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->whereNotNull('send_completed_at')
            ->whereNull('receive_completed_at')
            ->whereNull('canceled_at')
            ->update([
                'receive_completed_at' => $now,
                'updater' => $baseNumber,
                'updated_at' => $now,
            ]);
    }

    public function checkValidOpenableOrder($deliveryOrderNumber, $baseNumber)
    {
        return $this->model
                ->where('delivery_order_number', '=', $deliveryOrderNumber)
                ->where('receive_base_number', '=', $baseNumber)
                ->whereNotNull('send_completed_at')
                ->whereNotNull('receive_completed_at')
                ->whereNull('canceled_at')
                ->count() !== 0;
    }

    public function getDeliveryOrder($deliveryOrderNumber, $columns = ['*'])
    {
        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->orderBy('created_at', 'desc')
            ->select($columns)
            ->first();
    }

    public function updateDeliveryOrder($deliveryOrderNumber, $updateData)
    {
        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->update($updateData);

    }

    public function getReceiveCount($baseNumber, $lotProductionDate, $lotSerialNumber, $lotBaseNumber)
    {
        return $this->model
            ->join('receive_achievements', 'delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number')
            ->where('delivery_orders.production_date', '=', $lotProductionDate)
            ->where('delivery_orders.serial_number', '=', $lotSerialNumber)
            ->where('delivery_orders.send_base_number', '=', $lotBaseNumber)
            ->where('delivery_orders.receive_base_number', '=', $baseNumber)
            ->count();
    }

    public function getSendListWithBaseAndItemNumber($baseNumber, $itemNumber, $columns = ['*'])
    {
        return $this->model
            ->join('production_achievements', static function ($join) {
                $join->on('delivery_orders.production_date', '=', 'production_achievements.production_date')
                    ->on('delivery_orders.serial_number', '=', 'production_achievements.serial_number')
                    ->on('delivery_orders.send_base_number', '=', 'production_achievements.base_number');
            })
            ->where('production_achievements.base_number', '=', $baseNumber)
            ->where('production_achievements.item_number', '=', $itemNumber)
            ->where('delivery_orders.send_completed_at', '=', null)
            ->where('delivery_orders.canceled_at', '=', null)
            ->groupBy([
                'delivery_orders.delivery_order_number',
                'production_achievements.production_date',
                'production_achievements.serial_number',
                'production_achievements.base_number',
                'production_achievements.item_number',
                'delivery_orders.order_quantity',
                'delivery_orders.receive_base_number',
                'delivery_orders.ordered_at',
                'delivery_orders.read_at',
                'delivery_orders.send_completed_at',
                'delivery_orders.receive_completed_at',
                'delivery_orders.canceled_at',
            ])
            ->orderBy('delivery_orders.delivery_order_number', 'asc')
            ->select($columns)
            ->get();
    }

}
