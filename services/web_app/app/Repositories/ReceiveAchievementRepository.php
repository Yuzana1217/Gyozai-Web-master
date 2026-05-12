<?php

namespace App\Repositories;

use App\Model\ReceiveAchievement;
use Prettus\Repository\Eloquent\BaseRepository;

class ReceiveAchievementRepository extends BaseRepository
{

    public function model()
    {
        return ReceiveAchievement::class;
    }

    public function getReceiveItem($deliveryOrderNumber, $columns = ['*'])
    {
        return $this->model
            ->where('delivery_order_number', '=', $deliveryOrderNumber)
            ->select($columns)
            ->orderBy('sequential_number', 'asc')
            ->get();
    }

}
