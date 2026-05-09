{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<div class="h-24 bg-black border-t border-white/5 px-4 flex items-center justify-between z-20">
    <!-- Now Playing (Product Preview) -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg overflow-hidden shrink-0">
            <span class="icon-product text-3xl text-spotify-text-gray flex h-full items-center justify-center"></span>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Select a Product</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Explore our catalog</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Player Controls -->
    <div class="flex flex-col items-center gap-2 w-[40%]">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="bg-white text-black w-8 h-8 rounded-full flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-xl ml-1"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>

        <div class="w-full flex items-center gap-2 max-w-md">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-0 bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute top-1/2 -translate-y-1/2 left-0 w-3 h-3 bg-white rounded-full shadow-md hidden group-hover:block"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%] text-spotify-text-gray">
        <button class="hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-tick text-xl"></span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-2/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
