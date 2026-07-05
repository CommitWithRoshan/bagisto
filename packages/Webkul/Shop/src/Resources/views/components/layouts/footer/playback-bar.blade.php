@inject('productRepository', 'Webkul\Product\Repositories\ProductRepository')

@php
    $product = $productRepository->findOneByField('status', 1);
@endphp

<div class="h-[90px] bg-black border-t border-white/5 px-4 flex items-center justify-between gap-4">
    <!-- Now Playing -->
    <div class="flex items-center gap-4 w-[30%] min-w-[180px]">
        @if ($product)
            <div class="w-14 h-14 rounded overflow-hidden flex-shrink-0">
                @if ($product->base_image_url)
                    <img src="{{ $product->base_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-spotify-card flex items-center justify-center">
                        <span class="icon-product text-spotify-text-gray"></span>
                    </div>
                @endif
            </div>
            <div class="flex flex-col min-w-0">
                <a href="{{ route('shop.product_or_category.index', $product->url_key) }}" class="text-white text-sm font-medium hover:underline truncate">
                    {{ $product->name }}
                </a>
                <span class="text-spotify-text-gray text-xs truncate">
                    {{ core()->currency($product->getTypeInstance()->getMinimalPrice()) }}
                </span>
            </div>
            <button class="text-spotify-text-gray hover:text-white transition-colors ml-2">
                <span class="icon-heart text-xl"></span>
            </button>
        @endif
    </div>

    <!-- Controls -->
    <div class="flex flex-col items-center max-w-[40%] flex-1">
        <div class="flex items-center gap-6 mb-2">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <svg role="img" height="16" width="16" aria-hidden="true" class="fill-current" viewBox="0 0 16 16"><path d="M13.151.922a.75.75 0 1 0-1.06 1.06L13.109 3H3a2 2 0 0 0-2 2v10h1.5V5a.5.5 0 0 1 .5-.5h10.109l-1.018 1.018a.75.75 0 0 0 1.06 1.06L15.914 3.82a.5.5 0 0 0 0-.706L13.151.922zM.086 12.18a.5.5 0 0 0 0 .706l2.763 2.762a.75.75 0 1 0 1.06-1.06L2.891 13H13a2 2 0 0 0 2-2V1h-1.5v10a.5.5 0 0 1-.5.5H2.891l1.018-1.018a.75.75 0 1 0-1.06-1.06L.086 12.18z"></path></svg>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <svg role="img" height="16" width="16" aria-hidden="true" class="fill-current" viewBox="0 0 16 16"><path d="M3.3 1a.7.7 0 0 1 .7.7v5.15l9.95-5.744a.7.7 0 0 1 1.05.606v12.575a.7.7 0 0 1-1.05.607L4 9.149V14.3a.7.7 0 0 1-.7.7H1.7a.7.7 0 0 1-.7-.7V1.7a.7.7 0 0 1 .7-.7h1.6z"></path></svg>
            </button>
            <button class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-black hover:scale-105 transition-transform">
                <svg role="img" height="16" width="16" aria-hidden="true" class="fill-current" viewBox="0 0 16 16"><path d="M3 1.713a.7.7 0 0 1 1.05-.607l10.89 6.288a.7.7 0 0 1 0 1.212L4.05 14.894A.7.7 0 0 1 3 14.288V1.713z"></path></svg>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <svg role="img" height="16" width="16" aria-hidden="true" class="fill-current" viewBox="0 0 16 16"><path d="M12.7 1a.7.7 0 0 0-.7.7v5.15L2.05 1.106A.7.7 0 0 0 1 1.712v12.575a.7.7 0 0 0 1.05.607L12 9.149V14.3a.7.7 0 0 0 .7.7h1.6a.7.7 0 0 0 .7-.7V1.7a.7.7 0 0 0-.7-.7h-1.6z"></path></svg>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <svg role="img" height="16" width="16" aria-hidden="true" class="fill-current" viewBox="0 0 16 16"><path d="M0 4.75A.75.75 0 0 1 .75 4h14.5a.75.75 0 0 1 0 1.5H.75A.75.75 0 0 1 0 4.75zM0 11.25a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H.75a.75.75 0 0 1-.75-.75z"></path></svg>
            </button>
        </div>
        <div class="w-full flex items-center gap-2 text-[10px] text-spotify-text-gray">
            <span>0:00</span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group">
                <div class="absolute h-full w-1/3 bg-white rounded-full group-hover:bg-spotify-green"></div>
            </div>
            <span>3:45</span>
        </div>
    </div>

    <!-- Extra Controls -->
    <div class="flex items-center justify-end gap-3 w-[30%] min-w-[180px]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-support text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-24">
            <span class="icon-volume text-spotify-text-gray"></span>
            <div class="flex-1 h-1 bg-white/10 rounded-full relative group">
                <div class="absolute h-full w-2/3 bg-white rounded-full group-hover:bg-spotify-green"></div>
            </div>
        </div>
    </div>
</div>
