<?php

namespace App\Http\Controllers;

use App\Models\PushNotification;
use Illuminate\Http\Request;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotificationController extends Controller
{
    public function sendNotification(){
        
        $auth = [
            'VAPID' => [
                'subject' => 'https://jafoson.com', // can be a mailto: or your website address
                'publicKey' => 'BAsjW3KDzJWNlxQop-tCTu9UBoywtkV3qhLSrXK3-Ro6XBHHtwm_CVVlaxbn_9C1oLwtHAKdBF_prt4ti9ZQqbk', // (recommended) uncompressed public key P-256 encoded in Base64-URL
                'privateKey' => 'lAwxXV0pZnbzg3qm5phCS04hL1ftulpIym6weKiNZqk', // (recommended) in fact the secret multiplier of the private key encoded in Base64-URL
            ],
        ];

        $webPush = new WebPush($auth);
        $payload = json_encode([
            'title' => "Push Notification Test",
            'body' => "Check this notification",
            'url' => route('admin-home')
        ]);

        $notifications = PushNotification::all();
        
        foreach ($notifications as $notification) {
            $webPush->sendOneNotification(
                Subscription::create($notification->subscriptions),
                $payload,
                ['TTL' => 5000]
            );
        }
        
    }
    public function saveSubscription(Request $request){
        $items = new PushNotification();
        $items->subscriptions = json_decode($request->sub);
        $items->save();

        return response()->json(['message' => 'added successfully'], 200);

    }
}
