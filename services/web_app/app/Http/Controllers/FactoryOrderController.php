<?php

namespace App\Http\Controllers;

use App\Enums\BaseDivision;
use App\Services\BaseServiceInterface;
use App\Services\FactoryServiceInterface;
use App\Services\ItemServiceInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FactoryOrderController extends Controller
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
     * 製造指示を出すリクエスト要求を処理します
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            // 製造指示を出すリクエストデータを検証します
            $validator = Validator::make($request->all(), [
                'base_number' => 'required|alpha_num|size:2|in:' . $this->getListFactoryNumber(),
                'item_number' => 'required|alpha_num|size:2|in:' . $this->getListFactoryItemNumber(
                        $request->input('base_number')
                    ),
                'lot_number' => 'required|integer|min:0',
                'package_number' => [
                    'required',
                    'integer',
                    'min:0',
                    static function ($attribute, $value, $fail) use ($request) {
                        if ((int) $value === 0 && (int) $request->input('lot_number') === 0)
                        {
                            $fail('袋数は無効です。');
                        }
                    },
                ],
                'ordered_at' => [
                    'required',
                    static function ($attribute, $value, $fail) {
                        $orderTime = Carbon::createFromFormat('Y.m.d', $value)
                            ->endOfDay();
                        if ( $orderTime < Carbon::now())
                        {
                            $fail('製造日は無効です。');
                        }
                    },
                ],
            ], [], [
                'base_number' => '工場番号',
                'item_number' => '商品番号',
                'lot_number' => 'ロット数',
                'package_number' => '袋数',
                'ordered_at' => '製造日',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            // 検証済みデータをデータベースに挿入します
            $returnStatus = $this->factoryService->createFactoryOrder($request->only([
                'base_number',
                'item_number',
                'lot_number',
                'package_number',
                'ordered_at'
            ]));

            if ($returnStatus) {
                return response()->json(['success' => __('factory.message.index.order_form.success')], 201);
            }

            return response()->json(['error' => __('factory.message.index.order_form.false')], 503);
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
     * 製造指示を取消リクエスト要求を処理します
     */
    public function cancel(Request $request)
    {
        if ($request->ajax()) {
            $returnStatus = $this->factoryService->cancelFactoryOrder($request->only(['production_order_number']));

            if ($returnStatus) {
                return response()->json(['success' => __('factory.message.index.order_cancel.success')], 200);
            }

            return response()->json(['error' => __('factory.message.index.order_cancel.false')], 503);
        }

        return response()->json('Method Not Allowed', 405);
    }

}
