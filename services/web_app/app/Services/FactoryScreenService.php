<?php

namespace App\Services;

use App\Repositories\ItemsRepository;
use App\Repositories\OpenAchievementsRepository;
use Carbon\Carbon;

class FactoryScreenService implements FactoryScreenServiceInterface
{

    private $baseService;
    private $commonService;
    private $factoryService;
    private $itemsRepository;
    private $openAchievementsRepository;
    private $shopStockService;

    public function __construct(
        BaseServiceInterface $baseService,
        CommonServiceInterface $commonService,
        FactoryServiceInterface $factoryService,
        ItemsRepository $itemsRepository,
        OpenAchievementsRepository $openAchievementsRepository,
        ShopStockServiceInterface $shopStockService
    ) {
        $this->baseService = $baseService;
        $this->commonService = $commonService;
        $this->factoryService = $factoryService;
        $this->itemsRepository = $itemsRepository;
        $this->openAchievementsRepository = $openAchievementsRepository;
        $this->shopStockService = $shopStockService;
    }

    public function getSimulation($factoryNumber, $shopNumber, $itemNumber1, $itemNumber2)
    {
        $returnData['factory_item_1'] = $this->getFactoryStockSimulation($factoryNumber, $itemNumber1);
        $returnData['factory_item_2'] = $this->getFactoryStockSimulation($factoryNumber, $itemNumber2);
        $returnData['shop_item_1'] = $this->getShopStockSimulation($shopNumber, $itemNumber1);
        $returnData['shop_item_2'] = $this->getShopStockSimulation($shopNumber, $itemNumber2);

        return $returnData;
    }

    private function getFactoryStockSimulation($factoryNumber, $itemNumber)
    {
        $itemFactoryStock =  $this->factoryService->getFactoryStockedList($factoryNumber, $itemNumber);

        $factoryStockSimulation = [];
        foreach ($itemFactoryStock as $factoryStock)
        {
            $baseInformation = $this->baseService->getBase($factoryNumber);

            $factoryStockSimulation[] = [
                'base_number' => $baseInformation['base_number'],
                'base_name' => $baseInformation['base_name'],
                'item_number' => $factoryStock['item_number'],
                'item_name' => $factoryStock['item_name'],
                'lot_number' => $factoryStock['lot_number'],
                'expired_date' => $factoryStock['expired_at'],
                'order_quantity' => $factoryStock['current_count'],
            ];
        }

        return $factoryStockSimulation;
    }

    private function getShopStockSimulation($shopNumber, $itemNumber)
    {
        $shopStockedItemRotList = $this->commonService->getShopStockedItemRotList($shopNumber, $itemNumber);

//        $itemShopStock = $this->shopStockService->getShopStocks($shopNumber, $itemNumber);

//        dd($itemShopStock);

        $shopStockSimulation = [];
        foreach ($shopStockedItemRotList as $rotDetail)
        {
            $itemInformation = $this->itemsRepository->getItemInfo($rotDetail->item_number);
            $baseItemInformation = $this->baseService->getBase($rotDetail->base_number);

            $lastWeekOpenCount = $this->openAchievementsRepository
                ->getLastWeekOpenCount(
                    $rotDetail->production_date,
                    $rotDetail->serial_number,
                    $rotDetail->base_number,
                    $rotDetail->item_number
                );

            $todayOpenCount = $this->openAchievementsRepository
                ->getTodayOpenCount(
                    $rotDetail->production_date,
                    $rotDetail->serial_number,
                    $rotDetail->base_number,
                    $rotDetail->item_number
                );

            $shopStockSimulation[] = [
                'base_number' => $rotDetail->base_number,
                'base_name' => $baseItemInformation['base_name'],
                'item_number' => $rotDetail->item_number,
                'item_name' => $itemInformation->item_name,
                'lot_number' => $rotDetail->lot_number,
                'expired_date' => createExpiredDate($itemInformation->freshness_days, $rotDetail->production_date),
                'order_quantity' => $rotDetail->stocked_count,
                'week_open' => $lastWeekOpenCount,
                'today_open' => $todayOpenCount,
            ];
        }

        return $shopStockSimulation;
    }

}
