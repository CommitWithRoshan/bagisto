<footer class="h-24 bg-black border-t border-white/5 px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Now Playing Placeholder (Left) -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px] max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg overflow-hidden flex-shrink-0">
            <div class="w-full h-full dark-shimmer"></div>
        </div>

        <div class="flex flex-col min-w-0">
            <div class="h-4 w-32 dark-shimmer rounded mb-2"></div>
            <div class="h-3 w-20 dark-shimmer rounded"></div>
        </div>

        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls (Center) -->
    <div class="flex flex-col items-center max-w-[40%] w-full max-md:max-w-full">
        <div class="flex items-center gap-6 mb-2">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-lg rotate-90 inline-block"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>

            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-sm ml-0.5"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>

            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-lg"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full">
            <span class="text-[11px] text-spotify-text-gray min-w-[32px] text-right font-medium">0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-[30%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-[11px] text-spotify-text-gray min-w-[32px] font-medium">3:45</span>
        </div>
    </div>

    <!-- Volume/Utility Controls (Right) -->
    <div class="flex items-center justify-end gap-3 w-[30%] min-w-[180px] max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>

        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>

        <div class="flex items-center gap-2 w-32">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-support text-xl"></span>
            </button>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-[70%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>

        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-double-arrow text-xl rotate-45 inline-block"></span>
        </button>
    </div>
</footer>
