<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __invoke(Request $request){
        $orderID = $request->input('order_id');
        $status = $request->input('status', 'pending');

        $order = Order::query()
        ->where([
            'order_id' => $orderID,
            'status' => 'pending',
        ])->first();

        if($order){
            $order->status = $status;
            $order->save();
        }
        return response()->noContent();
    }
}
