<footer class="h-24 bg-spotify-black border-t border-zinc-900 px-4 flex items-center justify-between z-30">
    <!-- Product Info (Now Playing Style) -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0">
            <img src="{{ bagisto_asset('images/favicon.ico') }}" class="w-full h-full object-contain p-2 grayscale brightness-200" alt="Bagisto">
        </div>
        <div class="min-w-0">
            <p class="text-white font-medium truncate text-sm">{{ core()->getCurrentChannel()->name }}</p>
            <p class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">@lang('shop::app.components.layouts.footer.footer-content')</p>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-spotify-green cursor-pointer ml-2"></span>
    </div>

    <!-- Playback Controls (Mockup) -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6 text-spotify-text-gray">
            <span class="icon-sort text-lg cursor-pointer hover:text-white"></span>
            <span class="icon-arrow-left text-xl cursor-pointer hover:text-white"></span>
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-black hover:scale-105 transition-all cursor-pointer">
                <span class="icon-plus text-xs"></span>
            </div>
            <span class="icon-arrow-right text-xl cursor-pointer hover:text-white"></span>
            <span class="icon-double-arrow text-lg cursor-pointer hover:text-white"></span>
        </div>
        <div class="flex items-center gap-2 w-full">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-zinc-800 rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-[30%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume/Tools (Mockup) -->
    <div class="flex items-center justify-end gap-4 w-[30%] text-spotify-text-gray">
        <span class="icon-listing text-lg cursor-pointer hover:text-white"></span>
        <span class="icon-users text-lg cursor-pointer hover:text-white"></span>
        <div class="flex items-center gap-2 w-32 group cursor-pointer">
            <span class="icon-compare text-lg group-hover:text-white"></span>
            <div class="flex-1 h-1 bg-zinc-800 rounded-full relative">
                <div class="absolute inset-y-0 left-0 w-[70%] bg-white group-hover:bg-spotify-green rounded-full"></div>
            </div>
        </div>
    </div>
</footer>
