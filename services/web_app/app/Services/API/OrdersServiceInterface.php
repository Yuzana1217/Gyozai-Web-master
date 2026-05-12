<?php
namespace App\Services\API;

interface OrdersServiceInterface
{
    public function getListOrder($baseNumber);
    public function getListOrderContent($baseNumber);
    public function storeItem($baseNumber, $productionOrderNumber, $packageNumberList);
}
