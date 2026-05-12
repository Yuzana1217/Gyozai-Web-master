<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LogTransform extends JsonResource
{

    public static function createBaseData($base, $handlingItems)
    {
        $handlingItemsList = [];

        foreach ($handlingItems as $handlingItem) {
            $handlingItemsList[] = [
                'base_number' => $handlingItem['base_number'],
                'item_number' => $handlingItem['item_number'],
                'delete_flg' => $handlingItem['delete_flg'],
                'creator' => $handlingItem['creator'],
                'created_at' => convertDateTimeToString($handlingItem['created_at']),
                'updater' => $handlingItem['updater'],
                'updated_at' => convertDateTimeToString($handlingItem['updated_at']),
            ];
        }

        return [
            'base_number' => $base['base_number'],
            'start_datetime' => convertDateTimeToString($base['start_datetime']),
            'end_datetime' => convertDateTimeToString($base['end_datetime']),
            'base_div' => $base['base_div'],
            'base_name' => $base['base_name'],
            'safety_stock_flg' => $base['safety_stock_flg'],
            'creator' => $base['creator'],
            'created_at' => convertDateTimeToString($base['created_at']),
            'updater' => $base['updater'],
            'updated_at' => convertDateTimeToString($base['updated_at']),
            'handling_items' => $handlingItemsList,
        ];
    }

    public static function updateBaseData($base, $handlingItems)
    {
        $handlingItemList = [];
        foreach ($handlingItems as $handlingItem) {
            $handlingItemList[] = [
                'base_number' => $handlingItem->base_number,
                'item_number' => $handlingItem->item_number,
                'delete_flg' => $handlingItem->delete_flg,
                'creator' => $handlingItem->creator,
                'created_at' => convertDateTimeToString($handlingItem->created_at),
                'updater' => $handlingItem->updater,
                'updated_at' => convertDateTimeToString($handlingItem->updated_at),
            ];
        }
        return [
            'base_number' => $base->base_number,
            'start_datetime' => convertDateTimeToString($base->start_datetime),
            'end_datetime' => convertDateTimeToString($base->end_datetime),
            'base_div' => $base->base_div,
            'base_name' => $base->base_name,
            'safety_stock_flg' => $base->safety_stock_flg,
            'creator' => $base->creator,
            'created_at' => convertDateTimeToString($base->created_at),
            'updater' => $base->updater,
            'updated_at' => convertDateTimeToString($base->updated_at),
            'handling_items' => $handlingItemList,
        ];
    }

    public static function deleteBaseData($base)
    {
        return [
            'base_number' => $base->base_number,
            'start_datetime' => convertDateTimeToString($base->start_datetime),
            'end_datetime' => convertDateTimeToString($base->end_datetime),
            'base_div' => $base->base_div,
            'base_name' => $base->base_name,
            'safety_stock_flg' => $base->safety_stock_flg,
            'creator' => $base->creator,
            'created_at' => convertDateTimeToString($base->created_at),
            'updater' => $base->updater,
            'updated_at' => convertDateTimeToString($base->updated_at),
        ];
    }

    public static function factoryOrderData($factoryOrder)
    {
        return [
            'production_order_number' => $factoryOrder->production_order_number,
            'base_number' => $factoryOrder->base_number,
            'item_number' => $factoryOrder->item_number,
            'order_quantity' => $factoryOrder->order_quantity,
            'ordered_at' => convertDateTimeToString($factoryOrder->ordered_at),
            'read_at' => convertDateTimeToString($factoryOrder->read_at),
            'completed_at' => convertDateTimeToString($factoryOrder->completed_at),
            'canceled_at' => convertDateTimeToString($factoryOrder->canceled_at),
            'creator' => $factoryOrder->creator,
            'created_at' => convertDateTimeToString($factoryOrder->created_at),
            'updater' => $factoryOrder->updater,
            'updated_at' => convertDateTimeToString($factoryOrder->updated_at),
        ];
    }

    public static function createOrUpdateItemData($item, $safetyStocks = [])
    {
        $safetyStocksList = [];
        foreach ($safetyStocks as $safetyStock) {
            $safetyStocksList[] = [
                'item_number' => $safetyStock['item_number'],
                'base_number' => $safetyStock['base_number'],
                'start_datetime' => convertDateTimeToString($safetyStock['start_datetime']),
                'end_datetime' => convertDateTimeToString($safetyStock['end_datetime']),
                'safety_stock_count' => $safetyStock['safety_stock_count'],
                'creator' => $safetyStock['creator'],
                'created_at' => convertDateTimeToString($safetyStock['created_at']),
                'updater' => $safetyStock['updater'],
                'updated_at' => convertDateTimeToString($safetyStock['updated_at']),
            ];
        }
        return [
            'item_number' => $item['item_number'],
            'start_datetime' => convertDateTimeToString($item['start_datetime']),
            'end_datetime' => convertDateTimeToString($item['end_datetime']),
            'item_name' => $item['item_name'],
            'freshness_days' => $item['freshness_days'],
            'weight' => $item['weight'],
            'parent_item_number' => $item['parent_item_number'],
            'creator' => $item['creator'],
            'created_at' => convertDateTimeToString($item['created_at']),
            'updater' => $item['updater'],
            'updated_at' => convertDateTimeToString($item['updated_at']),
            'safety_stocks' => $safetyStocksList,
        ];
    }

    public static function deleteItemData($item)
    {
        return [
            'item_number' => $item['item_number'],
            'start_datetime' => convertDateTimeToString($item['start_datetime']),
            'end_datetime' => convertDateTimeToString($item['end_datetime']),
            'item_name' => $item['item_name'],
            'freshness_days' => $item['freshness_days'],
            'weight' => $item['weight'],
            'parent_item_number' => $item['parent_item_number'],
            'creator' => $item['creator'],
            'created_at' => convertDateTimeToString($item['created_at']),
            'updater' => $item['updater'],
            'updated_at' => convertDateTimeToString($item['updated_at']),
        ];
    }

}
