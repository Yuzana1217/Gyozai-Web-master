<?php

namespace App\Repositories;

use Carbon\Carbon;
use Prettus\Repository\Eloquent\BaseRepository;
use App\Model\VatDiscardAchievements;
use Illuminate\Support\Facades\DB;

class VatDiscardAchievementsRepository extends BaseRepository
{
    public function model()
    {
        return VatDiscardAchievements::class;
    }

    public function getVatDiscardAchievementsHistory($baseNumber, $itemNumber, $date)
    {
        $dayAfter = date('Y-m-d', strtotime($date .' +1 day'));

        return DB::table('vat_discard_achievements')
            ->select([
                'vat_discard_achievements.vat_discard_number as vat_discard_number',
                'vat_discard_achievements.item_number as item_number',
                'items.item_name as item_name',
                'bases.base_name as base_name',
                'vat_discard_achievements.vat_discard_quantity as vat_discard_quantity',
                'vat_discard_achievements.created_at as created_at'
            ])
            ->join('items', function ($join) use ($itemNumber) {
                $join->on('items.item_number', '=', 'vat_discard_achievements.item_number')
                    ->whereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('bases.base_number', '=', 'vat_discard_achievements.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->where('vat_discard_achievements.base_number', '=', $baseNumber)
            ->where('vat_discard_achievements.item_number', '=', $itemNumber)
            ->where('vat_discard_achievements.created_at', '>=', $date)
            ->where('vat_discard_achievements.created_at', '<', $dayAfter)
            ->orderByDesc('vat_discard_achievements.created_at')
            ->get();
    }

    public function getMaxVatDiscardNumber()
    {
        return (int) $this->model->max('vat_discard_number');
    }

    public function getDiscardQuantity($baseNumber, $itemNumber, $columns = ['*'])
    {
        return $this->model
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->where('created_at', '>=', Carbon::now()->startOfDay())
            ->where('created_at', '<=', Carbon::now()->endOfDay())
            ->select($columns)
            ->first();
    }

    public function updateVatDiscard($vatDiscardNumber, $vatDiscardQuantity)
    {
        return $this->model
            ->where('vat_discard_number', '=', $vatDiscardNumber)
            ->update([
                'vat_discard_quantity' => $vatDiscardQuantity,
                'updater' => '00',
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);
    }

}
