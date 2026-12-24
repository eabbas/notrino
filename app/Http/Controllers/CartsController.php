<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\carts;
use App\Models\category;
use App\Models\footer;
use App\Models\setting;
use App\Models\footer_express;

class CartsController extends Controller
{
    public function store(Request $request)
    {
        $user_id = Auth::id();
        if (!Auth::check()) {
            $user_id = $request->input('user_id');
        }
        $cart = carts::create([
            'product_id' => $request->product_id,
            'user_id' => $user_id,
            'quantity' => $request->quantity ? $request->quantity : 1,
        ]);

        return response()->json($cart);
    }
    public function delete(Request $request)
    {
        $cart = carts::where('user_id', $request->user_id)->where('product_id', $request->product_id)->where('order_id', null)->first();
        $data = $cart;
        if ($cart) {
            $cart->delete();
        }
        return response()->json($data);
    }
    public function update(Request $request)
    {

        $user_id = $request->input('user_id');
        if (Auth::check()) {
            $user_id = Auth::id();
        }
        $cart = carts::where(['product_id' => $request->product_id, 'user_id' => $user_id, 'order_id' => null])->first();
        $cart->quantity = $request->quantity ? $request->quantity : 1;
        $cart->save();
        return response()->json($cart);
    }
    public function list()
    {
        // $categories = category::all();
        // $setting = homeSetting::document();
        $footer_expresses = footer_express::all();
        $footers = footer::all();
        $settings = setting::all();

        $categories = Category::with(['products' => function ($query) {
            $query->with(['medias', 'attributes']);
        }])->where('id', '!=', 1)->get();


        foreach ($settings as $setting) {
            // dd($setting);
            $footerLogo = $setting->where('meta_key', 'footerLogo')->first();
            $footerDescription = $setting->where('meta_key', 'footerDescription')->first();
            $HeroBannerRight = $setting->where('meta_key', 'mainPageRightHeroBanner')->get();
            $HeroBannerLeft = $setting->where('meta_key', 'mainPageLeftHeroBanner')->get();
        }
        // dd($footerLogo);
        foreach ($footers as $value) {
            $footer['column_one'] = footer::where('column_id', '1')->get();
            $footer['column_two'] = footer::where('column_id', '2')->get();
            $footer['column_three'] = footer::where('column_id', '3')->get();
            $footer['column_four'] = footer::where('column_id', '4')->get();
            $footer['column_five'] = footer::where('column_id', '5')->get();
            $footer['column_six'] = footer::where('column_id', '6')->get();
            $footer['column_six'] = footer::where('column_id', '6')->get();
            $footer['column_six_title'] = footer::select('column_title')->where('column_id', '6')->first();
        }
        return view(
            "client.cart.cart",
            [
                'brands' => isset($brands) ? $brands : null,
                'sliders' => isset($sliders) ? $sliders : null,
                'footer_expresses' => isset($footer_expresses) ? $footer_expresses : null,
                'footer' => isset($footer) ? $footer : null,
                'footerLogo' => isset($footerLogo) ? $footerLogo : null,
                'footerDescription' => isset($footerDescription) ?  $footerDescription : null,
                'HeroBannerRight' => isset($HeroBannerRight) ?  $HeroBannerRight : null,
                'HeroBannerLeft' => isset($HeroBannerLeft) ? $HeroBannerLeft : null,
                'categories' => isset($categories) ? $categories : null,
                // 'cartCount' => $cartCount,
                // 'userCart' => $userCart
            ]
        );

        // return view('client.cart.cart', ['categories' => $categories]);
    }
}
