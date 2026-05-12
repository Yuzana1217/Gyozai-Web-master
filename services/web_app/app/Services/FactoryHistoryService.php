<?php

namespace App\Services;

use App\Enums\BaseDivision;
use App\Repositories\BasesRepository;
use App\Repositories\DeliveryOrdersRepository;
use App\Repositories\DiscardAchievementsRepository;
use App\Repositories\ItemsRepository;
use App\Repositories\ProductionAchievementsRepository;
use App\Repositories\SendAchievementsRepository;
use Carbon\Carbon;

class FactoryHistoryService implements FactoryHistoryServiceInterface
{

    private $basesRepository;
    private $deliveryOrdersRepository;
    private $discardAchievementsRepository;
    private $itemsRepository;
    private $productionAchievementsRepository;
    private $sendAchievementsRepository;

    public function __construct(
        BasesRepository $basesRepository,
        DeliveryOrdersRepository $deliveryOrdersRepository,
        DiscardAchievementsRepository $discardAchievementsRepository,
        ItemsRepository $itemsRepository,
        ProductionAchievementsRepository $productionAchievementsRepository,
        SendAchievementsRepository $sendAchievementsRepository
    ) {
        $this->basesRepository = $basesRepository;
        $this->deliveryOrdersRepository = $deliveryOrdersRepository;
        $this->discardAchievementsRepository = $discardAchievementsRepository;
        $this->itemsRepository = $itemsRepository;
        $this->productionAchievementsRepository = $productionAchievementsRepository;
        $this->sendAchievementsRepository = $sendAchievementsRepository;
    }

    /*
     * 工場履歴の入庫履歴情報を抽出します。
     */
    public function getStockList($baseNumber, $itemNumber, $date)
    {
        $convertedDate = Carbon::parse($date);
        $stockedLotList = $this->productionAchievementsRepository
            ->getAllFactoryStockedRotList(
                $baseNumber,
                $itemNumber,
                $convertedDate->year,
                $convertedDate->month,
                $convertedDate->day
            );

        $stockedList = [];
        foreach ($stockedLotList as $stockedLot) {
            $itemInformation = $this->itemsRepository->getItem($stockedLot->item_number);
            $productionDate = Carbon::create($stockedLot->production_date)->format('ymd');
            $stockedList[] = [
                'item_number' => $itemInformation->item_number,
                'item_name' => $itemInformation->item_name,
                'lot_number' => $productionDate . '-' . $stockedLot->serial_number
                    . '-' . $stockedLot->base_number . $stockedLot->item_number,
                'stocked_count' => $stockedLot->stocked_count,
                'stocked_time' => Carbon::create($stockedLot->stocked_time)->format('Y.m.d H:i')
            ];
        }

        return $stockedList;
    }

    /*
     * 工場履歴の出荷履歴情報を抽出します。
     */
    public function getSendList($baseNumber, $itemNumber, $date)
    {
        $convertedDate = Carbon::parse($date);
        $sentLotList = $this->sendAchievementsRepository
            ->getAllFactorySentRotList(
                $baseNumber,
                $itemNumber,
                $convertedDate->year,
                $convertedDate->month,
                $convertedDate->day
            );

        $sentList = [];
        foreach ($sentLotList as $sentLot) {
            $deliveryOrder = $this->deliveryOrdersRepository
                ->getDeliveryOrder($sentLot->delivery_order_number, ['receive_base_number']);
            $itemInformation = $this->itemsRepository->getItem($sentLot->item_number);
            $baseInformation = $this->basesRepository->getBase($deliveryOrder->receive_base_number);
            $productionDate = Carbon::create($sentLot->production_date)->format('ymd');

            $sentList[] = [
                'item_number' => $itemInformation->item_number,
                'item_name' => $itemInformation->item_name,
                'lot_number' => $productionDate . '-' . $sentLot->serial_number
                    . '-' . $sentLot->base_number . $sentLot->item_number,
                'sent_count' => $sentLot->sent_count,
                'sent_to' => $baseInformation->base_name,
                'sent_time' => Carbon::create($sentLot->sent_time)->format('Y.m.d H:i')
            ];
        }

        return $sentList;
    }

    /*
     * 工場履歴の廃棄履歴情報を抽出します。
     */
    public function getDiscardList($baseNumber, $itemNumber, $date)
    {
        $convertedDate = Carbon::parse($date);
        $discardLotList = $this->discardAchievementsRepository
            ->getAllFactoryDiscardLotList(
                $baseNumber,
                $itemNumber,
                $convertedDate->year,
                $convertedDate->month,
                $convertedDate->day
            );

        $discardList = [];
        foreach ($discardLotList as $discardLot) {
            $itemInformation = $this->itemsRepository->getItem($discardLot->item_number);
            $productionDate = Carbon::create($discardLot->production_date)->format('ymd');
            $baseInformation = $this->basesRepository->getBase($discardLot->discard_base_number);

            if ($baseInformation->base_div === BaseDivision::Factory) {
                $discardList[] = [
                    'item_number' => $itemInformation->item_number,
                    'item_name' => $itemInformation->item_name,
                    'lot_number' => $productionDate . '-' . $discardLot->serial_number
                        . '-' . $discardLot->base_number . $discardLot->item_number,
                    'discard_count' => $discardLot->discard_count,
                    'discard_time' => Carbon::create($discardLot->discard_time)->format('Y.m.d H:i'),
                    'discard_reason' => $discardLot->discard_reason
                ];
            }
        }

        return $discardList;
    }

}
