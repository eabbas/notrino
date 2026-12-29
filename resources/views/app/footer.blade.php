<footer class="relative z-1 mt-20 border-t-1 border-(--color-zinc-300) px-5 md:px-10 py-5">
      <!-- logo, des, go to up -->
      <section class="flex gap-x-8 gap-y-4 items-center md:items-start flex-wrap md:flex-nowrap justify-between mb-12">
      
        <div class="w-4/12 md:w-1/12 order-1 md:order-none">
          <a href="{{ route('home') }}">
            
            <img src="{{ asset('storage/' . ($setting['logo'] ?? 'default.png')) }}" alt="logo" class="w-full">
          </a>
        </div>
        <div class="md:w-8/12 text-xs text-zinc-400 leading-7 order-3 md:order-none text-justify flex items-center justify-center">
        <strong>{{ $setting['footerBrandName'] ?? '' }}</strong><br>{{ $setting['footerBrandDescription'] ?? '' }}
        </div>
        <div class="md:w-1/12 order-2 md:order-none">
          <button class="flex items-center justify-center cursor-pointer w-28 gap-x-2 p-3 text-(--color-zinc-400) text-xs md:text-sm border border-zinc-200 rounded-lg" type="button" id="btn-back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" style="display: flex;">
            برو به بالا
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_2028_6)">
                <path d="M12.707 3.63599C12.5194 3.44852 12.2651 3.3432 12 3.3432C11.7348 3.3432 11.4805 3.44852 11.293 3.63599L5.63598 9.29299C5.54047 9.38523 5.46428 9.49558 5.41188 9.61758C5.35947 9.73959 5.33188 9.87081 5.33073 10.0036C5.32957 10.1364 5.35487 10.268 5.40516 10.3909C5.45544 10.5138 5.52969 10.6255 5.62358 10.7194C5.71747 10.8133 5.82913 10.8875 5.95202 10.9378C6.07492 10.9881 6.2066 11.0134 6.33938 11.0122C6.47216 11.0111 6.60338 10.9835 6.72538 10.9311C6.84739 10.8787 6.95773 10.8025 7.04998 10.707L11 6.75699V20C11 20.2652 11.1053 20.5196 11.2929 20.7071C11.4804 20.8946 11.7348 21 12 21C12.2652 21 12.5195 20.8946 12.7071 20.7071C12.8946 20.5196 13 20.2652 13 20V6.75699L16.95 10.707C17.1386 10.8891 17.3912 10.9899 17.6534 10.9877C17.9156 10.9854 18.1664 10.8802 18.3518 10.6948C18.5372 10.5094 18.6424 10.2586 18.6447 9.99639C18.6469 9.73419 18.5461 9.48159 18.364 9.29299L12.707 3.63599Z" fill="#9f9fa9"></path>
              </g>
              <defs>
                <clipPath id="clip0_2028_6">
                  <rect width="24" height="24" fill="white"></rect>
                </clipPath>
              </defs>
            </svg>
          </button>
        </div>
      </section>
      <!-- 5 good box -->
      <section class="w-[99%] mt-5 md:w-[90%] mx-auto my-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-5">
        <div class="flex justify-center items-center gap-2 bg-white border border-zinc-200 rounded-xl p-5">
          <div>
            <svg width="40" height="40" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M38.94 39.435C39.365 39.415 39.764 39.395 40.136 39.375C42.413 39.254 44.236 37.539 44.449 35.27C44.694 32.671 44.954 28.86 44.994 24.152C45.001 23.332 44.834 22.518 44.452 21.793C43.462 19.915 41.143 16.1 37.655 13.799C36.917 13.313 36.043 13.1 35.159 13.07C32.623 12.985 29.829 12.922 26.986 12.875" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M3.015 25.75C3.005 26.29 3 26.837 3 27.386C3 30.882 3.21 33.641 3.439 35.603C3.685 37.72 5.419 39.242 7.547 39.359C8.007 39.384 8.511 39.41 9.06 39.436" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M34.336 17.929C36.517 19.166 38.107 21.549 39.038 23.277C39.608 24.337 38.96 25.579 37.76 25.682C36.12 25.824 34.617 25.72 33.558 25.589C32.638 25.475 32 24.674 32 23.747V19.37C32.0003 18.9405 32.1711 18.5287 32.4748 18.2251C32.7786 17.9215 33.1905 17.751 33.62 17.751C33.87 17.751 34.118 17.805 34.336 17.929Z" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M27 25.75H15H3V14.75C3 11.773 3.094 9.487 3.206 7.82C3.349 5.691 4.991 4.085 7.121 3.957C8.962 3.847 11.558 3.75 15 3.75C18.442 3.75 21.038 3.847 22.878 3.957C25.009 4.085 26.651 5.691 26.794 7.821C26.906 9.487 27 11.773 27 14.75V25.75Z" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M19.9771 39.73C22.6596 39.7569 25.3425 39.7569 28.0251 39.73" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M28 40.25C28 41.7087 28.5795 43.1076 29.6109 44.1391C30.6424 45.1705 32.0413 45.75 33.5 45.75C34.9587 45.75 36.3576 45.1705 37.3891 44.1391C38.4205 43.1076 39 41.7087 39 40.25C39 38.7913 38.4205 37.3924 37.3891 36.3609C36.3576 35.3295 34.9587 34.75 33.5 34.75C32.0413 34.75 30.6424 35.3295 29.6109 36.3609C28.5795 37.3924 28 38.7913 28 40.25Z" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M9 40.25C9 41.7087 9.57946 43.1076 10.6109 44.1391C11.6424 45.1705 13.0413 45.75 14.5 45.75C15.9587 45.75 17.3576 45.1705 18.3891 44.1391C19.4205 43.1076 20 41.7087 20 40.25C20 38.7913 19.4205 37.3924 18.3891 36.3609C17.3576 35.3295 15.9587 34.75 14.5 34.75C13.0413 34.75 11.6424 35.3295 10.6109 36.3609C9.57946 37.3924 9 38.7913 9 40.25Z" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <div class="flex flex-col gap-y-2">
            <div class="text-sm text-zinc-600">
              {{ $setting['serviceTitle1'] ?? 'ارسال سریع' }}
            </div>
            <div class="text-xs text-zinc-400">
              {{ $setting['serviceSubTitle1'] ?? 'ارسال در سریع ترین زمان' }}
            </div>
          </div>
        </div>
        <div class="flex justify-center items-center gap-2 bg-white border border-zinc-200 rounded-xl p-5">
          <div>
          <svg width="40" height="40" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M44.279 18.75C44.465 18.436 44.596 18.078 44.659 17.678C44.846 16.49 45 14.752 45 12.252C45 9.752 44.846 8.014 44.66 6.826C44.413 5.263 43.124 4.329 41.547 4.209C38.852 4.006 33.575 3.752 24 3.752C14.425 3.752 9.148 4.006 6.453 4.209C4.876 4.329 3.587 5.263 3.341 6.826C3.154 8.014 3 9.752 3 12.252C3 14.752 3.154 16.49 3.34 17.678C3.404 18.078 3.535 18.436 3.721 18.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M36.316 10.713C37.819 10.838 38.961 12.093 38.976 13.602C39.037 19.418 38.999 27.71 38.636 38.214C38.542 40.898 36.646 43.118 33.971 43.359C31.647 43.568 28.355 43.75 23.943 43.75C19.555 43.75 16.295 43.57 13.998 43.362C11.338 43.122 9.45799 40.913 9.36599 38.244C8.99999 27.725 8.96299 19.423 9.02299 13.602C9.03899 12.094 10.181 10.838 11.684 10.712C14.77 10.456 18.842 10.252 24 10.252C29.158 10.252 33.23 10.456 36.316 10.712V10.713Z" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M25 43.746V10.254" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M32 43.51V10.432" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M17.221 37.75C16.078 37.75 15.123 36.963 15.056 35.822C15.017 35.132 14.9984 34.4411 15 33.75C15 32.915 15.023 32.23 15.056 31.678C15.123 30.537 16.078 29.75 17.22 29.75H17.778C18.921 29.75 19.876 30.537 19.944 31.678C19.976 32.23 19.999 32.915 19.999 33.75C19.999 34.585 19.976 35.27 19.944 35.822C19.877 36.963 18.922 37.75 17.779 37.75H17.221Z" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <div class="flex flex-col gap-y-2">
            <div class="text-sm text-zinc-600">
             {{ $setting['serviceTitle2'] ?? 'پرداخت آنی' }}
            </div>
            <div class="text-xs text-zinc-400">
             {{ $setting['serviceSubTitle2'] ?? 'پرداخت سریع و آسان' }}
            </div>
          </div>
        </div>
        <div class="flex justify-center items-center gap-2 bg-white border border-zinc-200 rounded-xl p-5">
          <div>
          <svg width="40" height="40" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.44404 8.207C5.21404 8.373 3.53104 9.969 3.32404 12.197C3.16972 13.9221 3.06168 15.6511 3.00004 17.382C2.96504 18.306 3.60004 19.099 4.40004 19.562C5.31149 20.0871 6.06861 20.8429 6.59524 21.7534C7.12187 22.664 7.39944 23.6971 7.40004 24.749C7.39927 25.8007 7.12161 26.8337 6.59499 27.744C6.06837 28.6544 5.31134 29.41 4.40004 29.935C3.60004 30.399 2.96504 31.192 3.00004 32.116C3.08504 34.316 3.20304 36.013 3.32304 37.303C3.53004 39.53 5.21304 41.126 7.44304 41.293C10.417 41.515 15.553 41.75 24 41.75C32.447 41.75 37.583 41.516 40.556 41.293C42.786 41.127 44.469 39.531 44.676 37.303C44.796 36.014 44.913 34.317 44.998 32.118C45.034 31.193 44.398 30.401 43.598 29.937C42.687 29.4116 41.9304 28.6557 41.4041 27.7452C40.8778 26.8347 40.6005 25.8017 40.6 24.75C40.6007 23.6981 40.8783 22.665 41.405 21.7545C41.9316 20.844 42.6887 20.0881 43.6 19.563C44.4 19.1 45.035 18.307 45 17.383C44.9388 15.6514 44.8311 13.9218 44.677 12.196C44.47 9.969 42.787 8.373 40.557 8.206C37.583 7.985 32.446 7.75 24 7.75C15.553 7.75 10.417 7.984 7.44404 8.207Z" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M33.022 33.69C33.674 32.983 34 32 34 30.737C34 29.492 33.674 28.517 33.022 27.81C32.37 27.103 31.529 26.75 30.5 26.75C29.456 26.75 28.609 27.103 27.956 27.81C27.319 28.517 27 29.492 27 30.737C27 31.999 27.319 32.983 27.956 33.69C28.609 34.397 29.456 34.75 30.5 34.75C31.529 34.75 32.37 34.397 33.022 33.69Z" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M20.022 21.69C20.674 20.983 21 20 21 18.737C21 17.492 20.674 16.517 20.022 15.81C19.37 15.103 18.529 14.75 17.5 14.75C16.456 14.75 15.609 15.103 14.957 15.81C14.319 16.517 14 17.492 14 18.737C14 19.999 14.319 20.983 14.957 21.69C15.609 22.397 16.457 22.75 17.5 22.75C18.529 22.75 19.37 22.397 20.022 21.69Z" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M32 16.75L16 32.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </div>
        <div class="flex flex-col gap-y-2">
          <div class="text-sm text-zinc-600">
            {{ $setting['serviceTitle3'] ?? 'قیمت های مناسب' }}
          </div>
          <div class="text-xs text-zinc-400">
            {{ $setting['serviceSubTitle3'] ?? 'قیمت های رقابتی در بازار' }}
          </div>
        </div>
        </div>
        <div class="flex justify-center items-center gap-2 bg-white border border-zinc-200 rounded-xl p-5">
        <div>
          <svg width="40" height="40" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 21.563V31.75C6 35.788 6.16 38.79 6.343 40.894C6.553 43.316 8.425 45.114 10.848 45.306C13.63 45.526 17.942 45.75 24 45.75C30.058 45.75 34.369 45.527 37.152 45.306C39.575 45.114 41.448 43.316 41.657 40.894C41.84 38.79 42 35.788 42 31.75V21.562" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3.29 20.02C3.582 21.038 4.59 21.524 5.647 21.553C8.28 21.627 14.167 21.75 24 21.75C33.833 21.75 39.72 21.627 42.353 21.553C43.411 21.523 44.418 21.038 44.71 20.02C44.873 19.45 45 18.7 45 17.75C45 16.8 44.873 16.05 44.71 15.48C44.418 14.462 43.41 13.976 42.353 13.947C39.72 13.873 33.833 13.75 24 13.75C14.167 13.75 8.28 13.873 5.647 13.947C4.589 13.977 3.582 14.462 3.29 15.48C3.127 16.05 3 16.8 3 17.75C3 18.7 3.127 19.45 3.29 20.02Z" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M24 21.75V45.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M24 13.75C24 10.75 20.5 3.75 15.25 3.75C12.187 3.75 10 6.436 10 9.75C10 11.287 10.505 12.688 11.337 13.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M24 13.75C24 10.75 27.5 3.75 32.75 3.75C35.813 3.75 38 6.436 38 9.75C38 11.287 37.495 12.688 36.663 13.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </div>
        <div class="flex flex-col gap-y-2">
          <div class="text-sm text-zinc-600">
            {{ $setting['serviceTitle4'] ?? 'ضمانت کیفیت' }}
          </div>
          <div class="text-xs text-zinc-400">
            {{ $setting['serviceSubTitle4'] ?? 'تضمین کیفیت اجناس' }}
          </div>
        </div>
        </div>
        <div class="flex justify-center items-center gap-2 bg-white border border-zinc-200 rounded-xl p-5">
        <div>
          <svg width="40" height="40" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15 3.75C15 3.75 10.885 3.75 6.734 4.022C5.8344 4.07821 4.98626 4.46087 4.34881 5.09813C3.71137 5.73539 3.32847 6.58342 3.272 7.483C3 11.635 3 15.75 3 15.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M33 3.75C33 3.75 37.115 3.75 41.266 4.022C42.1656 4.07821 43.0137 4.46087 43.6512 5.09813C44.2886 5.73539 44.6715 6.58342 44.728 7.483C45 11.635 45 15.75 45 15.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M33 45.75C33 45.75 37.115 45.75 41.266 45.478C42.1656 45.4218 43.0137 45.0391 43.6512 44.4019C44.2886 43.7646 44.6715 42.9166 44.728 42.017C45 37.865 45 33.75 45 33.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M15 45.75C15 45.75 10.885 45.75 6.734 45.478C5.8344 45.4218 4.98626 45.0391 4.34881 44.4019C3.71137 43.7646 3.32847 42.9166 3.272 42.017C3 37.865 3 33.75 3 33.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M36 13.75V35.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M12 13.75V35.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M30 13.75V29.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M30 35.75V34.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M24 13.75V29.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M24 35.75V34.75" stroke="#F28822" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M18 13.75V29.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M18 35.75V34.75" stroke="#a1a1aa" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </div>
        <div class="flex flex-col gap-y-2">
          <div class="text-sm text-zinc-600">
            خرید سریع و آسان
          </div>
          <div class="text-xs text-zinc-400">
            خرید سریع و راحت محصولات
          </div>
        </div>
        </div>
      </section>
      <!-- links -->
      <section class="relative w-[99%] mt-5 md:w-[90%] mx-auto flex flex-col md:flex-row gap-y-8">
        <div class="md:w-5/12 grid grid-cols-2 md:grid-cols-3">
          <div>
<div class="text-zinc-500 mb-4 text-sm">{{ $setting['footerServicesTitle'] ?? 'دسترسی سریع' }}</div>
<ul class="flex flex-col gap-y-4">
<li><a href="{{ route('aboutUs.clientList') }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">درباره ما</a></li>
<li><a href="{{ route('contactUs.create') }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">تماس با ما</a></li>
<li><a href="{{ route('product.index') }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">محصولات</a></li>
@foreach (($setting['footerServices'] ?? []) as $service)
<li><a href="{{ $service->url }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">{{ $service->title }}</a></li>
@endforeach
</ul>
</div>
<div>
<div class="text-zinc-500 mb-4 text-sm">{{ $setting['footerCategoriesTitle'] ?? 'دسته‌بندی‌ها' }}</div>
<ul class="flex flex-col gap-y-4">
@foreach (($setting['footerCategories'] ?? []) as $category)
<li><a href="{{ $category->url }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">{{ $category->title }}</a></li>
@endforeach
</ul>
</div>
<div>
<div class="text-zinc-500 mb-4 text-sm">ارتباط مستقیم</div>
<ul class="flex flex-col gap-y-4">
<li><a href="#" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)"><svg class="fill-zinc-600 w-12" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="" viewBox="0 0 256 256"><path d="M128,66a38,38,0,1,0,38,38A38,38,0,0,0,128,66Zm0,64a26,26,0,1,1,26-26A26,26,0,0,1,128,130Zm0-112a86.1,86.1,0,0,0-86,86c0,30.91,14.34,63.74,41.47,94.94a252.32,252.32,0,0,0,41.09,38,6,6,0,0,0,6.88,0,252.32,252.32,0,0,0,41.09-38c27.13-31.2,41.47-64,41.47-94.94A86.1,86.1,0,0,0,128,18Zm0,206.51C113,212.93,54,163.62,54,104a74,74,0,0,1,148,0C202,163.62,143,212.93,128,224.51Z"></path></svg> {{ $setting['footerAddress'] ?? '' }}</a></li>
<li><a href="mailto:{{ $setting['footerEmail'] ?? '' }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)"><svg class="fill-zinc-600" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="" viewBox="0 0 256 256"><path d="M128,26a102,102,0,0,0,0,204c21.13,0,43.31-6.35,59.32-17a6,6,0,0,0-6.65-10c-13.9,9.25-34.09,15-52.67,15a90,90,0,1,1,90-90c0,29.58-13.78,34-22,34s-22-4.42-22-34V88a6,6,0,0,0-12,0v9a46,46,0,1,0,4.34,56.32C171.76,166.6,182,174,196,174c21.29,0,34-17.2,34-46A102.12,102.12,0,0,0,128,26Zm0,136a34,34,0,1,1,34-34A34,34,0,0,1,128,162Z"></path></svg> {{ $setting['footerEmail'] ?? '' }}</a></li>
<li><a href="tel:{{ $setting['footerPhone'] ?? '' }}" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)"><svg class="fill-zinc-600" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="" viewBox="0 0 256 256"><path d="M176,18H80A22,22,0,0,0,58,40V216a22,22,0,0,0,22,22h96a22,22,0,0,0,22-22V40A22,22,0,0,0,176,18Zm10,198a10,10,0,0,1-10,10H80a10,10,0,0,1-10-10V40A10,10,0,0,1,80,30h96a10,10,0,0,1,10,10ZM138,60a10,10,0,1,1-10-10A10,10,0,0,1,138,60Z"></path></svg> {{ $setting['footerPhone'] ?? '' }}</a></li>
<li><a href="tel:09038649953" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">پشتیبانی: 09038649953</a></li>
<li><a href="tel:09373924987" class="text-xs text-(--color-zinc-400) hover:text-(--color-primary-500)">مشاوره و خرید: 09373924987</a></li>
</ul>
</div>
</div>
<div class="md:w-4/12 flex justify-center gap-10">
          <div class="w-[100px] md:w-[30%]">
            <img src="{{ asset('img/service/symbol-02.png') }}" alt="">
          </div>
          <div class="w-[100px] md:w-[30%]">
            <img src="{{ asset('img/service/zarinPal.png') }}" alt="">
          </div>
        </div>
        <div class="md:w-4/12">
          <p class="text-xs text-zinc-400 pt-6 pb-3 pr-2">
          شبکه های اجتماعی
          </p>
          
                <div class="w-full py-6 flex items-center justify-center gap-5 lg:gap-10">
                    <a href="{{ $setting['footerInstagram'] }}"
                        class="p-2 rounded-full bg-[var(--background)] border border-green-700 flex justify-center items-center cursor-pointer scale transition_root">
                        <svg class="sm:size-5 size-4 fill-green-700" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="28" height="28" rx="6" fill="url(#paint0_radial_87_7153)"/>
                            <rect x="2" y="2" width="28" height="28" rx="6" fill="url(#paint1_radial_87_7153)"/>
                            <rect x="2" y="2" width="28" height="28" rx="6" fill="url(#paint2_radial_87_7153)"/>
                            <path d="M23 10.5C23 11.3284 22.3284 12 21.5 12C20.6716 12 20 11.3284 20 10.5C20 9.67157 20.6716 9 21.5 9C22.3284 9 23 9.67157 23 10.5Z" fill="white"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16 21C18.7614 21 21 18.7614 21 16C21 13.2386 18.7614 11 16 11C13.2386 11 11 13.2386 11 16C11 18.7614 13.2386 21 16 21ZM16 19C17.6569 19 19 17.6569 19 16C19 14.3431 17.6569 13 16 13C14.3431 13 13 14.3431 13 16C13 17.6569 14.3431 19 16 19Z" fill="white"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6 15.6C6 12.2397 6 10.5595 6.65396 9.27606C7.2292 8.14708 8.14708 7.2292 9.27606 6.65396C10.5595 6 12.2397 6 15.6 6H16.4C19.7603 6 21.4405 6 22.7239 6.65396C23.8529 7.2292 24.7708 8.14708 25.346 9.27606C26 10.5595 26 12.2397 26 15.6V16.4C26 19.7603 26 21.4405 25.346 22.7239C24.7708 23.8529 23.8529 24.7708 22.7239 25.346C21.4405 26 19.7603 26 16.4 26H15.6C12.2397 26 10.5595 26 9.27606 25.346C8.14708 24.7708 7.2292 23.8529 6.65396 22.7239C6 21.4405 6 19.7603 6 16.4V15.6ZM15.6 8H16.4C18.1132 8 19.2777 8.00156 20.1779 8.0751C21.0548 8.14674 21.5032 8.27659 21.816 8.43597C22.5686 8.81947 23.1805 9.43139 23.564 10.184C23.7234 10.4968 23.8533 10.9452 23.9249 11.8221C23.9984 12.7223 24 13.8868 24 15.6V16.4C24 18.1132 23.9984 19.2777 23.9249 20.1779C23.8533 21.0548 23.7234 21.5032 23.564 21.816C23.1805 22.5686 22.5686 23.1805 21.816 23.564C21.5032 23.7234 21.0548 23.8533 20.1779 23.9249C19.2777 23.9984 18.1132 24 16.4 24H15.6C13.8868 24 12.7223 23.9984 11.8221 23.9249C10.9452 23.8533 10.4968 23.7234 10.184 23.564C9.43139 23.1805 8.81947 22.5686 8.43597 21.816C8.27659 21.5032 8.14674 21.0548 8.0751 20.1779C8.00156 19.2777 8 18.1132 8 16.4V15.6C8 13.8868 8.00156 12.7223 8.0751 11.8221C8.14674 10.9452 8.27659 10.4968 8.43597 10.184C8.81947 9.43139 9.43139 8.81947 10.184 8.43597C10.4968 8.27659 10.9452 8.14674 11.8221 8.0751C12.7223 8.00156 13.8868 8 15.6 8Z" fill="white"/>
                            <defs>
                                <radialGradient id="paint0_radial_87_7153" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(12 23) rotate(-55.3758) scale(25.5196)">
                                    <stop stop-color="#B13589"/>
                                    <stop offset="0.79309" stop-color="#C62F94"/>
                                    <stop offset="1" stop-color="#8A3AC8"/>
                                </radialGradient>
                                <radialGradient id="paint1_radial_87_7153" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(11 31) rotate(-65.1363) scale(22.5942)">
                                    <stop stop-color="#E0E8B7"/>
                                    <stop offset="0.444662" stop-color="#FB8A2E"/>
                                    <stop offset="0.71474" stop-color="#E2425C"/>
                                    <stop offset="1" stop-color="#E2425C" stop-opacity="0"/>
                                </radialGradient>
                                <radialGradient id="paint2_radial_87_7153" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(0.500002 3) rotate(-8.1301) scale(38.8909 8.31836)">
                                    <stop offset="0.156701" stop-color="#406ADC"/>
                                    <stop offset="0.467799" stop-color="#6A45BE"/>
                                    <stop offset="1" stop-color="#6A45BE" stop-opacity="0"/>
                                </radialGradient>
                            </defs>
                        </svg>
                    </a>
                    <a href="{{ $setting['footerTelegram'] }}"
                        class="p-2 rounded-full bg-[var(--background)] border border-green-700 flex justify-center items-center cursor-pointer scale transition_root">

                        <svg class="sm:size-5 size-4 fill-green-700" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="16" r="14" fill="url(#paint0_linear_87_7225)"/>
                            <path d="M22.9866 10.2088C23.1112 9.40332 22.3454 8.76755 21.6292 9.082L7.36482 15.3448C6.85123 15.5703 6.8888 16.3483 7.42147 16.5179L10.3631 17.4547C10.9246 17.6335 11.5325 17.541 12.0228 17.2023L18.655 12.6203C18.855 12.4821 19.073 12.7665 18.9021 12.9426L14.1281 17.8646C13.665 18.3421 13.7569 19.1512 14.314 19.5005L19.659 22.8523C20.2585 23.2282 21.0297 22.8506 21.1418 22.1261L22.9866 10.2088Z" fill="white"/>
                            <defs>
                                <linearGradient id="paint0_linear_87_7225" x1="16" y1="2" x2="16" y2="30" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#37BBFE"/>
                                    <stop offset="1" stop-color="#007DBB"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </a>
                    <a href="{{ $setting['footerRubika'] }}"
                        class="p-2 rounded-full bg-[var(--background)] border border-green-700 flex justify-center items-center cursor-pointer scale transition_root">
                        <svg id="Layer_1"
                            class="w-5 h-5"
                            data-name="Layer 1" 
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 495.37 543.04">
                            <path d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z" fill="#b8ce01"/>
                            <path d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z" fill="#7db425"/>
                            <path d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z" fill="#f6a925"/>
                            <path d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z" fill="#35ac9d"/>
                            <path d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z" fill="#59d6bd"/>
                            <path d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z" fill="#ef7414"/>
                            <path d="M247.5,128.44l123.81,72.3s-39.84,22-59.62,32.64c-21.14,12-64.09,35.82-64.09,35.82L123.94,200.66Z" fill="#fff"/>
                            <path d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z" fill="#e74b50"/>
                            <path d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z" fill="#794387"/>
                            <path d="M123.92,200.66c.19-.08,123.66,68.54,123.66,68.54s0,71.69.07,106.76c.2,11.29-.07,34.11-.07,34.11-41.27-22.78-82.32-45.76-123.6-68.54l-.07-.31V200.66Z" fill="#e4e4e4"/>
                            <path d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z" fill="#794387"/>
                            <path d="M371.39,200.76v86.18c-.13,18.27.46,36.47,0,54.73-41.21,22.4-123.82,68.4-123.82,68.4s.27-22.82.07-34.11c0-35.07-.07-106.76-.07-106.76Z" fill="#f1f1f1"/>
                            <path d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z" fill="#4c3683"/>
                            <path d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z" fill="#4c3683"/>
                            <path d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z" fill="#e74b50"/>
                            <path d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z" fill="#0f68a0"/>
                            <path d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z" fill="#49bdca"/>
                            <path d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z" fill="#f6a925"/>
                            <path d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z" fill="#ef7414"/>
                            <path d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z" fill="#7db425"/>
                            <path d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z" fill="#b8ce01"/>
                            <path d="M602.83,233.66" fill="#f1f1f1"/>
                        </svg>
                    </a>
                    <a href="{{ $setting['footerBale'] }}"
                        class="w-10 h-10 shrink-0 rounded-full bg-[var(--background)] border border-green-700 flex justify-center items-center cursor-pointer scale transition_root">
                        
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 1000 1000">
                        <path
                            fill="#0BC49A"
                            d="M0 500 C0 225 0 0 60 0 C110 0 160 50 208 95 C330 -15 510 -20 660 20 C865 75 1000 250 1000 500 C1000 776 776 1000 500 1000 C224 1000 0 776 0 500Z"
                        />
                        <path
                            d="M278 502 L434 657 L723 367"
                            fill="none"
                            stroke="#FFFFFF"
                            stroke-width="145"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        </svg>

                    </a>
                    <a href="{{ $setting['footerEitaa'] }}"
                        class="p-2 rounded-full bg-[var(--background)] border border-green-700 flex justify-center items-center cursor-pointer scale transition_root">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 3584.55 3673.6">
                            <g id="Isolation_Mode" data-name="Isolation Mode">
                                <path d="M1071.43,2.75H2607.66C3171,2.75,3631.82,462.91,3631.82,1026.2v493.93c-505,227-1014.43,1348.12-1756.93,1104.51-61.16,43.46-202.11,222.55-212,358.43-257.11-34.24-553.52-328.88-517.95-646.62C717,2026.91,1070.39,1455.5,1409.74,1225.51c727.32-492.94,1737.05-69,1175.39,283.45-341.52,214.31-1071.84,355.88-995.91-170.24-200.34,57.78-328.58,431.34-87.37,626-223.45,219.53-180.49,623.07,58.36,755.57,241.56-625.87,1082.31-544.08,1422-1291.2,255.57-562-123.34-1202.37-880.91-1104C1529.56,399.34,993.64,881.63,725.62,1453.64,453.68,2034,494.15,2811.15,1052.55,3202.82c657.15,460.92,1356.78,34.13,1780.52-523.68,249.77-328.78,468-693,798.75-903.37v875.72c0,563.28-460.88,1024.86-1024.16,1024.86H1071.43c-563.29,0-1024.16-460.87-1024.16-1024.16V1026.9C47.27,463.61,508.14,2.74,1071.43,2.74Z" transform="translate(-47.27 -2.74)" fill="#ee7f22" fill-rule="evenodd"/>
                            </g>
                        </svg>
                    </a>
                    
                </div>
                
        </div>
      </section>
      <!-- copyright -->
       <div class="relative w-[99%] mt-7 m-b10 md:w-[90%] mx-auto border-t-1 border-(--color-zinc-400)">
         <a href="" class="">طراحی و توسعه توسط <span class="text-(--color-primary-500)">شرکت اندیشه گران طراحان دیجیتال</span> - 09147794595</a>
        </div>
    </footer>
<script src="{{ asset('js/custom.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/cart.js') }}"></script>
<script src="{{ asset('js/home.js') }}"></script>
</body>

</html>