<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemTransform extends JsonResource
{

    public static function listData($itemList)
    {
        $newListTransformed = [];

        foreach ($itemList as $items)
        {
            $inStock = false;
            foreach ($items as $item) {
                if (!is_null($item->production_order_number)) {
                    $inStock = true;
                }
            }
            $element = [
                'item_number' => $items[0]->item_number,
                'start_datetime' => $items[0]->start_datetime,
                'item_name' => $items[0]->item_name,
                'freshness_days' => $items[0]->freshness_days,
                'weight' => $items[0]->weight,
                'package_per_lot' => $items[0]->package_per_lot,
                'in_stock' => $inStock ? __('item.screen.list.in_stock') : __('item.screen.list.out_stock'),
            ];


            $newListTransformed[] = $element;
        }

        return $newListTransformed;
    }

}
