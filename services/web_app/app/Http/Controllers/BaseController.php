<?php

namespace App\Http\Controllers;

use App\Services\BaseServiceInterface;
use App\Services\ItemServiceInterface;
use Illuminate\Http\Request;

class BaseController extends Controller
{

    private $baseService;
    private $itemService;

    public function __construct(
        BaseServiceInterface $baseService,
        ItemServiceInterface $itemService
    ) {
        $this->baseService = $baseService;
        $this->itemService = $itemService;
    }

    /*
     * 拠点一覧画面を表示
     */
    public function index()
    {
        return view('base.base_index')->with([
            'baseList' => $this->baseService->getListBase()
        ]);
    }

    /*
     * 拠点追加画面を表示します
     */
    public function create()
    {
        return view('base.base_create')->with([
            'itemList' => $this->itemService->getListAll()
        ]);
    }

    /*
     * 拠点追加リクエスト要求を処理します
     */
    public function store(Request $request)
    {
        // 拠点追加リクエストデータを検証します
        $request->validate([
            'base_number' => 'required|alpha_num|size:2|unique:bases',
            'base_div' => 'required|in:2,3',
            'base_name' => 'required|string|max:50',
            'safety_stock_flg' => 'required|in:0,1',
            'items' => 'nullable',
            'items.*' => 'in:' . $this->listItemNumber(),
        ], [], [
            'base_number' => '拠点番号',
            'base_name' => '拠点名',
            'items' => '商品',
        ]);

        // 検証済みデータをデータベースに挿入します
        $this->baseService->createBase($request->all())
            ? $notification = ['success' => __('base.message.create.success')]
            : $notification = ['error' => __('base.message.create.false')];

        return redirect()->route('base.list')->with('flash', $notification);
    }

    /*
     * 拠点編集画面を表示します。
     */
    public function edit(Request $request, $id)
    {
        return view('base.base_edit')->with([
            'base' => $this->baseService->getBase($id)
        ]);
    }

    /*
     * 拠点編集リクエスト要求を処理します
     */
    public function update(Request $request, $id)
    {
        // 拠点編集リクエストデータを検証します
        $request->validate([
            'base_name' => 'required|string|max:50',
            'safety_stock_flg' => 'required|in:0,1',
            'items' => 'nullable',
            'items.*' => 'in:' . $this->listItemNumber(),
        ], [], [
            'base_name' => '拠点名',
            'items' => '商品',
        ]);

        // 検証済みデータをデータベースに更新します
        $this->baseService->updateBase($request->all(), $id)
            ? $notification = ['success' => __('base.message.update.success')]
            : $notification = ['error' => __('base.message.update.false')];

        return redirect()->route('base.list')->with('flash', $notification);
    }

    /*
     * 全部商品番号を取得（検証のため）
     */
    private function listItemNumber()
    {
        $listItemNumber = [];
        foreach ($this->itemService->getListAll() as $item)
        {
            $listItemNumber[] = $item->item_number;
        }

        return implode(',', $listItemNumber);
    }

    /*
     * 拠点削除リクエスト要求を処理します
     */
    public function destroy(Request $request, $id)
    {
        // 拠点を削除します
        $this->baseService->deleteBase($id)
            ? $notification = ['success' => __('base.message.delete.success')]
            : $notification = ['error' => __('base.message.delete.false')];

        return redirect()->route('base.list')->with('flash', $notification);
    }

}
