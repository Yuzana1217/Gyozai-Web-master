<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class FactoryTransform extends JsonResource
{

    public static function listFactoryOrder($orderList)
    {
        $newListTransformed = [];

        foreach ($orderList as $order)
        {
            $newListTransformed[] = [
                'production_order_number' => $order->production_order_number,
                'item_number' => $order->item_number,
                'item_name' => $order->item_name,
                'package_per_lot' => $order->package_per_lot,
                'order_quantity' => $order->order_quantity,
                'ordered_at' => Carbon::parse($order->ordered_at)->format('Y.m.d'),
                'read_at' => $order->read_at === null
                    ? ''
                    : __('factory.screen.index.order_list.is_read')
            ];
        }

        return $newListTransformed;
    }

}
