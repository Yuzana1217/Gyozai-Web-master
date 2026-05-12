<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\API\DeliveryServiceInterface;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{

    private $deliveryService;

    public function __construct(
        DeliveryServiceInterface $deliveryService
    ) {
        $this->deliveryService = $deliveryService;
    }

    /*
     * 出荷指示一覧を取得します。
     */
    public function getSendList(Request $request, $baseNumber)
    {
        return response()->json(
            $this->deliveryService->getSendList($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 出荷完了情報保存
     */
    public function storeSendList(Request $request, $baseNumber)
    {
        if ($this->deliveryService->storeSendList(
            $baseNumber,
            $request->get('delivery_order_number'),
            $request->get('package_number_list')
        )) {
            $dataResponse['message'] = __('api.message.delivery_sent.success');
            $statusCode = 201;
        } else {
            $dataResponse['message'] = __('api.message.delivery_sent.error');
            $statusCode = 503;
        }
        return response()->json($dataResponse, $statusCode, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Charset' => 'UTF-8'
        ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 入荷予定一覧を取得します。
     */
    public function getReceiveList(Request $request, $baseNumber) {
        return response()->json(
            $this->deliveryService->getReceiveList($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 出荷完了情報保存
     */
    public function storeReceiveList(Request $request, $baseNumber)
    {
        if ($this->deliveryService->storeReceiveList(
            $baseNumber,
            $request->get('delivery_order_number'),
            $request->get('package_number_list')
        )) {
            $dataResponse['message'] = __('api.message.delivery_receive.success');
            $statusCode = 201;
        } else {
            $dataResponse['message'] = __('api.message.delivery_receive.error');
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
