<?php
namespace App\Services\API;

interface DiscardServiceInterface
{
    public function getDiscardList($baseNumber);
    public function storeDiscardList($baseNumber, $discardNumber, $discardReason, $packageNumberList);

    public function getVatDiscardList($baseNumber);
    public function storeVatDiscardList($baseNumber, $vatList);
}
