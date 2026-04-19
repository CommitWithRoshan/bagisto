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

<footer class="z-20 h-24 bg-spotify-black px-4 py-2">
    <div class="flex h-full items-center justify-between">
        <!-- Now Playing -->
        <div class="flex w-[30%] items-center gap-4">
            <div class="h-14 w-14 overflow-hidden rounded bg-spotify-card shadow-lg">
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-spotify-hover to-spotify-card">
                    <span class="icon-product text-2xl text-spotify-text-gray"></span>
                </div>
            </div>

            <div class="flex flex-col">
                <span class="cursor-pointer text-sm font-medium text-white hover:underline">
                    Featured Collection
                </span>
                <span class="cursor-pointer text-xs text-spotify-text-gray hover:text-white hover:underline">
                    New Arrivals
                </span>
            </div>

            <span class="icon-heart cursor-pointer text-spotify-text-gray hover:text-white"></span>
        </div>

        <!-- Player Controls -->
        <div class="flex max-w-[45%] flex-1 flex-col items-center gap-2">
            <div class="flex items-center gap-6 text-spotify-text-gray">
                <span class="icon-compare cursor-pointer text-xl hover:text-white"></span>
                <span class="icon-arrow-left cursor-pointer text-2xl hover:text-white"></span>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-black transition-transform hover:scale-105">
                    <span class="icon-arrow-right ml-1"></span>
                </div>
                <span class="icon-arrow-right cursor-pointer text-2xl hover:text-white"></span>
                <span class="icon-sort cursor-pointer text-xl hover:text-white"></span>
            </div>

            <div class="flex w-full items-center gap-2 text-[10px] text-spotify-text-gray">
                <span>0:00</span>
                <div class="group relative h-1 flex-1 rounded-full bg-spotify-hover cursor-pointer">
                    <div class="h-full w-0 rounded-full bg-white group-hover:bg-spotify-green"></div>
                    <div class="absolute -top-1 left-0 hidden h-3 w-3 rounded-full bg-white group-hover:block"></div>
                </div>
                <span>0:00</span>
            </div>
        </div>

        <!-- Volume/Extra Controls -->
        <div class="flex w-[30%] items-center justify-end gap-3 text-spotify-text-gray">
            <span class="icon-listing cursor-pointer hover:text-white"></span>
            <span class="icon-support cursor-pointer hover:text-white"></span>
            <div class="flex w-32 items-center gap-2">
                <span class="icon-eye hover:text-white"></span>
                <div class="group relative h-1 flex-1 rounded-full bg-spotify-hover cursor-pointer">
                    <div class="h-full w-1/2 rounded-full bg-white group-hover:bg-spotify-green"></div>
                    <div class="absolute -top-1 left-1/2 hidden h-3 w-3 rounded-full bg-white group-hover:block"></div>
                </div>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
