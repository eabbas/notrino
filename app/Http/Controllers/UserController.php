<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\role_user;
use App\Models\role;
use App\Models\User;
use App\Models\phone_code;
use App\Models\brands;
use App\Models\category;
use App\Models\footer_express;
use App\Models\footer;
use App\Models\setting;
use App\Models\province_cities;
use App\Models\product;
use App\Models\attribute;
use App\Models\media;
use App\Models\slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\Fluent\Concerns\Has;

class UserController extends Controller
{

    public function create()
    {
        return view('client.signup');
    }

    public function store(Request $request)
    {
        if ($request->rules) {
            $phone = User::where('phoneNumber', $request->phoneNumber)->first();
            if ($phone) {
                return redirect()->back()->with('message', 'این شماره تلفن قبلا استفاده شده');
            }
            $password = Hash::make($request->password);
            $user_id = User::insertGetId([
                'name' => $request->name,
                'family' => $request->family,
                'phoneNumber' => $request->phoneNumber,
                'password' => $password,
            ]);
            role_user::create(['role_id' => 2, 'user_id' => $user_id]);
            return to_route('login');
        }
        return to_route('signup');
    }

    public function check(Request $request)
    {
        $user = User::where('phoneNumber', $request->phoneNumber)->first();

        if ($user) {
            $checkHash = Hash::check($request->password, $user->password);
            if ($checkHash) {
                $user->role;
                Auth::login($user);
                return to_route('user.profile', [$user]);
            }
            return to_route('login');
        }
        return to_route('signup');
    }

    public function logout()
    {
        Auth::logout();
        return to_route('login');
    }

    public function index()
    {
        $users = User::all();
        return view('admin.user.index', ['users' => $users]);
    }

    public function panel()
    {
        $user = Auth::user();
        $user->role;

        if (!Auth::check()) {
            return to_route('login');
        }
        return view('admin.app.panel', ['user' => $user]);
    }

    public function profile()
    {
        $user = Auth::user();
        $user->role;
        return view('admin.user.profile', ['user' => $user]);
    }

    public function show(user $user)
    {
        return view('admin.user.single', ['user' => $user]);
    }

    public function edit(user $user)
    {
        $roles = role::all();
        return view('admin.user.edit', ['user' => $user, 'roles' => $roles]);
    }

    public function update(Request $request)
    {
        $user = User::find($request->id);
        if (isset($request->role)) {
            $role = role_user::where('user_id', $user->id)->delete();
            role_user::create([
                'user_id' => $user->id,
                'role_id' => $request->role
            ]);
        }
        $user->name = $request->name;
        $user->family = $request->family;
        if (isset($request->phoneNumber)) {
            $user->phoneNumber = $request->phoneNumber;
        }
        if (isset($request->email)) {
            $user->email = $request->email;
        }

        if ($request->password) {
            $password = Hash::make($request->password);
            $user->password = $password;
        }
        if ($request->main_image) {
            if ($user->main_image) {
                Storage::disk('public')->delete($user->main_image);
            }
            $name = $request->main_image->getClientOriginalName();
            $fullName = time() . '_' . $name;
            $path = $request->file('main_image')->storeAs('images', $fullName, 'public');
            $user->main_image = $path;
        }
        $user->save();
        return to_route('user.profile', [Auth::user()]);
    }

    public function delete(user $user)
    {

        $user->delete();
        return to_route('user.list');
    }

    public function login()
    {
        return view('client.login');
    }

    public function compelete_form()
    {
        return view('admin.user.compelete_form', ['user' => Auth::user()->role]);
    }

    public function save(Request $request)
    {
        $user = Auth::user();
        $user->role;

        $name = $request->main_image->getClientOriginalName();
        $fullName = time() . '_' . $name;
        $path = $request->file('main_image')->storeAs('images', $fullName, 'public');
        $user->main_image = $path;
        $user->email = $request->email;
        $user->save();
        return to_route('user.profile', [Auth::user()]);
    }

    // public function set_order(Request $request)
    // {
    //     dd($request->all());
    //     foreach ($request->titles as $key => $title) {
    //         order::create([
    //             'career_id' => $request->career,
    //             'slug' => $request->slug,
    //             'title' => $request->title,
    //             'count' => $request->count
    //         ]);
    //     }
    // }

    public function setting()
    {
        return view('admin.user.setting');
    }

    public function checkAuth(Request $request)
    {
        $bool = false;
        $user['validate'] = User::where('phoneNumber', $request->phoneNumber)->first();
        $code = phone_code::where('phoneNumber', $request->phoneNumber)->first();
        if ($code->code == $request->code) {
            $bool = true;
        }
        $user['checkCode'] = $bool;
        return response()->json($user);
    }

    public function create_user()
    {
        $roles = role::all();
        return view('admin.user.create', ['roles' => $roles]);
    }

    public function store_user(Request $request)
    {
        $password = Hash::make($request->password);
        $path = null;
        if (isset($request->main_image)) {
            $name = $request->main_image->getClientOriginalName();
            $fullName = time() . "_" . $name;
            $path = $request->file('main_image')->storeAs('images', $fullName, 'public');
        }
        $user_id = User::insertGetId([
            'name' => $request->name,
            'family' => $request->family,
            'phoneNumber' => $request->phoneNumber,
            'email' => $request->email,
            'main_image' => $path,
            'password' => $password,
        ]);
        role_user::create([
            'user_id' => $user_id,
            'role_id' => $request->role
        ]);
        return to_route('user.list');
    }

    public function send_code(Request $request)
    {
        $flag = false;
        $user = User::where('phoneNumber', $request->phoneNumber)->first();
        if ($user) {
            $flag = true;
        }
        if (!$flag) {
            $code = rand(1000, 10000);
            phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
            $apiKey = 'YTBhZjhlNDAtZGI1Zi00ZWQ1LTkwNmYtZWU2MWFhYTkzY2M0NTcxZGQ3ZjY2Yzk1MmNjZmFiM2M2ZjVmNjBhMDg2MTQ=';
            $client = new \IPPanel\Client($apiKey);
            $patternValues = [
                'activation_code' => $code,
            ];
            $bulkID = $client->sendPattern(
                '7fvdx77gveizxqn',  // pattern code
                '+983000505',  // originator
                $request->phoneNumber,  // recipient
                $patternValues,  // pattern values
            );
        }
        return response()->json(["flag" => $flag, "user" => $user]);
    }

    public function removeActivationCode(Request $request)
    {
        $row = phone_code::where('phoneNumber', $request->phoneNumber)->first();
        if ($row) {
            $row->delete();
        }
        return response()->json($row);
    }

    public function forget_password()
    {
        return view('client.forgetPassword');
    }
    public function set_password(Request $request)
    {
        $user = User::where('phoneNumber', $request->phoneNumber)->first();
        return to_route('reset_password', [$user]);
    }

    public function reset_password(User $user)
    {
        return view('client.setPassword', ['user' => $user]);
    }
    public function loginWithActivationCode(Request $request)
    {
        $flag = true;
        $user = User::where('phoneNumber', $request->phoneNumber)->first();
        if ($user) {
            $flag = false;
        }
        if (!$flag) {
            $code = rand(1000, 10000);
            phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
            $apiKey = 'YTBhZjhlNDAtZGI1Zi00ZWQ1LTkwNmYtZWU2MWFhYTkzY2M0NTcxZGQ3ZjY2Yzk1MmNjZmFiM2M2ZjVmNjBhMDg2MTQ=';
            $client = new \IPPanel\Client($apiKey);
            $patternValues = [
                'activation_code' => $code,
            ];
            $bulkID = $client->sendPattern(
                '7fvdx77gveizxqn',  // pattern code
                '+983000505',  // originator
                $request->phoneNumber,  // recipient
                $patternValues,  // pattern values
            );
        }
        return response()->json($flag);
    }
    public function checkUserPopup(Request $request)
    {
        $user = User::where('phoneNumber', $request['phoneNumber'])->first();
        if (isset($request['password'])) {
            if ($user) {
                if (Hash::check($request['password'], $user['password'])) {
                    Auth::login($user);
                    return redirect()->back()->with('success', "$user->name $user->family عزیز خوش آمدید.");
                } else {
                    return redirect()->back()->with('failure', "رمز عبور وارد شده اشتباه است.");
                }
            } else {
                return redirect()->back()->with('failure', "شماره مورد نظر یافت نشد ، ابتدا ثبت نام کنید.");
            }
        }
        if (isset($request['code'])) {
            $user = User::where('phoneNumber', $request['phoneNumber'])->first();
            Auth::login($user);
            return redirect()->back()->with('success', "$user->name $user->family عزیز خوش آمدید.");
        }
    }
    public function checkUserWithCode(Request $request)
    {
        $user = User::where('phoneNumber', $request['phoneNumber'])->first();
        Auth::login($user);
        return to_route('home')->with('success', "$user->name $user->family عزیز خوش آمدید.");
    }
    public function getCities($province)
    {
        $cities = province_cities::where('parent', $province)
            ->orderBy('title')
            ->get(['id', 'title']);

        return response()->json($cities);
    }

    public function checkout()
    {
        $user = Auth::user();
        $addresses = $user
            ? $user->addresses()->with('city.province')->get()
            : collect();
        // if (Auth::check()) {
        //     $user = Auth::user();
        // } else {
        //     $user = null;
        // }

        $brands = brands::all();
        $footer_expresses = footer_express::all();
        $footers = footer::all();
        $settings = setting::all();
        $products = product::all();
        $medias = media::all();
        $sliders = slider::all();
        $categories = Category::with(['products' => function ($query) {
            $query->with(['medias', 'attributes']);
        }])->where('id', '!=', 1)->get();
        $provinces = province_cities::where('parent', 0)
            ->orderBy('title')
            ->get();

        $attributes = attribute::all();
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
            "client.cart.checkout",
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
                'products' => isset($products) ? $products : null,
                'attributes' => isset($attributes) ? $attributes : null,
                'medias' => isset($medias) ? $medias : null,
                'user' => $user,
                'provinces' => $provinces,
                'addresses' => $addresses,
                // 'cartCount' => $cartCount,
                // 'userCart' => $userCart
            ]
        );
        // return view('client.cart.checkout' , ['user'=>$user]);
    }


    // public function continueCheckout(Request $request)
    // {
    //     $request->validate([
    //         'address_id' => 'required|integer',
    //         'products' => 'required|json',
    //         'shipping_type' => 'required|in:4,5',
    //     ]);

    //     $user = Auth::user();

    //     // بررسی معتبر بودن آدرس کاربر
    //     $address = $user->addresses()
    //         ->where('id', $request->address_id)
    //         ->first();

    //     if (!$address) {
    //         return back()->with('error', 'آدرس انتخاب‌شده معتبر نیست.');
    //     }

    //     // دریافت محصولات سبد خرید
    //     $items = json_decode($request->products, true);

    //     if (!is_array($items) || empty($items)) {
    //         return back()->with('error', 'سبد خرید خالی است.');
    //     }

    //     $total = 0;
    //     $checkoutProducts = [];

    //     foreach ($items as $item) {

    //         $productId = (int) ($item['product_id'] ?? 0);
    //         $quantity = (int) ($item['quantity'] ?? 0);

    //         if ($productId < 1 || $quantity < 1 || $quantity > 100) {
    //             return back()->with('error', 'اطلاعات محصول معتبر نیست.');
    //         }

    //         $product = product::find($productId);

    //         if (!$product) {
    //             return back()->with('error', 'یکی از محصولات سبد خرید پیدا نشد.');
    //         }

    //         $priceRial = (int) $product->price;

    //         $priceToman = $priceRial / 10;

    //         $discount = (float) $product->discount;

    //         $finalPrice = $priceToman - ($priceToman * $discount / 100);

    //         $finalPrice = (int) round($finalPrice);

    //         $total += $finalPrice * $quantity;

    //         $checkoutProducts[] = [
    //             'product_id' => $product->id,
    //             'title' => $product->title,
    //             'quantity' => $quantity,
    //             'price' => $finalPrice,
    //         ];
    //     }


    //     $shippingCost = $request->shipping_type == 4 ? 19000 : 32000;

    //     $total += $shippingCost;


    //     $amountRial = $total * 10;
    //     // dd($amountRial);
    //     $checkoutId = (string) Str::uuid();
    //     $factorId = random_int(10000, 99999);

    //     $redirect = route('bitpay.callback', [
    //         'checkout_id' => $checkoutId
    //     ]);

    //     $api = config('services.bitpay.key');

    //     if (!$api) {
    //         return back()->with('error', 'کلید درگاه پرداخت تنظیم نشده است.');
    //     }

    //     $name = trim($user->name . ' ' . $user->family);
    //     $email = $user->email ?? '';
    //     $description = 'پرداخت سفارش فروشگاه نوترینو';

    //     try {

    //         $result = $this->bitpayPost(
    //             'https://bitpay.ir/payment/gateway-send',
    //             [
    //                 'api' => $api,
    //                 'amount' => $amountRial,
    //                 'redirect' => $redirect,
    //                 'factorId' => $factorId,
    //                 'name' => $name,
    //                 'email' => $email,
    //                 'description' => $description,
    //             ]
    //         );

    //         $idGet = trim($result);

    //         if (!is_numeric($idGet) || (int) $idGet <= 0) {
    //             return back()->with(
    //                 'error',
    //                 'دریافت شناسه پرداخت از بیت‌پی ناموفق بود: ' . $idGet
    //             );
    //         }

    //         // ذخیره اطلاعات سفارش برای مرحله بازگشت از درگاه
    //         session()->put('pending_checkout', [
    //             'checkout_id' => $checkoutId,
    //             'user_id' => $user->id,
    //             'address_id' => $address->id,
    //             'products' => $checkoutProducts,
    //             'shipping_type' => $request->shipping_type,
    //             'shipping_cost' => $shippingCost,
    //             'total' => $total,
    //             'amount_rial' => $amountRial,
    //             'factor_id' => $factorId,
    //             'id_get' => $idGet,
    //         ]);

    //         return redirect()->away(
    //             'https://bitpay.ir/payment/gateway-' . $idGet . '-get'
    //         );
    //     } catch (\Throwable $e) {

    //         return back()->with(
    //             'error',
    //             'خطا در ارتباط با درگاه: ' . $e->getMessage()
    //         );
    //     }
    // }


    public function continueCheckout(Request $request)
    {
        \Log::info('CHECKOUT STEP 1: Request received', [
            'user_id' => Auth::id(),
            'address_id' => $request->address_id,
            'shipping_type' => $request->shipping_type,
            'products_received' => $request->has('products'),
        ]);

        // اعتبارسنجی اطلاعات دریافتی
        $request->validate([
            'address_id' => 'required|integer',
            'products' => 'required|json',
            'shipping_type' => 'required|in:4,5',
        ]);

        \Log::info('CHECKOUT STEP 2: Validation passed');

        $user = Auth::user();

        // بررسی آدرس انتخاب‌شده
        $address = $user->addresses()
            ->where('id', $request->address_id)
            ->first();

        if (!$address) {
            \Log::warning('CHECKOUT ERROR: Address not found');

            return back()->with('error', 'آدرس انتخاب‌شده معتبر نیست.');
        }

        \Log::info('CHECKOUT STEP 3: Address verified', [
            'address_id' => $address->id,
        ]);

        // دریافت محصولات سبد خرید
        $items = json_decode($request->products, true);

        if (!is_array($items) || empty($items)) {
            \Log::warning('CHECKOUT ERROR: Empty or invalid products');

            return back()->with('error', 'سبد خرید خالی است.');
        }

        \Log::info('CHECKOUT STEP 4: Products decoded', [
            'products_count' => count($items),
        ]);

        $total = 0;
        $checkoutProducts = [];

        // محاسبه قیمت محصولات
        foreach ($items as $index => $item) {

            $productId = (int) ($item['product_id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            \Log::info('CHECKOUT STEP 5: Checking product', [
                'index' => $index,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);

            // بررسی اطلاعات محصول
            if ($productId < 1 || $quantity < 1 || $quantity > 100) {

                \Log::warning('CHECKOUT ERROR: Invalid product data', [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);

                return back()->with('error', 'اطلاعات محصول معتبر نیست.');
            }

            $product = product::find($productId);

            if (!$product) {

                \Log::warning('CHECKOUT ERROR: Product not found', [
                    'product_id' => $productId,
                ]);

                return back()->with('error', 'یکی از محصولات سبد خرید پیدا نشد.');
            }

            // قیمت محصولات در دیتابیس به تومان ذخیره شده است
            $priceToman = (int) $product->price;

            // درصد تخفیف
            $discount = (float) $product->discount;

            // محاسبه قیمت بعد از تخفیف
            $finalPrice = $priceToman - ($priceToman * $discount / 100);

            $finalPrice = (int) round($finalPrice);

            // محاسبه مبلغ محصول با توجه به تعداد
            $productTotal = $finalPrice * $quantity;

            // اضافه کردن مبلغ محصول به جمع کل
            $total += $productTotal;

            \Log::info('CHECKOUT STEP 6: Product price calculated', [
                'product_id' => $product->id,
                'database_price_toman' => $priceToman,
                'price_toman' => $priceToman,
                'discount_percent' => $discount,
                'final_price_toman' => $finalPrice,
                'quantity' => $quantity,
                'product_total_toman' => $productTotal,
                'running_total_toman' => $total,
            ]);

            // ذخیره اطلاعات محصول برای ادامه فرایند سفارش
            $checkoutProducts[] = [
                'product_id' => $product->id,
                'title' => $product->title,
                'quantity' => $quantity,
                'price' => $finalPrice,
            ];
        }

        \Log::info('CHECKOUT STEP 7: All products calculated', [
            'products_count' => count($checkoutProducts),
            'products_total_toman' => $total,
        ]);

        // محاسبه هزینه ارسال فقط یک بار
        $shippingCost = $request->shipping_type == 4 ? 19000 : 32000;

        $total += $shippingCost;

        \Log::info('CHECKOUT STEP 8: Shipping added', [
            'shipping_type' => $request->shipping_type,
            'shipping_cost_toman' => $shippingCost,
            'total_toman' => $total,
        ]);

        // تبدیل مبلغ نهایی از تومان به ریال برای بیت پی
        $amountRial = $total * 10;

        \Log::info('CHECKOUT STEP 9: Payment amount prepared', [
            'total_toman' => $total,
            'amount_rial' => $amountRial,
        ]);

        // ایجاد شناسه سفارش و فاکتور
        $checkoutId = (string) Str::uuid();
        $factorId = random_int(10000, 99999);

        $redirect = route('bitpay.callback', [
            'checkout_id' => $checkoutId
        ]);

        // دریافت کلید درگاه
        $api = config('services.bitpay.key');

        if (!$api) {

            \Log::error('CHECKOUT ERROR: Bitpay API key is missing');

            return back()->with('error', 'کلید درگاه پرداخت تنظیم نشده است.');
        }

        $name = trim($user->name . ' ' . $user->family);
        $email = $user->email ?? '';
        $description = 'پرداخت سفارش فروشگاه نوترینو';

        \Log::info('CHECKOUT STEP 10: Sending request to Bitpay', [
            'amount_rial' => $amountRial,
            'factor_id' => $factorId,
            'redirect' => $redirect,
            'api_exists' => !empty($api),
        ]);

        try {

            // ارسال درخواست ایجاد پرداخت به بیت پی
            $result = $this->bitpayPost(
                'https://bitpay.ir/payment/gateway-send',
                [
                    'api' => $api,
                    'amount' => $amountRial,
                    'redirect' => $redirect,
                    'factorId' => $factorId,
                    'name' => $name,
                    'email' => $email,
                    'description' => $description,
                ]
            );

            \Log::info('CHECKOUT STEP 11: Bitpay response received', [
                'response' => $result,
            ]);

            $idGet = trim($result);

            // بررسی شناسه پرداخت دریافتی
            if (!is_numeric($idGet) || (int) $idGet <= 0) {

                \Log::error('CHECKOUT ERROR: Invalid Bitpay payment ID', [
                    'response' => $idGet,
                ]);

                return back()->with(
                    'error',
                    'دریافت شناسه پرداخت از بیت‌پی ناموفق بود: ' . $idGet
                );
            }

            \Log::info('CHECKOUT STEP 12: Payment ID received', [
                'id_get' => $idGet,
            ]);

            // ذخیره اطلاعات سفارش موقت در سشن
            session()->put('pending_checkout', [
                'checkout_id' => $checkoutId,
                'user_id' => $user->id,
                'address_id' => $address->id,
                'products' => $checkoutProducts,
                'shipping_type' => $request->shipping_type,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'amount_rial' => $amountRial,
                'factor_id' => $factorId,
                'id_get' => $idGet,
            ]);

            \Log::info('CHECKOUT STEP 13: Pending checkout saved');

            // انتقال کاربر به صفحه پرداخت بیت پی
            return redirect()->away(
                'https://bitpay.ir/payment/gateway-' . $idGet . '-get'
            );
        } catch (\Throwable $e) {

            \Log::error('CHECKOUT ERROR: Payment request failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with(
                'error',
                'خطا در ارتباط با درگاه: ' . $e->getMessage()
            );
        }
    }


    private function bitpayPost($url, array $data)
    {
        \Log::info('BITPAY STEP 1: CURL initialized', [
            'url' => $url,
            'amount' => $data['amount'] ?? null,
            'factorId' => $data['factorId'] ?? null,
            'redirect' => $data['redirect'] ?? null,
            'api_exists' => !empty($data['api']),
        ]);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        \Log::info('BITPAY STEP 2: Sending CURL request');

        $res = curl_exec($ch);

        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        \Log::info('BITPAY STEP 3: CURL response', [
            'response' => $res,
            'error' => $error,
            'http_code' => $httpCode,
        ]);

        curl_close($ch);

        if ($res === false) {
            throw new \Exception($error);
        }

        return $res;
    }

    // private function bitpayPost($url, array $data)
    // {
    //     \Log::info('BITPAY POST METHOD CALLED', [
    //         'url' => $url,
    //         'amount' => $data['amount'] ?? null,
    //         'redirect' => $data['redirect'] ?? null,
    //         'factorId' => $data['factorId'] ?? null,
    //         'api_exists' => !empty($data['api']),
    //     ]);

    //     $ch = curl_init();

    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    //     curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
    //     curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    //     $res = curl_exec($ch);

    //     $error = curl_error($ch);
    //     $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    //     \Log::info('BITPAY CURL RESULT', [
    //         'response' => $res,
    //         'error' => $error,
    //         'http_code' => $httpCode,
    //     ]);

    //     curl_close($ch);

    //     if ($res === false) {
    //         throw new \Exception($error);
    //     }

    //     return $res;
    // }
    public function bitpayCallback(Request $request)
    {
        $checkout = session('pending_checkout');

        if (
            !$checkout ||
            !hash_equals(
                (string) $checkout['checkout_id'],
                (string) $request->query('checkout_id', '')
            )
        ) {
            abort(403, 'اطلاعات پرداخت معتبر نیست.');
        }

        $request->validate([
            'trans_id' => 'required',
            'id_get' => 'required',
        ]);

        if ((string) $request->id_get !== (string) $checkout['id_get']) {
            abort(403, 'شناسه پرداخت مطابقت ندارد.');
        }

        try {

            $result = $this->bitpayPost(
                'https://bitpay.ir/payment/gateway-result-second',
                [
                    'api' => config('services.bitpay.key'),
                    'id_get' => $request->id_get,
                    'trans_id' => $request->trans_id,
                    'json' => 1,
                ]
            );

            $verification = json_decode($result);

            if (
                !$verification ||
                !isset($verification->status) ||
                (int) $verification->status !== 1
            ) {
                session()->put('payment_result', [
                    'success' => false,
                    'message' => 'پرداخت توسط درگاه تأیید نشد.',
                ]);

                session()->forget('pending_checkout');

                return redirect()->route('checkout')
                    ->with('error', 'پرداخت ناموفق بود.');
            }

            // بررسی مبلغ پرداخت‌شده
            if (
                !isset($verification->amount) ||
                (int) $verification->amount !== (int) $checkout['amount_rial']
            ) {
                abort(403, 'مبلغ پرداخت‌شده با مبلغ سفارش مطابقت ندارد.');
            }

            // بررسی شماره فاکتور در پاسخ درگاه
            if (
                isset($verification->factorId) &&
                (string) $verification->factorId !== (string) $checkout['factor_id']
            ) {
                abort(403, 'شماره فاکتور پرداخت معتبر نیست.');
            }

            session()->put('payment_result', [
                'success' => true,
                'message' => 'پرداخت با موفقیت تأیید شد.',
                'amount' => $checkout['total'],
                'trans_id' => $request->trans_id,
                'card_num' => $verification->cardNum ?? null,
            ]);

            session()->forget('pending_checkout');

            return redirect()->route('checkout')
                ->with('success', 'پرداخت با موفقیت انجام شد.');
        } catch (\Throwable $e) {

            return redirect()->route('checkout')
                ->with('error', 'خطا در تأیید پرداخت: ' . $e->getMessage());
        }
    }
}
