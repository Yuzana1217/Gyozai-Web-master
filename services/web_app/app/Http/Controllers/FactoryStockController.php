<?php

namespace App\Http\Controllers;

use App\Enums\BaseDivision;
use App\Http\Resources\FactoryTransform;
use App\Services\BaseServiceInterface;
use App\Services\FactoryServiceInterface;
use App\Services\ItemServiceInterface;
use Illuminate\Http\Request;

class FactoryStockController extends Controller
{

    private $baseService;
    private $factoryService;
    private $itemService;

    public function __construct(
        BaseServiceInterface $baseService,
        FactoryServiceInterface $factoryService,
        ItemServiceInterface $itemService
    )
    {
        $this->baseService = $baseService;
        $this->factoryService = $factoryService;
        $this->itemService = $itemService;
    }

    /*
     * 工場在庫管理画面を表示します
     */
    public function index()
    {
        return view('factory.factory_stock_index')
            ->with([
                'factoryList' => $this->baseService->getListBaseByDivision([
                    BaseDivision::Factory
                ])
            ]);
    }

    /*
     * 「工場の商品」をデータベースから取得します。
     */
    public function getFactoryItemList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'itemList' => $this->itemService->getBaseItemList(
                    $request->input('factory_number')
                ),
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 「製造指示一覧」をデータベースから取得します。
     */
    public function getFactoryOrderList(Request $request)
    {
        if ($request->ajax()) {
            $factoryOrderList = $this->factoryService->getFactoryOrderList(
                $request->input('factory_number'),
                $request->input('item_number')
            );
            return response()->json([
                'orderList' => FactoryTransform::listFactoryOrder($factoryOrderList)
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 「在庫一覧」をデータベースから取得します。
     */
    public function getFactoryStockedList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'stockedList' => $this->factoryService->getFactoryStockedList(
                    $request->input('factory_number'),
                    $request->input('item_number')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }


    /*
     * 「在庫合計」を取得します。
     */
    public function getCurrentStockedCount(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'stockedCount' => $this->factoryService->getCurrentStockedCount(
                    $request->input('factory_number'),
                    $request->input('item_number')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 安全在庫数を取得します。
     */
    public function getSafetyStockCount(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'safetyStockCount' => $this->factoryService->getSafetyStockCount(
                    $request->input('factory_number'),
                    $request->input('item_number')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

}
