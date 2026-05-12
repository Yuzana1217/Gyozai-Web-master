<?php
namespace App\Services;

interface ItemServiceInterface
{
    public function getAllItems();
    public function createItem($requestData);
    public function getDetailItem($itemNumber);
    public function getItemInfo($itemNumber);
    public function updateItem($requestData);
    public function deleteItem($requestData);
    public function getListAll();
    public function getBaseItemList($baseNumber);
    public function getNotAvailableNumber();
}
