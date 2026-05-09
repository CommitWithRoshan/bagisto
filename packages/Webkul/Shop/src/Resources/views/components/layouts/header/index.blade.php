{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-10 bg-spotify-surface/80 backdrop-blur-md px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-2 max-md:hidden">
            <button class="bg-black/40 text-white p-2 rounded-full hover:bg-black/60 transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="bg-black/40 text-white p-2 rounded-full hover:bg-black/60 transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>

        <!-- Search Bar (Spotify Style) -->
        <div class="relative group">
            <span class="icon-search absolute left-4 top-1/2 -translate-y-1/2 text-spotify-text-gray group-focus-within:text-white transition-colors text-xl"></span>
            <input
                type="text"
                placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search')"
                class="bg-spotify-hover hover:bg-[#2a2a2a] focus:bg-spotify-hover text-sm text-white px-12 py-3 rounded-full w-[360px] max-md:w-full border-2 border-transparent focus:border-white transition-all outline-none"
            >
        </div>
    </div>

    <div class="flex items-center gap-6">
        <!-- Profile / Auth -->
        <div class="flex items-center gap-4">
            <a href="{{ route('shop.customer.session.create') }}" class="text-spotify-text-gray hover:text-white font-bold transition-colors max-md:hidden">
                Sign up
            </a>
            <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition-transform">
                Log in
            </a>
        </div>
    </div>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}
