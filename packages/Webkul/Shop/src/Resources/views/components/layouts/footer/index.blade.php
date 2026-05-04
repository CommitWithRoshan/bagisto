{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="bg-spotify-black h-24 px-4 flex items-center justify-between z-20">
    <!-- Left: Now Playing Product -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="h-14 w-14 flex-shrink-0 overflow-hidden rounded bg-spotify-card shadow-lg">
            <img src="{{ bagisto_asset('images/logo.svg') }}" class="h-full w-full object-contain p-2 opacity-50" alt="Product Image">
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="truncate text-sm font-bold text-white">Bagisto Store</span>
            <span class="truncate text-xs text-spotify-text-gray hover:text-white hover:underline cursor-pointer">Enjoy your shopping</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-white cursor-pointer ml-2"></span>
    </div>

    <!-- Center: Playback Controls (Dummy) -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <span class="icon-compare text-spotify-text-gray hover:text-white cursor-pointer text-lg"></span>
            <span class="icon-arrow-left text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-spotify-black hover:scale-105 transition cursor-pointer">
                <span class="icon-plus text-lg"></span> {{-- Using plus as play icon placeholder if needed --}}
            </div>
            <span class="icon-arrow-right text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
            <span class="icon-bin text-spotify-text-gray hover:text-white cursor-pointer text-lg"></span>
        </div>

        <div class="flex w-full items-center gap-2 px-4">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="group relative h-1 flex-1 rounded-full bg-white/10">
                <div class="absolute h-full w-[30%] rounded-full bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end gap-3 w-[30%]">
        <span class="icon-listing text-spotify-text-gray hover:text-white cursor-pointer text-lg"></span>
        <span class="icon-users text-spotify-text-gray hover:text-white cursor-pointer text-lg"></span>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-support text-spotify-text-gray group-hover:text-white cursor-pointer text-lg"></span>
            <div class="h-1 flex-1 rounded-full bg-white/10 relative">
                <div class="absolute h-full w-[70%] rounded-full bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
