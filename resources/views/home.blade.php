@extends('app.document')

@section('title', 'فروشگاه نوترینو')

@section('content')
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
    <link rel="stylesheet" href="{{ asset('css/storyStyles.css') }}">

    @session('clearStorage')
        <script>
            localStorage.clear();
        </script>
    @endsession

    <div id="messageBox"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">
        {{-- <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div> --}}

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800 text-center" id="messageTitle"></p>
        </div>

        <button type="button"
            onclick="this.closest('#messageBox').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="contactMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('contactMessage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                {{ session('contactMessage') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#contactMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="setOrderMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('clearStorage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                سفارش با موفقیت ثبت شد
            </p>
            <p class="text-xs text-gray-500 mt-1">
                سفارش شما با موفقیت در سیستم ثبت گردید.
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="passwordUpdate"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                عملیات موفقیت‌آمیز بود
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#passwordUpdate').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <style>
*::selection{
  background-color: var(--color-primary-500);
  color: #fff;
}
:root {
  --color-red-100: oklch(93.6% 0.032 17.717);
  --color-red-200: oklch(88.5% 0.062 18.334);
  --color-red-400: oklch(70.4% 0.191 22.216);
  --color-red-500: oklch(63.7% 0.237 25.331);
  --color-red-600: oklch(57.7% 0.245 27.325);
  --color-red-700: oklch(50.5% 0.213 27.518);
  --color-yellow-500: oklch(79.5% 0.184 86.047);
  --color-yellow-600: oklch(68.1% 0.162 75.834);
  --color-yellow-700: oklch(55.4% 0.135 66.442);
  --color-green-300: oklch(87.1% 0.15 154.449);
  --color-green-400: oklch(79.2% 0.209 151.711);
  --color-green-500: oklch(72.3% 0.219 149.579);
  --color-green-600: oklch(62.7% 0.194 149.214);
  --color-green-700: oklch(52.7% 0.154 150.069);
  --color-green-800: oklch(44.8% 0.119 151.328);
  --color-sky-500: oklch(68.5% 0.169 237.323);
  --color-sky-600: oklch(58.8% 0.158 241.966);
  --color-blue-400: oklch(70.7% 0.165 254.624);
  --color-blue-500: oklch(62.3% 0.214 259.815);
  --color-blue-600: oklch(54.6% 0.245 262.881);
  --color-blue-700: oklch(48.8% 0.243 264.376);
  --color-pink-300: oklch(82.3% 0.12 346.018);
  --color-pink-500: oklch(65.6% 0.241 354.308);
  --color-gray-100: oklch(96.7% 0.003 264.542);
  --color-gray-200: oklch(92.8% 0.006 264.531);
  --color-gray-300: oklch(87.2% 0.01 258.338);
  --color-gray-400: oklch(70.7% 0.022 261.325);
  --color-gray-500: oklch(55.1% 0.027 264.364);
  --color-gray-600: oklch(44.6% 0.03 256.802);
  --color-gray-700: oklch(37.3% 0.034 259.733);
  --color-gray-800: oklch(27.8% 0.033 256.848);
  --color-gray-900: oklch(21% 0.034 264.665);
  --color-zinc-50: oklch(98.5% 0 0);
  --color-zinc-100: oklch(96.7% 0.001 286.375);
  --color-zinc-200: oklch(92% 0.004 286.32);
  --color-zinc-300: oklch(87.1% 0.006 286.286);
  --color-zinc-400: oklch(70.5% 0.015 286.067);
  --color-zinc-500: oklch(55.2% 0.016 285.938);
  --color-zinc-600: oklch(44.2% 0.017 285.786);
  --color-zinc-700: oklch(37% 0.013 285.805);
  --color-zinc-800: oklch(27.4% 0.006 286.033);
  --color-primary-300: #f7b518;
  --color-primary-400: #f39e1d;
  --color-primary-500: #f28822;
  --color-primary-600: #ed7224;
  --color-primary-700: #ea5d25;
  --color-primary-800: #e64624;
}
.slider {
    position: relative;
    /* max-width: 800px; */
    border-radius: 35px;
    object-fit: cover;
    /* width: 100%; */
    /* height: ; */
    /* rounded-3xl object-cover w-full h-35 mx-auto md:h-[320px] */
    margin: auto;
    overflow: hidden;
}

.slides {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.slide {
    min-width: 100%;
    /* height: 400px; */
    background-size: cover;
    background-position: center;
}

.prev, .next {
    position: absolute;
    z-index: 25;
    top: 50%;
    transform: translateY(-50%);
    /* background: rgba(0,0,0,0.5); */
    color: rgb(6, 6, 6);
    border: none;
    padding: 15px;
    cursor: pointer;
    font-size: 18px;
}

/* تغییر موقعیت دکمه‌ها برای RTL */
.prev { right: 10px; } /* قبلاً left بود */
.next { left: 10px; } /* قبلاً right بود */

/* اگر می‌خواهید فلش‌ها هم معکوس شوند */
.prev::after { content: '❮'; }
.next::after { content: '❯'; }






.labal_1 {
  transition: all 300ms;
  /* transition:all 800ms; */
}
.labal_1:hover .labal_1-1{
  visibility: visible;
}
.labal_2 {
  transition: all 300ms;
  /* transition: all 2s; */
}
.labal_2:hover .labal_2-2 {
  visibility: visible;
}
.labal_3 {
  transition: all 300ms;
  /* transition: all 5s; */
}
.labal_3:hover .labal_3-3 {
  visibility: visible;
}
.mmde:hover svg path {
  fill: var(--color-primary-500);
}
.labal_4 {
  transition: all 300ms;
  /* transition: all 300ms; */
}
.labal_4:hover .labal_4-4 {
  visibility: visible;
}

.svg:hover svg:last-child {
  fill: var(--color-primary-500);
  transition: all 300ms;
  /* transition: all 300ms; */
  transform: rotate(180deg);
}
.category:hover div:first-child{
  box-shadow: 0 0 15px 1px var(--color-primary-500);
  border-color: var(--color-primary-500);
}
.menu-mobile-slid{
   /* transform: translateX(525px); */
    transition: all 500ms ease-out;
}
/* #hambeger:checked + .menu-mobile-slid{
  transform: translateX(-300px);
} */
</style>
<main class="relative z-1 w-full overflow-x-clip">
<!-- hero slider -->
      <section class="relative w-full">
        
        <div class="slider relative mx-auto w-[93%] md:w-[95%]">
                      <svg class="absolute -left-2 rotate-180 top-7 z-10 w-auto hidden md:block" width="70" height="255" viewBox="0 0 76 285" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g filter="url(#filter0_d_6_41)">
              <path d="M70 275V10C70 86 14 91.0878 14 142.752C14 194.416 70 201 70 275Z" fill="white"></path>
            </g>
            <defs>
              <filter id="filter0_d_6_41" x="0" y="0" width="76" height="285" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                  <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                  <feOffset dx="-4"></feOffset>
                  <feGaussianBlur stdDeviation="5"></feGaussianBlur>
                  <feComposite in2="hardAlpha" operator="out"></feComposite>
                  <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.08 0"></feColorMatrix>
                  <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_6_41"></feBlend>
                  <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_6_41" result="shape"></feBlend>
                </filter>
              </defs>
            </svg>
            <svg class="absolute -right-2 top-7 z-10 w-auto hidden md:block" width="70" height="255" viewBox="0 0 76 285" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g filter="url(#filter0_d_6_41)">
                <path d="M70 275V10C70 86 14 91.0878 14 142.752C14 194.416 70 201 70 275Z" fill="white"></path>
              </g>
              <defs>
              <filter id="filter0_d_6_41" x="0" y="0" width="76" height="285" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                <feOffset dx="-4"></feOffset>
                <feGaussianBlur stdDeviation="5"></feGaussianBlur>
                <feComposite in2="hardAlpha" operator="out"></feComposite>
                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.08 0"></feColorMatrix>
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_6_41"></feBlend>
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_6_41" result="shape"></feBlend>
              </filter>
              </defs>
            </svg>
          <a href="{{ $setting['heroPrimaryButtonLink'] ?? '#' }}" class="slides">
    @foreach (array_filter([$setting['heroBanner'] ?? null, $setting['secondBanner'] ?? null]) as $banner)
        <div class="slide object-cover w-full h-35 mx-auto md:h-[320px]" style="background-image: url('{{ asset('storage/' . $banner) }}')"></div>
    @endforeach
</a>
          <button class="prev"></button>
          <button class="next"></button>
        </div>
      </section>
        <!-- category -->
      <section class="w-[93%] md:w-[95%] grid grid-cols-3 md:flex flex-wrap justify-center mx-auto gap-4 md:gap-8 mt-20">
        @foreach ($categories as $cat)
    @if ($cat->title != 'بدون دسته بندی')
        <a href="{{ route('category.relatedProducts', $cat->id) }}" class="category flex flex-col justify-center items-center">
            <div class="category_it border-2 border-(--color-zinc-300) rounded-xl hover:border">
                <img class="w-13 md:w-20 rounded-xl" src="{{ asset('storage/' . ($cat->image ?? 'default.png')) }}" alt="{{ $cat->title }}">
            </div>
            <span class="md:p-2 text-xs md:text-base">{{ $cat->title }}</span>
        </a>
    @endif
@endforeach
      </section>
      <!-- filter products -->
      <section class="w-full mt-12 md:mt-20">
        <div class="w-[93%] md:w-[95%] mx-auto flex flex-col gap-4">
          <!-- filter btn -->
          <div class="">
            <a href="#selectCategory" onclick="filterclick('open',this)" class="w-17 mr-3 md:hidden border border-zinc-200 bg-(--color-primary-500) p-4  block z-10 rounded-2xl">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#fff" viewBox="0 0 256 256"><path d="M230.6,49.53A15.81,15.81,0,0,0,216,40H40A16,16,0,0,0,28.19,66.76l.08.09L96,139.17V216a16,16,0,0,0,24.87,13.32l32-21.34A16,16,0,0,0,160,194.66V139.17l67.74-72.32.08-.09A15.8,15.8,0,0,0,230.6,49.53ZM40,56h0Zm106.18,74.58A8,8,0,0,0,144,136v58.66L112,216V136a8,8,0,0,0-2.16-5.47L40,56H216Z"></path></svg>
            </a>
            <div id="closeFilter" class="fixed bottom-full right-5 z-50 my-auto border border-(--color-primary-500) rounded-lg bg-white px-3 pt-1 w-[90%] h-100 md:w-full flex md:hidden flex-col mx-auto">
              <button  onclick="filterclick('close',this)" type="button" class="md:hidden mb-4 text-gray-400 cursor-pointer bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex items-center">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>  
              </button>
              <h2 class="my-4">دسته بندی ها</h2>
              <ul class="space-y-2 text-sm md:flex gap-x-10">
                @foreach ($categories as $cat)
    @if ($cat->title != 'بدون دسته بندی')
        <li><button type="button" data-filter="{{ $cat->id }}" class="filter-btn text-right w-full py-2 rounded-lg hover:bg-zinc-100 hover:text-(--color-primary-500) cursor-pointer text-sm">{{ $cat->title }}</button></li>
    @endif
@endforeach
<li>
                  <button type="button" class="filter-btn text-(--color-primary-500) bg-zinc-100 text-right w-full py-2 rounded-lg cursor-pointer text-sm hover:text-(--color-primary-700) text-(--color-primary-500) flex items-center gap-x-1 group" data-filter="all">
                    همه محصولات
                    <svg class="fill-(--color-primary-500) hover:fill-(--color-primary-700) group-hover:-translate-x-1 transition group-hover:fill-primary-500 size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>
                  </button></li>
</ul>
            </div>
          </div>
          <div class="bg-white px-15 pt-4 w-fit md:w-full hidden md:flex flex-col">
            <!-- filter btn -->
             <h2 class="">دسته بندی ها</h2>
              <ul class="space-y-2 text-sm md:flex gap-x-2">
                @foreach ($categories as $cat)
    @if ($cat->title != 'بدون دسته بندی')
        <li><button type="button" data-filter="{{ $cat->id }}" class="filter-btn text-right w-full px-4 py-2 rounded-lg hover:bg-zinc-100 hover:text-(--color-primary-500) cursor-pointer text-sm">{{ $cat->title }}</button></li>
    @endif
@endforeach
<li>
                  <button type="button" class="filter-btn text-(--color-primary-500) bg-zinc-100 text-right w-full px-4 py-2 rounded-lg cursor-pointer text-sm hover:text-(--color-primary-700) text-(--color-primary-500) flex items-center gap-x-1 group" data-filter="all">
                    همه محصولات
                    <svg class="fill-(--color-primary-500) hover:fill-(--color-primary-700) group-hover:-translate-x-1 transition group-hover:fill-primary-500 size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>
                  </button></li>
</ul>
          </div>
          <div class="overflow-x-auto w-full min-h-[350px] md:min-h-[460px] flex flex-row border border-(--color-zinc-100) rounded-xl bg-white mx-auto px-[16px] py-[32px]
          [&::-webkit-scrollbar]:w-0
          [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
          [&::-webkit-scrollbar-thumb]:rounded-full">
            <div class="flex flex-row gap-3">
@foreach (($products ?? $newProducts) as $product)
@php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
                            if (!empty($featureTree) && $defaultFeatureValueId) {
                                $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                                    foreach ($features as $feature) {
                                        foreach (($feature['values'] ?? []) as $value) {
                                            $currentPath = $selectedPath;
                                            $currentPath[] = [
                                                'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                                'value' => $value['name'] ?? $value['title'] ?? '',
                                                'id' => $value['id'] ?? null,
                                            ];

                                            $children = $value['children'] ?? [];

                                            if (empty($children)) {
                                                if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                                    return [
                                                        'leaf' => $value,
                                                        'path' => $currentPath,
                                                    ];
                                                }
                                            } else {
                                                $found = $findLeafWithPath($children, $currentPath);
                                                if ($found) return $found;
                                            }
                                        }
                                    }

                                    return null;
                                };

                                $defaultResult = $findLeafWithPath($featureTree);
                                if ($defaultResult) {
                                    $defaultLeaf = $defaultResult['leaf'];
                                    $defaultSelectedFeatures = $defaultResult['path'];
                                }
                            }

                            if ($defaultLeaf) {
                                $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                                $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products product-item shrink-0 w-[170px] md:w-[245px] flex flex-col text-sm border border-(--color-zinc-300) rounded-2xl px-2 pb-2 hover:shadow-lg transition"
    data-product-id="{{ $product->id }}" data-categories="{{ $product->categories?->pluck('id')->implode(',') }}">
    <div class="relative">
        @if ($hasThirdPrice && $hasDiscountedPrice)
            <span class="absolute top-2 right-2 z-10 rounded-full bg-(--color-primary-500) px-2 py-1 text-[10px] text-white">تخفیف ویژه</span>
        @endif
        <a href="{{ route('product.show', $product->id) }}" class="flex items-center justify-center">
            <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}" loading="lazy" class="rounded-xl mb-3 w-[130px] md:w-[220px] aspect-square object-cover">
        </a>
        @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-500 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
    </div>
    <p class="text-[10px] md:text-xs text-(--color-zinc-500) mb-3 line-clamp-1">{{ $product->summary }}</p>
    <a href="{{ route('product.show', $product->id) }}" class="mb-3 text-xs md:text-sm line-clamp-2">{{ $product->title }}</a>
    <div class="border-dashed border-t-1 border-(--color-zinc-200) flex justify-end items-center gap-2 h-12 mt-auto">
        @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <img src="{{ asset('img/icons/toman.png') }}" alt="تومان" class="inline w-4 md:w-5 h-4 md:h-5">
                                    </span>
                                @else
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <img src="{{ asset('img/icons/toman.png') }}" alt="تومان" class="inline w-4 md:w-5 h-4 md:h-5">
                                    </span>
                                @endif

                            
    </div>
    <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-400 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 bg-[#f28822] hover:bg-[#f28822] text-white text-xs rounded-xl transition cursor-pointer">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>
</div>
@endforeach
</div>
          </div>
        </div>
      </section>
      <!-- product slider 1 -->
      <section class="mt-20">
        <div class="w-[93%] md:w-[95%] flex justify-between items-center mx-auto">
          <span class="w-48 min-w-fit text-xs md:text-sm md:font-yekanBakhBold text-(--color-zinc-600)">محصولات پرفروش</span>
          <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
          <div class="w-32 min-w-fit text-left">
            <a href="" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
              مشاهده همه
              <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>        
            </a>
          </div>
        </div>
        <div class="overflow-x-auto w-[93%] md:w-[95%] min-h-[350px] md:min-h-[460px] flex flex-row rounded-xl bg-white mx-auto px-[16px] py-[32px]
          [&::-webkit-scrollbar]:w-0.5
          [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
          [&::-webkit-scrollbar-thumb]:rounded-full">
          <div class="flex flex-row gap-3">
@foreach (($bestSellers ?? $products ?? $newProducts) as $product)
@php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
                            if (!empty($featureTree) && $defaultFeatureValueId) {
                                $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                                    foreach ($features as $feature) {
                                        foreach (($feature['values'] ?? []) as $value) {
                                            $currentPath = $selectedPath;
                                            $currentPath[] = [
                                                'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                                'value' => $value['name'] ?? $value['title'] ?? '',
                                                'id' => $value['id'] ?? null,
                                            ];

                                            $children = $value['children'] ?? [];

                                            if (empty($children)) {
                                                if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                                    return [
                                                        'leaf' => $value,
                                                        'path' => $currentPath,
                                                    ];
                                                }
                                            } else {
                                                $found = $findLeafWithPath($children, $currentPath);
                                                if ($found) return $found;
                                            }
                                        }
                                    }

                                    return null;
                                };

                                $defaultResult = $findLeafWithPath($featureTree);
                                if ($defaultResult) {
                                    $defaultLeaf = $defaultResult['leaf'];
                                    $defaultSelectedFeatures = $defaultResult['path'];
                                }
                            }

                            if ($defaultLeaf) {
                                $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                                $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products product-item shrink-0 w-[170px] md:w-[245px] flex flex-col text-sm border border-(--color-zinc-300) rounded-2xl px-2 pb-2 hover:shadow-lg transition"
    data-product-id="{{ $product->id }}" data-categories="{{ $product->categories?->pluck('id')->implode(',') }}">
    <div class="relative">
        @if ($hasThirdPrice && $hasDiscountedPrice)
            <span class="absolute top-2 right-2 z-10 rounded-full bg-(--color-primary-500) px-2 py-1 text-[10px] text-white">تخفیف ویژه</span>
        @endif
        <a href="{{ route('product.show', $product->id) }}" class="flex items-center justify-center">
            <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}" loading="lazy" class="rounded-xl mb-3 w-[130px] md:w-[220px] aspect-square object-cover">
        </a>
        @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-500 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
    </div>
    <p class="text-[10px] md:text-xs text-(--color-zinc-500) mb-3 line-clamp-1">{{ $product->summary }}</p>
    <a href="{{ route('product.show', $product->id) }}" class="mb-3 text-xs md:text-sm line-clamp-2">{{ $product->title }}</a>
    <div class="border-dashed border-t-1 border-(--color-zinc-200) flex justify-end items-center gap-2 h-12 mt-auto">
        @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <img src="{{ asset('img/icons/toman.png') }}" alt="تومان" class="inline w-4 md:w-5 h-4 md:h-5">
                                    </span>
                                @else
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <img src="{{ asset('img/icons/toman.png') }}" alt="تومان" class="inline w-4 md:w-5 h-4 md:h-5">
                                    </span>
                                @endif

                            
    </div>
    <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-400 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 bg-[#f28822] hover:bg-[#f28822] text-white text-xs rounded-xl transition cursor-pointer">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>
</div>
@endforeach
</div>
        </div>
      </section>
      <!-- 2 banner -->
      <section class="w-[93%] md:w-[95%] mx-auto flex flex-col md:flex-row gap-5 mt-20 p-5">
        <a href="" class="rounded-xl w-full md:w-1/2">
          <img src="{{ asset('img/banner/1.webp') }}" class="rounded-2xl" alt="">
        </a>
        <a href="" class="rounded-xl w-full md:w-1/2">
          <img src="{{ asset('img/banner/2.webp') }}" class="rounded-2xl" alt="">
        </a>
      </section>
      <!-- product slider 2 -->
      <section class="mt-20">
        <div class="w-[93%] md:w-[95%] flex justify-between items-center mx-auto">
          <span class="w-48 min-w-fit text-xs md:text-sm md:font-yekanBakhBold text-(--color-zinc-600)">جدید ترین محصولات</span>
          <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
          <div class="w-32 min-w-fit text-left">
            <a href="" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
              مشاهده همه
              <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>        
            </a>
          </div>
        </div>
        <div class="overflow-x-auto w-[93%] md:w-[95%] min-h-[350px] md:min-h-[460px] flex flex-row rounded-xl bg-white mx-auto px-[16px] py-[32px]
          [&::-webkit-scrollbar]:w-0.5
          [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
          [&::-webkit-scrollbar-thumb]:rounded-full">
          <div class="flex flex-row gap-3">
@foreach ($newProducts as $product)
@php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
                            if (!empty($featureTree) && $defaultFeatureValueId) {
                                $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                                    foreach ($features as $feature) {
                                        foreach (($feature['values'] ?? []) as $value) {
                                            $currentPath = $selectedPath;
                                            $currentPath[] = [
                                                'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                                'value' => $value['name'] ?? $value['title'] ?? '',
                                                'id' => $value['id'] ?? null,
                                            ];

                                            $children = $value['children'] ?? [];

                                            if (empty($children)) {
                                                if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                                    return [
                                                        'leaf' => $value,
                                                        'path' => $currentPath,
                                                    ];
                                                }
                                            } else {
                                                $found = $findLeafWithPath($children, $currentPath);
                                                if ($found) return $found;
                                            }
                                        }
                                    }

                                    return null;
                                };

                                $defaultResult = $findLeafWithPath($featureTree);
                                if ($defaultResult) {
                                    $defaultLeaf = $defaultResult['leaf'];
                                    $defaultSelectedFeatures = $defaultResult['path'];
                                }
                            }

                            if ($defaultLeaf) {
                                $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                                $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products product-item shrink-0 w-[170px] md:w-[245px] flex flex-col text-sm border border-(--color-zinc-300) rounded-2xl px-2 pb-2 hover:shadow-lg transition"
    data-product-id="{{ $product->id }}" data-categories="{{ $product->categories?->pluck('id')->implode(',') }}">
    <div class="relative">
        @if ($hasThirdPrice && $hasDiscountedPrice)
            <span class="absolute top-2 right-2 z-10 rounded-full bg-(--color-primary-500) px-2 py-1 text-[10px] text-white">تخفیف ویژه</span>
        @endif
        <a href="{{ route('product.show', $product->id) }}" class="flex items-center justify-center">
            <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}" loading="lazy" class="rounded-xl mb-3 w-[130px] md:w-[220px] aspect-square object-cover">
        </a>
        @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-500 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
    </div>
    <p class="text-[10px] md:text-xs text-(--color-zinc-500) mb-3 line-clamp-1">{{ $product->summary }}</p>
    <a href="{{ route('product.show', $product->id) }}" class="mb-3 text-xs md:text-sm line-clamp-2">{{ $product->title }}</a>
    <div class="border-dashed border-t-1 border-(--color-zinc-200) flex justify-end items-center gap-2 h-12 mt-auto">
        @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <img src="{{ asset('img/icons/toman.png') }}" alt="تومان" class="inline w-4 md:w-5 h-4 md:h-5">
                                    </span>
                                @else
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayFinalPrice) }} <img src="{{ asset('img/icons/toman.png') }}" alt="تومان" class="inline w-4 md:w-5 h-4 md:h-5">
                                    </span>
                                @endif

                            
    </div>
    <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-400 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 bg-[#f28822] hover:bg-[#f28822] text-white text-xs rounded-xl transition cursor-pointer">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>
</div>
@endforeach
</div>
        </div>
      </section>
      @if (!empty($brands) && count($brands))
<!-- brands -->
      <section class="mt-20">
        <!-- top slider -->
         <div class="w-[93%] md:w-[95%] flex items-center mx-auto">
          <span class="w-48 min-w-fit text-zinc-700 text-xs md:text-sm md:font-yekanBakhBold">برترین برند ها</span>
          <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
          <div class="w-32 min-w-fit text-left">
            <a href="" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
              مشاهده همه
              <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>        
            </a>
          </div>
         </div>
         <!-- main slider -->
         <div class="w-[93%] md:w-[95%] flex items-center mx-auto">
          <div class="overflow-x-auto flex flex-row rounded-xl bg-white mx-auto px-[16px] py-[32px]
          [&::-webkit-scrollbar]:w-0.5
          [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
          [&::-webkit-scrollbar-thumb]:rounded-full">
          <div class="flex flex-row gap-3">
            @foreach ($brands as $brand)
<a href="#" class="flex flex-col justify-between items-center gap-3 w-full h-36 md:h-48 md:px-4 border border-zinc-100 rounded-2xl hover:shadow-lg transition">
              <div class="w-full h-44 flex justify-center items-center">
                <img src="{{ asset('storage/' . $brand->logo_path) }}" alt="brands" class="max-w-24 md:max-w-32 mx-auto rounded-2xl">
              </div>
              <p class="">{{ $brand->title }}</p>
            </a>
@endforeach
          </div>
          </div>
        </div>
      </section>
      @endif
@if (!empty($blogs) && count($blogs))
<!-- blog -->
      <section class="mt-20">
        <div class="w-[93%] md:w-[95%] flex items-center mx-auto">
          <span class="w-48 min-w-fit text-zinc-700 text-xs md:text-sm md:font-yekanBakhBold">جدید ترین مقالات</span>
          <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
          <div class="w-32 min-w-fit text-left">
            <a href="" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
              مشاهده همه
              <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>        
            </a>
          </div>
        </div>
        <div class="w-[93%] md:w-[95%] flex items-center mx-auto">
          <div class="overflow-x-auto flex flex-row rounded-xl bg-white mx-auto px-[16px] py-[32px]
          [&::-webkit-scrollbar]:w-0.5
          [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
          [&::-webkit-scrollbar-thumb]:rounded-full">
            <div class="flex flex-row gap-3">
              @foreach ($blogs as $blog)
<a href="{{ $blog->url ?? '#' }}" class="w-[330px] bg-white min-h-60 rounded-2xl border hover:border-(--color-primary-500) transition border-zinc-300 group p-2 md:p-3 hover:drop-shadow-lg hover:text-(--color-primary-500)">
                <div class="block overflow-hidden rounded-lg md:rounded-2xl">
                  <img src="{{ asset('storage/' . $blog->image) }}" alt="vlag" class="rounded-lg md:rounded-2xl max-h-56 w-full transition-transform duration-300 ease-in-out group-hover:rotate-3 group-hover:scale-110">
                </div>
                <div class="p-1 mt-3">
                  <p class="text-xs md:text-sm">{{ $blog->title }}</p>
                  <div class="flex items-center justify-between mt-3">
                    <span class="text-xs text-(--color-zinc-500) flex items-center">
                      <svg
                        class="fill-zinc-400"
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill=""
                        viewBox="0 0 256 256">
                        <path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM72,48v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24V80H48V48ZM208,208H48V96H208V208Z"></path>
                      </svg>
                      {{ $blog->date }}</span>
                    <span class="flex items-center text-xs md:text-sm">
                      ادامه مطلب
                      <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" width="" height="" fill="" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path></svg>
                    </span>
                  </div>
                </div>
              </a>
@endforeach
            </div>
          </div>
        </div>
      </section>
    @endif

{{-- ===== بخش‌های قبلی سایت که در طراحی جدید نبودند ===== --}}
{{-- packs --}}
        @if(count($packs) > 0)
        <section id="packs" class="py-7 w-full sm:py-9 lg:py-10">
            <div class="w-11/12 mx-auto">

                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#C6A77D]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#1e3f34]">
                       پک های محصول
                    </h2>
                </div>

                {{-- packs --}}
                <div
                    class="flex gap-3 overflow-x-auto pb-4 snap-x snap-mandatory
                    sm:gap-4
                    lg:grid lg:grid-cols-4 lg:gap-5 lg:overflow-visible lg:pb-0
                    overflow-y-auto
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-thumb]:bg-[#f28822]
              [&::-webkit-scrollbar-thumb]:rounded-full">

                    @foreach ($packs as $pack)
                        @if ($pack->show_in_home ==1)
                            <a href="{{ route('pack.single', $pack->id) }}"
                                class="group flex w-[65%] shrink-0 snap-start h-[155px]
                               flex-col overflow-hidden rounded-2xl border border-[#E8E4DA]
                               bg-white transition duration-300 hover:-translate-y-1
                               hover:shadow-lg hover:shadow-[#1e3f34]/10
                               sm:w-[45%] sm:h-[175px]
                               lg:w-auto lg:shrink">

                                <div class="relative min-h-0 flex-1 overflow-hidden bg-[#F5F0E6]">
                                    <img src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <div
                                    class="flex h-11 shrink-0 items-center justify-between gap-2 bg-[#F8F6F0] px-3 sm:px-4">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-[#1e3f34]">
                                        {{ $pack->title }}
                                    </h3>

                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1e3f34] text-white transition group-hover:-translate-x-1">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M19 12H5M12 19l-7-7 7-7" />
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
        @endif

    

        {{-- CUSTOMER REVIEWS --}}
        @if(count($staticUsers) > 0)
        <section id="reviews" dir="rtl"
            class="relative isolate overflow-hidden
            w-11/12 mx-auto my-10
            py-7 sm:py-9
            rounded-[30px] bg-[#F8F1E4]">

            {{-- Background --}}
            <div class="absolute inset-0 -z-10 pointer-events-none">

                {{-- Desktop Background --}}
                <img src="{{ asset('img/reviews-bg.png') }}" alt=""
                    class="hidden sm:block w-full h-full object-cover object-center">

                {{-- Mobile Background --}}
                <img src="{{ asset('img/reviews-bg-mobile.png') }}" alt=""
                    class="block sm:hidden w-full h-full object-cover object-center">

            </div>

            <div class="w-full mx-auto px-5 lg:px-8">

                {{-- Heading --}}
                <div class="text-center mb-6">
                    <h2 class="text-xl sm:text-2xl font-black text-[#214633]">
                        رضایت مشتریان ما
                    </h2>

                    <p class="mt-1 text-xs sm:text-sm text-[#626B55]">
                        اعتماد شما، بزرگ‌ترین انگیزه ما برای بهتر شدن است.
                    </p>
                </div>

                {{-- Reviews --}}
                <div class="flex gap-2 overflow-x-auto w-full [&::-webkit-scrollbar]:w-0">

                    @foreach ($staticUsers as $staticUser)
                        <div class="relative bg-[#FFFCF5]/95 rounded-2xl border border-white/80 px-4 py-2 w-full max-w-[240px] min-w-[240px] md:max-w-[280px] md:min-w-[280px] lg:max-w-[300px] lg:min-w-[300px] h-[260px] md:h-[230px] lg:h-[250px] flex flex-col items-center justify-center shadow-[0_6px_20px_rgba(91,75,48,0.07)] transition-all duration-300">
                            <img src="{{ asset('img/user.png') }}" alt="{{ $staticUser->name }}" class="w-14 h-14 md:w-16 md:h-16 lg:w-20 lg:h-20 rounded-full object-cover border-[3px] border-[#E4E0C5] shrink-0">
                            <h3 class="mt-2 md:mt-2 lg:mt-3 text-xs md:text-sm font-bold text-[#244632] shrink-0"> {{ $staticUser->name }} </h3>
                            <p class="mt-2 md:mt-2 lg:mt-3 text-[11px] md:text-xs lg:text-sm text-[#45483C] leading-6 md:leading-6 lg:leading-7 text-center line-clamp-3 overflow-hidden">
                                {{ $staticUser->message }}
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        @endif

        {{-- NEWSLETTER --}}
        <section class="w-full py-8 hidden">

            <div class="w-11/12 mx-auto relative overflow-hidden rounded-[30px] min-h-[190px]">

                {{-- Background Image --}}
                <div class="absolute inset-0">
                    <img src="{{ asset('img/newsletter.jpg') }}" alt=""
                        class="w-full h-full object-cover object-center">
                </div>

                {{-- Content --}}
                <div class="relative z-10 grid md:grid-cols-3 items-center gap-5 p-7 md:p-10 md:pr-34 min-h-[190px]">



                    <div class="text-center md:text-right md:col-span-2">

                        <h3 class="text-xl font-black mb-3 text-[#123F30]">
                            با ما بمانید
                        </h3>

                        <p class="text-sm leading-7 text-[#574D3F] mb-5">
                            برای دریافت جدیدترین محصولات و پیشنهادهای ویژه
                            در خبرنامه عضو شوید.
                        </p>

                        <form action="#" method="POST" class="flex flex-col sm:flex-row items-center gap-3">

                            @csrf

                            <input type="text" name="email" placeholder="شماره موبایل یا ایمیل خود را وارد کنید"
                                class="w-full flex-1 bg-white/90 rounded-full px-5 py-3 text-sm outline-none border border-[#E5D8C5] focus:border-[#14563C]">

                            <button type="submit"
                                class="w-full sm:w-auto bg-[#f28822] hover:bg-[#f28822] text-white px-7 py-3 rounded-full text-sm transition whitespace-nowrap">
                                عضویت در خبرنامه
                            </button>

                        </form>
                        <div class="hidden md:block"></div>

                    </div>

                </div>
            </div>
        </section>
        
        
</main>
<script>
        const contactMessage = document.getElementById('contactMessage')
        let timeout

        if (contactMessage && !contactMessage.classList.contains('invisible')) {
            setTimeout(() => {
                contactMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        
        const setOrderMessage = document.getElementById('setOrderMessage')

        function showMessage(content){
            document.getElementById('messageBox').classList.remove('invisible', 'opacity-0', '-translate-y-4')
            document.getElementById('messageTitle').innerText = content
            clearTimeout(timeout)
            timeout = setTimeout(()=>{
                document.getElementById('messageBox').classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

        if (setOrderMessage && !setOrderMessage.classList.contains('invisible')) {
            setTimeout(() => {
                setOrderMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        // Favorite products: add / remove with AJAX
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');
            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // نمایش لودر روی قلب
            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" opacity=".25"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
            `;
            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {
                    if (response.success) {
                        const newState = !isFavorite;

                        button.dataset.favorited = newState ? '1' : '0';
                        button.setAttribute('aria-pressed', newState ? 'true' : 'false');
                        button.setAttribute(
                            'aria-label',
                            newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول'
                        );

                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        `;

                        icon.setAttribute('fill', newState ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', newState);
                        icon.classList.toggle('text-gray-500', !newState);
                    } else {
                        icon.innerHTML = previousIcon;
                        // alert(response.message || 'عملیات انجام نشد.');
                        showMessage(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    // alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                    showMessage(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });

        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }







    //////////////////////////////////////////        story section \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
        let datas 
        let id_main_story
        let currentStory = 0;
        let animationFrame;
        let startTime = 0;
        let elapsed = 0;
        let paused = false;
        const duration = 5000;
        const modal = document.getElementById("storyModal");
        const image = document.getElementById("storyImage");
        const video = document.getElementById("storyVideo");
        const background = document.getElementById("storyBackground");
        const progress = document.getElementById("storyProgress");

        function openStory(id) {
            $.ajax({
                url: "{{route('main_story.add_store')}}",
                type: "POST",
                dataType: "json",
                data: {'_token' : "{{csrf_token()}}" , 'id' : id},
                success: function(data){
                    datas = data
                    id_main_story = id
                    currentStory = 0;
                    modal.classList.add("active");
                    document.body.style.overflow = "hidden";
                    console.log(datas)
                    console.log(id_main_story)
                    showStory(data);
                }
            })
        }
        function closeStory() {
            cancelAnimationFrame(animationFrame);

            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;

            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
        function showStory(data) {
            cancelAnimationFrame(animationFrame);
            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;
            paused = false;
            elapsed = 0;
            const story = data[currentStory];
            document.getElementById("storyTitle").textContent = story.title;
            document.getElementById("storyCaption").textContent = story.title;
            document.getElementById("storyDescription").textContent = story.summry;
            background.style.backgroundImage = `bg-[url("asset('storage/story/')")]` + story.path;
            console.log(background)
            progress.innerHTML = "";
            data.forEach((item, index) => {
                const bar = document.createElement("div");
                bar.className = "progress-item";

                const fill = document.createElement("div");
                fill.className = "progress-fill";

                if (index < currentStory) {
                    fill.style.width = "100%";
                }

                bar.appendChild(fill);
                progress.appendChild(bar);
            });
            if (story.format === "mp4") {
                image.style.display = "none";
                video.style.display = "block";
                video.controls = false;
                video.muted = false;
                video.src = `{{asset('storage/story')}}`+ '/' + story.path;
                video.load();
                // console.log(video.src)
                video.onloadedmetadata = () => {
                    if (!modal.classList.contains("active")) return;

                    video.play().then(() => {
                        startProgress(data);
                    }).catch(() => {
                        // اگر مرورگر پخش خودکار با صدا را مسدود کرد
                        video.controls = true;
                    });
                };

                video.onended = () => {
                    nextStory(data);
                };

            } else {
                console.log("img")
                video.style.display = "none";
                video.removeAttribute("src");
                video.load();

                image.style.display = "block";
                image.src = `{{asset('/storage/story')}}`+ '/' + story.path;
                console.log(image.src)
                startProgress(data);
            }
        }
        function startProgress(data) {
            paused = false;
            startTime = performance.now() - elapsed;

            function update(now) {
                if (paused || !modal.classList.contains("active")) return;

                let percentage;

                if (data[currentStory].format === "mp4") {
                    if (!video.duration || !isFinite(video.duration)) {
                        animationFrame = requestAnimationFrame(update);
                        return;
                    }

                    percentage = (video.currentTime / video.duration) * 100;

                } else {
                    elapsed = now - startTime;
                    percentage = (elapsed / duration) * 100;
                }

                const fill = progress.children[currentStory]
                    .querySelector(".progress-fill");

                fill.style.width = Math.min(percentage, 100) + "%";

                if (
                    data[currentStory].format !== "mp4" &&
                    elapsed >= duration
                ) {
                    nextStory();
                    return;
                }

                animationFrame = requestAnimationFrame(update);
            }

            animationFrame = requestAnimationFrame(update);
        }
        function nextStory() {

            if (currentStory < datas.length - 1) {
                currentStory++;
                showStory(datas);
            } else {
                closeStory();
            }

        }
        function prevStory() {

            if (currentStory > 0) {
                currentStory--;
                showStory(datas);
            }

        }
        function pauseStory() {

            if (paused) return;

            paused = true;
            cancelAnimationFrame(animationFrame);

            if (datas[currentStory].format === "mp4") {
                video.pause();
            } else {
                elapsed = performance.now() - startTime;
            }

        }
        function resumeStory() {

            if (!paused) return;

            if (datas[currentStory].format === "mp4") {

                video.play().then(() => {
                    startProgress(datas);
                }).catch(() => {});

            } else {

                paused = false;
                startProgress(datas);

            }

        }
        if(modal !== null){
            modal.addEventListener("mouseenter", () => {
                pauseStory()
            });
            modal.addEventListener("mouseleave", () => {
                resumeStory();
            });
        }

        document.addEventListener("keydown", (e) => {
            if (modal !== null && !modal.classList.contains("active")) return;

            if (e.key === "ArrowRight") prevStory(id_main_story);
            if (e.key === "ArrowLeft") nextStory(id_main_story);
            if (e.key === "Escape") closeStory();
        });

        // اتصال توابع به دکمه‌های HTML
        window.openStory = openStory;
        window.closeStory = closeStory;
        window.nextStory = nextStory;
        window.prevStory = prevStory;

        let currentSlide = 0;
        const slides = document.querySelector('.slides');
        const totalSlides = document.querySelectorAll('.slide').length;
        function showSlide(index) {
            if (index >= totalSlides) currentSlide = 0;
            else if (index < 0) currentSlide = totalSlides - 1;
            else currentSlide = index;
            
            // تغییر  حرکت به راست (مثبت) برای RTL
            slides.style.transform = `translateX(${currentSlide * 100}%)`;
        }
        // معکوس کردن عملکرد دکمه‌ها برای RTL
        document.querySelector('.next').addEventListener('click', () => showSlide(currentSlide - 1));
        document.querySelector('.prev').addEventListener('click', () => showSlide(currentSlide + 1));
        // تغییر  حرکت اتوماتیک
        setInterval(() => showSlide(currentSlide - 1), 5000);

        // مقداردهی اولیه
        showSlide(0);

        
    
        // فیلتر محصولات بر اساس دسته‌بندی
        const closeFilter = document.getElementById('closeFilter');
        function filterclick(name, element) {
            if (name === 'open') {
                element.nextElementSibling.classList.remove('bottom-full');
                element.nextElementSibling.classList.add('bottom-0');
            }
            if (name === 'close') {
                closeFilter.classList.remove('bottom-0');
                closeFilter.classList.add('bottom-full');
            }
        }
        document.addEventListener('click', function (event) {
            const btn = event.target.closest('.filter-btn');
            if (!btn) return;
            const id = btn.dataset.filter;
            const section = btn.closest('section');
            section.querySelectorAll('.product-item').forEach(card => {
                card.classList.toggle('hidden', id !== 'all' && !card.dataset.categories.split(',').includes(id));
            });
            section.querySelectorAll('.filter-btn').forEach(b => {
                const on = b.dataset.filter === id;
                b.classList.toggle('text-(--color-primary-500)', on);
                b.classList.toggle('bg-zinc-100', on);
            });
            filterclick('close', btn);
        });
    </script>
@endsection
