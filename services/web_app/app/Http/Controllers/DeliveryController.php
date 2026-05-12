<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\CommonServiceInterface;
use App\Services\ShopStockServiceInterface;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Session;

class DeliveryController extends Controller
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
     * 配送状況画面を表示する
     */
    public function index()
    {
        $now = Carbon::now();
        $items = $this->commonService->getAllItemList();

        return view('delivery.delivery_index')->with([
            'now' => $now,
            'items' => $items,
            'itemNumber' => Session::get('item_number'),
            'status' => Session::get('status'),
        ]);
    }

    /*
     * 出荷入荷指示データを取得する
     */
    public function getDeliveries(Request $request)
    {
        $deliveries = $this->shopStockService->getDeliveryByItemNumber(
            $request->item_number,
            $request->date
        );

        return Datatables::of($deliveries)
            ->addColumn('action', function ($delivery) {
                return $delivery['delivery_order_number'];
            })
            ->make(true);
    }

    public function getSendAchievements(Request $request)
    {
        $deliveries = $this->shopStockService->getSendAchievementsByItemNumber(
            $request->item_number,
            $request->date
        );

        return Datatables::of($deliveries)
            ->addColumn('action', function ($delivery) {
                return $delivery['delivery_order_number'];
            })
            ->make(true);
    }

    public function getSentAchievements(Request $request)
    {
        $deliveries = $this->shopStockService->getSentAchievementsByItemNumber(
            $request->item_number,
            $request->date
        );

        return Datatables::of($deliveries)
            ->addColumn('action', function ($delivery) {
                return $delivery['delivery_order_number'];
            })
            ->make(true);
    }

    /*
     * 配送削除リクエスト要求を処理します
     */
    public function delete(Request $request)
    {
        $this->shopStockService->deleteDeliveryOrders($request->delivery_order_number)
            ? $notification = ['success' => __('delivery.message.delete.success')]
            : $notification = ['error' => __('delivery.message.delete.error')];

        return redirect()->route('deliveries.list')->with([
            'item_number' => $request->item_number,
            'status' => $request->status,
            'flash' => $notification
        ]);
    }

}
