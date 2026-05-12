<?php
namespace App\Services\API;

interface DeliveryServiceInterface
{
    public function getSendList($baseNumber);
    public function getSendListContent($baseNumber);
    public function storeSendList($baseNumber, $deliveryOrderNumber, $packageNumberList);
    public function getReceiveList($baseNumber);
    public function storeReceiveList($baseNumber, $deliveryOrderNumber, $packageNumberList);
}
