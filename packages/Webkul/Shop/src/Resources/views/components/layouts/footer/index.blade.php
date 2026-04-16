<div class="h-[90px] bg-spotify-black border-t border-white/5 px-4 flex items-center justify-between z-50">
    <!-- Product Info (Left) -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg flex items-center justify-center">
            <span class="icon-product text-spotify-text-gray text-2xl"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer line-clamp-1">Welcome to Bagisto</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Explore Products</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-spotify-green cursor-pointer ml-2"></span>
    </div>

    <!-- Controls (Center) -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6 text-spotify-text-gray">
            <span class="icon-compare text-xl hover:text-white cursor-pointer"></span>
            <span class="icon-arrow-left text-2xl hover:text-white cursor-pointer"></span>
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-black hover:scale-105 transition-transform cursor-pointer">
                <span class="icon-arrow-right ml-1"></span>
            </div>
            <span class="icon-arrow-right text-2xl hover:text-white cursor-pointer"></span>
            <span class="icon-sort text-xl hover:text-white cursor-pointer"></span>
        </div>

        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="h-1 flex-1 bg-spotify-hover rounded-full overflow-hidden group cursor-pointer">
                <div class="h-full bg-white group-hover:bg-spotify-green w-[30%]"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume/Tools (Right) -->
    <div class="flex items-center gap-3 w-[30%] justify-end text-spotify-text-gray">
        <span class="icon-listing text-lg hover:text-white cursor-pointer"></span>
        <span class="icon-users text-lg hover:text-white cursor-pointer"></span>
        <div class="flex items-center gap-2">
            <span class="icon-support text-lg hover:text-white cursor-pointer"></span>
            <div class="w-[93px] h-1 bg-spotify-hover rounded-full overflow-hidden group cursor-pointer">
                <div class="h-full bg-white group-hover:bg-spotify-green w-[70%]"></div>
            </div>
        </div>
        <span class="icon-eye text-lg hover:text-white cursor-pointer"></span>
    </div>
</div>
