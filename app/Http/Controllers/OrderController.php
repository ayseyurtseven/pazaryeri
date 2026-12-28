<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')->where('user_id', auth()->id())->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = DB::table('orders')->where('user_id', auth()->id())->where('id', $id)->first();
        abort_unless($order, 404);
        $items = DB::table('order_items')->join('sub_orders', 'sub_orders.id', '=', 'order_items.sub_order_id')
            ->leftJoin('returns', 'returns.order_item_id', '=', 'order_items.id')
            ->where('sub_orders.order_id', $order->id)
            ->select('order_items.*', 'sub_orders.status as sub_order_status', 'sub_orders.cargo_company', 'sub_orders.tracking_number', 'returns.status as return_status')
            ->get();
        return view('orders.show', compact('order', 'items'));
    }
}
