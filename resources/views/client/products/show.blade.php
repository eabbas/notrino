@extends('document')
@section('title', "فروشگاه نوترینو")
@section('content')
    <div class="relative z-2 pt-24 md:pt-48 px-2 md:px-10"> 
      <section id="top" class="flex flex-col lg:flex-row gap-x-8">
        <!-- photo -->
        <div class="lg:w-4/12">
          {{-- <div class="flex gap-x-5 pr-10">
              <a href="#" class="relative">
                <div class="group cursor-pointer relative inline-block text-center">
                  <svg class="fill-(--color-zinc-700) hover:fill-red-400 transition" xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="" viewBox="0 0 256 256"><path d="M178,32c-20.65,0-38.73,8.88-50,23.89C116.73,40.88,98.65,32,78,32A62.07,62.07,0,0,0,16,94c0,70,103.79,126.66,108.21,129a8,8,0,0,0,7.58,0C136.21,220.66,240,164,240,94A62.07,62.07,0,0,0,178,32ZM128,206.8C109.74,196.16,32,147.69,32,94A46.06,46.06,0,0,1,78,48c19.45,0,35.78,10.36,42.6,27a8,8,0,0,0,14.8,0c6.82-16.67,23.15-27,42.6-27a46.06,46.06,0,0,1,46,46C224,147.61,146.24,196.15,128,206.8Z"></path></svg>
                  <div class="opacity-0 w-28 transition-all bg-zinc-800 text-white text-center text-xs rounded-lg py-2 absolute z-10 -left-11 group-hover:opacity-100 px-3 pointer-events-none">
                    افزودن به علاقه مندی ها
                    <svg class="absolute text-black h-2 w-full left-0 bottom-full rotate-180" x="0px" y="0px" viewBox="0 0 255 255" xml:space="preserve"><polygon class="fill-current" points="0,0 127.5,127.5 255,0"></polygon></svg>
                  </div>
                </div>
              </a>
              <a href="" class="relative">
                <div class="group cursor-pointer relative inline-block text-center">
                  <svg class="fill-(--color-zinc-700) hover:fill-zinc-800 transition" xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#000000" viewBox="0 0 256 256"><path d="M112,152a8,8,0,0,0-8,8v28.69L75.72,160.4A39.71,39.71,0,0,1,64,132.12V95a32,32,0,1,0-16,0v37.13a55.67,55.67,0,0,0,16.4,39.6L92.69,200H64a8,8,0,0,0,0,16h48a8,8,0,0,0,8-8V160A8,8,0,0,0,112,152ZM40,64A16,16,0,1,1,56,80,16,16,0,0,1,40,64Zm168,97V123.88a55.67,55.67,0,0,0-16.4-39.6L163.31,56H192a8,8,0,0,0,0-16H144a8,8,0,0,0-8,8V96a8,8,0,0,0,16,0V67.31L180.28,95.6A39.71,39.71,0,0,1,192,123.88V161a32,32,0,1,0,16,0Zm-8,47a16,16,0,1,1,16-16A16,16,0,0,1,200,208Z"></path></svg>
                  <div class="opacity-0 w-28 transition-all bg-zinc-800 text-white text-center text-xs rounded-lg py-2 absolute z-10 -left-11 group-hover:opacity-100 px-3 pointer-events-none">
                   افزودن به مقایسه
                    <svg class="absolute text-black h-2 w-full left-0 bottom-full rotate-180" x="0px" y="0px" viewBox="0 0 255 255" xml:space="preserve"><polygon class="fill-current" points="0,0 127.5,127.5 255,0"></polygon></svg>
                  </div>
                </div>
              </a>
              <a href="#" class="relative" onclick="copyToClipboard(event)">
                <div class="group cursor-pointer relative inline-block text-center">
                    <svg class="fill-(--color-zinc-700) hover:fill-zinc-800 transition" xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 256 256">
                        <path d="M176,160a39.89,39.89,0,0,0-28.62,12.09l-46.1-29.63a39.8,39.8,0,0,0,0-28.92l46.1-29.63a40,40,0,1,0-8.66-13.45l-46.1,29.63a40,40,0,1,0,0,55.82l46.1,29.63A40,40,0,1,0,176,160Zm0-128a24,24,0,1,1-24,24A24,24,0,0,1,176,32ZM64,152a24,24,0,1,1,24-24A24,24,0,0,1,64,152Zm112,72a24,24,0,1,1,24-24A24,24,0,0,1,176,224Z"></path>
                    </svg>
                    <div class="opacity-0 w-28 transition-all bg-zinc-800 text-white text-center text-xs rounded-lg py-2 absolute z-10 -left-11 group-hover:opacity-100 px-3 pointer-events-none">
                        اشتراک گذاری
                        <svg class="absolute text-black h-2 w-full left-0 bottom-full rotate-180" x="0px" y="0px" viewBox="0 0 255 255">
                            <polygon class="fill-current" points="0,0 127.5,127.5 255,0"></polygon>
                        </svg>
                    </div>
                </div>
              </a>
            </div> --}}
            @if(session('error'))
              <div class="w-full mb-4 p-3 bg-red-50 border-r-4 border-red-500 rounded-lg">
                  <div class="flex items-center gap-2 text-red-600">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                      <span>{{ session('error') }}</span>
                  </div>
              </div>
              @endif
            @if(session('success'))
              <div class="w-full mb-4 p-3 bg-red-50 border-r-4 border-red-500 rounded-lg">
                  <div class="flex items-center gap-2 text-red-600">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                      <span>{{ session('success') }}</span>
                  </div>
              </div>
              @endif
          <div class="flex flex-col items-center">
            {{-- عکس اصلی (بزرگ) --}}
            <div class="w-full flex justify-center">
            @if(isset($mainImage))
                <img id="mainProductImage" src="{{ asset('storage/'.$mainImage->path) }}" alt="{{ $product->title }}" class="w-full max-w-96 object-cover rounded-lg">
            @else
                <img id="mainProductImage" src="{{ asset('img/products/default.jpg') }}" alt="{{ $product->title }}" class="w-full max-w-96 object-cover rounded-lg">
            @endif
            </div>

            {{-- گالری عکس‌ها (شامل خود عکس اصلی) --}}
            <div class="flex justify-start gap-x-2 mt-4 pb-4 overflow-x-auto
              [&::-webkit-scrollbar]:w-[2px]
              [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
              [&::-webkit-scrollbar-thumb]:rounded-full">
              
              {{-- اول عکس اصلی --}}
              @if(isset($mainImage))
                <img src="{{ asset('storage/'.$mainImage->path) }}" 
                     onclick="changeMainImage(this)"
                     class="gallery-thumb w-20 h-20 border-2 border-(--color-primary-400) rounded-md opacity-100 cursor-pointer transition-all" 
                     alt="main product image">
              @endif

              {{-- بعد بقیه عکس‌های گالری --}}
              @if(isset($gallery) && count($gallery) > 0)
                @foreach ($gallery as $img)
                  @if(!isset($mainImage) || $img->path !== $mainImage->path)
                    <img src="{{ asset('storage/'.$img->path) }}" 
                         onclick="changeMainImage(this)"
                         class="gallery-thumb w-20 h-20 border-2 border-(--color-zinc-200) rounded-md opacity-70 hover:opacity-100 hover:border-(--color-zinc-300) cursor-pointer transition-all" 
                         alt="img product">
                  @endif
                @endforeach
              @endif
             
            </div>
          </div>
        </div>
        <!-- info -->
        <div class="lg:w-5/12 mt-5 lg:mt-1">
    
          <div class="mb-7 text-xs flex flex-wrap space-y-2 md:space-y-0 items-center gap-x-2 opacity-90">
            @if(isset($product->categories[0]->parent))
              <a href="{{ route('search') }}" class="text-(--color-zinc-500) hover:text-(--color-primary-500) transition">
                {{ $product->categories[0]->parent->title }}
                <svg class="size-3 fill-(--color-zinc-500)" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#3d3d3d" viewBox="0 0 256 256"><path d="M165.66,202.34a8,8,0,0,1-11.32,11.32l-80-80a8,8,0,0,1,0-11.32l80-80a8,8,0,0,1,11.32,11.32L91.31,128Z"></path></svg>
              </a>
            @endif
            <a href="{{ route('search') }}" class="text-(--color-zinc-500) hover:text-(--color-primary-500) transition">
             {{ $product->categories[0]->title }}
            </a>
            <svg class="size-3 fill-(--color-zinc-500)" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#3d3d3d" viewBox="0 0 256 256"><path d="M165.66,202.34a8,8,0,0,1-11.32,11.32l-80-80a8,8,0,0,1,0-11.32l80-80a8,8,0,0,1,11.32,11.32L91.31,128Z"></path></svg>
            <a href="{{ route('search') }}" class="text-(--color-primary-500)" href="">
              {{ $product->title }}
            </a>
          </div>
          <div class="text-(--color-zinc-800) md:text-2xl font-semibold leading-7">
                {{ $product->title }}
          </div>
          <div class="text-xs md:text-sm text-(--color-zinc-400) mt-4">
                {{ $product->title }}
          </div>
          <div class="flex gap-x-5 items-center mt-3">
            <a href="" class="flex items-start gap-x-1 text-sm text-(--color-primary-500)">
              <svg class="fill-(--color-primary-400)" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="" viewBox="0 0 256 256"><path d="M140,128a12,12,0,1,1-12-12A12,12,0,0,1,140,128ZM84,116a12,12,0,1,0,12,12A12,12,0,0,0,84,116Zm88,0a12,12,0,1,0,12,12A12,12,0,0,0,172,116Zm60,12A104,104,0,0,1,79.12,219.82L45.07,231.17a16,16,0,0,1-20.24-20.24l11.35-34.05A104,104,0,1,1,232,128Zm-16,0A88,88,0,1,0,51.81,172.06a8,8,0,0,1,.66,6.54L40,216,77.4,203.53a7.85,7.85,0,0,1,2.53-.42,8,8,0,0,1,4,1.08A88,88,0,0,0,216,128Z"></path></svg>
              <span>
                <span>
                  2
                </span>
                <span>
                  دیدگاه
                </span>
              </span>
            </a>
            <div class="flex items-start gap-x-1 text-sm text-(--color-zinc-400)">
              <span>
                <span>
                  (72)
                </span>
                <span>
                  4.4
                </span>
              </span>
              <svg class="fill-(--color-primary-500)" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#f9bc00" viewBox="0 0 256 256"><path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path></svg>
            </div>
          </div>
          <div class="mt-8 text-(--color-zinc-700)">
            ویژگی های محصول:
          </div>
          <div class="grid grid-cols-2 md:grid-cols-3 max-w-md py-3 mb-5 gap-3">
            @foreach ($attributes as $attribute)
                {{-- @dd($attribute) --}}
                <div class="flex flex-col gap-x-2 justufy-center bg-(--color-zinc-100) rounded-md px-2 py-3">
                    <div class="text-(--color-zinc-500) text-xs">
                        {{ $attribute->key }}
                    </div>
                    <div class="text-(--color-zinc-700) text-sm">
                        {{ $attribute->value }}
                    </div>
                </div>
            @endforeach
            
          </div>
          <div class="flex gap-x-2 mt-2 pt-2 text-(--color-zinc-500) text-xs md:text-sm border-t-1 border-t-(--color-zinc-200) leading-6">
            <svg class="fill-(--color-zinc-500) size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="" viewBox="0 0 256 256"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"></path></svg>

              درخواست مرجوع کردن کالا در گروه لوازم دیجیتال با دلیل "انصراف از خرید" تنها در صورتی قابل تایید است که کالا در شرایط اولیه باشد (در صورت پلمپ بودن، کالا نباید باز شده باشد).

              {{--            {{ $product->summary }}--}}
          </div>
        </div>
        <!-- buy -->
        <div class="lg:w-3/12 mt-5 lg:mt-1">
          <div class="lg:mt-8 mb-8">
            <div class="text-(--color-zinc-700)"> رنگ: </div>
            <ul class="flex flex-wrap gap-2">
                @foreach ($attributes as $attribute)
                    @if($attribute->key == "رنگ")
                    <li>
                        <input type="radio" name="hosting" id="1" class="hidden peer" required>
                        <label for="1" class="flex items-center justify-center py-3 px-2 border-2 border-(--color-zinc-300) rounded-2xl bg-white hover:bg-(--color-zinc-100) peer-checked:border-(--color-primary-400)">
                        <div class="flex flex-row gap-x-2">
                            <div class="w-5 h-5 bg-(--color-zinc-400) rounded-full"></div>
                            <div class="text-sm">{{ $attribute->value }}</div>
                        </div>
                        </label>
                    </li>
                    @endif
                @endforeach
            </ul>
          </div>
          <div class="p-3 border-1 border-(--color-zinc-300) rounded-xl mx-auto divide-y divide-(--color-zinc-200)">
            <div class="flex text-sm text-(--color-zinc-600) pb-5 pt-3 gap-x-1">
              <svg class="fill-(--color-zinc-600)" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="" viewBox="0 0 256 256"><path d="M208,40H48A16,16,0,0,0,32,56v58.78c0,89.61,75.82,119.34,91,124.39a15.53,15.53,0,0,0,10,0c15.2-5.05,91-34.78,91-124.39V56A16,16,0,0,0,208,40Zm0,74.79c0,78.42-66.35,104.62-80,109.18-13.53-4.51-80-30.69-80-109.18V56H208ZM82.34,141.66a8,8,0,0,1,11.32-11.32L112,148.68l50.34-50.34a8,8,0,0,1,11.32,11.32l-56,56a8,8,0,0,1-11.32,0Z"></path></svg>
              <span>
                گارانتی 12 ماهه
              </span>
            </div>
            <div class="flex text-sm text-(--color-zinc-600) py-5 gap-x-1">
              <svg class="fill-(--color-zinc-600)" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="" viewBox="0 0 256 256"><path d="M247.42,117l-14-35A15.93,15.93,0,0,0,218.58,72H184V64a8,8,0,0,0-8-8H24A16,16,0,0,0,8,72V184a16,16,0,0,0,16,16H41a32,32,0,0,0,62,0h50a32,32,0,0,0,62,0h17a16,16,0,0,0,16-16V120A7.94,7.94,0,0,0,247.42,117ZM184,88h34.58l9.6,24H184ZM24,72H168v64H24ZM72,208a16,16,0,1,1,16-16A16,16,0,0,1,72,208Zm81-24H103a32,32,0,0,0-62,0H24V152H168v12.31A32.11,32.11,0,0,0,153,184Zm31,24a16,16,0,1,1,16-16A16,16,0,0,1,184,208Zm48-24H215a32.06,32.06,0,0,0-31-24V128h48Z"></path></svg>
              <span>
                ارسال 3 روز کاری
              </span>
            </div>
            <div class="flex text-sm text-(--color-green-500) py-5 gap-x-1">
              <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="" viewBox="0 0 256 256"><path d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z"></path></svg>
              <span>
                رضایت محصول:
                <span>
                  97%
                </span>
              </span>
            </div>
            <div class="py-5 gap-x-1">
              <div class="text-(--color-zinc-800) text-left">
                @php
                    $originalPrice = (int) $product->price;
                    $discountPercent = (float) $product->discount;

                    $finalPrice = (int) round(
                        $originalPrice - ($originalPrice * $discountPercent / 100)
                    );
                @endphp
                @if($discountPercent > 0)
                    <span class="line-through text-gray-400">
                        {{ number_format($originalPrice) }}
                    </span>
                    <span class="font-bold">
                        {{ number_format($finalPrice) }}
                    </span>
                @else
                    <span class="font-bold">
                        {{ number_format($originalPrice) }}
                    </span>
                @endif
                تومان
              </div>
              <div class="text-(--color-red-500) text-xs">
                تنها 1 عدد باقی مانده
              </div>
              
            </div>
            {{-- @if ($cart && $cart->order_id == null &&  $cart->product_id == $product->id)
                <div class="quantity-container mt-5 flex h-10 w-full items-center justify-between rounded-lg border-1 border-gray-100 px-2 py-1">
                    <button onclick="setCount(this, '+', {{ $product->id }})" class="cursor-pointer">
                        <svg class="fill-(--color-green-500) size-5" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H134v82a6,6,0,0,1-12,0V134H40a6,6,0,0,1,0-12h82V40a6,6,0,0,1,12,0v82h82A6,6,0,0,1,222,128Z"></path></svg>
                    </button>
                    <input id="numberInput" minlength="0" maxlength="10" type="number" min="1" value="{{ $cart->quantity ?? 1 }}" disabled class="flex h-5 w-full grow select-none items-center justify-center bg-transparent text-center text-sm md:text-lg font-yekanBakhExtraBold text-(--color-zinc-600) outline-none">
                    <button onclick="setCount(this, '-', {{ $product->id }})" class="cursor-pointer">
                        <svg class="fill-(--color-red-500) size-5" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128Z"></path></svg>
                    </button>
                </div>
            @else --}}
                  <div id="productBuyBox" class="w-full">
                      <button onclick='addToCart(this , "{{ $product->id }}")' class="hidden lg:block mx-auto cursor-pointer w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 transition text-white rounded-lg">
                          افزودن به سبد خرید
                      </button>
                  </div>
            {{-- @endif --}}
            <!-- <button class="hidden lg:block mx-auto w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-500) to-(--color-primary-400) opacity-80 cursor-not-allowed transition text-(--color-zinc-100) rounded-lg">
              محصول موجود نیست!
            </button> -->
          </div>
          <div class="flex items-center gap-x-1 mt-4 text-(--color-zinc-600) text-xs">
            <svg class="fill-zinc-600" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="" viewBox="0 0 256 256"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"></path></svg>
            هزینه پست برای سبد خرید بالای 400 هزار تومان رایگان میباشد.
          </div>
          <!-- fixed div buy mobile -->
       <div class="fixed flex bottom-0 right-0 lg:hidden bg-white border-t-1 border-t-zinc-300 w-full px-5 py-3 gap-x-2 z-1000">
    <div id="productBuyBoxMobile" class="w-1/2">
        <button onclick='addToCart(this , "{{ $product->id }}")' class="w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 transition text-white rounded-lg">
            افزودن به سبد خرید
        </button>
    </div>
    <span class="flex flex-col justify-center items-end w-1/2">
        <div class="text-(--color-zinc-700) text-left">
          @php
              $originalPrice = (int) $product->price;
              $discountPercent = (float) $product->discount;

              $finalPrice = (int) round(
                  $originalPrice - ($originalPrice * $discountPercent / 100)
              );
          @endphp
          @if($discountPercent > 0)
              <span class="line-through text-gray-400">
                  {{ number_format($originalPrice) }}
              </span>
              <span class="font-bold">
                  {{ number_format($finalPrice) }}
              </span>
          @else
              <span class="font-bold">
                  {{ number_format($originalPrice) }}
              </span>
          @endif
          تومان
        </div>
        <div class="text-xs text-(--color-red-500)">
            تنها 1 عدد در انبار باقی مانده
        </div>
    </span>
</div>
        </div>
      </section>
      <section class="flex flex-col lg:flex-row mt-22 pb-2 gap-x-8 border-b-1 border-(--color-zinc-200)">
        <a href="#details" class="text-(--color-zinc-600) hover:text-(--color-zinc-800) transition">توضیحات</a>
        <a href="#proper" class="text-(--color-zinc-600) hover:text-(--color-zinc-800) transition">مشخصات</a>
        <a href="#comments" class="text-(--color-zinc-600) hover:text-(--color-zinc-800) transition">دیدگاه ها</a>
        <a href="#comments2" class="text-(--color-zinc-600) hover:text-(--color-zinc-800) transition">پرسش ها</a>
      </section>
      <section class="p-4 border-b-1 border-(--color-zinc-200) scroll-mt-36" id="details">
        <p class="text-zinc-800 md:text-lg mb-1 mt-4">
          توضیحات این محصول
        </p>
        <p class="text-(--color-zinc-600) text-xs md:text-sm leading-8 my-2">
            {{ $product->description }}
        </p>
      </section>
      <section class="p-4 border-b-1 border-(--color-zinc-200) scroll-mt-36" id="proper">
        <p class="text-(--color-zinc-800) lg:text-lg mt-4 mb-1">مشخصات محصول</p>
        <div class="text-gray-500 text-sm divide-y divide-zinc-200">
        @foreach ($attributes as $attribute)
          <div class="flex items-center justify-start p-3 pb-6 w-full my-4">
                <div class="text-sm md:text-basetext-(--color-zinc-700) w-3/12 font-yekanBakhRegular">{{ $attribute->key }}</div>
                <div class="md:text-lg text-(--color-zinc-600) w-9/12 font-yekanBakhExtraBold">
                    {{ $attribute->value  }}
                </div>
            </div>
        @endforeach
        @if(isset($product->brand))
          <div class="flex items-center justify-start p-3 pb-6 w-full my-4">
                <div class="text-sm md:text-basetext-(--color-zinc-700) w-3/12 font-yekanBakhRegular">برند</div>
                <div class="md:text-lg text-(--color-zinc-600) w-9/12 font-yekanBakhExtraBold">
                    {{ $product->brand->title  }}
                </div>
            </div>

          
        </div>
        @endif
      </section>
      <section class="p-4 scroll-mt-36" id="comments">
        <p class="text-(--color-zinc-800) md:text-lg mb-1 mt-4">
          دیدگاه ها
        </p>
        <div class="lg:flex gap-5">
          <div class="lg:w-3/12 py-5">
            <div class="mt-4 mb-2 text-sm text-(--color-zinc-700)">
              شما هم دیدگاه خود را ثبت کنید
            </div>
            <ul class="grid my-3 gap-5 grid-cols-2">
              {{-- <li>
                <input type="radio" id="yes" name="hosting" value="yes" class="hidden peer" required="">
                <label for="yes" class="inline-flex items-center justify-center w-full px-2 py-3 text-(--color-zinc-600) bg-white border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-green-400) peer-checked:text-(--color-green-500) hover:text-(--color-zinc-600) hover:bg-(--color-zinc-100)">
                  <div class="flex items-center gap-x-1">
                    <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z"></path></svg>
                    <div class="text-sm">پیشنهاد میشود</div>
                  </div>
                </label>
              </li>
              <li>
                <input type="radio" id="no" name="hosting" value="no" class="hidden peer" required="">
                <label for="no" class="inline-flex items-center justify-center w-full px-2 py-3 text-(--color-zinc-600) bg-white border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-red-400) peer-checked:text-(--color-red-500) hover:text-(--color-zinc-600) hover:bg-(--color-zinc-100)">
                  <div class="flex items-center gap-x-1">
                    <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M239.82,157l-12-96A24,24,0,0,0,204,40H32A16,16,0,0,0,16,56v88a16,16,0,0,0,16,16H75.06l37.78,75.58A8,8,0,0,0,120,240a40,40,0,0,0,40-40V184h56a24,24,0,0,0,23.82-27ZM72,144H32V56H72Zm150,21.29a7.88,7.88,0,0,1-6,2.71H152a8,8,0,0,0-8,8v24a24,24,0,0,1-19.29,23.54L88,150.11V56H204a8,8,0,0,1,7.94,7l12,96A7.87,7.87,0,0,1,222,165.29Z"></path></svg>
                    <div class="text-sm">پیشنهاد نمیشود</div>
                  </div>
                </label>
              </li> --}}
            </ul>
            <form action="{{ route('proComment.store' , [$product]) }}" method="POST">
              @csrf
              <textarea  placeholder="متن دیدگاه" name="comment" cols="30" rows="7" class="rounded-2xl rounded-tr-sm text-sm text-(--color-zinc-600) w-full bg-white border-1 border-(--color-zinc-200) px-5 py-3.5 placeholder:text-(--color-zinc-400) placeholder:text-xs focus:outline-1 focus:outline-zinc-300"></textarea>
              <button  class="hidden lg:block mx-auto cursor-pointer w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 transition text-gray-100 rounded-lg">
                ارسال دیدگاه
              </button>

            </form>
          </div>
          <div class="lg:w-9/12 divide-y-2 divide-(--color-zinc-300)">
            <div class="px-2 pt-5">
              <div class="text-lg text-(--color-zinc-700)">
                خوب بود ارزش خرید داره
              </div>
              <div class="mt-2 flex gap-x-4 items-center border-b-1 border-(--color-zinc-200) pb-3">
                <div class="text-xs text-(--color-zinc-600)">
                  11 بهمن 1402
                </div>
                <div class="text-xs text-(--color-zinc-600)">
                 امیر محمد سزاوار
                </div>
                <div class="text-xs text-zinc-50 bg-(--color-green-400) rounded-full px-2 py-1">
                  خریدار
                </div>
              </div>
              {{-- <div class="flex items-center gap-x-1 pt-3">
                <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z"></path></svg>
                <div class="text-sm text-(--color-green-500)">پیشنهاد میشود</div>
              </div> --}}
              <div class="mt-4 text-(--color-zinc-600) text-sm">
                واقعا لپ تاپ عالی از هر نظر نسبت به قیمتش
              </div>
              <div class="flex justify-end items-center gap-x-5 mt-3">
                <div class="text-sm text-(--color-zinc-400)">
                  آیا این دیدگاه برایتان مفید بود؟
                </div>
                <ul class="grid my-3 gap-5 grid-cols-2">
                  <li>
                    <input type="radio" id="selamm" name="what1" value="selamm" class="hidden peer" required="">
                    <label for="selamm" class="inline-flex p-2 border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-green-400) hover:bg-(--color-zinc-100)">
                      <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z"></path></svg>
                    </label>
                  </li>
                  <li>
                    <input type="radio" id="isbad12" name="what1" value="isbad12" class="hidden peer" required="">
                    <label for="isbad12" class="inline-flex p-2 border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-red-400) hover:bg-(--color-zinc-100)">
                      <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M239.82,157l-12-96A24,24,0,0,0,204,40H32A16,16,0,0,0,16,56v88a16,16,0,0,0,16,16H75.06l37.78,75.58A8,8,0,0,0,120,240a40,40,0,0,0,40-40V184h56a24,24,0,0,0,23.82-27ZM72,144H32V56H72Zm150,21.29a7.88,7.88,0,0,1-6,2.71H152a8,8,0,0,0-8,8v24a24,24,0,0,1-19.29,23.54L88,150.11V56H204a8,8,0,0,1,7.94,7l12,96A7.87,7.87,0,0,1,222,165.29Z"></path></svg>
                    </label>
                  </li>
                </ul>
              </div>
            </div>
            <div class="px-2 pt-5">
              <div class="text-lg text-(--color-zinc-700)">
                تاچ پدش خراب بود، اجازه ی مرجوعی هم ندادن
              </div>
              <div class="mt-2 flex gap-x-4 items-center border-b-1 border-(--color-zinc-200) pb-3">
                <div class="text-xs text-(--color-zinc-600)">
                  10 بهمن 1402
                </div>
                <div class="text-xs text-(--color-zinc-600)">
                 امیر محمد سزاوار
                </div>
                <div class="text-xs text-zinc-50 bg-(--color-green-400) rounded-full px-2 py-1">
                  خریدار
                </div>
              </div>
              {{-- <div class="flex items-center gap-x-1 pt-3">
                <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M239.82,157l-12-96A24,24,0,0,0,204,40H32A16,16,0,0,0,16,56v88a16,16,0,0,0,16,16H75.06l37.78,75.58A8,8,0,0,0,120,240a40,40,0,0,0,40-40V184h56a24,24,0,0,0,23.82-27ZM72,144H32V56H72Zm150,21.29a7.88,7.88,0,0,1-6,2.71H152a8,8,0,0,0-8,8v24a24,24,0,0,1-19.29,23.54L88,150.11V56H204a8,8,0,0,1,7.94,7l12,96A7.87,7.87,0,0,1,222,165.29Z"></path></svg>
                <div class="text-sm text-(--color-red-500)">پیشنهاد نمیشود</div>
              </div> --}}
              <div class="mt-4 text-(--color-zinc-600) text-sm">
                واقعا لپ تاپ عالی از هر نظر نسبت به قیمتش
              </div>
              <div class="flex justify-end items-center gap-x-5 mt-3">
                <div class="text-sm text-(--color-zinc-400)">
                  آیا این دیدگاه برایتان مفید بود؟
                </div>
                <ul class="grid my-3 gap-5 grid-cols-2">
                  <li>
                    <input type="radio" id="selamm2" name="what2" value="selamm2" class="hidden peer" required="">
                    <label for="selamm2" class="inline-flex p-2 border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-green-400) hover:bg-(--color-zinc-100)">
                      <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z"></path></svg>
                    </label>
                  </li>
                  <li>
                    <input type="radio" id="isbad2" name="what2" value="isbad2" class="hidden peer" required="">
                    <label for="isbad2" class="inline-flex p-2 border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-red-400) hover:bg-(--color-zinc-100)">
                      <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M239.82,157l-12-96A24,24,0,0,0,204,40H32A16,16,0,0,0,16,56v88a16,16,0,0,0,16,16H75.06l37.78,75.58A8,8,0,0,0,120,240a40,40,0,0,0,40-40V184h56a24,24,0,0,0,23.82-27ZM72,144H32V56H72Zm150,21.29a7.88,7.88,0,0,1-6,2.71H152a8,8,0,0,0-8,8v24a24,24,0,0,1-19.29,23.54L88,150.11V56H204a8,8,0,0,1,7.94,7l12,96A7.87,7.87,0,0,1,222,165.29Z"></path></svg>
                    </label>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
      {{-- <section class="p-4 scroll-mt-36" id="comments2">
        <p class="text-(--color-zinc-800) md:text-lg mb-1 mt-4">
          پرسش و پاسخ
        </p>
        <div class="lg:flex gap-5">
          <div class="lg:w-3/12 py-5">
            <div class="mt-4 mb-2 text-sm text-(--color-zinc-700)">
              اگر سوالی دارید بپرسید
            </div>
            <textarea placeholder="متن سوال" name="mailTicket" cols="30" rows="7" class="rounded-2xl rounded-tr-sm text-sm text-(--color-zinc-600) w-full bg-white border-1 border-(--color-zinc-200) px-5 py-3.5 placeholder:text-(--color-zinc-400) placeholder:text-xs focus:outline-1 focus:outline-zinc-300"></textarea>
            <button class="hidden lg:block mx-auto cursor-pointer w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 transition text-gray-100 rounded-lg">
              ارسال دیدگاه
            </button>
          </div>
          <div class="lg:w-9/12 divide-y-2 divide-(--color-zinc-300)">
            <div class="px-2 pt-5">
              <div class="text-lg text-(--color-zinc-700)">
                خوب بود ارزش خرید داره
              </div>
              <div class="mt-2 flex gap-x-4 items-center border-b-1 border-(--color-zinc-200) pb-3">
                <div class="text-xs text-(--color-zinc-600)">
                  11 بهمن 1402
                </div>
                <div class="text-xs text-(--color-zinc-600)">
                 امیر محمد سزاوار
                </div>
              </div>
              <div class="mt-4 text-(--color-zinc-600) text-sm">
                آیا ویندوز به صورت پیش فرض روش نصبه یا باید خودمون نصب کنیم؟
              </div>
              <div class="flex justify-end items-center gap-x-5 mt-3">
                <div class="text-sm text-(--color-zinc-400)">
                  آیا این سوال برایتان مفید بود؟
                </div>
                <ul class="grid my-3 gap-5 grid-cols-2">
                  <li>
                    <input type="radio" id="isgood" name="what" value="isgood" class="hidden peer" required="">
                    <label for="isgood" class="inline-flex p-2 border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-green-400) hover:bg-(--color-zinc-100)">
                      <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M234,80.12A24,24,0,0,0,216,72H160V56a40,40,0,0,0-40-40,8,8,0,0,0-7.16,4.42L75.06,96H32a16,16,0,0,0-16,16v88a16,16,0,0,0,16,16H204a24,24,0,0,0,23.82-21l12-96A24,24,0,0,0,234,80.12ZM32,112H72v88H32ZM223.94,97l-12,96a8,8,0,0,1-7.94,7H88V105.89l36.71-73.43A24,24,0,0,1,144,56V80a8,8,0,0,0,8,8h64a8,8,0,0,1,7.94,9Z"></path></svg>
                    </label>
                  </li>
                  <li>
                    <input type="radio" id="isbad" name="what" value="isbad" class="hidden peer" required="">
                    <label for="isbad" class="inline-flex p-2 border-1 border-(--color-zinc-200) rounded-lg cursor-pointer peer-checked:border-(--color-red-400) hover:bg-(--color-zinc-100)">
                      <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="" viewBox="0 0 256 256"><path d="M239.82,157l-12-96A24,24,0,0,0,204,40H32A16,16,0,0,0,16,56v88a16,16,0,0,0,16,16H75.06l37.78,75.58A8,8,0,0,0,120,240a40,40,0,0,0,40-40V184h56a24,24,0,0,0,23.82-27ZM72,144H32V56H72Zm150,21.29a7.88,7.88,0,0,1-6,2.71H152a8,8,0,0,0-8,8v24a24,24,0,0,1-19.29,23.54L88,150.11V56H204a8,8,0,0,1,7.94,7l12,96A7.87,7.87,0,0,1,222,165.29Z"></path></svg>
                    </label>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section> --}}
      <!-- sldier products -->
      
@if(isset($relatedProducts) && count($relatedProducts) > 0)
<section class="mt-16 mb-8">
    <!-- هدر بخش محصولات مرتبط -->
    <div class="w-full flex justify-between items-center mb-6 px-2">
        <span class="text-sm md:text-base font-yekanBakhBold text-(--color-zinc-700)">محصولات مرتبط</span>
        <div class="flex-grow h-[1px] bg-gradient-to-r from-transparent via-(--color-zinc-300) to-transparent mx-4"></div>
        <a href="" class="text-sm text-(--color-zinc-600) hover:text-(--color-primary-500) flex items-center gap-x-1 transition-all duration-300 group whitespace-nowrap">
            مشاهده همه
            <svg class="fill-current group-hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition-all duration-300 size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                <path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
            </svg>        
        </a>
    </div>
    
    <!-- اسلایدر محصولات -->
    <div class="relative">
        <!-- کانتینر اسکرول محصولات -->
        <div id="relatedProductsContainer" class="overflow-x-auto scroll-smooth pb-2 [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500) [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-(--color-zinc-100)">
            <div class="flex flex-row gap-4 px-2">
                @foreach($relatedProducts as $item)
                <div class="flex-none w-[160px] md:w-[220px] bg-white border-2 border-(--color-zinc-200) rounded-2xl p-3 transition-all duration-300 hover:border-(--color-primary-500) hover:shadow-lg hover:shadow-primary-500/20 group/product">
                    <a href="{{ route('product.show', $item->id) }}" class="block">
                        @php
                            $itemMainImage = $item->medias->where('is_main', 1)->first();
                        @endphp
                        
                        <div class="flex justify-center mb-3 overflow-hidden rounded-xl">
                            @if($itemMainImage)
                                <img src="{{ asset('storage/'.$itemMainImage->path) }}" alt="{{ $item->title }}" class="rounded-xl w-[130px] h-[130px] md:w-[180px] md:h-[180px] object-cover transition-all duration-500 group-hover/product:scale-110 group-hover/product:rotate-1">
                            @else
                                <img src="{{ asset('img/products/default.jpg') }}" alt="{{ $item->title }}" class="rounded-xl w-[130px] h-[130px] md:w-[180px] md:h-[180px] object-cover transition-all duration-500 group-hover/product:scale-110">
                            @endif
                        </div>
                        
                        <h3 class="mb-2 text-xs md:text-sm line-clamp-2 h-10 md:h-12 text-(--color-zinc-700) group-hover/product:text-(--color-primary-600) transition-colors duration-300 font-yekanBakhRegular">
                            {{ $item->title }}
                        </h3>
                        
                        <div class="flex flex-row justify-between items-center mb-3">
                            <!-- رنگ‌ها -->
                            <div class="flex gap-1">
                                @php
                                    $colors = $item->attributes->where('key', 'رنگ');
                                @endphp
                                
                                @forelse($colors as $color)
                                    <div class="w-3 h-3 md:w-4 md:h-4 rounded-full border-1 border-(--color-zinc-300) transition-transform duration-300 group-hover/product:scale-110 group-hover/product:border-(--color-primary-400)" style="background-color: {{ $color->value }}; {{ $color->value === '#ffffff' ? 'border: 1px solid #e5e7eb;' : '' }}" title="{{ $color->value }}"></div>
                                @empty
                                    <span class="text-[10px] text-(--color-zinc-400)">بدون رنگ</span>
                                @endforelse
                            </div>
                            
                            <!-- امتیاز -->
                            <div class="flex items-center gap-0.5">
                                <span class="text-[10px] text-(--color-zinc-500) group-hover/product:text-(--color-primary-500) transition-colors duration-300">({{ $item->comments_count ?? 0 }})</span>
                                <span class="text-[10px] md:text-xs text-(--color-zinc-600) group-hover/product:text-(--color-primary-600) transition-colors duration-300">{{ number_format($item->rating ?? 4.4, 1) }}</span>
                                <svg class="fill-amber-400 size-3 md:size-3.5 group-hover/product:fill-(--color-primary-500) transition-colors duration-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                                    <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- قیمت -->
                        <div class="border-t-1 border-dashed border-(--color-zinc-200) pt-2 flex justify-end items-center group-hover/product:border-(--color-primary-200) transition-colors duration-300">
                            @php
                                $finalPrice = (int)$item->price;
                                if(isset($item->discount) && $item->discount > 0) {
                                    $finalPrice = $item->price - ($item->price * $item->discount / 100);
                                }
                            @endphp
                            
                            @if(isset($item->discount) && $item->discount > 0)
                                <div class="flex flex-col items-end">
                                    <span class="text-[10px] line-through text-(--color-zinc-400) group-hover/product:text-(--color-zinc-500) transition-colors duration-300">{{ number_format($item->price) }}</span>
                                    <span class="flex items-center gap-1 text-sm md:text-base font-yekanBakhBold text-(--color-green-600) group-hover/product:text-(--color-primary-600) transition-colors duration-300">
                                        {{ number_format($finalPrice) }}
                                        <span class="text-[8px] md:text-[10px] font-yekanBakhRegular text-(--color-zinc-500) group-hover/product:text-(--color-primary-500) transition-colors duration-300">تومان</span>
                                    </span>
                                </div>
                            @else
                                <span class="flex items-center gap-1 text-sm md:text-base font-yekanBakhBold text-(--color-zinc-700) group-hover/product:text-(--color-primary-600) transition-colors duration-300">
                                    {{ number_format($finalPrice) }}
                                    <span class="text-[8px] md:text-[10px] font-yekanBakhRegular text-(--color-zinc-500) group-hover/product:text-(--color-primary-500) transition-colors duration-300">تومان</span>
                                </span>
                            @endif
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
    </div>
     <div id="authenticationDiv"
        class="z-999 w-full h-dvh fixed top-0 left-0 flex justify-center items-center invisible opacity-0 max-md:px-5 transition-all duration-300 z-5">
        <div class="size-full bg-black/50 absolute backdrop-blur-[5px]" onclick="closeLoginForm()"></div>
        <div class="max-h-120 overflow-auto relative p-4 sm:p-10 w-full md:w-3/4 xl:w-1/2 bg-[#1B1C1E] rounded-2xl"
            style="scrollbar-width: none">
            <button
                class="absolute z-1 top-1 left-1 size-6 flex flex-col justify-center items-center cursor-pointer bg-white rounded-full "
                onclick="closeLoginForm()">
                <span class=" w-2/3 h-[2.5px] rounded-full bg-slate-500 rotate-45
              translate-y-1/2"></span>
                <span class="w-2/3 h-[2.5px] rounded-full bg-slate-500 -rotate-45 -translate-y-1/2"></span>
            </button>
            <h3 class="text-center text-sm font-bold text-gray-400">ابتدا وارد شوید</h3>
            <form action="{{ route('user.checkUserPopup') }}" class="flex flex-col items-center my-6 gap-3 w-full"
                method="post" id="loginForm">
                @csrf
                <input type="number"
                    class="placeholder-gray-400 focus:border-1 focus:border-[#d5a743] p-2 md:p-[9px] mb-1 rounded-[7px] border-1 border-[#DBDFE9] focus:outline-none w-full"
                    name="phoneNumber" id="phoneNumber" placeholder="شماره تلفن" required>
                <div class="w-full" id="login">
                    <div class="w-full flex flex-row items-center gap-3">
                        <input type="number"
                            class="w-8/12 p-2 placeholder-gray-400 focus:border-[#d5a743] md:p-[9px] rounded-[7px] border-1 border-[#DBDFE9] outline-none"
                            name="code" placeholder="کد" required id="code">
                        <button type="button"
                            class="w-4/12 text-xs lg:text-base h-full p-2 md:p-[9px] rounded-[7px] bg-[#d5a743] text-white cursor-pointer"
                            onclick="sendCode()" id="countDown">ارسال کد
                        </button>
                    </div>
                </div>
                <div class="w-full flex flex-row items-center justify-between" id="loginWay">
                    <a href="{{ route('user.forgetPassword') }}"
                        class="text-[#d5a743] inline-block max-md:my-1 my-4 max-md:text-sm">فراموشی رمز عبور</a>
                    <span class="text-[#d5a743] inline-block max-md:my-1 my-4 max-md:text-sm cursor-pointer"
                        onclick="loginWithPassKey(this)">ورود با رمز عبور</span>
                </div>
                <button 
                    class="focus:bg-[#d5a743] hover:bg-[#d5a743] transition-all duration-400 text-center w-full bg-[#d5a743] p-2 md:p-3 rounded-[10px] text-white cursor-pointer">
                    ورود
                </button>
                <div class="w-full text-center">
                    <span class="text-[#4B5675] mt-1 md:mt-5 max-md:text-sm">
                        هنوز عضو نشدی؟
                        <a href="{{ route('user.signup') }}" class="text-[#d5a743] mr-2">ثبت نام!</a>
                    </span>
                </div>
            </form>
        </div>
    </div>


<script>
    let flag = "{{ Auth::check() }}";
    let userId = "{{ Auth::id() }}";
    let product_id = "{{ $product->id ?? '' }}";
    let link = "{{ url('/') }}/";


    function changeMainImage(thumb) {
        let mainImg = document.getElementById('mainProductImage');
        if (!mainImg) return;

        // تغییر عکس اصلی
        mainImg.src = thumb.src;

        // حذف حالت فعال از همه عکس‌های گالری
        let thumbs = document.querySelectorAll('.gallery-thumb');
        thumbs.forEach(function(t) {
            t.classList.remove('border-(--color-primary-400)', 'opacity-100');
            t.classList.add('border-(--color-zinc-200)', 'opacity-70');
        });

        // اضافه کردن حالت فعال به عکس کلیک شده
        thumb.classList.remove('border-(--color-zinc-200)', 'opacity-70');
        thumb.classList.add('border-(--color-primary-400)', 'opacity-100');
    }


    function cartHeader() {
        let cart = JSON.parse(localStorage.getItem("cart") || "[]")

        let cartCountHeader = document.getElementById('cartCountHeader')
        let cartCountHeaderBox = document.getElementById('cartCountHeaderBox')
        let cartItemsBox = document.getElementById('cartItemsBox')
        let cartTotalPrice = document.getElementById('cartTotalPrice')
        let cartEmpty = document.getElementById('cartEmpty')
        let cartFooter = document.getElementById('cartFooter')
        if (!cartItemsBox) return

        let totalCount = 0
        let totalPrice = 0
        for (let i = 0; i < cart.length; i++) {
            totalCount += cart[i].quantity
            totalPrice += cart[i].price * cart[i].quantity
        }

        if (totalCount > 0) {
            cartCountHeader.classList.remove('hidden')
            cartCountHeader.classList.add('flex')
            cartCountHeader.querySelector('span').innerText = totalCount
        } else {
            cartCountHeader.classList.add('hidden')
            cartCountHeader.classList.remove('flex')
        }

        cartCountHeaderBox.innerText = totalCount

        if (cart.length === 0) {
            cartItemsBox.innerHTML = ""
            cartEmpty.classList.remove('hidden')
            cartEmpty.classList.add('flex')
            cartFooter.classList.add('hidden')
            return
        }

        cartEmpty.classList.add('hidden')
        cartEmpty.classList.remove('flex')
        cartFooter.classList.remove('hidden')

        let html = "";
        for (let i = 0; i < cart.length; i++) {
            let item = cart[i];
            let img = item.image ? item.image : "{{ asset('storage/img/logo/Screenshot 2025-12-16 063243.png') }}";

            html += `
                <li class="border-b border-zinc-100 flex items-center p-2 gap-3">
                    <a href="${link}products/show/${item.id}" class="shrink-0">
                        <img src="${img}" alt="${item.title}" class="w-16 h-16 object-cover rounded-lg">
                    </a>
                    <div class="flex-1 min-w-0 flex flex-col gap-2">
                        <a href="${link}products/show/${item.id}" class="text-sm text-zinc-700 truncate">${item.title}</a>
                        <div class="flex items-center justify-between gap-2">
                            <div class="text-xs text-zinc-600">${Number(item.price).toLocaleString('fa-IR')} تومان</div>
                            <div class="flex h-8 items-center rounded-lg border border-gray-200 px-1">
                                <button type="button" onclick="changeCartCount(${item.id}, '+')" class="p-1 cursor-pointer">
                                    <svg class="fill-green-500" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H134v82a6,6,0,0,1-12,0V134H40a6,6,0,0,1,0-12h82V40a6,6,0,0,1,12,0v82h82A6,6,0,0,1,222,128Z"></path></svg>
                                </button>
                                <span class="text-sm text-zinc-700 w-6 text-center">${item.quantity}</span>
                                <button type="button" onclick="changeCartCount(${item.id}, '-')" class="p-1 cursor-pointer">
                                    <svg class="fill-red-500" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128Z"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </li>
            `
        }
        cartItemsBox.innerHTML = html;
        cartTotalPrice.innerText = Number(totalPrice).toLocaleString('fa-IR');
    }
   let cartBoxOpen = false;

function toggleCartBox(event) {
    if (event) event.preventDefault();

    let cartBox = document.getElementById('cartBox');

    if (!cartBox) return;

    if (cartBox.classList.contains('invisible') ||
        cartBox.classList.contains('opacity-0')) {

        cartBox.classList.remove('invisible', 'opacity-0');
        cartBox.classList.add('opacity-100');

    } else {

        cartBox.classList.add('invisible', 'opacity-0');
        cartBox.classList.remove('opacity-100');

    }
}

    function changeCartCount(proId, state) {
        let cart = JSON.parse(localStorage.getItem("cart") || "[]")

        let foundIndex = -1
        for (let i = 0; i < cart.length; i++) {
            if (cart[i].id == proId) { foundIndex = i; break; }
        }
        if (foundIndex === -1) return

        if (state === '+') cart[foundIndex].quantity++
        if (state === '-') cart[foundIndex].quantity--

        if (cart[foundIndex].quantity <= 0) {
            cart.splice(foundIndex, 1)
        }

        localStorage.setItem("cart", JSON.stringify(cart))

        cartHeader()

        if (product_id == proId) {
            updateProductButton();
        }
    }

    function updateProductButton() {
    let cart = JSON.parse(localStorage.getItem("cart") || "[]")

    let item = null
    for (let i = 0; i < cart.length; i++) {
        if (cart[i].id == product_id) { item = cart[i]; break; }
    }


    let box = document.getElementById('productBuyBox')
    if (box) {
        if (!item || item.quantity <= 0) {
            box.innerHTML = `
                <button onclick='addToCart(this , "${product_id}")' class="hidden lg:block mx-auto cursor-pointer w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 transition text-white rounded-lg">
                    افزودن به سبد خرید
                </button>
            `;
        } else {
            box.innerHTML = `
                <div class="w-full h-12 flex items-center justify-center gap-2 bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) font-bold text-[11px] lg:text-sm rounded-xl">
                    <div onclick="setCount(this, '+', ${product_id})">
                        <svg class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </div>
                    <input type="number" disabled value="${item.quantity}" class="w-[50px] md:w-full text-white text-center leading-none bg-transparent border-0 p-0 outline-none opacity-100">
                    <div onclick="setCount(this, '-', ${product_id})">
                        <svg class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </div>
                </div>
            `
        }
    }


    let boxMobile = document.getElementById('productBuyBoxMobile')
    if (boxMobile) {
        if (!item || item.quantity <= 0) {
            boxMobile.innerHTML = `
                <button onclick='addToCart(this , "${product_id}")' class="w-full px-2 py-3 text-sm bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 transition text-white rounded-lg">
                    افزودن به سبد خرید
                </button>
            `
        } else {
            boxMobile.innerHTML = `
                <div class="w-full h-12 flex items-center justify-center gap-2 bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) font-bold text-[11px] rounded-xl">
                    <div onclick="setCount(this, '+', ${product_id})" class="cursor-pointer">
                        <svg class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </div>
                    <input type="number" disabled value="${item.quantity}" class="w-[40px] text-white text-center leading-none bg-transparent border-0 p-0 outline-none opacity-100">
                    <div onclick="setCount(this, '-', ${product_id})" class="cursor-pointer">
                        <svg class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                    </div>
                </div>
            `
        }
    }
}

 

    function addToCart(el, proId) {
        el.removeAttribute('onclick')
        let cart = JSON.parse(localStorage.getItem("cart") ?? "[]")
        let existingCart = cart.find(function(item){ return item.id == proId })
        let inputValue

        if (existingCart) {
            existingCart.quantity++
            inputValue = existingCart.quantity
        } else {
          cart.push({
              id: proId,
              quantity: 1,
              price: {{ $finalPrice }},
              primary_price: {{ $originalPrice }},
              title: @json($product->title),
              image: "{{ isset($mainImage) ? asset('storage/'.$mainImage->path) : asset('img/products/default.jpg') }}"
          })
          inputValue = 1
        }

        localStorage.setItem("cart", JSON.stringify(cart))

        el.parentElement.innerHTML = `
        <div class="w-full h-12 flex items-center justify-center gap-2 bg-brand text-[#04140a] bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) font-bold text-[11px] lg:text-sm rounded-xl hover:bg-[#00e67b] hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
            <div onclick="setCount(this, '+', ${proId})">
                <svg id="increase" class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"   stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>

            <input id="value" type="number" disabled min="1" value="${inputValue}" class="w-[50px] md:w-full text-white text-center leading-none bg-transparent border-0 p-0 outline-none opacity-100">

            <div onclick="setCount(this, '-', ${proId})">
                <svg id="decreas" class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"   stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
        </div>`

   
        cartHeader()
    }


    function setCount(el, state, proId) {
        let button = el.parentElement.parentElement
        let input = button.querySelector('input')

        el.innerHTML = `
            <div class="w-5 h-5 border-2 border-white border-t-(--primary-color) rounded-full animate-spin"></div>
        `

        let cartString = localStorage.getItem("cart") ?? "[]"
        let cart = JSON.parse(cartString)
        let item = cart.find(function(item){
            return item.id == proId
        })
        if (!item) return

        if (state == "+") {
            item.quantity++
            input.value = item.quantity
        }
        if (state == "-") {
            item.quantity--
            input.value = item.quantity
        }

        if (item.quantity == 0) {
            cart = cart.filter(function(item) {
                return item.id !== proId
            })
            localStorage.setItem("cart", JSON.stringify(cart))

            el.parentElement.parentElement.innerHTML = `
            <button type="button" onclick="addToCart(this , ${proId})" class=" w-full h-12 flex items-center justify-center gap-2 bg-brand text-white bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-600) hover:opacity-80 font-bold text-[11px] lg:text-sm rounded-xl hover:bg-[#00e67b] hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                افزودن به سبد خرید
            </button>
            `

            cartHeader();

            return
        }
        localStorage.setItem("cart", JSON.stringify(cart))

        if (state == "+") {
            el.innerHTML = `
                <svg id="increase" class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white"  stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            `
        } else {
            el.innerHTML = `
                <svg id="decreas" class="w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"   stroke="white"  stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            `
        }

        cartHeader();
    }

    document.addEventListener('DOMContentLoaded', function() {
        cartHeader();
        updateProductButton();
    });

</script>
@endsection