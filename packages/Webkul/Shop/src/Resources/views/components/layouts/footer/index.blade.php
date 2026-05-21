<footer class="h-24 bg-black border-t border-white/10 px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Now Playing Placeholder -->
    <div class="flex items-center gap-4 w-1/3 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded flex-shrink-0 flex items-center justify-center">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium truncate">Select a Product</span>
            <span class="text-spotify-text-gray text-xs truncate">Bagisto Store</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-2 w-1/3 max-md:w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl rotate-90 inline-block"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-md">
            <span class="text-xs text-spotify-text-gray">0:00</span>
            <div class="h-1 flex-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 bg-white group-hover:bg-spotify-green rounded-full" style="width: 30%"></div>
            </div>
            <span class="text-xs text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume/Aux Controls -->
    <div class="flex items-center justify-end gap-4 w-1/3 max-md:w-full max-md:justify-center text-spotify-text-gray">
        <button class="hover:text-white transition-colors">
            <span class="icon-eye text-xl"></span>
        </button>
        <button class="hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-xl"></span>
            <div class="h-1 flex-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 bg-white group-hover:bg-spotify-green rounded-full" style="width: 70%"></div>
            </div>
        </div>
    </div>
</footer>
