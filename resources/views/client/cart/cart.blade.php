@extends('document')
@section('title', 'سبد خرید')
@section('content')
    <div class="relative z-2 pt-24 md:pt-48 px-2 md:px-10">
        <main class="relative z-2 px-3 md:px-20">
            <!-- Steps -->
            <section id="top" class="flex items-center gap-1 md:gap-5 w-full md:w-10/12 md:mx-auto mt-2 md:mt-0 scroll-mt-50">
                <a href="#" class="flex flex-col md:flex-row items-center w-fit min-w-24 md:min-w-32 gap-1 text-sm text-(--color-primary-500)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path class="fill-(--color-primary-500)" fill-rule="evenodd" clip-rule="evenodd" d="M3.03998 2.292C2.85221 2.22609 2.64595 2.23748 2.46657 2.32365C2.28719 2.40982 2.14939 2.56373 2.08348 2.7515C2.01758 2.93927 2.02896 3.14554 2.11513 3.32491C2.20131 3.50429 2.35521 3.64209 2.54298 3.708L2.80398 3.799C3.47198 4.034 3.91098 4.189 4.23398 4.348C4.53698 4.497 4.66998 4.618 4.75798 4.746C4.84798 4.878 4.91798 5.06 4.95798 5.423C4.99798 5.803 4.99998 6.298 4.99998 7.038V9.64C4.99998 12.582 5.06298 13.552 5.92998 14.466C6.79598 15.38 8.18998 15.38 10.98 15.38H16.282C17.843 15.38 18.624 15.38 19.175 14.93C19.727 14.48 19.885 13.716 20.2 12.188L20.7 9.763C21.047 8.023 21.22 7.154 20.776 6.577C20.332 6 18.816 6 17.131 6H6.49198C6.48776 5.75351 6.47342 5.50731 6.44898 5.262C6.39498 4.765 6.27898 4.312 5.99698 3.9C5.71298 3.484 5.33498 3.218 4.89398 3.001C4.48198 2.799 3.95798 2.615 3.34198 2.398L3.03998 2.292ZM15.517 8.457C15.817 8.743 15.829 9.217 15.543 9.517L12.686 12.517C12.6159 12.5905 12.5317 12.649 12.4384 12.689C12.345 12.729 12.2445 12.7496 12.143 12.7496C12.0414 12.7496 11.9409 12.729 11.8476 12.689C11.7543 12.649 11.67 12.5905 11.6 12.517L10.457 11.317C10.3861 11.2463 10.3302 11.1621 10.2924 11.0694C10.2546 10.9767 10.2357 10.8774 10.2369 10.7773C10.2381 10.6773 10.2593 10.5784 10.2993 10.4867C10.3393 10.3949 10.3972 10.3121 10.4697 10.243C10.5422 10.174 10.6278 10.1202 10.7214 10.0848C10.815 10.0494 10.9147 10.033 11.0148 10.0367C11.1148 10.0405 11.2131 10.0642 11.3038 10.1065C11.3945 10.1488 11.4758 10.2088 11.543 10.283L12.143 10.913L14.457 8.483C14.5941 8.33904 14.7828 8.25544 14.9816 8.25057C15.1804 8.24569 15.3729 8.31994 15.517 8.457Z" fill="black"></path>
                        <path class="fill-(--color-primary-500)" d="M7.5 18C7.89782 18 8.27936 18.158 8.56066 18.4393C8.84196 18.7206 9 19.1022 9 19.5C9 19.8978 8.84196 20.2794 8.56066 20.5607C8.27936 20.842 7.89782 21 7.5 21C7.10218 21 6.72064 20.842 6.43934 20.5607C6.15804 20.2794 6 19.8978 6 19.5C6 19.1022 6.15804 18.7206 6.43934 18.4393C6.72064 18.158 7.10218 18 7.5 18ZM16.5 18C16.8978 18 17.2794 18.158 17.5607 18.4393C17.842 18.7206 18 19.1022 18 19.5C18 19.8978 17.842 20.2794 17.5607 20.5607C17.2794 20.842 16.8978 21 16.5 21C16.1022 21 15.7206 20.842 15.4393 20.5607C15.158 20.2794 15 19.8978 15 19.5C15 19.1022 15.158 18.7206 15.4393 18.4393C15.7206 18.158 16.1022 18 16.5 18Z" fill="black"></path>
                        <path class="stroke-(--color-primary-500)" d="M15.0742 8.8568C14.9303 8.87118 14.8255 9.10815 14.7562 9.22021C14.6354 9.41529 14.5162 9.57762 14.3665 9.75099C14.0074 10.1667 13.4839 10.4894 13.0467 10.8173C12.7359 11.0504 12.3724 11.3453 12.0162 11.5011C11.6944 11.6419 11.3865 11.1364 11.244 10.9225" stroke="black" stroke-width="3" stroke-linecap="round"></path>
                    </svg>
                    سبد خرید
                </a>
                <div class="h-0.5 w-full bg-gradient-to-r from-white via-(--color-zinc-300) to-white"></div>
                <a href="#" class="flex flex-col md:flex-row items-center w-fit min-w-24 md:min-w-32 gap-1 text-(--color-zinc-700) text-sm">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path class="fill-(--color-zinc-700)" d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z" fill="black"></path>
                        <path class="fill-(--color-zinc-700)" d="M20 17.5C20 19.985 20 22 12 22C4 22 4 19.985 4 17.5C4 15.015 7.582 13 12 13C16.418 13 20 15.015 20 17.5Z" fill="black"></path>
                    </svg>
                    اطلاعات پرداخت
                </a>
                <div class="h-0.5 w-full bg-gradient-to-r from-white via-(--color-zinc-300) to-white"></div>
                <a href="#" class="flex flex-col md:flex-row items-center w-fit min-w-24 md:min-w-32 gap-1 text-(--color-zinc-700) text-sm">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path class="stroke-(--color-zinc-700)" d="M20.5312 5.625H6.46875C4.60479 5.625 3.09375 7.13604 3.09375 9V18C3.09375 19.864 4.60479 21.375 6.46875 21.375H20.5312C22.3952 21.375 23.9062 19.864 23.9062 18V9C23.9062 7.13604 22.3952 5.625 20.5312 5.625Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path class="stroke-(--color-zinc-700)" d="M3.09375 10.6875H23.9062" stroke="black" stroke-width="1.5"></path>
                        <path class="stroke-(--color-zinc-700)" d="M16.5938 16.0312H19.9688" stroke="black" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    اتمام خرید
                </a>
            </section>

            <!-- Cart section -->
            <section class="flex flex-col lg:flex-row px-4 md:px-10 mt-10 gap-5 pb-20">
                <!-- Items -->
                <div id="cartItemsBlock" class="lg:w-9/12 border border-zinc-200 rounded-xl divide-y divide-zinc-200">
                    <!-- JS رندر می‌کند -->
                </div>

                <!-- Summary -->
                <div id="totalBlock" class="lg:w-3/12 lg:pt-5 my-10 lg:my-0 hidden">
                    <div class="flex items-center justify-between">
                        <div class="text-(--color-primary-500)">جمع مبلغ نهایی</div>
                        <div class="flex">
                            <div id="totalPriceEl" class="text-2xl md:text-3xl text-(--color-primary-500) font-bold">0</div>
                            <div class="-rotate-90 text-sm text-(--color-primary-500)">تومان</div>
                        </div>
                    </div>

                    <div id="discountBlock" class="hidden justify-between items-center mt-4 text-emerald-600 text-sm">
                        <span>تخفیف</span>
                        <span id="discountEl">0</span>
                    </div>

                    <div class="flex items-center justify-between mt-6 text-(--color-zinc-600)">
                        <div class="text-sm">جمع مبلغ کل</div>
                        <div class="flex">
                            <div id="subTotalEl" class="text-xl md:text-2xl font-bold">0</div>
                            <div class="-rotate-90 text-xs">تومان</div>
                        </div>
                    </div>

                    <a href="{{ Route('checkout') }}"
                       class="block bg-gradient-to-bl from-(--color-primary-400) to-(--color-primary-700) hover:opacity-80 text-white text-center font-bold md:text-xl mt-10 px-5 md:px-2.5 py-3 md:py-4 rounded-xl shadow-lg transition-all">
                        ثبت و ادامه
                    </a>
                </div>

                <!-- Empty state -->
                <div id="emptyCartState" class="hidden lg:col-span-3 w-full text-center py-20">
                    <svg class="mx-auto mb-4 fill-(--color-zinc-400)" xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="" viewBox="0 0 256 256"><path d="M233.21,56.61A15.93,15.93,0,0,0,220.82,50H65.4L59,28.61A16,16,0,0,0,43.61,18H16a6,6,0,0,0,0,12H43.61a4,4,0,0,1,3.84,2.65L88,162.19a22,22,0,0,0,21.1,15.31H201.71a22,22,0,0,0,21.51-16.6l13.25-51.87A15.92,15.92,0,0,0,233.21,56.61ZM210.82,156.38a10,10,0,0,1-9.11,7.12H109.08a10,10,0,0,1-9.56-6.93L71.19,62H220.82a4,4,0,0,1,3.86,5.07ZM98,208a14,14,0,1,1-14-14A14,14,0,0,1,98,208Zm96,0a14,14,0,1,1-14-14A14,14,0,0,1,194,208Z"></path></svg>
                    <p class="text-zinc-500 text-lg">سبد خرید شما خالی است</p>
                    <a href="{{ route('home') }}" class="inline-block mt-4 text-(--color-primary-500) hover:underline">بازگشت به فروشگاه</a>
                </div>
            </section>
        </main>
    </div>

    <script>
        // ============================================================
        //  منطق صفحه سبد خرید نوترینو (بر پایه localStorage key = "cart")
        // ============================================================

        const cartItemsBlock = document.getElementById('cartItemsBlock');
        const totalBlock     = document.getElementById('totalBlock');
        const totalPriceEl   = document.getElementById('totalPriceEl');
        const subTotalEl     = document.getElementById('subTotalEl');
        const discountBlock  = document.getElementById('discountBlock');
        const discountEl     = document.getElementById('discountEl');
        const emptyState     = document.getElementById('emptyCartState');

        // آدرس پایه برای لینک‌ها
        const link = "{{ url('/') }}/";
        const defaultImg = "{{ asset('img/products/default.jpg') }}";

        // ---- رندر صفحه سبد ----
        function renderCartPage() {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');

            // خالی
            if (cart.length === 0) {
                cartItemsBlock.innerHTML = '';
                totalBlock.classList.add('hidden');
                emptyState.classList.remove('hidden');
                if (typeof cartHeader === 'function') cartHeader();
                return;
            }

            emptyState.classList.add('hidden');
            totalBlock.classList.remove('hidden');

            let priceSum = 0;       // مبلغ نهایی (با تخفیف)
            let primarySum = 0;     // مبلغ اولیه (قبل تخفیف)
            let html = '';

            cart.forEach(item => {
                const qty          = Number(item.quantity) || 0;
                const price        = Number(item.price) || 0;
                const primaryPrice = Number(item.primary_price) || price;
                const lineTotal    = price * qty;

                priceSum   += lineTotal;
                primarySum += primaryPrice * qty;

                const img = item.image ? item.image : defaultImg;

                html += `
                    <div class="mt-7 flex flex-col md:flex-row gap-y-5 p-4 cart-item" data-id="${item.id}">
                        <div class="w-10/12 max-w-52 md:max-w-36 mx-auto">
                            <a href="${link}products/show/${item.id}">
                                <img class="rounded-lg w-full object-cover" src="${img}" alt="${item.title}">
                            </a>
                        </div>
                        <div class="mr-2 md:mr-5 w-full flex flex-wrap justify-between gap-y-3">
                            <div class="md:w-9/12 h-fit">
                                <a href="${link}products/show/${item.id}" class="w-full text-sm sm:text-base text-(--color-zinc-700) mb-5">
                                    ${item.title}
                                </a>
                            </div>
                            <div class="w-full md:w-3/12 flex justify-end">
                                <div class="text-(--color-zinc-700)">
                                    <div class="flex items-center justify-between mr-auto h-10 w-24 px-2 py-1 rounded-lg border border-(--color-zinc-200)">
                                        <button type="button" onclick="setCount(this, '+', ${item.id})" class="cursor-pointer">
                                            <svg class="fill-(--color-green-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H134v82a6,6,0,0,1-12,0V134H40a6,6,0,0,1,0-12h82V40a6,6,0,0,1,12,0v82h82A6,6,0,0,1,222,128Z"></path></svg>
                                        </button>
                                        <input type="number" value="${qty}" disabled
                                            class="flex h-5 w-full items-center justify-center text-center text-sm text-(--color-zinc-700) outline-none in-fa">
                                        <button type="button" onclick="setCount(this, '-', ${item.id})" class="cursor-pointer">
                                            <svg class="fill-(--color-red-500)" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128Z"></path></svg>
                                        </button>
                                    </div>
                                    <div class="flex mt-5">
                                        <div class="text-2xl md:text-3xl text-(--color-zinc-700) in-fa">${lineTotal.toLocaleString('fa-IR')}</div>
                                        <div class="-rotate-90 text-xs text-(--color-zinc-400)">تومان</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            cartItemsBlock.innerHTML = html;
            totalPriceEl.innerText  = priceSum.toLocaleString('fa-IR');
            if (subTotalEl) subTotalEl.innerText = primarySum.toLocaleString('fa-IR');

            const discount = primarySum - priceSum;
            if (discount > 0) {
                discountBlock.classList.remove('hidden');
                discountBlock.classList.add('flex');
                discountEl.innerText = discount.toLocaleString('fa-IR') + ' تومان';
            } else {
                discountBlock.classList.add('hidden');
                discountBlock.classList.remove('flex');
            }

            // آپدیت مینی‌کارت هدر (اگر تابعش موجود بود)
            if (typeof cartHeader === 'function') cartHeader();
        }

        // ---- setCount مخصوص صفحه سبد (چون setCount اصلی پروژه به product_id وابسته است) ----
        function setCount(el, state, proId) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const idx = cart.findIndex(i => i.id == proId);
            if (idx === -1) return;

            if (state === '+') cart[idx].quantity++;
            if (state === '-') cart[idx].quantity--;

            if (cart[idx].quantity <= 0) {
                cart.splice(idx, 1);
            }

            localStorage.setItem('cart', JSON.stringify(cart));

            // اگر آیتم حذف شد → رندر مجدد
            renderCartPage();
        }

        // ---- اجرا در لود اول ----
        document.addEventListener('DOMContentLoaded', function () {
            renderCartPage();
        });
    </script>
@endsection