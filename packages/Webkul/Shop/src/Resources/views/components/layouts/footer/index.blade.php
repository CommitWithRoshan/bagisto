{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20">
    <!-- Now Playing (Product) -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden shadow-lg">
            <span class="icon-product text-4xl text-spotify-text-gray flex items-center justify-center h-full"></span>
        </div>
        <div class="flex flex-col">
            <a href="#" class="text-white text-sm hover:underline font-medium">Select a product</a>
            <a href="#" class="text-spotify-text-gray text-xs hover:underline">Add to cart to start shopping</a>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 flex items-center justify-center bg-white rounded-full hover:scale-105 transition-transform">
                <span class="icon-plus text-black text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full">
            <span class="text-[11px] text-spotify-text-gray min-w-[32px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full group cursor-pointer relative">
                <div class="absolute inset-y-0 left-0 bg-white group-hover:bg-spotify-green rounded-full w-0"></div>
            </div>
            <span class="text-[11px] text-spotify-text-gray min-w-[32px]">0:00</span>
        </div>
    </div>

    <!-- Volume/Extra Controls -->
    <div class="flex items-center justify-end gap-3 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-toast-info text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full group cursor-pointer relative">
                <div class="absolute inset-y-0 left-0 bg-white group-hover:bg-spotify-green rounded-full w-2/3"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
