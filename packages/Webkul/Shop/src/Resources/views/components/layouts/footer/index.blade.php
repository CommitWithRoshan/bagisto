{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-[80px] w-full bg-spotify-black border-t border-zinc-900 px-4 flex items-center justify-between z-30">
    <!-- Now Playing Info -->
    <div class="flex items-center gap-4 w-[30%]">
        @php
            $latestProduct = app('Webkul\Product\Repositories\ProductRepository')->scopeQuery(function($query) {
                return $query->where('status', 1)->orderBy('id', 'desc');
            })->first();
        @endphp

        @if ($latestProduct)
            <div class="w-14 h-14 bg-spotify-card rounded shadow-lg overflow-hidden flex-shrink-0">
                <img src="{{ product_image_helper()->getProductBaseImage($latestProduct)['medium_image_url'] }}" class="w-full h-full object-cover" alt="Latest Product">
            </div>
            <div class="flex flex-col overflow-hidden">
                <a href="{{ route('shop.product_or_category.index', $latestProduct->url_key) }}" class="text-white text-sm font-medium hover:underline truncate">
                    {{ $latestProduct->name }}
                </a>
                <span class="text-gray-400 text-xs">Recently Added</span>
            </div>
            <button class="text-gray-400 hover:text-white transition-all ml-2">
                <span class="icon-heart text-xl"></span>
            </button>
        @endif
    </div>

    <!-- Playback Controls (Dummy for UI) -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2">
        <div class="flex items-center gap-6 text-gray-400">
            <button class="hover:text-white transition-all"><span class="icon-compare text-xl"></span></button>
            <button class="hover:text-white transition-all rotate-180"><span class="icon-arrow-right text-xl"></span></button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-all">
                <span class="icon-arrow-right ml-0.5"></span>
            </button>
            <button class="hover:text-white transition-all"><span class="icon-arrow-right text-xl"></span></button>
            <button class="hover:text-white transition-all"><span class="icon-double-arrow text-xl"></span></button>
        </div>
        <div class="w-full flex items-center gap-2 text-[10px] text-gray-400 font-medium">
            <span>0:00</span>
            <div class="flex-1 h-1 bg-zinc-800 rounded-full group cursor-pointer relative">
                <div class="absolute inset-0 bg-gray-500 rounded-full w-[30%] group-hover:bg-spotify-green transition-all"></div>
                <div class="hidden group-hover:block absolute left-[30%] top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-lg -translate-x-1/2"></div>
            </div>
            <span>-3:45</span>
        </div>
    </div>

    <!-- Volume/Secondary Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%] text-gray-400">
        <button class="hover:text-white transition-all"><span class="icon-listing text-xl"></span></button>
        <button class="hover:text-white transition-all"><span class="icon-support text-xl"></span></button>
        <div class="flex items-center gap-2 w-32 group">
            <span class="icon-support text-lg group-hover:text-white"></span>
            <div class="flex-1 h-1 bg-zinc-800 rounded-full relative">
                <div class="absolute inset-0 bg-gray-500 rounded-full w-[70%] group-hover:bg-spotify-green transition-all"></div>
            </div>
        </div>
        <button class="hover:text-white transition-all"><span class="icon-double-arrow text-lg"></span></button>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
