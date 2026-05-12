<?php

namespace App\Services;

use App\Repositories\BasesRepository;
use App\Repositories\CommonRepository;
use App\Repositories\ItemsRepository;
use Carbon\Carbon;

class CommonService implements CommonServiceInterface
{

    private $basesRepository;
    private $commonRepository;
    private $itemsRepository;

    public function __construct(
        BasesRepository $basesRepository,
        CommonRepository $commonRepository,
        ItemsRepository $itemsRepository
    ) {
        $this->basesRepository = $basesRepository;
        $this->commonRepository = $commonRepository;
        $this->itemsRepository = $itemsRepository;
    }

    public function getAllItemList()
    {
        return $this->itemsRepository->getListAll([
            'item_number',
            'item_name',
            'freshness_days',
            'weight',
            'package_per_lot',
        ]);
    }

    public function getAllItemListForItemList()
    {
        $itemList = $this->itemsRepository->getListAll([
            'item_number',
            'start_datetime',
            'item_name',
            'freshness_days',
            'weight',
            'package_per_lot',
        ]);

        $resultList = [];

        foreach ($itemList as $item)
        {
            $inStock = 0;

            $factoryList = $this->getAllFactoryList();
            $shopList = $this->getAllShopList();

            foreach ($factoryList as $factory)
            {
                $rotListInFactory = $this->getFactoryStockedItemRotList($factory->base_number, $item->item_number);
                $inStock += count($rotListInFactory);
            }

            foreach ($shopList as $shop)
            {
                $rotListInShop = $this->getShopStockedItemRotList($shop->base_number, $item->item_number);
                $inStock += count($rotListInShop);
            }

            $resultList[] = [
                'item_number' => $item->item_number,
                'start_datetime' => $item->start_datetime,
                'item_name' => $item->item_name,
                'freshness_days' => $item->freshness_days,
                'weight' => $item->weight,
                'package_per_lot' => $item->package_per_lot,
                'in_stock' => $inStock > 0 ? __('item.screen.list.in_stock') : __('item.screen.list.out_stock'),
            ];
        }

        return $resultList;
    }

    public function getAllFactoryList()
    {
        return $this->basesRepository
            ->getListBaseByDivision([2], [
                'base_number',
                'base_name'
            ]);
    }

    public function getAllShopList()
    {
        return $this->basesRepository
            ->getListBaseByDivision([3], [
                'base_number',
                'base_name'
            ]);
    }

    public function getFactoryStockedItemRotList($factoryNumber, $itemNumber): array
    {
        $factoryImportedItemRotList = $this->commonRepository->getFactoryImportedItemRotList($factoryNumber, $itemNumber);
        $factorySentItemRotList = $this->commonRepository->getFactorySentItemRotList($factoryNumber, $itemNumber);
        $factoryDiscardedItemRotList = $this->commonRepository->getFactoryDiscardedItemRotList($factoryNumber, $itemNumber);

        $currentStockRotList = [];

        foreach ($factoryImportedItemRotList as $importedRot)
        {
            $itemCount = $importedRot->quantity;
            $sentCount = 0;
            $discardCount = 0;

            foreach ($factorySentItemRotList as $sentRot)
            {
                if ($importedRot->production_date === $sentRot->production_date
                    && $importedRot->serial_number === $sentRot->serial_number
                    && $importedRot->base_number === $sentRot->base_number
                    && $importedRot->item_number === $sentRot->item_number)
                {
                    $itemCount -= $sentRot->quantity;
                    $sentCount = $sentRot->quantity;
                }
            }

            foreach ($factoryDiscardedItemRotList as $discardRot)
            {
                if ($importedRot->production_date === $discardRot->production_date
                    && $importedRot->serial_number === $discardRot->serial_number
                    && $importedRot->base_number === $discardRot->base_number
                    && $importedRot->item_number === $discardRot->item_number)
                {
                    $itemCount -= $discardRot->quantity;
                    $discardCount = $discardRot->quantity;
                }
            }

            if ($itemCount > 0)
            {
                $currentStockRotList[] = (object) [
                    'production_date' => $importedRot->production_date,
                    'serial_number' => $importedRot->serial_number,
                    'base_number' => $importedRot->base_number,
                    'item_number' => $importedRot->item_number,
                    'current_count' => $itemCount,
                    'sent_count' => $sentCount,
                    'discard_count' => $discardCount,
                    'stocked_time' => $importedRot->stocked_time,
                ];
            }
        }

        return $currentStockRotList;
    }

    public function getShopStockedItemRotList($shopNumber, $itemNumber): array
    {
        $itemList =  $this->getShopStockedItemList($shopNumber, $itemNumber);
        $rotList = [];

        foreach ($itemList as $item)
        {
            $rotNumber = createLotNumber(
                $item->item_number,
                $item->production_date,
                $item->serial_number,
                $item->base_number
            );

            $count = ($rotList[$rotNumber]->stocked_count ?? 0) + 1;

            $rotList[$rotNumber] = (object) [
                'lot_number' => $rotNumber,
                'production_date' => $item->production_date,
                'serial_number' => $item->serial_number,
                'base_number' => $item->base_number,
                'item_number' => $item->item_number,
                'stocked_count' => $count,
            ];
        }

        return $rotList;
    }

    public function getShopStockedItemList($shopNumber, $itemNumber): array
    {
        $shopReceivedItemList = $this->commonRepository->getShopReceivedItemList($shopNumber, $itemNumber);
        $shopMovedInItemList = $this->commonRepository->getShopMovedInItemList($shopNumber, $itemNumber);
        $shopMovedOutItemList = $this->commonRepository->getShopMovedOutItemList($shopNumber, $itemNumber);
        $shopDiscardItemList = $this->commonRepository->getShopDiscardItemList($shopNumber, $itemNumber);
        $shopOpenItemList = $this->commonRepository->getShopOpenItemList($shopNumber, $itemNumber);

        $availableItemList = array_merge($shopReceivedItemList->toArray(), $shopMovedInItemList->toArray());
        $itemList = [];

        foreach (array_unique($availableItemList, SORT_REGULAR) as $availableItem)
        {
            if (
                !in_array($availableItem, $shopMovedOutItemList->toArray(), false)
                && !in_array($availableItem, $shopDiscardItemList->toArray(), false)
                && !in_array($availableItem, $shopOpenItemList->toArray(), false))
            {
                $itemList[] = $availableItem;
            }
        }

        return $itemList;
    }

    public function getReceiveCompletedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber)
    {
        return $this->commonRepository
            ->getReceiveCompletedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber)
            ->receive_completed_at;

    }

    public function getAllAvailableRotList()
    {
        $allItemList = $this->getAllItemList();
        $allFactoryList = $this->getAllFactoryList();
        $allShopList = $this->getAllShopList();

        $availableRotList = [];
        foreach ($allItemList as $item)
        {
            foreach ($allFactoryList as $factory)
            {
                $stockedRotList = $this->getFactoryStockedItemRotList(
                    $factory->base_number,
                    $item->item_number
                );

                foreach ($stockedRotList as $rot)
                {
                    $expiredTime = Carbon::parse($rot->stocked_time)->addDays($item->freshness_days)->startOfDay();
                    $now = Carbon::now()->startOfDay();

                    $rotNumber = createLotNumber(
                        $rot->item_number,
                        $rot->production_date,
                        $rot->serial_number,
                        $rot->base_number
                    );

                    $discardOrderNumber = $this->commonRepository->getDiscardOrderByInformation(
                        $rot->production_date,
                        $rot->serial_number,
                        $rot->base_number
                    )->discard_order_number ?? null;

                    $expiredDate = Carbon::parse($rot->stocked_time)->addDays($item->freshness_days)->format('Y.m.d');

                    $availableRotList[] = [
                        'item_number' => $item->item_number,
                        'item_name' => $item->item_name,
                        'base_number' => $factory->base_number,
                        'base_name' => $factory->base_name,
                        'lot_number' => $rotNumber,
                        'production_date' => $rot->production_date,
                        'serial_number' => $rot->serial_number,
                        'order_quantity' => $rot->current_count,
                        'expired_status' => $expiredTime < $now,
                        'expired_date' => $expiredDate,
                        'discard_order_number' => $discardOrderNumber
                    ];
                }

            }

            foreach ($allShopList as $shop)
            {
                $stockedRotList = $this->getShopStockedItemRotList(
                    $shop->base_number,
                    $item->item_number
                );

                foreach ($stockedRotList as $rot)
                {
                    $stockedTime = $this->commonRepository->getStockedTimeOfRot(
                        $rot->production_date,
                        $rot->serial_number,
                        $rot->base_number,
                        $rot->item_number
                    )->stocked_time ?? null;

                    $expiredTime = Carbon::parse($stockedTime)->addDays($item->freshness_days)->startOfDay();
                    $now = Carbon::now()->startOfDay();

                    $discardOrderNumber = $this->commonRepository->getDiscardOrderByInformation(
                        $rot->production_date,
                        $rot->serial_number,
                        $rot->base_number
                    )->discard_order_number ?? null;

                    $availableRotList[] = [
                        'item_number' => $item->item_number,
                        'item_name' => $item->item_name,
                        'base_number' => $shop->base_number,
                        'base_name' => $shop->base_name,
                        'lot_number' => $rot->lot_number,
                        'production_date' => $rot->production_date,
                        'serial_number' => $rot->serial_number,
                        'order_quantity' => $rot->stocked_count,
                        'expired_date' => $expiredTime->format('Y.m.d'),
                        'expired_status' => $expiredTime < $now,
                        'discard_order_number' => $discardOrderNumber
                    ];
                }
            }
        }

        return $availableRotList;
    }

    public function getDiscardAvailableRotList()
    {
        $availableRotList = $this->getAllAvailableRotList();
        $discardAvailableRotList = [];

        foreach ($availableRotList as $rot)
        {
            if ($rot['discard_order_number'] === null){
                $discardAvailableRotList[] = [
                    'lot_number' => $rot['lot_number'],
                    'production_date' => $rot['production_date'],
                    'serial_number' => $rot['serial_number'],
                    'base_number' => $rot['base_number'],
                ];
            }
        }

        return $discardAvailableRotList;
    }

    public function getStockedTimeOfRot($productionDate, $serialNumber, $baseNumber, $itemNumber)
    {
        return $this->commonRepository->getStockedTimeOfRot(
            $productionDate,
            $serialNumber,
            $baseNumber,
            $itemNumber
        )->stocked_time ?? null;
    }

    public function getDiscardOrderByInformation($productionDate, $serialNumber, $baseNumber)
    {
        return $this->commonRepository->getDiscardOrderByInformation(
            $productionDate,
            $serialNumber,
            $baseNumber
        )->discard_order_number ?? null;
    }

    public function checkItemIsAvailableInFactory(
        $productionDate,
        $serialNumber,
        $baseNumber,
        $itemNumber,
        $sequentialNumber
    ) {
        $stockedCount = $this->commonRepository->countStockedItem(
            $productionDate,
            $serialNumber,
            $baseNumber,
            $itemNumber,
            $sequentialNumber
        );

        $sentCount = $this->commonRepository->countSentItem(
            $productionDate,
            $serialNumber,
            $baseNumber,
            $itemNumber,
            $sequentialNumber
        );

        $discardedCount = $this->commonRepository->countDiscardedItem(
            $productionDate,
            $serialNumber,
            $baseNumber,
            $itemNumber,
            $sequentialNumber
        );

        return ($stockedCount - $sentCount - $discardedCount) > 0;
    }

    public function getAllExpiredRotList()
    {
        $rotList = $this->commonRepository->getAllAvailableRotList();

        $expiredRotList = [];

        foreach ($rotList as $rot)
        {
            $discardOrderInformation = $this->commonRepository->getDiscardOrderByInformation(
                $rot->production_date,
                $rot->serial_number,
                $rot->base_number
            );

            if ($discardOrderInformation !== null){
                continue;
            }

            $itemInformation = $this->itemsRepository->getItem($rot->item_number);

            $expiredTime = Carbon::parse($rot->stocked_time)->addDays($itemInformation->freshness_days)->startOfDay();
            $now = Carbon::now()->startOfDay();

            if ($expiredTime > $now) {
                continue;
            }

            $expiredRotList[] = $rot;
        }

        return $expiredRotList;
    }

}
