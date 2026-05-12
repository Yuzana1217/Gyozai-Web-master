<?php

namespace App\Http\Controllers;

use App\Enums\BaseDivision;
use App\Services\BaseServiceInterface;
use App\Services\FactoryServiceInterface;
use App\Services\ItemServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FactorySendController extends Controller
{

    private $baseService;
    private $factoryService;
    private $itemService;

    public function __construct(
        BaseServiceInterface $baseService,
        FactoryServiceInterface $factoryService,
        ItemServiceInterface $itemService
    ) {
        $this->baseService = $baseService;
        $this->factoryService = $factoryService;
        $this->itemService = $itemService;
    }

    /*
     * 出荷指示画面を表示します。
     */
    public function index(Request $request)
    {
        return view('factory.factory_send_index')
            ->with([
                'factoryList' => $this->baseService->getListBaseByDivision([
                    BaseDivision::Factory
                ])
            ]);
    }

    /*
     * 出荷指示を出すリクエスト要求を処理します
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'base_number' => 'required|alpha_num|size:2|in:' . $this->getListFactoryNumber(),
                'item_number' => 'required|alpha_num|size:2|in:' . $this->getListFactoryItemNumber(
                    $request->input('base_number')
                ),
                'lot_number' => 'required|string|size:14',
                'shops' => 'required|array|min:1'
            ], [], [
                'base_number' => '工場番号',
                'item_number' => '商品番号',
                'lot_number' => 'ロット番号',
                'shops' => '袋数'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            // 検証済みデータをデータベースに挿入します
            $returnStatus = $this->factoryService->createFactorySend($validator->validated());

            if ($returnStatus) {
                return response()->json(['success' => __('factory.message.send.send_form.success')], 201);
            }

            return response()->json(['error' => __('factory.message.send.send_form.false')], 503);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 全部工場番号を取得（検証のため）
     */
    private function getListFactoryNumber()
    {
        $listFactoryNumber = [];
        foreach ($this->baseService->getListBaseByDivision([ BaseDivision::Factory ]) as $base)
        {
            $listFactoryNumber[] = $base->base_number;
        }

        return implode(',', $listFactoryNumber);
    }

    /*
     * 「工場の商品」をデータベースから取得します。
     */
    private function getListFactoryItemNumber($factoryNumber)
    {
        $listFactoryItemNumber = [];
        foreach ($this->itemService->getBaseItemList($factoryNumber) as $item)
        {
            $listFactoryItemNumber[] = $item->item_number;
        }

        return implode(',', $listFactoryItemNumber);
    }

    /*
     * 出荷先できる拠点一覧を取得します。
     */
    public function getSendAvailableShopList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'shopList' => $this->factoryService->getSendAvailableShopList(
                    $request->input('item_number')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 出荷指示一覧を取得します。
     */
    public function getSendList(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'sendList' => $this->factoryService->getSendList(
                    $request->input('base_number'),
                    $request->input('item_number')
                )
            ], 200);
        }

        return response()->json('Method Not Allowed', 405);
    }

    /*
     * 出荷指示を取消リクエスト要求を処理します
     */
    public function cancel(Request $request)
    {
        if ($request->ajax()) {
            $returnStatus = $this->factoryService->cancelFactorySend($request->delivery_order_number);

            if ($returnStatus) {
                return response()->json(['success' => __('factory.message.send.send_cancel.success')], 200);
            }

            return response()->json(['error' => __('factory.message.send.send_cancel.false')], 503);
        }

        return response()->json('Method Not Allowed', 405);
    }

}
