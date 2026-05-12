<?php
namespace App\Services;

interface AuthServiceInterface
{
    public function isValidUser($credentials);
}
