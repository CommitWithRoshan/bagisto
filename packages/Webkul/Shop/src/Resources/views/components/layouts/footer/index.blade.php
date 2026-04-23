<footer class="fixed bottom-0 left-0 right-0 h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20">
    <!-- Now Playing -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded flex items-center justify-center">
            <span class="icon-product text-spotify-text-gray text-2xl"></span>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium truncate hover:underline cursor-pointer">Selected Product</span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">Brand Name</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-white transition-colors cursor-pointer text-lg"></span>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <span class="icon-sort text-spotify-text-gray hover:text-white text-lg cursor-pointer"></span>
            <span class="icon-arrow-left text-spotify-text-gray hover:text-white text-2xl cursor-pointer"></span>
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center hover:scale-105 transition-transform cursor-pointer">
                <span class="icon-plus text-black text-xl"></span>
            </div>
            <span class="icon-arrow-right text-spotify-text-gray hover:text-white text-2xl cursor-pointer"></span>
            <span class="icon-double-arrow text-spotify-text-gray hover:text-white text-lg cursor-pointer"></span>
        </div>
        <div class="flex items-center gap-2 w-full">
            <span class="text-spotify-text-gray text-[10px]">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-0 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-spotify-text-gray text-[10px]">0:00</span>
        </div>
    </div>

    <!-- Volume/Tools -->
    <div class="flex items-center gap-3 w-[30%] justify-end">
        <span class="icon-listing text-spotify-text-gray hover:text-white text-lg cursor-pointer"></span>
        <span class="icon-users text-spotify-text-gray hover:text-white text-lg cursor-pointer"></span>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-spotify-text-gray text-lg"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-1/2 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>
