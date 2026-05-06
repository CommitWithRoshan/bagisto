{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-24 bg-spotify-black border-t border-white/5 px-4 flex items-center justify-between z-20 relative max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Now Playing / Product Preview (Left) -->
    <div class="flex items-center gap-4 w-1/3 min-w-0 max-md:w-full">
        <div class="w-14 h-14 bg-spotify-card rounded shadow-lg overflow-hidden shrink-0">
            <span class="icon-product text-4xl text-spotify-text-gray flex items-center justify-center h-full"></span>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="text-white text-sm font-medium truncate">Explore Our Catalog</span>
            <span class="text-spotify-text-gray text-xs truncate">Multi-tenant E-commerce</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Media Controls / Progress (Center) -->
    <div class="flex flex-col items-center gap-2 w-1/3 max-md:w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center hover:scale-105 transition-transform">
                <span class="icon-tick text-black text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-up text-xl"></span>
            </button>
        </div>

        <div class="flex items-center gap-2 w-full max-w-md text-[10px] text-spotify-text-gray">
            <span>0:00</span>
            <div class="h-1 flex-1 bg-white/10 rounded-full overflow-hidden group cursor-pointer">
                <div class="h-full bg-white group-hover:bg-spotify-green w-1/3 transition-colors"></div>
            </div>
            <span>3:45</span>
        </div>
    </div>

    <!-- Right Controls / Utilities (Right) -->
    <div class="flex items-center justify-end gap-4 w-1/3 max-md:w-full max-md:justify-center">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-checkbox text-spotify-text-gray text-xl"></span>
            <div class="h-1 flex-1 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-white w-2/3"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
