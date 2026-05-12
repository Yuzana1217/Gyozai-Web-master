<?php

namespace App\Repositories;

use App\Model\DiscardOrder;
use Prettus\Repository\Eloquent\BaseRepository;

class DiscardOrdersRepository extends BaseRepository
{

    public function model()
    {
        return DiscardOrder::class;
    }

    public function getMaxDiscardOrderNumber()
    {
        return $this->model->max('discard_order_number');
    }

    public function checkValidDiscardOrder($discardNumber)
    {
        return $this->model
                ->where('discard_order_number', '=', $discardNumber)
                ->count() !== 0;
    }

}
