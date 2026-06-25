{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-[90px] bg-black border-t border-white/10 px-4 flex items-center justify-between z-20">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-x-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0">
            <span class="shimmer-dark block w-full h-full"></span>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate">Product Name</span>
            <span class="text-spotify-text-gray text-xs truncate">Brand / Category</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-spotify-green transition-all cursor-pointer ml-2"></span>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-y-2 max-w-[40%] w-full">
        <div class="flex items-center gap-x-6">
            <span class="icon-compare text-xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <span class="icon-arrow-left text-xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center cursor-pointer hover:scale-105 transition-all">
                <span class="icon-arrow-right text-black ml-0.5"></span>
            </div>
            <span class="icon-arrow-right text-xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <span class="icon-double-arrow text-xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
        </div>

        <div class="flex items-center gap-x-2 w-full px-4">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-1/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Utility Controls -->
    <div class="flex items-center justify-end gap-x-4 w-[30%]">
        <span class="icon-listing text-xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
        <span class="icon-support text-xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
        <div class="flex items-center gap-x-2 w-32 group">
            <span class="icon-arrow-up text-xl text-spotify-text-gray group-hover:text-white"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-2/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
