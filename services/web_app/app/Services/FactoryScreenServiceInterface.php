<?php
namespace App\Services;

interface FactoryScreenServiceInterface
{
    public function getSimulation($factoryNumber, $shopNumber, $itemNumber1, $itemNumber2);
}
