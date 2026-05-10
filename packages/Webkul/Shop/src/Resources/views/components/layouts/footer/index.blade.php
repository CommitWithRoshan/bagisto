{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Left: Now Playing (Product Preview) -->
    <div class="flex items-center gap-4 w-[30%] max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0">
             <div class="w-full h-full flex items-center justify-center bg-zinc-800 text-spotify-text-gray">
                <span class="icon-product text-2xl"></span>
            </div>
        </div>
        <div class="flex flex-col">
            <span class="text-sm font-bold text-white hover:underline cursor-pointer">@lang('shop::app.components.layouts.footer.footer-content')</span>
            <span class="text-xs text-spotify-text-gray hover:underline hover:text-white cursor-pointer">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-white cursor-pointer ml-2"></span>
    </div>

    <!-- Center: Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <span class="icon-sort text-xl text-spotify-text-gray hover:text-white cursor-pointer" title="Shuffle"></span>
            <span class="icon-arrow-left text-2xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <button class="w-8 h-8 flex items-center justify-center bg-white rounded-full hover:scale-105 transition-all">
                <span class="icon-arrow-right text-black text-xs ml-0.5"></span>
            </button>
            <span class="icon-arrow-right text-2xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <span class="icon-tick text-xl text-spotify-text-gray hover:text-white cursor-pointer" title="Repeat"></span>
        </div>
        <div class="flex items-center gap-2 w-full">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-[30%] bg-white rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute top-1/2 left-[30%] -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%] max-md:w-full max-md:justify-center">
        <span class="icon-listing text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <span class="icon-support text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-toast-done text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-[70%] bg-white rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute top-1/2 left-[70%] -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
        </div>
        <span class="icon-eye text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
