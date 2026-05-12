<?php

return [

    'screen' => [
        'index' => [
            'page_title' => '工場在庫',
            'screen_title' => '工場在庫',
            'order_form' => [
                'lot_number' => 'ロット数',
                'package_number' => '袋数',
                'order_at' => '製造日',
                'factory_history' => '工場履歴▶',
                'submit' => '製造指示を出す',
            ],
            'confirm_create_modal' => [
                'confirm_text' => 'に製造します、よろしいですか？',
                'cancel_button' => 'キャンセル',
                'confirm_button' => '製造指示を出す',
            ],
            'order_list' => [
                'section_title' => '製造指示一覧',
                'item_number' => '品番',
                'item_name' => '商品名',
                'order_quantity' => '製造数',
                'ordered_at' => '製造日',
                'read_at' => '閲覧状況',
                'is_read' => '既読',
                'cancel_button' => '取消',
                'simulation_link' => '製造指示シミュレーション▶'
            ],
            'confirm_cancel_modal' => [
                'confirm_text' => '選択した製造指示を取り消します、よろしいですか？',
                'cancel_button' => 'キャンセル',
                'confirm_button' => '取消する',
            ],
            'stock_list' => [
                'section_title' => '在庫一覧',
                'item_number' => '品番',
                'item_name' => '商品名',
                'lot_number' => 'ロット番号',
                'current_count' => '在庫数',
                'expired_at' => '消費期限',
                'ordered_at' => '製造日時',
                'sent_count' => '出荷指示済'
            ],
            'widget' => [
                'safety_stock' => '安全在庫',
                'current_stock' => '在庫合計',
                'package' => '袋',
            ]
        ],
        'send' => [
            'page_title' => '出荷指示',
            'screen_title' => '出荷指示',
            'send_form' => [
                'send_to' => '出荷先',
                'package_number' => '袋数',
                'send_at' => '出荷日',
                'send_all' => '全て出荷',
                'factory_history' => '工場履歴▶',
                'submit' => '出荷指示を出す',
            ],
            'confirm_send_modal' => [
                'confirm_text' => 'よろしいですか？',
                'cancel_button' => 'キャンセル',
                'confirm_button' => '出荷指示を出す',
            ],
            'send_list' => [
                'section_title' => '出荷指示一覧',
                'item_number' => '品番',
                'item_name' => '商品名',
                'lot_number' => 'ロット番号',
                'order_quantity' => '出荷数',
                'receive_base_name' => '出荷先',
                'ordered_at' => '出荷日',
                'read_at' => '閲覧状況',
                'is_read' => '既読',
                'cancel_button' => '取消',
            ],
            'confirm_cancel_modal' => [
                'confirm_text' => '選択した出荷指示を取り消します、よろしいですか？',
                'cancel_button' => 'キャンセル',
                'confirm_button' => '取消する',
            ],
            'stock_list' => [
                'section_title' => '在庫一覧',
                'item_number' => '品番',
                'item_name' => '商品名',
                'lot_number' => 'ロット番号',
                'current_count' => '在庫数',
                'expired_at' => '消費期限',
                'ordered_at' => '製造日時',
                'sent_count' => '出荷指示済'
            ],
            'widget' => [
                'safety_stock' => '安全在庫',
                'current_stock' => '在庫合計',
                'package' => '袋',
            ]
        ],
        'history' => [
            'stock' => [
                'page_title' => '工場履歴',
                'screen_title' => '工場履歴',
                'type_list' => [
                    'stock' => '入庫履歴',
                    'send' => '出荷履歴',
                    'discard' => '廃棄履歴',
                ],
                'yesterday' => '＜　前日',
                'today' => '今日',
                'tomorrow' => '翌日　＞',
                'list' => [
                    'item_number' => '品番',
                    'item_name' => '商品名',
                    'lot_number' => 'ロット番号',
                    'stock_quantity' => '入庫数',
                    'stock_at' => '入庫日時'
                ],
                'back_button' => '戻る'
            ],
            'send' => [
                'page_title' => '工場履歴',
                'screen_title' => '工場履歴',
                'type_list' => [
                    'stock' => '入庫履歴',
                    'send' => '出荷履歴',
                    'discard' => '廃棄履歴',
                ],
                'yesterday' => '＜　前日',
                'today' => '今日',
                'tomorrow' => '翌日　＞',
                'list' => [
                    'item_number' => '品番',
                    'item_name' => '商品名',
                    'lot_number' => 'ロット番号',
                    'send_quantity' => '出荷数',
                    'send_to' => '出荷先',
                    'send_at' => '出荷日時',
                ],
                'back_button' => '戻る'
            ],
            'discard' => [
                'page_title' => '工場履歴',
                'screen_title' => '工場履歴',
                'type_list' => [
                    'stock' => '入庫履歴',
                    'send' => '出荷履歴',
                    'discard' => '廃棄履歴',
                ],
                'yesterday' => '＜　前日',
                'today' => '今日',
                'tomorrow' => '翌日　＞',
                'list' => [
                    'item_number' => '品番',
                    'item_name' => '商品名',
                    'lot_number' => 'ロット番号',
                    'discard_quantity' => '廃棄数',
                    'discard_time' => '廃棄日時',
                    'discard_reason' => '廃棄理由',
                ],
                'back_button' => '戻る'
            ]
        ],
        'simulation' => [
            'page_title' => '製造指示シミュレーション',
            'screen_title' => '製造指示シミュレーション',
            'extend' => '引当表を開く',
            'factory' => [
                'base_name' => '拠点名',
                'item_name' => '商品名',
                'lot_number' => 'ロット番号',
                'expired_at' => '消費期限',
                'count' => '在庫数',
            ],
            'shop' => [
                'base_name' => '拠点名',
                'item_name' => '商品名',
                'lot_number' => 'ロット番号',
                'expired_at' => '消費期限',
                'count' => '在庫数',
                'last_week_open' => '前週開封',
                'today_open' => '本日開封',
            ],
            'back' => '戻る'
        ],
        'extend' => [
            'page_title' => '引当表',
            'screen_title' => '引当表',
        ]
    ],

    'message' => [
        'index' => [
            'order_form' => [
                'success' => '製造指示を出しました。',
                'false' => 'エラーが発生しました。',
            ],
            'order_list' => [
                'no_data' => '該当のデータがありません',
                'get_list_false' => '製造指示一覧を取得することができません。',
            ],
            'order_cancel' => [
                'success' => '製造指示を取消しました。',
                'false' => 'エラーが発生しました。',
            ],
            'stock_list' => [
                'no_data' => '該当のデータがありません',
                'get_list_false' => '在庫一覧を取得することができません。',
            ],
        ],
        'send' => [
            'send_form' => [
                'success' => '出荷指示を出しました。',
                'false' => 'エラーが発生しました。',
            ],
            'send_list' => [
                'no_data' => '該当のデータがありません',
                'get_list_false' => '出荷指示一覧を取得することができません。',
            ],
            'send_cancel' => [
                'success' => '出荷指示を取消しました。',
                'false' => 'エラーが発生しました。',
            ],
            'stock_list' => [
                'no_data' => '該当のデータがありません',
                'get_list_false' => '在庫一覧を取得することができません。',
            ],
        ],
        'history' => [
            'stock' => [
                'list' => [
                    'no_data' => '該当のデータがありません',
                ]
            ],
            'send' => [
                'list' => [
                    'no_data' => '該当のデータがありません',
                ]
            ],
            'discard' => [
                'list' => [
                    'no_data' => '該当のデータがありません',
                ]
            ],
        ],
        'simulation' => [
            'factory' => [
                'no_data' => '該当のデータがありません'
            ],
            'shop' => [
                'no_data' => '該当のデータがありません'
            ]
        ]
    ]

];
