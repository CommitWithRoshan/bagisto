<footer class="h-24 bg-black border-t border-white/5 px-4 flex items-center justify-between z-30">
    <!-- Now Playing -->
    <div class="flex items-center gap-x-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded-md flex items-center justify-center shrink-0">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>

        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Product Title</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Merchant Name</span>
        </div>

        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-y-2">
        <div class="flex items-center gap-x-6 text-spotify-text-gray">
            <button class="hover:text-white transition-all">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="hover:text-white transition-all scale-x-[-1]">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center hover:scale-105 transition-all">
                <span class="icon-arrow-right text-xl ml-1"></span>
            </button>
            <button class="hover:text-white transition-all">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="hover:text-white transition-all">
                <span class="icon-listing text-xl"></span>
            </button>
        </div>

        <div class="w-full flex items-center gap-x-2 text-[11px] text-spotify-text-gray">
            <span>0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute inset-0 bg-white/30 rounded-full group-hover:bg-spotify-green"></div>
                <div class="absolute top-1/2 -translate-y-1/2 -right-1 w-3 h-3 bg-white rounded-full shadow-lg opacity-0 group-hover:opacity-100"></div>
            </div>
            <span>0:00</span>
        </div>
    </div>

    <!-- Volume & Extra Controls -->
    <div class="flex items-center justify-end gap-x-4 w-[30%] text-spotify-text-gray">
        <button class="hover:text-white transition-all">
            <span class="icon-eye text-xl"></span>
        </button>
        <button class="hover:text-white transition-all">
            <span class="icon-hamburger text-xl"></span>
        </button>
        <button class="hover:text-white transition-all">
            <span class="icon-support text-xl"></span>
        </button>

        <div class="flex items-center gap-x-2 w-32">
            <span class="icon-flate-rate text-xl"></span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute inset-0 bg-white/30 rounded-full group-hover:bg-spotify-green w-[70%]"></div>
            </div>
        </div>
    </div>
</footer>
