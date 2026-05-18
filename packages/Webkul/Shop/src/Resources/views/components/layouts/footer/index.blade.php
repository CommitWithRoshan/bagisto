{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-lg:h-auto max-lg:flex-col max-lg:py-4">
    <!-- Left: Now Playing (Product Preview Placeholder) -->
    <div class="flex items-center gap-4 w-1/3 max-lg:w-full max-lg:mb-4">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg flex items-center justify-center">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white text-sm font-bold hover:underline cursor-pointer">Featured Product</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer hover:text-white transition-all">Shop Collection</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-white cursor-pointer ml-2"></span>
    </div>

    <!-- Center: Playback Controls (Store Navigation) -->
    <div class="flex flex-col items-center gap-2 w-1/3 max-lg:w-full">
        <div class="flex items-center gap-6">
            <span class="icon-compare text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <span class="icon-arrow-left text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center hover:scale-105 transition-all">
                <span class="icon-arrow-right text-black text-xs ltr:ml-0.5"></span>
            </button>
            <span class="icon-arrow-right text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <span class="icon-sort text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
        </div>
        <div class="flex items-center gap-2 w-full max-w-md">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white group-hover:bg-spotify-green w-1/3 rounded-full transition-colors"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full hidden group-hover:block shadow-md"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-1/3 max-lg:w-full max-lg:justify-center">
        <span class="icon-eye text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <span class="icon-listing text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <div class="flex items-center gap-2 group w-32">
            <span class="icon-support text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white group-hover:bg-spotify-green w-2/3 rounded-full transition-colors"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
