<footer class="fixed bottom-0 left-0 right-0 z-20 h-24 bg-spotify-black border-t border-white/10 px-4">
    <div class="flex h-full items-center justify-between">
        <!-- Currently Playing / Product Info -->
        <div class="flex w-[30%] items-center gap-x-4">
            <div class="h-14 w-14 flex-shrink-0 overflow-hidden rounded bg-spotify-card shadow-lg">
                <span class="icon-product flex h-full items-center justify-center text-3xl text-spotify-text-gray"></span>
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="truncate text-sm font-bold text-white hover:underline cursor-pointer">Bagisto Ecommerce</span>
                <span class="truncate text-xs text-spotify-text-gray hover:text-white hover:underline cursor-pointer">Open Source Storefront</span>
            </div>
            <span class="icon-heart ml-2 text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>

        <!-- Player Controls -->
        <div class="flex w-[40%] flex-col items-center gap-y-2">
            <div class="flex items-center gap-x-6 text-spotify-text-gray">
                <span class="icon-compare text-xl hover:text-white cursor-pointer" title="Compare"></span>
                <span class="icon-arrow-left text-2xl hover:text-white cursor-pointer"></span>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-black hover:scale-105 transition-transform cursor-pointer">
                    <span class="icon-plus ml-0.5"></span>
                </div>
                <span class="icon-arrow-right text-2xl hover:text-white cursor-pointer"></span>
                <span class="icon-double-arrow text-xl hover:text-white cursor-pointer" title="Repeat"></span>
            </div>

            <div class="flex w-full items-center gap-x-2">
                <span class="text-[10px] text-spotify-text-gray">0:00</span>
                <div class="h-1 flex-1 rounded-full bg-spotify-hover group relative cursor-pointer">
                    <div class="h-full w-1/3 rounded-full bg-white group-hover:bg-spotify-green"></div>
                </div>
                <span class="text-[10px] text-spotify-text-gray">3:45</span>
            </div>
        </div>

        <!-- Volume / Extra Controls -->
        <div class="flex w-[30%] items-center justify-end gap-x-4 text-spotify-text-gray">
            <a href="{{ route('shop.checkout.cart.index') }}" class="hover:text-white transition-all">
                <span class="icon-cart text-xl"></span>
            </a>
            <span class="icon-listing text-xl hover:text-white cursor-pointer"></span>
            <div class="flex items-center gap-x-2 w-32">
                <span class="icon-support text-lg"></span>
                <div class="h-1 flex-1 rounded-full bg-spotify-hover group relative cursor-pointer">
                    <div class="h-full w-2/3 rounded-full bg-white group-hover:bg-spotify-green"></div>
                </div>
            </div>
        </div>
    </div>
</footer>
