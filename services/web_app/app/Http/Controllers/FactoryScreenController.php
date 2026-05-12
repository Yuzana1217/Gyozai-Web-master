<?php

namespace App\Http\Controllers;

use App\Enums\BaseDivision;
use App\Services\BaseServiceInterface;
use App\Services\FactoryScreenServiceInterface;
use App\Services\ItemServiceInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FactoryScreenController extends Controller
{

    private $baseService;
    private $factoryScreenService;
    private $itemService;

    public function __construct(
        BaseServiceInterface $baseService,
        FactoryScreenServiceInterface $factoryScreenService,
        ItemServiceInterface $itemService
    ) {
        $this->baseService = $baseService;
        $this->factoryScreenService = $factoryScreenService;
        $this->itemService = $itemService;
    }

    /*
     * 工場指示シミュレーション画面を表示します。
     */
    public function simulation(Request $request)
    {
        return view('factory.factory_simulation')
            ->with('factoryList', $this->baseService->getListBaseByDivision([BaseDivision::Factory]))
            ->with('shopList', $this->baseService->getListBaseByDivision([BaseDivision::Shop]))
            ->with('itemList', $this->itemService->getListAll());
    }

    /*
     * 工場指示シミュレーション一覧を抽出
     */
    public function getSimulationList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'simulationList' => $this->factoryScreenService->getSimulation(
                    $request->input('factory_number'),
                    $request->input('shop_number'),
                    $request->input('item_number_1'),
                    $request->input('item_number_2')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 引当表を開く画面を表示
     */
    public function extend(Request $request)
    {
        return view('factory.factory_extend')
            ->with('dayList', [
                Carbon::now()->addDays(1)->locale('ja')->shortDayName,
                Carbon::now()->addDays(2)->locale('ja')->shortDayName,
                Carbon::now()->addDays(3)->locale('ja')->shortDayName,
                Carbon::now()->addDays(4)->locale('ja')->shortDayName
            ])
            ->with('shopList', $this->baseService->getListBaseByDivision([BaseDivision::Shop]));
    }

}
