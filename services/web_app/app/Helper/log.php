<?php

use Illuminate\Support\Facades\Log;

if (!function_exists('createInfoLog')) {
    function createInfoLog($message, $variable = null)
    {
        if ($variable) {
            Log::info($message . PHP_EOL
                . str_repeat('-', 50) . PHP_EOL
                . var_export($variable, true) . PHP_EOL
                . str_repeat('-', 50));
        } else {
            Log::info($message);
        }
    }
}

if (!function_exists('createErrorLog')) {
    function createErrorLog($message, $variable = null)
    {
        if ($variable) {
            Log::error($message . PHP_EOL
                . str_repeat('-', 50) . PHP_EOL
                . var_export($variable, true) . PHP_EOL
                . str_repeat('-', 50));
        } else {
            Log::error($message);
        }
    }
}
