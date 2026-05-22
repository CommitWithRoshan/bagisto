<footer class="h-24 bg-spotify-black border-t border-spotify-hover px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:gap-4 max-md:py-4">
    <!-- Left: Now Playing (Product Preview) -->
    <div class="flex items-center gap-4 w-1/3 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0 shadow-lg">
            <span class="icon-product text-3xl text-spotify-text-gray flex h-full items-center justify-center"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-sm font-bold text-white hover:underline cursor-pointer">{{ config('app.name') }}</span>
            <span class="text-xs text-spotify-text-gray hover:underline cursor-pointer">@lang('shop::app.components.layouts.footer.footer-content')</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Center: Player Controls -->
    <div class="flex flex-col items-center gap-2 w-1/3 max-md:w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-all">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-up text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-md">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden">
                <div class="w-1/3 h-full bg-white hover:bg-spotify-green transition-all"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-1/3 max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-eye text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden">
                <div class="w-2/3 h-full bg-white hover:bg-spotify-green transition-all"></div>
            </div>
        </div>
    </div>
</footer>
