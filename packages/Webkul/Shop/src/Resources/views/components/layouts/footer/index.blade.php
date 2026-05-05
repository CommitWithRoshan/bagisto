{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-spotify-black border-t border-white/5 px-4 flex items-center justify-between fixed bottom-0 left-0 right-0 z-20 max-md:h-auto max-md:flex-col max-md:py-4">
    <!-- Now Playing Style Product Preview -->
    <div class="flex items-center gap-4 w-[30%] max-md:w-full max-md:mb-4">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex items-center justify-center shrink-0">
            <span class="icon-product text-3xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate">@lang('shop::app.components.products.card.new')</span>
            <span class="text-spotify-text-gray text-xs truncate">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
        </div>
        <span class="icon-heart text-xl text-spotify-text-gray hover:text-white cursor-pointer ml-2"></span>
    </div>

    <!-- Playback Controls Interface -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <span class="icon-sort text-xl text-spotify-text-gray hover:text-white cursor-pointer rotate-90"></span>
            <span class="icon-arrow-left text-2xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-all cursor-pointer">
                <span class="icon-arrow-right ltr:ml-1"></span>
            </div>
            <span class="icon-arrow-right text-2xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <span class="icon-double-arrow text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>
        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full group cursor-pointer relative">
                <div class="absolute top-0 left-0 h-full w-[30%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Utility Buttons -->
    <div class="flex items-center justify-end gap-4 w-[30%] max-md:w-full max-md:justify-center max-md:mt-4">
        <span class="icon-listing text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <span class="icon-support text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <div class="flex items-center gap-2">
            <span class="icon-flate-rate text-xl text-spotify-text-gray"></span>
            <div class="w-24 h-1 bg-white/10 rounded-full group cursor-pointer relative">
                <div class="absolute top-0 left-0 h-full w-[70%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
