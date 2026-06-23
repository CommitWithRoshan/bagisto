{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<!--
    The category repository is injected directly here because there is no way
    to retrieve it from the view composer, as this is an anonymous component.
-->
@inject('themeCustomizationRepository', 'Webkul\Theme\Repositories\ThemeCustomizationRepository')

<!--
    This code needs to be refactored to reduce the amount of PHP in the Blade
    template as much as possible.
-->
@php
    $channel = core()->getCurrentChannel();

    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'footer_links',
        'status'     => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]);
@endphp

<footer class="h-[90px] bg-black border-t border-white/5 px-4 flex items-center justify-between z-20">
    <!-- Now Playing/Product Info -->
    <div class="flex items-center gap-4 w-[30%] min-w-0">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden shrink-0 shadow-lg">
            <img
                src="{{ bagisto_asset('images/logo.svg') }}"
                class="w-full h-full object-contain p-2 brightness-0 invert opacity-20"
                alt="Product"
            >
        </div>
        <div class="min-w-0">
            <h4 class="text-white text-sm font-medium truncate hover:underline cursor-pointer">@lang('shop::app.components.layouts.footer.footer-content')</h4>
            <p class="text-spotify-text-gray text-xs truncate hover:underline cursor-pointer hover:text-white">{{ config('app.name') }}</p>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors ltr:ml-2 rtl:mr-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="text-white hover:scale-110 transition-transform">
                <span class="icon-arrow-left text-2xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-lg ltr:ml-0.5 rtl:mr-0.5"></span>
            </button>
            <button class="text-white hover:scale-110 transition-transform">
                <span class="icon-arrow-right text-2xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-double-arrow text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-[10px] text-spotify-text-gray min-w-[30px] text-right">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-0 w-[30%] bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute left-[30%] top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-md hidden group-hover:block -ml-1.5"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray min-w-[30px]">3:45</span>
        </div>
    </div>

    <!-- Utility Controls -->
    <div class="flex items-center justify-end gap-4 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-listing text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-truck text-xl"></span>
        </button>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-support text-spotify-text-gray text-lg"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-0 w-[70%] bg-white group-hover:bg-spotify-green rounded-full"></div>
                <div class="absolute left-[70%] top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-md hidden group-hover:block -ml-1.5"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
