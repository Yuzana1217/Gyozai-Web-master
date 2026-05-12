<?php

if (!function_exists('convertDateTimeToString')) {
    function convertDateTimeToString($input)
    {
        try {
            return $input->toDateTimeString();
        } catch (Throwable $throwable) {
            return $input;
        }
    }
}
