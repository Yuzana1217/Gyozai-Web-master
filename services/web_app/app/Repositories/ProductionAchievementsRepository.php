<?php

namespace App\Repositories;

use App\Enums\BaseDivision;
use App\Model\ProductionAchievement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class ProductionAchievementsRepository extends BaseRepository
{

    public function model()
    {
        return ProductionAchievement::class;
    }

    public function getItemInfo($productionDate, $serialNumber, $baseNumber, $columns = ['*'])
    {
        return $this->model
            ->join('items', 'items.item_number', '=', 'production_achievements.item_number')
            ->where('production_achievements.production_date', '=', $productionDate)
            ->where('production_achievements.serial_number', '=', $serialNumber)
            ->where('production_achievements.base_number', '=', $baseNumber)
            ->whereNull('items.end_datetime')
            ->whereIn('items.start_datetime', static function($query) {
                $query->select(DB::raw('max(start_datetime) as start_datetime'))
                    ->from('items')
                    ->whereNull('end_datetime')
                    ->groupBy('item_number')
                    ->get();
            })
            ->select($columns)
            ->orderBy('production_achievements.sequential_number', 'asc')
            ->first();
    }

    public function getProductionAchievementByNumber($productionDate, $serialNumber, $baseNumber)
    {
        return DB::table('production_achievements')
            ->where('production_date', '=', $productionDate)
            ->where('serial_number', '=', $serialNumber)
            ->where('base_number', '=', $baseNumber)
            ->select([
                'production_date',
                'serial_number',
                'base_number'
            ])
            ->first();
    }

    public function getStockedRotList($factoryNumber, $itemNumber)
    {
        return $this->model
            ->leftJoin('send_achievements', static function ($join) {
                $join->on('send_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('send_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('send_achievements.send_base_number', '=', 'production_achievements.base_number');
                $join->on('send_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('send_achievements.sequential_number', '=', 'production_achievements.sequential_number');
                $join->whereNull('send_achievements.canceled_at');
            })
            ->leftJoin('discard_achievements', static function ($join) {
                $join->on('discard_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number');
                $join->on('discard_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->where('production_achievements.base_number', '=', $factoryNumber)
            ->where('production_achievements.item_number', '=', $itemNumber)
            ->whereNull('discard_achievements.discard_number')
            ->groupBy([
                'production_achievements.production_date',
                'production_achievements.serial_number',
                'production_achievements.base_number',
                'production_achievements.item_number'
            ])
            ->havingRaw('count(*) > count(send_achievements.delivery_order_number)')
            ->select([
                'production_achievements.production_date as production_date',
                'production_achievements.serial_number as serial_number',
                'production_achievements.base_number as base_number',
                'production_achievements.item_number as item_number',
                DB::raw('count(*) - count(send_achievements.delivery_order_number) as current_count'),
                DB::raw('count(send_achievements.delivery_order_number) as sent_count'),
                DB::raw('max(production_achievements.created_at) as stocked_time')
            ])
            ->get();
    }

    public function getAvailableLotNumbers()
    {
        return DB::table('production_achievements')
            ->select([
                'production_achievements.production_date as production_date',
                'production_achievements.serial_number as serial_number',
                'production_achievements.base_number as send_base_number',
                'production_achievements.item_number as item_number',
                'production_achievements.production_order_number as production_order_number'
            ])
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'production_achievements.base_number')
                    ->on('open_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number')
                    ->on('discard_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_orders', function ($join) {
                $join->on('discard_orders.base_number', '=', 'production_achievements.base_number')
                    ->on('discard_orders.production_date', '=', 'production_achievements.production_date')
                    ->on('discard_orders.serial_number', '=', 'production_achievements.serial_number');
            })
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->WhereNull('discard_orders.discard_order_number')
            ->get();
    }

    public function getAchievementsByLotNumber($request)
    {
        return DB::table('production_achievements')
            ->select([
                'bases.base_name as base_name',
                'production_achievements.production_order_number as production_order_number',
            ])
            ->join('bases', function ($join) {
                $join->on('bases.base_number', '=', 'production_achievements.base_number')
                    ->whereNull('bases.end_datetime');
            })
            ->leftJoin('receive_achievements', function ($join) {
                $join->on('receive_achievements.send_base_number', '=', 'production_achievements.base_number')
                    ->on('receive_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('receive_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('receive_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->where('production_achievements.production_date', $request->production_date)
            ->where('production_achievements.serial_number', $request->serial_number)
            ->where('production_achievements.base_number', $request->base_number)
            ->whereNull('receive_achievements.delivery_order_number')
            ->get();
    }

    public function getAvailableDiscardProductAchievements()
    {
        return DB::table('production_achievements')
            ->select([
                'production_achievements.production_order_number as production_order_number',
                'items.item_number as item_number',
                'items.item_name as item_name',
                'items.freshness_days as freshness_days',
                'bases.base_number as base_number',
                'bases.base_name as base_name',
                'production_achievements.sequential_number as sequential_number',
                'production_achievements.production_date as production_date',
                'production_achievements.serial_number as serial_number',
                'production_achievements.base_number as send_base_number',
                'discard_orders.discard_order_number as discard_order_number',
            ])
            ->join('items', function ($join) {
                $join->on('items.item_number', '=', 'production_achievements.item_number')
                    ->WhereNull('items.end_datetime');
            })
            ->join('bases', function ($join) {
                $join->on('bases.base_number', '=', 'production_achievements.base_number')
                    ->WhereNull('bases.end_datetime');
            })
            ->leftJoin('open_achievements', function ($join) {
                $join->on('open_achievements.base_number', '=', 'production_achievements.base_number')
                    ->on('open_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('open_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('open_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', function ($join) {
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number')
                    ->on('discard_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_orders', function ($join) {
                $join->on('discard_orders.base_number', '=', 'production_achievements.base_number')
                    ->on('discard_orders.production_date', '=', 'production_achievements.production_date')
                    ->on('discard_orders.serial_number', '=', 'production_achievements.serial_number');
            })
            ->leftJoin('receive_achievements', function ($join) {
                $join->on('receive_achievements.send_base_number', '=', 'production_achievements.base_number')
                    ->on('receive_achievements.production_date', '=', 'production_achievements.production_date')
                    ->on('receive_achievements.serial_number', '=', 'production_achievements.serial_number')
                    ->on('receive_achievements.sequential_number', '=', 'production_achievements.sequential_number');

            })
            ->WhereNull('open_achievements.open_number')
            ->WhereNull('discard_achievements.discard_number')
            ->WhereNull('receive_achievements.delivery_order_number')
            ->get();
    }

    public function getAllFactoryStockedRotList($baseNumber, $itemNumber, $year, $month, $day)
    {
        return $this->model
            ->where('base_number', '=', $baseNumber)
            ->where('item_number', '=', $itemNumber)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereDay('created_at', $day)
            ->groupBy([
                'production_order_number',
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
            ])
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                DB::raw('count(*) as stocked_count'),
                DB::raw('max(created_at) as stocked_time')
            ])
            ->get();
    }

    public function checkShopAvailableProductPackage($baseNumber, $packageNumberInformation)
    {
        $receivedProductList = $this->getShopReceivedProductList($baseNumber);

        if ($this->checkPackageNumber($packageNumberInformation, $receivedProductList))
        {
            return true;
        }

        $movedInProductList = $this->getShopMovedInProductList($baseNumber);

        if ($this->checkPackageNumber($packageNumberInformation, $movedInProductList))
        {
            return true;
        }

        return false;
    }

    private function checkPackageNumber($packageNumberInformation, $availablePackageNumberInformationList)
    {
        foreach ($availablePackageNumberInformationList as $availablePackageNumberInformation)
        {
            if (
                $packageNumberInformation['production_date'] === $availablePackageNumberInformation['production_date']
                && $packageNumberInformation['serial_number'] === $availablePackageNumberInformation['serial_number']
                && $packageNumberInformation['base_number'] === $availablePackageNumberInformation['base_number']
                && $packageNumberInformation['item_number'] === $availablePackageNumberInformation['item_number']
                && $packageNumberInformation['sequential_number'] === $availablePackageNumberInformation['sequential_number']
            ) {
                return true;
            }
        }

        return false;
    }

    public function checkFactoryAvailableProductPackage($baseNumber, $packageNumberInformation)
    {
        return $this->getFactoryAvailableProductQuery($baseNumber)
            ->where(static function ($query) use ($packageNumberInformation) {
                $query->where('production_achievements.production_date', '=', $packageNumberInformation['production_date']);
                $query->where('production_achievements.serial_number', '=', $packageNumberInformation['serial_number']);
                $query->where('production_achievements.base_number', '=', $packageNumberInformation['base_number']);
                $query->where('production_achievements.item_number', '=', $packageNumberInformation['item_number']);
                $query->where('production_achievements.sequential_number', '=', $packageNumberInformation['sequential_number']);
            })
            ->count() !== 0;
    }

    public function getBaseAvailableLotByLotInformation($baseInformation, $lotNumberInformation)
    {
        if ($baseInformation->base_div === BaseDivision::Shop) {
            $receivedProductList = $this->getShopReceivedProductList($baseInformation->base_number);
            $movedInProductList = $this->getShopMovedInProductList($baseInformation->base_number);

            $currentStocked = 0;
            $itemNumber = '';
            foreach (array_merge($receivedProductList, $movedInProductList) as $production) {

                if ($production['production_date'] === $lotNumberInformation['production_date']
                    && $production['serial_number'] === $lotNumberInformation['serial_number']
                    && $production['base_number'] === $lotNumberInformation['base_number'])
                {
                    $itemNumber = $production['item_number'];
                    ++$currentStocked;
                }
            }

            return [
                'production_date' => $lotNumberInformation['production_date'],
                'serial_number' => $lotNumberInformation['serial_number'],
                'base_number' => $lotNumberInformation['base_number'],
                'item_number' => $itemNumber,
                'current_stocked' => $currentStocked
            ];
        }

        if ($baseInformation->base_div === BaseDivision::Factory) {

            $lot = $this->getFactoryAvailableProductQuery($baseInformation->base_number)
                ->where(static function ($query) use ($lotNumberInformation) {
                    $query->where('production_achievements.production_date', '=', $lotNumberInformation['production_date']);
                    $query->where('production_achievements.serial_number', '=', $lotNumberInformation['serial_number']);
                    $query->where('production_achievements.base_number', '=', $lotNumberInformation['base_number']);
                })
                ->groupBy([
                    'production_achievements.production_date',
                    'production_achievements.serial_number',
                    'production_achievements.base_number',
                    'production_achievements.item_number'
                ])
                ->select([
                    'production_achievements.production_date as production_date',
                    'production_achievements.serial_number as serial_number',
                    'production_achievements.base_number as base_number',
                    'production_achievements.item_number as item_number',
                    DB::raw('count(*) as current_stocked'),
                ])
                ->first();

            if ($lot !== null) {
                return $lot->toArray();
            }
        }

        return null;
    }

    private function getFactoryAvailableProductQuery($baseNumber)
    {
        return $this->model
            ->leftJoin('send_achievements', static function ($join) {
                $join->on('send_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('send_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('send_achievements.send_base_number', '=', 'production_achievements.base_number');
                $join->on('send_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('send_achievements.sequential_number', '=', 'production_achievements.sequential_number');
                $join->whereNull('send_achievements.canceled_at');
            })
            ->leftJoin('discard_achievements', static function ($join) {
                $join->on('discard_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number');
                $join->on('discard_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->where('production_achievements.base_number', '=', $baseNumber)
            ->whereNull('send_achievements.delivery_order_number')
            ->whereNull('discard_achievements.discard_number');
    }

    public function getShopReceivedProductList($baseNumber)
    {
        return $this->model
            ->join('receive_achievements', static function ($join) {
                $join->on('receive_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('receive_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('receive_achievements.send_base_number', '=', 'production_achievements.base_number');
                $join->on('receive_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('receive_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->join('delivery_orders', static function ($join) use ($baseNumber) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number');
                $join->where('delivery_orders.receive_base_number', '=', $baseNumber);
            })
            ->leftJoin('move_achievements as send', static function ($join) use ($baseNumber) {
                $join->on('send.production_date', '=', 'production_achievements.production_date');
                $join->on('send.serial_number', '=', 'production_achievements.serial_number');
                $join->on('send.base_number', '=', 'production_achievements.base_number');
                $join->on('send.item_number', '=', 'production_achievements.item_number');
                $join->on('send.sequential_number', '=', 'production_achievements.sequential_number');
                $join->where('send.from_base_number', '=', $baseNumber);
            })
            ->leftJoin('open_achievements', static function ($join) {
                $join->on('open_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('open_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('open_achievements.base_number', '=', 'production_achievements.base_number');
                $join->on('open_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('open_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', static function ($join) {
                $join->on('discard_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number');
                $join->on('discard_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->whereNull('send.move_number')
            ->whereNull('open_achievements.open_number')
            ->whereNull('discard_achievements.discard_number')
            ->groupBy([
                'production_achievements.production_date',
                'production_achievements.serial_number',
                'production_achievements.base_number',
                'production_achievements.item_number',
                'production_achievements.sequential_number',
            ])
            ->select([
                'production_achievements.production_date as production_date',
                'production_achievements.serial_number as serial_number',
                'production_achievements.base_number as base_number',
                'production_achievements.item_number as item_number',
                'production_achievements.sequential_number as sequential_number',
                DB::raw('max(production_achievements.created_at) as stocked_at')
            ])
            ->get()->toArray();
    }

    public function getShopMovedInProductList($baseNumber)
    {
        $lastMoveProductList = DB::table('move_achievements')
            ->where('from_base_number', '=', $baseNumber)
            ->orWhere('to_base_number', '=', $baseNumber)
            ->groupBy([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ])
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
                DB::raw('max(move_number) as move_number')
            ])
            ->get();

        $moveInList = [];
        foreach ($lastMoveProductList as $moveAchievement) {
            if(DB::table('move_achievements')
                ->leftJoin('open_achievements', static function ($join) {
                    $join->on('open_achievements.production_date', '=', 'move_achievements.production_date');
                    $join->on('open_achievements.serial_number', '=', 'move_achievements.serial_number');
                    $join->on('open_achievements.base_number', '=', 'move_achievements.base_number');
                    $join->on('open_achievements.item_number', '=', 'move_achievements.item_number');
                    $join->on('open_achievements.sequential_number', '=', 'move_achievements.sequential_number');
                })
                ->leftJoin('discard_achievements', static function ($join) {
                    $join->on('discard_achievements.production_date', '=', 'move_achievements.production_date');
                    $join->on('discard_achievements.serial_number', '=', 'move_achievements.serial_number');
                    $join->on('discard_achievements.base_number', '=', 'move_achievements.base_number');
                    $join->on('discard_achievements.item_number', '=', 'move_achievements.item_number');
                    $join->on('discard_achievements.sequential_number', '=', 'move_achievements.sequential_number');
                })
                ->whereNull('open_achievements.open_number')
                ->whereNull('discard_achievements.discard_number')
                ->where('move_achievements.move_number', '=', $moveAchievement->move_number)
                ->where('move_achievements.production_date', '=', $moveAchievement->production_date)
                ->where('move_achievements.serial_number', '=', $moveAchievement->serial_number)
                ->where('move_achievements.base_number', '=', $moveAchievement->base_number)
                ->where('move_achievements.item_number', '=', $moveAchievement->item_number)
                ->where('move_achievements.sequential_number', '=', $moveAchievement->sequential_number)
                ->where('move_achievements.to_base_number', '=', $baseNumber)
                ->count() !== 0)
            {
                $moveInList[] = $this->model
                    ->where('production_date', '=', $moveAchievement->production_date)
                    ->where('serial_number', '=', $moveAchievement->serial_number)
                    ->where('base_number', '=', $moveAchievement->base_number)
                    ->where('item_number', '=', $moveAchievement->item_number)
                    ->where('sequential_number', '=', $moveAchievement->sequential_number)
                    ->select([
                        'production_date',
                        'serial_number',
                        'base_number',
                        'item_number',
                        'sequential_number',
                        'created_at as stocked_at'
                    ])
                    ->first()->toArray();
            }
        }

        return $moveInList;
    }

    public function getShopReceivedProductListWIP($baseNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->startOfDay()->toDateTimeString();

        return $this->model
            ->join('receive_achievements', static function ($join) {
                $join->on('receive_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('receive_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('receive_achievements.send_base_number', '=', 'production_achievements.base_number');
                $join->on('receive_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('receive_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->join('delivery_orders', static function ($join) use ($baseNumber) {
                $join->on('delivery_orders.delivery_order_number', '=', 'receive_achievements.delivery_order_number');
                $join->where('delivery_orders.receive_base_number', '=', $baseNumber);
            })
            ->leftJoin('move_achievements as send', static function ($join) use ($baseNumber) {
                $join->on('send.production_date', '=', 'production_achievements.production_date');
                $join->on('send.serial_number', '=', 'production_achievements.serial_number');
                $join->on('send.base_number', '=', 'production_achievements.base_number');
                $join->on('send.item_number', '=', 'production_achievements.item_number');
                $join->on('send.sequential_number', '=', 'production_achievements.sequential_number');
                $join->where('send.from_base_number', '=', $baseNumber);
            })
            ->leftJoin('open_achievements', static function ($join) {
                $join->on('open_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('open_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('open_achievements.base_number', '=', 'production_achievements.base_number');
                $join->on('open_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('open_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->leftJoin('discard_achievements', static function ($join) {
                $join->on('discard_achievements.production_date', '=', 'production_achievements.production_date');
                $join->on('discard_achievements.serial_number', '=', 'production_achievements.serial_number');
                $join->on('discard_achievements.base_number', '=', 'production_achievements.base_number');
                $join->on('discard_achievements.item_number', '=', 'production_achievements.item_number');
                $join->on('discard_achievements.sequential_number', '=', 'production_achievements.sequential_number');
            })
            ->whereNull('send.move_number')
            ->whereNull('open_achievements.open_number')
            ->whereNull('discard_achievements.discard_number')
            ->where('production_achievements.created_at', '>', $timePoint)
            ->groupBy([
                'production_achievements.production_date',
                'production_achievements.serial_number',
                'production_achievements.base_number',
                'production_achievements.item_number',
                'production_achievements.sequential_number',
            ])
            ->select([
                'production_achievements.production_date as production_date',
                'production_achievements.serial_number as serial_number',
                'production_achievements.base_number as base_number',
                'production_achievements.item_number as item_number',
                'production_achievements.sequential_number as sequential_number',
                DB::raw('max(production_achievements.created_at) as stocked_at')
            ])
            ->get()->toArray();
    }

    public function getShopMovedInProductListWIP($baseNumber)
    {
        $timePoint = Carbon::now()->subDays(14)->startOfDay()->toDateTimeString();

        $lastMoveProductList = DB::table('move_achievements')
            ->where('from_base_number', '=', $baseNumber)
            ->orWhere('to_base_number', '=', $baseNumber)
            ->where('move_achievements.created_at', '>', $timePoint)
            ->groupBy([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ])
            ->select([
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
                DB::raw('max(move_number) as move_number')
            ])
            ->get();

        $moveInList = [];
        foreach ($lastMoveProductList as $moveAchievement) {
            if(DB::table('move_achievements')
                    ->leftJoin('open_achievements', static function ($join) {
                        $join->on('open_achievements.production_date', '=', 'move_achievements.production_date');
                        $join->on('open_achievements.serial_number', '=', 'move_achievements.serial_number');
                        $join->on('open_achievements.base_number', '=', 'move_achievements.base_number');
                        $join->on('open_achievements.item_number', '=', 'move_achievements.item_number');
                        $join->on('open_achievements.sequential_number', '=', 'move_achievements.sequential_number');
                    })
                    ->leftJoin('discard_achievements', static function ($join) {
                        $join->on('discard_achievements.production_date', '=', 'move_achievements.production_date');
                        $join->on('discard_achievements.serial_number', '=', 'move_achievements.serial_number');
                        $join->on('discard_achievements.base_number', '=', 'move_achievements.base_number');
                        $join->on('discard_achievements.item_number', '=', 'move_achievements.item_number');
                        $join->on('discard_achievements.sequential_number', '=', 'move_achievements.sequential_number');
                    })
                    ->whereNull('open_achievements.open_number')
                    ->whereNull('discard_achievements.discard_number')
                    ->where('move_achievements.move_number', '=', $moveAchievement->move_number)
                    ->where('move_achievements.production_date', '=', $moveAchievement->production_date)
                    ->where('move_achievements.serial_number', '=', $moveAchievement->serial_number)
                    ->where('move_achievements.base_number', '=', $moveAchievement->base_number)
                    ->where('move_achievements.item_number', '=', $moveAchievement->item_number)
                    ->where('move_achievements.sequential_number', '=', $moveAchievement->sequential_number)
                    ->where('move_achievements.to_base_number', '=', $baseNumber)
                    ->count() !== 0)
            {
                $moveInList[] = $this->model
                    ->where('production_date', '=', $moveAchievement->production_date)
                    ->where('serial_number', '=', $moveAchievement->serial_number)
                    ->where('base_number', '=', $moveAchievement->base_number)
                    ->where('item_number', '=', $moveAchievement->item_number)
                    ->where('sequential_number', '=', $moveAchievement->sequential_number)
                    ->select([
                        'production_date',
                        'serial_number',
                        'base_number',
                        'item_number',
                        'sequential_number',
                        'created_at as stocked_at'
                    ])
                    ->first()->toArray();
            }
        }

        return $moveInList;
    }

}
