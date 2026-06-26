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

<footer class="h-[90px] bg-black border-t border-white/5 px-4 flex items-center justify-between shrink-0">
    <!-- Left Section: Now Playing Product (Placeholder) -->
    <div class="flex items-center gap-4 w-[30%]">
        <div class="w-14 h-14 bg-spotify-card rounded overflow-hidden flex items-center justify-center">
            <span class="icon-product text-2xl text-spotify-text-gray"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-sm font-medium text-white hover:underline cursor-pointer">@lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')</span>
            <span class="text-xs text-spotify-text-gray hover:text-white hover:underline cursor-pointer">Explore Products</span>
        </div>
        <button class="text-spotify-text-gray hover:text-white ml-2">
            <span class="icon-heart text-xl"></span>
        </button>
    </div>

    <!-- Center Section: Playback Controls (E-commerce themed) -->
    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
        <div class="flex items-center gap-6">
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-black hover:scale-105 transition-transform">
                <span class="icon-arrow-right text-lg"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-toast-done text-xl"></span>
            </button>
        </div>
        <div class="flex items-center gap-2 w-full max-w-[500px]">
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
            <div class="h-1 flex-1 bg-white/10 rounded-full group cursor-pointer relative">
                <div class="absolute inset-0 bg-white group-hover:bg-spotify-green rounded-full w-0"></div>
            </div>
            <span class="text-[10px] text-spotify-text-gray">0:00</span>
        </div>
    </div>

    <!-- Right Section: Utilities -->
    <div class="flex items-center justify-end gap-4 w-[30%]">
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-eye text-xl"></span>
        </button>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-hamburger text-xl"></span>
        </button>
        <div class="flex items-center gap-2 group">
            <span class="icon-support text-xl text-spotify-text-gray group-hover:text-white transition-colors"></span>
            <div class="w-24 h-1 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-white group-hover:bg-spotify-green w-1/2 transition-colors"></div>
            </div>
        </div>
        <button class="text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-download text-xl"></span>
        </button>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
