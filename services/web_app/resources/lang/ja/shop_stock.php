<?php

return [
    'screen' => [
        'list' => [
            'page_title' => '店舗在庫',
            'screen_title' => '店舗在庫',
            'table_name' => '在庫一覧',
            'item_number' => '品番',
            'item_name' => '商品名',
            'lot_number' => 'ロット番号',
            'stock_quantity' => '在庫数',
            'expired_date' => '消費期限',
            'arrival_date' => '入荷日時',
            'safety_stock' => '安全在庫',
            'total_stock' => '在庫合計',
            'unit' => '袋',
            'null' => 'なし',
            'button' => [
                'store_history' => '店舗履歴▶',
                'move_between_stores' => '店舗間移動',
            ]
        ],
        'history' => [
            'page_title' => '店舗履歴',
            'screen_title' => '店舗履歴',
            'select_content' => [
                'receipt_history' => '入荷履歴',
                'open_history' => '開封履歴',
                'discard_history' => '廃棄履歴',
                'vat_discard_history' => 'バット履歴',
                'move_history' => '移動履歴',
            ],
            'item_number' => '品番',
            'item_name' => '商品名',
            'lot_number' => 'ロット番号',
            'order_quantity' => '入荷数',
            'receive_completed_at' => '入荷日時',
            'open_quantity' => '開封数',
            'open_date' => '開封日時',
            'discard_quantity' => '廃棄数',
            'discard_date' => '廃棄日時',
            'discard_reason' => '廃棄理由',
            'base_name' => '店舗名',
            'vat_discard_quantity' => '廃棄数',
            'vat_discard_date' => '廃棄日時',
            'individual_number' => '個別番号',
            'from_base_name' => '移動元',
            'to_base_name' => '移動先',
            'move_date' => '移動日時',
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
        'move' => [
            'page_title' => '店舗間移動',
            'screen_title' => '店舗間移動',
            'to_base_name' => '移動先',
            'move_store' => '移動在庫',
            'lot_number' => '商品ロット番号',
            'select_all' => '全選択',
            'button' => [
                'back' => '戻る',
                'next' => '次へ',
                'cancel' => 'キャンセル',
                'move_achievement' => '店舗間移動する',
            ]
        ],
    ],

    'message' => [
        'move' => [
            'success' => '店舗間移動しました。',
            'error' => 'エラーが発生しました、もう一度移動してください。',
        ]
    ],
];
