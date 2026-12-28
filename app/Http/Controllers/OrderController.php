<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')->where('user_id', auth()->id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = DB::table('orders')->where('user_id', auth()->id())->where('id', $id)->first();
        abort_unless($order, 404);
        $items = DB::table('order_items')->join('sub_orders', 'sub_orders.id', '=', 'order_items.sub_order_id')
            ->where('sub_orders.order_id', $order->id)->select('order_items.*')->get();
        return view('orders.show', compact('order', 'items'));
    }
}
