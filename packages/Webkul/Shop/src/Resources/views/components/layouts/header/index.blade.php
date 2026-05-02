{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-10 bg-spotify-surface/80 backdrop-blur-md px-6 py-4">
    <div class="flex items-center justify-between gap-4">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-md relative group">
            <span class="icon-search absolute left-3 top-1/2 -translate-y-1/2 text-spotify-text-gray text-xl group-focus-within:text-white transition-colors"></span>
            <input
                type="text"
                placeholder="What do you want to play?"
                class="w-full bg-spotify-hover border-none rounded-full py-3 pl-10 pr-4 text-sm text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white transition-all"
            >
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-4">
            <a href="#" class="text-spotify-text-gray hover:text-white font-bold transition-colors text-sm max-md:hidden">Premium</a>
            <a href="#" class="text-spotify-text-gray hover:text-white font-bold transition-colors text-sm max-md:hidden">Support</a>
            <div class="w-px h-6 bg-spotify-text-gray/20 mx-2 max-md:hidden"></div>
            <button class="text-spotify-text-gray hover:text-white font-bold transition-colors text-sm">Sign up</button>
            <button class="bg-white text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition-transform">Log in</button>
        </div>
    </div>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}
