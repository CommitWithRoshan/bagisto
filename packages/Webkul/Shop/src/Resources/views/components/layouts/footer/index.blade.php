{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20">
    <!-- Now Playing / Product Preview (Left) -->
    <div class="flex items-center gap-4 w-1/3">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-md overflow-hidden flex-shrink-0">
            <div class="w-full h-full flex items-center justify-center text-spotify-gray">
                <span class="icon-product text-2xl"></span>
            </div>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">@lang('shop::app.components.layouts.footer.newsletter-text')</span>
            <span class="text-spotify-gray text-xs hover:underline cursor-pointer truncate">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</span>
        </div>
        <span class="icon-heart text-spotify-gray hover:text-spotify-green cursor-pointer ml-2 transition-colors"></span>
    </div>

    <!-- Playback Controls (Center) -->
    <div class="flex flex-col items-center gap-2 w-1/3">
        <div class="flex items-center gap-6">
            <span class="icon-sort text-spotify-gray hover:text-white cursor-pointer transition-colors"></span>
            <span class="icon-arrow-left text-xl text-spotify-gray hover:text-white cursor-pointer transition-colors"></span>
            <button class="bg-white rounded-full p-2 hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-black text-xl translate-x-0.5"></span>
            </button>
            <span class="icon-arrow-right text-xl text-spotify-gray hover:text-white cursor-pointer transition-colors"></span>
            <span class="icon-double-arrow text-spotify-gray hover:text-white cursor-pointer transition-colors rotate-180"></span>
        </div>
        <div class="flex items-center gap-2 w-full max-w-md">
            <span class="text-[10px] text-spotify-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-1/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow hidden group-hover:block"></div>
            </div>
            <span class="text-[10px] text-spotify-gray">3:45</span>
        </div>
    </div>

    <!-- Volume & Utilities (Right) -->
    <div class="flex items-center justify-end gap-4 w-1/3 text-spotify-gray">
        <span class="icon-listing hover:text-white cursor-pointer transition-colors"></span>
        <span class="icon-support hover:text-white cursor-pointer transition-colors"></span>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-hamburger rotate-90 text-sm"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-2/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute left-2/3 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow hidden group-hover:block"></div>
            </div>
        </div>
        <span class="icon-grid-view hover:text-white cursor-pointer transition-colors"></span>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
