<?php

namespace App\Repositories;

use App\Model\ProductionOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class ProductionOrdersRepository extends BaseRepository
{

    public function model()
    {
        return ProductionOrder::class;
    }

    public function readOrder($baseNumber)
    {
        $now = Carbon::now();

        return $this->model
            ->where('base_number', '=', $baseNumber)
            ->whereNull('read_at')
            ->whereNull('completed_at')
            ->whereNull('canceled_at')
            ->update([
                'read_at' => $now,
                'updater' => $baseNumber,
                'updated_at' => $now
            ]);
    }

    public function getListOrder($baseNumber, $columns = ['*'])
    {
        return $this->model
            ->join('items', 'items.item_number', '=', 'production_orders.item_number')
            ->where('production_orders.base_number', '=', $baseNumber)
            ->whereNull('items.end_datetime')
            ->whereIn('items.start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('items')
                    ->whereNull('end_datetime')
                    ->groupBy('item_number')
                    ->get();
            })
            ->whereNull('production_orders.completed_at')
            ->whereNull('production_orders.canceled_at')
            ->select($columns)
            ->get();
    }

    public function getFactoryOrderList($factoryNumber, $itemNumber, $columns = ['*'])
    {
        return $this->model
            ->where('base_number', '=', $factoryNumber)
            ->where('item_number', '=', $itemNumber)
            ->whereNull('completed_at')
            ->whereNull('canceled_at')
            ->get($columns);
    }

    public function getProductionOrder($productionOrderNumber, $columns = ['*'])
    {
        return $this->model
            ->where('production_order_number', '=', $productionOrderNumber)
            ->orderBy('created_at', 'desc')
            ->select($columns)
            ->first();
    }

    public function updateProductionOrder($productionOrderNumber, $updateData)
    {
        return $this->model
            ->where('production_order_number', '=', $productionOrderNumber)
            ->update($updateData);
    }

    public function cancelOrder($orderId)
    {
        $now = Carbon::now();
        return $this->model
            ->whereNull('completed_at')
            ->where('production_order_number', '=', $orderId)
            ->update([
                'canceled_at' => $now,
                'updater' => '00',
                'updated_at' => $now,
            ]);
    }

    public function getOrder($orderId, $columns = ['*'])
    {
        return $this->model
            ->where('production_order_number', '=', $orderId)
            ->select($columns)
            ->first();
    }

}
