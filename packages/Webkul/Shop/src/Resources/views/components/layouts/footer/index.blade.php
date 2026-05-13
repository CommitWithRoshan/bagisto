{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-white/10 px-4 flex items-center justify-between z-20">
    <!-- Now Playing / Product Info -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex items-center justify-center">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Select a Product</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Featured Collection</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Media Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-all">
                <span class="icon-arrow-right text-lg"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full">
            <span class="text-xs text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white rounded-full w-0 group-hover:bg-spotify-green"></div>
            </div>
            <span class="text-xs text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Volume / Utilities -->
    <div class="flex items-center justify-end gap-4 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-truck text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white rounded-full w-full group-hover:bg-spotify-green"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
