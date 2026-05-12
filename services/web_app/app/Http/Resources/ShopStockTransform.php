<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class ShopStockTransform extends JsonResource
{

    public static function listData($dataShopStocks)
    {
        $shopStocks = [];

        foreach ($dataShopStocks as $lotNumber => $shopStock)
        {
            $shopStocks[] = [
                'item_number' => $shopStock[0]->item_number,
                'item_name' => $shopStock[0]->item_name,
                'lot_number' => $lotNumber,
                'order_quantity' => count($shopStock),
                'expired_date' => createExpiredDate($shopStock[0]->freshness_days, $shopStock[0]->production_date),
                'receive_completed_at' => date('Y.m.d H:m', strtotime(end($shopStock)->receive_completed_at)),
                'base_number' => $shopStock[0]->base_number,
                'base_name' => $shopStock[0]->base_name,
                'delivery_order_number' => $shopStock[0]->delivery_order_number,
            ];
        }

        return $shopStocks;
    }

    public static function listDataAchievements($dataAchievements)
    {
        $newReceiveAchievements = [];

        foreach ($dataAchievements as $lotNumber => $achievements)
        {
            $newReceiveAchievements[] = [
                'item_number' => $achievements[0]->item_number,
                'item_name' => $achievements[0]->item_name,
                'lot_number' => $lotNumber,
                'order_quantity' => count($achievements),
                'receive_completed_at' => date('Y.m.d H:i', strtotime($achievements[0]->receive_completed_at)),
            ];
        }

        return $newReceiveAchievements;
    }

    public static function listOpenAchievements($dataAchievements)
    {
        $newOpenAchievements = [];

        foreach ($dataAchievements as $lotNumber => $achievements)
        {
            $newOpenAchievements[] = [
                'item_number' => $achievements[0]->item_number,
                'item_name' => $achievements[0]->item_name,
                'lot_number' => $lotNumber,
                'order_quantity' => count($achievements),
                'created_at' => date('Y.m.d H:i', strtotime($achievements[0]->created_at)),
            ];
        }

        return $newOpenAchievements;
    }

    public static function listDiscardAchievements($dataAchievements)
    {
        $newDiscardAchievements = [];

        foreach ($dataAchievements as $lotNumber => $achievements)
        {
            $newDiscardAchievements[] = [
                'item_number' => $achievements[0]->item_number,
                'item_name' => $achievements[0]->item_name,
                'lot_number' => $lotNumber,
                'order_quantity' => count($achievements),
                'created_at' => date('Y.m.d H:i', strtotime($achievements[0]->created_at)),
                'discard_reason' => $achievements[0]->discard_reason,
            ];
        }

        return $newDiscardAchievements;
    }

    public static function listVatDiscardAchievements($dataAchievements)
    {
        $newVatDiscardAchievements = [];

        foreach ($dataAchievements as $achievements)
        {
            $newVatDiscardAchievements[] = [
                'item_number' => $achievements->item_number,
                'item_name' => $achievements->item_name,
                'base_name' => $achievements->base_name,
                'vat_discard_quantity' => $achievements->vat_discard_quantity,
                'created_at' => date('Y.m.d H:i', strtotime($achievements->created_at)),
                'action' => '<button type="button" onclick="showEditVatDiscardModal('
                    . $achievements->vat_discard_number . ', ' . $achievements->vat_discard_quantity
                    . ')" class="gz--button-detail-primary button--square btn__edit">編集</button>'
            ];
        }

        return $newVatDiscardAchievements;
    }

    public static function listMoveAchievements($dataAchievements)
    {
        $newMoveAchievements = [];

        foreach ($dataAchievements as $achievements)
        {
            $individualNumber = substr(str_replace('-', '', $achievements->production_date), 2)
                . '-' . $achievements->serial_number . '-' . $achievements->base_number . $achievements->item_number
                . '-' . $achievements->sequential_number;
            $newMoveAchievements[] = [
                'item_number' => $achievements->item_number,
                'item_name' => $achievements->item_name,
                'individual_number' => $individualNumber,
                'from_base_name' => $achievements->from_base_name,
                'to_base_name' => $achievements->to_base_name,
                'created_at' => date('Y.m.d H:i', strtotime($achievements->created_at)),
            ];
        }

        return $newMoveAchievements;
    }

    public static function listDataMoveAchievements($moveNumber, $request, $dataAchievement)
    {
        $newMoveAchievements = [];

        $now = Carbon::now();

        if (count($request->sequential_number) < 1) {
            return [];
        }

        foreach ($request->sequential_number as $sequentialNumber)
        {
            $newMoveAchievements[] = [
                'move_number' => $moveNumber,
                'production_date' => $dataAchievement->production_date,
                'serial_number' =>$dataAchievement->serial_number,
                'base_number' => $dataAchievement->send_base_number,
                'item_number' => $dataAchievement->item_number,
                'sequential_number' => $sequentialNumber,
                'from_base_number' => $request->from_base_number,
                'to_base_number' => $request->to_base_number,
                'creator' => '00',
                'created_at' => $now,
                'updater' => null,
                'updated_at' => null,
            ];

            $moveNumber++;
        }

        return $newMoveAchievements;
    }

    public static function listAllAchievements($dataAchievements)
    {
        $newDataAchievements = [];

        foreach ($dataAchievements as $lotNumber => $achievements)
        {
            foreach ($achievements as $achievement) {
                $expiredDate = date('Y-m-d',
                    strtotime('+' . $achievement[0]->freshness_days . 'day', strtotime($achievement[0]->production_date))
                );
                $expiredStatus = strtotime($expiredDate) <= strtotime(Carbon::now()->format('Y-m-d'));

                if ($expiredStatus || !is_null($achievement[0]->discard_order_number)) {
                    $newDataAchievements[] = [
                        'item_number' => $achievement[0]->item_number,
                        'item_name' => $achievement[0]->item_name,
                        'base_name' => $achievement[0]->base_name,
                        'lot_number' => $lotNumber,
                        'order_quantity' => count($achievement),
                        'expired_date' => createExpiredDate($achievement[0]->freshness_days, $achievement[0]->production_date),
                        'expired_status' => $expiredStatus,
                        'discard_order_number' => $achievement[0]->discard_order_number,
                    ];
                }
            }
        }

        return $newDataAchievements;
    }

    public static function listDiscardItems($discardItems)
    {
        $newDiscardItems = [];

        foreach ($discardItems as $discardItem)
        {
            $newDiscardItems[] = [
                'item_number' => $discardItem[0]->item_number,
                'item_name' => $discardItem[0]->item_name,
            ];
        }

        return $newDiscardItems;
    }

    public static function listDiscardHistories($discardAchievements)
    {
        $newDiscardAchievements = [];

        foreach ($discardAchievements as $lotNumber => $achievements)
        {
            foreach ($achievements as $achievement) {
                $newDiscardAchievements[] = [
                    'item_number' => $achievement[0]->item_number,
                    'item_name' => $achievement[0]->item_name,
                    'lot_number' => $lotNumber,
                    'order_quantity' => count($achievement),
                    'base_name' => $achievement[0]->base_name,
                    'created_at' => date('Y.m.d H:i', strtotime($achievement[0]->created_at)),
                    'discard_reason' => $achievement[0]->discard_reason,
                ];
            }
        }

        return $newDiscardAchievements;
    }

    public static function listReceiveLotNumber($receiveAchievements)
    {
        $listLotNumber = [];

        foreach ($receiveAchievements as $lotNumber => $achievement) {
            $listLotNumber[] = [
                'production_order_number' => $achievement[0]->production_order_number,
                'production_date' => $achievement[0]->production_date,
                'serial_number' => $achievement[0]->serial_number,
                'base_number' => $achievement[0]->send_base_number,
                'lot_number' => $lotNumber,
            ];
        }

        return $listLotNumber;
    }

    public static function listAchievementsQuantity($dataAchievements)
    {
        $achievementsQuantity = [];

        foreach ($dataAchievements as $achievement) {
            $achievementsQuantity[] = [
                'base_name' => $achievement[0]->base_name,
                'store_quantity' => count($achievement),
            ];
        }

        return $achievementsQuantity;
    }
}
