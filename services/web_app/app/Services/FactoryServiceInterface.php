<?php
namespace App\Services;

interface FactoryServiceInterface
{
    public function createFactoryOrder($requestData);
    public function getFactoryOrderList($factoryNumber, $itemNumber);
    public function cancelFactoryOrder($requestData);
    public function getFactoryStockedList($factoryNumber, $itemNumber);
    public function getCurrentStockedCount($factoryNumber, $itemNumber);
    public function getSafetyStockCount($factoryNumber, $itemNumber);
    public function getSendAvailableShopList($itemNumber);
    public function createFactorySend($sendData);
    public function getSendList($baseNumber, $itemNumber);
    public function cancelFactorySend($deliveryOrderNumber);
}
