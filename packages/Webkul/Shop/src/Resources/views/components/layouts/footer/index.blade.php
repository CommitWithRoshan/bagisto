{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="fixed bottom-0 left-0 right-0 h-24 bg-spotify-black border-t border-spotify-hover px-4 z-30">
    <div class="flex items-center justify-between h-full max-w-[100vw]">
        <!-- Product Info (Playback style) -->
        <div class="flex items-center gap-4 w-[30%] min-w-[180px]">
            <div class="w-14 h-14 bg-spotify-card rounded flex items-center justify-center text-spotify-text-gray overflow-hidden shadow-lg">
                <span class="icon-product text-2xl"></span>
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">Product Name</span>
                <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer truncate">Category Name</span>
            </div>
            <button class="text-spotify-text-gray hover:text-spotify-green transition-colors ml-2">
                <span class="icon-heart text-xl"></span>
            </button>
        </div>

        <!-- Controls (Playback style) -->
        <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
            <div class="flex items-center gap-6">
                <button class="text-spotify-text-gray hover:text-white transition-colors">
                    <span class="icon-compare text-xl rotate-90"></span>
                </button>
                <button class="text-spotify-text-gray hover:text-white transition-colors">
                    <span class="icon-arrow-left text-2xl"></span>
                </button>
                <button class="w-8 h-8 flex items-center justify-center bg-white text-black rounded-full hover:scale-105 transition-transform shadow-md">
                    <span class="icon-plus text-xl"></span>
                </button>
                <button class="text-spotify-text-gray hover:text-white transition-colors">
                    <span class="icon-arrow-right text-2xl"></span>
                </button>
                <button class="text-spotify-text-gray hover:text-white transition-colors">
                    <span class="icon-listing text-xl"></span>
                </button>
            </div>
            <div class="flex items-center gap-2 w-full max-w-md">
                <span class="text-spotify-text-gray text-[10px]">0:00</span>
                <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden group cursor-pointer relative">
                    <div class="absolute inset-0 bg-spotify-green w-1/3 group-hover:bg-spotify-green transition-colors"></div>
                </div>
                <span class="text-spotify-text-gray text-[10px]">4:00</span>
            </div>
        </div>

        <!-- Extra Actions (Playback style) -->
        <div class="flex items-center justify-end gap-4 w-[30%] min-w-[180px]">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-eye text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-listing text-xl"></span>
            </button>
            <div class="flex items-center gap-2 w-32">
                <span class="icon-support text-lg text-spotify-text-gray"></span>
                <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden group cursor-pointer relative">
                    <div class="absolute inset-0 bg-white w-2/3 group-hover:bg-spotify-green transition-colors"></div>
                </div>
            </div>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-camera text-xl"></span>
            </button>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
