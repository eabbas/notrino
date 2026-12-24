<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'city_id' => 'required|exists:province_cities,id',
            'name' => 'required|string|max:100',
            'family' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'postal_code' => 'required|string|max:20',
        ]);

        Auth::user()->addresses()->create([
            'city_id' => $request->city_id,
            'recipient_name' => $request->name,
            'recipient_family' => $request->family,
            'phone_number' => $request->phone,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
        ]);

        return back()->with('success', 'آدرس با موفقیت ثبت شد.');
    }
}
