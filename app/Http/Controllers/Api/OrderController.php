<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function list(){

        $orders = auth()->user()->orders()->with('course')->get();
        return OrderResource::collection($orders);
    }

    public function cancel($id){
        $id = (int)$id;
        $order = Order::find($id);
        
        if(!in_array($order->status, ['pending', 'failed'])){
            
            return response()->json([
                'status' => 'was payed'
            ], 418);
        }

        $order->status = 'cancelled';
        $order->save();

        return response()->json([
            'status' => 'success'
        ], 200);
    }
}
