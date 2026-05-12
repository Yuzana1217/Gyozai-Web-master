<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\API\OrdersServiceInterface;
use Illuminate\Http\Request;

class OrdersController extends Controller
{

    private $orderService;

    public function __construct(
        OrdersServiceInterface $orderService
    ) {
        $this->orderService = $orderService;
    }

    /*
     * 製造指示一覧をデータベースから取得します。
     */
    public function getList(Request $request, $baseNumber)
    {
        return response()->json(
            $this->orderService->getListOrder($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 入庫完了情報保存。
     */
    public function storeItem(Request $request, $baseNumber)
    {
        if ($this->orderService->storeItem(
            $baseNumber,
            $request->get('production_order_number'),
            $request->get('package_number_list')
        )) {
            $dataResponse['message'] = __('api.message.storing_item.success');
            $statusCode = 201;
        } else {
            $dataResponse['message'] = __('api.message.storing_item.error');
            $statusCode = 503;
        }

        return response()->json($dataResponse, $statusCode, [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

}
