<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AfterSalesController extends Controller
{
    public function returnRequest(Request $request, int $itemId) {
        $data = $request->validate(['reason'=>'required|string|min:10|max:1500']);
        $item = DB::table('order_items')->join('sub_orders','sub_orders.id','=','order_items.sub_order_id')->join('orders','orders.id','=','sub_orders.order_id')->where('order_items.id',$itemId)->where('orders.user_id',auth()->id())->where('sub_orders.status','delivered')->select('order_items.*','sub_orders.updated_at as delivered_at')->first();
        abort_unless($item,404);
        abort_unless(now()->diffInDays($item->delivered_at) <= 14,422,'İade süresi 14 günü aşmış.');
        DB::table('returns')->updateOrInsert(['order_item_id'=>$itemId],['reason'=>$data['reason'],'status'=>'pending','refund_amount'=>$item->price*$item->quantity,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','İade talebin oluşturuldu.');
    }

    public function review(Request $request, int $itemId) {
        $data = $request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'nullable|string|max:2000']);
        $item = DB::table('order_items')->join('sub_orders','sub_orders.id','=','order_items.sub_order_id')->join('orders','orders.id','=','sub_orders.order_id')->where('order_items.id',$itemId)->where('orders.user_id',auth()->id())->where('sub_orders.status','delivered')->select('order_items.*')->first();
        abort_unless($item,403,'Yalnızca teslim edilmiş ürünleri değerlendirebilirsin.');
        $productId = DB::table('product_variants')->where('id',$item->variant_id)->value('product_id'); abort_unless($productId,404);
        DB::table('reviews')->updateOrInsert(['user_id'=>auth()->id(),'product_id'=>$productId],['order_item_id'=>$itemId,'rating'=>$data['rating'],'comment'=>$data['comment'] ?? null,'is_approved'=>false,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Yorumun yönetici onayına gönderildi.');
    }
}
