@extends('document')
@section('title', "فروشگاه نوترینو")
@section('content')
<div class="relative z-1 top-23 md:top-50">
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
      <div class="slides">
        @if($sliders)
        @foreach ($sliders as $slider)
          <a href="#" class="slide object-cover w-full h-35 mx-auto md:h-[320px]">
            <img src="{{ asset('storage/'.$slider->slider_img) }}" class="w-full h-full object-cover" alt="">
          </a>
        @endforeach
        @endif
      </div>
      <button class="prev"></button>
      <button class="next"></button>
    </div>
  </section>
  <!-- category -->
  {{-- <section class="w-[93%] md:w-[95%] grid grid-cols-3 md:flex flex-wrap justify-center mx-auto gap-4 md:gap-8 mt-20">
      @if($categories)
      @foreach ($categories as $category)
      @if($category->parent_id == 0)
      @if($category->id != 1)
      @if(isset($category->image))
      <a href="" class="category flex flex-col flex justify-center items-center">
        <div class="category_it border-2 border-(--color-zinc-300) rounded-xl hover:border-(--color-primary-500) flex justify-center items-center h-[90px] md:h-[128px] w-[90px] md:w-[128px]">
          <img class="w-13 md:w-20 rounded-xl" src="{{ asset('storage/'.$category->image) }}" alt="">
        </div>
        <span class="md:p-2 text-xs md:text-base">{{ $category->title }}</span>
      </a>
      @endif
      @endif
      @endif
      @endforeach
      @endif
  </section> --}}
 @php
    $categoryCount = ceil(count($categories) / 8);
    $x = 1;
    $y = 1;
@endphp
<section class="w-[93%] md:w-[95%] mx-auto mt-20">
  <div class="w-[93%] md:w-[95%] flex justify-between items-center mx-auto">
      <span class="w-48 min-w-fit text-xs md:text-sm md:font-yekanBakhBold text-(--color-zinc-600)">دسته بندی های ویژه</span>
      <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
      <div class="w-32 min-w-fit text-left">
        <a href="{{ route('search') }}" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
          مشاهده همه
          <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
            <path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
          </svg>
        </a>
      </div>
    </div>
    <div class="overflow-x-auto flex flex-row items-center mx-auto px-[16px] py-[32px]
        [&::-webkit-scrollbar]:w-0
        [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
        [&::-webkit-scrollbar-thumb]:rounded-full">
        <div class="flex flex-row items-start gap-5">
            @for ($i = 1; $i <= $categoryCount; $i++)
                <a href="{{ route('search') }}" class="flex flex-row items-start gap-5 {{ $i > 1 ? 'mr-5' : '' }}">
                    @for ($j = ($i - 1) * 8; $j < $i * 8 && $j < count($categories); $j++)
                        
                        @if ($x == 1)
                            <div class="w-55 h-50 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="w-1/2">
                            </div>
                            @php $x = 2; @endphp
                        
                        @elseif ($x == 2)
                            @if ($y == 1)
                                <div class="flex flex-col gap-5">
                                    <div class="w-55 h-23 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                        <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="h-3/4">
                                    </div>
                                @php $y = 2; @endphp
                            @elseif ($y == 2)
                                    <div class="w-55 h-23 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                        <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="h-3/4">
                                    </div>
                                </div>
                                @php 
                                    $x = 3;
                                    $y = 1;
                                @endphp
                            @endif
                        
                        @elseif ($x == 3)
                            <div class="w-55 h-50 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="w-1/2">
                            </div>
                            @php $x = 4; @endphp
                        
                        @elseif ($x == 4)
                            @if ($y == 1)
                                <div class="flex flex-row gap-3">
                                    <div class="flex flex-col gap-3">
                                        <div class="w-25 h-23 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                            <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="w-1/2">
                                        </div>
                                @php $y = 2; @endphp
                            @elseif ($y == 2)
                                        <div class="w-25 h-23 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                            <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="w-1/2">
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-3">
                                @php $y = 3; @endphp
                            @elseif ($y == 3)
                                        <div class="w-25 h-23 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                            <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="w-1/2">
                                        </div>
                                @php $y = 4; @endphp
                            @elseif ($y == 4)
                                        <div class="w-25 h-23 bg-(--color-zinc-100) hover:bg-(--color-primary-500) transition-all rounded-3xl flex items-center justify-center">
                                            <img src="{{ asset('storage/'.$categories[$j]->image) ? asset('storage/'.$categories[$j]->image) : asset('assets/img/user.png') }}" alt="کتگوری" class="w-1/2">
                                        </div>
                                    </div>
                                </div>
                                @php 
                                    $x = 1;
                                    $y = 1;
                                @endphp
                            @endif
                        @endif
                        
                    @endfor
                </div>
                @php
                    $x = 1;
                    $y = 1;
                @endphp
            @endfor
        </div>
    </div>
</section>
             <section class="relative w-full bg-(--color-primary-500) h-[860px] lg:h-[550px] flex justify-between items-center mx-auto mt-25">
        <div class="absolute top-0 w-full">
          <div class="w-full">
            <svg class="h-12 md:h-15 sm:h-11 w-full fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
              <path class="elementor-shape-fill" d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z"></path>
            </svg>
          </div>
          <div class="absolute top-8 md:top-12 lg:top-12.5 right-auto left-auto w-full flex justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-45 md:60" width="231" height="75" viewBox="0 0 231 75" fill="none">
              <path clip-rule="evenodd" d="M0 0C31.5006 0.949537 50.52 17.872 56.1955 26.4544L55.986 25.8011L82.4924 58.631C99.3032 79.4521 131.038 79.4521 147.849 58.6309L174.356 25.8011L174.146 26.4544C179.822 17.872 198.844 0.949537 230.349 0H0Z" fill="#FCFCFC" fill-rule="" style="fill:rgb(255, 255, 255);"></path>
            </svg>
            <div class="absolute top-5 w-8 md:w-10 h-8 md:h-10 border-2 md:border-3 border-(--color-zinc-400) rounded-full flex justify-center items-center">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="w-3 fill-(--color-zinc-400)">
                <path d="M174.6 472.6c4.5 4.7 10.8 7.4 17.4 7.4s12.8-2.7 17.4-7.4l168-176c9.2-9.6 8.8-24.8-.8-33.9s-24.8-8.8-33.9 .8L216 396.1 216 56c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 340.1L41.4 263.4c-9.2-9.6-24.3-9.9-33.9-.8s-9.9 24.3-.8 33.9l168 176z"/>
              </svg>
            </div>
          </div>
        </div>
        <div class="overflow-hidden w-[93%] md:w-[95%] flex flex-col lg:flex-row items-center justify-between mx-auto mt-20 md:px-10">
          <div class="relative w-[90%] sm:w-full lg:w-3/12">
            <div class="relative w-full lg:w-66 h-70 md:h-80 lg:h-94 bg-white rounded-3xl">
              <!-- button-right -->
              <div class="absolute top-[45%] -right-24 lg:-right-[37%] rotate-90">
                <svg xmlns="http://www.w3.org/2000/svg" width="231" height="75" viewBox="0 0 231 75" fill="none" class="h-10">
                  <path clip-rule="evenodd" d="M0 0C31.5006 0.949537 50.52 17.872 56.1955 26.4544L55.986 25.8011L82.4924 58.631C99.3032 79.4521 131.038 79.4521 147.849 58.6309L174.356 25.8011L174.146 26.4544C179.822 17.872 198.844 0.949537 230.349 0H0Z" fill="#FCFCFC" fill-rule="" style="fill:var(--color-primary-500);"></path>
                </svg>
                <button class="absolute top-1 right-[43%] w-8 h-8 flex items-center justify-center rounded-full bg-(--color-zinc-600) border-2 border-white text-white hover:opacity-85 cursor-pointer -rotate-90"><</button>
              </div>
              <!-- button-left -->
              <div class="absolute top-[45%] -left-24 lg:-left-[37%] -rotate-90">
                <svg xmlns="http://www.w3.org/2000/svg" width="231" height="75" viewBox="0 0 231 75" fill="none" class=" h-10">
                  <path clip-rule="evenodd" d="M0 0C31.5006 0.949537 50.52 17.872 56.1955 26.4544L55.986 25.8011L82.4924 58.631C99.3032 79.4521 131.038 79.4521 147.849 58.6309L174.356 25.8011L174.146 26.4544C179.822 17.872 198.844 0.949537 230.349 0H0Z" fill="#FCFCFC" fill-rule="" style="fill:var(--color-primary-500);"></path>
                </svg>
                <button class="absolute top-1 right-[43%] w-8 h-8 flex items-center justify-center rounded-full bg-(--color-zinc-600) border-2 border-white text-white hover:opacity-85 cursor-pointer rotate-90">></button>
              </div>

              <div class="w-full h-[45%] flex flex-col items-center justify-center">
                <div class="w-15 md:w-20 rounded-full bg-white flex items-center justify-center">
                  @if(count($medias) > 0)
                  <img src="{{ asset('storage/'.$medias[0]->path) }}" alt="logo" class="max-w-15 md:max-w-20">
                  @endif
                </div>
                <span class="text-xl md:text-2xl">لپتاپ</span>
              </div>
              <div class="w-full h-[10%] flex items-center justify-center text-xs md:text-sm text-(--color-zinc-600)">tap A9 9`inch</div>
              <div class="w-full h-[45%] flex flex-col items-center justify-center gap-y-2">
                <div class="w-20 md:w-26 h-5 md:h-7 bg-(--color-primary-500) flex items-center justify-center text-base md:text-lg text-white mx-auto rounded-full">زمان تخفیف</div>
                <div class="flex items-center justify-center gap-3">
                  <div class="flex flex-col items-center justify-center">
                    <div class="w-6 md:w-10 h-6 md:h-10 text-sm bg-(--color-primary-400) rounded-lg text-white flex items-center justify-center">25</div>
                    <span class="w-6 md:w-10 h-6 md:h-10 text-sm text-(--color-zinc-600) font-bold flex items-center justify-center">ثانیه</span>
                  </div>
                  <div class="flex flex-col items-center justify-center">
                    <div class="w-6 md:w-10 h-6 md:h-10 text-sm bg-(--color-primary-400) rounded-lg text-white flex items-center justify-center">25</div>
                    <span class="w-6 md:w-10 h-6 md:h-10 text-sm text-(--color-zinc-600) font-bold flex items-center justify-center">دقیقه</span>
                  </div>
                  <div class="flex flex-col items-center justify-center">
                    <div class="w-6 md:w-10 h-6 md:h-10 text-sm bg-(--color-primary-400) rounded-lg text-white flex items-center justify-center">25</div>
                    <span class="w-6 md:w-10 h-6 md:h-10 text-sm text-(--color-zinc-600) font-bold flex items-center justify-center">ساعت</span>
                  </div>
                  <div class="flex flex-col items-center justify-center">
                    <div class="w-6 md:w-10 h-6 md:h-10 text-sm bg-(--color-primary-400) rounded-lg text-white flex items-center justify-center">25</div>
                    <span class="w-6 md:w-10 h-6 md:h-10 text-sm text-(--color-zinc-600) font-bold flex items-center justify-center">روز</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="overflow-x-auto w-full lg:w-8/12 xl:w-9/12 flex gap-5 mt-6
          [&::-webkit-scrollbar]:w-0
          [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
          [&::-webkit-scrollbar-thumb]:rounded-full">
          <div class="flex flex-row gap-5">
            @if($products)
            @foreach ($products as $product)
              <a href="{{ route('product.show' , [$product]) }}">
                <div class="w-60 h-90 bg-white rounded-3xl hover:rounded-4xl transition-all decoration-300 flex flex-col items-center p-10">
                  @if($medias)
                    @php
                      $productMedia = $medias->where('product_id', $product->id)->first();
                    @endphp
                  @endif
                  @if($productMedia)
                  <div class="relative max-w-50">
                    <img src="{{ asset('storage/'.$productMedia->path) }}" alt="{{ $product->title }}" class="max-w-[150px] min-w-[150px] max-h-[150px] min-h-[150px]">
                    <div class="absolute -top-3 -left-5 flex flex-col gap-y-1">
                      <div class="w-3 h-3 bg-black rounded-full"></div>
                      <div class="w-3 h-3 bg-violet-800 rounded-full"></div>
                      <div class="w-3 h-3 bg-rose-600 rounded-full"></div>
                    </div>
                  </div>
                  @endif
                  <div class="flex flex-col items-start justify-center">
                    <div class="w-40 text-(--color-zinc-500)">{{ $product->title }}</div>
                    <div class="flex items-center justify-between mt-10">
                      <div class="w-30 flex flex-col">
                        {{-- <span class="line-through text-(--color-zinc-400)"><span class="font-bold">تومان</span>450,000</span> --}}
                        <span class=""><span>تومان</span>{{ number_format($product->price) }}</span>
                      </div>
                      <div class="w-13 h-7 bg-(--color-primary-500) text-white flex items-center justify-center rounded-full mr-12">96%</div>
                    </div>
                  </div>
                </div>
              </a>
              @endforeach
              @endif
            </div>
          </div>
        </div>
        <div class="absolute bottom-0 fill-(--color-primary-500) w-full bg-white">
          <svg class="h-10 w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
            <path class="elementor-shape-fill" d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z"></path>
          </svg>
        </div>
       </section>
  <!-- filter products -->
  <section class="w-full mt-12 md:mt-20">
        <div class="w-[93%] md:w-[95%] mx-auto flex flex-col gap-4">
          <!-- filter btn -->
      <div class="bg-white px-15 pt-4 w-fit md:w-full hidden md:flex flex-col">
        <!-- filter btn -->
        <h2 class="">دسته بندی ها</h2>
        
        <div class="overflow-x-auto w-full
                    [&::-webkit-scrollbar]:h-1.5
                    [&::-webkit-scrollbar-track]:bg-zinc-100
                    [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
                    [&::-webkit-scrollbar-thumb]:rounded-full">
            <ul class="flex gap-x-2 whitespace-nowrap pb-2">
                <li><button class="text-right px-4 py-2 rounded-lg text-(--color-primary-500) bg-zinc-100 hover:bg-zinc-200 cursor-pointer text-sm" id="all-categories-btn" data-cat-id="all">همه</button></li>
                
                @if($categories)
                @foreach ($categories as $category)
                    @if($category->parent_id == 0)
                    <li><button class="text-right px-4 py-2 rounded-lg hover:bg-zinc-100 hover:text-(--color-primary-500) cursor-pointer text-sm cats" data-cat-id="{{ $category->id }}">{{ $category->title }}</button></li>
                    @endif
                @endforeach
                @endif
                
                <li>
                    <a href="{{ route('search') }}" class="text-right px-4 py-2 rounded-lg cursor-pointer text-sm hover:text-(--color-primary-700) text-(--color-primary-500) flex items-center gap-x-1 group">
                        همه محصولات
                        <svg class="fill-(--color-primary-500) hover:fill-(--color-primary-700) group-hover:-translate-x-1 transition group-hover:fill-primary-500 size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg"viewBox="0 0 256 256">
                            <path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>
    </div>
      
      <!-- بخش همه محصولات -->
      <div class="overflow-x-auto w-[93%] md:w-[95%] h-[350px] md:h-[460px] flex flex-row border border-(--color-zinc-100) rounded-xl bg-white mx-auto px-[16px] py-[32px] all-products-section
            [&::-webkit-scrollbar]:h-1.5
            [&::-webkit-scrollbar-track]:bg-zinc-100
            [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
            [&::-webkit-scrollbar-thumb]:rounded-full">
        <div class="flex flex-row gap-3">
          @if($products)
          @foreach ($products as $product)
            @if($product->not_show_home == 0)
              <a href="{{ route('product.show' , [$product]) }}">
              <div class="w-[170px] md:w-[245px] h-[300px] md:h-[400px] text-sm border-1 border-(--color-zinc-300) rounded-2xl px-2 hover:shadow-lg transition hover:border-(--color-primary-500) flex flex-col">
                @if($medias)
                @php
                  $productMedia = $medias->where('product_id', $product->id)->first();
                @endphp
                @endif
                @if($productMedia)
                  <div class="flex items-center justify-center h-32 md:h-44 mt-2">
                    <img src="{{ asset('storage/'.$productMedia->path) }}" alt="{{ $product->title }}" class="rounded-xl max-h-full max-w-full object-contain">
                  </div>
                @endif
                <div class="mb-2 text-xs md:text-sm line-clamp-2 mt-10">{{ $product->title }}</div>
                <p class="text-[10px] md:text-xs text-(--color-zinc-500) line-clamp-2 mb-2">{{ $product->summary }}</p>
                <div class="flex flex-row justify-between items-center mt-auto">
                  <div class="flex gap-1">
                    @if($attributes)
                    @foreach ($attributes as $attribute)
                      @if($attribute->product_id == $product->id && $attribute->type == 'color')
                        <div class="w-3 md:w-4 h-3 md:h-4 rounded-full border border-zinc-200" style="background-color: {{ $attribute->value }};"></div>
                      @endif
                    @endforeach
                    @endif
                  </div>
                  <div class="flex items-center gap-0.5">
                    <span class="text-[9px] text-(--color-zinc-500)">(78)</span>
                    <span class="text-xs text-(--color-zinc-500)">4.4</span>
                    <span>
                      <svg class="fill-amber-400" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 256 256">
                        <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="border-t border-dashed border-(--color-zinc-200) flex justify-end items-center h-10 mt-2">
                  <span class="flex items-center text-sm gap-1">
                    {{ number_format($product->price) }}
                    <span class="text-[10px]">تومان</span>
                  </span>
                </div>
              </div>
              </a>
            @endif
          @endforeach
          @endif
        </div>
      </div>
      
      <!-- محصولات دسته‌بندی‌ها -->
      @if($categories)
      @foreach ($categories as $category)
      <div class="w-full h-[350px] md:h-[460px] flex flex-row border border-(--color-zinc-100) rounded-xl bg-white mx-auto px-[16px] py-[32px] category-section
       " data-category-id="{{ $category->id }}" style="display: none;">
        <div class="flex flex-row gap-3">
          @foreach ($category->products as $product)
            @if($product->not_show_home == 0)
            <a href="{{ route('product.show' , [$product]) }}">
              <div class="w-[170px] md:w-[245px] h-[300px] md:h-[400px] text-sm border-1 border-(--color-zinc-300) rounded-2xl px-2 hover:shadow-lg transition hover:border-(--color-primary-500) flex flex-col">
                @if($medias)
                @php
                  $productMedia = $medias->where('product_id', $product->id)->first();
                @endphp
                @endif
                @if($productMedia)
                  <div class="flex items-center justify-center h-32 md:h-44 mt-2">
                    <img src="{{ asset('storage/'.$productMedia->path) }}" alt="{{ $product->title }}" class="rounded-xl max-h-full max-w-full object-contain">
                  </div>
                @endif
                <div class="mb-2 text-xs md:text-sm line-clamp-2 mt-10">{{ $product->title }}</div>
                <p class="text-[10px] md:text-xs text-(--color-zinc-500) line-clamp-2 mb-2">{{ $product->summary }}</p>
                <div class="flex flex-row justify-between items-center mt-auto">
                  <div class="flex gap-1">
                    @if($attributes)
                    @foreach ($attributes as $attribute)
                      @if($attribute->product_id == $product->id && $attribute->type == 'color')
                        <div class="w-3 md:w-4 h-3 md:h-4 rounded-full border border-zinc-200" style="background-color: {{ $attribute->value }};"></div>
                      @endif
                    @endforeach
                    @endif
                  </div>
                  <div class="flex items-center gap-0.5">
                    <span class="text-[9px] text-(--color-zinc-500)">(78)</span>
                    <span class="text-xs text-(--color-zinc-500)">4.4</span>
                    <span>
                      <svg class="fill-amber-400" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 256 256">
                        <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="border-t border-dashed border-(--color-zinc-200) flex justify-end items-center h-10 mt-2">
                  <span class="flex items-center text-sm gap-1">
                    {{ number_format($product->price) }}
                    <span class="text-[10px]">تومان</span>
                  </span>
                </div>
              </div>
            </a>
            @endif
          @endforeach
        </div>
      </div>
      @endforeach
      @endif
    </div>
  </section>
  <!-- product slider 1 -->
  <section class="mt-20">
    <div class="w-[93%] md:w-[95%] flex justify-between items-center mx-auto">
      <span class="w-48 min-w-fit text-xs md:text-sm md:font-yekanBakhBold text-(--color-zinc-600)">محصولات پرفروش</span>
      <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
      <div class="w-32 min-w-fit text-left">
        <a href="{{ route('search') }}" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
          مشاهده همه
          <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
            <path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
          </svg>
        </a>
      </div>
    </div>
    <div class="overflow-x-auto w-[93%] md:w-[95%] h-[350px] md:h-[460px] flex flex-row rounded-xl bg-white mx-auto px-[16px] py-[32px] border border-zinc-100 mt-4
            [&::-webkit-scrollbar]:h-1.5
            [&::-webkit-scrollbar-track]:bg-zinc-100
            [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
            [&::-webkit-scrollbar-thumb]:rounded-full">
      <div class="flex flex-row gap-3">
        @if($products)
        @foreach ($products as $product)
          @if($product->not_show_home == 0)
          <a href="{{ route('product.show' , [$product]) }}">
            <div class="w-[170px] md:w-[245px] h-[300px] md:h-[400px] text-sm border-1 border-(--color-zinc-300) rounded-2xl px-2 hover:shadow-lg transition hover:border-(--color-primary-500) flex flex-col">
              @if($medias)
              @php
                $productMedia = $medias->where('product_id', $product->id)->first();
              @endphp
              @endif
              @if($productMedia)
                <div class="flex items-center justify-center h-32 md:h-44 mt-2">
                  <img src="{{ asset('storage/'.$productMedia->path) }}" alt="{{ $product->title }}" class="rounded-xl max-h-full max-w-full object-contain">
                </div>
              @endif
              <div class="mb-2 text-xs md:text-sm line-clamp-2 mt-10">{{ $product->title }}</div>
              <p class="text-[10px] md:text-xs text-(--color-zinc-500) line-clamp-2 mb-2">{{ $product->summary }}</p>
              <div class="flex flex-row justify-between items-center mt-auto">
                <div class="flex gap-1">
                  @if($attributes)
                  @foreach ($attributes as $attribute)
                    @if($attribute->product_id == $product->id && $attribute->type == 'color')
                      <div class="w-3 md:w-4 h-3 md:h-4 rounded-full border border-zinc-200" style="background-color: {{ $attribute->value }};"></div>
                    @endif
                  @endforeach
                  @endif
                </div>
                <div class="flex items-center gap-0.5">
                  <span class="text-[9px] text-(--color-zinc-500)">(78)</span>
                  <span class="text-xs text-(--color-zinc-500)">4.4</span>
                  <span>
                    <svg class="fill-amber-400" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 256 256">
                      <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="border-t border-dashed border-(--color-zinc-200) flex justify-end items-center h-10 mt-2">
                <span class="flex items-center text-sm gap-1">
                  {{ number_format($product->price) }}
                  <span class="text-[10px]">تومان</span>
                </span>
              </div>
            </div>
          </a>
          @endif
        @endforeach
        @endif
      </div>
    </div>
  </section>
  <!-- 2 banner -->
  {{-- @dd($setting) --}}
  <section class="w-[93%] md:w-[95%] mx-auto flex flex-col md:flex-row gap-5 mt-20 p-5">
    @if($HeroBannerRight)
    @foreach ($HeroBannerRight as $rightBanner)
    <a href="" class="rounded-xl w-full md:w-1/2 overflow-hidden group">
      <img src="{{ asset('storage/'.$rightBanner->meta_value) }}" class="rounded-2xl w-full transition-transform duration-300 group-hover:scale-105" alt="">
    </a>
    @endforeach
    @endif
    @if($HeroBannerLeft)
    @foreach ($HeroBannerLeft as $leftBanner)
    <a href="" class="rounded-xl w-full md:w-1/2 overflow-hidden group">
      <img src="{{ asset('storage/'.$leftBanner->meta_value) }}" class="rounded-2xl w-full transition-transform duration-300 group-hover:scale-105" alt="">
    </a>
    @endforeach
    @endif
  </section>
  <!-- product slider 2 -->
    <section class="mt-20">
      <div class="w-[93%] md:w-[95%] flex justify-between items-center mx-auto">
        <span class="w-48 min-w-fit text-xs md:text-sm md:font-yekanBakhBold text-(--color-zinc-600)">جدید ترین محصولات</span>
        <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white "></span>
        <div class="w-32 min-w-fit text-left">
          <a href="{{ route('search') }}" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
            مشاهده همه
            <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
              <path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
            </svg>
          </a>
        </div>
      </div>
      <div class="overflow-x-auto w-[93%] md:w-[95%] h-[350px] md:h-[460px] flex flex-row rounded-xl bg-white mx-auto px-[16px] py-[32px] border border-zinc-100 mt-4
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-track]:bg-zinc-100
              [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
              [&::-webkit-scrollbar-thumb]:rounded-full">
        <div class="flex flex-row gap-3">
          @if($products)
          @foreach ($products as $product)
            @if($product->not_show_home == 0)
            <a href="{{ route('product.show' , [$product]) }}">
              <div class="w-[170px] md:w-[245px] h-[300px] md:h-[400px] text-sm border-1 border-(--color-zinc-300) rounded-2xl px-2 hover:shadow-lg transition hover:border-(--color-primary-500) flex flex-col">
                @if($medias)
                @php
                  $productMedia = $medias->where('product_id', $product->id)->first();
                @endphp
                @endif
                @if($productMedia)
                  <div class="flex items-center justify-center h-32 md:h-44 mt-2">
                    <img src="{{ asset('storage/'.$productMedia->path) }}" alt="{{ $product->title }}" class="rounded-xl max-h-full max-w-full object-contain">
                  </div>
                @endif
                <div class="mb-2 text-xs md:text-sm line-clamp-2 mt-10">{{ $product->title }}</div>
                <p class="text-[10px] md:text-xs text-(--color-zinc-500) line-clamp-2 mb-2">{{ $product->summary }}</p>
                <div class="flex flex-row justify-between items-center mt-auto">
                  <div class="flex gap-1">
                    @if($attributes)
                    @foreach ($attributes as $attribute)
                      @if($attribute->product_id == $product->id && $attribute->type == 'color')
                        <div class="w-3 md:w-4 h-3 md:h-4 rounded-full border border-zinc-200" style="background-color: {{ $attribute->value }};"></div>
                      @endif
                    @endforeach
                    @endif
                  </div>
                  <div class="flex items-center gap-0.5">
                    <span class="text-[9px] text-(--color-zinc-500)">(78)</span>
                    <span class="text-xs text-(--color-zinc-500)">4.4</span>
                    <span>
                      <svg class="fill-amber-400" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 256 256">
                        <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div class="border-t border-dashed border-(--color-zinc-200) flex justify-end items-center h-10 mt-2">
                  <span class="flex items-center text-sm gap-1">
                    {{ number_format($product->price) }}
                    <span class="text-[10px]">تومان</span>
                  </span>
                </div>
              </div>
            </a>
            @endif
          @endforeach
          @endif
        </div>
      </div>
    </section>
  <!-- brands -->
  <section class="mt-20">
    <!-- top slider -->
    <div class="w-[93%] md:w-[95%] flex items-center mx-auto">
      <span class="w-48 min-w-fit text-zinc-700 text-xl md:text-sm md:font-yekanBakhBold"> برند ها</span>
      <span class="h-[1px] w-full bg-gradient-to-r from-white via-(--color-zinc-500) to-white"></span>
      <div class="w-32 min-w-fit text-left">
        <a href="{{ route('search') }}" class="text-sm hover:text-(--color-primary-500) text-(--color-zinc-600) flex fle items-center gap-x-1 group">
          مشاهده همه
          <svg class="fill-(--color-zinc-600) hover:fill-(--color-primary-500) group-hover:-translate-x-1 transition group-hover:fill-(--color-primary-500) size-2.5 md:size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
            <path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
          </svg>
        </a>
      </div>
    </div>
    <!-- main slider -->
    <div class="w-[93%] md:w-[95%] mx-auto mb-10">
      <div class="overflow-x-auto px-4 py-6 bg-white rounded-xl border border-zinc-100
            [&::-webkit-scrollbar]:h-1.5
            [&::-webkit-scrollbar-track]:bg-zinc-100
            [&::-webkit-scrollbar-thumb]:bg-(--color-primary-500)
            [&::-webkit-scrollbar-thumb]:rounded-full">
        <div class="flex flex-row gap-6">
          @if($brands)
          @foreach ($brands as $brand)
            <a href="{{ route('brand.list') }}" class="flex flex-col items-center gap-2 min-w-[120px] md:min-w-[150px] group">
              <div class="w-24 h-24 md:w-32 md:h-32 flex items-center justify-center p-3 border border-zinc-200 rounded-2xl group-hover:border-(--color-primary-500) group-hover:shadow-lg transition-all">
                <img src="{{ asset('storage/'.$brand->image) }}" alt="{{ $brand->title }}" class="max-w-full max-h-full object-contain">
              </div>
              <p class="text-sm text-zinc-700 group-hover:text-(--color-primary-500)">{{ $brand->title }}</p>
            </a>
          @endforeach
          @endif
        </div>
      </div>
    </div>
  </section>
  <!-- blog (کامنت شده) -->
  
</div>
  {{-- <script src="{{ asset('assets/js/hamberger.js') }}"></script> --}}
<!-- اسکریپت برای فیلتر دسته‌بندی‌ها -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.cats');
        const allButton = document.getElementById('all-categories-btn');
        const allProductsSection = document.querySelector('.all-products-section');
        const categorySections = document.querySelectorAll('.category-section');
        
        if (allButton) {
            allButton.addEventListener('click', function() {
                allProductsSection.style.display = 'block';
                categorySections.forEach(section => {
                    section.style.display = 'none';
                });
                
                // آپدیت استایل دکمه‌ها
                filterButtons.forEach(btn => {
                    btn.classList.remove('text-(--color-primary-500)', 'bg-zinc-100');
                });
                allButton.classList.add('text-(--color-primary-500)', 'bg-zinc-100');
            });
        }
        
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const catId = this.getAttribute('data-cat-id');
                
                allProductsSection.style.display = 'none';
                categorySections.forEach(section => {
                    if (section.getAttribute('data-category-id') == catId) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
                
                // آپدیت استایل دکمه‌ها
                filterButtons.forEach(btn => {
                    btn.classList.remove('text-(--color-primary-500)', 'bg-zinc-100');
                });
                allButton.classList.remove('text-(--color-primary-500)', 'bg-zinc-100');
                this.classList.add('text-(--color-primary-500)', 'bg-zinc-100');
            });
        });
    });

    let link = "{{ url('/') }}/";


    function renderCartHeader() {
        let cart = JSON.parse(localStorage.getItem("cart") || "[]");

        let cartCountHeader = document.getElementById('cartCountHeader');
        let cartCountHeaderBox = document.getElementById('cartCountHeaderBox');
        let cartItemsBox = document.getElementById('cartItemsBox');
        let cartTotalPrice = document.getElementById('cartTotalPrice');
        let cartEmpty = document.getElementById('cartEmpty');
        let cartFooter = document.getElementById('cartFooter');

        if (!cartItemsBox) return;

        let totalCount = 0;
        let totalPrice = 0;
        for (let i = 0; i < cart.length; i++) {
            totalCount += cart[i].quantity;
            totalPrice += cart[i].price * cart[i].quantity;
        }
        if (totalCount > 0) {
            cartCountHeader.classList.remove('hidden');
            cartCountHeader.classList.add('flex');
            cartCountHeader.querySelector('span').innerText = totalCount;
        } else {
            cartCountHeader.classList.add('hidden');
            cartCountHeader.classList.remove('flex');
        }

        cartCountHeaderBox.innerText = totalCount;

        if (cart.length === 0) {
            cartItemsBox.innerHTML = "";
            cartEmpty.classList.remove('hidden');
            cartEmpty.classList.add('flex');
            cartFooter.classList.add('hidden');
            return;
        }

        cartEmpty.classList.add('hidden');
        cartEmpty.classList.remove('flex');
        cartFooter.classList.remove('hidden');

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
            `;
        }
        cartItemsBox.innerHTML = html;
        cartTotalPrice.innerText = Number(totalPrice).toLocaleString('fa-IR');
    }

    function changeCartCount(proId, state) {
        let cart = JSON.parse(localStorage.getItem("cart") || "[]");

        let foundIndex = -1;
        for (let i = 0; i < cart.length; i++) {
            if (cart[i].id == proId) { foundIndex = i; break; }
        }
        if (foundIndex === -1) return;

        if (state === '+') cart[foundIndex].quantity++;
        if (state === '-') cart[foundIndex].quantity--;

        if (cart[foundIndex].quantity <= 0) {
            cart.splice(foundIndex, 1);
        }

        localStorage.setItem("cart", JSON.stringify(cart));
        renderCartHeader();
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderCartHeader();
    });

</script>
    
@endsection