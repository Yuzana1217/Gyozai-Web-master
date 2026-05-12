<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseTransform extends JsonResource
{

    public static function listData($baseList)
    {
        $newListTransformed = [];

        foreach ($baseList as $base)
        {
            $itemList = [];

            foreach ($base as $item)
            {
                if ($item->item_number !== null) {
                    $itemList[] = $item->item_name;
                }
            }

            $element = [
                'base_number' => $base[0]->base_number,
                'base_div' => $base[0]->base_div,
                'base_name' => $base[0]->base_name,
                'safety_stock_flg' => $base[0]->safety_stock_flg,
                'item_names' => $itemList,
            ];

            $newListTransformed[] = $element;
        }

        return $newListTransformed;
    }


    public static function getData($base, $listBaseItem, $listAllItem)
    {
        $listItem = [];

        foreach ($listAllItem as $item)
        {
            $listItem[] = [
                'item_number' => $item->item_number,
                'item_name' => $item->item_name,
                'check' => in_array(
                    ['item_number' => $item->item_number],
                    $listBaseItem->toArray(),
                    true
                ),
            ];
        }

        $baseFull = $base->toArray();
        $baseFull['items'] = $listItem;

        return $baseFull;
    }

    public static function listStoresData($stocks)
    {
        $newListStockData = [];

        foreach ($stocks as $stock) {
            $newListStockData[] = [
                'base_number' => $stock->base_number,
                'start_datetime' => $stock->start_datetime,
                'end_datetime' => $stock->end_datetime,
                'base_div' => $stock->base_div,
                'base_name' => $stock->base_name,
                'safety_stock_flg' => $stock->safety_stock_flg,
            ];
        }

        return $newListStockData;
    }

}
