<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\API\CommonServiceInterface;
use Illuminate\Http\Request;

class CommonController extends Controller
{

    private $commonService;

    public function __construct(
        CommonServiceInterface $baseService
    ) {
        $this->commonService = $baseService;
    }

    /*
     * 拠点一覧をデータベースから取得します。
     */
    public function getListBase(Request $request)
    {
        return response()->json(
            $this->commonService->getListBase(),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * 通知のカウントを取得します。
     */
    public function getNotificationCount(Request $request, $baseNumber)
    {
        return response()->json(
            $this->commonService->getNotificationCount($baseNumber),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Charset' => 'UTF-8'
            ],
            JSON_UNESCAPED_UNICODE
        );
    }

}
