<footer class="bg-black border-t border-white/5 px-4 py-3 min-h-[90px] flex items-center justify-between">
    <!-- Now Playing Placeholder -->
    <div class="flex items-center gap-4 min-w-[180px] w-1/3">
        <div class="w-14 h-14 bg-spotify-hover rounded shadow-md overflow-hidden flex items-center justify-center">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col">
            <div class="text-sm font-bold text-white hover:underline cursor-pointer">Product Name</div>
            <div class="text-xs text-spotify-text-gray hover:text-white hover:underline cursor-pointer">Category</div>
        </div>
        <div class="flex gap-4 ml-2">
            <span class="icon-heart text-xl text-spotify-text-gray hover:text-spotify-green cursor-pointer transition-colors"></span>
        </div>
    </div>

    <!-- Player Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[722px] w-2/5">
        <div class="flex items-center gap-6">
            <span class="icon-sort text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <span class="icon-arrow-left text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center cursor-pointer hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-black ml-1"></span>
            </div>
            <span class="icon-arrow-right text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <span class="icon-compare text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>
        <div class="flex items-center gap-2 w-full">
            <span class="text-[11px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-1/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute top-1/2 left-1/3 -translate-y-1/2 -translate-x-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-lg"></div>
            </div>
            <span class="text-[11px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume & Extras -->
    <div class="flex items-center justify-end gap-3 min-w-[180px] w-1/3">
        <span class="icon-listing text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <span class="icon-support text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-truck text-xl text-spotify-text-gray group-hover:text-white"></span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative cursor-pointer">
                 <div class="absolute inset-y-0 left-0 w-2/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
                 <div class="absolute top-1/2 left-2/3 -translate-y-1/2 -translate-x-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-lg"></div>
            </div>
        </div>
    </div>
</footer>
