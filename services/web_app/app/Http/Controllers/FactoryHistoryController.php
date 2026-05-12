<?php

namespace App\Http\Controllers;

use App\Enums\BaseDivision;
use App\Services\FactoryHistoryServiceInterface;
use App\Services\BaseServiceInterface;
use Illuminate\Http\Request;

class FactoryHistoryController extends Controller
{

    private $factoryHistoryService;
    private $baseService;

    public function __construct(
        FactoryHistoryServiceInterface $factoryHistoryService,
        BaseServiceInterface $baseService
    ) {
        $this->factoryHistoryService = $factoryHistoryService;
        $this->baseService = $baseService;
    }

    /*
     * 工場履歴画面の入庫履歴を表示します。
     */
    public function showStock(Request $request)
    {
        return view('factory.factory_history_stock')
            ->with('baseList', $this->baseService->getListBaseByDivision([BaseDivision::Factory]));
    }

    /*
     * 工場履歴の入庫履歴情報を抽出します。
     */
    public function getStockList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'historyList' => $this->factoryHistoryService->getStockList(
                    $request->input('base_number'),
                    $request->input('item_number'),
                    $request->input('date')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 工場履歴画面の出荷履歴を表示します。
     */
    public function showSend(Request $request)
    {
        return view('factory.factory_history_send')
            ->with('baseList', $this->baseService->getListBaseByDivision([BaseDivision::Factory]));
    }

    /*
     * 工場履歴の出荷履歴情報を抽出します。
     */
    public function getSendList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'historyList' => $this->factoryHistoryService->getSendList(
                    $request->input('base_number'),
                    $request->input('item_number'),
                    $request->input('date')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 工場履歴画面の廃棄履歴を表示します。
     */
    public function showDiscard(Request $request)
    {
        return view('factory.factory_history_discard')
            ->with('baseList', $this->baseService->getListBaseByDivision([BaseDivision::Factory]));
    }

    /*
     * 工場履歴の廃棄履歴情報を抽出します。
     */
    public function getDiscardList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'historyList' => $this->factoryHistoryService->getDiscardList(
                    $request->input('base_number'),
                    $request->input('item_number'),
                    $request->input('date')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

}
