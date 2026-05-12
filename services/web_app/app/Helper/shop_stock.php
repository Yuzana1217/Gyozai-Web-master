<?php

if (!function_exists('createLotNumber')) {
    function createLotNumber($itemNumber, $productionDate, $serialNumber, $sendBaseNumber)
    {
        return substr(str_replace('-', '', $productionDate), 2)
            . '-' . $serialNumber . '-' . $sendBaseNumber . $itemNumber;
    }
}

if (!function_exists('createExpiredDate')) {
    function createExpiredDate($freshnessDays, $productionDate)
    {
        return date('Y.m.d',
            strtotime('+' . $freshnessDays . 'day', strtotime($productionDate))
        );
    }
}

if (!function_exists('revertLotNumber')) {
    function revertLotNumber($lotNumber)
    {
        $arrayData = explode('-', $lotNumber);
        if (count($arrayData) < 3) {
            return [];
        }
        $productionDate = '20'
            . substr($arrayData[0],0, 2) . '-'
            . substr($arrayData[0],2, -2) . '-'
            . substr($arrayData[0],4);
        $serialNumber = $arrayData[1];
        $sendBaseNumber = substr($arrayData[2],0, 2);
        $itemNumber = substr($arrayData[2],2, 2);

        return [
            'productionDate' => $productionDate,
            'serialNumber' => $serialNumber,
            'sendBaseNumber' => $sendBaseNumber,
            'itemNumber' => $itemNumber,
        ];
    }
}
