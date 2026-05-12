<?php
namespace App\Services\API;

interface CommonServiceInterface
{
    public function getListBase();
    public function getNotificationCount($baseNumber);
}
