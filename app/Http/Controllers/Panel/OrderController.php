<?php

namespace App\Http\Controllers\Panel;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __invoke(){
        return view('orders', [
            'orders' => Order::with('course')->get(),
        ]);
    }
}
