<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    {{-- <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon"> --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <title>@yield('title')</title>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        let orderBasket = document.getElementById('orderBasket')
        let localProducts = JSON.parse(localStorage.getItem('products'))
        let localPacks = JSON.parse(localStorage.getItem('packs'))
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>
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
</head>

<body class="overflow-y-auto">
<header id="mainHeader" class="sticky top-0 z-50 w-full bg-white">
@if(!empty($setting['topBanner']))
            <a href="{{ $setting['topBannerLink'] ?? '#' }}" class="hidden w-full items-center justify-center lg:flex" id="topBanner">
                <img src="{{ asset('storage/' . ( isset($setting['topBanner']) ? $setting['topBanner'] : 'default.png' )) }}" class="w-full max-h-20 object-cover" alt="">
            </a>
        @endif

        <!-- top -->
        <section class="relative z-50 max-w-[1700px] h-20 bg-white flex justify-between items-center px-1 md:px-20 shadow-xl">
          <!-- menu-mobile -->
          <div id="hambeger" class="sticy md:absolute">
            <div class="menu-mobile sticy md:absolute md:hidden" onclick="Hamberger('open',this)">
              <svg class=" sticy md:absolute md:hidden fill-zinc-600" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#000000" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"></path></svg>
            </div>
            <div class="menu-mobile-slid fixed z-50 top-0 -right-full pt-10 flex flex-col bg-white h-[100vh] w-[70%] gap-10 shadow-2xl overflow-y-auto
            [&::-webkit-scrollbar]:w-1.5
            [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
            [&::-webkit-scrollbar-thumb]:rounded-full">
              <form action="{{ route('search.page') }}" method="GET" class=" w-[90%] h-12 bg-(--color-zinc-100) mx-auto flex justify-between p-3 items-center rounded-2xl">
                <input type="text" name="title" placeholder="جستجوی محصول" class="outline-none">
                  <button type="submit" aria-label="جستجو">
                    <svg class="size-6 fill-zinc-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                      <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
                    </svg>
                  </button>
              </form>
              <ul class="flex flex-col justify-start gap-10 px-8">
<li class="hover:text-(--color-primary-500)"><a href="{{ route('home') }}">صفحه اصلی</a></li>
<div class="labal_3 relative">
<div class="labal_3-3 absolute z-10 w-50 px-3 py-1 rounded-xl shadow-xl bg-white invisible">
<ul>@foreach (($setting['footerCategories'] ?? []) as $category)
    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ $category->url }}">{{ $category->title }}</a></li>
@endforeach</ul>
</div>
</div>
<li class="hover:text-(--color-primary-500)"><a href="{{ route('product.index') }}">محصولات</a></li><li class="hover:text-(--color-primary-500)"><a href="{{ route('category.index') }}">دسته‌بندی‌ها</a></li><li class="hover:text-(--color-primary-500)"><a href="{{ route('aboutUs.clientList') }}">درباره ما</a></li><li class="hover:text-(--color-primary-500)"><a href="{{ route('contactUs.create') }}">تماس با ما</a></li>
<div class="labal_4 relative">

<div class="labal_4-4 absolute bg-white px-3 py-1 w-50 rounded-xl shadow-xl invisible">
<ul><li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('home') }}">صفحه اصلی</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('aboutUs.clientList') }}">درباره ما</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('cart.list') }}">سبد خرید</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('contactUs.create') }}">ارتباط با ما</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('search.page') }}">جستجوی محصول</a></li>
@auth
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('user.profile') }}">داشبورد کاربر</a></li>
@endauth</ul>
</div>
</div>
</ul>
            </div>
            
            <div id="garah" onclick="Hamberger('close',this)" class="w-full h-dvh absolute bg-black/50 top-0 right-full z-30">
            </div>
          </div>
            <!-- logo -->
          <a href="{{ route('home') }}" class="relative">
            <img src="{{ asset('storage/' . ($setting['logo'] ?? 'default.png')) }}" alt="نوترینو" class="w-35 md:w-50">
            <!-- icon -->
            <div class="absolute -bottom-5.5">
              <svg class="hidden md:flex" width="158" height="19" viewBox="0 0 158 19" fill="white" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_4623_10410)">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M101.486 -121.419C121.078 -114.984 140.312 -105 160.935 -105H506.5C535.495 -105 559 -81.4949 559 -52.5V-52.5C559 -23.5051 535.495 0 506.5 0H158.936C138.871 0 120.093 9.46189 100.984 15.5822C94.0537 17.8017 86.6668 19 79 19C71.3332 19 63.9463 17.8017 57.0164 15.5822C37.9074 9.46189 19.1287 0 -0.936457 0H-1468.5C-1497.49 0 -1521 -23.5051 -1521 -52.5V-52.5C-1521 -81.4949 -1497.49 -105 -1468.5 -105H-2.93493C17.6877 -105 36.9216 -114.984 56.5145 -121.419C63.5893 -123.743 71.1478 -125 79 -125C86.8522 -125 94.4107 -123.743 101.486 -121.419Z" fill="white"></path>
                </g>
                <defs>
                  <clipPath id="clip0_4623_10410">
                    <rect width="158" height="19" fill="white"></rect>
               </clipPath>
              </defs>
            </svg>
          </div>
        </a>
        <!-- search -->
        <form action="{{ route('search.page') }}" method="GET" class=" w-[400px] h-12 bg-(--color-zinc-100) hidden md:flex justify-between p-3 items-center rounded-2xl">
          <input type="text" name="title" placeholder="جستجوی محصول" class="outline-none">
          <button type="submit" aria-label="جستجو">
            <svg class="size-6 fill-zinc-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
              <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
            </svg>
          </button>
        </form>
        <!-- buttons -->
        <div id="herobutton" class="gap-2 flex">
          <!-- login / register -->
<div class="relative group" onclick="account_pupup('open')">
    <button type="button" class=" relative flex border border-(--color-zinc-200) p-2 px-3 rounded-xl hover:shadow-xl"><span class="hidden md:block">حساب کاربری</span><svg width="22px" height="22px" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="Iconly/Light/Profile" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                  <g class="stroke-gray-800" id="Profile" transform="translate(4.000000, 2.500000)" stroke="#200E32" stroke-width="1.5">
                    <circle id="Ellipse_736" cx="7.57896359" cy="4.77803206" r="4.77803206"></circle>
                    <path d="M5.32907052e-15,16.2013731 C-0.00126760558,15.8654831 0.0738531734,15.5336997 0.219695816,15.2311214 C0.677361723,14.3157895 1.96797958,13.8306637 3.0389178,13.610984 C3.81127745,13.4461621 4.59430539,13.3360488 5.38216724,13.2814646 C6.84083861,13.1533327 8.30793524,13.1533327 9.76660662,13.2814646 C10.5544024,13.3366774 11.3373865,13.4467845 12.1098561,13.610984 C13.1807943,13.8306637 14.4714121,14.270023 14.929078,15.2311214 C15.2223724,15.8479159 15.2223724,16.5639836 14.929078,17.1807781 C14.4714121,18.1418765 13.1807943,18.5812358 12.1098561,18.7917621 C11.3383994,18.9634099 10.5550941,19.0766219 9.76660662,19.1304349 C8.57936754,19.2310812 7.38658584,19.2494317 6.19681255,19.1853548 C5.92221301,19.1853548 5.65676678,19.1853548 5.38216724,19.1304349 C4.59663136,19.077285 3.8163184,18.9640631 3.04807112,18.7917621 C1.96797958,18.5812358 0.686515041,18.1418765 0.219695816,17.1807781 C0.0745982583,16.8746908 -0.000447947969,16.5401098 5.32907052e-15,16.2013731 Z" id="Path_33945"></path>
                  </g>
                </g>
              </svg></button>
    <div id="account_pupup_item" class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-300 absolute left-0 top-full z-50 w-56 bg-white rounded-xl shadow-2xl border border-(--color-zinc-200)">
        <ul class="p-2">
            @auth
                <li class="hover:bg-gray-50 rounded-lg"><a href="{{ route('user.profile') }}" class="flex gap-2 p-2 text-sm"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#4d4d4d" viewBox="0 0 256 256"><path d="M229.19,213c-15.81-27.32-40.63-46.49-69.47-54.62a70,70,0,1,0-63.44,0C67.44,166.5,42.62,185.67,26.81,213a6,6,0,1,0,10.38,6C56.4,185.81,90.34,166,128,166s71.6,19.81,90.81,53a6,6,0,1,0,10.38-6ZM70,96a58,58,0,1,1,58,58A58.07,58.07,0,0,1,70,96Z"></path></svg> {{ Auth::user()->name ?? 'حساب کاربری' }}</a></li>
                <li class="hover:bg-red-200 rounded-lg"><a href="{{ route('logout') }}" class="flex gap-2 p-2 text-sm text-red-500"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#4d4d4d" viewBox="0 0 256 256"><path d="M110,216a6,6,0,0,1-6,6H48a14,14,0,0,1-14-14V48A14,14,0,0,1,48,34h56a6,6,0,0,1,0,12H48a2,2,0,0,0-2,2V208a2,2,0,0,0,2,2h56A6,6,0,0,1,110,216Zm110.24-92.24-40-40a6,6,0,0,0-8.48,8.48L201.51,122H104a6,6,0,0,0,0,12h97.51l-29.75,29.76a6,6,0,1,0,8.48,8.48l40-40A6,6,0,0,0,220.24,123.76Z"></path></svg> خروج از حساب کاربری</a></li>
            @else
                <li class="hover:bg-gray-50 rounded-lg"><a href="{{ route('login') }}" class="flex gap-2 p-2 text-sm"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#4d4d4d" viewBox="0 0 256 256"><path d="M229.19,213c-15.81-27.32-40.63-46.49-69.47-54.62a70,70,0,1,0-63.44,0C67.44,166.5,42.62,185.67,26.81,213a6,6,0,1,0,10.38,6C56.4,185.81,90.34,166,128,166s71.6,19.81,90.81,53a6,6,0,1,0,10.38-6ZM70,96a58,58,0,1,1,58,58A58.07,58.07,0,0,1,70,96Z"></path></svg> ورود یا ثبت نام</a></li>
            @endauth
        </ul>
    </div>
</div>
<!-- cart -->
<div class="relative @if(Route::is('checkout')) hidden @endif">
    <button type="button" id="orderBasket" aria-label="سبد خرید" class="relative p-2 border border-(--color-zinc-200) rounded-xl hover:shadow-xl hover:bg-(--color-primary-500) cursor-pointer"><svg width="22px" height="22px" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="Iconly/Light/Bag" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                  <g class="stroke-gray-800" id="Bag" transform="translate(2.500000, 1.500000)" stroke="#200E32" stroke-width="1.5">
                    <path d="M14.01373,20.0000001 L5.66590392,20.0000001 C2.59954235,20.0000001 0.247139589,18.8924486 0.915331812,14.4347827 L1.69336385,8.39359272 C2.10526317,6.16933642 3.52402748,5.31807783 4.76887874,5.31807783 L14.9473685,5.31807783 C16.2105264,5.31807783 17.5469108,6.23340964 18.0228834,8.39359272 L18.8009154,14.4347827 C19.3684211,18.3890161 17.0800916,20.0000001 14.01373,20.0000001 Z" id="Path_33955"></path>
                    <path d="M14.1510298,5.09839819 C14.1510298,2.71232585 12.216736,0.7779932 9.83066366,0.7779932 L9.83066366,0.7779932 C8.68166274,0.773163349 7.57805185,1.22619323 6.76386233,2.03694736 C5.9496728,2.84770148 5.49199087,3.94938696 5.49199087,5.09839819 L5.49199087,5.09839819" id="Path_33956"></path>
                    <line x1="12.7963387" y1="9.60183071" x2="12.7505721" y2="9.60183071" id="Line_192"></line>
                    <line x1="6.96567509" y1="9.60183071" x2="6.9199085" y2="9.60183071" id="Line_193"></line>
                  </g>
                </g>
              </svg><span class="absolute -right-2 -top-2 flex size-4 items-center justify-center rounded-full bg-(--color-primary-500) text-[9px] text-white"></span></button>
    <div class="invisible absolute left-0 top-full z-50 w-80 opacity-0 transition-all duration-300 hover:visible hover:opacity-100">
        <div class="translate-y-2.5 rounded-xl bg-white shadow-2xl border border-(--color-zinc-200) p-3">
            <div class="parentHeaderCarts flex max-h-60 w-full flex-col gap-2 overflow-y-auto [&::-webkit-scrollbar]:w-0.5 [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)"></div>
            <div class="mt-2 hidden w-full text-end" id="cartLink"><a href="{{ route('cart.list') }}" class="inline-block rounded-xl bg-(--color-primary-500) px-4 py-3 text-sm text-white">مشاهده سبد خرید</a></div>
        </div>
    </div>
</div>
</div>
</section>
        <!-- dawn -->
        <section class="relative z-45 max-w-[1700px] h-20 px-20 bg-(--color-zinc-100) hidden md:flex justify-between items-center">
          <!-- right -->
          <div class="">
            <ul id="desktopMenu" class="flex gap-10">
<li class="hover:text-(--color-primary-500)"><a href="{{ route('home') }}">صفحه اصلی</a></li>
<div class="labal_3 relative transition-all duration-300">
<div class="labal_3-3 absolute w-50 px-3 py-1 rounded-xl shadow-xl bg-white invisible">
<ul>@foreach (($setting['footerCategories'] ?? []) as $category)
    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ $category->url }}">{{ $category->title }}</a></li>
@endforeach</ul>
</div>
</div>
<li class="hover:text-(--color-primary-500)"><a href="{{ route('product.index') }}">محصولات</a></li><li class="hover:text-(--color-primary-500)"><a href="{{ route('category.index') }}">دسته‌بندی‌ها</a></li><li class="hover:text-(--color-primary-500)"><a href="{{ route('aboutUs.clientList') }}">درباره ما</a></li><li class="hover:text-(--color-primary-500)"><a href="{{ route('contactUs.create') }}">تماس با ما</a></li>
<div class="labal_4 relative">
<div class="labal_4-4 absolute bg-white px-3 py-1 w-70 rounded-xl shadow-xl invisible transition-all duration-100">
<ul><li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('home') }}">صفحه اصلی</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('aboutUs.clientList') }}">درباره ما</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('cart.list') }}">سبد خرید</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('contactUs.create') }}">ارتباط با ما</a></li>
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('search.page') }}">جستجوی محصول</a></li>
@auth
<li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg"><a href="{{ route('user.profile') }}">داشبورد کاربر</a></li>
@endauth</ul>
</div>
</div>
</ul>
          </div>
          <!-- left -->
          <div class="flex gap-3 ">
            <div class="text-(--color-zinc-500) text-sm">تماس با پشتیبانی</div>
            <div class="text-(--color-zinc-500) text-sm">|</div>
            <a href="tel:{{ $setting['footerPhone'] ?? '' }}" class="flex text-sm">
              {{ $setting['footerPhone'] ?? '' }}
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path class="stroke-(--color-primary-500)" d="M3 18V12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12V18" stroke="#52525c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path class="stroke-(--color-primary-500)" d="M21 19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H18C17.4696 21 16.9609 20.7893 16.5858 20.4142C16.2107 20.0391 16 19.5304 16 19V16C16 15.4696 16.2107 14.9609 16.5858 14.5858C16.9609 14.2107 17.4696 14 18 14H21V19ZM3 19C3 19.5304 3.21071 20.0391 3.58579 20.4142C3.96086 20.7893 4.46957 21 5 21H6C6.53043 21 7.03914 20.7893 7.41421 20.4142C7.78929 20.0391 8 19.5304 8 19V16C8 15.4696 7.78929 14.9609 7.41421 14.5858C7.03914 14.2107 6.53043 14 6 14H3V19Z" stroke="#52525c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>
        </section>
    <!-- Existing mobile search popup -->
        <div id="search_pupup_item_close" class="invisible fixed right-0 top-0 z-[80] h-dvh w-full bg-black/50 opacity-0 transition-all duration-300" onclick="search_pupup('close')"></div>
        <div id="search_pupup_item" class="fixed right-0 top-0 z-[90] flex h-0 w-full items-start justify-center overflow-y-hidden bg-white transition-all duration-300">
            <div class="flex w-11/12 items-center justify-between pt-6 max-sm:flex-col max-sm:items-start max-sm:gap-4">
                <button type="button" onclick="search_pupup('close')" class="cursor-pointer text-2xl text-gray-700" aria-label="بستن جستجو">×</button>
                <form action="{{ route('search.page') }}" method="GET" class="flex w-10/12 items-center justify-center max-sm:w-full">
                    @csrf
                    <div class="flex w-full items-center justify-between rounded-lg bg-white px-4 py-2 shadow-md">
                        <input type="text" name="title" class="h-full w-full text-sm outline-none" placeholder="جستجو">
                        <button type="submit" class="flex size-10 cursor-pointer items-center justify-center" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-4 fill-[#929391]"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div id="account_pupup_close" class="invisible fixed right-0 top-0 z-[55] h-dvh w-full opacity-0 transition-all duration-300" onclick="account_pupup('close')"></div>
    </header>
<script>
    function Hamberger(state, element) {
        const garah = document.getElementById('garah');
        const menu = document.querySelector('.menu-mobile-slid');
        const open = state === 'open';
        menu.classList.toggle('right-0', open);
        menu.classList.toggle('-right-full', !open);
        garah.classList.toggle('right-0', open);
        garah.classList.toggle('right-full', !open);
    }
</script>
