<?php

namespace App\Services;

use App\Enums\HandlingItemDeleteFlag;
use App\Http\Resources\LogTransform;
use App\Repositories\BasesRepository;
use App\Repositories\HandlingItemsRepository;
use App\Repositories\ItemsRepository;
use App\Http\Resources\BaseTransform;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

class BaseService implements BaseServiceInterface
{

    private $basesRepository;
    private $handlingItemsRepository;
    private $itemsRepository;

    public function __construct(
        BasesRepository $basesRepository ,
        HandlingItemsRepository $handlingItemsRepository,
        ItemsRepository $itemsRepository
    ) {
        $this->basesRepository = $basesRepository;
        $this->handlingItemsRepository = $handlingItemsRepository;
        $this->itemsRepository = $itemsRepository;
    }

    /*
     * データベースで拠点一覧を取得
     */
    public function getListBase()
    {
        $baseList = $this->basesRepository->getListBase([
            'base_number',
            'base_div',
            'base_name',
            'safety_stock_flg',
        ]);

        foreach ($baseList as $base)
        {
            $base['items'] = $this->handlingItemsRepository->getItemsOfBase($base->base_number, [
                'items.item_number as item_number',
                'items.item_name as item_name'
            ])->toArray();
        }

        return $baseList;
    }

    /*
    * データベースで拠点情報を取得
    */
    public function getListBaseByDivision($divisions)
    {
        return $this->basesRepository->getListBaseByDivision($divisions, [
            'base_number',
            'base_name',
        ]);
    }

    /*
     * 拠点データをデータベースに挿入します
     */
    public function createBase($requestData)
    {
        try {
            DB::beginTransaction();
            $now = Carbon::now();

            $base = $this->basesRepository->create([
                'base_number' => $requestData['base_number'],
                'start_datetime' => $now,
                'end_datetime' => null,
                'base_div' => $requestData['base_div'],
                'base_name' => $requestData['base_name'],
                'safety_stock_flg' => $requestData['safety_stock_flg'],
                'creator' => '00',
                'created_at' => $now,
                'updater' => null,
                'updated_at' => null,
            ]);

            $handlingItems = [];

            foreach ($requestData['items'] ?? [] as $itemNumber)
            {
                $handlingItems[] = $this->handlingItemsRepository->create([
                    'base_number' => $base->base_number,
                    'item_number' => $itemNumber,
                    'delete_flg' => HandlingItemDeleteFlag::No,
                    'creator' => '00',
                    'created_at' => $now,
                    'updater' => null,
                    'updated_at' => null,
                ]);
            }

            DB::commit();

            createInfoLog('Created new Base: ', LogTransform::createBaseData($base, $handlingItems));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Create Base false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
    * 拠点情報を取得します
    */
    public function getBase($baseNumber)
    {
        $base = $this->basesRepository->getBase($baseNumber, [
            'base_number',
            'base_div',
            'base_name',
            'safety_stock_flg',
        ]);

        $listBaseItem = $this->handlingItemsRepository->findWhere([
            'base_number' => $baseNumber,
            'delete_flg' => HandlingItemDeleteFlag::No
        ], [ 'item_number' ]);

        $listAllItem = $this->itemsRepository->getListAll([
            'item_number',
            'item_name',
        ]);

        return BaseTransform::getData($base, $listBaseItem, $listAllItem);
    }

    /*
     * 拠点データをデータベースに更新します
     */
    public function updateBase($updateData, $baseNumber)
    {
        try {
            DB::beginTransaction();

            $base = $this->updateBaseInformation($updateData, $baseNumber);
            $handlingItems = $this->updateHandlingItemInformation($updateData, $baseNumber);

            DB::commit();

            createInfoLog('Update Base: ', LogTransform::updateBaseData($base, $handlingItems));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Update Base false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 「bases」テーブルにデータを更新します。
     */
    private function updateBaseInformation($updateData, $baseNumber)
    {
        $now = Carbon::now();
        $currentBase = $this->basesRepository->getBase($baseNumber, [
            'base_number',
            'base_div'
        ]);

        $this->basesRepository->updateOldBase($now, $baseNumber);

        return $this->basesRepository->create([
            'base_number' => $currentBase->base_number,
            'start_datetime' => $now,
            'end_datetime' => null,
            'base_div' => $currentBase->base_div,
            'base_name' => $updateData['base_name'],
            'safety_stock_flg' => $updateData['safety_stock_flg'],
            'creator' => '00',
            'created_at' => $now,
            'updater' => null,
            'updated_at' => null,
        ]);
    }

    /*
     * 「handling_items」テーブルにデータを更新します。
     */
    private function updateHandlingItemInformation($updateData, $baseNumber)
    {
        $updateItemList = [];
        $now = Carbon::now();

        $currentBaseItemList = $this->handlingItemsRepository->findWhere([
            'base_number' => $baseNumber,
            'delete_flg' => HandlingItemDeleteFlag::No
        ], [ 'item_number' ])->toArray();

        foreach ($updateData['items'] ?? [] as $itemNumber)
        {
            $updateItem = [
                'item_number' => $itemNumber
            ];

            if (!in_array($updateItem, $currentBaseItemList, true))
            {
                $savedHandlingItemCount = $this->handlingItemsRepository->findWhere([
                    'base_number' => $baseNumber,
                    'delete_flg' => HandlingItemDeleteFlag::Yes,
                    'item_number' => $itemNumber
                ])->count();

                if ($savedHandlingItemCount === 0) {
                    $this->handlingItemsRepository->create([
                        'base_number' => $baseNumber,
                        'item_number' => $itemNumber,
                        'delete_flg' => HandlingItemDeleteFlag::No,
                        'creator' => '00',
                        'created_at' => $now,
                        'updater' => null,
                        'updated_at' => null,
                    ]);
                } else {
                    $this->handlingItemsRepository->updateOldHandlingItem([
                        'delete_flg' => HandlingItemDeleteFlag::No,
                        'updater' => '00',
                        'updated_at' => $now
                    ], [
                        'base_number' => $baseNumber,
                        'item_number' => $itemNumber,
                    ]);
                }
            }

            $updateItemList[] = $updateItem;
        }

        foreach ($currentBaseItemList as $currentBaseItem)
        {
            if (!in_array($currentBaseItem, $updateItemList, true))
            {
                $this->handlingItemsRepository->updateOldHandlingItem([
                    'delete_flg' => HandlingItemDeleteFlag::Yes,
                    'updater' => '00',
                    'updated_at' => $now
                ], [
                    'base_number' => $baseNumber,
                    'item_number' => $currentBaseItem['item_number'],
                ]);
            }
        }

        return $this->handlingItemsRepository->findWhere([
            'base_number' => $baseNumber,
            'delete_flg' => HandlingItemDeleteFlag::No
        ]);
    }

    /*
     * 拠点を削除します
     */
    public function deleteBase($baseNumber)
    {
        try {
            DB::beginTransaction();

            $now = Carbon::now();
            $base = $this->basesRepository->getBase($baseNumber);
            $this->basesRepository->updateOldBase($now, $baseNumber);

            DB::commit();

            createInfoLog('Delete Base: ', LogTransform::deleteBaseData($base));
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Delete Base false with error message: ', $error->getMessage());
        } catch(Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * 安全在庫を含めた拠点情報を取得する
     */
    public function getBasesWithSafetyStocks($itemNumber)
    {
        return $this->basesRepository->getBasesWithSafetyStocks($itemNumber);
    }

    /*
     * すべての店舗を取得する
     */
    public function getAllShops()
    {
        $stores = $this->basesRepository->getAllShops();

        return BaseTransform::listStoresData($stores);
    }

    /*
     * 利用可能な店舗を取得する
     */
    public function getAvailableShops($baseNumber, $itemNumber)
    {
        return $this->basesRepository->getAvailableShops($baseNumber, $itemNumber);
    }
}
