@extends('document')
@section('title', 'سبد خرید')
@section('content')

<div class="max-w-[1700px] mx-auto">
    <header class="fixed top-0 w-full z-3">
        <!-- top -->
        <section class="relative z-50 max-w-[1700px] h-20 bg-white flex justify-between items-center px-1 md:px-20 shadow-xl">
          <!-- menu-mobile -->
          <div id="hambeger" class="sticy md:absolute">
            <div class="menu-mobile sticy md:absolute md:hidden" onclick="Hamberger('open',this)">
              <svg class=" stmenub icy md:absolute md:hidden fill-zinc-600" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#000000" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"></path></svg>
            </div>
            <div class="menumenubbb-mobile-slid fixed z-50 top-0 -right-full pt-10 flex flex-col bg-white h-[100vh] w-[70%] gap-10 shadow-2xl overflow-y-auto
            [&::-webkit-scrolmenub lbar]:w-1.5
            [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
            [&::-webkit-scromenubbb llbar-thumb]:rounded-full">
              <div class=" w-[90%] h-12 bg-(--color-zinc-100) mx-auto flex justify-between p-3 items-center rounded-2xl">
                <input type="text" name="" placeholder="جستجوی محصول" class="outline-none">
                  <button>
                    <svg class="size-6 fill-zinc-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                      <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
                    </svg>
                  </button>
              </div>
              <ul class="flex flex-col justify-start gap-10 px-8">
                <li class="hover:text-(--color-primary-500)">صفحه اصلی</li>
                <div class="labal_3 relative">
                  <li class="svg flex items-center text-center hover:text-(--color-primary-500)">
                    محصولات
                    <svg class="transition-all duration-300 fill-zinc-600 hover:fill-(--color-primary-500)" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                    </svg>
                  </li>
                  <div class="labal_3-3 absolute z-10 w-50 px-3 py-1 rounded-xl shadow-xl bg-white invisible">
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">موبایل</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">کاور</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">پاوربانک</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">ایپاد</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">هدفون</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">شارژر</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">LCD</a></li>
                    <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">لوازم جانبی موبایل</a></li>
                  </div>
                </div>
                <li class="hover:text-(--color-primary-500)">درباره ما</li>
                <li class="hover:text-(--color-primary-500)">تماس با ما</li>
                <li class="hover:text-(--color-primary-500)">بلاگ</li>
              </ul>
            </div>
            
            <div id="garah" onclick="Hamberger('close',this)" class="w-full h-dvh absolute bg-black/50 top-0 right-full z-30">
            </div>
          </div>
            <!-- logo -->
          <a href="#" class="relative">
            <img src="img/logo/Screenshot 2025-12-16 063243.png" alt="logo" class="w-35 md:w-50">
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
        <div class=" w-[400px] h-12 bg-(--color-zinc-100) hidden md:flex justify-between p-3 items-center rounded-2xl">
          <input type="text" name="" placeholder="جستجوی محصول" class="outline-none">
          <button>
            <svg class="size-6 fill-zinc-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
              <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
            </svg>
          </button>
        </div>
        <!-- buttons -->
        <div class="gap-2 flex">
          <!-- login / register -->
          <div class="labal_1 relative">
            <button class=" relative flex border-1 border-(--color-zinc-200) p-2 px-3 rounded-xl hover:shadow-xl">
              <span class="hidden md:block">حساب کاربری</span>
              <svg width="22px" height="22px" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="Iconly/Light/Profile" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                  <g class="stroke-gray-800" id="Profile" transform="translate(4.000000, 2.500000)" stroke="#200E32" stroke-width="1.5">
                    <circle id="Ellipse_736" cx="7.57896359" cy="4.77803206" r="4.77803206"></circle>
                    <path d="M5.32907052e-15,16.2013731 C-0.00126760558,15.8654831 0.0738531734,15.5336997 0.219695816,15.2311214 C0.677361723,14.3157895 1.96797958,13.8306637 3.0389178,13.610984 C3.81127745,13.4461621 4.59430539,13.3360488 5.38216724,13.2814646 C6.84083861,13.1533327 8.30793524,13.1533327 9.76660662,13.2814646 C10.5544024,13.3366774 11.3373865,13.4467845 12.1098561,13.610984 C13.1807943,13.8306637 14.4714121,14.270023 14.929078,15.2311214 C15.2223724,15.8479159 15.2223724,16.5639836 14.929078,17.1807781 C14.4714121,18.1418765 13.1807943,18.5812358 12.1098561,18.7917621 C11.3383994,18.9634099 10.5550941,19.0766219 9.76660662,19.1304349 C8.57936754,19.2310812 7.38658584,19.2494317 6.19681255,19.1853548 C5.92221301,19.1853548 5.65676678,19.1853548 5.38216724,19.1304349 C4.59663136,19.077285 3.8163184,18.9640631 3.04807112,18.7917621 C1.96797958,18.5812358 0.686515041,18.1418765 0.219695816,17.1807781 C0.0745982583,16.8746908 -0.000447947969,16.5401098 5.32907052e-15,16.2013731 Z" id="Path_33945"></path>
                  </g>
                </g>
              </svg>
            </button>
            <!-- Modal file -->
          <div id="modal-1" class="Mymodal fixed inset-0 z-50 bg-black/40 hidden flex items-center justify-center">
            <div class="modal-content relative w-full max-w-7xl max-h-[90vh] invisible-0 transform scale-95 transition-all duration-300">
              <div class="bg-white rounded-2xl mx-auto border-1 border-(--color-zinc-200) w-11/12 sm:w-7/12 md:w-6/12 lg:w-4/12 h-auto py-5 px-4">
                <img class="w-32 mx-auto" src="./assets/image/logo.png" alt="">
                <div class="mt-5 text-lg font-semibold text-zinc-800">
                  ورود یا ثبت نام
                </div>
                <div class="my-4 text-xs text-zinc-500">
                  لطفا شماره موبایل خود را وارد کنید
                </div>
                <div class="flex flex-col gap-y-1">
                  <input type="tel" placeholder="شماره تلفن" name="" class="placeholder:text-right text-sm block w-full rounded-md border-1 border-gray-300 px-3 py-3 font-normal text-gray-700 outline-none transition-all focus:border-primary-500 focus:outline-none">
                </div>
                <a href="" class="flex items-center justify-center gap-x-1 text-sm max-w-md mt-10 py-3 rounded-lg text-white bg-gradient-to-bl from-(--color-primary-600) to-(--color-primary-800) hover:opacity-85 transition">
                  ثبت شماره
                </a>
              </div>
              <!-- verify -->
              <!-- <div class="bg-white rounded-2xl mx-auto border border-(--color-zinc-200) w-11/12 sm:w-7/12 md:w-6/12 lg:w-4/12 h-auto py-5 px-4">
                <img class="w-32 mx-auto" src="./assets/image/logo.png" alt="">
                <div class="mt-5 text-lg font-semibold text-zinc-800">
                  تایید شماره موبایل
                </div>
                <div class="my-4 text-xs text-zinc-500">
                  لطفا کد 6 رقمی ارسال شده به شماره تلفن 09018741677 را وارد کنید.
                </div>
                <div class="input-field mb-5 flex flex-row-reverse gap-x-4 justify-center">
                  <input name="code" class="code-input 213 border border-(--color-zinc-200) focus:border-zinc-400 w-10 h-11 rounded-md outline-none text-center focus:outline-0 focus:border focus:shadow-lg" required/>
                  <input name="code" class="code-input border border-(--color-zinc-200) focus:border-zinc-400 w-10 h-11 rounded-md outline-none text-center focus:outline-0 focus:border focus:shadow-lg" required/>
                  <input name="code" class="code-input border border-(--color-zinc-200) focus:border-zinc-400 w-10 h-11 rounded-md outline-none text-center focus:outline-0 focus:border focus:shadow-lg" required/>
                  <input name="code" class="code-input border border-(--color-zinc-200) focus:border-zinc-400 w-10 h-11 rounded-md outline-none text-center focus:outline-0 focus:border focus:shadow-lg" required/>
                  <input name="code" class="code-input border border-(--color-zinc-200) focus:border-zinc-400 w-10 h-11 rounded-md outline-none text-center focus:outline-0 focus:border focus:shadow-lg" required/>
                  <input name="code" class="code-input border border-(--color-zinc-200) focus:border-zinc-400 w-10 h-11 rounded-md outline-none text-center focus:outline-0 focus:border focus:shadow-lg" required/>
                </div>
                <a href="" class="flex items-center justify-center gap-x-1 text-sm max-w-md mt-10 py-3 rounded-lg text-white bg-gradient-to-bl from-(--color-primary-600) to-(--color-primary-800) hover:opacity-85 transition">
                  تایید
                </a>
              </div> -->
            </div>
          </div>
            <div class="labal_1-1 absolute left-0 flex flex-col bg-white shadow-xl rounded-2xl w-50 invisible">
              <ul class="p-2">
                <li class="hover:bg-gray-50 rounded-lg">
                  <a href="##">
                    <span class="flex p-2 px-1">
                      <span class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#4d4d4d" viewBox="0 0 256 256"><path d="M229.19,213c-15.81-27.32-40.63-46.49-69.47-54.62a70,70,0,1,0-63.44,0C67.44,166.5,42.62,185.67,26.81,213a6,6,0,1,0,10.38,6C56.4,185.81,90.34,166,128,166s71.6,19.81,90.81,53a6,6,0,1,0,10.38-6ZM70,96a58,58,0,1,1,58,58A58.07,58.07,0,0,1,70,96Z"></path></svg>
                      </span>
                      <span class="text-sm">امیر محمد سزاوار</span>
                    </span>
                  </a>
                </li>
                <li class="hover:bg-gray-50 rounded-lg">
                  <a href="##">
                    <span class="flex p-2 px-1">
                      <span class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#4d4d4d" viewBox="0 0 256 256"><path d="M237.9,198.36l-14.25-120a14.06,14.06,0,0,0-14-12.36H174V64a46,46,0,0,0-92,0v2H46.33a14.06,14.06,0,0,0-14,12.36l-14.25,120a14,14,0,0,0,14,15.64H223.92a14,14,0,0,0,14-15.64ZM94,64a34,34,0,0,1,68,0v2H94ZM225.5,201.3a2.07,2.07,0,0,1-1.58.7H32.08a2.07,2.07,0,0,1-1.58-.7,1.92,1.92,0,0,1-.49-1.53l14.26-120A2,2,0,0,1,46.33,78H209.67a2,2,0,0,1,2.06,1.77l14.26,120A1.92,1.92,0,0,1,225.5,201.3Z"></path></svg>
                      </span>
                      <span class="text-sm">سفارش ها</span>
                    </span>
                  </a>
                </li>
                <li class="hover:bg-red-200 rounded-lg">
                  <a href="##">
                    <span class="flex p-2 px-1">
                      <span class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#4d4d4d" viewBox="0 0 256 256"><path d="M110,216a6,6,0,0,1-6,6H48a14,14,0,0,1-14-14V48A14,14,0,0,1,48,34h56a6,6,0,0,1,0,12H48a2,2,0,0,0-2,2V208a2,2,0,0,0,2,2h56A6,6,0,0,1,110,216Zm110.24-92.24-40-40a6,6,0,0,0-8.48,8.48L201.51,122H104a6,6,0,0,0,0,12h97.51l-29.75,29.76a6,6,0,1,0,8.48,8.48l40-40A6,6,0,0,0,220.24,123.76Z"></path></svg>
                      </span>
                      <span class="text-sm text-red-500">خروج از حساب کاربری</span>
                    </span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <!-- cart -->
          <div class="labal_2 relative">
            <button class="relative p-2 border-1 border-(--color-zinc-200) rounded-xl hover:shadow-xl hover:bg-(--color-primary-500)">
              <svg width="22px" height="22px" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="Iconly/Light/Bag" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                  <g class="stroke-gray-800" id="Bag" transform="translate(2.500000, 1.500000)" stroke="#200E32" stroke-width="1.5">
                    <path d="M14.01373,20.0000001 L5.66590392,20.0000001 C2.59954235,20.0000001 0.247139589,18.8924486 0.915331812,14.4347827 L1.69336385,8.39359272 C2.10526317,6.16933642 3.52402748,5.31807783 4.76887874,5.31807783 L14.9473685,5.31807783 C16.2105264,5.31807783 17.5469108,6.23340964 18.0228834,8.39359272 L18.8009154,14.4347827 C19.3684211,18.3890161 17.0800916,20.0000001 14.01373,20.0000001 Z" id="Path_33955"></path>
                    <path d="M14.1510298,5.09839819 C14.1510298,2.71232585 12.216736,0.7779932 9.83066366,0.7779932 L9.83066366,0.7779932 C8.68166274,0.773163349 7.57805185,1.22619323 6.76386233,2.03694736 C5.9496728,2.84770148 5.49199087,3.94938696 5.49199087,5.09839819 L5.49199087,5.09839819" id="Path_33956"></path>
                    <line x1="12.7963387" y1="9.60183071" x2="12.7505721" y2="9.60183071" id="Line_192"></line>
                    <line x1="6.96567509" y1="9.60183071" x2="6.9199085" y2="9.60183071" id="Line_193"></line>
                  </g>
                </g>
              </svg>
            </button>
            <div class="labal_2-2 absolute left-0 shadow-2xl bg-white rounded-xl w-70 md:w-100 p-2 h-95  flex flex-col items-center invisible">
              <!-- Head -->
              <div class="w-full border-b border-(--color-zinc-200)">
                <div class="text-sm w-full h-10 p-3 flex items-center"> 2 کالا</div>
              </div>
              <!-- Items -->
              <div class="w-full bg-white h-60 overflow-y-auto
              [&::-webkit-scrollbar]:w-1.5
              [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
              [&::-webkit-scrollbar-thumb]:rounded-full">
              <ul class="">
                <li class=" border-b border-(--color-zinc-100) h-45 flex items-center justify-center">
                  <div class="flex justify-between items-center p-2 h-30 gap-3">
                    <!-- Product -->
                    <div class="">
                      <a href="">
                        <img class="w-30 rounded-lg" src="img/photo_1_2025-11-24_23-49-49.jpg" alt="Items">
                      </a>
                    </div>
                    <div class="flex flex-col justify-between h-full">
                      <!-- Title -->
                      <a href="">
                        ایرپاد mossco
                      </a>
                      <!-- Attribute -->
                      <div class="flex items-center gap-5">
                        <!-- Price -->
                        <div class="">
                          <span class="text-sm">1.800.000</span>
                          <span class="text-sm">تومان</span>
                        </div>
                        <!-- Quantity -->
                        <div class=" flex h-10 max-w-28 items-center justify-between rounded-lg border-1 border-gray-100 px-2 py-1">
                          <button type="button" data-action="increment">
                            <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H134v82a6,6,0,0,1-12,0V134H40a6,6,0,0,1,0-12h82V40a6,6,0,0,1,12,0v82h82A6,6,0,0,1,222,128Z"></path></svg>
                          </button>
                          <input value="1" disabled type="number" class="flex h-5 w-full grow select-none items-center justify-center bg-transparent text-center text-sm text-(--color-zinc-700) outline-none">
                          <button type="button" data-action="decrement">
                            <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128Z"></path></svg>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li class=" border-b border-(--color-zinc-100) h-45 flex items-center justify-center">
                  <div class="flex justify-between items-center p-2 h-30 gap-3">
                    <!-- Product -->
                    <div class="">
                      <a href="">
                        <img class="w-30 rounded-lg" src="img/photo_1_2025-11-24_23-49-49.jpg" alt="Items">
                      </a>
                    </div>
                    <div class="flex flex-col justify-between h-full">
                      <!-- Title -->
                      <a href="">
                        ایرپاد mossco
                      </a>
                      <!-- Attribute -->
                      <div class="flex items-center gap-5">
                        <!-- Price -->
                        <div class="">
                          <span class="text-sm">1.800.000</span>
                          <span class="text-sm">تومان</span>
                        </div>
                        <!-- Quantity -->
                        <div class=" flex h-10 max-w-28 items-center justify-between rounded-lg border-1 border-gray-100 px-2 py-1">
                          <button type="button" data-action="increment">
                            <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H134v82a6,6,0,0,1-12,0V134H40a6,6,0,0,1,0-12h82V40a6,6,0,0,1,12,0v82h82A6,6,0,0,1,222,128Z"></path></svg>
                          </button>
                          <input value="1" disabled type="number" class="flex h-5 w-full grow select-none items-center justify-center bg-transparent text-center text-sm text-(--color-zinc-700) outline-none">
                          <button type="button" data-action="decrement">
                            <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128Z"></path></svg>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li class=" border-b border-(--color-zinc-100) h-45 flex items-center justify-center">
                  <div class="flex justify-between items-center p-2 h-30 gap-3">
                    <!-- Product -->
                    <div class="">
                      <a href="">
                        <img class="w-30 rounded-lg" src="img/photo_1_2025-11-24_23-49-49.jpg" alt="Items">
                      </a>
                    </div>
                    <div class="flex flex-col justify-between h-full">
                      <!-- Title -->
                      <a href="">
                        ایرپاد mossco
                      </a>
                      <!-- Attribute -->
                      <div class="flex items-center gap-5">
                        <!-- Price -->
                        <div class="">
                          <span class="text-sm">1.800.000</span>
                          <span class="text-sm">تومان</span>
                        </div>
                        <!-- Quantity -->
                        <div class=" flex h-10 max-w-28 items-center justify-between rounded-lg border-1 border-gray-100 px-2 py-1">
                          <button type="button" data-action="increment">
                            <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H134v82a6,6,0,0,1-12,0V134H40a6,6,0,0,1,0-12h82V40a6,6,0,0,1,12,0v82h82A6,6,0,0,1,222,128Z"></path></svg>
                          </button>
                          <input value="1" disabled type="number" class="flex h-5 w-full grow select-none items-center justify-center bg-transparent text-center text-sm text-(--color-zinc-700) outline-none">
                          <button type="button" data-action="decrement">
                            <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128Z"></path></svg>
                          </button>
                        </div>
                      </div>
                       </div>
                      </div>
                    </li> 
                  </ul>
                </div>
                <!-- Down Price -->
                <div class="flex items-center justify-between text-center w-[90%] h-23">
                  <div class="">
                    <div class="">مبلغ قابل پرداخت</div>
                    <div class="">87.000.000تومان</div>
                  </div>
                  <a href="###" class="bg-(--color-primary-500) px-4 p-3 rounded-xl">
                    <button class="text-white">ثبت سفارش</button>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- dawn -->
        <section class="relative z-45 max-w-[1700px] h-20 px-20 bg-(--color-zinc-50) hidden md:flex justify-between items-center">
          <!-- right -->
          <div class="">
            <ul class="flex gap-10">
              <li class="hover:text-(--color-primary-500)">صفحه اصلی</li>
              <div class="labal_3 relative">
                <li class="svg flex items-center justify-center text-center hover:text-(--color-primary-500)">
                  محصولات
                  <svg class="transition-all duration-300 fill-zinc-600 hover:fill-(--color-primary-500)" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                    <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                  </svg>
                </li>
                <div class="labal_3-3 absolute w-50 px-3 py-1 rounded-xl shadow-xl bg-white invisible">
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">موبایل</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">کاور</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">پاوربانک</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">ایپاد</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">هدفون</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">شارژر</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">LCD</a></li>
                  <li class="p-3 bg-gradient-to-l hover:from-zinc-100 rounded-lg hover:text-(--color-primary-500)"><a href="" class="">لوازم جانبی موبایل</a></li>
                </div>
              </div>
              <li class="hover:text-(--color-primary-500)">درباره ما</li>
              <li class="hover:text-(--color-primary-500)">تماس با ما</li>
              <li class="hover:text-(--color-primary-500)">بلاگ</li>
            </ul>
          </div>
          <!-- left -->
          <div class="flex gap-3 ">
            <div class="text-(--color-zinc-500) text-sm">تماس با پشتیبانی</div>
            <div class="text-(--color-zinc-500) text-sm">|</div>
            <a href="tel:09018741677" class="flex text-sm">
              901-874-1677
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path class="stroke-(--color-primary-500)" d="M3 18V12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3C14.3869 3 16.6761 3.94821 18.364 5.63604C20.0518 7.32387 21 9.61305 21 12V18" stroke="#52525c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path class="stroke-(--color-primary-500)" d="M21 19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H18C17.4696 21 16.9609 20.7893 16.5858 20.4142C16.2107 20.0391 16 19.5304 16 19V16C16 15.4696 16.2107 14.9609 16.5858 14.5858C16.9609 14.2107 17.4696 14 18 14H21V19ZM3 19C3 19.5304 3.21071 20.0391 3.58579 20.4142C3.96086 20.7893 4.46957 21 5 21H6C6.53043 21 7.03914 20.7893 7.41421 20.4142C7.78929 20.0391 8 19.5304 8 19V16C8 15.4696 7.78929 14.9609 7.41421 14.5858C7.03914 14.2107 6.53043 14 6 14H3V19Z" stroke="#52525c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>
        </section>
    </header>
    <main class="relative pt-24 md:pt-48 px-3 md:px-20">
      <section id="top" class="flex items-center gap-1 md:gap-5 w-full md:w-10/12 md:mx-auto mt-2 md:mt-0 scroll-mt-50">
        <a href="" class="flex flex-col md:flex-row items-center w-fit min-w-24 md:min-w-32 gap-1 text-sm text-(--color-green-500)">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="fill-(--color-green-500)" fill-rule="evenodd" clip-rule="evenodd" d="M3.03998 2.292C2.85221 2.22609 2.64595 2.23748 2.46657 2.32365C2.28719 2.40982 2.14939 2.56373 2.08348 2.7515C2.01758 2.93927 2.02896 3.14554 2.11513 3.32491C2.20131 3.50429 2.35521 3.64209 2.54298 3.708L2.80398 3.799C3.47198 4.034 3.91098 4.189 4.23398 4.348C4.53698 4.497 4.66998 4.618 4.75798 4.746C4.84798 4.878 4.91798 5.06 4.95798 5.423C4.99798 5.803 4.99998 6.298 4.99998 7.038V9.64C4.99998 12.582 5.06298 13.552 5.92998 14.466C6.79598 15.38 8.18998 15.38 10.98 15.38H16.282C17.843 15.38 18.624 15.38 19.175 14.93C19.727 14.48 19.885 13.716 20.2 12.188L20.7 9.763C21.047 8.023 21.22 7.154 20.776 6.577C20.332 6 18.816 6 17.131 6H6.49198C6.48776 5.75351 6.47342 5.50731 6.44898 5.262C6.39498 4.765 6.27898 4.312 5.99698 3.9C5.71298 3.484 5.33498 3.218 4.89398 3.001C4.48198 2.799 3.95798 2.615 3.34198 2.398L3.03998 2.292ZM15.517 8.457C15.817 8.743 15.829 9.217 15.543 9.517L12.686 12.517C12.6159 12.5905 12.5317 12.649 12.4384 12.689C12.345 12.729 12.2445 12.7496 12.143 12.7496C12.0414 12.7496 11.9409 12.729 11.8476 12.689C11.7543 12.649 11.67 12.5905 11.6 12.517L10.457 11.317C10.3861 11.2463 10.3302 11.1621 10.2924 11.0694C10.2546 10.9767 10.2357 10.8774 10.2369 10.7773C10.2381 10.6773 10.2593 10.5784 10.2993 10.4867C10.3393 10.3949 10.3972 10.3121 10.4697 10.243C10.5422 10.174 10.6278 10.1202 10.7214 10.0848C10.815 10.0494 10.9147 10.033 11.0148 10.0367C11.1148 10.0405 11.2131 10.0642 11.3038 10.1065C11.3945 10.1488 11.4758 10.2088 11.543 10.283L12.143 10.913L14.457 8.483C14.5941 8.33904 14.7828 8.25544 14.9816 8.25057C15.1804 8.24569 15.3729 8.31994 15.517 8.457Z" fill="black"></path>
            <path class="fill-(--color-green-500)" d="M7.5 18C7.89782 18 8.27936 18.158 8.56066 18.4393C8.84196 18.7206 9 19.1022 9 19.5C9 19.8978 8.84196 20.2794 8.56066 20.5607C8.27936 20.842 7.89782 21 7.5 21C7.10218 21 6.72064 20.842 6.43934 20.5607C6.15804 20.2794 6 19.8978 6 19.5C6 19.1022 6.15804 18.7206 6.43934 18.4393C6.72064 18.158 7.10218 18 7.5 18ZM16.5 18C16.8978 18 17.2794 18.158 17.5607 18.4393C17.842 18.7206 18 19.1022 18 19.5C18 19.8978 17.842 20.2794 17.5607 20.5607C17.2794 20.842 16.8978 21 16.5 21C16.1022 21 15.7206 20.842 15.4393 20.5607C15.158 20.2794 15 19.8978 15 19.5C15 19.1022 15.158 18.7206 15.4393 18.4393C15.7206 18.158 16.1022 18 16.5 18Z" fill="black"></path>
            <!-- <path class="stroke-(--color-green-500)" d="M15.0742 8.8568C14.9303 8.87118 14.8255 9.10815 14.7562 9.22021C14.6354 9.41529 14.5162 9.57762 14.3665 9.75099C14.0074 10.1667 13.4839 10.4894 13.0467 10.8173C12.7359 11.0504 12.3724 11.3453 12.0162 11.5011C11.6944 11.6419 11.3865 11.1364 11.244 10.9225" stroke="black" stroke-width="3" stroke-linecap="round"></path> -->
          </svg>
          سبد خرید
        </a>
        <div class="h-0.5 w-full bg-gradient-to-r from-white via-(--color-zinc-300) to-white"></div>
        <a href="" class="flex flex-col md:flex-row items-center w-fit min-w-24 md:min-w-32 gap-1 text-(--color-primary-500) text-sm">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="fill-(--color-primary-500)" d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z" fill="black"></path>
            <path class="fill-(--color-primary-500)" d="M20 17.5C20 19.985 20 22 12 22C4 22 4 19.985 4 17.5C4 15.015 7.582 13 12 13C16.418 13 20 15.015 20 17.5Z" fill="black"></path>
          </svg>
          اطلاعات پرداخت
        </a>
        <div class="h-0.5 w-full bg-gradient-to-r from-white via-(--color-zinc-300) to-white"></div>
        <a href="" class="flex flex-col md:flex-row items-center w-fit min-w-24 md:min-w-32 gap-1 text-(--color-zinc-700) text-sm">
          <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="stroke-(--color-zinc-700)" d="M20.5312 5.625H6.46875C4.60479 5.625 3.09375 7.13604 3.09375 9V18C3.09375 19.864 4.60479 21.375 6.46875 21.375H20.5312C22.3952 21.375 23.9062 19.864 23.9062 18V9C23.9062 7.13604 22.3952 5.625 20.5312 5.625Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path class="stroke-(--color-zinc-700)" d="M3.09375 10.6875H23.9062" stroke="black" stroke-width="1.5"></path>
            <path class="stroke-(--color-zinc-700)" d="M16.5938 16.0312H19.9688" stroke="black" stroke-width="1.5" stroke-linecap="round"></path>
          </svg>
          اتمام خرید
        </a>
      </section>
      <form id="checkoutForm"
      action="{{ route('checkout.continue') }}"
      method="POST"
      class="flex flex-col lg:flex-row items-start px-4 md:px-10 mt-10 gap-5 pb-20">
      {{-- <form id="checkoutForm" action="{{ route('orders.store') }}" method="POST" class="flex flex-col lg:flex-row px-4 md:px-10 mt-10 gap-5 pb-20"> --}}
        @csrf
        <input type="hidden" name="products" id="productsInput">
        <input type="hidden" name="shipping_type" id="shippingTypeInput">
        <input type="hidden" name="shipping_cost" id="shippingCostInput">
        <input type="hidden" name="total" id="totalInput">
        <input type="hidden" name="address_id" id="selectedAddressId" value="">
        <input type="hidden" name="name" id="orderName">
        <input type="hidden" name="family" id="orderFamily">
        <input type="hidden" name="city_id" id="orderCityId">
        <input type="hidden" name="address" id="orderAddress">
        <input type="hidden" name="phone" id="orderPhone">
        <input type="hidden" name="postal_code" id="orderPostalCode">
        <input type="hidden" name="products" id="productsPayload">
        {{-- <input type="hidden" name="packs" id="packsPayload" value="[]"> --}}
        <input type="hidden" name="shipping_type" id="shippingTypePayload" value="4">
        <input type="hidden" name="shipping_cost" id="shippingCostPayload" value="19000">
        <input type="hidden" name="total" id="totalPayload" value="0">

        <div class="w-full lg:w-9/12 min-w-0 border border-zinc-200 p-5 rounded-xl">
          <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
              <h2 class="text-lg font-bold text-(--color-zinc-800)">آدرس تحویل سفارش</h2>
              <p class="text-sm text-(--color-zinc-500) mt-1">یکی از آدرس‌های قبلی را انتخاب کن یا آدرس جدیدی اضافه کن.</p>
            </div>
            <div class="flex gap-2">
              <button type="button" onclick="addressSection('open')" class="cursor-pointer px-4 py-2 bg-(--color-zinc-500) rounded-lg text-sm text-white hover:opacity-90">انتخاب آدرس</button>
              <button type="button" onclick="newAddressSection('open')" class="cursor-pointer px-4 py-2 bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-700) rounded-lg text-sm text-white hover:opacity-90">افزودن آدرس جدید</button>
            </div>
          </div>

          <div id="selectedAddressBox" class="rounded-xl border border-dashed border-zinc-300 p-5 text-sm text-zinc-500">
            هنوز آدرسی انتخاب نشده است.
          </div>
          <div class="mt-8 border-t border-zinc-200 pt-6">
            <h3 class="font-semibold text-(--color-zinc-800) mb-2">اقلام سفارش</h3>
            {{-- <p class="text-xs text-zinc-500 mb-4">محصولات و قیمت‌ها از سبد خرید ذخیره‌شده در مرورگر خوانده می‌شوند.</p> --}}
            <div id="checkoutCartItems" class="divide-y divide-zinc-200">
              <div class="py-8 text-center text-sm text-zinc-500">در حال دریافت سبد خرید...</div>
            </div>
            <div id="checkoutEmpty" class="hidden py-10 text-center">
              <p class="text-zinc-500">سبد خرید شما خالی است.</p>
              <a href="{{ route('home') }}" class="inline-block mt-3 text-(--color-primary-500)">بازگشت به فروشگاه</a>
            </div>
          </div>


          <div class="mb-5 mt-10 border-t border-zinc-200 pt-6">
            <div class="flex items-center text-(--color-zinc-700) border-b border-zinc-200 pb-3 mb-4">نوع ارسال</div>
            <ul class="flex flex-col md:flex-row w-full gap-5">
              <li class="w-full">
                <input type="radio" id="shippingNormal" name="shipping_choice" value="4" class="hidden peer" checked>
                <label for="shippingNormal" class="flex items-center justify-center w-full p-4 text-gray-600 bg-white border border-gray-200 rounded-lg cursor-pointer peer-checked:border-(--color-primary-400) peer-checked:text-(--color-primary-500) peer-checked:shadow-md hover:bg-(--color-zinc-100)">
                  <span class="text-sm">پست معمولی</span>
                  <span class="text-sm mr-2">۱۹,۰۰۰ تومان</span>
                </label>
              </li>
              <li class="w-full">
                <input type="radio" id="shippingExpress" name="shipping_choice" value="5" class="hidden peer">
                <label for="shippingExpress" class="flex items-center justify-center w-full p-4 text-gray-600 bg-white border border-gray-200 rounded-lg cursor-pointer peer-checked:border-(--color-primary-400) peer-checked:text-(--color-primary-500) peer-checked:shadow-md hover:bg-(--color-zinc-100)">
                  <span class="text-sm">پست پیشتاز</span>
                  <span class="text-sm mr-2">۳۲,۰۰۰ تومان</span>
                </label>
              </li>
            </ul>
          </div>
        </div>

        <aside class="w-full lg:w-3/12 min-w-0 my-5 lg:my-0">
          <div class="rounded-xl border border-zinc-200 p-5 lg:sticky lg:top-28">
            <h3 class="font-semibold text-(--color-zinc-800) mb-6">خلاصه سفارش</h3>
            <div class="flex items-center justify-between text-sm text-(--color-zinc-600)">
              <span>جمع مبلغ کالاها</span>
              <span><b id="subtotalValue" class="text-base">۰</b> تومان</span>
            </div>
            <div class="flex items-center justify-between mt-4 text-sm text-emerald-600">
              <span>تخفیف</span>
              <span><b id="discountValue">۰</b> تومان</span>
            </div>
            <div class="flex items-center justify-between mt-4 text-sm text-(--color-zinc-600)">
              <span>هزینه ارسال</span>
              <span><b id="shippingValue">۱۹,۰۰۰</b> تومان</span>
            </div>
            <div class="border-t border-zinc-200 my-5"></div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-(--color-primary-500) font-semibold">مبلغ قابل پرداخت</span>
              <span class="text-left"><b id="finalValue" class="text-xl md:text-2xl text-(--color-primary-500) font-bold">۰</b><small class="mr-1 text-(--color-primary-500)">تومان</small></span>
            </div>
            <button id="submitOrder" type="submit" class="w-full bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-700) hover:opacity-80 text-white text-center font-bold md:text-lg mt-8 px-5 py-3 md:py-4 rounded-xl shadow-lg transition-all disabled:opacity-40 disabled:cursor-not-allowed">
              ثبت و ادامه
            </button>
            <p id="checkoutMessage" class="hidden text-xs text-red-500 mt-3 text-center"></p>
          </div>
        </aside>
      </form>

      <!-- Modal: انتخاب آدرس‌های ذخیره‌شده -->
      <div id="modal2" class="fixed opacity-0 invisible inset-0 bg-black/40 flex items-center justify-center transition-all duration-300 z-[9999] p-3">
        <div class="bg-white p-4 md:p-6 rounded-xl shadow-lg w-full max-w-2xl max-h-[85vh] overflow-y-auto">
          <div class="flex items-center justify-between gap-3 border-b border-zinc-200 pb-4 mb-4">
            <h3 class="text-gray-700 font-semibold">انتخاب آدرس</h3>
            <button type="button" onclick="addressSection('close')" class="text-zinc-500 text-2xl">×</button>
          </div>
         @forelse(($addresses ?? collect()) as $savedAddress)

              <button type="button"
                  class="saved-address w-full text-right block mb-3 p-4 text-gray-600 bg-white border border-gray-200 rounded-lg hover:border-(--color-primary-400) transition"

                  data-id="{{ $savedAddress->id }}"
                  data-name="{{ $savedAddress->user->name }}"
                  data-family="{{ $savedAddress->user->family }}"
                  data-phone="{{ $savedAddress->user->phoneNumber }}"
                  data-city="{{ $savedAddress->city->title ?? '' }}"
                  data-province="{{ $savedAddress->city->province->title ?? '' }}"
                  data-city-id="{{ $savedAddress->city_id }}"
                  data-address="{{ $savedAddress->address }}"
                  data-postal="{{ $savedAddress->postal_code }}"

                  onclick="selectSavedAddress(this)">

                  <div class="flex justify-between items-center border-b border-zinc-200 pb-2 mb-3">
                      <span class="font-semibold text-zinc-800">
                          {{ $savedAddress->user->name }}
                          {{ $savedAddress->user->family }}
                      </span>
                  </div>

                  <div class="text-sm text-zinc-600 space-y-1">
                      <p>
                          {{ $savedAddress->city->province->title ?? '' }}
                          -
                          {{ $savedAddress->city->title ?? '' }}
                      </p>

                      <p>{{ $savedAddress->address }}</p>

                      <p>کد پستی: {{ $savedAddress->postal_code }}</p>

                      <p>تلفن: {{ $savedAddress->user->phoneNumber }}</p>
                  </div>

                  <span class="inline-block mt-3 text-sm text-(--color-primary-500)">
                      انتخاب این آدرس
                  </span>

              </button>

          @empty

              <div class="text-center py-8 text-sm text-zinc-500">
                  هنوز آدرسی ثبت نکرده‌ای. از گزینه افزودن آدرس جدید استفاده کن.
              </div>

          @endforelse
        </div>
      </div>

      <!-- Modal: ثبت آدرس جدید -->
      <div id="newAddressModal" class="fixed opacity-0 invisible inset-0 bg-black/40 flex items-center justify-center transition-all duration-300 z-[10000] p-3">
        <div class="bg-white p-5 rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between border-b border-zinc-200 pb-3 mb-5">
            <h3 class="text-gray-700 font-semibold">ثبت آدرس جدید</h3>
            <button type="button" onclick="newAddressSection('close')" class="text-zinc-500 text-2xl">×</button>
          </div>
          <form action="{{ route('address.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="flex flex-col gap-1">
                <label for="newName" class="text-sm text-zinc-700">نام</label>
                <input required type="text" name="name" id="newName" value="{{ old('name', $user->name ?? '') }}" class="rounded-xl text-sm border border-zinc-200 px-4 py-3 focus:outline-(--color-primary-300)">
              </div>
              <div class="flex flex-col gap-1">
                <label for="newFamily" class="text-sm text-zinc-700">نام خانوادگی</label>
                <input required type="text" name="family" id="newFamily" value="{{ old('family', $user->family ?? '') }}" class="rounded-xl text-sm border border-zinc-200 px-4 py-3 focus:outline-(--color-primary-300)">
              </div>
              <div class="flex flex-col gap-1">
                <label for="province" class="text-sm text-zinc-700">استان</label>
                <select id="province" class="rounded-xl text-sm border border-zinc-200 px-4 py-3">
                  <option value="">انتخاب استان</option>
                  @foreach($provinces as $province)
                    <option value="{{ $province->id }}">{{ $province->title }}</option>
                  @endforeach
                </select>
              </div>
              <div class="flex flex-col gap-1">
                <label for="city" class="text-sm text-zinc-700">شهر</label>
                <select required name="city_id" id="city" disabled class="rounded-xl text-sm border border-zinc-200 px-4 py-3">
                  <option value="">ابتدا استان را انتخاب کنید</option>
                </select>
              </div>
              <div class="flex flex-col gap-1">
                <label for="newPhone" class="text-sm text-zinc-700">تلفن همراه</label>
                <input required type="text" name="phone" id="newPhone" value="{{ old('phone', $user->phoneNumber ?? '') }}" class="rounded-xl text-sm border border-zinc-200 px-4 py-3">
              </div>
              <div class="flex flex-col gap-1">
                <label for="newPostalCode" class="text-sm text-zinc-700">کد پستی</label>
                <input required type="text" name="postal_code" id="newPostalCode" class="rounded-xl text-sm border border-zinc-200 px-4 py-3">
              </div>
            </div>
            <div class="flex flex-col gap-1">
              <label for="newAddress" class="text-sm text-zinc-700">خیابان، کوچه، پلاک و واحد</label>
              <textarea required name="address" id="newAddress" rows="3" class="rounded-xl text-sm border border-zinc-200 px-4 py-3"></textarea>
            </div>
            <button type="submit" class="w-full rounded-xl py-3 text-white bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-700)">ذخیره آدرس</button>
          </form>
        </div>
      </div>
    </main>

  </div>
    <script>
      const checkoutCartItems = document.getElementById('checkoutCartItems');
      const checkoutEmpty = document.getElementById('checkoutEmpty');
      const subtotalValue = document.getElementById('subtotalValue');
      const discountValue = document.getElementById('discountValue');
      const shippingValue = document.getElementById('shippingValue');
      const finalValue = document.getElementById('finalValue');
      const checkoutForm = document.getElementById('checkoutForm');
      const checkoutMessage = document.getElementById('checkoutMessage');
      const normalShipping = 19000;
      const expressShipping = 32000;
      let checkoutCart = [];
      let checkoutSubtotal = 0;
      let checkoutDiscount = 0;

      function money(value) {
        return Number(value || 0).toLocaleString('fa-IR');
      }

      function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
          '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[char]));
      }

      function readCart() {
        try {
          const saved = JSON.parse(localStorage.getItem('cart') || '[]');
          return Array.isArray(saved) ? saved : [];
        } catch (error) {
          console.error('خطا در خواندن سبد خرید:', error);
          return [];
        }
      }

      function renderCheckoutCart() {
        checkoutCart = readCart();
        checkoutCartItems.innerHTML = '';

        if (!checkoutCart.length) {
          checkoutEmpty.classList.remove('hidden');
          document.getElementById('submitOrder').disabled = true;
          updateCheckoutTotal();
          return;
        }

        checkoutEmpty.classList.add('hidden');
        document.getElementById('submitOrder').disabled = false;
        checkoutSubtotal = 0;
        let originalSum = 0;

        checkoutCart.forEach(item => {
          const quantity = Math.max(1, Number(item.quantity) || 1);
          const price = Number(item.price) || 0;
          const originalPrice = Number(item.primary_price) || price;
          checkoutSubtotal += price * quantity;
          originalSum += originalPrice * quantity;

          const image = item.image || @json(asset('img/products/default.jpg'));
          const productId = item.id ?? item.product_id;
          const itemTitle = item.title || item.name || 'محصول';
          const line = document.createElement('div');
          line.className = 'flex items-center gap-4 py-4';
          line.innerHTML = `
            <img src="${escapeHtml(image)}" alt="${escapeHtml(itemTitle)}" class="w-20 h-20 rounded-xl object-cover border border-zinc-100" onerror="this.src='${@json(asset('img/products/default.jpg'))}'">
            <div class="flex-1 min-w-0">
              <div class="text-sm text-zinc-700 font-medium">${escapeHtml(itemTitle)}</div>
              <div class="text-xs text-zinc-500 mt-2">تعداد: ${money(quantity)}</div>
            </div>
            <div class="text-sm font-semibold text-zinc-700 whitespace-nowrap">${money(price * quantity)} تومان</div>
          `;
          checkoutCartItems.appendChild(line);
        });

        checkoutDiscount = Math.max(0, originalSum - checkoutSubtotal);
        updateCheckoutTotal();
      }

      function selectedShippingCost() {
        const selected = document.querySelector('input[name="shipping_choice"]:checked');
        return selected && selected.value === '5' ? expressShipping : normalShipping;
      }

      function updateCheckoutTotal() {
        const shipping = selectedShippingCost();
        const total = checkoutSubtotal + shipping;
        subtotalValue.textContent = money(checkoutSubtotal);
        discountValue.textContent = money(checkoutDiscount);
        shippingValue.textContent = money(shipping);
        finalValue.textContent = money(total);
        document.getElementById('shippingTypePayload').value = document.querySelector('input[name="shipping_choice"]:checked')?.value || '4';
        document.getElementById('shippingCostPayload').value = shipping;
        document.getElementById('totalPayload').value = total;
      }

      function addressSection(state) {
        const modal = document.getElementById('modal2');
        if (state === 'open') {
          modal.classList.remove('opacity-0', 'invisible');
        } else {
          modal.classList.add('opacity-0', 'invisible');
        }
      }

      function newAddressSection(state) {
        const modal = document.getElementById('newAddressModal');
        if (state === 'open') {
          modal.classList.remove('opacity-0', 'invisible');
        } else {
          modal.classList.add('opacity-0', 'invisible');
        }
      }

      function selectSavedAddress(button) {
        const data = button.dataset;
        document.getElementById('selectedAddressId').value = data.id;
        document.getElementById('orderName').value = data.name;
        document.getElementById('orderFamily').value = data.family;
        document.getElementById('orderCityId').value = data.cityId;
        document.getElementById('orderAddress').value = data.address;
        document.getElementById('orderPhone').value = data.phone;
        document.getElementById('orderPostalCode').value = data.postal;

        document.getElementById('selectedAddressBox').innerHTML = `
          <div class="flex justify-between items-center gap-2 mb-2">
            <strong class="text-zinc-800">${escapeHtml(data.name)} ${escapeHtml(data.family)}</strong>
            <span class="text-xs text-emerald-600">آدرس انتخاب‌شده</span>
          </div>
          <p>${escapeHtml(data.province)} - ${escapeHtml(data.city)}</p>
          <p class="mt-1">${escapeHtml(data.address)}</p>
          <p class="mt-1">کد پستی: ${escapeHtml(data.postal)} | تلفن: ${escapeHtml(data.phone)}</p>
        `;
        addressSection('close');
      }

      document.getElementById('province').addEventListener('change', function () {
        const provinceId = this.value;
        const citySelect = document.getElementById('city');
        citySelect.innerHTML = '<option value="">در حال دریافت شهرها...</option>';
        citySelect.disabled = true;

        if (!provinceId) {
          citySelect.innerHTML = '<option value="">ابتدا استان را انتخاب کنید</option>';
          return;
        }

        fetch(`${@json(url('/checkout/cities'))}/${provinceId}`)
          .then(response => {
            if (!response.ok) throw new Error('خطا در دریافت شهرها');
            return response.json();
          })
          .then(cities => {
            citySelect.innerHTML = '<option value="">انتخاب شهر</option>';
            cities.forEach(city => {
              citySelect.insertAdjacentHTML('beforeend', `<option value="${city.id}">${escapeHtml(city.title)}</option>`);
            });
            citySelect.disabled = false;
          })
          .catch(error => {
            console.error(error);
            citySelect.innerHTML = '<option value="">خطا در دریافت شهرها</option>';
          });
      });

      document.querySelectorAll('input[name="shipping_choice"]').forEach(input => {
        input.addEventListener('change', updateCheckoutTotal);
      });

      checkoutForm.addEventListener('submit', function (event) {
        checkoutMessage.classList.add('hidden');
        if (!checkoutCart.length) {
          event.preventDefault();
          checkoutMessage.textContent = 'سبد خرید شما خالی است.';
          checkoutMessage.classList.remove('hidden');
          return;
        }
        if (!document.getElementById('selectedAddressId').value) {
          event.preventDefault();
          checkoutMessage.textContent = 'ابتدا یکی از آدرس‌های ذخیره‌شده را انتخاب کن. اگر آدرسی نداری، آدرس جدید اضافه کن.';
          checkoutMessage.classList.remove('hidden');
          return;
        }

      const products = checkoutCart.map(item => ({
          product_id: item.product_id || item.id,
          quantity: Number(item.quantity) || 1
      }));

      document.getElementById('productsPayload').value = JSON.stringify(products);

        document.getElementById('productsPayload').value = JSON.stringify(products);
        // document.getElementById('packsPayload').value = JSON.stringify(packs);
      });

      document.addEventListener('DOMContentLoaded', function () {
        renderCheckoutCart();
        updateCheckoutTotal();
      });
      document.addEventListener('DOMContentLoaded', function () {

          renderCheckoutCart();
          updateCheckoutTotal();

          const newAddressId = @json(session('new_address_id'));

          if (newAddressId) {
              const addressButton = document.querySelector(
                  `.saved-address[data-id="${newAddressId}"]`
              );

              if (addressButton) {
                  selectSavedAddress(addressButton);
              }
          }

      });
    </script>
@endsection