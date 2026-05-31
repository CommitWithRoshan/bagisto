{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-spotify-black border-t border-spotify-hover px-4 flex items-center justify-between sticky bottom-0 z-20 max-md:h-auto max-md:flex-col max-md:py-4">
    <!-- Now Playing Placeholder -->
    <div class="flex items-center gap-x-4 w-1/3 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded shadow shimmer"></div>
        <div class="flex flex-col">
            <div class="h-4 w-32 bg-spotify-hover rounded shimmer mb-2"></div>
            <div class="h-3 w-20 bg-spotify-hover rounded shimmer"></div>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-y-2 w-1/3 max-md:w-full max-md:mt-4">
        <div class="flex items-center gap-x-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="bg-white rounded-full p-2 text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-x-2 w-full max-w-md">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden">
                <div class="h-full w-0 bg-white hover:bg-spotify-green transition-colors"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Volume/Utility Controls -->
    <div class="flex items-center justify-end gap-x-4 w-1/3 max-md:hidden">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-layout text-xl"></span>
        </button>
        <div class="flex items-center gap-x-2 w-32">
            <span class="icon-arrow-right text-xl text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full"></div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
