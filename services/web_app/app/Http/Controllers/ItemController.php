<?php

namespace App\Http\Controllers;

use App\Services\CommonServiceInterface;
use Illuminate\Http\Request;
use App\Services\BaseServiceInterface;
use App\Services\ItemServiceInterface;
use Yajra\DataTables\DataTables;

class ItemController extends Controller
{
    private $baseService;
    private $commonService;
    private $itemService;

    public function __construct(
        BaseServiceInterface $baseService,
        CommonServiceInterface $commonService,
        ItemServiceInterface $itemService
    ) {
        $this->baseService = $baseService;
        $this->commonService = $commonService;
        $this->itemService = $itemService;
    }

    /*
    * 商品管理画面を表示する
    */
    public function index()
    {
        return view('item.item_index');
    }

    public function dataItems()
    {
        $items = $this->commonService->getAllItemListForItemList();

        return Datatables::of($items)
            ->editColumn('freshness_days', function ($item) {
                return $item['freshness_days'] . __('item.screen.list.unit.day');
            })
            ->editColumn('weight', function ($item) {
                return $item['weight'] . 'kg';
            })
            ->addColumn('action', function ($item) {
                return [
                    'item_number' => $item['item_number'],
                    'in_stock' => $item['in_stock'],
                ];
            })
            ->make(true);
    }

    /*
    * 商品追加画面を表示する
    */
    public function create()
    {
        $bases = $this->baseService->getBasesWithSafetyStocks(null);

        return view('item.item_create')->with([
            'bases' => $bases,
        ]);
    }

    /*
    * 商品データの保存する
    */
    public function store(Request $request)
    {
        // 商品追加リクエストデータを検証します
        $itemNumbers = $this->itemService->getNotAvailableNumber();
        $request->validate([
            'item_number' => 'required|string|notIn:' . implode(',', $itemNumbers),
            'item_name' => 'required|string',
            'freshness_days'=> 'required|integer',
            'weight' => 'required|integer',
            'package_per_lot' => 'required|integer|min:0',
            'safety_stock.*' => 'integer|nullable|min:0',
        ], [], [
            'item_number' => '品番',
            'item_name' => '商品名',
            'freshness_days'=> '期限',
            'weight' => '重量',
            'package_per_lot' => 'ロットの袋数',
            'safety_stock.*' => '安全在庫',
        ]);

        $this->itemService->createItem($request->all())
            ? $notification = ['success' => __('item.message.create.success')]
            : $notification = ['error' => __('item.message.create.error')];

        return redirect()->route('items.list')->with('flash', $notification);
    }

    /*
    * 商品詳細画面を表示する
    */
    public function detail(Request $request)
    {
        $itemNumber = $request->item_number;

        $item = $this->itemService->getDetailItem($itemNumber);
        $bases = $this->baseService->getBasesWithSafetyStocks($itemNumber);

        return view('item.item_detail')->with([
            'item' => $item,
            'bases' => $bases,
        ]);
    }

    /*
    * 商品を編集画面を表示する
    */
    public function edit(Request $request)
    {
        $itemNumber = $request->item_number;

        $item = $this->itemService->getItemInfo($itemNumber);
        $bases = $this->baseService->getBasesWithSafetyStocks($itemNumber);

        return view('item.item_edit')->with([
            'item' => $item,
            'bases' => $bases,
        ]);
    }

    /*
    * 商品更新のデータを保存する
    */
    public function update(Request $request)
    {
        // 商品編集リクエストデータを検証します
        $request->validate([
            'item_name' => 'required|string',
            'freshness_days'=> 'required|integer',
            'weight' => 'required|integer',
            'package_per_lot' => 'required|integer|min:0',
            'safety_stock.*' => 'integer|nullable|min:0',
        ], [], [
            'item_name' => '商品名',
            'freshness_days'=> '期限',
            'weight' => '重量',
            'package_per_lot' => 'ロットの袋数',
            'safety_stock.*' => '安全在庫',
        ]);

        $this->itemService->updateItem($request->all())
            ? $notification = ['success' => __('item.message.update.success')]
            : $notification = ['error' => __('item.message.update.error')];

        return redirect()->route('items.list')->with('flash', $notification);
    }

    /*
    * 商品を削除する
    */
    public function delete(Request $request)
    {
        $this->itemService->deleteItem($request->all())
            ? $notification = ['success' => __('item.message.delete.success')]
            : $notification = ['error' => __('item.message.delete.error')];

        return redirect()->route('items.list')->with('flash', $notification);
    }
}
