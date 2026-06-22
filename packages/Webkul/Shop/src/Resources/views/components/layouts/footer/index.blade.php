{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="bg-black border-t border-white/5 p-4 flex items-center justify-between min-h-[90px]">
    <!-- Left: Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-[30%] overflow-hidden">
        <div class="w-14 h-14 bg-spotify-surface rounded shadow-lg flex-shrink-0 flex items-center justify-center">
            <span class="icon-product text-3xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-sm font-bold text-white truncate hover:underline cursor-pointer">
                @lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')
            </span>
            <span class="text-xs text-spotify-text-gray truncate hover:underline cursor-pointer">
                Bagisto Ecommerce
            </span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Center: Playback Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left-stylish text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-sm"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right-stylish text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="w-full flex items-center gap-2">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-[15%] bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute top-1/2 left-[15%] -translate-y-1/2 -translate-x-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-truck text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-[70%] bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute top-1/2 left-[70%] -translate-y-1/2 -translate-x-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-eye text-xl"></span>
        </button>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
