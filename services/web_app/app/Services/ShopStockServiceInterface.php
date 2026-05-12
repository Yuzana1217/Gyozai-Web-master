<?php
namespace App\Services;

interface ShopStockServiceInterface
{
    public function getShopStocks($baseNumber, $itemNumber);
    public function totalOrderQuantity($baseNumber, $itemNumber);
    public function getSafetyStockCount($baseNumber, $itemNumber);
    public function getReceiveAchievements($baseNumber, $itemNumber, $date);
    public function getOpenAchievements($baseNumber, $itemNumber, $date);
    public function getDiscardAchievements($baseNumber, $itemNumber, $date);
    public function getVatDiscardAchievements($baseNumber, $itemNumber, $date);
    public function getMoveAchievements($baseNumber, $itemNumber, $date);
    public function getSequentialNumbers($dataLotNumber, $baseNumber);
    public function getShopStocksByDataLotNumber($request, $dataLotNumber);
    public function createMoveAchievements($moveReceiveAchievements);
    public function getAvailableDiscardShopStocks();
    public function getDiscardItems();
    public function getAllDiscardAchievements($itemNumber, $date);
    public function getAvailableLotNumbers();
    public function getShopStocksByLotNumber($request);
    public function discardShopStocksByProductionOrderNumber($productionDate, $serialNumber, $baseNumber);
    public function getDeliveryByItemNumber($itemNumber, $date);
    public function getSendAchievementsByItemNumber($itemNumber, $date);
    public function getSentAchievementsByItemNumber($itemNumber, $date);
    public function deleteDeliveryOrders($deliveryOrderNumber);
    public function updateVatDiscard($vatDiscardNumber, $vatDiscardQuantity);
}
