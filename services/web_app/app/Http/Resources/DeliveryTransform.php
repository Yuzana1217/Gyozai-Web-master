<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryTransform extends JsonResource
{
    public static function deliveryOrders($deliveryData)
    {
        $newTransformData = [];

        foreach ($deliveryData as $delivery) {
            $newTransformData[] = [
                'delivery_order_number' => $delivery->delivery_order_number,
                'item_number' => $delivery->item_number,
                'item_name' => $delivery->item_name,
                'lot_number' => createLotNumber(
                    $delivery->item_number,
                    $delivery->production_date,
                    $delivery->serial_number,
                    $delivery->send_base_number
                ),
                'order_quantity' => $delivery->order_quantity,
                'base_name' => $delivery->base_name,
                'ordered_at' => date( 'Y.m.d', strtotime($delivery->ordered_at)),
                'read_at' => is_null($delivery->read_at) ? '' : __('delivery.screen.list.seen'),
                'send_completed_at' => date( 'Y.m.d H:i', strtotime($delivery->send_completed_at)),
                'receive_completed_at' => date( 'Y.m.d H:i', strtotime($delivery->receive_completed_at)),
            ];
        }

        return $newTransformData;
    }

    public static function deliveryAchievements($sendAchievements)
    {
        $newTransformData = [];

        foreach ($sendAchievements as $lotNumber => $achievements) {
            foreach ($achievements as $achievement) {
                $newTransformData[] = [
                    'delivery_order_number' => $achievement[0]->delivery_order_number,
                    'item_number' => $achievement[0]->item_number,
                    'item_name' => $achievement[0]->item_name,
                    'lot_number' => $lotNumber,
                    'order_quantity' => count($achievement),
                    'base_name' => $achievement[0]->base_name,
                    'ordered_at' => date( 'Y.m.d', strtotime($achievement[0]->ordered_at)),
                    'read_at' => is_null($achievement[0]->read_at) ? '' : __('delivery.screen.list.seen'),
                    'send_completed_at' => date( 'Y.m.d H:i', strtotime($achievement[0]->send_completed_at)),
                    'receive_completed_at' => date( 'Y.m.d H:i', strtotime($achievement[0]->receive_completed_at)),
                ];
            }
        }

        return $newTransformData;
    }

}
