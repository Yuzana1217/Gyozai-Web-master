<?php

return [

    'screen' => [
        'list' => [
            'page_title' => '拠点管理',
            'screen_title' => '拠点管理',
            'create_base_button' => '拠点を追加する',
            'base_number' => '拠点番号',
            'base_division' => '拠点種類',
            'base_name' => '拠点名',
            'base_safety_setting' => '安全在庫設定',
            'base_handling_item' => '取扱商品',
            'edit_button' => '編集',
        ],
        'create' => [
            'title' => '拠点を追加する',
            'screen_title' => '拠点を追加する',
            'base_number' => '拠点番号',
            'base_division' => '拠点種類',
            'base_factory_label' => '工場',
            'base_shop_label' => '店舗',
            'base_name' => '拠点名',
            'base_safety_setting' => '安全在庫設定',
            'base_safety_setting_yes' => 'あり',
            'base_safety_setting_no' => 'なし',
            'base_handling_item' => '取扱商品',
            'back_button' => '戻る',
            'next_button' => '次へ',
            'confirm_modal' => [
                'confirm_text' => 'を追加します、よろしいですか？',
                'confirm_button' => '拠点を追加する',
                'cancel_button' => 'キャンセル',
            ]
        ],
        'edit' => [
            'title' => '拠点を編集する',
            'screen_title' => '拠点を編集する',
            'base_number' => '拠点番号',
            'base_division' => '拠点種類',
            'base_name' => '拠点名',
            'base_safety_setting' => '安全在庫設定',
            'base_safety_setting_yes' => 'あり',
            'base_safety_setting_no' => 'なし',
            'base_handling_item' => '取扱商品',
            'back_button' => '戻る',
            'next_button' => '次へ',
            'delete_button' => '拠点を削除する',
            'confirm_modal' => [
                'confirm_text' => 'の情報を変更します、よろしいですか？',
                'confirm_button' => '拠点の情報を変更する',
                'cancel_button' => 'キャンセル',
            ],
            'delete_modal' => [
                'confirm_text' => 'を削除します、よろしいですか？',
                'confirm_button' => '拠点を削除する',
                'cancel_button' => 'キャンセル',
            ]
        ]
    ],

    'message' => [
        'list' => [
            'no_data' => '該当のデータがありません',
            'safety_stock_yes' => 'あり',
            'safety_stock_no' => 'なし',
            'base_office_label' => '本部',
            'base_factory_label' => '工場',
            'base_shop_label' => '店舗',
            'base_other_label' => 'その他'
        ],
        'create' => [
            'success' => '拠点が追加されました。',
            'false' => 'エラーが発生しました、もう一度追加してください。',
        ],
        'update' => [
            'success' => '拠点が編集されました。',
            'false' => 'エラーが発生しました、もう一度編集してください。',
        ],
        'delete' => [
            'success' => '拠点が削除されました。',
            'false' => 'エラーが発生しました、もう一度削除してください。',
        ]
    ]

];
