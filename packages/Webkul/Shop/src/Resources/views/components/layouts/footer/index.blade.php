{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="w-full bg-black border-t border-white/10 h-24 z-20 px-4 flex items-center justify-between max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-1/3 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0 shadow-lg">
            <div class="w-full h-full flex items-center justify-center bg-spotify-hover text-spotify-text-gray">
                <span class="icon-product text-2xl"></span>
            </div>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">Product Name</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Category / Brand</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-2 w-1/3 max-md:w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors scale-x-[-1]">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-lg ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="w-full flex items-center gap-2">
            <span class="text-[10px] text-spotify-text-gray w-8 text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white w-1/3 rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray w-8">3:45</span>
        </div>
    </div>

    <!-- Utilities -->
    <div class="flex items-center justify-end gap-4 w-1/3 max-md:w-full">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-sort text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white w-2/3 rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute left-2/3 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
