<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Models\Category; use App\Models\Product; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash; use Illuminate\Support\Facades\DB; use Illuminate\Support\Str;
class V1Controller extends Controller {
 public function products(Request $request) { $p=Product::with(['category','brand','variants'])->where('status','approved')->latest()->paginate(min(50,max(1,$request->integer('per_page',20)))); return response()->json(['data'=>$p->items(),'meta'=>['current_page'=>$p->currentPage(),'last_page'=>$p->lastPage(),'total'=>$p->total()]]); }
 public function categories() { return response()->json(['data'=>Category::with('children')->orderBy('sort')->get()]); }
 public function login(Request $request) { $d=$request->validate(['email'=>'required|email','password'=>'required|string']); $u=\App\Models\User::where('email',$d['email'])->first(); if(!$u||!Hash::check($d['password'],$u->password)) return response()->json(['message'=>'E-posta veya şifre hatalı.'],422); $plain=Str::random(64); DB::table('api_tokens')->insert(['user_id'=>$u->id,'name'=>'ARMA API','token_hash'=>hash('sha256',$plain),'created_at'=>now(),'updated_at'=>now()]); return response()->json(['token'=>$plain,'token_type'=>'Bearer','user'=>['id'=>$u->id,'name'=>$u->name,'email'=>$u->email,'role'=>$u->role]]); }
 public function me() { return response()->json(['data'=>['id'=>auth()->id(),'name'=>auth()->user()->name,'email'=>auth()->user()->email,'role'=>auth()->user()->role]]); }
 public function orders() { return response()->json(['data'=>DB::table('orders')->where('user_id',auth()->id())->latest()->get()]); }
}
