{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 max-md:h-auto max-md:py-4 bg-black border-t border-white/5 px-4 flex items-center justify-between max-md:flex-col max-md:gap-4 z-20">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px] max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded-md overflow-hidden flex-shrink-0 shadow-lg">
            <span class="w-full h-full flex items-center justify-center text-spotify-text-gray">
                <span class="icon-product text-3xl"></span>
            </span>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Welcome to Spotify Store</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Select a product to start</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full max-md:max-w-full">
        <div class="flex items-center gap-6 mb-2">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 flex items-center justify-center bg-white rounded-full text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="w-full flex items-center gap-2 group">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative overflow-hidden">
                <div class="absolute inset-y-0 left-0 w-0 bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">0:00</span>
        </div>
    </div>

    <!-- Volume / Utility Controls -->
    <div class="flex items-center justify-end gap-3 w-[30%] min-w-[180px] max-md:hidden">
        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            @include('shop::checkout.cart.mini-cart')
        @endif

        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-support text-xl text-spotify-text-gray group-hover:text-white transition-colors"></span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative overflow-hidden">
                <div class="absolute inset-y-0 left-0 w-2/3 bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
