
@extends('app.document')

@section('title', 'رسید پرداخت | نوترینو')

@section('content')

@php
    $subtotal = (int) $order->cost;
    $shipping = (int) ($order->shipping_cost ?? 0);
    $total = $subtotal + $shipping;
@endphp

<div dir="rtl" class="w-11/12 mx-auto py-10 md:py-16">

    <div class="max-w-4xl mx-auto">

        {{-- وضعیت پرداخت --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 md:p-9 text-center mb-6">

            <div class="w-16 h-16 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </div>

            <h1 class="text-xl md:text-2xl font-bold text-gray-800 mb-3">
                پرداخت شما با موفقیت انجام شد
            </h1>

            <p class="text-sm text-gray-500">
                سفارش شما با موفقیت ثبت شد و در حال آماده‌سازی است.
            </p>

        </div>

        {{-- اطلاعات سفارش --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 md:p-7 mb-6">

            <div class="flex items-center justify-between gap-3 border-b border-gray-100 pb-5 mb-5">

                <h2 class="font-bold text-gray-800 text-lg">
                    اطلاعات سفارش
                </h2>

                <span class="text-xs font-semibold bg-orange-50 text-orange-600 rounded-lg px-3 py-2">
                    پرداخت موفق
                </span>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">

                <div>
                    <p class="text-gray-400 mb-2">شماره سفارش</p>
                    <p class="font-bold text-gray-800">
                        {{ $order->order_code ?? $order->id }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 mb-2">تاریخ سفارش</p>
                    <p class="font-bold text-gray-800">
                        {{ $order->date ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 mb-2">ساعت سفارش</p>
                    <p class="font-bold text-gray-800">
                        {{ $order->time ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 mb-2">شناسه تراکنش</p>
                    <p class="font-bold text-gray-800 break-all">
                        {{ $order->bitpay_trans_id ?? '—' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- اطلاعات خریدار --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 md:p-7 mb-6">

            <h2 class="font-bold text-gray-800 text-lg mb-5">
                اطلاعات خریدار و ارسال
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">

                <div>
                    <p class="text-gray-400 mb-2">نام خریدار</p>
                    <p class="font-medium text-gray-800">
                        {{ $order->user->name ?? '' }}
                        {{ $order->user->family ?? '' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 mb-2">شماره تماس</p>
                    <p class="font-medium text-gray-800">
                        {{ $order->user->phoneNumber ?? '—' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-gray-400 mb-2">آدرس ارسال</p>
                    <p class="font-medium text-gray-800 leading-7">
                        {{ $order->address->city->province->title ?? '' }}
                        {{ $order->address->city->title ?? '' }}
                        {{ $order->address->address ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 mb-2">کد پستی</p>
                    <p class="font-medium text-gray-800">
                        {{ $order->address->postal_code ?? '—' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- محصولات سفارش --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 md:p-7 mb-6">

            <h2 class="font-bold text-gray-800 text-lg mb-5">
                محصولات سفارش
            </h2>

            <div class="space-y-4">

                @foreach($order->carts as $item)

                    @php
                        $title = $item->snapshot_title
                            ?? $item->product->title
                            ?? $item->pack->title
                            ?? 'محصول';

                        $quantity = (int) $item->quantity;

                        $lineTotal = $item->line_total !== null
                            ? (int) $item->line_total
                            : ((int) $item->unit_price * $quantity);
                    @endphp

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">

                        <div>
                            <h3 class="font-semibold text-gray-800 text-sm">
                                {{ $title }}
                            </h3>

                            <p class="text-xs text-gray-400 mt-2">
                                تعداد: {{ $quantity }}
                            </p>
                        </div>

                        <div class="font-bold text-gray-800 text-sm">
                            {{ number_format($lineTotal) }}
                            <span class="text-xs font-normal text-gray-400">تومان</span>
                        </div>

                    </div>

                @endforeach

            </div>

        </div>

        {{-- جمع فاکتور --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 md:p-7">

            <h2 class="font-bold text-gray-800 text-lg mb-6">
                خلاصه پرداخت
            </h2>

            <div class="space-y-5 text-sm">

                <div class="flex items-center justify-between gap-3">
                    <span class="text-gray-500">جمع محصولات</span>
                    <span class="font-semibold text-gray-800">
                        {{ number_format($subtotal) }} تومان
                    </span>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <span class="text-gray-500">هزینه ارسال</span>
                    <span class="font-semibold text-gray-800">
                        {{ number_format($shipping) }} تومان
                    </span>
                </div>

                <div class="border-t border-dashed border-gray-200 pt-5 flex items-center justify-between gap-3">

                    <span class="font-bold text-gray-800">
                        مبلغ پرداخت‌شده
                    </span>

                    <span class="text-lg font-bold text-orange-600">
                        {{ number_format($total) }}
                        <span class="text-xs font-normal">تومان</span>
                    </span>

                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-8">

                <button onclick="window.print()"
                    class="flex-1 rounded-xl bg-orange-500 hover:bg-orange-600 text-white py-3 font-semibold transition">
                    چاپ رسید
                </button>

                <a href="{{ url('/') }}"
                    class="flex-1 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 py-3 font-semibold text-center transition">
                    بازگشت به فروشگاه
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
