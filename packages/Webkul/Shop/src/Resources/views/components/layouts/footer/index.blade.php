{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-black border-t border-white/5 flex items-center px-4 z-20 max-md:h-auto max-md:py-4 max-md:flex-col max-md:gap-4">
    <!-- Playback Info (Product Info) -->
    <div class="flex items-center w-1/3 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden mr-4">
            <span class="icon-product text-3xl text-spotify-text-gray flex items-center justify-center h-full"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white text-sm font-bold hover:underline cursor-pointer">Enjoy Shopping</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Bagisto Spotify Edition</span>
        </div>
        <button class="ml-4 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls (Main Call to Action) -->
    <div class="flex flex-col items-center w-1/3 max-md:w-full">
        <div class="flex items-center gap-6 mb-2 text-spotify-text-gray">
            <span class="icon-compare text-xl hover:text-white cursor-pointer transition-colors"></span>
            <span class="icon-arrow-left-stylish text-2xl hover:text-white cursor-pointer transition-colors"></span>
            <button class="bg-white text-black p-2 rounded-full hover:scale-105 transition-transform">
                <span class="icon-tick text-2xl"></span>
            </button>
            <span class="icon-arrow-right-stylish text-2xl hover:text-white cursor-pointer transition-colors"></span>
            <span class="icon-sort text-xl hover:text-white cursor-pointer transition-colors"></span>
        </div>
        <div class="w-full flex items-center gap-2">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-white/20 rounded-full relative group cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-1/3 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">9:99</span>
        </div>
    </div>

    <!-- Volume / Device Controls -->
    <div class="flex items-center justify-end w-1/3 gap-3 max-md:w-full max-md:justify-center">
        <span class="icon-listing text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <span class="icon-support text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        <div class="flex items-center gap-2 group">
            <span class="icon-eye text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <div class="w-24 h-1 bg-white/20 rounded-full relative cursor-pointer">
                <div class="absolute left-0 top-0 h-full w-1/2 bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
