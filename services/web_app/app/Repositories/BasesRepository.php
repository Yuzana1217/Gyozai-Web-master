<?php

namespace App\Repositories;

use App\Model\Base;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;
use App\Enums\BaseDivision;
use App\Enums\BaseSafetyStockFlag;
use App\Enums\HandlingItemDeleteFlag;

class BasesRepository extends BaseRepository
{

    public function model()
    {
        return Base::class;
    }

    public function getListBase($columns = ['*'])
    {
        return $this->model
            ->whereNull('end_datetime')
            ->whereIn('start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('bases')
                    ->whereNull('end_datetime')
                    ->groupBy('base_number')
                    ->get();
            })
            ->select($columns)
            ->orderBy('base_number', 'asc')
            ->get();
    }

    public function getBase($baseNumber, $columns = ['*'])
    {
        return $this->model
            ->where('base_number', '=', $baseNumber)
            ->whereNull('end_datetime')
            ->select($columns)
            ->orderBy('start_datetime', 'desc')
            ->first();
    }

    public function updateOldBase($now, $baseNumber)
    {
        return $this->model
            ->where('base_number', '=', $baseNumber)
            ->whereNull('end_datetime')
            ->update([
                'end_datetime' => $now,
                'updater' => '00',
                'updated_at' => $now
            ]);
    }

    public function getListBaseByDivision($divisions, $columns = ['*'])
    {
        return $this->model
            ->whereNull('end_datetime')
            ->whereIn('start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('bases')
                    ->whereNull('end_datetime')
                    ->groupBy('base_number')
                    ->get();
            })
            ->whereIn('base_div', $divisions)
            ->select($columns)
            ->orderBy('base_number', 'asc')
            ->get();
    }

    public function getBasesWithSafetyStocks($itemNumber)
    {
        return DB::table('bases')
            ->select([
                'bases.base_number as base_number',
                'bases.base_name as base_name',
                'bases.base_div as base_div',
                'safety_stocks.safety_stock_count as safety_stock_count',
            ])
            ->leftJoin('safety_stocks', function ($join) use($itemNumber) {
                $join->on('bases.base_number', '=', 'safety_stocks.base_number');
                $join->where('safety_stocks.item_number', '=', $itemNumber);
                $join->whereNull('safety_stocks.end_datetime');
            })
            ->where('bases.base_div', '!=', BaseDivision::Office)
            ->where('safety_stock_flg', '=', BaseSafetyStockFlag::Yes)
            ->whereNull('bases.end_datetime')
            ->orderBy('bases.base_div')
            ->orderBy('bases.base_number')
            ->get();
    }

    public function getAllShops()
    {
        return $this->model->where('base_div', BaseDivision::Shop)
            ->WhereNull('end_datetime')
            ->orderBy('base_number', 'DESC')
            ->get();
    }

    public function getAvailableShops($baseNumber, $itemNumber)
    {
        return DB::table('bases')
            ->select([
                'bases.base_number',
                'bases.base_name',
            ])
            ->join('handling_items', function ($join) use ($itemNumber) {
                $join->on('bases.base_number', '=', 'handling_items.base_number')
                    ->where('handling_items.delete_flg', '=', HandlingItemDeleteFlag::No)
                    ->where('handling_items.item_number', '=', $itemNumber);
            })
            ->whereNull('bases.end_datetime')
            ->where('bases.base_number', '!=', $baseNumber)
            ->where('bases.base_div','=', BaseDivision::Shop)
            ->orderBy('bases.base_number')
            ->get();
    }
}
