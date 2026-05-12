<?php

namespace App\Repositories;

use App\Model\OpenAchievement;
use Carbon\Carbon;
use Prettus\Repository\Eloquent\BaseRepository;
use Illuminate\Support\Facades\DB;

class OpenAchievementsRepository extends BaseRepository
{

    public function model()
    {
        return OpenAchievement::class;
    }

    public function getOpenAchievementsHistory($baseNumber, $itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('open_achievements')
            ->select([
                'items.item_number as item_number',
                'items.item_name as item_name',
                'receive_achievements.production_date as production_date',
                'receive_achievements.serial_number as serial_number',
                'receive_achievements.send_base_number as send_base_number',
                'delivery_orders.order_quantity as order_quantity',
                'open_achievements.created_at as created_at',
            ])
            ->join('receive_achievements', function ($join) {
                $join->on('receive_achievements.production_date', '=', 'open_achievements.production_date')
                    ->on('receive_achievements.send_base_number', '=', 'open_achievements.base_number')
                    ->on('receive_achievements.serial_number', '=', 'open_achievements.serial_number')
                    ->on('receive_achievements.sequential_number', '=', 'open_achievements.sequential_number');
            })
            ->join('delivery_orders', function ($join) use ($baseNumber) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number')
                    ->where('delivery_orders.receive_base_number', '=', $baseNumber);
            })
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('items.item_number', '=', 'receive_achievements.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->where('open_achievements.item_number', '=', $itemNumber)
            ->where('open_achievements.created_at', '>=', $date)
            ->where('open_achievements.created_at', '<', $dayAfter)
            ->orderByDesc('open_achievements.created_at')
            ->get();
    }

    public function getLastWeekOpenCount($productionDate, $serialNumber, $baseNumber, $itemNumber)
    {
        return $this->model
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('created_at', '>=', Carbon::now()->addDays(-7)->startOfWeek())
            ->where('created_at', '<=', Carbon::now()->addDays(-7)->endOfWeek())
            ->count();
    }

    public function getTodayOpenCount($productionDate, $serialNumber, $baseNumber, $itemNumber)
    {
        return $this->model
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('created_at', '>=', Carbon::now()->startOfDay())
            ->where('created_at', '<=', Carbon::now()->endOfDay())
            ->count();
    }

    public function getTodayOpenItemList($baseNumber, $columns = ['*'])
    {
        return $this->model
            ->where('creator', '=', $baseNumber)
            ->where('created_at', '>=', Carbon::now()->startOfDay())
            ->where('created_at', '<=', Carbon::now()->endOfDay())
            ->groupBy(['item_number'])
            ->select($columns)
            ->get();
    }

    public function generateNextOpenNumber()
    {
        return $this->model->max('open_number') + 1;
    }

}
