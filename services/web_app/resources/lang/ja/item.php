<?php

return [

    'screen' => [
        'list' => [
            'page_title' => '商品管理',
            'screen_title' => '商品管理',
            'create_item_button' => '商品を追加する',
            'in_stock' => 'あり',
            'out_stock' => 'なし',
            'item_number' => '品番',
            'item_name' => '商品名',
            'freshness_days' => '期限',
            'weight' => '重量',
            'package_per_lot' => '袋/ロット',
            'inStock' => '在庫',
            'unit' => [
                'day' => '日',
            ],
            'button' => [
                'detail' => '詳細',
                'edit' => '編集',
                'delete' => '削除',
            ],
            'confirm_modal' => [
                'cancel' => 'キャンセル',
                'delete' => '商品を削除する',
                'confirm_text' => 'を削除します、よろしいですか？',
            ]
        ],
        'create' => [
            'page_title' => '商品を追加する',
            'screen_title' => '商品を追加する',
            'item_number' => '品番',
            'item_name' => '商品名',
            'freshness_days' => '期限',
            'weight' => '重量',
            'location_name' => '拠点名',
            'safety_stock' => '安全在庫',
            'name_placeholder' => 'ギョーザD',
            'button' => [
                'back' => '戻る',
                'next' => '次へ',
            ],
            'confirm_modal' => [
                'cancel' => 'キャンセル',
                'create' => '商品を追加する',
                'confirm_text' => 'を追加します、よろしいですか？'
            ]
        ],
        'detail' => [
            'page_title' => '商品詳細',
            'screen_title' => '商品を追加',
            'item_number' => '品番',
            'item_name' => '商品名',
            'freshness_days' => '期限',
            'weight' => '重量',
            'base_div' => '拠点種類',
            'location_name' => '拠点名',
            'safety_stock' => '安全在庫',
            'bases_of_item' => 'この商品に対する各拠点の安全在庫',
            'base_office_label' => '本部',
            'base_factory_label' => '工場',
            'base_shop_label' => '店舗',
            'button' => [
                'back' => '戻る',
                'next' => '次へ',
            ]
        ],
        'edit' => [
            'page_title' => '商品を編集する',
            'screen_title' => '商品を編集する',
            'item_number' => '品番',
            'item_name' => '商品名',
            'freshness_days' => '期限',
            'weight' => '重量',
            'location_name' => '拠点名',
            'safety_stock' => '安全在庫',
            'name_placeholder' => 'ギヨーザD',
            'button' => [
                'back' => '戻る',
                'next' => '次へ',
            ],
            'confirm_modal' => [
                'cancel' => 'キャンセル',
                'update' => '情報を変更する',
                'confirm_text' => 'の情報を変更します、よろしいですか？'
            ]
        ]
    ],

    'message' => [
        'list' => [
            'no_data' => '該当のデータがありません',
        ],
        'create' => [
            'success' => '商品が追加されました。',
            'error' => 'エラーが発生しました、もう一度追加してください。',
        ],
        'update' => [
            'success' => '商品が編集されました。',
            'error' => 'エラーが発生しました、もう一度編集してください。',
        ],
        'delete' => [
            'success' => '商品が削除されました。',
            'error' => 'エラーが発生しました、もう一度削除してください。',
        ]
    ],
];
