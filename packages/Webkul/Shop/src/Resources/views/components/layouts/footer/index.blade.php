{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-white/10 px-4 flex items-center justify-between z-20 sticky bottom-0 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Left: Now Playing -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px] max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0">
            <span class="icon-product text-white text-3xl flex items-center justify-center h-full"></span>
        </div>

        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">Product Name Placeholder</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Brand/Category</span>
        </div>

        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Center: Media Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full max-md:max-w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-sort text-xl"></span>
            </button>

            <button class="text-white hover:scale-110 transition-all">
                <span class="icon-arrow-left text-2xl"></span>
            </button>

            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-all">
                <span class="icon-arrow-right text-lg ml-0.5"></span>
            </button>

            <button class="text-white hover:scale-110 transition-all">
                <span class="icon-arrow-right text-2xl"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-toast-done text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full">
            <span class="text-xs text-spotify-text-gray">0:00</span>
            <div class="h-1 flex-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-[30%] bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute top-1/2 left-[30%] -translate-y-1/2 w-3 h-3 bg-white rounded-full hidden group-hover:block shadow-lg"></div>
            </div>
            <span class="text-xs text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center gap-4 w-[30%] justify-end max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-xl"></span>
        </button>

        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-support text-xl"></span>
        </button>

        <div class="flex items-center gap-2 w-32">
            <span class="icon-toast-info text-spotify-text-gray text-xl"></span>
            <div class="h-1 flex-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-[70%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
