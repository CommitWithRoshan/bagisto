@inject('themeCustomizationRepository', 'Webkul\Theme\Repositories\ThemeCustomizationRepository')

@php
    $channel = core()->getCurrentChannel();

    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'footer_links',
        'status'     => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]);
@endphp

<div class="p-8 mt-8 border-t border-spotify-hover text-spotify-text-gray">
    <div class="flex flex-wrap gap-12 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4 min-w-[150px]">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <a href="{{ $link['url'] }}" class="text-sm hover:text-white transition-all">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>

    <!-- Newsletter -->
    @if (core()->getConfigData('customer.settings.newsletter.subscription'))
        <div class="mb-12 max-w-md">
            <h3 class="text-white font-bold mb-4">@lang('shop::app.components.layouts.footer.subscribe-newsletter')</h3>
            <p class="text-xs mb-4">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>

            <x-shop::form :action="route('shop.subscription.store')">
                <div class="relative">
                    <x-shop::form.control-group.control
                        type="email"
                        name="email"
                        rules="required|email"
                        class="bg-spotify-card border-none text-white rounded-full py-3 px-6 w-full focus:ring-1 focus:ring-spotify-green outline-none"
                        placeholder="email@example.com"
                    />
                    <button type="submit" class="absolute right-2 top-1.5 bg-white text-black rounded-full px-6 py-1.5 font-bold hover:scale-105 transition-all text-sm">
                        @lang('shop::app.components.layouts.footer.subscribe')
                    </button>
                </div>
                <x-shop::form.control-group.error control-name="email" />
            </x-shop::form>
        </div>
    @endif

    <div class="flex justify-between items-center pt-8 border-t border-spotify-hover text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <!-- Social links or other info could go here -->
            <span>Bagisto Spotify Theme</span>
        </div>
    </div>
</div>
