{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-[90px] bg-spotify-black border-t border-white/5 px-4 flex items-center justify-between z-20">
    <!-- Now Playing Product -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden shadow-lg">
            <span class="icon-product text-3xl text-spotify-text-gray flex items-center justify-center h-full"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer">Product Name</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Category Name</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-white cursor-pointer ml-2"></span>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <span class="icon-compare text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <span class="icon-arrow-left text-spotify-text-gray hover:text-white cursor-pointer text-2xl"></span>
            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center cursor-pointer hover:scale-105 transition-all">
                <span class="icon-arrow-right text-spotify-black text-xl ltr:ml-1"></span>
            </div>
            <span class="icon-arrow-right text-spotify-text-gray hover:text-white cursor-pointer text-2xl"></span>
            <span class="icon-sort text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
        </div>
        <div class="flex items-center gap-2 w-full">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group">
                <div class="absolute top-0 left-0 h-full bg-white rounded-full group-hover:bg-spotify-green" style="width: 30%"></div>
                <div class="absolute top-1/2 left-[30%] -translate-y-1/2 w-3 h-3 bg-white rounded-full hidden group-hover:block shadow-md"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume & Utility -->
    <div class="flex items-center justify-end gap-4 w-[30%] text-spotify-text-gray">
        <span class="icon-listing hover:text-white cursor-pointer text-xl"></span>
        <span class="icon-support hover:text-white cursor-pointer text-xl"></span>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-toast-info hover:text-white cursor-pointer text-xl"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group">
                <div class="absolute top-0 left-0 h-full bg-white rounded-full group-hover:bg-spotify-green" style="width: 70%"></div>
                <div class="absolute top-1/2 left-[70%] -translate-y-1/2 w-3 h-3 bg-white rounded-full hidden group-hover:block shadow-md"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
