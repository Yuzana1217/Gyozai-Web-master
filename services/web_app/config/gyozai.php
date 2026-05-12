<?php

return [
    'encrypt' => [
        'method' => 'AES-256-CBC',
        'algorithm' => 'sha256',
        'key' => 'oGETERmAkInautricTicKYhOuRackErY',
        'iv' => 'oAsTrIVe',
    ],
    'email' => [
        'system_from_email' => 'no-reply@setjapan.co.jp',
        'send_password_subject' => 'ログイン情報'
    ],
    'stock' => [
        'package_per_lot' => 24
    ],
    'notification' => [
        'key' => 'AAAA8-_rfUI:APA91bENv9cJmL3bEbNog2QCnCKKu5LFO1m6DCu1XjGn6LEbdH3DOwGo4A0xpiv1zA1twnBbCwSdYBQ6QAC415rfxltAFcQ-klp9SJNzk0szGY9acXcU1r4O-2Rr3yArfhD57SNdDxSX',
        'url' => 'https://fcm.googleapis.com/fcm/send',
        'badge' => 1
    ]
];
