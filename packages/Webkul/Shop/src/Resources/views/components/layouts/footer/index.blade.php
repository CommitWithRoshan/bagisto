{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="z-20 h-24 bg-spotify-black px-4 flex items-center justify-between border-t border-spotify-hover">
    <!-- Current Product Info (Left) -->
    <div class="flex w-[30%] items-center gap-4">
        <v-current-playback-info></v-current-playback-info>
    </div>

    <!-- Playback Controls (Center) -->
    <div class="flex flex-col items-center gap-2 w-[40%]">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-black hover:scale-105 transition-all">
                <span class="icon-tick text-lg"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
        </div>

        <div class="flex w-full max-w-md items-center gap-2">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="h-1 flex-1 rounded-full bg-spotify-hover overflow-hidden">
                <div class="h-full w-[30%] bg-white hover:bg-spotify-green"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume & Extra Controls (Right) -->
    <div class="flex w-[30%] items-center justify-end gap-3 text-spotify-text-gray">
        <button class="hover:text-white transition-colors"><span class="icon-eye text-lg"></span></button>
        <button class="hover:text-white transition-colors"><span class="icon-listing text-lg"></span></button>
        <button class="hover:text-white transition-colors"><span class="icon-support text-lg"></span></button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-lg"></span>
            <div class="h-1 flex-1 rounded-full bg-spotify-hover overflow-hidden">
                <div class="h-full w-[70%] bg-white hover:bg-spotify-green"></div>
            </div>
        </div>
    </div>
</footer>

@pushOnce('scripts')
    <script type="text/x-template" id="v-current-playback-info-template">
        <div class="flex items-center gap-4 overflow-hidden">
            <div class="h-14 w-14 flex-shrink-0 overflow-hidden rounded bg-spotify-card shadow-lg">
                <img
                    src="{{ bagisto_asset('images/logo.svg') }}"
                    alt="Current Item"
                    class="h-full w-full object-contain p-2"
                >
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="truncate text-sm font-medium text-white hover:underline cursor-pointer">Bagisto Multi-tenant</span>
                <span class="truncate text-xs text-spotify-text-gray hover:underline hover:text-white cursor-pointer">E-commerce Experience</span>
            </div>
            <button class="ml-2 text-spotify-text-gray hover:text-white">
                <span class="icon-heart text-lg"></span>
            </button>
        </div>
    </script>

    <script type="module">
        app.component('v-current-playback-info', {
            template: '#v-current-playback-info-template'
        });
    </script>
@endPushOnce

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
