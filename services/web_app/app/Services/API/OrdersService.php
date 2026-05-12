<?php

namespace App\Services\API;

use App\Repositories\ProductionAchievementsRepository;
use App\Repositories\ProductionOrdersRepository;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrdersService implements OrdersServiceInterface
{

    private $productionAchievementsRepository;
    private $productionOrdersRepository;

    public function __construct(
        ProductionAchievementsRepository $productionAchievementsRepository,
        ProductionOrdersRepository $productionOrdersRepository
    ) {
        $this->productionAchievementsRepository = $productionAchievementsRepository;
        $this->productionOrdersRepository = $productionOrdersRepository;
    }

    /*
     * データベースで製造指示一覧を取得
     */
    public function getListOrder($baseNumber)
    {
        $this->productionOrdersRepository->readOrder($baseNumber);
        $productionOrderList = $this->getListOrderContent($baseNumber);

        foreach ($productionOrderList as $productionOrder)
        {
            $productionOrder['stocked_list'] = $this->productionAchievementsRepository->findWhere([
                'production_order_number' => $productionOrder->production_order_number
            ], [
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ]);
        }

        return $productionOrderList;
    }

    public function getListOrderContent($baseNumber)
    {
        return $this->productionOrdersRepository->getListOrder(
            $baseNumber, [
            'production_orders.production_order_number as production_order_number',
            'items.item_number as item_number',
            'items.item_name as item_name',
            'items.package_per_lot as package_per_lot',
            'production_orders.order_quantity as order_quantity',
        ]);
    }

    /*
     * データベースに製造実績データを保存
     */
    public function storeItem($baseNumber, $productionOrderNumber, $packageNumberList)
    {
        try {
            DB::beginTransaction();
            $now = Carbon::now()->toDateTimeString();

            $productionAchievementList = [];
            $productionOrder = $this->productionOrdersRepository->getProductionOrder($productionOrderNumber, [
                'base_number',
                'item_number'
            ]);

            foreach ($packageNumberList as $packageNumber)
            {
                $productAchievementInfo = explode('-', $packageNumber);
                $lotProductionDate = Carbon::createFromFormat('ymd', $productAchievementInfo[0])->toDateString();
                $lotSerialNumber = $productAchievementInfo[1];
                $lotBaseNumber = str_split($productAchievementInfo[2], 2)[0];
                $lotItemNumber = str_split($productAchievementInfo[2], 2)[1];
                $lotSequentialNumber = $productAchievementInfo[3];

                if ($productionOrder->base_number !== $baseNumber
                    || $productionOrder->base_number !== $lotBaseNumber
                    || $productionOrder->item_number !== $lotItemNumber
                    || ($this->productionAchievementsRepository->findWhere([
                            ['production_date', '=', $lotProductionDate],
                            ['serial_number', '=', $lotSerialNumber],
                            ['base_number', '=', $lotBaseNumber],
                            ['item_number', '=', $lotItemNumber],
                            ['sequential_number', '=', $lotSequentialNumber]
                        ])->count() !== 0)) {
                    throw new \Exception('Package number list is invalid: ' . $packageNumber);
                }

                $productionAchievementData = [
                    'production_order_number' => $productionOrderNumber,
                    'production_date' => $lotProductionDate,
                    'serial_number' => $lotSerialNumber,
                    'base_number' => $lotBaseNumber,
                    'item_number' => $lotItemNumber,
                    'sequential_number' => $lotSequentialNumber,
                    'creator' => $baseNumber,
                    'created_at' => $now,
                    'updater' => null,
                    'updated_at' => null,
                ];

                $this->productionAchievementsRepository->create($productionAchievementData);
                $productionAchievementList[] = $productionAchievementData;
            }

            $stockedListCount = $this->productionAchievementsRepository
                ->findWhere([ 'production_order_number' => $productionOrderNumber])->count();
            $totalStockCount = $this->productionOrdersRepository
                ->getProductionOrder($productionOrderNumber, ['order_quantity'])->order_quantity;

            if ($stockedListCount > $totalStockCount) {
                throw new \Exception('Over package number');
            }

            if ($stockedListCount === $totalStockCount)
            {
                $this->productionOrdersRepository->updateProductionOrder(
                    $productionOrderNumber,
                    [
                        'completed_at' => $now,
                        'updater' => $baseNumber,
                        'updated_at' => $now
                    ]
                );
            }

            DB::commit();

            createInfoLog('Store Item: ', $productionAchievementList);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Store Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

}
