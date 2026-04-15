{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="fixed bottom-0 left-0 right-0 bg-black h-24 px-4 flex items-center justify-between z-50 text-spotify-text-gray">
    <!-- Product Details -->
    <div class="flex items-center gap-x-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg flex items-center justify-center">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white font-medium text-sm hover:underline cursor-pointer">Product Name</span>
            <span class="text-xs hover:underline cursor-pointer">Brand/Category</span>
        </div>
        <span class="icon-heart text-xl ml-2 cursor-pointer hover:text-spotify-green transition-all"></span>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-y-2">
        <div class="flex items-center gap-x-6 text-xl">
            <span class="icon-sort text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <span class="icon-arrow-left text-2xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center cursor-pointer hover:scale-105 transition-all">
                <span class="icon-tick text-black text-xs"></span>
            </div>
            <span class="icon-arrow-right text-2xl text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <span class="icon-double-arrow text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
        </div>
        <div class="flex items-center gap-x-2 w-full text-xs">
            <span>0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-1/3 bg-white group-hover:bg-spotify-green rounded-full transition-all"></div>
            </div>
            <span>3:45</span>
        </div>
    </div>

    <!-- Volume & Other Controls -->
    <div class="flex items-center justify-end gap-x-4 w-[30%] text-xl">
        <span class="icon-listing text-sm text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
        <span class="icon-support text-sm text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
        <div class="flex items-center gap-x-2 w-32">
            <span class="icon-support text-sm text-spotify-text-gray hover:text-white transition-all cursor-pointer"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-2/3 bg-white group-hover:bg-spotify-green rounded-full transition-all"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
