<?php

namespace App\Services\API;

use App\Repositories\ItemsRepository;
use App\Repositories\OpenAchievementsRepository;
use App\Repositories\ProductionAchievementsRepository;
use App\Services\CommonServiceInterface;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

class OpenService implements OpenServiceInterface
{

    private $commonService;
    private $itemsRepository;
    private $openAchievementsRepository;
    private $productionAchievementsRepository;

    public function __construct(
        CommonServiceInterface $commonService,
        ItemsRepository $itemsRepository,
        OpenAchievementsRepository $openAchievementsRepository,
        ProductionAchievementsRepository $productionAchievementsRepository
    ) {
        $this->commonService = $commonService;
        $this->itemsRepository = $itemsRepository;
        $this->openAchievementsRepository = $openAchievementsRepository;
        $this->productionAchievementsRepository = $productionAchievementsRepository;
    }

    /*
     * データベースから開封予定情報一覧を抽出
     */
    public function getOpenList($baseNumber)
    {
        $itemList = $this->commonService->getAllItemList();
        $availableRotList = [];

        foreach ($itemList as $item)
        {
            $shopStockedItemRotList = $this->commonService->getShopStockedItemRotList($baseNumber, $item->item_number);

            foreach ($shopStockedItemRotList as $rot)
            {
                $stockedTime = $this->commonService->getStockedTimeOfRot(
                    $rot->production_date,
                    $rot->serial_number,
                    $rot->base_number,
                    $rot->item_number
                );

                $availableRotList[] = [
                    'production_date' => $rot->production_date,
                    'serial_number' => $rot->serial_number,
                    'base_number' => $rot->base_number,
                    'item_number' => $rot->item_number,
                    'total' => $rot->stocked_count,
                    'stocked_at' => $stockedTime
                ];
            }
        }

        $firstList = [];
        $secondList = [];

        foreach ($availableRotList as $lot)
        {
            $itemInformation = $this->itemsRepository->getItem($lot['item_number']);
            $expiredAt = Carbon::parse($lot['stocked_at'])
                ->addDays($itemInformation->freshness_days);

            if (array_key_exists($lot['item_number'], $firstList)){
                foreach ($firstList as $itemNumber => $openableElement)
                {
                    if ($itemNumber === $lot['item_number']) {
                        if ($expiredAt < $openableElement['expired_at']) {
                            $secondList[] = $firstList[$lot['item_number']];
                            $firstList[$itemNumber] = [
                                'production_date' => $lot['production_date'],
                                'serial_number' => $lot['serial_number'],
                                'base_number' => $lot['base_number'],
                                'item_number' => $itemInformation->item_number,
                                'item_name' => $itemInformation->item_name,
                                'total' => $lot['total'],
                                'expired_at' => $expiredAt->toDateTimeString()
                            ];
                        } else {
                            $secondList[] = [
                                'production_date' => $lot['production_date'],
                                'serial_number' => $lot['serial_number'],
                                'base_number' => $lot['base_number'],
                                'item_number' => $itemInformation->item_number,
                                'item_name' => $itemInformation->item_name,
                                'total' => $lot['total'],
                                'expired_at' => $expiredAt->toDateTimeString()
                            ];
                        }
                        break;
                    }
                }
            } else {
                $firstList[$lot['item_number']] = [
                    'production_date' => $lot['production_date'],
                    'serial_number' => $lot['serial_number'],
                    'base_number' => $lot['base_number'],
                    'item_number' => $itemInformation->item_number,
                    'item_name' => $itemInformation->item_name,
                    'total' => $lot['total'],
                    'expired_at' => $expiredAt->toDateTimeString()
                ];
            }
        }

        return [
            'first_list' => $this->sortListBy(array_values($firstList), 'expired_at'),
            'second_list' => $this->sortListBy($secondList, 'expired_at')
        ];

    }

    /*
     * データベースに開封完了情報データを保存
     */
    public function storeOpenList($baseNumber, $packageNumberList)
    {
        try {
            DB::beginTransaction();

            $openAchievementList = [];
            foreach ($packageNumberList as $packageNumber)
            {
                $openAchievementInfo = explode('-', $packageNumber);
                $lotProductionDate = Carbon::createFromFormat('ymd', $openAchievementInfo[0])->toDateString();
                $lotSerialNumber = $openAchievementInfo[1];
                $lotBaseNumber = str_split($openAchievementInfo[2], 2)[0];
                $lotItemNumber = str_split($openAchievementInfo[2], 2)[1];
                $lotSequentialNumber = $openAchievementInfo[3];

                $shopStockedItemList = $this->commonService->getShopStockedItemList($baseNumber, $lotItemNumber);

                $itemObject = (object) [
                    'production_date' => $lotProductionDate,
                    'serial_number' => $lotSerialNumber,
                    'base_number' => $lotBaseNumber,
                    'item_number' => $lotItemNumber,
                    'sequential_number' => $lotSequentialNumber
                ];

                if (!in_array($itemObject, $shopStockedItemList, false)) {
                    throw new \Exception('Package number list is invalid: ' . $packageNumber);
                }

                $openAchievement = $this->openAchievementsRepository->create([
                    'open_number' => $this->openAchievementsRepository->generateNextOpenNumber(),
                    'production_date' => $lotProductionDate,
                    'serial_number' => $lotSerialNumber,
                    'base_number' => $lotBaseNumber,
                    'item_number' => $lotItemNumber,
                    'sequential_number' => $lotSequentialNumber,
                    'creator' => $baseNumber,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updater' => null,
                    'updated_at' => null,
                ]);
                $openAchievementList[] = $openAchievement;
            }

            DB::commit();

            createInfoLog('Open Item: ', $openAchievementList);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Save Open Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    public function getProductionAvailableOnShopList($baseNumber)
    {
        $receivedProductList = $this->productionAchievementsRepository->getShopReceivedProductListWIP($baseNumber);
        $movedInProductList = $this->productionAchievementsRepository->getShopMovedInProductListWIP($baseNumber);

        return array_merge($receivedProductList, $movedInProductList);
    }

    private function sortListBy($array, $key)
    {
        usort( $array, static function($a, $b) use ($key) {
            if( $a[$key] === $b[$key] ) {
                return 0;
            }
            return ( $a[$key] > $b[$key] ) ? 1 : -1;
        } );

        return $array;
    }

}
