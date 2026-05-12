<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\API\OpenServiceInterface;
use Illuminate\Http\Request;

class OpenController extends Controller
{

    private $openService;

    public function __construct(
        OpenServiceInterface $openService
    ) {
        $this->openService = $openService;
    }

    /*
     * 開封予定情報一覧を取得します。
     */
    public function getOpenList(Request $request, $baseNumber)
    {
        return response()->json(
            $this->openService->getOpenList($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 開封完了情報保存
     */
    public function storeOpenList(Request $request, $baseNumber)
    {
        if ($this->openService->storeOpenList(
            $baseNumber,
            $request->get('package_number_list')
        )) {
            $dataResponse['message'] = __('api.message.open.success');
            $statusCode = 201;
        } else {
            $dataResponse['message'] = __('api.message.open.error');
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
