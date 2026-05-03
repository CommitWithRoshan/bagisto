<footer class="h-24 bg-black px-4 flex items-center justify-between z-20 max-sm:h-auto max-sm:flex-col max-sm:py-4 max-sm:gap-4">
    <!-- Now Playing / Product Preview -->
    <div class="flex items-center gap-4 w-[30%] max-sm:w-full">
        <div class="h-14 w-14 flex-none rounded bg-spotify-card overflow-hidden">
            <img src="{{ bagisto_asset('images/logo.svg') }}" class="h-full w-full object-contain p-2 brightness-0 invert opacity-50" alt="Now Playing">
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="truncate font-medium text-white hover:underline cursor-pointer">@lang('shop::app.components.layouts.footer.footer-content')</span>
            <span class="truncate text-xs text-spotify-text-gray hover:underline cursor-pointer">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Player Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-shuffle text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-black hover:scale-105 transition-transform">
                <span class="icon-play text-xl ml-1"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-repeat text-xl"></span>
            </button>
        </div>
        <div class="flex w-full items-center gap-2">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="group relative h-1 flex-1 rounded-full bg-spotify-hover cursor-pointer">
                <div class="h-full w-0 rounded-full bg-white group-hover:bg-spotify-green"></div>
                <div class="absolute top-1/2 -translate-y-1/2 left-0 hidden h-3 w-3 rounded-full bg-white group-hover:block shadow-md"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">0:00</span>
        </div>
    </div>

    <!-- Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%] max-sm:w-full">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-play-circle text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-hamburger text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-volume text-xl text-spotify-text-gray group-hover:text-white transition-colors"></span>
            <div class="h-1 flex-1 rounded-full bg-spotify-hover cursor-pointer relative overflow-hidden">
                <div class="h-full w-2/3 bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-view-list text-xl"></span>
        </button>
    </div>
</footer>
