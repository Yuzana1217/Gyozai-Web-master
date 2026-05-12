<?php
namespace App\Services;

interface CommonServiceInterface
{

    public function getFactoryStockedItemRotList($factoryNumber, $itemNumber);
    public function getShopStockedItemList($shopNumber, $itemNumber);
    public function getShopStockedItemRotList($shopNumber, $itemNumber);
    public function getReceiveCompletedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber);
    public function getStockedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber);
    public function getDiscardOrderByInformation($productionDate, $serialNumber, $baseNumber);
    public function getAllAvailableRotList();
    public function getDiscardAvailableRotList();

    public function getAllFactoryList();
    public function getAllShopList();
    public function getAllItemList();
    public function getAllExpiredRotList();
    public function getAllItemListForItemList();

    public function checkItemIsAvailableInFactory(
        $productionDate,
        $serialNumber,
        $baseNumber,
        $itemNumber,
        $sequentialNumber
    );

}
