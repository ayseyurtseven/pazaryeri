<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerOrderController extends Controller
{
    private function seller() { $seller = auth()->user()->seller; abort_unless($seller && $seller->status === 'approved', 403); return $seller; }

    public function index() {
        $orders = DB::table('sub_orders')->join('orders','orders.id','=','sub_orders.order_id')->where('sub_orders.seller_id',$this->seller()->id)->select('sub_orders.*','orders.order_number','orders.created_at as ordered_at')->latest('sub_orders.created_at')->paginate(20);
        return view('seller.orders.index', compact('orders'));
    }

    public function update(Request $request, int $id) {
        $data = $request->validate(['status'=>'required|in:preparing,shipped,delivered,cancelled','cargo_company'=>'nullable|string|max:100','tracking_number'=>'nullable|string|max:120']);
        $sub = DB::table('sub_orders')->where('id',$id)->where('seller_id',$this->seller()->id)->first(); abort_unless($sub,404);
        $allowed = ['pending'=>['preparing','cancelled'],'preparing'=>['shipped','cancelled'],'shipped'=>['delivered'],'delivered'=>[],'cancelled'=>[],'returned'=>[]];
        abort_unless(in_array($data['status'],$allowed[$sub->status] ?? [],true),422,'Geçersiz sipariş durum geçişi.');
        DB::table('sub_orders')->where('id',$id)->update(['status'=>$data['status'],'cargo_company'=>$data['cargo_company'] ?? null,'tracking_number'=>$data['tracking_number'] ?? null,'updated_at'=>now()]);
        return back()->with('success','Sipariş durumu güncellendi.');
    }
}
