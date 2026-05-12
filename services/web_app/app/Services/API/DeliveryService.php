<?php

namespace App\Services\API;

use App\Repositories\BasesRepository;
use App\Repositories\DeliveryOrdersRepository;
use App\Repositories\ItemsRepository;
use App\Repositories\ProductionAchievementsRepository;
use App\Repositories\ReceiveAchievementRepository;
use App\Repositories\SendAchievementsRepository;
use App\Traits\Notification;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

class DeliveryService implements DeliveryServiceInterface
{

    use Notification;

    private $basesRepository;
    private $deliveryOrdersRepository;
    private $itemsRepository;
    private $productionAchievementsRepository;
    private $receiveAchievementsRepository;
    private $sendAchievementsRepository;

    public function __construct(
        BasesRepository $basesRepository,
        DeliveryOrdersRepository $deliveryOrdersRepository,
        ItemsRepository $itemsRepository,
        ProductionAchievementsRepository $productionAchievementsRepository,
        ReceiveAchievementRepository $receiveAchievementRepository,
        SendAchievementsRepository $sendAchievementsRepository
    ) {
        $this->basesRepository = $basesRepository;
        $this->deliveryOrdersRepository = $deliveryOrdersRepository;
        $this->itemsRepository = $itemsRepository;
        $this->productionAchievementsRepository = $productionAchievementsRepository;
        $this->receiveAchievementsRepository = $receiveAchievementRepository;
        $this->sendAchievementsRepository = $sendAchievementsRepository;
    }

    /*
     * データベースから出荷指示一覧を抽出
     */
    public function getSendList($baseNumber)
    {
        $this->deliveryOrdersRepository->readDeliveryOrder($baseNumber);
        return $this->getSendListContent($baseNumber);
    }

    public function getSendListContent($baseNumber)
    {
        $sendList = $this->deliveryOrdersRepository->getSendList(
            $baseNumber,
            [
                'delivery_order_number',
                'production_date',
                'serial_number',
                'order_quantity',
                'send_base_number',
                'receive_base_number',
            ]
        );

        foreach ($sendList as $deliveryOrder)
        {
            $itemInformation = $this->productionAchievementsRepository
                ->getItemInfo(
                    $deliveryOrder->production_date,
                    $deliveryOrder->serial_number,
                    $deliveryOrder->send_base_number,
                    [
                        'items.item_number as item_number',
                        'items.item_name as item_name'
                    ]
                );
            $baseInformation = $this->basesRepository
                ->getBase(
                    $deliveryOrder->receive_base_number,
                    ['base_name']
                );
            if (!$itemInformation || !$baseInformation) { return []; }

            $deliveryOrder->receive_base_name = $baseInformation->base_name;
            $deliveryOrder->item_number = $itemInformation->item_number;
            $deliveryOrder->item_name = $itemInformation->item_name;
            $deliveryOrder->sent_list = $this->sendAchievementsRepository
                ->getSentItem(
                    $deliveryOrder->delivery_order_number,
                    [
                        'production_date',
                        'serial_number',
                        'send_base_number as base_number',
                        'item_number',
                        'sequential_number',
                    ]
                );
        }

        return $sendList;
    }

    /*
     * データベースに出荷実績データを保存
     */
    public function storeSendList($baseNumber, $deliveryOrderNumber, $packageNumberList)
    {
        try {
            DB::beginTransaction();

            if (count($packageNumberList) === 0) {
                throw new \Exception('List package is empty: ' . $deliveryOrderNumber);
            }

            if (!$this->deliveryOrdersRepository
                ->checkValidDeliverySendOrder($deliveryOrderNumber, $baseNumber)) {
                throw new \Exception('Invalid Delivery order number: ' . $deliveryOrderNumber);
            }

            $deliveryOrder = $this->deliveryOrdersRepository->getDeliveryOrder($deliveryOrderNumber);
            $sentItemCount = $this->sendAchievementsRepository->getSentItem($deliveryOrderNumber)->count();
            $requestedPackageCount = count($packageNumberList);

            if ($sentItemCount + $requestedPackageCount > (int) $deliveryOrder->order_quantity) {
                throw new \Exception('Over package number');
            }

            $now = Carbon::now();
            $sendAchievementList = [];
            $lotItemNumber = '';

            foreach ($packageNumberList as $packageNumber)
            {
                $sendAchievementInfo = explode('-', $packageNumber);
                $lotProductionDate = Carbon::createFromFormat('ymd', $sendAchievementInfo[0])->toDateString();
                $lotSerialNumber = $sendAchievementInfo[1];
                $lotBaseNumber = str_split($sendAchievementInfo[2], 2)[0];
                $lotItemNumber = str_split($sendAchievementInfo[2], 2)[1];
                $lotSequentialNumber = $sendAchievementInfo[3];

                if ($deliveryOrder->production_date !== $lotProductionDate
                    || $deliveryOrder->serial_number !== $lotSerialNumber
                    || $deliveryOrder->send_base_number !== $lotBaseNumber
                    || !$this->checkSendPackageInformation(
                            $lotProductionDate,
                            $lotSerialNumber,
                            $lotBaseNumber,
                            $lotItemNumber,
                            $lotSequentialNumber)) {
                    throw new \Exception('Package number list is invalid: ' . $packageNumber);
                }

                $sendAchievement = $this->sendAchievementsRepository->create([
                    'delivery_order_number' => $deliveryOrderNumber,
                    'production_date' => $lotProductionDate,
                    'serial_number' => $lotSerialNumber,
                    'send_base_number' => $lotBaseNumber,
                    'item_number' => $lotItemNumber,
                    'sequential_number' =>$lotSequentialNumber,
                    'canceled_at' => null,
                    'creator' => $baseNumber,
                    'created_at' => $now->toDateTimeString(),
                    'updater' => null,
                    'updated_at' => null,
                ]);

                $sendAchievementList[] = $sendAchievement;
            }

            if ($sentItemCount + $requestedPackageCount === (int) $deliveryOrder->order_quantity)
            {
                $this->deliveryOrdersRepository->updateDeliveryOrder(
                    $deliveryOrderNumber,
                    [
                        'send_completed_at' => $now->toDateTimeString(),
                        'updater' => $baseNumber,
                        'updated_at' => $now->toDateTimeString()
                    ]
                );

                $baseInformation = $this->basesRepository->getBase($baseNumber, ['base_name']);
                $itemInformation = $this->itemsRepository->getItem($lotItemNumber);
                $notificationBody = $baseInformation->base_name . 'から'
                    . $itemInformation->item_name . '＞が' . $deliveryOrder->order_quantity
                    . '袋' . $now->format('Y年m月d日') . 'に入荷予定となりました。';

                $this->sendNotification(
                    '入荷予定が追加されました',
                    $notificationBody,
                    $deliveryOrder->receive_base_number,
                    'receive'
                );
            }

            DB::commit();
            createInfoLog('Sent Item: ', $sendAchievementList);

            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Sent Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    private function checkSendPackageInformation(
        $productionDate,
        $serialNumber,
        $baseNumber,
        $itemNumber,
        $sequentialNumber
    ) {
        if($this->productionAchievementsRepository->findWhere([
            [ 'production_date', '=', $productionDate ],
            [ 'serial_number', '=', $serialNumber ],
            [ 'base_number', '=', $baseNumber ],
            [ 'item_number', '=', $itemNumber ],
            [ 'sequential_number', '=', $sequentialNumber ]
        ])->count() === 0) {
            return false;
        }

        if($this->sendAchievementsRepository->findWhere([
            [ 'production_date', '=', $productionDate ],
            [ 'serial_number', '=', $serialNumber ],
            [ 'send_base_number', '=', $baseNumber ],
            [ 'item_number', '=', $itemNumber ],
            [ 'sequential_number', '=', $sequentialNumber ],
            [ 'canceled_at', '=', null ]
        ])->count() !== 0) {
            return false;
        }

        return true;
    }

    /*
     * データベースから入荷予定一覧を抽出
     */
    public function getReceiveList($baseNumber)
    {
        $receiveList = $this->deliveryOrdersRepository->getReceiveList(
            $baseNumber,
            [
                'delivery_order_number',
                'production_date',
                'serial_number',
                'order_quantity',
                'send_base_number',
                'receive_base_number',
            ]
        );

        foreach ($receiveList as $deliveryOrder)
        {
            $itemInformation = $this->productionAchievementsRepository
                ->getItemInfo(
                    $deliveryOrder->production_date,
                    $deliveryOrder->serial_number,
                    $deliveryOrder->send_base_number,
                    [
                        'items.item_number as item_number',
                        'items.item_name as item_name'
                    ]
                );

            $deliveryOrder->item_number = $itemInformation->item_number;
            $deliveryOrder->item_name = $itemInformation->item_name;

            $deliveryOrder->receive_list = $this->receiveAchievementsRepository
                ->getReceiveItem(
                    $deliveryOrder->delivery_order_number,
                    [
                        'production_date',
                        'serial_number',
                        'send_base_number as base_number',
                        'item_number',
                        'sequential_number',
                    ]
                );
        }

        return $receiveList;
    }

    /*
     * データベースに入荷実績データを保存
     */
    public function storeReceiveList($baseNumber, $deliveryOrderNumber, $packageNumberList)
    {
        try {
            DB::beginTransaction();

            if (count($packageNumberList) === 0) {
                throw new \Exception('List package is empty: ' . $deliveryOrderNumber);
            }

            if (!$this->deliveryOrdersRepository
                ->checkValidDeliveryReceiveOrder($deliveryOrderNumber, $baseNumber)) {
                throw new \Exception('Invalid Delivery order number: ' . $deliveryOrderNumber);
            }

            $deliveryOrder = $this->deliveryOrdersRepository->getDeliveryOrder($deliveryOrderNumber);
            $receiveItemCount = $this->receiveAchievementsRepository->count(['delivery_order_number' => $deliveryOrderNumber]);
            $requestedPackageCount = count($packageNumberList);

            if ($receiveItemCount + $requestedPackageCount > (int) $deliveryOrder->order_quantity) {
                throw new \Exception('Over package number');
            }

            $now = Carbon::now();
            $receiveAchievementList = [];

            foreach ($packageNumberList as $packageNumber) {
                $receiveAchievementInfo = explode('-', $packageNumber);
                $lotProductionDate = Carbon::createFromFormat('ymd', $receiveAchievementInfo[0])->toDateString();
                $lotSerialNumber = $receiveAchievementInfo[1];
                $lotBaseNumber = str_split($receiveAchievementInfo[2], 2)[0];
                $lotItemNumber = str_split($receiveAchievementInfo[2], 2)[1];
                $lotSequentialNumber = $receiveAchievementInfo[3];

                if ($deliveryOrder->production_date !== $lotProductionDate
                    || $deliveryOrder->serial_number !== $lotSerialNumber
                    || $deliveryOrder->send_base_number !== $lotBaseNumber
                    || !$this->checkReceivePackageInformation(
                            $deliveryOrderNumber,
                            $lotProductionDate,
                            $lotSerialNumber,
                            $lotBaseNumber,
                            $lotItemNumber,
                            $lotSequentialNumber)) {
                    throw new \Exception('Package number list is invalid: ' . $packageNumber);
                }

                $receiveAchievement = $this->receiveAchievementsRepository->create([
                    'delivery_order_number' => $deliveryOrderNumber,
                    'production_date' => $lotProductionDate,
                    'serial_number' => $lotSerialNumber,
                    'send_base_number' => $lotBaseNumber,
                    'item_number' => $lotItemNumber,
                    'sequential_number' => $lotSequentialNumber,
                    'creator' => $baseNumber,
                    'created_at' => $now->toDateTimeString(),
                    'updater' => null,
                    'updated_at' => null,
                ]);
                $receiveAchievementList[] = $receiveAchievement;
            }

            if ($receiveItemCount + $requestedPackageCount === (int) $deliveryOrder->order_quantity) {
                $this->deliveryOrdersRepository->receiveCompleted($baseNumber, $deliveryOrderNumber);
            }

            DB::commit();

            createInfoLog('Receive Item: ', $receiveAchievementList);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Receive Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    private function checkReceivePackageInformation(
        $deliveryOrderNumber,
        $productionDate,
        $serialNumber,
        $baseNumber,
        $itemNumber,
        $sequentialNumber
    ) {
        if($this->sendAchievementsRepository->findWhere([
            [ 'delivery_order_number', '=', $deliveryOrderNumber ],
            [ 'production_date', '=', $productionDate ],
            [ 'serial_number', '=', $serialNumber ],
            [ 'send_base_number', '=', $baseNumber ],
            [ 'item_number', '=', $itemNumber ],
            [ 'sequential_number', '=', $sequentialNumber ],
            [ 'canceled_at', '=', null ]
        ])->count() === 0) {
            return false;
        }

        if($this->receiveAchievementsRepository->findWhere([
            [ 'production_date', '=', $productionDate ],
            [ 'serial_number', '=', $serialNumber ],
            [ 'send_base_number', '=', $baseNumber ],
            [ 'item_number', '=', $itemNumber ],
            [ 'sequential_number', '=', $sequentialNumber ],
        ])->count() !== 0) {
            return false;
        }

        return true;
    }

}
