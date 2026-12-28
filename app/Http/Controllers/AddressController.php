<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\Address;
use App\Services\AddressBook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function __construct(private readonly AddressBook $addressBook) {}

    public function index(Request $request): View
    {
        return view('addresses.index', [
            'addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function store(AddressRequest $request): RedirectResponse
    {
        $this->addressBook->save($request->user(), $request->validated());

        return back()->with('success', 'Adresin kaydedildi.');
    }

    public function update(AddressRequest $request, Address $address): RedirectResponse
    {
        $this->authorize('manage', $address);
        $this->addressBook->save($request->user(), $request->validated(), $address);

        return back()->with('success', 'Adres güncellendi.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        $this->authorize('manage', $address);
        $address->delete();

        return back()->with('success', 'Adres silindi.');
    }
}
