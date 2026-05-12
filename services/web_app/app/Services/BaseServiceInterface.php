<?php
namespace App\Services;

interface BaseServiceInterface
{
    public function getListBase();
    public function getListBaseByDivision($divisions);
    public function createBase($requestData);
    public function getBase($baseNumber);
    public function updateBase($updateData, $baseNumber);
    public function deleteBase($baseNumber);
    public function getBasesWithSafetyStocks($itemNumber);
    public function getAllShops();
    public function getAvailableShops($baseNumber, $itemNumber);
}
