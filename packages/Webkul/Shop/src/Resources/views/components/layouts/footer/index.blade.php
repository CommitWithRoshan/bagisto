{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="fixed bottom-0 left-0 right-0 h-24 bg-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-y-4">
    <!-- Now Playing -->
    <div class="flex items-center gap-x-4 w-1/3 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg flex items-center justify-center text-spotify-text-gray">
            <span class="icon-product text-3xl"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer">Product Name Preview</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Category Name</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Player Controls -->
    <div class="flex flex-col items-center w-1/3 max-md:w-full">
        <div class="flex items-center gap-x-6 mb-2">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center hover:scale-105 transition-all">
                <span class="icon-arrow-right text-xl ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="w-full flex items-center gap-x-2">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-1/3 bg-white rounded-full group-hover:bg-spotify-green transition-colors"></div>
                <div class="absolute top-1/2 left-1/3 -translate-y-1/2 -translate-x-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 shadow-md transition-opacity"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">9:99</span>
        </div>
    </div>

    <!-- Volume/Misc Controls -->
    <div class="flex items-center justify-end gap-x-4 w-1/3 max-md:w-full">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-eye text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-xl"></span>
        </button>
        <div class="flex items-center gap-x-2 w-32">
            <span class="icon-support text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute top-0 left-0 h-full w-2/3 bg-white rounded-full group-hover:bg-spotify-green transition-colors"></div>
            </div>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-grid-view text-xl"></span>
        </button>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
