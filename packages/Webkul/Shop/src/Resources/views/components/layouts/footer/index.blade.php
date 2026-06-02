{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-white/5 px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Now Playing / Product Preview (Left) -->
    <div class="flex items-center gap-4 w-1/3 min-w-0 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded flex-shrink-0">
            <span class="icon-product text-4xl text-spotify-text-gray flex items-center justify-center h-full"></span>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Product Name</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Category Name</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls (Center) -->
    <div class="flex flex-col items-center gap-2 w-1/3 max-md:w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow rotate-180 text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-all">
                <span class="icon-arrow-right text-sm ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-md">
            <span class="text-spotify-text-gray text-xs">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden relative group cursor-pointer">
                <div class="absolute left-0 top-0 bottom-0 bg-white group-hover:bg-spotify-green w-1/3"></div>
            </div>
            <span class="text-spotify-text-gray text-xs">3:45</span>
        </div>
    </div>

    <!-- Volume / Utils (Right) -->
    <div class="flex items-center gap-4 w-1/3 justify-end max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-support text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden relative cursor-pointer">
                <div class="absolute left-0 top-0 bottom-0 bg-white group-hover:bg-spotify-green w-1/2"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
