<?php

return [
    'screen' => [
        'list' => [
            'page_title' => '配送状況',
            'screen_title' => '配送状況',
            'delivery_order' => '出荷処理待ち',
            'send_achievements' => '配送中',
            'receive_achievements' => '配送済',
            'item_number' => '品番',
            'item_name' => '商品名',
            'lot_number' => 'ロット番号',
            'order_quantity' => '出荷数',
            'receive_base_name' => '出荷先',
            'ordered_at' => '出荷日',
            'read_at' => '閲覧状況',
            'send_completed_at' => '出荷日時',
            'receive_completed_at' => '入荷日時',
            'seen' => '既読',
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
                'discard_by_lot_number' => 'ロット番号で廃棄する',
                'discard_history' => '廃棄履歴',
            ],
            'confirm_modal' => [
                'confirm_text' => '選択した出荷指示を取り消します、よろしいですか？',
                'confirm_button' => '取消する',
                'cancel_button' => 'キャンセル',
            ]
        ],
    ],

    'message' => [
        'list' => [
            'no_data' => '該当のデータがありません',
        ],
        'delete' => [
            'success' => '出荷が削除されました。',
            'error' => 'エラーが発生しました、もう一度削除してください。',
        ]
    ],
];
