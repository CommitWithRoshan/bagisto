{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-md:h-auto max-md:py-4 max-md:flex-col max-md:gap-4">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px] max-md:w-full">
        <div class="w-14 h-14 bg-spotify-hover rounded flex-shrink-0 overflow-hidden shadow-lg">
             <div class="w-full h-full flex items-center justify-center text-spotify-text-gray">
                <span class="icon-product text-2xl"></span>
            </div>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-bold truncate hover:underline cursor-pointer">Product Name Placeholder</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Category Name</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-lg"></span>
        </button>
    </div>

    <!-- Media Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full max-md:max-w-full">
        <div class="flex items-center gap-6 mb-2">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-lg"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-sm ltr:ml-0.5 rtl:mr-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-lg"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full px-4">
            <span class="text-[10px] text-spotify-text-gray min-w-[24px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full bg-white group-hover:bg-spotify-green rounded-full" style="width: 30%"></div>
                <div class="absolute top-1/2 -translate-y-1/2 left-[30%] w-3 h-3 bg-white rounded-full shadow hidden group-hover:block -translate-x-1/2"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[24px]">3:45</span>
        </div>
    </div>

    <!-- Volume & Utility -->
    <div class="flex items-center justify-end gap-3 w-[30%] max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
             <span class="icon-listing text-lg"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
             <span class="icon-support text-lg"></span>
        </button>
        <div class="flex items-center gap-2 w-32 group cursor-pointer">
             <span class="icon-support text-lg text-spotify-text-gray"></span>
             <div class="flex-1 h-1 bg-spotify-hover rounded-full relative">
                 <div class="absolute top-0 left-0 h-full bg-white group-hover:bg-spotify-green rounded-full" style="width: 70%"></div>
                 <div class="absolute top-1/2 -translate-y-1/2 left-[70%] w-3 h-3 bg-white rounded-full shadow hidden group-hover:block -translate-x-1/2"></div>
             </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
