<?php
namespace App\Services;

interface FactoryHistoryServiceInterface
{
    public function getStockList($baseNumber, $itemNumber, $date);
    public function getSendList($baseNumber, $itemNumber, $date);
    public function getDiscardList($baseNumber, $itemNumber, $date);
}
