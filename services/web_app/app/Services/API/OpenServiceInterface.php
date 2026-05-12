<?php
namespace App\Services\API;

interface OpenServiceInterface
{
    public function getOpenList($baseNumber);
    public function storeOpenList($baseNumber, $packageNumberList);
}
