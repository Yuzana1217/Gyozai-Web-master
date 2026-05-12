<?php

namespace App\Repositories;

use App\Enums\BaseDivision;
use App\Enums\HandlingItemDeleteFlag;
use App\Model\HandlingItem;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class HandlingItemsRepository extends BaseRepository
{

    public function model()
    {
        return HandlingItem::class;
    }

    public function updateOldHandlingItem($updateDate, $id)
    {
        return $this->model
            ->where($id)
            ->update($updateDate);
    }

    public function getItemsOfBase($baseNumber, $columns = ['*'])
    {
        return $this->model
            ->join('items', 'items.item_number', '=', 'handling_items.item_number')
            ->where('handling_items.base_number', '=', $baseNumber)
            ->where('handling_items.delete_flg', '=', HandlingItemDeleteFlag::No)
            ->whereNull('items.end_datetime')
            ->whereIn('items.start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('items')
                    ->whereNull('end_datetime')
                    ->groupBy('item_number')
                    ->get();
            })
            ->select($columns)
            ->orderBy('items.item_number', 'asc')
            ->get();
    }

    public function getSendAvailableShopList($itemNumber, $columns = ['*'])
    {
        return $this->model
            ->join('bases', 'bases.base_number', '=', 'handling_items.base_number')
            ->where('handling_items.item_number', '=', $itemNumber)
            ->where('handling_items.delete_flg', '=', HandlingItemDeleteFlag::No)
            ->where('bases.base_div', '=', BaseDivision::Shop)
            ->whereNull('bases.end_datetime')
            ->whereIn('bases.start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('bases')
                    ->whereNull('end_datetime')
                    ->groupBy('base_number')
                    ->get();
            })
            ->select($columns)
            ->orderBy('bases.base_number', 'asc')
            ->get();
    }

}
