<?php

return [
    'screen' => [
        'list' => [
            'page_title' => '廃棄一覧',
            'screen_title' => '廃棄一覧',
            'item_number' => '品番',
            'item_name' => '商品名',
            'lot_number' => 'ロット番号',
            'stock_quantity' => '在庫数',
            'base_name' => '拠点名',
            'expired_date' => '消費期限',
            'factory' => '工場',
            'button' => [
                'discard_by_lot_number' => 'ロット番号で廃棄する',
                'discard_history' => '廃棄履歴▶',
            ]
        ],
        'history' => [
            'page_title' => '廃棄履歴',
            'screen_title' => '廃棄履歴',
            'item_number' => '品番',
            'item_name' => '商品名',
            'lot_number' => 'ロット番号',
            'discard_quantity' => '廃棄数',
            'base_name' => '実行拠点',
            'discard_date' => '廃棄日時',
            'discard_reason' => '廃棄理由',
            'none' => 'なし',
            'filter' => [
                'year' => '年',
                'month' => '月',
                'day' => '日',
                'previous_day' => '＜ 前日',
                'this_day' => '今日',
                'next_day' => '翌日 ＞',
            ],
            'button' => [
                'back' => '戻る',
            ],
        ],
        'achievement' => [
            'page_title' => 'ロット番号で廃棄する',
            'screen_title' => 'ロット番号で廃棄する',
            'lot_number' => 'ロット番号',
            'table_name' => 'このロット番号の商品がある拠点',
            'base_name' => '拠点名',
            'store_quantity' => '在庫',
            'none' => 'なし',
            'factory' => '工場',
            'button' => [
                'back' => '戻る',
                'next' => '次へ',
            ],
            'confirm_modal' => [
                'confirm_text' => '選択したロット番号の在庫がある拠点に廃棄指示を出します、よろしいですか？',
                'confirm_button' => '廃棄指示を出す',
                'cancel_button' => 'キャンセル',
            ]
        ],
    ],

    'message' => [
        'list' => [
            'no_data' => '該当のデータがありません',
        ],
        'delete' => [
            'success' => '廃棄指示を出しました。',
            'error' => 'エラーが発生しました、もう一度廃棄してください。',
        ]
    ],
];
