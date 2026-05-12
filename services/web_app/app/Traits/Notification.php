<?php

namespace App\Traits;

use GuzzleHttp\Client;

trait Notification
{

    /*
     * 通知をプッシュします。
     */
    public function sendNotification($title, $body, $toBaseNumber, $clickAction)
    {
        return null;

        $client = new Client();
        $response = $client->post(
            config('gyozai.notification.url'),
            [
                'json' => [
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                        'sound' => 'default',
                        'badge' => config('gyozai.notification.badge'),
                        'click_action' => $clickAction
                    ],
                    'to' => '/topics/' . $toBaseNumber
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'key=' . config('gyozai.notification.key'),
                ]
            ]
        );
        createInfoLog('Send notification', $response);
    }

}
