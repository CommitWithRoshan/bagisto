{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4">
    <!-- Now Playing: Product Preview -->
    <div class="flex items-center w-1/4 max-md:w-full max-md:mb-4">
        <div class="w-14 h-14 rounded-md mr-4 bg-spotify-card overflow-hidden shadow-lg group relative cursor-pointer">
            <div class="w-full h-full shimmer-dark"></div>
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                <span class="icon-arrow-down text-white text-xs"></span>
            </div>
        </div>
        <div class="overflow-hidden">
            <div class="shimmer-dark w-32 h-4 rounded mb-2"></div>
            <div class="shimmer-dark w-24 h-3 rounded"></div>
        </div>
        <span class="icon-heart-fill text-spotify-green text-xl ml-4 cursor-pointer hover:scale-110 transition-transform"></span>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center w-2/4 max-md:w-full">
        <div class="flex items-center gap-6 mb-2">
            <span class="icon-compare text-spotify-text-gray text-xl cursor-pointer hover:text-white transition-colors" title="Shuffle"></span>
            <span class="icon-arrow-left text-white text-2xl cursor-pointer hover:scale-110 transition-transform"></span>

            <div class="bg-white rounded-full p-2.5 cursor-pointer hover:scale-105 transition-transform shadow-lg group">
                <span class="icon-arrow-right text-black text-xl ml-0.5 group-active:scale-90 transition-transform"></span>
            </div>

            <span class="icon-arrow-right text-white text-2xl cursor-pointer hover:scale-110 transition-transform"></span>
            <span class="icon-double-arrow text-spotify-text-gray text-xl cursor-pointer hover:text-white transition-colors" title="Repeat"></span>
        </div>

        <div class="w-full max-w-md flex items-center gap-2">
            <span class="text-[10px] text-spotify-text-gray font-medium min-w-[30px] text-right">0:00</span>
            <div class="flex-1 bg-spotify-hover h-1 rounded-full overflow-hidden group cursor-pointer relative">
                <div class="bg-white group-hover:bg-spotify-green h-full w-0 transition-colors"></div>
                <div class="absolute top-1/2 -translate-y-1/2 left-0 w-3 h-3 bg-white rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray font-medium min-w-[30px]">0:00</span>
        </div>
    </div>

    <!-- Utility Controls -->
    <div class="flex items-center justify-end w-1/4 gap-4 max-md:w-full max-md:justify-center max-md:mt-4">
        <a href="{{ route('shop.checkout.cart.index') }}" class="group relative">
            <span class="icon-cart text-spotify-text-gray text-xl cursor-pointer group-hover:text-white transition-colors"></span>
            <span class="absolute -top-2 -right-2 bg-spotify-green text-black text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-sm">0</span>
        </a>

        <div class="flex items-center gap-2 group w-32">
            <span class="icon-support text-spotify-text-gray text-xl cursor-pointer group-hover:text-white transition-colors"></span>
            <div class="flex-1 bg-spotify-hover h-1 rounded-full overflow-hidden relative cursor-pointer">
                <div class="bg-white group-hover:bg-spotify-green h-full w-2/3 transition-colors"></div>
            </div>
        </div>

        <span class="icon-grid-view text-spotify-text-gray text-xl cursor-pointer hover:text-white transition-colors"></span>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
