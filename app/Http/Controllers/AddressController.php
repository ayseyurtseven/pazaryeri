<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index() { return view('addresses.index', ['addresses' => auth()->user()->addresses()->latest()->get()]); }

    public function store(Request $request)
    {
        $data = $request->validate(['title'=>'required|string|max:80','city'=>'required|string|max:80','district'=>'required|string|max:80','full_address'=>'required|string|max:1500','is_default'=>'nullable|boolean']);
        DB::transaction(function () use ($data) {
            if (!empty($data['is_default'])) auth()->user()->addresses()->update(['is_default'=>false]);
            auth()->user()->addresses()->create($data);
        });
        return back()->with('success', 'Adresin kaydedildi.');
    }

    public function update(Request $request, Address $address)
    {
        abort_unless($address->user_id === auth()->id(), 404);
        $data = $request->validate(['title'=>'required|string|max:80','city'=>'required|string|max:80','district'=>'required|string|max:80','full_address'=>'required|string|max:1500','is_default'=>'nullable|boolean']);
        DB::transaction(function () use ($address, $data) {
            if (!empty($data['is_default'])) auth()->user()->addresses()->whereKeyNot($address->id)->update(['is_default'=>false]);
            $address->update($data);
        });
        return back()->with('success', 'Adres güncellendi.');
    }

    public function destroy(Address $address) { abort_unless($address->user_id === auth()->id(), 404); $address->delete(); return back()->with('success','Adres silindi.'); }
}
