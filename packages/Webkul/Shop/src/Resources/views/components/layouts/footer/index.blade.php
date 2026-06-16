{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-[90px] bg-black border-t border-white/5 px-4 flex items-center justify-between">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px]">
        <div class="w-14 h-14 bg-spotify-card rounded flex items-center justify-center overflow-hidden shrink-0">
            <span class="icon-product text-3xl text-spotify-text-gray"></span>
        </div>

        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">Product Name</span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">Category</span>
        </div>

        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Media Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-double-arrow text-xl rotate-180"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-left text-2xl"></span>
            </button>

            <button class="w-8 h-8 flex items-center justify-center bg-white text-black rounded-full hover:scale-105 transition-all">
                <span class="icon-arrow-right text-sm ltr:ml-0.5"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-2xl"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-xs text-spotify-text-gray min-w-[40px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full group cursor-pointer relative">
                <div class="absolute inset-y-0 left-0 w-1/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-xs text-spotify-text-gray min-w-[40px]">0:00</span>
        </div>
    </div>

    <!-- Auxiliary Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-compare text-xl"></span>
        </button>

        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-xl"></span>
        </button>

        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full group cursor-pointer relative">
                <div class="absolute inset-y-0 left-0 w-2/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
