{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-[30%] min-w-0 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0">
            <div class="w-full h-full flex items-center justify-center text-spotify-text-gray">
                <span class="icon-product text-2xl"></span>
            </div>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">
                Select a Product
            </span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">
                Music Store
            </span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Media Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2 max-md:max-w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all scale-x-[-1]">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="w-8 h-8 flex items-center justify-center bg-white rounded-full text-black hover:scale-105 transition-all">
                <span class="icon-arrow-right text-xl ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-compare text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white rounded-full w-0 group-hover:bg-spotify-green"></div>
                <div class="absolute top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%] max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-sort text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full bg-white rounded-full w-[70%] group-hover:bg-spotify-green"></div>
                <div class="absolute left-[70%] top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
