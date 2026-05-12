<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\API\DiscardServiceInterface;
use Illuminate\Http\Request;

class DiscardController extends Controller
{

    private $discardService;

    public function __construct(
        DiscardServiceInterface $discardService
    ) {
        $this->discardService = $discardService;
    }

    /*
     * 廃棄情報一覧を取得します。
     */
    public function getDiscardList(Request $request, $baseNumber)
    {
        return response()->json(
            $this->discardService->getDiscardList($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 廃棄情報保存
     */
    public function storeDiscardList(Request $request, $baseNumber)
    {
        if ($this->discardService->storeDiscardList(
            $baseNumber,
            $request->get('discard_order_number'),
            $request->get('discard_reason'),
            $request->get('package_number_list')
        )) {
            $dataResponse['message'] = __('api.message.discard.success');
            $statusCode = 201;
        } else {
            $dataResponse['message'] = __('api.message.discard.error');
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
     * バット廃棄情報一覧を取得します。
     */
    public function getVatDiscardList(Request $request, $baseNumber)
    {
        return response()->json(
            $this->discardService->getVatDiscardList($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * バット廃棄情報保存
     */
    public function storeVatDiscardList(Request $request, $baseNumber)
    {
        if ($this->discardService->storeVatDiscardList(
            $baseNumber,
            $request->get('vat_list')
        )) {
            $dataResponse['message'] = __('api.message.vat_discard.success');
            $statusCode = 201;
        } else {
            $dataResponse['message'] = __('api.message.vat_discard.error');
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
