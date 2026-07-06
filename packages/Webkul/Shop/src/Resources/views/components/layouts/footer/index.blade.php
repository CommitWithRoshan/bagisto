{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-[90px] bg-spotify-black border-t border-white/5 px-4 flex items-center justify-between sticky bottom-0 z-20">
    <!-- Now Playing -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded shimmer-dark"></div>
        <div class="flex flex-col">
            <div class="h-4 w-24 bg-spotify-card rounded shimmer-dark mb-2"></div>
            <div class="h-3 w-16 bg-spotify-card rounded shimmer-dark"></div>
        </div>
    </div>

    <!-- Controls -->
    <div class="flex flex-col items-center gap-2 flex-1">
        <div class="flex items-center gap-6 text-spotify-text-gray">
            <span class="icon-compare text-xl cursor-not-allowed"></span>
            <span class="icon-arrow-left text-xl cursor-not-allowed"></span>
            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11.596 8.697l-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z"/>
                </svg>
            </div>
            <span class="icon-arrow-right text-xl cursor-not-allowed"></span>
            <span class="icon-arrow-up text-xl cursor-not-allowed"></span>
        </div>
        <div class="flex items-center gap-2 w-full max-w-md">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden">
                <div class="h-full w-0 bg-white"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Volume/Misc -->
    <div class="flex items-center justify-end gap-3 w-[30%] text-spotify-text-gray">
        <span class="icon-listing text-xl cursor-not-allowed"></span>
        <span class="icon-toast-info text-xl cursor-not-allowed"></span>
        <div class="flex items-center gap-2 w-24">
            <span class="icon-support text-xl cursor-not-allowed"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden">
                <div class="h-full w-2/3 bg-white hover:bg-spotify-green"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
