<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use App\Http\Resources\LogTransform;
use App\Http\Resources\ItemTransform;
use App\Repositories\ItemsRepository;
use App\Repositories\SafetyStocksRepository;
use App\Repositories\HandlingItemsRepository;

class ItemService implements ItemServiceInterface
{

    private $handlingItemsRepository;
    private $itemsRepository;
    private $safetyStocksRepository;

    public function __construct(
        HandlingItemsRepository $handlingItemsRepository,
        ItemsRepository $itemsRepository,
        SafetyStocksRepository $safetyStocksRepository
    ) {
        $this->handlingItemsRepository = $handlingItemsRepository;
        $this->itemsRepository = $itemsRepository;
        $this->safetyStocksRepository = $safetyStocksRepository;
    }

    /*
    * 商品を作成する
    */
    public function createItem($requestData)
    {
        try {
            DB::beginTransaction();
            $now = Carbon::now();

            $item = $this->itemsRepository->create([
                'item_number' => $requestData['item_number'],
                'start_datetime' => $now,
                'end_datetime' => null,
                'item_name' => $requestData['item_name'],
                'freshness_days' => $requestData['freshness_days'],
                'weight' => $requestData['weight'],
                'package_per_lot' => $requestData['package_per_lot'],
                'parent_item_number' => null,
                'creator' => '00',
                'created_at' => $now,
                'updater' => null,
                'updated_at' => null,
            ]);

            $safetyStocks = [];

            foreach (!empty($requestData['safety_stock']) ? $requestData['safety_stock'] : [] as $key => $safetyStockCount)
            {
                $safetyStocks[] = $this->safetyStocksRepository->create([
                    'item_number' => $item->item_number,
                    'base_number' => $key,
                    'start_datetime' => $now,
                    'end_datetime' => null,
                    'safety_stock_count' => $safetyStockCount ?? 0,
                    'creator' => '00',
                    'created_at' => $now,
                    'updater' => null,
                    'updated_at' => null,
                ]);
            }

            DB::commit();

            createInfoLog('Created new Item: ', LogTransform::createOrUpdateItemData($item, $safetyStocks));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Create Item false with error message: ', $error->getMessage());
        } catch(\Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
    * すべての商品を取得する
    */
    public function getAllItems()
    {
        $items = $this->itemsRepository
            ->getAllItems()
            ->groupBy('item_number');

        return ItemTransform::listData($items);
    }

    /*
    * 商品の情報を取得する
    */
    public function getDetailItem($itemNumber)
    {
        return $this->itemsRepository->getItem($itemNumber);
    }

    /*
    * 商品と安全在庫を取得する
    */
    public function getItemInfo($itemNumber)
    {
        return $this->itemsRepository->getItemInfo($itemNumber);
    }

    /*
    * 商品を更新する
    */
    public function updateItem($requestData)
    {
        try {
            DB::beginTransaction();
            $now = Carbon::now();

            $this->itemsRepository->updateOldItem($requestData['item_number'], $now);
            $item = $this->itemsRepository->create([
                'item_number' => $requestData['item_number'],
                'start_datetime' => $now,
                'end_datetime' => null,
                'item_name' => $requestData['item_name'],
                'freshness_days' => $requestData['freshness_days'],
                'weight' => $requestData['weight'],
                'package_per_lot' => $requestData['package_per_lot'],
                'parent_item_number' => null,
                'creator' => '00',
                'created_at' => $now,
                'updater' => null,
                'updated_at' => null,
            ]);

            $safetyStocks = $this->updateSafetyStocks(
                $requestData['item_number'],
                !empty($requestData['safety_stock']) ? $requestData['safety_stock'] : [],
                $now
            );

            DB::commit();

            createInfoLog('Update Item: ', LogTransform::createOrUpdateItemData($item, $safetyStocks));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Update Item false with error message: ', $error->getMessage());
        } catch(\Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
    * 安全在庫を更新する
    */
    private function updateSafetyStocks($itemNumber, $updateData, $now)
    {
        $safetyStocks = [];

        foreach ($updateData as $key => $safetyStockCount)
        {
            $oldSafetyStock = $this->safetyStocksRepository->getOldSafetyStock($itemNumber, $key);
            $safetyStockCount = $safetyStockCount ?? 0;

            if (empty($oldSafetyStock) || $oldSafetyStock->safety_stock_count != $safetyStockCount) {

                $this->safetyStocksRepository->updateOldSafetyStock($itemNumber, $key, $now);

                $safetyStocks[] = $this->safetyStocksRepository->create([
                    'item_number' => $itemNumber,
                    'base_number' => $key,
                    'start_datetime' => $now,
                    'end_datetime' => null,
                    'safety_stock_count' => $safetyStockCount ?? 0,
                    'creator' => '00',
                    'created_at' => $now,
                    'updater' => null,
                    'updated_at' => null,
                ]);
            }
        }

        return $safetyStocks;
    }

    /*
    * 商品を削除する
    */
    public function deleteItem($requestData)
    {
        try {
            $now = Carbon::now();

            $oldItem = $this->itemsRepository->getItem($requestData['item_number']);
            $this->itemsRepository->updateOldItem($requestData['item_number'], $now);

            createInfoLog('Delete Item: ', LogTransform::deleteItemData($oldItem));
            return true;
        } catch (QueryException $error) {
            createErrorLog('Delete Item false with error message: ', $error->getMessage());
        } catch(\Throwable $throwable) {
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 全て商品を取得する
     */
    public function getListAll()
    {
        return $this->itemsRepository->getListAll([
            'item_number',
            'item_name',
        ]);
    }

    /*
     * 拠点の商品を取得します
     */
    public function getBaseItemList($baseNumber)
    {
        return $this->handlingItemsRepository->getItemsOfBase(
            $baseNumber,
            [
                'items.item_number as item_number',
                'items.item_name as item_name',
            ]
        );
    }

    public function getNotAvailableNumber()
    {
        return $this->itemsRepository->getNotAvailableNumber();
    }

}
