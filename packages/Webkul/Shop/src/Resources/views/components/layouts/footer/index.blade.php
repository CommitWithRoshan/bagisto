<div class="h-24 bg-black border-t border-white/5 px-4 flex items-center justify-between sticky bottom-0 z-20">
    <!-- Now Playing Placeholder -->
    <div class="flex items-center gap-4 w-1/3">
        <div class="w-14 h-14 bg-spotify-hover rounded shadow-lg overflow-hidden flex-shrink-0">
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-spotify-card to-spotify-black">
                <span class="icon-product text-2xl text-spotify-text-gray"></span>
            </div>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Product Name</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Category Name</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-lg"></span>
        </button>
    </div>

    <!-- Player Controls -->
    <div class="flex flex-col items-center gap-2 max-w-xl w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors rotate-180">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="w-8 h-8 bg-white rounded-full flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-black text-lg ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full text-[10px] text-spotify-text-gray">
            <span>0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full group cursor-pointer relative">
                <div class="absolute left-0 top-0 h-full w-1/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md"></div>
            </div>
            <span>3:45</span>
        </div>
    </div>

    <!-- Volume/Utility Controls -->
    <div class="flex items-center justify-end gap-3 w-1/3">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-lg"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-lg"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-white/10 rounded-full group cursor-pointer relative">
                <div class="absolute left-0 top-0 h-full w-2/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</div>
