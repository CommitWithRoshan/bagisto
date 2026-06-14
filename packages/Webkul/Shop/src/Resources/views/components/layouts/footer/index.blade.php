{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<div class="h-[90px] bg-spotify-black border-t border-white/5 px-4 flex items-center justify-between">
    <!-- Now Playing -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px]">
        <div class="w-14 h-14 bg-spotify-surface rounded shadow-lg overflow-hidden flex-shrink-0">
            <span class="shimmer-dark w-full h-full block"></span>
        </div>
        <div class="flex flex-col truncate">
            <span class="text-white text-sm font-bold truncate hover:underline cursor-pointer">@lang('shop::app.components.products.card.new')</span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">Bagisto Ecommerce</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl rotate-90 inline-block"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left-stylish text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-lg"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right-stylish text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-toast-done text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white group-hover:bg-spotify-green rounded-full w-[30%]"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">3:45</span>
        </div>
    </div>

    <!-- Volume/Utility -->
    <div class="flex items-center justify-end gap-3 w-[30%] min-w-[180px]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-24">
            <span class="icon-支援 text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white group-hover:bg-spotify-green rounded-full w-[70%]"></div>
            </div>
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
