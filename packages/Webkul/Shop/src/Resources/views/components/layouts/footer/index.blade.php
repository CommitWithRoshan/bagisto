{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-white/10 px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Left: Now Playing (Product Preview Placeholder) -->
    <div class="flex items-center gap-4 w-[30%] max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg flex-shrink-0 overflow-hidden">
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-spotify-green/20 to-black">
                <span class="icon-product text-2xl text-spotify-green"></span>
            </div>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">@lang('shop::app.components.layouts.header.desktop.bottom.bagisto')</span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer hover:text-white transition-colors">Spotify Theme</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Center: Player Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl rotate-90 inline-block"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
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
        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-spotify-text-gray text-xs">0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full group cursor-pointer">
                <div class="h-full w-1/3 bg-white group-hover:bg-spotify-green rounded-full relative">
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full hidden group-hover:block shadow-lg"></div>
                </div>
            </div>
            <span class="text-spotify-text-gray text-xs">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%] max-md:w-full max-md:justify-center text-spotify-text-gray">
        <button class="hover:text-white transition-colors">
            <span class="icon-eye text-xl"></span>
        </button>
        <button class="hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <div class="flex items-center gap-2 group w-32">
            <span class="icon-support text-xl"></span>
            <div class="flex-1 h-1 bg-white/10 rounded-full group cursor-pointer">
                <div class="h-full w-3/4 bg-white group-hover:bg-spotify-green rounded-full relative">
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full hidden group-hover:block shadow-lg"></div>
                </div>
            </div>
        </div>
        <button class="hover:text-white transition-colors">
            <span class="icon-double-arrow text-xl rotate-45 inline-block"></span>
        </button>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
