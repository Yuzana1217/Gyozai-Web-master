<?php

namespace App\Services;

use App\Http\Resources\DeliveryTransform;
use App\Http\Resources\ShopStockTransform;
use App\Repositories\DeliveryOrdersRepository;
use App\Repositories\MoveAchievementsRepository;
use App\Repositories\OpenAchievementsRepository;
use App\Repositories\SafetyStocksRepository;
use App\Repositories\ReceiveAchievementsRepository;
use App\Repositories\VatDiscardAchievementsRepository;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Repositories\DiscardAchievementsRepository;
use App\Repositories\ProductionAchievementsRepository;
use App\Repositories\DiscardOrdersRepository;
use App\Repositories\SendAchievementsRepository;
use Throwable;

class ShopStockService implements ShopStockServiceInterface
{
    private $deliveryOrdersRepository;
    private $receiveAchievementsRepository;
    private $safetyStocksRepository;
    private $openAchievementsRepository;
    private $vatDiscardAchievementsRepository;
    private $moveAchievementsRepository;
    private $discardAchievementsRepository;
    private $productionAchievementsRepository;
    private $discardOrdersRepository;
    private $sendAchievementsRepository;

    public function __construct(
        DeliveryOrdersRepository $deliveryOrdersRepository,
        ReceiveAchievementsRepository $receiveAchievementsRepository,
        SafetyStocksRepository $safetyStocksRepository,
        OpenAchievementsRepository $openAchievementsRepository,
        VatDiscardAchievementsRepository $vatDiscardAchievementsRepository,
        MoveAchievementsRepository $moveAchievementsRepository,
        DiscardAchievementsRepository $discardAchievementsRepository,
        ProductionAchievementsRepository $productionAchievementsRepository,
        DiscardOrdersRepository $discardOrdersRepository,
        SendAchievementsRepository $sendAchievementsRepository
    ) {
        $this->deliveryOrdersRepository = $deliveryOrdersRepository;
        $this->receiveAchievementsRepository = $receiveAchievementsRepository;
        $this->safetyStocksRepository = $safetyStocksRepository;
        $this->openAchievementsRepository = $openAchievementsRepository;
        $this->vatDiscardAchievementsRepository = $vatDiscardAchievementsRepository;
        $this->moveAchievementsRepository = $moveAchievementsRepository;
        $this->discardAchievementsRepository = $discardAchievementsRepository;
        $this->productionAchievementsRepository = $productionAchievementsRepository;
        $this->discardOrdersRepository = $discardOrdersRepository;
        $this->sendAchievementsRepository = $sendAchievementsRepository;
    }

    /*
    * base_numberとitem_numberで店舗在庫を取得する
    */
    public function getShopStocks($baseNumber, $itemNumber)
    {
        // 拠点へ送る在庫をすべて取得する
        $receiverAchievements = $this->receiveAchievementsRepository->getShopStocks($baseNumber, $itemNumber);
        // 他の拠点から移動する在庫をすべて取得する
        $moveAchievementsToBase = $this->moveAchievementsRepository->getMoveAchievements($baseNumber, $itemNumber);

        $moveAchievements = [];

        // 他の拠点へ在庫を移動したか確認する
        foreach ($moveAchievementsToBase as $toAchievement) {
            $lastMoveAchievement = $this->moveAchievementsRepository->getLastMoveAchievement($toAchievement);

            if (empty($lastMoveAchievement)) {
                $moveAchievements[] = $toAchievement;
            }
        }

        $dataShopStocks = $receiverAchievements
            ->merge(collect($moveAchievements))
            ->sortBy('receive_completed_at')
            ->groupBy(function ($shopStock, $key) {
                return createLotNumber(
                    $shopStock->item_number,
                    $shopStock->production_date,
                    $shopStock->serial_number,
                    $shopStock->send_base_number
                );
            })
            ->toArray();

        return ShopStockTransform::listData($dataShopStocks);
    }

    /*
    * 店舗在庫の合計注文数量を取得する
    */
    public function totalOrderQuantity($baseNumber, $itemNumber)
    {
        $shopStocks = $this->getShopStocks($baseNumber, $itemNumber);

        $totalQuantity = array_sum(array_map(function($shopStock) {
                return $shopStock['order_quantity'];
                }, $shopStocks));

        return $totalQuantity;
    }

    /*
    * 店舗在庫の合計安全在庫を取得する
    */
    public function getSafetyStockCount($baseNumber, $itemNumber)
    {
        $safetyStock = $this->safetyStocksRepository->getOldSafetyStock($baseNumber, $itemNumber);

        return !empty($safetyStock) ? $safetyStock->safety_stock_count : 0;
    }

    /*
    * 入荷履歴データを取得する
    */
    public function getReceiveAchievements($baseNumber, $itemNumber, $date)
    {
        $receiveAchievementsHistory = $this->receiveAchievementsRepository
            ->getReceiveAchievementsHistory($baseNumber, $itemNumber, $date)
            ->groupBy(function ($receiveAchievementHistory, $key) {
                return createLotNumber(
                    $receiveAchievementHistory->item_number,
                    $receiveAchievementHistory->production_date,
                    $receiveAchievementHistory->serial_number,
                    $receiveAchievementHistory->send_base_number
                );
            });

        return ShopStockTransform::listDataAchievements($receiveAchievementsHistory);
    }

    /*
    * 開封履歴データを取得する
    */
    public function getOpenAchievements($baseNumber, $itemNumber, $date)
    {
        $openAchievements = $this->openAchievementsRepository
            ->getOpenAchievementsHistory($baseNumber, $itemNumber, $date)
            ->groupBy(function ($openAchievement, $key) {
                return createLotNumber(
                    $openAchievement->item_number,
                    $openAchievement->production_date,
                    $openAchievement->serial_number,
                    $openAchievement->send_base_number
                );
            });

        return ShopStockTransform::listOpenAchievements($openAchievements);
    }

    /*
    * 廃棄履歴データを取得する
    */
    public function getDiscardAchievements($baseNumber, $itemNumber, $date)
    {
        $discardAchievements = $this->receiveAchievementsRepository
            ->getDiscardAchievementsHistory($baseNumber, $itemNumber, $date)
            ->groupBy(function ($discardAchievement, $key) {
                return createLotNumber(
                    $discardAchievement->item_number,
                    $discardAchievement->production_date,
                    $discardAchievement->serial_number,
                    $discardAchievement->send_base_number
                );
            });

        return ShopStockTransform::listDiscardAchievements($discardAchievements);
    }

    /*
    * バット履歴データを取得する
    */
    public function getVatDiscardAchievements($baseNumber, $itemNumber, $date)
    {
        $vatDiscardAchievements = $this->vatDiscardAchievementsRepository
            ->getVatDiscardAchievementsHistory($baseNumber, $itemNumber, $date);

        return ShopStockTransform::listVatDiscardAchievements($vatDiscardAchievements);
    }

    /*
    * 移動履歴データを取得する
    */
    public function getMoveAchievements($baseNumber, $itemNumber, $date)
    {
        $moveAchievements = $this->moveAchievementsRepository
            ->getMoveAchievementsHistory($baseNumber, $itemNumber, $date);

        return ShopStockTransform::listMoveAchievements($moveAchievements);
    }

    /*
    * delivery_order_numberのすべてのsequential_numberを取得する
    */
    public function getSequentialNumbers($dataLotNumber, $baseNumber)
    {
        $receiveSequentialNumbers = $this->receiveAchievementsRepository
            ->getShopStocksByLotNumber($dataLotNumber, $baseNumber)
            ->pluck('sequential_number')
            ->toArray();

        $moveAchievements = $this->moveAchievementsRepository
            ->getMoveAchievementsByDeliveryOrderNumber($dataLotNumber, $baseNumber);

        $moveSequentialNumbers = [];
        foreach ($moveAchievements as $toAchievement) {
            $lastMoveAchievement = $this->moveAchievementsRepository->getLastMoveAchievement($toAchievement);

            if (empty($lastMoveAchievement)) {
                $moveSequentialNumbers[] = $toAchievement->sequential_number;
            }
        }

        return array_merge($receiveSequentialNumbers, $moveSequentialNumbers);
    }

    /*
    * 店舗在庫移動のデータを取得する
    */
    public function getShopStocksByDataLotNumber($request, $dataLotNumber)
    {
        $moveNumber = $this->generateMoveNumber();
        $receiveAchievement =  $this->receiveAchievementsRepository
            ->getShopStocksByLotNumber($dataLotNumber)
            ->first();

        return ShopStockTransform::listDataMoveAchievements(
            $moveNumber,
            $request,
            $receiveAchievement
        );
    }

    /*
     * 次の移動番号を生成する
     */
    private function generateMoveNumber()
    {
        $maxMoveNumber = $this->moveAchievementsRepository->getMaxMoveNumber();

        return is_null($maxMoveNumber) ? 1 : $maxMoveNumber + 1;

    }

    /*
     * 店舗間移動実績データをデータベースに挿入する
     */
    public function createMoveAchievements($moveReceiveAchievements)
    {
        try {
            DB::beginTransaction();
            $listMoveAchievements = [];
            foreach ($moveReceiveAchievements as $moveReceiveAchievement) {
                $listMoveAchievements[] = $this->moveAchievementsRepository->create($moveReceiveAchievement);
            }

            DB::commit();
            createInfoLog('Created new Move Achievements: ', $moveReceiveAchievements);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Create Move Achievements false with error message: ', $error->getMessage());
        } catch (\Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 全て店舗在庫を取得する
     */
    public function getAvailableDiscardShopStocks()
    {
        // 拠点へ送る在庫をすべて取得する
        $receiverAchievements = $this->receiveAchievementsRepository->getAvailableDiscardReceiveAchievements();

        $productionAchievements = $this->productionAchievementsRepository->getAvailableDiscardProductAchievements();

        // 他の拠点から移動する在庫をすべて取得する
        $moveAchievementsToBase = $this->moveAchievementsRepository->getAvailableDiscardMoveAchievements();

        $moveAchievements = [];

        // 他の拠点へ在庫を移動したか確認する
        foreach ($moveAchievementsToBase as $toAchievement) {
            $lastMoveAchievement = $this->moveAchievementsRepository->getLastMoveAchievement($toAchievement);

            if (empty($lastMoveAchievement)) {
                $moveAchievements[] = $toAchievement;
            }
        }

        $dataAchievements = $receiverAchievements
            ->merge($productionAchievements)
            ->merge(collect($moveAchievements))
            ->sortBy('receive_completed_at')
            ->groupBy(
                [
                    function ($dataAchievement, $key) {
                        return createLotNumber(
                            $dataAchievement->item_number,
                            $dataAchievement->production_date,
                            $dataAchievement->serial_number,
                            $dataAchievement->send_base_number
                        );
                    },
                    'base_number'
                ])
            ->toArray();

        return ShopStockTransform::listAllAchievements($dataAchievements);
    }

    /*
     * 廃棄された商品を取得する
     */
    public function getDiscardItems()
    {
        $discardItems = $this->discardAchievementsRepository->getDiscardItems();

        return ShopStockTransform::listDiscardItems(
            $discardItems
                ->groupBy('item_number')
                ->toArray()
        );
    }

    /*
     * 廃棄実績データを取得する
     */
    public function getAllDiscardAchievements($itemNumber, $date)
    {
        $discardAchievements = $this->discardAchievementsRepository
            ->getAllDiscardAchievements($itemNumber, $date)
            ->groupBy(
                [
                    function ($discardAchievement, $key) {
                        return createLotNumber(
                            $discardAchievement->item_number,
                            $discardAchievement->production_date,
                            $discardAchievement->serial_number,
                            $discardAchievement->send_base_number
                        );
                    },
                    'discard_base_number'
                ])
            ->toArray();

        return ShopStockTransform::listDiscardHistories($discardAchievements);
    }

    /*
     * すべての入荷ロット番号を取得する
     */
    public function getAvailableLotNumbers()
    {
        $achievements = $this->productionAchievementsRepository
            ->getAvailableLotNumbers()
            ->groupBy(function ($achievement, $key) {
                return createLotNumber(
                    $achievement->item_number,
                    $achievement->production_date,
                    $achievement->serial_number,
                    $achievement->send_base_number
                );
            })
            ->toArray();

        return ShopStockTransform::listReceiveLotNumber($achievements);
    }

    /*
     * ロット番号で店舗在庫を取得する
     */
    public function getShopStocksByLotNumber($request)
    {
        $receiverAchievements = $this->receiveAchievementsRepository
            ->getAchievementsByLotNumber($request);
        $productionAchievements = $this->productionAchievementsRepository
            ->getAchievementsByLotNumber($request);
        $moveAchievementsToBase = $this->moveAchievementsRepository
            ->getMoveAchievementsByLotNumber($request);

        $moveAchievements = [];

        foreach ($moveAchievementsToBase as $toAchievement) {
            $lastMoveAchievement = $this->moveAchievementsRepository->getLastMoveAchievement($toAchievement);

            if (empty($lastMoveAchievement)) {
                $moveAchievements[] = $toAchievement;
            }
        }

        $dataAchievements = $receiverAchievements
            ->merge($productionAchievements)
            ->merge(collect($moveAchievements))
            ->sortBy('base_dive')
            ->groupBy('base_number')
            ->toArray();

        return ShopStockTransform::listAchievementsQuantity($dataAchievements);
    }

    /*
     * 製造指示番号で店舗在庫を廃棄する
     */
    public function discardShopStocksByProductionOrderNumber($productionDate, $serialNumber, $baseNumber)
    {
        $now = Carbon::now();
        $productionAchievement = $this->productionAchievementsRepository
            ->getProductionAchievementByNumber($productionDate, $serialNumber, $baseNumber);

        try {
            $discardAchievement = $this->discardOrdersRepository->create([
                'discard_order_number' => $this->generateDiscardOrderNumber(),
                'production_date' => $productionAchievement->production_date,
                'serial_number' => $productionAchievement->serial_number,
                'base_number' => $productionAchievement->base_number,
                'ordered_at' => $now,
                'creator' => '00',
                'created_at' => $now,
                'updater' => null,
                'updated_at' => null,
            ]);

            createInfoLog('Discard Achievements: ', $discardAchievement->toArray());

            // TODO 廃棄通知をプッシュ

            return true;
        } catch (QueryException $error) {
            createErrorLog('Discard Achievements false with error message: ', $error->getMessage());
        } catch(\Throwable $throwable) {
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 次の廃棄指示番号を生成する
     */
    private function generateDiscardOrderNumber()
    {
        $maxDiscardNumber = $this->discardOrdersRepository->getMaxDiscardOrderNumber();

        return is_null($maxDiscardNumber) ? 1 : $maxDiscardNumber + 1;

    }

    /*
     * 商品番号で出荷入荷指示データを取得する
     */
    public function getDeliveryByItemNumber($itemNumber, $date)
    {
        $deliveryOrder = $this->deliveryOrdersRepository->getDeliveryByItemNumber($itemNumber, $date);

        return DeliveryTransform::deliveryOrders($deliveryOrder);
    }

    public function getSendAchievementsByItemNumber($itemNumber, $date)
    {
        $sendAchievements = $this->sendAchievementsRepository
            ->getSendAchievementsByItemNumber($itemNumber, $date)
            ->groupBy(
                [
                    function ($sendAchievement, $key) {
                        return createLotNumber(
                            $sendAchievement->item_number,
                            $sendAchievement->production_date,
                            $sendAchievement->serial_number,
                            $sendAchievement->send_base_number
                        );
                    },
                    'base_number'
                ])
            ->toArray();

        return DeliveryTransform::deliveryAchievements($sendAchievements);
    }

    public function getSentAchievementsByItemNumber($itemNumber, $date)
    {
        $receiveAchievements = $this->receiveAchievementsRepository
            ->getReceiveAchievementsByItemNumber($itemNumber, $date)
            ->groupBy(
                [
                    function ($receiveAchievement, $key) {
                        return createLotNumber(
                            $receiveAchievement->item_number,
                            $receiveAchievement->production_date,
                            $receiveAchievement->serial_number,
                            $receiveAchievement->send_base_number
                        );
                    },
                    'base_number'
                ])
            ->toArray();

        return DeliveryTransform::deliveryAchievements($receiveAchievements);
    }

    /*
     * 出荷指示番号で配送削除リクエスト要求を処理します
     */
    public function deleteDeliveryOrders($deliveryOrderNumber)
    {
        try {
            DB::beginTransaction();
            $now = Carbon::now();
            $this->deliveryOrdersRepository->cancelDeliveryOrders($deliveryOrderNumber, $now);
            $deliveryOrder = $this->deliveryOrdersRepository
                ->findWhere(['delivery_order_number' => $deliveryOrderNumber])
                ->first()
                ->toArray();

            if (!empty($deliveryOrder['send_completed_at'])) {
                $this->sendAchievementsRepository->cancelSendAchievements($deliveryOrderNumber, $now);

                $sendAchievements = $this->sendAchievementsRepository
                    ->findWhere(['delivery_order_number' => $deliveryOrderNumber])
                    ->toArray();
            }

            DB::commit();
            createInfoLog('Discard Delivery Orders: ', $deliveryOrder);
            if (isset($sendAchievements)) {
                createInfoLog('Discard Send Achievements: ', $sendAchievements);
            }
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Discard Achievements false with error message: ', $error->getMessage());
        } catch(\Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * バット廃棄情報保存
     */
    public function updateVatDiscard($vatDiscardNumber, $vatDiscardQuantity)
    {
        try {
            DB::beginTransaction();

            $this->vatDiscardAchievementsRepository->updateVatDiscard($vatDiscardNumber, $vatDiscardQuantity);

            DB::commit();

            $logVariable = 'Vat Discard Number:' . $vatDiscardNumber . ', quantity: ' . $vatDiscardQuantity;
            createInfoLog('Vat Discard Update: ', $logVariable);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Update Vat Discard Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }
}
