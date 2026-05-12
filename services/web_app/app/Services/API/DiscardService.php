<?php

namespace App\Services\API;

use App\Enums\BaseDivision;
use App\Repositories\BasesRepository;
use App\Repositories\DiscardAchievementsRepository;
use App\Repositories\ItemsRepository;
use App\Repositories\OpenAchievementsRepository;
use App\Repositories\VatDiscardAchievementsRepository;
use App\Services\CommonServiceInterface;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

class DiscardService implements DiscardServiceInterface
{

    private $basesRepository;
    private $commonService;
    private $discardAchievementsRepository;
    private $itemsRepository;
    private $openAchievementsRepository;
    private $vatDiscardAchievementsRepository;

    public function __construct(
        BasesRepository $basesRepository,
        CommonServiceInterface $commonService,
        DiscardAchievementsRepository $discardAchievementsRepository,
        ItemsRepository $itemsRepository,
        OpenAchievementsRepository $openAchievementsRepository,
        VatDiscardAchievementsRepository $vatDiscardAchievementsRepository
    ) {
        $this->basesRepository = $basesRepository;
        $this->commonService = $commonService;
        $this->discardAchievementsRepository = $discardAchievementsRepository;
        $this->itemsRepository = $itemsRepository;
        $this->openAchievementsRepository = $openAchievementsRepository;
        $this->vatDiscardAchievementsRepository = $vatDiscardAchievementsRepository;
    }

    /*
     * データベースから廃棄情報一覧を抽出
     */
    public function getDiscardList($baseNumber)
    {
        $baseInformation = $this->basesRepository->getBase($baseNumber, [
            'base_number',
            'base_div'
        ]);

        $allItemList = $this->commonService->getAllItemList();
        $discardItemList = [];

        if ($baseInformation->base_div === BaseDivision::Factory)
        {
            foreach ($allItemList as $item)
            {
                $factoryStockedItemRotList = $this->commonService->getFactoryStockedItemRotList(
                    $baseInformation->base_number,
                    $item->item_number
                );

                $itemInformation = $this->itemsRepository->getItem($item->item_number);

                foreach ($factoryStockedItemRotList as $rot)
                {
                    $discardOrderNumber = $this->commonService->getDiscardOrderByInformation(
                        $rot->production_date,
                        $rot->serial_number,
                        $rot->base_number
                    );

                    if ($discardOrderNumber !== null)
                    {
                        $discardItemList[] = [
                            'discard_order_number' => $discardOrderNumber,
                            'item_number' => $rot->item_number,
                            'item_name' => $itemInformation->item_name,
                            'production_date' => $rot->production_date,
                            'serial_number' => $rot->serial_number,
                            'base_number' => $rot->base_number,
                            'current_stocked' => $rot->current_count
                        ];
                    }
                }
            }
        }

        if ($baseInformation->base_div === BaseDivision::Shop)
        {
            foreach ($allItemList as $item)
            {
                $shopStockedItemRotList = $this->commonService->getShopStockedItemRotList(
                    $baseInformation->base_number,
                    $item->item_number
                );

                $itemInformation = $this->itemsRepository->getItem($item->item_number);

                foreach ($shopStockedItemRotList as $rot)
                {
                    $discardOrderNumber = $this->commonService->getDiscardOrderByInformation(
                        $rot->production_date,
                        $rot->serial_number,
                        $rot->base_number
                    );

                    if ($discardOrderNumber !== null)
                    {
                        $discardItemList[] = [
                            'discard_order_number' => $discardOrderNumber,
                            'item_number' => $rot->item_number,
                            'item_name' => $itemInformation->item_name,
                            'production_date' => $rot->production_date,
                            'serial_number' => $rot->serial_number,
                            'base_number' => $rot->base_number,
                            'current_stocked' => $rot->stocked_count
                        ];
                    }
                }
            }
        }

        return $discardItemList;
    }

    /*
     * データベースに廃棄情報データを保存
     */
    public function storeDiscardList($baseNumber, $discardNumber, $discardReason, $packageNumberList)
    {
        try {
            DB::beginTransaction();

            $baseInformation = $this->basesRepository->getBase($baseNumber, ['base_div']);
            $now = Carbon::now()->toDateTimeString();
            $discardAchievementList = [];

            foreach ($packageNumberList as $packageNumber)
            {
                $discardAchievementInfo = explode('-', $packageNumber);
                $lotProductionDate = Carbon::createFromFormat('ymd', $discardAchievementInfo[0])->toDateString();
                $lotSerialNumber = $discardAchievementInfo[1];
                $lotBaseNumber = str_split($discardAchievementInfo[2], 2)[0];
                $lotItemNumber = str_split($discardAchievementInfo[2], 2)[1];
                $lotSequentialNumber = $discardAchievementInfo[3];

                if ($baseInformation->base_div === BaseDivision::Factory)
                {
                    if (
                        !$this->commonService->checkItemIsAvailableInFactory(
                            $lotProductionDate,
                            $lotSerialNumber,
                            $lotBaseNumber,
                            $lotItemNumber,
                            $lotSequentialNumber
                        )
                    ) {
                        throw new \Exception('Package number list is invalid: ' . $packageNumber);
                    }
                }

                if ($baseInformation->base_div === BaseDivision::Shop)
                {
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
                }

                $discardAchievementData = [
                    'discard_number' => $discardNumber,
                    'production_date' => $lotProductionDate,
                    'serial_number' => $lotSerialNumber,
                    'base_number' => $lotBaseNumber,
                    'item_number' => $lotItemNumber,
                    'sequential_number' => $lotSequentialNumber,
                    'discard_base_number' => $baseNumber,
                    'discard_reason' => (int) $discardNumber === 0
                        ? $discardReason : '本部管理廃棄',
                    'creator' => $baseNumber,
                    'created_at' => $now,
                    'updater' => null,
                    'updated_at' => null,
                ];

                $this->discardAchievementsRepository->create($discardAchievementData);
                $discardAchievementList[] = $discardAchievementData;
            }

            DB::commit();

            createInfoLog('Discard Item: ', $discardAchievementList);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Save Discard Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    /*
     * データベースからバット廃棄情報一覧を抽出
     */
    public function getVatDiscardList($baseNumber)
    {
        $itemNumberList = $this->openAchievementsRepository
            ->getTodayOpenItemList($baseNumber, ['item_number']);

        foreach ($itemNumberList as $itemNumber)
        {
            $itemNumber->item_name = $this->itemsRepository
                ->getItem($itemNumber->item_number)->item_name;
            $vatDiscard = $this->vatDiscardAchievementsRepository
                ->getDiscardQuantity(
                    $baseNumber,
                    $itemNumber->item_number,
                    ['vat_discard_quantity']
                );
            $itemNumber->discard_quantity = $vatDiscard === null ? null : $vatDiscard->vat_discard_quantity;
        }

        return $itemNumberList;
    }

    /*
     * データベースにバット廃棄情報データを保存
     */
    public function storeVatDiscardList($baseNumber, $vatList)
    {
        try {
            DB::beginTransaction();

            $vatDiscardAchievementList = [];
            foreach ($vatList as $vat)
            {
                $vatDiscard = $this->vatDiscardAchievementsRepository
                    ->getDiscardQuantity($baseNumber, $vat['item_number'], ['vat_discard_number']);
                if ($vatDiscard !== null) {
                    throw new \Exception('Vat Discard is saved');
                }

                $vatDiscardAchievementData = [
                    'vat_discard_number' => $this->generateNextVatDiscardNumber(),
                    'vat_discard_quantity' => $vat['vat_discard_quantity'],
                    'item_number' => $vat['item_number'],
                    'base_number' => $baseNumber,
                    'creator' => $baseNumber,
                    'created_at' => Carbon::now(),
                    'updater' => null,
                    'updated_at' => null,
                ];

                $this->vatDiscardAchievementsRepository->create($vatDiscardAchievementData);
                $vatDiscardAchievementList[] = $vatDiscardAchievementData;
            }

            DB::commit();

            createInfoLog('Vat Discard Item: ', $vatDiscardAchievementList);
            return true;
        } catch (QueryException $error) {
            DB::rollBack();
            createErrorLog('Save Vat Discard Item false with error message: ', $error->getMessage());
        } catch (Throwable $throwable) {
            DB::rollBack();
            createErrorLog('System error message: ', $throwable->getMessage());
        }

        return false;
    }

    private function generateNextVatDiscardNumber()
    {
        return $this->vatDiscardAchievementsRepository->getMaxVatDiscardNumber() + 1;
    }

}
