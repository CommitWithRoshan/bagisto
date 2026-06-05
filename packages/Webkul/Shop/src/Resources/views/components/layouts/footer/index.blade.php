{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-spotify-black border-t border-spotify-hover px-4 flex items-center justify-between z-20">
    <!-- Left: Now Playing Product (Placeholder) -->
    <div class="flex items-center w-[30%] gap-x-4">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg overflow-hidden flex-shrink-0 border border-spotify-hover">
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-spotify-hover to-spotify-black text-spotify-text-gray">
                <span class="icon-product text-2xl"></span>
            </div>
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer truncate">
                Product Name
            </span>
            <span class="text-spotify-text-gray text-xs hover:underline hover:text-white cursor-pointer truncate">
                Brand/Category
            </span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-all ml-2">
            <span class="icon-heart text-lg"></span>
        </button>
    </div>

    <!-- Center: Playback Controls (Mockup) -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-y-2">
        <div class="flex items-center gap-x-6">
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11.5 1a.5.5 0 0 1 .5.5v13a.5.5 0 0 1-1 0V8.5L3.35 14.15a.5.5 0 0 1-.85-.35V2.2a.5.5 0 0 1 .85-.35L11 7.5V1.5a.5.5 0 0 1 .5-.5z"/>
                </svg>
            </button>
            <button class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center hover:scale-105 transition-all">
                <span class="icon-arrow-right text-xl ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M12.5 1a.5.5 0 0 0-1 0v6.5L4.35 1.85A.5.5 0 0 0 3.5 2.2v11.6a.5.5 0 0 0 .85.35L11.5 8.5V15a.5.5 0 0 0 1 0V1z"/>
                </svg>
            </button>
        </div>
        <div class="flex items-center gap-x-2 w-full">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right font-medium">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden group cursor-pointer relative">
                <div class="absolute inset-0 bg-white/30 w-1/3 group-hover:bg-spotify-green"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] font-medium">0:00</span>
        </div>
    </div>

    <!-- Right: Utility Controls -->
    <div class="flex items-center justify-end w-[30%] gap-x-4">
        <button class="text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-listing text-lg"></span>
        </button>
        <div class="flex items-center gap-x-2 w-32">
            <span class="icon-support text-lg text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden group cursor-pointer relative">
                <div class="absolute inset-0 bg-white/30 w-2/3 group-hover:bg-spotify-green"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
