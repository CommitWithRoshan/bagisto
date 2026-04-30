<footer class="h-24 bg-black border-t border-white/10 px-4 flex items-center justify-between z-20 max-md:h-auto max-md:flex-col max-md:py-4 max-md:gap-4">
    <!-- Current Product Info (Like Song Info) -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px] max-md:w-full max-md:justify-center">
        @php
            $latestProduct = app('Webkul\Product\Repositories\ProductRepository')->scopeQuery(function($query){
                return $query->where('status', 1)->orderBy('id', 'desc');
            })->first();
        @endphp

        @if ($latestProduct)
            <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex-shrink-0 shadow-lg">
                @if ($latestProduct->base_image_url)
                    <img src="{{ $latestProduct->base_image_url }}" alt="{{ $latestProduct->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-zinc-800 text-zinc-500">
                        <span class="icon-product text-2xl"></span>
                    </div>
                @endif
            </div>
            <div class="flex flex-col min-w-0">
                <a href="{{ route('shop.product_or_category.index', $latestProduct->url_key) }}" class="text-white text-sm font-medium hover:underline truncate">
                    {{ $latestProduct->name }}
                </a>
                <span class="text-spotify-text-gray text-xs truncate">Latest Product</span>
            </div>
            <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
                <span class="icon-heart text-lg"></span>
            </button>
        @endif
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center max-w-[40%] w-full gap-2 max-md:max-w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-sort text-xl rotate-90 inline-block"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 flex items-center justify-center bg-white text-black rounded-full hover:scale-105 transition-transform">
                <span class="icon-plus text-lg ml-0.5"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-listing text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-xs text-spotify-text-gray">0:00</span>
            <div class="flex-1 h-1 bg-zinc-600 rounded-full group cursor-pointer overflow-hidden">
                <div class="w-1/3 h-full bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
            <span class="text-xs text-spotify-text-gray">3:45</span>
        </div>
    </div>

    <!-- Volume & Other Controls -->
    <div class="flex items-center justify-end gap-3 w-[30%] min-w-[180px] max-md:hidden">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-compare text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-lg text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-zinc-600 rounded-full group cursor-pointer overflow-hidden">
                <div class="w-2/3 h-full bg-white group-hover:bg-spotify-green transition-colors"></div>
            </div>
        </div>
    </div>
</footer>
