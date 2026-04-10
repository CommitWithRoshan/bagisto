{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="bg-spotify-black h-[90px] px-4 flex items-center justify-between z-20">
    <!-- Left: Store/Track Info -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-surface rounded shadow-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                class="w-10 h-10 object-contain"
                alt="{{ config('app.name') }}"
            >
        </div>
        <div class="flex flex-col overflow-hidden">
            <span class="text-white font-medium truncate hover:underline cursor-pointer">
                {{ core()->getCurrentChannel()->name }}
            </span>
            <span class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer">
                Bagisto Multi-tenant Store
            </span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Center: Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="bg-white text-black w-8 h-8 rounded-full flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-arrow-right-stylish text-xs translate-x-px"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl font-bold"></span>
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="flex items-center gap-2 w-full max-w-[450px]">
            <span class="text-spotify-text-gray text-[10px]">0:00</span>
            <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full group cursor-pointer relative">
                <div class="absolute inset-0 bg-white rounded-full group-hover:bg-spotify-green w-[30%]"></div>
            </div>
            <span class="text-spotify-text-gray text-[10px]">3:45</span>
        </div>
    </div>

    <!-- Right: Volume/Extra Controls -->
    <div class="flex items-center justify-end gap-3 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-truck text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full group cursor-pointer relative">
                 <div class="absolute inset-0 bg-white rounded-full group-hover:bg-spotify-green w-[70%]"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
