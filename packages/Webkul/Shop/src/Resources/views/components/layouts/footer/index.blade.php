<footer class="h-[90px] bg-black border-t border-white/5 px-4 flex items-center justify-between">
    <!-- Now Playing -->
    <div class="flex items-center gap-x-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0">
            <span class="icon-product text-4xl text-spotify-text-gray flex items-center justify-center h-full"></span>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">Product Name</span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">Brand / Category</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Media Controls -->
    <div class="flex flex-col items-center gap-y-2 max-w-[40%] w-full">
        <div class="flex items-center gap-x-6 text-spotify-text-gray">
            <button class="hover:text-white transition-colors">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="hover:text-white transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-lg ml-0.5"></span>
            </button>
            <button class="hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="hover:text-white transition-colors text-spotify-green">
                <span class="icon-tick text-xl font-bold"></span>
            </button>
        </div>

        <div class="flex items-center gap-x-2 w-full">
            <span class="text-xs text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-[30%] bg-white rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute left-[30%] top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-lg"></div>
            </div>
            <span class="text-xs text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume / Utility -->
    <div class="flex items-center justify-end gap-x-4 w-[30%] text-spotify-text-gray">
        <button class="hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="hover:text-white transition-colors">
            <span class="icon-users text-xl"></span>
        </button>
        <div class="flex items-center gap-x-2 w-32">
            <span class="icon-support text-xl"></span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-[70%] bg-white rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute left-[70%] top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-lg"></div>
            </div>
        </div>
    </div>
</footer>
