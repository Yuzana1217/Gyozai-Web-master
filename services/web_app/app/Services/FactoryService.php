<?php

namespace App\Services;

use App\Http\Resources\LogTransform;
use App\Repositories\BasesRepository;
use App\Repositories\DeliveryOrdersRepository;
use App\Repositories\DiscardAchievementsRepository;
use App\Repositories\DiscardOrdersRepository;
use App\Repositories\HandlingItemsRepository;
use App\Repositories\ItemsRepository;
use App\Repositories\ProductionAchievementsRepository;
use App\Repositories\ProductionOrdersRepository;
use App\Repositories\SafetyStocksRepository;
use App\Repositories\SendAchievementsRepository;
use App\Traits\Notification;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

class FactoryService implements FactoryServiceInterface
{
    use Notification;

    private $basesRepository;
    private $deliveryOrdersRepository;
    private $discardAchievementsRepository;
    private $discardOrdersRepository;
    private $handlingItemsRepository;
    private $itemsRepository;
    private $productionAchievementsRepository;
    private $productionOrdersRepository;
    private $safetyStocksRepository;
    private $sendAchievementsRepository;

    private $commonService;

    public function __construct(
        BasesRepository $basesRepository,
        DeliveryOrdersRepository $deliveryOrdersRepository,
        DiscardAchievementsRepository $discardAchievementsRepository,
        DiscardOrdersRepository $discardOrdersRepository,
        HandlingItemsRepository $handlingItemsRepository,
        ItemsRepository $itemsRepository,
        ProductionAchievementsRepository $productionAchievementsRepository,
        ProductionOrdersRepository $productionOrdersRepository,
        SafetyStocksRepository $safetyStocksRepository,
        SendAchievementsRepository $sendAchievementsRepository,

        CommonServiceInterface $commonService
    ) {
        $this->basesRepository = $basesRepository;
        $this->deliveryOrdersRepository = $deliveryOrdersRepository;
        $this->discardAchievementsRepository = $discardAchievementsRepository;
        $this->discardOrdersRepository = $discardOrdersRepository;
        $this->handlingItemsRepository = $handlingItemsRepository;
        $this->itemsRepository = $itemsRepository;
        $this->productionAchievementsRepository = $productionAchievementsRepository;
        $this->productionOrdersRepository = $productionOrdersRepository;
        $this->safetyStocksRepository = $safetyStocksRepository;
        $this->sendAchievementsRepository = $sendAchievementsRepository;

        $this->commonService = $commonService;
    }

    /*
     * 製造指示データをデータベースに挿入します
     */
    public function createFactoryOrder($requestData)
    {
        try {
            DB::beginTransaction();

            $packagePerLot = $this->itemsRepository->getItem($requestData['item_number'])->package_per_lot;

            $factoryOrder = $this->productionOrdersRepository->create([
                'production_order_number' => $this->generateProductionOrderNumber(),
                'base_number' => $requestData['base_number'],
                'item_number' => $requestData['item_number'],
                'order_quantity' => $requestData['lot_number'] * $packagePerLot + $requestData['package_number'],
                'ordered_at' => Carbon::createFromFormat('Y.m.d', $requestData['ordered_at'])->startOfDay(),
                'read_at' => null,
                'completed_at' => null,
                'canceled_at' => null,
                'creator' => '00',
                'created_at' => Carbon::now(),
                'updater' => null,
                'updated_at' => null,
            ]);

            DB::commit();

            $itemInformation = $this->itemsRepository->getItem($factoryOrder->item_number);
            $notificationBody = $itemInformation->item_name. 'を' . $requestData['lot_number']
                . 'ロット' . $requestData['package_number'] . '袋'
                . $factoryOrder->ordered_at->format('Y年m月d日') . 'に製造してください。';

            $this->sendNotification(
                '製造指示が出ました',
                $notificationBody,
                $requestData['base_number'],
                'order'
            );

            createInfoLog('Created new Factory Order: ', LogTransform::factoryOrderData($factoryOrder));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Create Factory Order false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 次の製造指示番号を生成します。
     */
    private function generateProductionOrderNumber()
    {
        return (int) DB::table('production_orders')
                ->max('production_order_number') + 1;
    }

    /*
     * 「工場の商品」をデータベースから取得します。
     */
    public function getFactoryOrderList($factoryNumber, $itemNumber)
    {
        $factoryOrderList = $this->productionOrdersRepository
            ->getFactoryOrderList(
                $factoryNumber,
                $itemNumber,
                [
                    'production_order_number',
                    'item_number',
                    'order_quantity',
                    'ordered_at',
                    'read_at',
                ]
            );

        foreach ($factoryOrderList as $factoryOrder)
        {
            $itemInformation = $this->itemsRepository->getItem($factoryOrder->item_number);
            $factoryOrder->item_name = $itemInformation->item_name;
            $factoryOrder->package_per_lot = $itemInformation->package_per_lot;
        }

        return $factoryOrderList;
    }

    /*
     * 製造指示の取消日時を更新します。
     */
    public function cancelFactoryOrder($requestData)
    {
        try {
            DB::beginTransaction();
            $this->productionOrdersRepository->cancelOrder($requestData['production_order_number']);
            $factoryOrder = $this->productionOrdersRepository->getOrder($requestData['production_order_number']);
            DB::commit();
            createInfoLog('Cancel Factory Order successful: ', LogTransform::factoryOrderData($factoryOrder));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Cancel Factory Order false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }
        return false;
    }

    /*
     * 「在庫一覧」をデータベースから取得します。
     */
    public function getFactoryStockedList($factoryNumber, $itemNumber){
        $stockedRotList = $this->commonService->getFactoryStockedItemRotList($factoryNumber, $itemNumber);
        $currentStockList = [];

        foreach ($stockedRotList as $stockedRot)
        {
            $itemInformation = $this->itemsRepository->getItem($stockedRot->item_number);
            $discardOrderCount = $this->discardOrdersRepository->findWhere([
                ['production_date', '=', $stockedRot->production_date],
                ['serial_number', '=', $stockedRot->serial_number],
                ['base_number', '=', $stockedRot->base_number],
            ])->count();
            $productionDate = Carbon::create($stockedRot->production_date)->format('ymd');
            $stockedTime = Carbon::parse($stockedRot->stocked_time);
            $expiredAt = Carbon::parse($stockedRot->stocked_time)
                ->addDays($itemInformation->freshness_days)->startOfDay();

            $currentStockList[] = [
                'item_number' => $itemInformation->item_number,
                'item_name' => $itemInformation->item_name,
                'lot_number' => $productionDate . '-' . $stockedRot->serial_number
                    . '-' . $stockedRot->base_number . $stockedRot->item_number,
                'current_count' => $stockedRot->current_count,
                'expired_at' => $expiredAt->format('Y.m.d'),
                'is_expired' => $expiredAt <= Carbon::now(),
                'is_discard' => $discardOrderCount !== 0,
                'stocked_time' => $stockedTime->format('Y.m.d H:i'),
                'sent_count' => $stockedRot->sent_count,
            ];
        }

        return $currentStockList;
    }

    /*
     * 在庫合計を取得します。
     */
    public function getCurrentStockedCount($factoryNumber, $itemNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        $stockedCount = $this->productionAchievementsRepository->findWhere([
            ['production_date', '>', $timePoint],
            ['base_number', '=', $factoryNumber],
            ['item_number', '=', $itemNumber]
        ])->count();

        $sendCount = $this->sendAchievementsRepository->findWhere([
            ['production_date', '>', $timePoint],
            ['send_base_number', '=', $factoryNumber],
            ['item_number', '=', $itemNumber],
            ['canceled_at', '=', null]
        ])->count();

        $discardedCount = $this->discardAchievementsRepository->findWhere([
            ['production_date', '>', $timePoint],
            ['base_number', '=', $factoryNumber],
            ['item_number', '=', $itemNumber],
            ['discard_base_number', '=', $factoryNumber]
        ])->count();

        return $stockedCount - $sendCount - $discardedCount;
    }

    /*
     * 安全在庫数を取得します。
     */
    public function getSafetyStockCount($factoryNumber, $itemNumber)
    {
        $safetyStock = $this->safetyStocksRepository->getOldSafetyStock($itemNumber, $factoryNumber);
        return $safetyStock ? $safetyStock->safety_stock_count : 0;
    }

    public function getSendAvailableShopList($itemNumber)
    {
        return $this->handlingItemsRepository
            ->getSendAvailableShopList($itemNumber, [
                'bases.base_number as base_number',
                'bases.base_name as base_name'
            ]);
    }

    /*
     * 出荷指示をデータベースに保存します。
     */
    public function createFactorySend($sendData)
    {
        try {
            DB::beginTransaction();

            $lotInformation = explode('-', $sendData['lot_number']);
            $productionDate = Carbon::createFromFormat('ymd', $lotInformation[0])
                ->toDateString();
            $maxQuantitySendAvailable = $this->countCurrentStockedInFactoryWithLotNumber(
                $sendData['base_number'],
                $sendData['lot_number']
            );
            $totalSend = 0;

            foreach ($sendData['shops'] as $sendToShop) {
                if (array_key_exists('send_all', $sendToShop)) {
                    $factorySend = $this->deliveryOrdersRepository->create([
                        'delivery_order_number' => $this->generateDeliveryOrderNumber(),
                        'production_date' => $productionDate,
                        'serial_number' => $lotInformation[1],
                        'send_base_number' => $sendData['base_number'],
                        'order_quantity' => $maxQuantitySendAvailable,
                        'receive_base_number' => $sendToShop['receive_base_number'],
                        'ordered_at' => Carbon::createFromFormat('Y.m.d', $sendToShop['ordered_at'])->startOfDay(),
                        'read_at' => null,
                        'send_completed_at' => null,
                        'receive_completed_at' => null,
                        'canceled_at' => null,
                        'creator' => '00',
                        'created_at' => Carbon::now(),
                        'updater' => null,
                        'updated_at' => null,
                    ]);
                    DB::commit();

                    $baseInformation = $this->basesRepository->getBase($factorySend->receive_base_number, ['base_name']);
                    $itemInformation = $this->itemsRepository->getItem(str_split($lotInformation[2], 2)[1]);
                    $notificationBody = $baseInformation->base_name . 'へ' . $itemInformation->item_name
                        . 'を' . $factorySend->order_quantity . '袋' . $factorySend->ordered_at->format('Y年m月d日') . 'に出荷してください。';

                    $this->sendNotification(
                        '出荷指示が出ました',
                        $notificationBody,
                        $factorySend->send_base_number,
                        'send'
                    );

                    createInfoLog('Created new Factory Send: ', $factorySend);
                    return true;
                }

                $totalSend += (int) $sendToShop['order_quantity'];
            }

            if ( $totalSend > $maxQuantitySendAvailable ) {
                throw new \Exception('Total send is invalid, total:' . $totalSend);
            }

            $factorySendList = [];
            foreach ($sendData['shops'] as $sendToShop)
            {
                if ((int) $sendToShop['order_quantity'] === 0) { continue;}

                $factorySend = $this->deliveryOrdersRepository->create([
                    'delivery_order_number' => $this->generateDeliveryOrderNumber(),
                    'production_date' => $productionDate,
                    'serial_number' => $lotInformation[1],
                    'send_base_number' => $sendData['base_number'],
                    'order_quantity' => $sendToShop['order_quantity'],
                    'receive_base_number' => $sendToShop['receive_base_number'],
                    'ordered_at' => Carbon::createFromFormat('Y.m.d', $sendToShop['ordered_at'])->startOfDay(),
                    'read_at' => null,
                    'send_completed_at' => null,
                    'receive_completed_at' => null,
                    'canceled_at' => null,
                    'creator' => '00',
                    'created_at' => Carbon::now(),
                    'updater' => null,
                    'updated_at' => null,
                ]);
                $factorySendList[] = $factorySend;

                $baseInformation = $this->basesRepository->getBase($factorySend->receive_base_number, ['base_name']);
                $itemInformation = $this->itemsRepository->getItem(str_split($lotInformation[2], 2)[1]);
                $notificationBody = $baseInformation->base_name . 'へ' . $itemInformation->item_name
                    . 'を' . $factorySend->order_quantity . '袋' . $factorySend->ordered_at->format('Y年m月d日') . 'に出荷してください。';

                $this->sendNotification(
                    '出荷指示が出ました',
                    $notificationBody,
                    $factorySend->send_base_number,
                    '/factory/send/list'
                );
            }

            DB::commit();
            createInfoLog('Created new Factory Send: ', $factorySendList);

            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Create Factory Send false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 次の出荷指示番号を生成します。
     */
    private function generateDeliveryOrderNumber()
    {
        return (int) DB::table('delivery_orders')
                ->max('delivery_order_number') + 1;
    }

    private function countCurrentStockedInFactoryWithLotNumber($factoryNumber, $lotNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->toDateString();

        $lotInformation = explode('-', $lotNumber);
        $productionDate = Carbon::createFromFormat('ymd', $lotInformation[0])
            ->toDateString();
        $serialNumber = $lotInformation[1];
        $baseNumber = str_split($lotInformation[2], 2)[0];
        $itemNumber = str_split($lotInformation[2], 2)[1];

        $stockedCount = $this->productionAchievementsRepository->findWhere([
            ['production_date', '>', $timePoint],
            ['production_date', '=', $productionDate],
            ['serial_number', '=', $serialNumber],
            ['base_number', '=', $baseNumber],
            ['item_number', '=', $itemNumber]
        ])->count();

        $sendCount = $this->sendAchievementsRepository->findWhere([
            ['production_date', '>', $timePoint],
            ['production_date', '=', $productionDate],
            ['serial_number', '=', $serialNumber],
            ['send_base_number', '=', $factoryNumber],
            ['item_number', '=', $itemNumber],
            ['canceled_at', '=', null]
        ])->count();

        $discardedCount = $this->discardAchievementsRepository->findWhere([
            ['production_date', '>', $timePoint],
            ['production_date', '=', $productionDate],
            ['serial_number', '=', $serialNumber],
            ['base_number', '=', $baseNumber],
            ['item_number', '=', $itemNumber],
            ['discard_base_number', '=', $factoryNumber]
        ])->count();

        return $stockedCount - $sendCount - $discardedCount;
    }

    /*
     * 出荷指示一覧を取得します。
     */
    public function getSendList($baseNumber, $itemNumber)
    {
        $itemInformation = $this->itemsRepository->getItem($itemNumber);

        $sendList = $this->deliveryOrdersRepository
            ->getSendListWithBaseAndItemNumber(
                $baseNumber,
                $itemNumber,
                [
                    'delivery_orders.delivery_order_number as delivery_order_number',
                    'production_achievements.production_date as production_date',
                    'production_achievements.serial_number as serial_number',
                    'production_achievements.base_number as base_number',
                    'production_achievements.item_number as item_number',
                    'delivery_orders.receive_base_number as receive_base_number',
                    'delivery_orders.order_quantity as order_quantity',
                    'delivery_orders.ordered_at as ordered_at',
                    'delivery_orders.read_at as read_at'
                ]
            );

        $factorySendList = [];

        foreach ($sendList as $send)
        {
            $receiveBaseInformation = $this->basesRepository->getBase($send->receive_base_number);
            $lotNumber = Carbon::create($send->production_date)->format('ymd')
                . '-' . $send->serial_number . '-' . $send->base_number . $send->item_number;

            $factorySendList[] = [
                'delivery_order_number' => $send->delivery_order_number,
                'item_number' => $itemInformation->item_number,
                'item_name' => $itemInformation->item_name,
                'lot_number' => $lotNumber,
                'send_quantity' => $send->order_quantity,
                'receive_base_name' => $receiveBaseInformation->base_name,
                'ordered_at' => Carbon::parse($send->ordered_at)->format('Y.m.d'),
                'is_read' => $send->read_at !== null ? __('factory.screen.send.send_list.is_read') : ''
            ];
        }

        return $factorySendList;
    }

    /*
     * 出荷指示を取消リクエスト要求を処理します
     */
    public function cancelFactorySend($deliveryOrderNumber)
    {
        try {
            DB::beginTransaction();
            $now = Carbon::now();
            $this->deliveryOrdersRepository->cancelDeliveryOrders($deliveryOrderNumber,$now);
            $this->sendAchievementsRepository->cancelSendAchievements($deliveryOrderNumber, $now);

            $factorySend = $this->deliveryOrdersRepository->findWhere([
                ['delivery_order_number', '=', $deliveryOrderNumber]
            ])->first();

            DB::commit();
            createInfoLog('Cancel Factory Send successful: ', $factorySend);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Cancel Factory Send false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }
        return false;
    }

}
