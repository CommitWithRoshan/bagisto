{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<footer class="h-[80px] w-full bg-spotify-black px-4 py-2">
    <div class="flex h-full items-center justify-between">
        <!-- Current Product Info (Left) -->
        <div class="flex w-[30%] items-center gap-4">
            <div class="h-14 w-14 flex-shrink-0 rounded-md bg-spotify-card overflow-hidden">
                <span class="flex h-full w-full items-center justify-center text-2xl icon-product text-spotify-text-gray"></span>
            </div>

            <div class="flex flex-col overflow-hidden">
                <p class="truncate text-sm font-medium text-white">@lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])</p>
                <p class="truncate text-xs text-spotify-text-gray">@lang('shop::app.components.layouts.footer.newsletter-text')</p>
            </div>

            <button class="text-spotify-text-gray hover:text-white">
                <span class="text-xl icon-heart"></span>
            </button>
        </div>

        <!-- Controls (Center) -->
        <div class="flex max-w-[40%] flex-1 flex-col items-center gap-2">
            <div class="flex items-center gap-6">
                <button class="text-spotify-text-gray hover:text-white">
                    <span class="text-xl icon-sort"></span>
                </button>
                <button class="text-spotify-text-gray hover:text-white">
                    <span class="text-2xl icon-arrow-left"></span>
                </button>
                <button class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-black hover:scale-105 transition-transform">
                    <span class="text-xl icon-plus"></span>
                </button>
                <button class="text-spotify-text-gray hover:text-white">
                    <span class="text-2xl icon-arrow-right"></span>
                </button>
                <button class="text-spotify-text-gray hover:text-white">
                    <span class="text-xl icon-double-arrow"></span>
                </button>
            </div>

            <div class="flex w-full items-center gap-2">
                <span class="text-xs text-spotify-text-gray">0:00</span>
                <div class="group relative h-1 flex-1 rounded-full bg-spotify-card">
                    <div class="h-full w-[30%] rounded-full bg-white group-hover:bg-spotify-green"></div>
                </div>
                <span class="text-xs text-spotify-text-gray">3:45</span>
            </div>
        </div>

        <!-- Volume/Extra (Right) -->
        <div class="flex w-[30%] items-center justify-end gap-3">
            <button class="text-spotify-text-gray hover:text-white">
                <span class="text-xl icon-listing"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white">
                <span class="text-xl icon-support"></span>
            </button>
            <div class="flex w-32 items-center gap-2">
                <span class="text-xl icon-toast-info text-spotify-text-gray"></span>
                <div class="group relative h-1 flex-1 rounded-full bg-spotify-card">
                    <div class="h-full w-[70%] rounded-full bg-white group-hover:bg-spotify-green"></div>
                </div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
