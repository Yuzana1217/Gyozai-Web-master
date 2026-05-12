<?php
namespace App\Services;

interface EncryptServiceInterface
{
    public function encrypt($string);
    public function decrypt($string);
}
