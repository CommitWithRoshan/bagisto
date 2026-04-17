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

<footer class="h-[90px] bg-black border-t border-spotify-hover px-4 flex items-center justify-between sticky bottom-0 z-20">
    <!-- Playback Bar Simulation -->
    <div class="flex items-center gap-4 w-1/3">
        <div class="w-14 h-14 bg-spotify-card rounded flex items-center justify-center">
            <span class="icon-product text-spotify-text-gray text-2xl"></span>
        </div>
        <div class="flex flex-col">
            <span class="text-white text-sm font-medium hover:underline cursor-pointer">Select a Product</span>
            <span class="text-spotify-text-gray text-xs hover:underline cursor-pointer">Enjoy Shopping</span>
        </div>
        <span class="icon-heart text-spotify-text-gray hover:text-spotify-green cursor-pointer transition-colors ml-2"></span>
    </div>

    <!-- Playback Controls -->
    <div class="flex flex-col items-center gap-2 w-1/3">
        <div class="flex items-center gap-6">
            <span class="icon-compare text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <span class="icon-arrow-left text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center hover:scale-105 transition-transform cursor-pointer">
                <span class="icon-arrow-right text-black text-xs ltr:ml-0.5"></span>
            </div>
            <span class="icon-arrow-right text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
            <span class="icon-double-arrow text-spotify-text-gray hover:text-white cursor-pointer text-xl"></span>
        </div>
        <div class="w-full max-w-md flex items-center gap-2">
            <span class="text-spotify-text-gray text-xs">0:00</span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-1/3 bg-spotify-green group-hover:bg-spotify-green rounded-full"></div>
            </div>
            <span class="text-spotify-text-gray text-xs">3:45</span>
        </div>
    </div>

    <!-- Volume/Action Controls -->
    <div class="flex items-center justify-end gap-4 w-1/3 text-spotify-text-gray">
        <a href="{{ route('shop.checkout.cart.index') }}" class="hover:text-white transition-colors relative">
            <span class="icon-cart text-xl"></span>
        </a>
        <span class="icon-listing text-xl hover:text-white cursor-pointer transition-colors"></span>
        <span class="icon-support text-xl hover:text-white cursor-pointer transition-colors"></span>
        <div class="flex items-center gap-2 w-32">
            <span class="icon-sort text-xl"></span>
            <div class="flex-1 h-1 bg-spotify-hover rounded-full relative group cursor-pointer">
                <div class="absolute inset-y-0 left-0 w-2/3 bg-white group-hover:bg-spotify-green rounded-full transition-colors"></div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
