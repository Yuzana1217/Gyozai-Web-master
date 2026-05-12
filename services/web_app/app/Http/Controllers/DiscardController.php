<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\CommonServiceInterface;
use App\Services\ShopStockServiceInterface;
use Yajra\DataTables\DataTables;

class DiscardController extends Controller
{
    private $commonService;
    private $shopStockService;

    public function __construct(
        CommonServiceInterface $commonService,
        ShopStockServiceInterface $shopStockService
    ) {
        $this->commonService = $commonService;
        $this->shopStockService = $shopStockService;
    }

    /*
     * 廃棄一覧画面を表示する
     */
    public function listShopStocks()
    {
        $now = Carbon::now();

        return view('discard.discard_index')->with([
            'now' => $now,
        ]);
    }

    /*
     * 全て店舗在庫を取得する
     */
    public function listDataShopStocks()
    {
        $allAvailableRotList = $this->commonService->getAllAvailableRotList();

        $resultList = [];

        foreach ($allAvailableRotList as $rot)
        {
            if ($rot['expired_status'] || $rot['discard_order_number'] !== null)
            {
                $resultList[] = $rot;
            }
        }

        return Datatables::of($resultList)->make(true);
    }

    /*
     * 廃棄履歴画面を表示する
     */
    public function discardHistories()
    {
        $now = Carbon::now();
        $discardItems = $this->shopStockService->getDiscardItems();

        return view('discard.discard_history')->with([
            'now' => $now,
            'discardItems' => $discardItems,
        ]);
    }

    /*
     * 廃棄実績データを取得する
     */
    public function listDiscardHistories(Request $request)
    {
        $discardHistories = $this->shopStockService->getAllDiscardAchievements(
            $request->item_number,
            $request->date
        );

        return Datatables::of($discardHistories)
            ->make(true);
    }

    /*
     * ロット番号で廃棄する画面を表示する
     */
    public function discard()
    {
//        $productionAchievements = $this->shopStockService->getAvailableLotNumbers();

        $discardAvailableRotList = $this->commonService->getDiscardAvailableRotList();

        return view('discard.discard_achievement')->with([
            'productionAchievements' => $discardAvailableRotList
        ]);
    }

    /*
     * ロット番号の商品がある拠点
     */
    public function getShopStocksByLotNumber(Request $request)
    {
        $bases = $this->shopStockService->getShopStocksByLotNumber($request);

        return Datatables::of($bases)->make(true);
    }

    /*
     * 廃棄リクエスト要求を処理します
     */
    public function discardShopStocks(Request $request)
    {
        $productionDate = $request->get('production_date');
        $serialNumber = $request->get('serial_number');
        $baseNumber = $request->get('base_number');

        $this->shopStockService->discardShopStocksByProductionOrderNumber($productionDate, $serialNumber, $baseNumber)
            ? $notification = ['success' => __('discard.message.delete.success')]
            : $notification = ['error' => __('discard.message.delete.error')];

        return redirect()->route('discard.list')->with('flash', $notification);
    }
}
