<?php

namespace App\Http\Controllers;

use App\Services\CommonServiceInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\BaseServiceInterface;
use App\Services\ItemServiceInterface;
use App\Services\ShopStockServiceInterface;
use Yajra\DataTables\DataTables;

class ShopStockController extends Controller
{
    private $baseService;
    private $commonService;
    private $itemService;
    private $shopStockService;

    public function __construct(
        BaseServiceInterface $baseService,
        CommonServiceInterface $commonService,
        ItemServiceInterface $itemService,
        ShopStockServiceInterface $shopStockService
    ) {
        $this->baseService = $baseService;
        $this->commonService = $commonService;
        $this->itemService = $itemService;
        $this->shopStockService = $shopStockService;
    }

    /*
    * 店舗画面を表示する
    */
    public function index()
    {
        $bases = $this->baseService->getAllShops();
        $items = $this->commonService->getAllItemList();

        return view('shop_stock.shop_stock_index')->with([
            'bases' => $bases,
            'items' => $items,
        ]);
    }

    /*
    * base_numberとitem_numberで店舗在庫を取得する
    */
    public function listDataShopStocks(Request $request)
    {
        $baseInformation = $this->baseService->getBase($request->base_number);
        $itemInformation = $this->itemService->getItemInfo($request->item_number);
        $totalAvailableShops = $this->baseService->getAvailableShops(
            $request->base_number,
            $request->item_number
        );
        $shopStockedItemRotList = $this->commonService->getShopStockedItemRotList(
            $request->base_number,
            $request->item_number
        );

        $dataList = [];

        foreach ($shopStockedItemRotList as $itemList)
        {
            $receiveCompletedAt = Carbon::parse($this->commonService->getReceiveCompletedTimeOfRot(
                $itemList->production_date,
                $itemList->serial_number,
                $itemList->base_number,
                $itemList->item_number
            ))->format('Y.m.d H:i');

            $dataList[] = [
                'base_number' => $baseInformation['base_number'],
                'base_name' => $baseInformation['base_name'],
                'item_number' => $itemInformation->item_number,
                'item_name' => $itemInformation->item_name,
                'lot_number' => $itemList->lot_number,
                'order_quantity' => $itemList->stocked_count,
                'expired_date' => createExpiredDate($itemInformation->freshness_days, $itemList->production_date),
                'receive_completed_at' => $receiveCompletedAt,
                'action' => [
                    'total_available_shops' => count($totalAvailableShops),
                    'base_number' => $baseInformation['base_number'],
                    'lot_number' => $itemList->lot_number,
                    'item_name' => $itemInformation->item_name,
                    'base_name' => $baseInformation['base_name'],
                ],
            ];
        }

        return Datatables::of($dataList)->make(true);
    }

    /*
    * 店舗在庫の合計安全在庫と合計注文数量を取得する
    */
    public function infoShopStocks(Request $request)
    {
        $baseNumber = $request->base_number;
        $itemNumber = $request->item_number;

        $totalSafetyStock = $this->shopStockService->getSafetyStockCount($baseNumber, $itemNumber);
        $this->commonService->getShopStockedItemList($baseNumber, $itemNumber);

        return response()->json([
            'totalSafetyStocks' => $totalSafetyStock,
            'totalOrderQuantity' => count($this->commonService
                ->getShopStockedItemList($baseNumber, $itemNumber)),
        ]);
    }

    /*
    * 店舗履歴画面を表示する
    */
    public function shopStocksHistory()
    {
        $now = Carbon::now();
        $bases = $this->baseService->getAllShops();
        $items = $this->commonService->getAllItemList();

        return view('shop_stock.shop_stock_history')->with([
            'bases' => $bases,
            'items' => $items,
            'now' => $now,
        ]);
    }

    /*
    * 入荷履歴データを取得する
    */
    public function listReceiveHistories(Request $request)
    {
        $receiveAchievements = $this->shopStockService->getReceiveAchievements(
            $request->base_number,
            $request->item_number,
            $request->filter_date
        );

        return Datatables::of($receiveAchievements)->make(true);
    }

    /*
    * 開封履歴データを取得する
    */
    public function listOpenHistories(Request $request)
    {
        $openAchievements = $this->shopStockService->getOpenAchievements(
            $request->base_number,
            $request->item_number,
            $request->filter_date
        );

        return Datatables::of($openAchievements)->make(true);
    }

    /*
    * 廃棄履歴データを取得する
    */
    public function listDiscardHistories(Request $request)
    {
        $discardAchievements = $this->shopStockService->getDiscardAchievements(
            $request->base_number,
            $request->item_number,
            $request->filter_date
        );

        return Datatables::of($discardAchievements)->make(true);
    }

    /*
    * バット履歴データを取得する
    */
    public function listVatDiscardHistories(Request $request)
    {
        $vatDiscardAchievements = $this->shopStockService->getVatDiscardAchievements(
            $request->base_number,
            $request->item_number,
            $request->filter_date
        );

        return Datatables::of($vatDiscardAchievements)->make(true);
    }

    /*
    * 移動履歴データを取得する
    */
    public function listMoveHistories(Request $request)
    {
        $moveAchievements = $this->shopStockService->getMoveAchievements(
            $request->base_number,
            $request->item_number,
            $request->filter_date
        );

        return Datatables::of($moveAchievements)->make(true);
    }

    /*
    * 店舗間移動画面を表示する
    */
    public function moveAchievements(Request $request)
    {
        $toBases = $this->baseService->getAvailableShops(
            $request->base_number,
            $request->item_number
        );

        $dataLotNumber = revertLotNumber($request->lot_number);

        if (count($dataLotNumber) === 0) {
            abort(500);
        }

        $itemList = $this->commonService->getShopStockedItemList(
            $request->base_number,
            $request->item_number
        );

        $sequentialList = [];

        foreach ($itemList as $item)
        {
            if (
                $item->production_date === $dataLotNumber['productionDate']
                && $item->serial_number === $dataLotNumber['serialNumber']
                && $item->base_number === $dataLotNumber['sendBaseNumber']
                && $item->item_number === $dataLotNumber['itemNumber']
            ){
                $sequentialList[] = $item->sequential_number;
            }
        }

        return view('shop_stock.shop_stock_move')->with([
            'requestData' => $request->all(),
            'sequentialNumbers' => $sequentialList,
            'toBases' => $toBases,
        ]);
    }

    /*
    * 店舗間移動リクエスト要求を処理します
    */
    public function createMoveAchievements(Request $request)
    {
        $dataLotNumber = revertLotNumber($request->lot_number);
        if (count($dataLotNumber) == 0) {
            $notification = ['error' =>  __('shop_stock.message.move.error')];
        } else {
            $moveReceiveAchievements = $this->shopStockService->getShopStocksByDataLotNumber($request, $dataLotNumber);

            $this->shopStockService->createMoveAchievements($moveReceiveAchievements)
                ? $notification = ['success' => __('shop_stock.message.move.success')]
                : $notification = ['error' =>  __('shop_stock.message.move.error')];
        }

        return redirect()->route('shop_stocks.list')->with('flash', $notification);
    }

    public function updateVatDiscard(Request $request)
    {
        if ($request->ajax())
        {
            $returnStatus = $this->shopStockService->updateVatDiscard(
                $request->get('vat_discard_number'),
                $request->get('vat_discard_quantity')
            );

            if ($returnStatus) {
                return response()->json(['success' => 'バット廃棄数変更完了！'], 200);
            }

            return response()->json(['error' => 'エラーが発生しました。'], 503);
        }

        return response()->json('Method Not Allowed', 405);
    }
}
