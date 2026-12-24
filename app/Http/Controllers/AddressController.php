<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:province_cities,id',
            'address' => 'required|string',
            'postal_code' => 'required|string|max:20',
        ]);

        $user = Auth::user();

        $address = $user->addresses()->create([
            'city_id' => $request->city_id,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
        ]);

        return redirect()
            ->back()
            ->with('new_address_id', $address->id)
            ->with('success', 'آدرس با موفقیت ثبت شد.');
    }
}
